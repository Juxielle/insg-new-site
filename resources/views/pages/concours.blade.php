@extends('layouts.app')

@section('title', $title.' | INSG Gabon')

@section('content')
<main id="page" class="insg-formations-page">
    <div id="page_deco">
        @include('partials.banner', ['breadcrumbs' => $section === 'index'
            ? [$title => '']
            : ['Concours d’entrée' => route('concours.index'), $title => '']])

        <div id="contenu-encadres">
            <div id="avec_nav_avec_encadres" class="contenu" role="main">
                <h1>{{ $title }}</h1>

                <div class="ligne_1"><div class="colonne_1">
                    <div class="colonne_deco"><div class="paragraphe--4">
                        @if($section === 'annonces')
                            <h2 class="paragraphe__titre--4">Candidatures et sélections</h2>
                            <div class="paragraphe__contenu--4 toolbox">
                                <p class="chapo">Retrouvez les avis de concours et appels à candidatures publiés par l’INSG.</p>
                                @forelse($annonces as $annonce)
                                    @php($closed = $annonce['deadline_at'] && \Illuminate\Support\Carbon::parse($annonce['deadline_at'])->isBefore(today()))
                                    <article>
                                        <h3>{{ $annonce['title'] }}</h3>
                                        @if($closed)
                                            <p><strong>Candidatures closes.</strong></p>
                                        @endif
                                        @if($annonce['type'] === 'Concours' && $closed)
                                            <p>Ce concours s’adressait aux titulaires du baccalauréat.</p>
                                        @else
                                            <p>{{ $annonce['description'] }}</p>
                                        @endif
                                        <p>
                                            {{ $annonce['type'] }} · Publié le {{ \Illuminate\Support\Carbon::parse($annonce['published_at'])->format('d/m/Y') }}
                                            @if($annonce['deadline_at'])
                                                · Date limite {{ \Illuminate\Support\Carbon::parse($annonce['deadline_at'])->format('d/m/Y') }}
                                            @endif
                                        </p>
                                    </article>
                                @empty
                                    <p>Aucune annonce officielle n’est disponible pour le moment.</p>
                                @endforelse
                            </div>
                        @else
                            <h2 class="paragraphe__titre--4">Concours d’entrée INSG — Session de juin 2026</h2>
                            <div class="paragraphe__contenu--4 toolbox">
                                <p class="chapo">Année universitaire 2026-2027</p>
                                <p>L’INSG a publié les résultats des deux tours du concours d’entrée aux programmes de licence.</p>
                                @if($section === 'index')
                                    <p><a class="button" href="{{ route('concours.resultats') }}">Consulter les résultats</a></p>
                                @else
                                    <h3>Consulter mon résultat</h3>
                                    <p>Saisissez votre matricule et le code confidentiel communiqué par la scolarité.</p>
                                    @if($erreur)
                                        <p role="alert">{{ $erreur }}</p>
                                    @endif
                                    @if($resultat)
                                        <section aria-label="Votre résultat">
                                            <h3>Résultat pour le matricule {{ $resultat->matricule }}</h3>
                                            <dl>
                                                <dt>Premier tour</dt>
                                                <dd>{{ $resultat->tour_1 ?? 'Résultat indisponible' }}</dd>
                                                <dt>Deuxième tour</dt>
                                                <dd>{{ $resultat->tour_2 ?? 'Résultat indisponible' }}</dd>
                                            </dl>
                                        </section>
                                    @endif
                                    <form class="insg-concours-form" method="post" action="{{ route('concours.resultats.recherche') }}">
                                        @csrf
                                        <label for="registration_number">Matricule du concours</label>
                                        <input id="registration_number" name="registration_number" maxlength="50" autocomplete="off" required>
                                        <label for="verification_code">Code confidentiel</label>
                                        <input id="verification_code" name="verification_code" type="password" minlength="8" maxlength="72" autocomplete="off" required>
                                        <button type="submit" class="button">Afficher mon résultat</button>
                                    </form>
                                    <p><a class="lien_interne" href="{{ route('contact') }}">Contacter la scolarité</a></p>
                                @endif
                            </div>
                        @endif
                    </div></div>
                </div></div>
            </div>

            <aside id="encadres" role="complementary">
                <div class="encadre encadre_fiche encadre--2">
                    <h2 class="encadre__titre--2">À consulter</h2>
                    <div class="encadre_contenu encadre__contenu--2 toolbox">
                        <ul>
                            @unless($section === 'annonces')
                                <li><a class="lien_interne" href="{{ route('concours.annonces') }}">Annonces officielles</a></li>
                            @endunless
                            @unless($section === 'resultats')
                                <li><a class="lien_interne" href="{{ route('concours.resultats') }}">Résultats des concours</a></li>
                            @endunless
                            <li><a class="lien_interne" href="{{ route('admissions') }}">Admissions et inscriptions</a></li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
    <div class="separateur"></div>
</main>
@endsection
