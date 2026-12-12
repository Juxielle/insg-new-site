@extends('layouts.admin')

@section('title', 'Concours')
@section('breadcrumbs')
    <span class="admin-breadcrumb-sep">›</span><span>Concours</span>
@endsection

@section('content')
    <div class="admin-header">
        <div>
            <h1 class="admin-header-title">Concours</h1>
            <p class="admin-header-desc">Publiez les annonces et importez les résultats de la session de juin 2026.</p>
        </div>
        <a class="insg-btn insg-btn-outline" href="{{ route('concours.annonces') }}">Voir les annonces publiques</a>
    </div>

    <section class="insg-card admin-section">
        <div class="insg-card-header"><h2 class="insg-card-title">Résultats · {{ $resultCount }} dossier(s)</h2></div>
        <div class="insg-card-body">
            <form method="post" action="{{ route('admin.concours.import') }}" enctype="multipart/form-data">
                @csrf
                <label class="insg-label" for="contest-csv">Fichier CSV confidentiel</label>
                <p id="contest-csv-help">En-tête attendu : <code>matricule,code_confidentiel,tour_1,tour_2</code>. Un matricule déjà présent est mis à jour.</p>
                <input class="insg-input" id="contest-csv" name="csv" type="file" accept=".csv" aria-describedby="contest-csv-help" required>
                <button class="insg-btn insg-btn-primary admin-form-submit">Importer les résultats</button>
            </form>
        </div>
    </section>

    <section class="insg-card admin-section">
        <div class="insg-card-header"><h2 class="insg-card-title">Annonces</h2></div>
        <div class="insg-table-wrapper" tabindex="0" aria-label="Liste des annonces">
            <table class="insg-table">
                <thead><tr><th>Titre</th><th>Type</th><th>Publication</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse($annonces as $item)
                        <tr>
                            <td>{{ $item->title }}</td><td>{{ $item->type }}</td>
                            <td>{{ $item->published_at ? \Illuminate\Support\Carbon::parse($item->published_at)->format('d/m/Y') : 'Brouillon' }}</td>
                            <td><a class="insg-btn insg-btn-outline insg-btn-sm" href="{{ route('admin.concours.index', ['annonce' => $item->id]) }}#annonce-form">Modifier</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Aucune annonce enregistrée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $annonces->onEachSide(1)->links('vendor.pagination.admin') }}
    </section>

    <section class="insg-card admin-section" id="annonce-form">
        <div class="insg-card-header"><h2 class="insg-card-title">{{ $annonce ? 'Modifier l’annonce' : 'Nouvelle annonce' }}</h2></div>
        <div class="insg-card-body">
            <form method="post" action="{{ $annonce ? route('admin.concours.annonces.update', $annonce->id) : route('admin.concours.annonces.store') }}">
                @csrf
                @if($annonce) @method('PUT') @endif
                <div class="insg-form-grid">
                    <div><label class="insg-label" for="announcement-title">Titre</label><input class="insg-input" id="announcement-title" name="title" value="{{ old('title', $annonce->title ?? '') }}" required maxlength="255"></div>
                    <div><label class="insg-label" for="announcement-type">Type</label><select class="insg-input" id="announcement-type" name="type">@foreach($types as $type)<option @selected(old('type', $annonce->type ?? '') === $type)>{{ $type }}</option>@endforeach</select></div>
                    <div><label class="insg-label" for="announcement-published">Date de publication</label><input class="insg-input" type="date" id="announcement-published" name="published_at" value="{{ old('published_at', substr($annonce->published_at ?? '', 0, 10)) }}"><small>Laissez vide pour garder l’annonce en brouillon.</small></div>
                    <div><label class="insg-label" for="announcement-deadline">Date limite</label><input class="insg-input" type="date" id="announcement-deadline" name="deadline_at" value="{{ old('deadline_at', $annonce->deadline_at ?? '') }}"></div>
                </div>
                <label class="insg-label" for="announcement-description">Description</label>
                <textarea class="insg-input" id="announcement-description" name="description" rows="5" maxlength="10000" required>{{ old('description', $annonce->description ?? '') }}</textarea>
                <button class="insg-btn insg-btn-primary admin-form-submit">Enregistrer l’annonce</button>
                @if($annonce)<a class="insg-btn insg-btn-outline" href="{{ route('admin.concours.index') }}#annonce-form">Annuler</a>@endif
            </form>
        </div>
    </section>
@endsection
