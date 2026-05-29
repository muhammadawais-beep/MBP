import { NextRequest, NextResponse } from 'next/server';
import { v4 as uuidv4 } from 'uuid';
import { createJob, updateJob, getJob } from '@/lib/jobs';
import { verifyBatch } from '@/lib/verifier';

export const runtime = 'nodejs';
export const maxDuration = 300;

export async function POST(req: NextRequest) {
  let body: { emails?: unknown };
  try {
    body = await req.json();
  } catch {
    return NextResponse.json({ error: 'Invalid JSON body' }, { status: 400 });
  }

  const { emails } = body;
  if (!Array.isArray(emails) || emails.length === 0) {
    return NextResponse.json(
      { error: 'emails array is required and must not be empty' },
      { status: 400 },
    );
  }
  if (emails.length > 250_000) {
    return NextResponse.json({ error: 'Maximum 250,000 emails per job' }, { status: 400 });
  }

  const emailStrings = emails.map(String);
  const jobId = uuidv4();
  createJob(jobId, emailStrings.length);
  updateJob(jobId, { status: 'running' });

  // Fire-and-forget: verification runs in the background
  setImmediate(async () => {
    try {
      await verifyBatch(emailStrings, 100, (result) => {
        const job = getJob(jobId);
        if (!job) return;
        job.results.push(result);
        job.processed++;
        job[result.status]++;
      });
      updateJob(jobId, { status: 'complete' });
    } catch (err) {
      updateJob(jobId, { status: 'error', error: String(err) });
    }
  });

  return NextResponse.json({ jobId, total: emailStrings.length });
}
