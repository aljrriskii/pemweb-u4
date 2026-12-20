@extends('layouts.app')

@section('title', $article->title)

@section('content')
<style>
    .article-detail {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }

    .article-detail-cover {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        display: block;
        background: #f1f5f9;
    }

    .article-detail-inner {
        padding: 1.75rem 2rem 2rem;
    }

    .article-detail-meta {
        font-size: 0.82rem;
        color: #64748b;
        margin-bottom: 0.65rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        align-items: center;
    }

    .article-detail-title {
        font-size: 1.65rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.3;
        color: #0f172a;
        margin: 0 0 1.25rem 0;
    }

    .article-detail-body {
        font-size: 0.98rem;
        line-height: 1.75;
        color: #334155;
        margin-bottom: 1.75rem;
    }

    .article-detail-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding-top: 1.15rem;
        border-top: 1px solid #e2e8f0;
        font-size: 0.86rem;
    }

    .article-detail-links {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .btn-link-clean {
        display: inline-block;
        color: #334155;
        text-decoration: none;
        padding: 0.4rem 0.85rem;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-weight: 500;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-link-clean:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .btn-edit-dark {
        display: inline-block;
        background: #0f172a;
        color: #ffffff;
        text-decoration: none;
        padding: 0.4rem 0.9rem;
        border-radius: 8px;
        font-weight: 600;
        transition: opacity 0.15s ease;
    }

    .btn-edit-dark:hover {
        opacity: 0.88;
    }
</style>

<article class="article-detail">
    <img src="{{ $article->image_url }}" alt="Gambar untuk {{ $article->title }}" class="article-detail-cover">

    <div class="article-detail-inner">
        <div class="article-detail-meta">
            <span>{{ $article->created_at->format('d M Y') }}</span>
            <span>&middot;</span>
            <span>Oleh {{ $article->user->name }}</span>
        </div>

        <h2 class="article-detail-title">{{ $article->title }}</h2>

        <div class="article-detail-body">
            {!! nl2br(e($article->body)) !!}
        </div>

        <div class="article-detail-footer">
            <div class="article-detail-links">
                <a href="{{ route('home') }}" class="btn-link-clean">&larr; Beranda</a>
                <a href="{{ route('articles.index') }}" class="btn-link-clean">Semua Artikel</a>
            </div>

            @auth
                @if ($article->user_id === auth()->id())
                    <a href="{{ route('articles.edit', $article) }}" class="btn-edit-dark">Edit Artikel</a>
                @endif
            @endauth
        </div>
    </div>
</article>
@endsection
