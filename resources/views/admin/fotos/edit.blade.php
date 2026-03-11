<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #f59e0b; /* Amber for Warning/Edit */
            --primary-hover: #d97706;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); padding: 2rem; display: flex; justify-content: center; min-height: 100vh; }
        .container { width: 100%; max-width: 500px; }
        
        .card { background: var(--bg-card); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow); border: 1px solid var(--border); }
        .header { text-align: center; margin-bottom: 2rem; }
        .title { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; }
        .subtitle { color: var(--text-muted); font-size: 0.875rem; }
        
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-weight: 500; font-size: 0.9rem; margin-bottom: 0.5rem; color: var(--text-main); }
        input[type="text"], input[type="number"], textarea, input[type="file"] {
            width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 0.95rem; transition: border-color 0.2s;
        }
        input:focus { outline: none; border-color: var(--primary); ring: 2px solid var(--primary); }
        
        .btn { width: 100%; padding: 0.875rem; background-color: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: background 0.2s; margin-top: 1rem; }
        .btn:hover { background-color: var(--primary-hover); }
        
        .back-link { display: inline-flex; align-items: center; color: var(--text-muted); text-decoration: none; font-size: 0.875rem; margin-bottom: 1.5rem; }
        .back-link:hover { color: var(--text-main); }

        .current-img { margin-top: 0.5rem; width: 120px; border-radius: 8px; border: 1px solid var(--border); display: block; }
        .img-hint { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; }
        
        .alert-error { background-color: #fef2f2; color: #b91c1c; padding: 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1.5rem; border: 1px solid #fecaca; }
        .alert-error ul { padding-left: 1.25rem; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('admin.fotos.index') }}" class="back-link">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Batal
        </a>

        <div class="card">
            <div class="header">
                <h1 class="title">Edit Produk</h1>
                <p class="subtitle">Perbarui informasi produk di katalog</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.fotos.update', $foto->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="judul_foto" value="{{ old('judul_foto', $foto->judul_foto) }}" required>
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $foto->harga) }}" min="0" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi_foto" rows="3">{{ old('deskripsi_foto', $foto->deskripsi_foto) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Foto Saat Ini</label>
                    <img src="{{ Storage::url($foto->lokasi_file) }}" alt="Current" class="current-img">
                </div>

                <div class="form-group">
                    <label>Ganti Foto (Opsional)</label>
                    <input type="file" name="lokasi_file" accept="image/*" style="padding: 0.5rem; background: #f8fafc;">
                    <p class="img-hint">Biarkan kosong jika tidak ingin mengubah foto.</p>
                </div>

                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>
