@extends('layouts.admin')

@section('title', 'Candidatures')
@section('breadcrumbs')
    <span class="admin-breadcrumb-sep">›</span><span>Candidatures</span>
@endsection

@section('content')
    <div class="admin-header"><div>
        <h1 class="admin-header-title">Candidatures</h1>
        <p class="admin-header-desc">Consultez les dossiers reçus et suivez leur traitement.</p>
    </div></div>
    <section class="insg-card">
        <div class="insg-card-body">
            <form method="get" class="admin-inline-form">
                <label for="application-status">Statut</label>
                <select class="insg-input" name="status" id="application-status">
                    <option value="">Tous</option>
                    @foreach($statuses as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach
                </select>
                <button class="insg-btn insg-btn-outline">Filtrer</button>
            </form>
        </div>
        <div class="insg-table-wrapper" tabindex="0" aria-label="Liste des candidatures">
            <table class="insg-table">
                <thead><tr><th>Dossier</th><th>Nom et e-mail</th><th>Formation</th><th>Document</th><th>Statut</th></tr></thead>
                <tbody>
                    @forelse($candidatures as $item)
                        <tr>
                            <td>INSG-{{ $item->id }}<br>{{ \Illuminate\Support\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                            <td>{{ $item->name }}<br>{{ $item->email }}</td>
                            <td>{{ $item->formation }}</td>
                            <td><a class="insg-btn insg-btn-outline insg-btn-sm" href="{{ route('admin.candidatures.download', $item->id) }}">Télécharger le PDF</a></td>
                            <td><form class="admin-inline-form" method="post" action="{{ route('admin.candidatures.update', $item->id) }}">
                                @csrf @method('PATCH')
                                <select class="insg-input" name="status" aria-label="Statut du dossier INSG-{{ $item->id }}">
                                    @foreach($statuses as $key => $label)<option value="{{ $key }}" @selected($item->status === $key)>{{ $label }}</option>@endforeach
                                </select>
                                <button class="insg-btn insg-btn-primary insg-btn-sm">Enregistrer</button>
                            </form></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Aucun dossier pour ce filtre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $candidatures->onEachSide(1)->links('vendor.pagination.admin') }}
    </section>
@endsection
