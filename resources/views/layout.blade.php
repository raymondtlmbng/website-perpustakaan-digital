<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perpustakaan SMA Negeri 1 Makale</title>
  <link rel="icon" href="/images/logo.jfif">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --ink:#1F2430; --muted:#6B7280; --bg:#F6F7F9; --line:#E3E6EB;
            --primary:#243B6B; --primary-dark:#1A2B50; --ada:#2F7D5B; }
    body { background:var(--bg); color:var(--ink); font-family:'Plus Jakarta Sans',system-ui,sans-serif; }
    h1,h2,h3,h4,.brand { font-family:'Lora',Georgia,serif; font-weight:600; letter-spacing:-.01em; }
    h1 { font-size:1.9rem; }

    .topbar { background:#fff; border-bottom:1px solid var(--line); position:sticky; top:0; z-index:10; }
    .brand { color:var(--primary); font-size:1.2rem; text-decoration:none; }
    .nav-links a { color:var(--muted); text-decoration:none; font-weight:500; font-size:.95rem;
                   padding-bottom:2px; border-bottom:2px solid transparent; }
    .nav-links a:hover { color:var(--ink); }
    .nav-links a.aktif { color:var(--primary); border-bottom-color:var(--primary); }
    .btn-keluar { background:#fff; border:1px solid var(--line); color:var(--muted); border-radius:8px; font-size:.9rem; }
    .btn-keluar:hover { color:var(--ink); border-color:var(--muted); }

    .btn-kuning { background:var(--primary); color:#fff; border:0; border-radius:8px; font-weight:600; }
    .btn-kuning:hover, .btn-kuning:focus { background:var(--primary-dark); color:#fff; }
    .btn-garis { background:#fff; color:var(--primary); border:1px solid var(--primary); border-radius:8px; font-weight:600; }
    .btn-garis:hover { background:var(--primary); color:#fff; }

    .form-control, .form-select { border-radius:8px; border-color:var(--line); }
    .form-control:focus, .form-select:focus { border-color:var(--primary); box-shadow:0 0 0 .2rem rgba(36,59,107,.15); }
    .alert-warning { background:#FFF9E8; border:1px solid #EFDDA6; color:var(--ink); border-radius:10px; }
    .table th { font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--muted); font-weight:600; }

    .buku { background:#fff; border:1px solid var(--line); border-radius:12px; overflow:hidden; height:100%;
            transition:box-shadow .2s, transform .2s; }
    .buku:hover { box-shadow:0 8px 24px rgba(31,36,48,.08); transform:translateY(-3px); }
    .sampul { aspect-ratio:2/3; background:#E9ECF1; }
    .sampul img { width:100%; height:100%; object-fit:cover; display:block; }
    .sampul-kosong { height:100%; display:flex; align-items:flex-end; padding:14px; color:#fff;
                     font-family:'Lora',serif; font-size:1.05rem; line-height:1.3; }
    .buku-info { padding:12px 14px 14px; }
    .buku-judul { font-weight:600; line-height:1.3; min-height:2.6em; overflow:hidden;
                  display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; }
    .buku-meta { color:var(--muted); font-size:.85rem; }
    .status { font-size:.8rem; font-weight:600; display:inline-flex; align-items:center; gap:6px; }
    .status::before { content:''; width:8px; height:8px; border-radius:50%; background:currentColor; }
    .status.ada { color:var(--ada); }
    .status.habis { color:var(--muted); }
  </style>
</head>
<body>
  <nav class="topbar d-print-none">
    <div class="container d-flex flex-wrap align-items-center gap-3 gap-md-4 py-3">
      <a href="/" class="brand me-auto d-flex align-items-center gap-2">
        <img src="/images/logo.jfif" alt="Logo SMA Negeri 1 Makale" height="36">
        <span>Perpustakaan SMAN 1 Makale</span>
      </a>
      @auth
        <div class="nav-links d-flex flex-wrap align-items-center gap-3">
          <a href="/buku" class="{{ request()->is('buku*') ? 'aktif' : '' }}">Katalog</a>
          @if(auth()->user()->role === 'anggota')
            <a href="/pinjaman-saya" class="{{ request()->is('pinjaman-saya') ? 'aktif' : '' }}">Pinjaman saya</a>
          @endif
          @can('kelola')
            <a href="/anggota" class="{{ request()->is('anggota*') ? 'aktif' : '' }}">Anggota</a>
            <a href="/pinjam" class="{{ request()->is('pinjam', 'pinjam/*') ? 'aktif' : '' }}">Peminjaman</a>
            <a href="/laporan" class="{{ request()->is('laporan') ? 'aktif' : '' }}">Laporan</a>
          @endcan
          @can('admin')
            <a href="/akun" class="{{ request()->is('akun*') ? 'aktif' : '' }}">Akun</a>
          @endcan
        </div>
        <form method="post" action="/logout">
          @csrf
          <button class="btn btn-sm btn-keluar">Keluar</button>
        </form>
      @endauth
    </div>
  </nav>

  <main class="container py-4 py-md-5">
    @if(session('pesan'))
      <div class="alert alert-warning">{{ session('pesan') }}</div>
    @endif
    @yield('isi')
  </main>
</body>
</html>