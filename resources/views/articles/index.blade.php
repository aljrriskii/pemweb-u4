@extends('layouts.app')

@section('title', 'Daftar Artikel')

@section('content')
<style>
    .articles-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.75rem;
    }

    .articles-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.9rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .articles-header h2 {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        color: #0f172a;
    }

    .btn-dark {
        display: inline-block;
        background: #0f172a;
        color: #ffffff;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: 1px solid #0f172a;
        transition: opacity 0.15s ease;
    }

    .btn-dark:hover {
        opacity: 0.88;
    }

    .flash-msg {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 0.7rem 1rem;
        font-size: 0.875rem;
        margin-bottom: 1.15rem;
    }

    .article-rows {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .article-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.9rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .article-row:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }

    .article-row-info {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }

    .article-row-info a {
        color: #0f172a;
        font-weight: 600;
        font-size: 0.96rem;
        text-decoration: none;
    }

    .article-row-info a:hover {
        color: #2563eb;
    }

    .article-row-info small {
        color: #64748b;
        font-size: 0.8rem;
    }

    .article-row-actions {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .btn-outline-sm {
        display: inline-block;
        background: transparent;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.35rem 0.75rem;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .btn-outline-sm:hover {
        border-color: #94a3b8;
        background: #f1f5f9;
        color: #0f172a;
    }

    .btn-danger-sm {
        background: #ffffff;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 0.35rem 0.75rem;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-danger-sm:hover {
        background: #fef2f2;
        border-color: #f87171;
    }

    .pager {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-top: 1.35rem;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
        font-size: 0.84rem;
        color: #64748b;
    }

    .pager a {
        color: #0f172a;
        text-decoration: none;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #ffffff;
    }

    .pager a:hover {
        background: #f1f5f9;
    }

    .pager .disabled {
        color: #94a3b8;
        padding: 0.35rem 0.75rem;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
    }

    .empty-box {
        padding: 2rem;
        text-align: center;
        color: #64748b;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        font-size: 0.92rem;
    }
</style>

<section class="articles-panel">
    <div class="articles-header">
        <h2>Daftar Artikel</h2>
        <a href="{{ route('articles.create') }}" class="btn-dark">+ Artikel Baru</a>
    </div>

    @if (session('success'))
        <div class="flash-msg">{{ session('success') }}</div>
    @endif

    @if ($articles->isNotEmpty())
        <ul class="article-rows">
            @foreach ($articles as $article)
                <li class="article-row">
                    <div class="article-row-info">
                        <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                        <small>oleh {{ $article->user->name }}</small>
                    </div>

                    @if ($article->user_id === auth()->id())
                        <div class="article-row-actions">
                            <a href="{{ route('articles.edit', $article) }}" class="btn-outline-sm">Edit</a>

                            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-sm">Hapus</button>
                            </form>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>

        @if ($articles->hasPages())
            <div class="pager">
                @if ($articles->onFirstPage())
                    <span class="disabled">&laquo; Sebelumnya</span>
                @else
                    <a href="{{ $articles->previousPageUrl() }}">&laquo; Sebelumnya</a>
                @endif

                <span>Halaman {{ $articles->currentPage() }} dari {{ $articles->lastPage() }}</span>

                @if ($articles->hasMorePages())
                    <a href="{{ $articles->nextPageUrl() }}">Berikutnya &raquo;</a>
                @else
                    <span class="disabled">Berikutnya &raquo;</span>
                @endif
            </div>
        @endif
    @else
        <div class="empty-box">Belum ada artikel yang dipublikasikan.</div>
    @endif
</section>
@endsection
