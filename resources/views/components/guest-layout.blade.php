<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Login – SIPEER UNDIP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin:0;padding:0;font-family:'Montserrat',sans-serif;background:#f0f4f8;min-height:100vh;display:flex;align-items:stretch;">

{{-- ══════════════════════════════════════════════════════════
     WRAPPER (full viewport flex row)
═══════════════════════════════════════════════════════════════ --}}
<div style="display:flex;width:100%;min-height:100vh;">

  {{-- ── LEFT PANEL ──────────────────────────────────────── --}}
  <div style="width:480px;flex-shrink:0;background:linear-gradient(145deg,#001040 0%,#002878 55%,#0040c8 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px 40px;position:relative;overflow:hidden;">

    {{-- Decorative circles --}}
    <div style="position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:rgba(243,112,33,.18);pointer-events:none;"></div>
    <div style="position:absolute;bottom:-60px;left:-60px;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.05);pointer-events:none;"></div>
    <div style="position:absolute;top:50%;left:-40px;width:160px;height:160px;border-radius:50%;background:rgba(243,112,33,.08);pointer-events:none;"></div>

    {{-- Content --}}
    <div style="position:relative;z-index:1;text-align:center;width:100%;">

      {{-- UNDIP Logo --}}
      <img src="/images/logo-undip.svg" alt="UNDIP"
           style="width:80px;height:auto;margin:0 auto 16px;display:block;filter:drop-shadow(0 4px 16px rgba(0,0,0,.4));"
           onerror="this.style.display='none'">

      {{-- App brand --}}
      <div style="width:36px;height:3px;background:#F37021;border-radius:2px;margin:0 auto 14px;"></div>
      <h1 style="color:#fff;font-size:2.2rem;font-weight:800;letter-spacing:-1.5px;margin:0 0 8px;line-height:1;">SIPEER</h1>
      <p style="color:rgba(255,255,255,.75);font-size:.85rem;margin:0 0 6px;line-height:1.6;">Sistem Informasi Academic &amp; Employer<br>Peer List UNDIP</p>
      <p style="color:#fbbf24;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin:0 0 36px;">Universitas Diponegoro</p>

      {{-- ── SVG Illustration ──────────────────────────────── --}}
      <div style="margin:0 auto 32px;max-width:280px;">
        <svg viewBox="0 0 280 200" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;">
          <!-- Background subtle grid -->
          <defs>
            <pattern id="grid" width="28" height="28" patternUnits="userSpaceOnUse">
              <path d="M 28 0 L 0 0 0 28" fill="none" stroke="rgba(255,255,255,.06)" stroke-width="0.8"/>
            </pattern>
          </defs>
          <rect width="280" height="200" fill="url(#grid)" rx="12"/>

          <!-- Connection lines between nodes -->
          <line x1="140" y1="100" x2="60" y2="50"  stroke="rgba(243,112,33,.5)" stroke-width="1.5" stroke-dasharray="4 3"/>
          <line x1="140" y1="100" x2="220" y2="55" stroke="rgba(243,112,33,.5)" stroke-width="1.5" stroke-dasharray="4 3"/>
          <line x1="140" y1="100" x2="50" y2="150" stroke="rgba(100,170,255,.4)" stroke-width="1.5" stroke-dasharray="4 3"/>
          <line x1="140" y1="100" x2="230" y2="155"stroke="rgba(100,170,255,.4)" stroke-width="1.5" stroke-dasharray="4 3"/>
          <line x1="140" y1="100" x2="140" y2="168"stroke="rgba(255,255,255,.25)" stroke-width="1.5" stroke-dasharray="4 3"/>
          <line x1="60"  y1="50"  x2="220" y2="55" stroke="rgba(255,255,255,.12)" stroke-width="1"/>
          <line x1="50"  y1="150" x2="230" y2="155"stroke="rgba(255,255,255,.12)" stroke-width="1"/>

          <!-- Outer nodes (peer institutions) -->
          <!-- Top-left: Academic -->
          <circle cx="60" cy="50" r="28" fill="rgba(59,130,246,.22)" stroke="rgba(100,170,255,.7)" stroke-width="1.5"/>
          <text x="60" y="44" text-anchor="middle" fill="rgba(255,255,255,.9)" font-size="10" font-weight="600" font-family="Montserrat,sans-serif">MIT</text>
          <text x="60" y="57" text-anchor="middle" fill="rgba(255,255,255,.55)" font-size="7.5" font-family="Montserrat,sans-serif">Academic</text>

          <!-- Top-right: Academic -->
          <circle cx="220" cy="55" r="28" fill="rgba(59,130,246,.22)" stroke="rgba(100,170,255,.7)" stroke-width="1.5"/>
          <text x="220" y="49" text-anchor="middle" fill="rgba(255,255,255,.9)" font-size="10" font-weight="600" font-family="Montserrat,sans-serif">Oxford</text>
          <text x="220" y="62" text-anchor="middle" fill="rgba(255,255,255,.55)" font-size="7.5" font-family="Montserrat,sans-serif">Academic</text>

          <!-- Bottom-left: Employer -->
          <circle cx="50" cy="150" r="26" fill="rgba(243,112,33,.2)" stroke="rgba(243,112,33,.7)" stroke-width="1.5"/>
          <text x="50" y="145" text-anchor="middle" fill="rgba(255,255,255,.9)" font-size="9" font-weight="600" font-family="Montserrat,sans-serif">Shell</text>
          <text x="50" y="157" text-anchor="middle" fill="rgba(255,255,255,.55)" font-size="7.5" font-family="Montserrat,sans-serif">Employer</text>

          <!-- Bottom-right: Employer -->
          <circle cx="230" cy="155" r="26" fill="rgba(243,112,33,.2)" stroke="rgba(243,112,33,.7)" stroke-width="1.5"/>
          <text x="230" y="150" text-anchor="middle" fill="rgba(255,255,255,.9)" font-size="9" font-weight="600" font-family="Montserrat,sans-serif">Pertamina</text>
          <text x="230" y="162" text-anchor="middle" fill="rgba(255,255,255,.55)" font-size="7.5" font-family="Montserrat,sans-serif">Employer</text>

          <!-- Bottom-center -->
          <circle cx="140" cy="168" r="22" fill="rgba(99,102,241,.22)" stroke="rgba(180,180,255,.6)" stroke-width="1.5"/>
          <text x="140" y="163" text-anchor="middle" fill="rgba(255,255,255,.9)" font-size="8.5" font-weight="600" font-family="Montserrat,sans-serif">NUS</text>
          <text x="140" y="175" text-anchor="middle" fill="rgba(255,255,255,.55)" font-size="7" font-family="Montserrat,sans-serif">Academic</text>

          <!-- Center node: UNDIP -->
          <circle cx="140" cy="100" r="36" fill="rgba(243,112,33,.18)" stroke="#F37021" stroke-width="2.5"/>
          <circle cx="140" cy="100" r="28" fill="rgba(243,112,33,.25)"/>
          <text x="140" y="94" text-anchor="middle" fill="#fff" font-size="11.5" font-weight="800" font-family="Montserrat,sans-serif">UNDIP</text>
          <text x="140" y="108" text-anchor="middle" fill="rgba(255,255,255,.7)" font-size="7.5" font-family="Montserrat,sans-serif">SIPEER Hub</text>

          <!-- Animated pulse ring (CSS keyframe via style) -->
          <circle cx="140" cy="100" r="36" fill="none" stroke="#F37021" stroke-width="1" opacity="0.4">
            <animate attributeName="r" from="36" to="52" dur="2.5s" repeatCount="indefinite"/>
            <animate attributeName="opacity" from="0.4" to="0" dur="2.5s" repeatCount="indefinite"/>
          </circle>
        </svg>
      </div>

      {{-- Feature list --}}
      <div style="text-align:left;width:100%;">
        @foreach([
          ['📚', 'Kelola Academic Peer List seluruh fakultas'],
          ['🏢', 'Kelola Employer Peer List dari industri'],
          ['📊', 'Dashboard & Reporting terpusat DRKKG'],
          ['📤', 'Upload Excel & validasi otomatis per baris'],
        ] as [$icon, $text])
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
          <div style="width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px;">{{ $icon }}</div>
          <span style="color:rgba(255,255,255,.75);font-size:.78rem;font-weight:500;">{{ $text }}</span>
        </div>
        @endforeach
      </div>

    </div>
  </div>{{-- end .gl-left --}}

  {{-- ── RIGHT PANEL ─────────────────────────────────────── --}}
  <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px 40px;background:#f8fafc;min-width:0;overflow-y:auto;">

    <div style="width:100%;max-width:400px;">

      {{-- Header --}}
      <div style="margin-bottom:32px;">
        <h2 style="font-size:1.7rem;font-weight:800;color:#0f172a;margin:0 0 6px;letter-spacing:-0.5px;">Selamat datang 👋</h2>
        <p style="color:#64748b;font-size:.875rem;margin:0;">Masuk ke portal SIPEER Universitas Diponegoro</p>
      </div>

      {{-- Slot: form --}}
      {{ $slot }}

      {{-- Footer note --}}
      <p style="margin-top:32px;text-align:center;color:#94a3b8;font-size:.7rem;line-height:1.7;">
        &copy; 2026 SIPEER Universitas Diponegoro<br>
        Direktorat Reputasi, Kemitraan, dan Konektivitas Global (DRKKG)
      </p>
    </div>

  </div>{{-- end .gl-right --}}

</div>{{-- end wrapper --}}

</body>
</html>
