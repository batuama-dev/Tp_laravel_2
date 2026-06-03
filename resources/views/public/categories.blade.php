{{--
    EXERCICE — Questions 1 & 7 : Liste des catégories (route categories.index)
    Liens "Voir tous les articles" → route('articles.index').
--}}
@extends('app')

@section('title', 'Catégories — Le Blog')

@section('content')
<div class="page-header">
        <div class="page-tag">Explorer</div>
        <h1 class="page-title">Catégories</h1>
        <p class="page-desc">Parcourez notre contenu organisé en {{ $categories->count() }} thématiques distinctes, chacune explorée avec rigueur
            et passion.</p>
    </div>

    <!-- HERO GRID -->
    <div class="cats-hero">
        @foreach($categories as $category)
        <a href="#" class="cat-hero-card">
            <div class="ch-num">{{ sprintf('%02d', $loop->iteration) }}</div>
            <div>
                <div class="ch-name">{{ $category->name }}</div>
                <div class="ch-count">{{ $category->posts_count }} articles</div>
                <div class="ch-arrow">→</div>
            </div>
        </a>
        @endforeach
    </div>
@endsection
