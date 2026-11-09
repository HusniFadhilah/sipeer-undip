@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title . ' – ' : '' }}SIPEER UNDIP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon"             type="image/x-icon"  href="/favicon/favicon.ico">
<link rel="icon"             type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
<link rel="icon"             type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180"       href="/favicon/apple-touch-icon.png">
@vite(['resources/css/bootstrap5.scss', 'resources/css/app.css', 'resources/js/app.js'])
<style>
/* ── Reset & base ─────────────────────────────── */
html, body { margin:0; padding:0; height:100%; background:#f0f4f8; }
*, *::before, *::after { box-sizing:border-box; font-family:'Montserrat',sans-serif; }

/* ── Sidebar (fixed 256 px) ───────────────────── */
#sp-sidebar {
    position:fixed; top:0; left:0; bottom:0; width:256px;
    background:#002060;
    display:flex; flex-direction:column;
    z-index:50;
    box-shadow:4px 0 20px rgba(0,0,0,.22);
    overflow:hidden;
}
.sp-brand {
    flex-shrink:0;
    padding:14px 16px;
    background:rgba(0,0,0,.25);
    display:flex; align-items:center; gap:12px;
    border-bottom:1px solid rgba(255,255,255,.08);
}
.sp-brand img { width:46px; height:46px; object-fit:contain; flex-shrink:0; }
.sp-brand .sp-brand-name { color:#fff; font-size:1rem; font-weight:800; line-height:1.15; }
.sp-brand .sp-brand-sub  { color:rgba(255,255,255,.78); font-size:.72rem; line-height:1.25; margin-top:3px; white-space:pre-line; overflow-wrap:anywhere; }

.sp-user {
    flex-shrink:0;
    padding:10px 16px;
    display:flex; align-items:center; gap:10px;
    border-bottom:1px solid rgba(255,255,255,.07);
    background:rgba(0,0,0,.12);
}
.sp-avatar {
    width:32px; height:32px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,#F37021,#c2400a);
    display:flex; align-items:center; justify-content:center;
    font-size:.75rem; font-weight:800; color:#fff;
}
.sp-user-name { color:#e2e8f0; font-size:.78rem; font-weight:600; line-height:1.25; }
.sp-user-role { color:rgba(255,255,255,.4); font-size:.65rem; }

.sp-nav { flex:1; overflow-y:auto; padding:8px; scrollbar-width:thin; scrollbar-color:rgba(255,255,255,.1) transparent; }
.sp-section { font-size:.58rem; font-weight:700; color:rgba(255,255,255,.28); text-transform:uppercase; letter-spacing:1.3px; padding:12px 10px 4px; }
.sp-link {
    display:flex; align-items:center; gap:10px;
    padding:8px 10px; border-radius:8px;
    color:rgba(255,255,255,.6); font-size:.8rem; font-weight:500;
    text-decoration:none; transition:all .15s; margin-bottom:1px;
}
.sp-link:hover  { background:rgba(255,255,255,.08); color:#fff; }
.sp-link.active { background:#F37021; color:#fff; box-shadow:0 2px 8px rgba(243,112,33,.45); font-weight:600; }
.sp-link svg    { flex-shrink:0; opacity:.75; }
.sp-link.active svg { opacity:1; }
.sp-dropdown { margin-bottom:1px; }
.sp-dropdown summary { list-style:none; cursor:pointer; }
.sp-dropdown summary::-webkit-details-marker { display:none; }
.sp-dropdown-toggle {
    justify-content:space-between;
    width:100%;
}
.sp-dropdown-label {
    display:flex; align-items:center; gap:10px;
    min-width:0;
}
.sp-dropdown-chevron {
    width:14px; height:14px;
    transition:transform .15s;
    opacity:.65;
}
.sp-dropdown[open] .sp-dropdown-chevron { transform:rotate(180deg); }
.sp-dropdown[open] > summary .sp-link,
.sp-dropdown.active > summary .sp-link {
    background:rgba(255,255,255,.08);
    color:#fff;
}
.sp-dropdown-menu {
    display:grid;
    gap:1px;
    margin:2px 0 8px 28px;
    padding-left:10px;
    border-left:1px solid rgba(255,255,255,.12);
}
.sp-sublink {
    display:flex; align-items:center; gap:8px;
    padding:7px 10px;
    border-radius:7px;
    color:rgba(255,255,255,.56);
    font-size:.76rem; font-weight:500;
    text-decoration:none; transition:all .15s; margin-bottom:1px;
}
.sp-sublink::before {
    content:'';
    width:5px; height:5px; border-radius:50%;
    background:rgba(255,255,255,.25);
    flex-shrink:0;
}
.sp-sublink:hover { background:rgba(255,255,255,.08); color:#fff; }
.sp-sublink.active { background:rgba(243,112,33,.22); color:#fff; font-weight:700; }
.sp-sublink.active::before { background:#F37021; }
.sp-sublink.danger { color:rgba(252,129,129,.9); }
.sp-sublink.danger:hover { background:rgba(239,68,68,.12); color:#fca5a5; }
.sp-sublink.danger.active { background:rgba(239,68,68,.2); color:#fca5a5; }
.sp-sublink.danger.active::before { background:#ef4444; }

.sp-footer { flex-shrink:0; padding:8px; border-top:1px solid rgba(255,255,255,.07); }
.sp-logout-btn {
    display:flex; align-items:center; gap:10px; width:100%;
    padding:8px 10px; border-radius:8px;
    background:rgba(239,68,68,.1); color:rgba(252,129,129,.9);
    border:none; cursor:pointer; font-size:.8rem; font-weight:500;
    font-family:'Montserrat',sans-serif; transition:all .15s;
}
.sp-logout-btn:hover { background:rgba(239,68,68,.2); color:#fca5a5; }

/* ── Main wrapper (offset sidebar) ───────────── */
#sp-main {
    margin-left:256px;
    min-height:100vh;
    display:flex; flex-direction:column;
    overflow-x:hidden;
}
#sp-topbar {
    position:sticky; top:0; z-index:2000;
    background:#fff; border-bottom:1px solid #e5e9f0;
    height:58px; padding:0 24px;
    display:flex; align-items:center; justify-content:space-between;
    box-shadow:0 1px 3px rgba(0,0,0,.06);
    flex-shrink:0;
}
.sp-topbar-title { font-size:.95rem; font-weight:700; color:#1e293b; }
.sp-topbar-date  { font-size:.75rem; color:#94a3b8; font-weight:500; }

#sp-content { flex:1; padding:20px 24px; overflow-x:hidden; }

.sp-alert-ok  { background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; padding:10px 14px; border-radius:8px; font-size:.83rem; margin-bottom:16px; }
.sp-alert-err { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:10px 14px; border-radius:8px; font-size:.83rem; margin-bottom:16px; }
.sp-alert-err ul { margin:4px 0 0 0; padding-left:18px; }

#sp-footer { background:#fff; border-top:1px solid #e5e9f0; padding:10px 24px; text-align:center; font-size:.7rem; color:#94a3b8; flex-shrink:0; }

/* ── Global UI primitives ─────────────────────── */
.badge { display:inline-flex; align-items:center; padding:2px 8px; border-radius:99px; font-size:.68rem; font-weight:600; white-space:nowrap; }
.badge-draft         { background:#f1f5f9; color:#475569; }
.badge-submitted     { background:#dbeafe; color:#1d4ed8; }
.badge-need_revision { background:#fef9c3; color:#92400e; }
.badge-validated     { background:#dcfce7; color:#15803d; }
.badge-locked        { background:#ede9fe; color:#6d28d9; }

.sp-card { background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.07),0 1px 2px rgba(0,0,0,.05); overflow:hidden; }
.sp-card-head { padding:14px 18px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; }
.sp-card-title { font-size:.875rem; font-weight:700; color:#1e293b; }
.sp-card-body  { padding:18px; }

.btn { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:8px; font-size:.8rem; font-weight:600; font-family:'Montserrat',sans-serif; cursor:pointer; border:none; transition:all .15s; text-decoration:none; }
.btn-primary  { background:#F37021; color:#fff; box-shadow:0 2px 6px rgba(243,112,33,.3); }
.btn-primary:hover  