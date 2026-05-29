export type EmailStatus = 'valid' | 'invalid' | 'risky' | 'unknown';

export interface VerificationResult {
  email: string;
  status: EmailStatus;
  detail: string;
}

export interface JobState {
  id: string;
  status: 'pending' | 'running' | 'complete' | 'error';
  total: number;
  processed: number;
  valid: number;
  invalid: number;
  risky: number;
  unknown: number;
  results: VerificationResult[];
  createdAt: number;
  error?: string;
}

// Module-level Map — shared across all requests in the same Node.js process
const jobs = new Map<string, JobState>();

// Clean up jobs older than 2 hours, checked every 30 minutes
if (typeof setInterval !== 'undefined') {
  setInterval(
    () => {
      const cutoff = Date.now() - 2 * 60 * 60 * 1000;
      for (const [id, job] of jobs) {
        if (job.createdAt < cutoff) jobs.delete(id);
      }
    },
    30 * 60 * 1000,
  );
}

export function createJob(id: string, total: number): JobState {
  const job: JobState = {
    id,
    status: 'pending',
    total,
    processed: 0,
    valid: 0,
    invalid: 0,
    risky: 0,
    unknown: 0,
    results: [],
    createdAt: Date.now(),
  };
  jobs.set(id, job);
  return job;
}

export function getJob(id: string): JobState | undefined {
  return jobs.get(id);
}

export function updateJob(id: string, update: Partial<JobState>): void {
  const job = jobs.get(id);
  if (job) Object.assign(job, update);
}
