import { NextRequest, NextResponse } from 'next/server';
import { getJob } from '@/lib/jobs';

export const runtime = 'nodejs';

export async function GET(
  req: NextRequest,
  { params }: { params: { jobId: string } },
) {
  const job = getJob(params.jobId);
  if (!job) {
    return NextResponse.json({ error: 'Job not found' }, { status: 404 });
  }

  const { searchParams } = new URL(req.url);
  const filter   = searchParams.get('filter') || 'all';
  const format   = searchParams.get('format') || 'json';
  const page     = Math.max(1, parseInt(searchParams.get('page') || '1', 10));
  const pageSize = 10_000;

  let results = job.results;
  if (filter !== 'all') {
    results = results.filter((r) => r.status === filter);
  }

  if (format === 'csv') {
    const header = 'email,status,detail\n';
    const rows = results
      .map((r) => `${JSON.stringify(r.email)},${r.status},${JSON.stringify(r.detail)}`)
      .join('\n');
    return new NextResponse(header + rows, {
      headers: {
        'Content-Type': 'text/csv',
        'Content-Disposition': `attachment; filename="bulkverify-${filter}.csv"`,
      },
    });
  }

  const start = (page - 1) * pageSize;
  return NextResponse.json({
    results:    results.slice(start, start + pageSize),
    total:      results.length,
    page,
    pageSize,
    totalPages: Math.ceil(results.length / pageSize),
  });
}
