<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Navigasi — Portal Kampus</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; margin: 0; }
        .container { max-width: 720px; margin: auto; background: #ffffff; padding: 32px; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #1e3a8a; font-size: 24px; border-bottom: 2px solid #e5e7eb; padding-bottom: 12px; }
        p.subtitle { color: #475569; font-size: 14px; margin-bottom: 24px; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
        .menu-card { display: block; text-decoration: none; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; padding: 18px; border-radius: 8px; transition: background 0.2s, transform 0.2s; }
        .menu-card:hover { background: #eff6ff; transform: translateY(-2px); }
        .menu-title { font-size: 16px; font-weight: bold; color: #0f172a; margin-bottom: 6px; }
        .menu-desc { font-size: 13px; color: #64748b; }
        .footer { margin-top: 28px; text-align: center; font-size: 13px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Portal Navigasi Terpadu — Portal Kampus</h1>
        <p class="subtitle">Pilih menu di bawah ini untuk mengakses halaman layanan informasi akademik.</p>

        <div class="menu-grid">
            <a href="{{ url('/') }}" class="menu-card">
                <div class="menu-title">Beranda Utama</div>
                <div class="menu-desc">Halaman awal aplikasi web Laravel Portal Kampus.</div>
            </a>

            <a href="{{ url('/kontak') }}" class="menu-card">
                <div class="menu-title">Kontak Resmi Kampus</div>
                <div class="menu-desc">Alamat kampus, nomor telepon, dan email layanan informasi akademik.</div>
            </a>
        </div>

        <div class="footer">
            Portal Kampus — Pemrograman Web 2 (Teknik Informatika)
        </div>
    </div>
</body>
</html>