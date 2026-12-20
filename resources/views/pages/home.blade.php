@extends('layouts.app')

@section('title', 'Beranda - Warta Kampus')

@section('content')
<style>
    .hero-panel {
        background: #0f172a;
        color: #f8fafc;
        border-radius: 14px;
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
        border: 1px solid #1e293b;
    }

    .hero-eyebrow {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 0.6rem;
    }

    .hero-panel h2 {
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        margin: 0 0 0.65rem 0;
        color: #ffffff;
    }

    .hero-panel p {
        color: #cbd5e1;
        font-size: 0.95rem;
        line-height: 1.6;
        max-width: 600px;
        margin: 0 0 1.25rem 0;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        align-items: center;
    }

    .btn-primary-clean {
        display: inline-block;
        background: #ffffff;
        color: #0f172a;
        padding: 0.55rem 1.1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: opacity 0.15s ease;
    }

    .btn-primary-clean:hover {
        opacity: 0.88;
    }

    .btn-ghost-clean {
        display: inline-block;
        background: transparent;
        color: #e2e8f0;
        border: 1px solid #334155;
        padding: 0.55rem 1.1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: border-color 0.15s ease, color 0.15s ease;
    }

    .btn-ghost-clean:hover {
        border-color: #64748b;
        color: #ffffff;
    }

    .section-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 1.1rem;
        padding-bottom: 0.65rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .section-head h3 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .section-head span {
        font-size: 0.8rem;
        color: #64748b;
    }

    .news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.25rem;
    }

    .news-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .news-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        border-color: #cbd5e1;
    }

    .news-thumb {
        width: 100%;
        height: 165px;
        object-fit: cover;
        display: block;
        background: #f1f5f9;
    }

    .news-content {
        padding: 1rem 1.1rem 1.15rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .news-meta {
        font-size: 0.76rem;
        color: #64748b;
        margin-bottom: 0.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        align-items: center;
    }

    .news-title {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.4;
        margin: 0 0 0.5rem 0;
    }

    .news-title a {
        color: #0f172a;
        text-decoration: none;
    }

    .news-title a:hover {
        color: #2563eb;
    }

    .news-excerpt {
        font-size: 0.86rem;
        color: #475569;
        line-height: 1.55;
        margin: 0 0 1rem 0;
        flex: 1;
    }

    .news-link {
        font-size: 0.84rem;
        font-weight: 600;
        color: #0f172a;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        margin-top: auto;
    }

    .news-link:hover {
        color: #2563eb;
    }

    .empty-state {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        color: #64748b;
        font-size: 0.92rem;
    }
</style>

<section class="hero-panel">
    <span class="hero-eyebrow">Portal Informasi</span>
    <h2>Warta Terkini &amp; Artikel Pilihan</h2>
    @guest
        <p>
            Kumpulan berita dan publikasi terbaru. Masuk ke akun Anda untuk mulai menulis,
            menyunting, dan mengelola artikel.
        </p>
        <div class="hero-actions">
            <a href="{{ route('login') }}" class="btn-primary-clean">Masuk</a>
            <a href="{{ route('register') }}" class="btn-ghost-clean">Daftar Akun</a>
        </div>
    @endguest

    @auth
        <p>
            Halo, <strong>{{ auth()->user()->name }}</strong>. Anda dapat langsung menambahkan
            atau memperbarui artikel dari halaman manajemen berita.
        </p>
        <div class="hero-actions">
            <a href="{{ route('articles.create') }}" class="btn-primary-clean">+ Tulis Artikel</a>
            <a href="{{ route('articles.index') }}" class="btn-ghost-clean">Kelola Artikel</a>
        </div>
    @endauth
</section>

<section>
    <div class="section-head">
        <h3>Rilis Terbaru</h3>
        <span>{{ $articles->count() }} artikel ditampilkan</span>
    </div>

    @if ($articles->isNotEmpty())
        <div class="news-grid">
            @foreach ($articles as $article)
                <article class="news-card">
                    <img
                        class="news-thumb"
                        src="{{ $article->image_url }}"
                        alt="Gambar {{ $article->title }}"
                    >
                    <div class="news-content">
                        <div class="news-meta">
                            <span>{{ $article->created_at->format('d M Y') }}</span>
                            <span>&middot;</span>
                            <span>{{ $article->user->name }}</span>
                        </div>
                        <h4 class="news-title">
                            <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                        </h4>
                        <p class="news-excerpt">
                            {{ \Illuminate\Support\Str::limit($article->body, 115) }}
                        </p>
                        <a class="news-link" href="{{ route('articles.show', $article) }}">
                            Baca selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            Belum ada berita yang dipublikasikan.
            @auth
                <div style="margin-top: 0.75rem;">
                    <a href="{{ route('articles.create') }}" class="btn-primary-clean" style="background:#0f172a;color:#fff;">
                        Tambah Artikel Pertama
                    </a>
                </div>
            @endauth
        </div>
    @endif
</section>
@endsection
