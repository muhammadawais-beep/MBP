import * as net from 'net';
import * as dns from 'dns/promises';

export type EmailStatus = 'valid' | 'invalid' | 'risky' | 'unknown';

export interface VerificationResult {
  email: string;
  status: EmailStatus;
  detail: string;
}

function isValidSyntax(email: string): boolean {
  const re =
    /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*\.[a-zA-Z]{2,}$/;
  return re.test(email);
}

async function getMxRecord(domain: string): Promise<string | null> {
  try {
    const records = await dns.resolveMx(domain);
    if (!records || records.length === 0) return null;
    records.sort((a, b) => a.priority - b.priority);
    return records[0].exchange;
  } catch {
    return null;
  }
}

type SmtpOutcome =
  | { outcome: 'accept'; detail: string }
  | { outcome: 'reject'; detail: string }
  | { outcome: 'catchall'; detail: string }
  | { outcome: 'error'; detail: string };

function doSmtp(mx: string, email: string, timeoutMs: number): Promise<SmtpOutcome> {
  return new Promise((resolve) => {
    const socket = new net.Socket();
    let buffer = '';
    let resolved = false;
    const domain = email.split('@')[1];
    const randomAddr = `x${Math.random().toString(36).slice(2, 10)}@${domain}`;

    type Step = 'greeting' | 'ehlo' | 'mail_from' | 'rcpt_to' | 'rcpt_random';
    let step: Step = 'greeting';

    const done = (result: SmtpOutcome) => {
      if (resolved) return;
      resolved = true;
      clearTimeout(timer);
      try { socket.write('QUIT\r\n'); } catch { /* ignore */ }
      setTimeout(() => { try { socket.destroy(); } catch { /* ignore */ } }, 300);
      resolve(result);
    };

    const timer = setTimeout(
      () => done({ outcome: 'error', detail: 'Connection timed out' }),
      timeoutMs,
    );

    socket.on('error', (err) => done({ outcome: 'error', detail: err.message }));
    socket.on('close', () => {
      if (!resolved) done({ outcome: 'error', detail: 'Connection closed unexpectedly' });
    });

    socket.on('data', (data) => {
      buffer += data.toString();
      let idx: number;
      while ((idx = buffer.indexOf('\r\n')) !== -1) {
        const line = buffer.slice(0, idx);
        buffer = buffer.slice(idx + 2);
        if (line.length < 3) continue;
        const code = parseInt(line.slice(0, 3), 10);
        if (isNaN(code)) continue;
        // Only act on the final line of a multi-line response (space after code, not dash)
        const isFinal = line.length === 3 || line[3] === ' ';
        if (!isFinal) continue;
        handleLine(code, line);
      }
    });

    function handleLine(code: number, line: string) {
      switch (step) {
        case 'greeting':
          if (code === 220) {
            socket.write('EHLO bulkverify.tool\r\n');
            step = 'ehlo';
          } else {
            done({ outcome: 'error', detail: `Unexpected greeting: ${line}` });
          }
          break;

        case 'ehlo':
          if (code === 250) {
            socket.write('MAIL FROM:<noreply@bulkverify.tool>\r\n');
            step = 'mail_from';
          } else if (code === 421 || code === 450 || code === 451) {
            done({ outcome: 'error', detail: `Server temporarily unavailable: ${line}` });
          } else {
            done({ outcome: 'error', detail: `EHLO failed: ${line}` });
          }
          break;

        case 'mail_from':
          if (code === 250) {
            socket.write(`RCPT TO:<${email}>\r\n`);
            step = 'rcpt_to';
          } else if (code === 530) {
            // STARTTLS required — can't verify over cleartext
            done({ outcome: 'error', detail: 'Server requires STARTTLS' });
          } else if (code >= 400 && code < 500) {
            done({ outcome: 'error', detail: `Temporary failure: ${line}` });
          } else {
            done({ outcome: 'error', detail: `MAIL FROM rejected: ${line}` });
          }
          break;

        case 'rcpt_to':
          if (code === 250 || code === 251) {
            // Accepted — now probe a random address to detect catch-all
            socket.write(`RCPT TO:<${randomAddr}>\r\n`);
            step = 'rcpt_random';
          } else if (code >= 500 && code < 600) {
            done({ outcome: 'reject', detail: line });
          } else if (code >= 400 && code < 500) {
            done({ outcome: 'error', detail: `Temporary failure: ${line}` });
          } else {
            done({ outcome: 'error', detail: `Unexpected RCPT TO response: ${line}` });
          }
          break;

        case 'rcpt_random':
          if (code === 250 || code === 251) {
            // Random address also accepted → domain is catch-all
            done({ outcome: 'catchall', detail: 'Domain accepts all addresses (catch-all)' });
          } else {
            // Random address rejected → original address is genuinely valid
            done({ outcome: 'accept', detail: 'Mailbox verified via SMTP' });
          }
          break;
      }
    }

    socket.connect(25, mx);
  });
}

export async function verifyEmail(email: string): Promise<VerificationResult> {
  const cleanEmail = email.trim().toLowerCase();

  if (!isValidSyntax(cleanEmail)) {
    return { email: cleanEmail, status: 'invalid', detail: 'Invalid email syntax' };
  }

  const domain = cleanEmail.split('@')[1];

  const mx = await getMxRecord(domain);
  if (!mx) {
    return { email: cleanEmail, status: 'invalid', detail: 'No MX records found for domain' };
  }

  const result = await doSmtp(mx, cleanEmail, 8000);

  if (result.outcome === 'accept')   return { email: cleanEmail, status: 'valid',   detail: result.detail };
  if (result.outcome === 'reject')   return { email: cleanEmail, status: 'invalid', detail: result.detail };
  if (result.outcome === 'catchall') return { email: cleanEmail, status: 'risky',   detail: result.detail };
  return { email: cleanEmail, status: 'unknown', detail: result.detail };
}

export async function verifyBatch(
  emails: string[],
  concurrency: number,
  onResult: (result: VerificationResult) => void,
): Promise<void> {
  let index = 0;

  async function worker() {
    while (index < emails.length) {
      const email = emails[index++];
      try {
        const result = await verifyEmail(email);
        onResult(result);
      } catch {
        onResult({ email, status: 'unknown', detail: 'Unexpected error during verification' });
      }
    }
  }

  const workerCount = Math.min(concurrency, emails.length);
  await Promise.all(Array.from({ length: workerCount }, worker));
}
