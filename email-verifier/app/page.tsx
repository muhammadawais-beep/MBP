'use client';

import { useState, useCallback, useRef, useEffect } from 'react';
import Papa from 'papaparse';

type AppState = 'idle' | 'parsing' | 'ready' | 'verifying' | 'complete' | 'error';
type EmailStatus = 'valid' | 'invalid' | 'risky' | 'unknown';
type FilterType = 'all' | EmailStatus;

interface Stats {
  total: number;
  processed: number;
  valid: number;
  invalid: number;
  risky: number;
  unknown: number;
}

interface ResultRow {
  email: string;
  status: EmailStatus;
  detail: string;
}

const STATUS_BADGE: Record<EmailStatus, { cls: string; label: string }> = {
  valid:   { cls: 'bg-emerald-100 text-emerald-700', label: '✓ Valid'   },
  invalid: { cls: 'bg-red-100 text-red-700',         label: '✗ Invalid' },
  risky:   { cls: 'bg-amber-100 text-amber-700',     label: '⚠ Risky'   },
  unknown: { cls: 'bg-gray-100 text-gray-600',       label: '? Unknown' },
};

const STAT_COLORS: Record<string, string> = {
  blue:   'bg-blue-50 border-blue-200 text-blue-800',
  green:  'bg-emerald-50 border-emerald-200 text-emerald-800',
  red:    'bg-red-50 border-red-200 text-red-800',
  yellow: 'bg-amber-50 border-amber-200 text-amber-800',
  gray:   'bg-gray-50 border-gray-200 text-gray-700',
};

const STAT_CONFIG = [
  { key: 'total'   as const, label: 'Total',   icon: '📧', color: 'blue'   },
  { key: 'valid'   as const, label: 'Valid',   icon: '✅', color: 'green'  },
  { key: 'invalid' as const, label: 'Invalid', icon: '❌', color: 'red'    },
  { key: 'risky'   as const, label: 'Risky',   icon: '⚠️', color: 'yellow' },
  { key: 'unknown' as const, label: 'Unknown', icon: '❓', color: 'gray'   },
];

