<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #e0e7ff;
            --secondary: #64748b;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); padding: 2rem; }
        .container { max-width: 1200px; margin: 0 auto; }
        
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; }
        .brand { font-size: 1.5rem; font-weight: 800; letter-spacing: -0.05em; }
        .brand span { color: var(--primary); }
        
        .logout-btn { background: none; border: 1px solid var(--border); padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; color: var(--text-muted); transition: all 0.2s; font-size: 0.875rem; }
        .logout-btn:hover { background-color: #fee2e2; color: #b91c1c; border-color: #fecaca; }

        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem; }
        
        .nav-card { background: var(--bg-card); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border); text-decoration: none; color: inherit; transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column; height: 100%; }
        .nav-card:hover { transform: translateY(-2px); box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); border-color: var(--primary); }
        .nav-icon { width: 40px; height: 40px; background-color: var(--primary-light); color: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
        .nav-title { font-weight: 600; font-size: 1.1rem; margin-bottom: 0.25rem; }
        .nav-desc { font-size: 0.875rem; color: var(--text-muted); }

        .section-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; }
        
        .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.5rem; }
        .product-card { background: var(--bg-card); border-radius: 12px; overflow: hidden; border: 1px solid var(--border); display: flex; flex-direction: column; text-decoration: none; color: inherit; transition: all 0.2s; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: var(--primary); }
        .product-img { width: 100%; aspect-ratio: 4/3; object-fit: cover; background-color: #f8fafc; }
        .product-body { padding: 1rem; flex: 1; display: flex; flex-direction: column; }
        .product-name { font-weight: 600; font-size: 1rem; margin-bottom: 0.25rem; }
        .product-price { color: var(--primary); font-weight: 500; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .product-desc { font-size: 0.8rem; color: var(--text-muted); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        
        .empty-state { grid-column: 1/-1; text-align: center; padding: 4rem; color: var(--text-muted); background: var(--bg-card); border-radius: 12px; border: 1px dashed var(--border); }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="brand">Admin<span>Panel</span></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Keluar</button>
            </form>
        </header>

        <div class="dashboard-grid">
            <a href="{{ route('admin.dashboard') }}" class="nav-card">
                <div class="nav-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                </div>
                <div class="nav-title">Dashboard</div>
                <div class="nav-desc">Ringkasan aktivitas</div>
            </a>

            <a href="{{ route('admin.fotos.index') }}" class="nav-card">
                <div class="nav-icon" style="background-color: #ecfdf5; color: #059669;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="nav-title">Kelola Foto</div>
                <div class="nav-desc">Manajemen katalog produk</div>
            </a>
        </div>
        
        <h2 class="section-title">Preview Katalog Aktif</h2>

        <div class="gallery">
            @forelse($fotos as $foto)
            <a href="{{ route('admin.fotos.show', $foto->id) }}" class="product-card">
                <img src="{{ Storage::url($foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}" class="product-img">
                <div class="product-body">
                    <div class="product-name">{{ $foto->judul_foto }}</div>
                    <div class="product-price">Rp {{ number_format($foto->harga, 0, ',', '.') }}</div>
                    <div class="product-desc">{{ $foto->deskripsi_foto }}</div>
                    
                    
                </div>
            </a>
            @empty
            <div class="empty-state">
                <p>Belum ada produk yang diunggah.</p>
                <a href="{{ route('admin.fotos.create') }}" style="color: var(--primary); text-decoration: none; font-weight: 500; margin-top: 0.5rem; display: inline-block;">+ Tambah Produk Pertama</a>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>
