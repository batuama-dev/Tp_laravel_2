{{--
    EXERCICE — Questions 3, 6 & 7 : Gestion des articles (route dashboard.articles)
    @section('topbar_actions') : boutons injectés dans la topbar (layout dashboard).
--}}
@extends('dashboard')

@section('title', 'Articles — Dashboard')
@section('page_title', 'Articles')

@section('topbar_actions')
<button class="btn btn-primary" onclick="document.getElementById('createModal').classList.add('open')">+
    Nouvel article</button>
@endsection

@section('content')
<div class="toolbar">
                <input type="search" class="search-input" placeholder="Rechercher un article...">
                <select class="filter">
                    <option>Toutes les catégories</option>
                    <option>Vitae</option>
                    <option>Dignissimos</option>
                    <option>Optio</option>
                    <option>Aperiam</option>
                    <option>Tenetur</option>
                </select>
                <select class="filter">
                    <option>Tous les statuts</option>
                    <option>Publié</option>
                    <option>Brouillon</option>
                </select>
            </div>

            <div class="panel">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Auteur</th>
                            <th>Statut</th>
                            <th>Publié le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                        <tr>
                            <td class="text-muted">{{ $article->id }}</td>
                            <td class="truncate">{{ $article->title }}</td>
                            <td class="text-muted">{{ $article->category->name }}</td>
                            <td class="text-muted">{{ $article->user->name }}</td>
                            <td>
                                @if($article->published_at)
                                    <span class="badge badge-published">Publié</span>
                                @else
                                    <span class="badge badge-draft">Brouillon</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : '—' }}</td>
                            <td>
                                <div class="actions"><button class="btn btn-edit"
                                        onclick="openEdit()">Éditer</button><button
                                        class="btn btn-danger">Suppr.</button></div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <button class="page-btn">4</button>
                    <button class="page-btn">5</button>
                    <button class="page-btn">→</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CREATE MODAL -->
    <div class="modal-overlay" id="createModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Nouvel article</div>
                <button class="modal-close"
                    onclick="document.getElementById('createModal').classList.remove('open')">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Titre <span class="required">*</span></label>
                    <input type="text" class="form-control" name="title" placeholder="Titre de l'article"
                        required>
                </div>
                <div class="form-group">
                    <label class="form-label">Slug</label>
                    <input type="text" class="form-control" name="slug" placeholder="slug-de-l-article">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Catégorie <span class="required">*</span></label>
                        <select class="form-control" name="category_id" required>
                            <option value="">— Choisir —</option>
                            <option value="1">Vitae</option>
                            <option value="2">Dignissimos</option>
                            <option value="3">Optio</option>
                            <option value="4">Aperiam</option>
                            <option value="5">Tenetur</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Auteur <span class="required">*</span></label>
                        <select class="form-control" name="user_id" required>
                            <option value="">— Choisir —</option>
                            <option value="6">Annetta Runolfsson</option>
                            <option value="132">Jacklyn Lueilwitz</option>
                            <option value="186">Dr. Travon Kirlin</option>
                            <option value="246">Mrs. Tia Lemke</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Contenu <span class="required">*</span></label>
                    <textarea class="form-control" name="content" placeholder="Contenu de l'article..." required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Date de publication</label>
                    <input type="datetime-local" class="form-control" name="published_at">
                    <small style="color:var(--muted);font-size:0.72rem;margin-top:0.3rem">Laisser vide pour enregistrer
                        en brouillon</small>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-ghost"
                    onclick="document.getElementById('createModal').classList.remove('open')">Annuler</button>
                <button class="btn btn-primary">Créer l'article</button>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Modifier l'article</div>
                <button class="modal-close"
                    onclick="document.getElementById('editModal').classList.remove('open')">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Titre <span class="required">*</span></label>
                    <input type="text" class="form-control" name="title"
                        value="Sed molestiae omnis ratione ea enim ea" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Slug</label>
                    <input type="text" class="form-control" name="slug"
                        value="sed-molestiae-omnis-ratione-ea-enim-ea-2071">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Catégorie <span class="required">*</span></label>
                        <select class="form-control" name="category_id" required>
                            <option value="1" selected>Vitae</option>
                            <option value="2">Dignissimos</option>
                            <option value="3">Optio</option>
                            <option value="4">Aperiam</option>
                            <option value="5">Tenetur</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Auteur <span class="required">*</span></label>
                        <select class="form-control" name="user_id" required>
                            <option value="6" selected>Annetta Runolfsson</option>
                            <option value="132">Jacklyn Lueilwitz</option>
                            <option value="186">Dr. Travon Kirlin</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Contenu <span class="required">*</span></label>
                    <textarea class="form-control" name="content" required>Aut amet eum voluptatem voluptatem quibusdam tempore. Quod non delectus iste. Quos quo et qui. Ullam adipisci deserunt sit velit quam quia consequatur.</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Date de publication</label>
                    <input type="datetime-local" class="form-control" name="published_at" value="2012-01-21T16:27">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-ghost"
                    onclick="document.getElementById('editModal').classList.remove('open')">Annuler</button>
                <button class="btn btn-primary">Sauvegarder</button>
            </div>
        </div>
    </div>

    <script>
        function openEdit() {
            document.getElementById('editModal').classList.add('open');
        }
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', e => {
                if (e.target === overlay) overlay.classList.remove('open');
            });
        });
    </script>
@endsection