export default function HomePage() {
  const [appState, setAppState]                     = useState<AppState>('idle');
  const [fileName, setFileName]                     = useState('');
  const [emails, setEmails]                         = useState<string[]>([]);
  const [jobId, setJobId]                           = useState('');
  const [stats, setStats]                           = useState<Stats>({ total: 0, processed: 0, valid: 0, invalid: 0, risky: 0, unknown: 0 });
  const [results, setResults]                       = useState<ResultRow[]>([]);
  const [resultsTotal, setResultsTotal]             = useState(0);
  const [resultsTotalPages, setResultsTotalPages]   = useState(1);
  const [filter, setFilter]                         = useState<FilterType>('all');
  const [currentPage, setCurrentPage]               = useState(1);
  const [isDragging, setIsDragging]                 = useState(false);
  const [errorMsg, setErrorMsg]                     = useState('');
  const [columnOptions, setColumnOptions]           = useState<string[]>([]);
  const [selectedColumn, setSelectedColumn]         = useState('');
  const [parsedRows, setParsedRows]                 = useState<Record<string, string>[]>([]);

  const fileInputRef = useRef<HTMLInputElement>(null);
  const pollRef      = useRef<ReturnType<typeof setTimeout> | null>(null);

  // Re-extract emails when user changes column selection
  useEffect(() => {
    if (!selectedColumn || parsedRows.length === 0) return;
    const list = parsedRows.map((r) => (r[selectedColumn] || '').trim()).filter(Boolean);
    setEmails(list);
    setStats((s) => ({ ...s, total: list.length }));
  }, [selectedColumn, parsedRows]);

  const parseFile = useCallback((file: File) => {
    if (!file.name.endsWith('.csv') && !file.name.endsWith('.txt')) {
      setErrorMsg('Please upload a .csv or .txt file');
      setAppState('error');
      return;
    }
    setFileName(file.name);
    setAppState('parsing');
    setErrorMsg('');

    if (file.name.endsWith('.txt')) {
      const reader = new FileReader();
      reader.onload = (e) => {
        const text = (e.target?.result as string) || '';
        const list = text.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
        setEmails(list);
        setStats((s) => ({ ...s, total: list.length }));
        setAppState('ready');
      };
      reader.readAsText(file);
      return;
    }

    Papa.parse<Record<string, string>>(file, {
      header: true,
      skipEmptyLines: true,
      complete: (res) => {
        const fields = res.meta.fields || [];
        setParsedRows(res.data);
        setColumnOptions(fields);
        const emailCol = fields.find((f) => /email|e-mail|mail/i.test(f)) || fields[0] || '';
        setSelectedColumn(emailCol);
        if (emailCol) {
          const list = res.data.map((r) => (r[emailCol] || '').trim()).filter(Boolean);
          setEmails(list);
          setStats((s) => ({ ...s, total: list.length }));
        }
        setAppState('ready');
      },
      error: (err) => {
        setErrorMsg(`CSV parse error: ${err.message}`);
        setAppState('error');
      },
    });
  }, []);

  const handleDrop = useCallback(
    (e: React.DragEvent) => {
      e.preventDefault();
      setIsDragging(false);
      const file = e.dataTransfer.files[0];
      if (file) parseFile(file);
    },
    [parseFile],
  );

  const startVerification = async () => {
    if (!emails.length) return;
    setAppState('verifying');
    setResults([]);
    setResultsTotal(0);
    setCurrentPage(1);
    setStats((s) => ({ ...s, processed: 0, valid: 0, invalid: 0, risky: 0, unknown: 0 }));
    try {
      const res  = await fetch('/api/verify', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ emails }),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Failed to start verification');
      setJobId(data.jobId);
    } catch (err) {
      setErrorMsg(String(err));
      setAppState('error');
    }
  };

  // Poll job status every 2s while verifying
  useEffect(() => {
    if (!jobId || appState !== 'verifying') return;

    const poll = async () => {
      try {
        const res  = await fetch(`/api/job/${jobId}/status`);
        const data = await res.json();
        setStats({
          total:     data.total,
          processed: data.processed,
          valid:     data.valid,
          invalid:   data.invalid,
          risky:     data.risky,
          unknown:   data.unknown,
        });
        if (data.status === 'complete') {
          setAppState('complete');
          fetchResults('all', 1);
        } else if (data.status === 'error') {
          setErrorMsg(data.error || 'Verification failed');
          setAppState('error');
        } else {
          pollRef.current = setTimeout(poll, 2000);
        }
      } catch {
        pollRef.current = setTimeout(poll, 3000);
      }
    };

    pollRef.current = setTimeout(poll, 2000);
    return () => { if (pollRef.current) clearTimeout(pollRef.current); };
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [jobId, appState]);

  const fetchResults = async (f: FilterType, pg: number) => {
    if (!jobId) return;
    const res  = await fetch(`/api/job/${jobId}/results?filter=${f}&page=${pg}`);
    const data = await res.json();
    setResults(data.results || []);
    setResultsTotal(data.total || 0);
    setResultsTotalPages(data.totalPages || 1);
    setCurrentPage(pg);
  };

  const handleFilterChange = (f: FilterType) => {
    setFilter(f);
    fetchResults(f, 1);
  };

  const downloadCSV = () =>
    window.open(`/api/job/${jobId}/results?filter=${filter}&format=csv`, '_blank');

  const reset = () => {
    if (pollRef.current) clearTimeout(pollRef.current);
    setAppState('idle');
    setEmails([]); setFileName(''); setJobId('');
    setStats({ total: 0, processed: 0, valid: 0, invalid: 0, risky: 0, unknown: 0 });
    setResults([]); setResultsTotal(0); setFilter('all'); setErrorMsg('');
    setColumnOptions([]); setParsedRows([]); setSelectedColumn('');
    if (fileInputRef.current) fileInputRef.current.value = '';
  };

  const progress = stats.total > 0 ? (stats.processed / stats.total) * 100 : 0;

  return (
    <div className="min-h-screen bg-gray-50 flex flex-col">
      {/* ── Header ── */}
      <header className="bg-gradient-to-r from-[#0d1f5c] to-[#1a3a9c] text-white shadow-xl">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 bg-blue-400 rounded-xl flex items-center justify-center font-bold text-sm shadow">
              BV
            </div>
            <div>
              <h1 className="text-xl font-bold tracking-tight leading-none">BulkVerify</h1>
              <p className="text-blue-200 text-xs mt-0.5">Professional Email Verification</p>
            </div>
          </div>
          <div className="hidden md:flex items-center gap-5 text-xs text-blue-200 font-medium">
            <span>✓ SMTP Validation</span>
            <span>✓ MX Record Check</span>
            <span>✓ Catch-all Detection</span>
            <span>✓ Up to 200K emails</span>
          </div>
        </div>
      </header>

      <main className="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 py-8 space-y-6">

        {/* ── Stats Cards ── */}
        {(appState === 'verifying' || appState === 'complete') && (
          <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            {STAT_CONFIG.map(({ key, label, icon, color }) => (
              <div key={key} className={`rounded-2xl border p-4 shadow-sm ${STAT_COLORS[color]}`}>
                <div className="flex items-center gap-1.5 mb-2">
                  <span className="text-lg">{icon}</span>
                  <span className="text-xs font-semibold uppercase tracking-wide opacity-70">{label}</span>
                </div>
                <div className="text-3xl font-bold tabular-nums">{stats[key].toLocaleString()}</div>
              </div>
            ))}
          </div>
        )}

        {/* ── Upload Card ── */}
        {(appState === 'idle' || appState === 'parsing' || appState === 'ready') && (
          <div className="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
            <h2 className="text-xl font-semibold text-gray-900 mb-1">Upload Email List</h2>
            <p className="text-gray-500 text-sm mb-6">
              Upload a CSV file with an email column — up to 200,000 addresses per job.
            </p>

            {appState !== 'ready' ? (
              <div
                className={`border-2 border-dashed rounded-2xl p-14 text-center cursor-pointer transition-all ${
                  isDragging
                    ? 'border-blue-500 bg-blue-50 scale-[1.01]'
                    : 'border-gray-300 hover:border-blue-400 hover:bg-gray-50'
                }`}
                onDrop={handleDrop}
                onDragOver={(e) => { e.preventDefault(); setIsDragging(true); }}
                onDragLeave={() => setIsDragging(false)}
                onClick={() => fileInputRef.current?.click()}
              >
                <div className="text-5xl mb-4">{appState === 'parsing' ? '⏳' : '📂'}</div>
                <p className="text-lg font-semibold text-gray-700">
                  {appState === 'parsing' ? 'Parsing CSV…' : 'Drop your CSV file here'}
                </p>
                {appState !== 'parsing' && (
                  <>
                    <p className="text-gray-400 mt-1">or click to browse files</p>
                    <p className="text-xs text-gray-400 mt-4">Supports .csv and .txt · Max 200,000 rows</p>
                  </>
                )}
                <input
                  ref={fileInputRef}
                  type="file"
                  accept=".csv,.txt"
                  className="hidden"
                  onChange={(e) => { const f = e.target.files?.[0]; if (f) parseFile(f); }}
                />
              </div>
            ) : (
              <div className="space-y-4">
                <div className="flex items-center gap-3 p-4 bg-blue-50 rounded-xl border border-blue-200">
                  <span className="text-3xl">📄</span>
                  <div className="flex-1 min-w-0">
                    <p className="font-semibold text-gray-900 truncate">{fileName}</p>
                    <p className="text-sm text-blue-600 font-medium">
                      {emails.length.toLocaleString()} email addresses detected
                    </p>
                  </div>
                  <button
                    onClick={reset}
                    className="text-gray-400 hover:text-gray-700 text-sm font-medium flex-shrink-0"
                  >
                    ✕ Remove
                  </button>
                </div>

                {columnOptions.length > 1 && (
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1.5">
                      Select Email Column
                    </label>
                    <select
                      value={selectedColumn}
                      onChange={(e) => setSelectedColumn(e.target.value)}
                      className="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white"
                    >
                      {columnOptions.map((col) => (
                        <option key={col} value={col}>{col}</option>
                      ))}
                    </select>
                  </div>
                )}

                <button
                  onClick={startVerification}
                  disabled={emails.length === 0}
                  className="w-full py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 disabled:from-gray-400 disabled:to-gray-500 text-white font-bold rounded-xl text-lg transition-all shadow-md hover:shadow-lg"
                >
                  🚀 Start Verification · {emails.length.toLocaleString()} emails
                </button>
              </div>
            )}
          </div>
        )}

        {/* ── Progress ── */}
        {appState === 'verifying' && (
          <div className="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
            <div className="flex items-center justify-between mb-3">
              <h2 className="text-lg font-semibold text-gray-900">Verification in Progress</h2>
              <span className="text-sm text-gray-500 tabular-nums">
                {stats.processed.toLocaleString()} / {stats.total.toLocaleString()}
              </span>
            </div>
            <div className="w-full bg-gray-200 rounded-full h-4 overflow-hidden mb-3">
              <div
                className="bg-gradient-to-r from-blue-500 to-blue-600 h-4 rounded-full transition-all duration-500 ease-out"
                style={{ width: `${progress}%` }}
              />
            </div>
            <div className="flex items-center justify-between text-sm">
              <span className="text-gray-500">Running SMTP handshakes with 100 concurrent connections…</span>
              <span className="font-bold text-blue-600">{progress.toFixed(1)}%</span>
            </div>
            <p className="text-xs text-gray-400 mt-3">
              Large lists can take several hours. Keep this page open — it updates automatically every 2s.
            </p>
          </div>
        )}

        {/* ── Error Banner ── */}
        {appState === 'error' && errorMsg && (
          <div className="bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3">
            <span className="text-red-500 text-xl mt-0.5">⚠️</span>
            <div className="flex-1">
              <p className="text-red-700 font-semibold">Something went wrong</p>
              <p className="text-red-600 text-sm mt-0.5">{errorMsg}</p>
            </div>
            <button
              onClick={reset}
              className="text-red-500 hover:text-red-700 text-sm font-semibold flex-shrink-0"
            >
              Try Again
            </button>
          </div>
        )}

        {/* ── Results ── */}
        {appState === 'complete' && (
          <div className="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            {/* Header row */}
            <div className="px-6 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
              <h2 className="text-xl font-semibold text-gray-900">Verification Results</h2>
              <div className="flex items-center gap-3">
                <button
                  onClick={downloadCSV}
                  className="flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors"
                >
                  ⬇ Download CSV
                </button>
                <button
                  onClick={reset}
                  className="px-4 py-2 border border-gray-300 hover:bg-gray-50 text-sm font-medium rounded-xl transition-colors"
                >
                  + New Verification
                </button>
              </div>
            </div>

            {/* Filter tabs */}
            <div className="px-6 py-3 border-b border-gray-100 flex flex-wrap gap-2">
              {(
                [
                  { key: 'all',     label: `All (${stats.total.toLocaleString()})` },
                  { key: 'valid',   label: `Valid (${stats.valid.toLocaleString()})` },
                  { key: 'invalid', label: `Invalid (${stats.invalid.toLocaleString()})` },
                  { key: 'risky',   label: `Risky (${stats.risky.toLocaleString()})` },
                  { key: 'unknown', label: `Unknown (${stats.unknown.toLocaleString()})` },
                ] as const
              ).map((tab) => (
                <button
                  key={tab.key}
                  onClick={() => handleFilterChange(tab.key as FilterType)}
                  className={`px-3 py-1.5 rounded-lg text-sm font-medium transition-colors ${
                    filter === tab.key
                      ? 'bg-blue-600 text-white shadow-sm'
                      : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
                  }`}
                >
                  {tab.label}
                </button>
              ))}
            </div>

            {/* Table */}
            <div className="overflow-x-auto">
              <table className="w-full text-sm">
                <thead className="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                  <tr>
                    <th className="px-6 py-3 text-left w-12">#</th>
                    <th className="px-6 py-3 text-left">Email Address</th>
                    <th className="px-6 py-3 text-left w-32">Status</th>
                    <th className="px-6 py-3 text-left">Details</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-100">
                  {results.length === 0 ? (
                    <tr>
                      <td colSpan={4} className="px-6 py-12 text-center text-gray-400">
                        No results for this filter
                      </td>
                    </tr>
                  ) : (
                    results.map((row, i) => (
                      <tr key={i} className="hover:bg-gray-50 transition-colors">
                        <td className="px-6 py-3 text-gray-400 tabular-nums">
                          {(currentPage - 1) * 10_000 + i + 1}
                        </td>
                        <td className="px-6 py-3 font-mono text-gray-900 text-xs">{row.email}</td>
                        <td className="px-6 py-3">
                          <span
                            className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ${
                              STATUS_BADGE[row.status].cls
                            }`}
                          >
                            {STATUS_BADGE[row.status].label}
                          </span>
                        </td>
                        <td className="px-6 py-3 text-gray-500 text-xs">{row.detail}</td>
                      </tr>
                    ))
                  )}
                </tbody>
              </table>
            </div>

            {/* Pagination */}
            {resultsTotalPages > 1 && (
              <div className="px-6 py-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <p className="text-xs text-gray-400">
                  Page {currentPage} of {resultsTotalPages} · {resultsTotal.toLocaleString()} total
                  {resultsTotal > 10_000 && ' · Download CSV for the complete list'}
                </p>
                <div className="flex items-center gap-2">
                  <button
                    onClick={() => fetchResults(filter, currentPage - 1)}
                    disabled={currentPage === 1}
                    className="px-3 py-1.5 border border-gray-300 rounded-lg text-sm disabled:opacity-40 hover:bg-gray-50"
                  >
                    ← Prev
                  </button>
                  <span className="text-sm text-gray-600 tabular-nums">
                    {currentPage} / {resultsTotalPages}
                  </span>
                  <button
                    onClick={() => fetchResults(filter, currentPage + 1)}
                    disabled={currentPage === resultsTotalPages}
                    className="px-3 py-1.5 border border-gray-300 rounded-lg text-sm disabled:opacity-40 hover:bg-gray-50"
                  >
                    Next →
                  </button>
                </div>
              </div>
            )}
          </div>
        )}

        {/* ── Feature Highlights (idle only) ── */}
        {appState === 'idle' && (
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-5 mt-4">
            {[
              {
                icon: '🔍',
                title: 'SMTP Verification',
                desc: 'Connects directly to mail servers and probes each mailbox without sending a real email.',
              },
              {
                icon: '⚡',
                title: 'Bulk at Scale',
                desc: 'Processes up to 200,000 emails per job with 100 concurrent SMTP connections.',
              },
              {
                icon: '📊',
                title: 'Real-time Stats',
                desc: 'Live valid/invalid/risky counts update every 2 seconds while verification runs.',
              },
            ].map((f) => (
              <div key={f.title} className="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <div className="text-3xl mb-3">{f.icon}</div>
                <h3 className="font-semibold text-gray-900 mb-1.5">{f.title}</h3>
                <p className="text-gray-500 text-sm leading-relaxed">{f.desc}</p>
              </div>
            ))}
          </div>
        )}
      </main>

      <footer className="py-6 border-t border-gray-200 text-center text-xs text-gray-400">
        BulkVerify — Professional Email Verification Tool
      </footer>
    </div>
  );
}
