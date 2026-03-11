<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .card { border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card img { width: 100%; height: 200px; object-fit: cover; }
        .card-body { padding: 1rem; }
        .card-title { font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem; }
        .card-text { color: #555; font-size: 0.9rem; }
        .card-date { color: #999; font-size: 0.8rem; margin-top: 10px; display: block; }
        button { padding: 0.5rem 1rem; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #c82333; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Selamat Datang, {{ Auth::user()->username }} </h1>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <h2>Produk Yang Tersedia</h2>
    
    @if($fotos->isEmpty())
        <p>Belum ada foto produk yang tersedia.</p>
    @else
        <div class="gallery">
            @foreach($fotos as $foto)
                <div class="card">
                    <img src="{{ Storage::url($foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}">
                    <div class="card-body">
                        <div class="card-title">{{ $foto->judul_foto }}</div>                        <div class="card-text">Rp {{ number_format($foto->harga, 0, ',', '.') }}</div>                        <div class="card-text">{{ $foto->deskripsi_foto }}</div>
                        <small class="card-date">Upload {{ $foto->created_at->format('d M Y') }}</small>
                        <a href="{{ route('fotos.show', $foto->id) }}" class="btn" style="background:#007bff; color:white; display:block; text-align:center; margin-top:10px; text-decoration:none; padding:5px;">Lihat </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</body>
</html>
