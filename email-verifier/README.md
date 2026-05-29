# BulkVerify — Email Verification Tool

A professional bulk email verification tool inspired by MillionVerifier. Verifies up to 200,000 emails per job using a 3-step pipeline: syntax check → MX record DNS lookup → SMTP handshake.

## Tech Stack

- **Next.js 14** (App Router) + TypeScript
- **Tailwind CSS** for styling
- **papaparse** for browser-side CSV parsing
- Node.js built-in `net` + `dns` for raw SMTP/DNS verification (no 3rd-party services needed)

## Setup

```bash
cd email-verifier
npm install
npm run dev
```

Open [http://localhost:3000](http://localhost:3000)

## How It Works

1. **Upload** a CSV (or .txt) file — the email column is auto-detected in the browser
2. Click **Start Verification** — emails are POSTed to `/api/verify` which creates a background job
3. The UI polls `/api/job/[jobId]/status` every 2 seconds and updates live stats
4. On completion, the results table appears — filter by status and download as CSV

## Result Statuses

| Status    | Meaning |
|-----------|---------|
| ✅ Valid   | Passed syntax, MX lookup, and SMTP accepted the mailbox |
| ❌ Invalid | Failed syntax, no MX records, or SMTP rejected the address |
| ⚠️ Risky  | Domain is catch-all (accepts any address — individual mailbox unconfirmed) |
| ❓ Unknown | Timeout, connection refused, or temporary server error |

## API Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/api/verify` | POST | Start a job. Body: `{ emails: string[] }`. Returns `{ jobId, total }` |
| `/api/job/[jobId]/status` | GET | Poll progress. Returns counts + status |
| `/api/job/[jobId]/results` | GET | Get results. Params: `filter`, `page`, `format=csv` |

## Performance

- **100 concurrent SMTP connections** — Node.js I/O handles this well
- Syntax checks are instant; MX lookups ~100ms each; SMTP checks 1–8s each
- 200k emails: estimated **1–4 hours** depending on mail server response times
- Requires **outbound port 25** — blocked by many cloud providers (Vercel, AWS, GCP by default)

## Deployment Notes

- Job state is stored **in-memory** — lost on server restart
- Designed for **single-server** (non-serverless) deployment
- For best results: run on a **VPS/bare-metal server** with unrestricted outbound SMTP on port 25
- Results table paginates at 10,000 rows per page; download CSV for the complete list
