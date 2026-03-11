<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $foto->judul_foto }} - Detail Produk</title>
    <!-- Import Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --surface: #ffffff;
            --background: #f3f4f6;
            --text-main: #111827;
            --text-secondary: #6b7280;
            --border: #e5e7eb;
            --danger: #ef4444;
            --success: #10b981;
            --radius: 12px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            line-height: 1.5;
            padding: 2rem;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Navigation */
        .nav-header {
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-main);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .back-link:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-1px);
        }

        /* Layout Grid */
        .main-grid {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 2rem;
            align-items: start;
        }

        /* Left Column: Product Photo & Info */
        .product-card {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            position: sticky;
            top: 2rem;
        }

        .image-wrapper {
            position: relative;
            background: #f9fafb;
            border-bottom: 1px solid var(--border);
            overflow: hidden;
        }

        .image-wrapper img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }

        .image-wrapper:hover img {
            transform: scale(1.05);
        }

        .product-details {
            padding: 1.5rem;
        }

        .badge-price {
            display: inline-block;
            background-color: #ecfdf5;
            color: var(--success);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            border: 1px solid #d1fae5;
        }

        .product-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--text-main);
            line-height: 1.2;
        }

        .product-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .meta-user {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
        }

        .author-avatar-small {
            width: 24px;
            height: 24px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        /* Right Column: Comments */
        .comments-card {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 2rem;
            min-height: 600px;
        }

        .section-header {
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .comment-count {
            background: var(--background);
            padding: 0.25rem 0.75rem;
            border-radius: 99px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
        }

        /* Comment Form */
        .comment-input-area {
            margin-bottom: 2.5rem;
            position: relative;
        }

        .comment-input-area textarea {
            width: 100%;
            padding: 1rem;
            background: #f9fafb;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-family: inherit;
            resize: vertical;
            transition: all 0.2s;
            outline: none;
            min-height: 100px;
        }

        .comment-input-area textarea:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-submit {
            margin-top: 0.75rem;
            padding: 0.6rem 1.25rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
        }

        /* Comments List */
        .comment-item {
            display: flex;
            gap: 1rem;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .comment-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
            flex-shrink: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .comment-content {
            flex: 1;
        }

        .comment-meta {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .author-name {
            font-weight: 600;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .role-badge {
            font-size: 0.65rem;
            text-transform: uppercase;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
            letter-spacing: 0.025em;
        }
        
        .role-admin { background: #fffbeb; color: #b45309; border: 1px solid #fcd34d; }
        .role-user { background: #f3f4f6; color: #4b5563; }

        .time-ago {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        .comment-body {
            color: #374151;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0.75rem;
        }

        .actions {
            display: flex;
            gap: 1rem;
        }

        .btn-link {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            padding: 0;
            transition: color 0.2s;
        }

        .btn-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        /* Reply Styles */
        .replies-wrapper {
            margin-top: 1rem;
            margin-left: -50px; /* Pull back to align with main content if desired, or keep nested */
            padding-left: 0;
        }
        
        /* Better visual nesting */
        .replies-nested {
            margin-top: 1rem;
            background: #f9fafb;
            border-radius: 12px;
            padding: 1rem;
        }

        .reply-form-container {
            margin-top: 1rem;
            display: none;
        }
        
        .reply-input-small {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #6ee7b7;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            .product-card {
                position: static;
                display: flex; /* Horizontal card on tablet? or Stacked? */
                flex-direction: column;
            }
            .comments-card {
                min-height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header / Nav -->
        <div class="nav-header">
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="back-link">
                    &larr; Dashboard Admin
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="back-link">
                    &larr; Kembali ke Katalog
                </a>
            @endif
        </div>

        @if(session('success'))
            <div class="alert-success">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="main-grid">
            <!-- Left Column: Product Details -->
            <div class="product-card">
                <div class="image-wrapper">
                    <img src="{{ Storage::url($foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}">
                </div>
                <div class="product-details">
                    <div class="badge-price">
                        Rp {{ number_format($foto->harga, 0, ',', '.') }}
                    </div>
                    <h1 class="product-title">{{ $foto->judul_foto }}</h1>
                    <p class="product-description">
                        {{ $foto->deskripsi_foto }}
                    </p>
                    <div class="meta">
                        <div class="meta-user">
                            <div class="author-avatar-small">
                                {{ substr(strtoupper($foto->user->username), 0, 1) }}
                            </div>
                            <span>{{ $foto->user->username }}</span>
                        </div>
                        <span>{{ $foto->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Comments -->
            <div class="comments-card">
                <div class="section-header">
                    <h2 class="section-title">Diskusi Produk</h2>
                    <span class="comment-count">{{ $comments->count() }} Diskusi</span>
                </div>

                <!-- Main Comment Form -->
                <form action="{{ route('fotos.komentar.store', $foto->id) }}" method="POST" class="comment-input-area">
                    @csrf
                    <textarea name="isi_komentar" placeholder="Apa pendapat Anda tentang produk ini?" required></textarea>
                    <button type="submit" class="btn-submit">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Kirim Komentar
                    </button>
                </form>

                <!-- Comment List -->
                <div class="comment-feed">
                    @foreach($comments as $comment)
                        <div class="comment-item">
                            <div class="avatar">
                                {{ substr(strtoupper($comment->user->username), 0, 1) }}
                            </div>
                            <div class="comment-content">
                                <div class="comment-meta">
                                    <div class="author-name">
                                        {{ $comment->user->username }}
                                        @if($comment->user->role === 'admin') 
                                            <span class="role-badge role-admin">Admin</span> 
                                        @endif
                                    </div>
                                    <span class="time-ago">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="comment-body">
                                    {{ $comment->isi_komentar }}
                                </div>
                                <div class="actions">
                                    <button class="btn-link" onclick="toggleReply('{{ $comment->id }}')">Balas</button>
                                </div>

                                <!-- Reply Form -->
                                <div id="reply-form-{{ $comment->id }}" class="reply-form-container">
                                    <form action="{{ route('fotos.komentar.store', $foto->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        <textarea name="isi_komentar" class="reply-input-small" rows="2" placeholder="Tulis balasan..." required></textarea>
                                        <button type="submit" class="btn-submit" style="padding: 0.4rem 1rem; font-size: 0.8rem;">Kirim Balasan</button>
                                    </form>
                                </div>

                                <!-- Replies List -->
                                @if($comment->replies->count() > 0)
                                    <div class="replies-nested">
                                        @foreach($comment->replies as $reply)
                                            <div class="comment-item" style="border:none; margin-bottom: 0.5rem; padding-bottom: 0;">
                                                <div class="avatar" style="width: 32px; height: 32px; font-size: 0.8rem; background: #9ca3af;">
                                                    {{ substr(strtoupper($reply->user->username), 0, 1) }}
                                                </div>
                                                <div class="comment-content">
                                                    <div class="comment-meta">
                                                        <div class="author-name">
                                                            {{ $reply->user->username }}
                                                            @if($reply->user->role === 'admin') 
                                                                <span class="role-badge role-admin">Admin</span> 
                                                            @endif
                                                        </div>
                                                        <span class="time-ago">{{ $reply->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <div class="comment-body">
                                                        {{ $reply->isi_komentar }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleReply(commentId) {
            const form = document.getElementById('reply-form-' + commentId);
            if (getComputedStyle(form).display === 'none') {
                form.style.display = 'block';
                form.querySelector('textarea').focus();
            } else {
                form.style.display = 'none';
            }
        }
    </script>
</body>
</html>
