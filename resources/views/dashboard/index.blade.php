{{--
    EXERCICE — Questions 1, 5, 6 & 7 : Accueil dashboard (route dashboard.index)
    @extends('dashboard') : layout admin uniquement — ne pas utiliser @extends('app').
    @section('page_title') : titre affiché dans la topbar (composant Question 3).
--}}
@extends('dashboard')

@section('title', 'Dashboard — Le Blog')
@section('page_title', 'Dashboard')

@section('content')
<div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Articles publiés</div>
                    <div class="stat-value">{{ $stats['posts'] }}</div>
                    <div class="stat-change">Total des articles</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-label">Commentaires</div>
                    <div class="stat-value">{{ $stats['comments'] }}</div>
                    <div class="stat-change">Total des commentaires</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-label">Utilisateurs</div>
                    <div class="stat-value">{{ $stats['users'] }}</div>
                    <div class="stat-change">Total des utilisateurs</div>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-label">Catégories</div>
                    <div class="stat-value">{{ $stats['categories'] }}</div>
                    <div class="stat-change">Total des catégories</div>
                </div>
            </div>

            <div class="dash-grid">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Articles récents</div>
                        <a href="{{ route('dashboard.articles') }}" class="panel-action">Voir tout →</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Catégorie</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPosts as $article)
                            <tr>
                                <td class="truncate">{{ $article->title }}</td>
                                <td class="text-muted">{{ $article->category->name }}</td>
                                <td>
                                    @if($article->published_at)
                                        <span class="badge badge-published">Publié</span>
                                    @else
                                        <span class="badge badge-draft">Brouillon</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Activité récente</div>
                    </div>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-dot green"></div>
                            <div>
                                <div class="activity-text">Nouvel article publié par <strong>Jacklyn Lueilwitz</strong>
                                </div>
                                <div class="activity-time">Il y a 2 heures</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-dot"></div>
                            <div>
                                <div class="activity-text">Nouveau commentaire sur <strong>Excepturi
                                        eligendi...</strong></div>
                                <div class="activity-time">Il y a 4 heures</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-dot orange"></div>
                            <div>
                                <div class="activity-text">Nouvel utilisateur inscrit : <strong>Mikel Lynch</strong>
                                </div>
                                <div class="activity-time">Il y a 6 heures</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-dot green"></div>
                            <div>
                                <div class="activity-text">Article modifié par <strong>Dr. Travon Kirlin</strong></div>
                                <div class="activity-time">Hier à 14:32</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-dot"></div>
                            <div>
                                <div class="activity-text">5 nouveaux commentaires en attente de modération</div>
                                <div class="activity-time">Hier à 09:15</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection
