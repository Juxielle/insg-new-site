@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('breadcrumbs')
    <span class="admin-breadcrumb-sep">›</span>
    <span>Tableau de bord</span>
@endsection

@section('content')
    <div class="admin-overview">
        <header class="admin-overview__hero">
            <div>
                <p class="admin-overview__institution">Administration · INSG Gabon</p>
                <h1>Tableau de bord</h1>
            </div>
            <div class="admin-overview__actions">
                <a class="insg-btn admin-overview__primary" href="{{ route('admin.actualites.create') }}">Créer une actualité</a>
                <a class="insg-btn admin-overview__secondary" href="{{ route('admin.formations.create') }}">Ajouter une formation</a>
            </div>
        </header>

        <div class="admin-overview__work">
            <section class="insg-card admin-overview__panel" aria-labelledby="dashboard-tasks">
                <div class="insg-card-header"><h2 class="insg-card-title" id="dashboard-tasks">Suivi de la scolarité</h2></div>
                <ul class="admin-overview__list">
                    <li><a class="admin-overview__row" href="{{ route('admin.candidatures.index', ['status' => 'recu']) }}">
                        <span><strong>Nouvelles candidatures</strong><small>Ouvrir les dossiers reçus</small></span>
                        <span class="admin-overview__count">{{ $stats['candidatures_received'] }}</span>
                    </a></li>
                    <li><a class="admin-overview__row" href="{{ route('admin.concours.index') }}">
                        <span><strong>Résultats des concours</strong><small>Gérer les annonces et les imports</small></span>
                        <span class="admin-overview__count">{{ $stats['concours_results'] }}</span>
                    </a></li>
                    <li><a class="admin-overview__row" href="{{ route('admin.messages.index') }}">
                        <span><strong>Messages non lus</strong><small>Ouvrir la messagerie</small></span>
                        <span class="admin-overview__count">{{ $stats['messages_unread'] }}</span>
                    </a></li>
                </ul>
            </section>

            <section class="insg-card admin-overview__panel" aria-labelledby="dashboard-activity">
                <div class="insg-card-header">
                    <h2 class="insg-card-title" id="dashboard-activity">Messages récents</h2>
                    <a class="insg-btn insg-btn-outline insg-btn-sm" href="{{ route('admin.messages.index') }}">Tous les messages</a>
                </div>
                <ul class="admin-overview__list">
                    @forelse($latestMessages as $message)
                        <li><a class="admin-overview__row" href="{{ route('admin.messages.show', $message) }}">
                            <span><strong>{{ $message->subject }}</strong><small>{{ $message->name }} · {{ $message->created_at->format('d/m/Y H:i') }}</small></span>
                            @unless($message->is_read)<span class="insg-badge insg-badge-warning">Non lu</span>@endunless
                        </a></li>
                    @empty
                        <li class="admin-overview__empty">Aucun message reçu.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <section aria-labelledby="dashboard-site">
            <h2 id="dashboard-site" class="admin-overview__heading">Contenus du site</h2>
            <div class="admin-overview__metrics">
                @foreach([
                    ['Formations', 'admin.formations.index', 'formations_count'],
                    ['Actualités', 'admin.actualites.index', 'actualites_count'],
                    ['Événements', 'admin.evenements.index', 'evenements_count'],
                    ['Carrousel', 'admin.slides.index', 'slides_active'],
                ] as [$label, $destination, $metric])
                    <a href="{{ route($destination) }}">
                        <span>{{ $label }}</span>
                        <strong>{{ $stats[$metric] }}</strong>
                        @if($metric === 'slides_active')<small>visuels actifs sur {{ $stats['slides_count'] }}</small>@endif
                    </a>
                @endforeach
            </div>
        </section>

        <div class="admin-overview__work">
            <section class="insg-card admin-overview__panel" aria-labelledby="dashboard-news">
                <div class="insg-card-header">
                    <h2 class="insg-card-title" id="dashboard-news">Dernières actualités</h2>
                    <a class="insg-btn insg-btn-outline insg-btn-sm" href="{{ route('admin.actualites.index') }}">Toutes les actualités</a>
                </div>
                <ul class="admin-overview__list">
                    @forelse($latestActualites as $actualite)
                        <li><a class="admin-overview__row" href="{{ route('admin.actualites.edit', $actualite) }}">
                            <span><strong>{{ $actualite->title }}</strong><small>{{ $actualite->category }} · {{ $actualite->published_at?->format('d/m/Y') ?? 'Brouillon' }}</small></span>
                            @if($actualite->is_featured)<span class="insg-badge insg-badge-accent">À la une</span>@endif
                        </a></li>
                    @empty
                        <li class="admin-overview__empty">Aucune actualité enregistrée.</li>
                    @endforelse
                </ul>
            </section>
            <section class="insg-card admin-overview__panel" aria-labelledby="dashboard-slides">
                <div class="insg-card-header">
                    <h2 class="insg-card-title" id="dashboard-slides">Carrousel d’accueil</h2>
                    <a class="insg-btn insg-btn-outline insg-btn-sm" href="{{ route('admin.slides.create') }}">Ajouter un visuel</a>
                </div>
                <ul class="admin-overview__list">
                    @forelse($slides as $slide)
                        <li><a class="admin-overview__row admin-overview__row--slide" href="{{ route('admin.slides.edit', $slide) }}">
                            <img src="{{ $slide->image_url }}" alt="" width="54" height="38" loading="lazy">
                            <strong>{{ $slide->title }}</strong>
                            <span class="insg-badge {{ $slide->is_active ? 'insg-badge-success' : 'insg-badge-secondary' }}">{{ $slide->is_active ? 'Actif' : 'Inactif' }}</span>
                        </a></li>
                    @empty
                        <li class="admin-overview__empty">Aucun visuel enregistré.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <section aria-labelledby="dashboard-institution">
            <h2 id="dashboard-institution" class="admin-overview__heading">Institution et campus</h2>
            <div class="admin-overview__directory">
                @foreach([
                    ['Chiffres clés', 'admin.statistiques.index', 'statistiques_count'],
                    ['Gouvernance', 'admin.gouvernances.index', 'gouvernance_count'],
                    ['Infrastructures', 'admin.infrastructures.index', 'infrastructures_count'],
                    ['Partenaires', 'admin.partenaires.index', 'partenaires_count'],
                    ['Témoignages', 'admin.temoignages.index', 'temoignages_count'],
                ] as [$label, $destination, $metric])
                    <a href="{{ route($destination) }}"><span>{{ $label }}</span><strong>{{ $stats[$metric] }}</strong></a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
