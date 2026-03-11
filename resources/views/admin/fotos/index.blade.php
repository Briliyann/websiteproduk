<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Foto Produk - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #64748b;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --danger: #ef4444;
            --warning: #f59e0b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); padding: 2rem; }
        .container { max-width: 1200px; margin: 0 auto; }
        
        /* Header */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-title { font-size: 1.5rem; font-weight: 700; color: var(--text-main); }
        .breadcrumb { font-size: 0.875rem; color: var(--text-muted); text-decoration: none; margin-bottom: 0.5rem; display: block; }
        
        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; border-radius: 8px; font-weight: 500; font-size: 0.875rem; text-decoration: none; transition: all 0.2s; border: 1px solid transparent; cursor: pointer; }
        .btn-primary { background-color: var(--primary); color: white; }
        .btn-primary:hover { background-color: var(--primary-hover); }
        .btn-warning { background-color: #fffbeb; color: #b45309; border-color: #fcd34d; }
        .btn-warning:hover { background-color: #fef3c7; }
        .btn-danger { background-color: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .btn-danger:hover { background-color: #fee2e2; }
        .btn-sm { padding: 0.4rem 0.75rem; font-size: 0.8rem; }

        /* Card & Table */
        .card { background: var(--bg-card); border-radius: 12px; box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1); border: 1px solid var(--border); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead { background-color: #f8fafc; border-bottom: 1px solid var(--border); }
        th { padding: 1rem 1.5rem; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--secondary); }
        td { padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        .thumbnail { width: 48px; height: 48px; border-radius: 6px; object-fit: cover; border: 1px solid var(--border); }
        
        /* Alerts */
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; }
        .alert-success { background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="breadcrumb">← Kembali ke Dashboard</a>
                <h1 class="page-title">Kelola Foto Produk</h1>
            </div>
            <a href="{{ route('admin.fotos.create') }}" class="btn btn-primary">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Produk
            </a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Foto</th>
                        <th width="25%">Produk</th>
                        <th width="15%">Harga</th>
                        <th width="30%">Deskripsi</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fotos as $foto)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ Storage::url($foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}" class="thumbnail">
                        </td>
                        <td style="font-weight: 500;">{{ $foto->judul_foto }}</td>
                        <td style="font-family: monospace;">Rp {{ number_format($foto->harga, 0, ',', '.') }}</td>
                        <td style="color: var(--text-muted); font-size: 0.9rem;">{{ Str::limit($foto->deskripsi_foto, 50) }}</td>
                        <td>
                            <div style="display:flex; gap: 0.5rem;">
                                <a href="{{ route('admin.fotos.edit', $foto->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.fotos.destroy', $foto->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                            Belum ada data produk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
