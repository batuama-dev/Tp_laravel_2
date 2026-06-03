{{--
    EXERCICE — Questions 1 & 7 : Liste des articles (route articles.index)
    Contenu statique ; les liens vers le détail utilisent route('articles.show', $slug).
--}}
@extends('app')

@section('title', 'Articles — Le Blog')

@section('content')
<div class="page-header">
        <div class="page-tag">Blog</div>
        <h1 class="page-title">Tous les articles</h1>
        <p class="page-count">{{ $totalArticles }} articles publiés dans {{ $totalCategories }} catégories</p>
    </div>

    <div class="filters-bar">
        <div class="search-wrap">
            <input type="search" placeholder="Rechercher un article...">
        </div>
        <div class="filter-cats">
            <a href="{{ route('articles.index') }}" class="cat-pill active">Tout</a>
            @foreach($categories->take(5) as $category)
                <a href="#" class="cat-pill">{{ $category->name }}</a>
            @endforeach
        </div>
        <select class="sort-select">
            <option>Plus récents</option>
            <option>Plus anciens</option>
            <option>Plus commentés</option>
        </select>
    </div>

    <div class="main-layout">
        <div class="articles-col">
            <div class="articles-list">
                @foreach($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="article-item">
                    <div>
                        <div class="ai-cat">{{ $article->category->name }}</div>
                        <div class="ai-title">{{ $article->title }}</div>
                        <div class="ai-excerpt">{{ \Illuminate\Support\Str::limit($article->content, 150) }}</div>
                        <div class="ai-meta">
                            <span>{{ $article->user->name }}</span>
                            <span>{{ $article->created_at->translatedFormat('d F Y') }}</span>
                            <span>{{ $article->comments_count }} commentaires</span>
                        </div>
                    </div>
                    <div class="ai-thumb c{{ ($loop->index % 5) + 1 }}">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($article->title, 0, 1)) }}</div>
                </a>
                @endforeach
            </div>
            <div class="pagination">
                <a href="#" class="page-btn active">1</a>
                <a href="#" class="page-btn">2</a>
                <a href="#" class="page-btn">3</a>
                <a href="#" class="page-btn">4</a>
                <a href="#" class="page-btn">5</a>
                <a href="#" class="page-btn">→</a>
            </div>
        </div>

        <aside class="sidebar-col">
            <div class="sidebar-block">
                <div class="sidebar-label">Catégories</div>
                @foreach($categories as $category)
                <a href="#" class="cat-item">{{ $category->name }} <span class="cat-count">{{ $category->posts_count }} articles</span></a>
                @endforeach
            </div>

            <div class="sidebar-block">
                <div class="sidebar-label">Articles populaires</div>
                <a href="{{ route('articles.show', 'excepturi-eligendi-aliquid-iste-laboriosam') }}" class="popular-item">
                    <div class="pop-num">01</div>
                    <div>
                        <div class="pop-title">Excepturi eligendi aliquid iste laboriosam</div>
                        <div class="pop-cat">Optio</div>
                    </div>
                </a>
                <a href="{{ route('articles.show', 'excepturi-eligendi-aliquid-iste-laboriosam') }}" class="popular-item">
                    <div class="pop-num">02</div>
                    <div>
                        <div class="pop-title">Aut repellat ut qui et</div>
                        <div class="pop-cat">Aperiam</div>
                    </div>
                </a>
                <a href="{{ route('articles.show', 'excepturi-eligendi-aliquid-iste-laboriosam') }}" class="popular-item">
                    <div class="pop-num">03</div>
                    <div>
                        <div class="pop-title">Blanditiis commodi qui iure optio</div>
                        <div class="pop-cat">Dignissimos</div>
                    </div>
                </a>
                <a href="{{ route('articles.show', 'excepturi-eligendi-aliquid-iste-laboriosam') }}" class="popular-item">
                    <div class="pop-num">04</div>
                    <div>
                        <div class="pop-title">Veritatis ut corrupti minus harum</div>
                        <div class="pop-cat">Optio</div>
                    </div>
                </a>
                <a href="{{ route('articles.show', 'excepturi-eligendi-aliquid-iste-laboriosam') }}" class="popular-item">
                    <div class="pop-num">05</div>
                    <div>
                        <div class="pop-title">Sed laudantium facilis dolore non sunt</div>
                        <div class="pop-cat">Tenetur</div>
                    </div>
                </a>
            </div>

            <div class="sidebar-block">
                <div class="sidebar-label">Tags</div>
                <div class="tag-cloud">
                    <a href="#" class="tag">Vitae</a>
                    <a href="#" class="tag">Eligendi</a>
                    <a href="#" class="tag">Laboriosam</a>
                    <a href="#" class="tag">Optio</a>
                    <a href="#" class="tag">Soluta</a>
                    <a href="#" class="tag">Repellat</a>
                    <a href="#" class="tag">Blanditiis</a>
                    <a href="#" class="tag">Veniam</a>
                </div>
            </div>
        </aside>
    </div>
@endsection
