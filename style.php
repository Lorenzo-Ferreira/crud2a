<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

<style>
  :root {
    --purple-50:  #f5f0ff;
    --purple-100: #ede6ff;
    --purple-200: #d8cafe;
    --purple-400: #a855f7;
    --purple-500: #9333ea;
    --purple-600: #7c22ce;
    --purple-700: #6b21a8;
    --purple-900: #3b0764;
    --gray-50:  #fafafa;
    --gray-100: #f4f4f5;
    --gray-200: #e4e4e7;
    --gray-400: #a1a1aa;
    --gray-600: #52525b;
    --gray-800: #27272a;
    --white: #ffffff;
    --shadow-sm: 0 1px 3px rgba(147,51,234,0.08), 0 1px 2px rgba(0,0,0,0.06);
    --shadow-md: 0 4px 16px rgba(147,51,234,0.12), 0 2px 8px rgba(0,0,0,0.06);
    --shadow-lg: 0 10px 40px rgba(147,51,234,0.18), 0 4px 16px rgba(0,0,0,0.08);
    --radius: 12px;
    --radius-lg: 18px;
  }

  *, *::before, *::after {
    margin: 0; padding: 0; box-sizing: border-box;
  }

  body {
    font-family: 'Outfit', sans-serif;
    background: var(--gray-50);
    color: var(--gray-800);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* ─── HEADER ─────────────────────────────────────────── */
  header {
    background: linear-gradient(135deg, var(--purple-700) 0%, var(--purple-500) 60%, #c084fc 100%);
    color: var(--white);
    padding: 0;
    position: relative;
    overflow: hidden;
  }

  header::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(circle at 80% 50%, rgba(255,255,255,0.08) 0%, transparent 55%),
      radial-gradient(circle at 10% 80%, rgba(168,85,247,0.35) 0%, transparent 50%);
    pointer-events: none;
  }

  header::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 32px;
    background: var(--gray-50);
    clip-path: ellipse(55% 100% at 50% 100%);
  }

  .header-inner {
    position: relative;
    z-index: 1;
    max-width: 1000px;
    margin: 0 auto;
    padding: 32px 40px 48px;
    display: flex;
    align-items: center;
    gap: 24px;
  }

  .header-icon {
    width: 54px; height: 54px;
    background: rgba(255,255,255,0.15);
    border: 1.5px solid rgba(255,255,255,0.3);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
    backdrop-filter: blur(8px);
    flex-shrink: 0;
  }

  .header-text h1 {
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.2;
  }

  .header-text .subtitle {
    margin-top: 6px;
    font-size: 0.82rem;
    font-weight: 400;
    opacity: 0.82;
    line-height: 1.6;
    font-family: 'Space Mono', monospace;
  }

  .header-text .subtitle span {
    display: inline-block;
    background: rgba(255,255,255,0.15);
    border-radius: 4px;
    padding: 1px 7px;
    margin: 2px 2px 2px 0;
  }

  /* ─── MAIN ───────────────────────────────────────────── */
  main {
    flex: 1;
    max-width: 1000px;
    width: 100%;
    margin: 0 auto;
    padding: 40px 40px 48px;
  }

  /* ─── PAGE TITLE ROW ─────────────────────────────────── */
  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 12px;
  }

  .page-title {
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--purple-700);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .page-title .dot {
    width: 10px; height: 10px;
    background: var(--purple-400);
    border-radius: 50%;
    display: inline-block;
  }

  /* ─── BUTTONS ────────────────────────────────────────── */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 22px;
    border-radius: var(--radius);
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.18s ease;
    letter-spacing: 0.01em;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--purple-600), var(--purple-400));
    color: var(--white);
    box-shadow: 0 4px 14px rgba(147,51,234,0.35);
  }
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(147,51,234,0.45);
  }

  .btn-secondary {
    background: var(--purple-50);
    color: var(--purple-600);
    border: 1.5px solid var(--purple-200);
  }
  .btn-secondary:hover {
    background: var(--purple-100);
    transform: translateY(-1px);
  }

  .btn-warning {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
    color: var(--white);
    box-shadow: 0 4px 12px rgba(245,158,11,0.28);
  }
  .btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(245,158,11,0.38);
  }

  .btn-danger {
    background: linear-gradient(135deg, #dc2626, #f87171);
    color: var(--white);
    box-shadow: 0 4px 12px rgba(220,38,38,0.25);
  }
  .btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(220,38,38,0.35);
  }

  .btn-sm {
    padding: 7px 14px;
    font-size: 0.82rem;
    border-radius: 8px;
  }

  /* ─── CARD ───────────────────────────────────────────── */
  .card {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    border: 1px solid var(--purple-100);
    overflow: hidden;
  }

  /* ─── TABLE ──────────────────────────────────────────── */
  .table-wrap { overflow-x: auto; }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.93rem;
  }

  thead tr {
    background: linear-gradient(90deg, var(--purple-700), var(--purple-500));
    color: var(--white);
  }

  thead th {
    padding: 16px 20px;
    text-align: left;
    font-weight: 600;
    font-size: 0.82rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }

  tbody tr {
    border-bottom: 1px solid var(--purple-50);
    transition: background 0.15s;
  }

  tbody tr:last-child { border-bottom: none; }

  tbody tr:hover { background: var(--purple-50); }

  tbody td {
    padding: 14px 20px;
    color: var(--gray-600);
    vertical-align: middle;
  }

  tbody td:first-child {
    font-family: 'Space Mono', monospace;
    font-size: 0.8rem;
    color: var(--purple-400);
    font-weight: 700;
  }

  tbody td:nth-child(2) {
    font-weight: 600;
    color: var(--gray-800);
  }

  .acoes { display: flex; gap: 8px; }

  /* ─── FORM ───────────────────────────────────────────── */
  .form-wrap { padding: 36px 40px; }

  .form-group { margin-bottom: 22px; }

  .form-group label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--purple-700);
    margin-bottom: 8px;
    letter-spacing: 0.03em;
    text-transform: uppercase;
  }

  .form-group input {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid var(--purple-200);
    border-radius: var(--radius);
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    color: var(--gray-800);
    background: var(--purple-50);
    transition: all 0.18s ease;
    outline: none;
  }

  .form-group input:focus {
    border-color: var(--purple-400);
    background: var(--white);
    box-shadow: 0 0 0 4px rgba(168,85,247,0.12);
  }

  .form-actions {
    display: flex;
    gap: 12px;
    margin-top: 28px;
    padding-top: 24px;
    border-top: 1.5px solid var(--purple-100);
  }

  /* ─── EMPTY STATE ────────────────────────────────────── */
  .empty-state {
    text-align: center;
    padding: 56px 20px;
    color: var(--gray-400);
  }
  .empty-state .icon { font-size: 3rem; margin-bottom: 12px; }
  .empty-state p { font-size: 1rem; font-weight: 500; }

  /* ─── FOOTER ─────────────────────────────────────────── */
  footer {
    background: linear-gradient(135deg, var(--purple-900), var(--purple-700));
    color: rgba(255,255,255,0.75);
    padding: 24px 40px;
    margin-top: auto;
    position: relative;
    overflow: hidden;
  }

  footer::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 90% 50%, rgba(168,85,247,0.15) 0%, transparent 60%);
    pointer-events: none;
  }

  .footer-inner {
    position: relative;
    z-index: 1;
    max-width: 1000px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
  }

  .footer-devs {
    font-size: 0.82rem;
    font-family: 'Space Mono', monospace;
  }

  .footer-devs strong {
    color: #c084fc;
  }

  .footer-badge {
    font-size: 0.78rem;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 999px;
    padding: 5px 14px;
    color: rgba(255,255,255,0.85);
  }

  /* ─── ANIMATIONS ─────────────────────────────────────── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  main { animation: fadeUp 0.35s ease both; }

  /* ─── RESPONSIVE ─────────────────────────────────────── */
  @media (max-width: 640px) {
    .header-inner, main, footer { padding-left: 20px; padding-right: 20px; }
    .form-wrap { padding: 24px 20px; }
    .footer-inner { flex-direction: column; text-align: center; }
    .page-header { flex-direction: column; align-items: flex-start; }
  }
</style>
