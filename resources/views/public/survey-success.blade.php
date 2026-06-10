<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Terima Kasih – SIPEER UNDIP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
*, *::before, *::after { box-sizing: border-box; font-family: 'Montserrat', sans-serif; }
body { margin: 0; padding: 0; background: #f0f4f8; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; }
</style>
</head>
<body>
<div style="max-width:480px;width:100%;padding:24px 16px;text-align:center;">
    <div style="background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:40px 32px;box-shadow:0 4px 20px rgba(0,0,0,.07);">

        <div style="width:72px;height:72px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <svg width="36" height="36" fill="none" stroke="#16a34a" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0 0 10px;letter-spacing:-0.5px;">Nominasi Terkirim!</h1>
        <p style="font-size:.875rem;color:#64748b;line-height:1.7;margin:0 0 24px;">
            Terima kasih telah mengirimkan nominasi akademisi peer.<br>
            Data Anda telah berhasil diterima dengan status <strong style="color:#1d4ed8;">Submitted</strong> dan akan diverifikasi oleh tim DRKKG Universitas Diponegoro.
        </p>

        <div style="background:#f8fafc;border-radius:8px;padding:14px 16px;font-size:.8rem;color:#475569;text-align:left;margin-bottom:24px;border:1px solid #e2e8f0;">
            <p style="margin:0 0 6px;font-weight:600;color:#1e293b;">Yang terjadi selanjutnya:</p>
            <ol style="margin:0;padding-left:18px;line-height:1.8;">
                <li>Tim DRKKG akan mereview data nominasi Anda</li>
                <li>Data akan divalidasi dan diverifikasi kebenarannya</li>
                <li>Nominasi yang valid akan digunakan dalam proses QS Academic Survey</li>
            </ol>
        </div>

        <a href="{{ route('public.survey.show') }}"
           style="display:inline-flex;align-items:center;gap:8px;background:#F37021;color:#fff;text-decoration:none;border-radius:8px;padding:10px 22px;font-size:.85rem;font-weight:700;box-shadow:0 2px 8px rgba(243,112,33,.3);">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Kirim Nominasi Lain
        </a>
    </div>

    <p style="color:#94a3b8;font-size:.7rem;margin-top:24px;line-height:1.6;">
        &copy; 2026 SIPEER Universitas Diponegoro<br>
        Direktorat Reputasi, Kemitraan, dan Konektivitas Global (DRKKG)
    </p>
</div>
</body>
</html>
