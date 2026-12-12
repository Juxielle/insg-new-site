@extends('layouts.app')

@section('title', 'Déposer une candidature | INSG Gabon')

@section('content')
<main id="page">
    <div id="page_deco">
        @include('partials.banner', ['breadcrumbs' => ['Admissions' => route('admissions'), 'Déposer une candidature' => '']])
        <div id="contenu-encadres"><div id="avec_nav_sans_encadres" class="contenu">
            <h1>Déposer une candidature</h1>
            <p>Choisissez une formation et joignez votre dossier dans un seul fichier PDF ({{ number_format($maxSizeMb, 1, ',', ' ') }} Mo maximum).</p>
            @if($errors->any())
                <div role="alert"><p>Vérifiez les champs suivants avant de renvoyer le formulaire.</p><ul>
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul></div>
            @endif
            <form class="insg-concours-form" method="post" action="{{ route('candidature.store') }}" enctype="multipart/form-data">
                @csrf
                <label for="candidature-name">Nom et prénom</label>
                <input id="candidature-name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                <label for="candidature-email">Adresse e-mail</label>
                <input id="candidature-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                <label for="candidature-formation">Formation demandée</label>
                <select id="candidature-formation" name="formation_id" required>
                    <option value="">Choisissez une formation</option>
                    @foreach($formations as $formation)
                        <option value="{{ $formation->id }}" @selected((string) old('formation_id') === (string) $formation->id)>{{ $formation->title }}</option>
                    @endforeach
                </select>
                <label for="candidature-document">Dossier PDF</label>
                <input id="candidature-document" name="document" type="file" accept="application/pdf,.pdf" required>
                <button type="submit" class="button">Envoyer ma candidature</button>
            </form>
        </div></div>
    </div>
</main>
@endsection
