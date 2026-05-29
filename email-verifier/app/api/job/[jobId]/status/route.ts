import { NextRequest, NextResponse } from 'next/server';
import { getJob } from '@/lib/jobs';

export const runtime = 'nodejs';

export async function GET(
  _req: NextRequest,
  { params }: { params: { jobId: string } },
) {
  const job = getJob(params.jobId);
  if (!job) {
    return NextResponse.json({ error: 'Job not found' }, { status: 404 });
  }
  return NextResponse.json({
    status:    job.status,
    total:     job.total,
    processed: job.processed,
    valid:     job.valid,
    invalid:   job.invalid,
    risky:     job.risky,
    unknown:   job.unknown,
    error:     job.error,
  });
}
