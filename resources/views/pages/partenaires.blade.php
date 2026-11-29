@extends('layouts.app')

@section('title', 'Partenaires | INSG Gabon')
@section('meta_description', 'Découvrez le réseau de partenaires de l’INSG et les possibilités de collaboration.')

@section('content')
<main id="page" class="insg-formations-page">
    <div id="page_deco">
        @include('partials.banner', ['breadcrumbs' => ['Entreprises' => route('entreprises'), 'Partenaires' => '']])

        <div id="contenu-encadres">
            <div id="avec_nav_avec_encadres" class="contenu" role="main">
                <h1>Espace Partenaires</h1>

                <div class="ligne_1"><div class="colonne_1">
                    <div class="colonne_deco"><div class="paragraphe--0">
                        <div class="paragraphe__contenu--0 toolbox">
                            <p class="chapo">Entreprises, institutions et diplômés : construisons ensemble les compétences dont le Gabon a besoin.</p>
                            <p>Les étudiants de l’INSG sont accueillis dans un large réseau d’entreprises, d’institutions publiques et d’organismes privés. Cette diversité leur permet de découvrir différents environnements professionnels et de rapprocher leur formation des réalités du marché de l’emploi.</p>
                        </div>
                    </div></div>
                </div></div>

                <div class="ligne_2">
                    @foreach($sectors->chunk(3) as $column)
                        <div class="colonne_{{ $loop->iteration }}">
                            @foreach($column as $sector => $partners)
                                <div class="colonne_deco"><div class="paragraphe--4">
                                    <h2 class="paragraphe__titre--4">{{ $sector }}</h2>
                                    <div class="paragraphe__contenu--4 toolbox">
                                        <ul class="insg-partner-list" role="list">
                                            @foreach($partners as $partner)
                                                <li>
                                                    @if($partner['logo'])
                                                        <img class="insg-partner-mark" src="{{ asset($partner['logo']) }}" alt="" width="72" height="40" loading="lazy">
                                                    @else
                                                        <span class="insg-partner-mark insg-partner-mark--initials" aria-hidden="true">{{ $partner['initials'] }}</span>
                                                    @endif
                                                    <span>{{ $partner['name'] }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div></div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div class="ligne_3"><div class="colonne_1">
                    <div class="colonne_deco"><div class="paragraphe--4">
                        <h2 class="paragraphe__titre--4">Renforcer le lien entre formation et emploi</h2>
                        <div class="paragraphe__contenu--4 toolbox">
                            <p>Ce réseau constitue un atout majeur pour l’employabilité des étudiants, en leur donnant accès à des expériences professionnelles variées et à une meilleure compréhension des attentes des employeurs.</p>
                            <p>L’INSG poursuit le développement de cette dynamique afin d’accroître le nombre de stages effectifs, d’améliorer le placement des étudiants et de renforcer le suivi de l’insertion professionnelle des diplômés.</p>
                        </div>
                    </div></div>
                </div><div class="colonne_2">
                    <div class="colonne_deco"><div class="paragraphe--4">
                        <h2 class="paragraphe__titre--4">Une ambition durable</h2>
                        <div class="paragraphe__contenu--4 toolbox">
                            <p>Consolider les partenariats et l’adéquation entre les formations, les compétences acquises et les besoins du monde professionnel.</p>
                        </div>
                    </div></div>
                </div></div>
            </div>

            <aside id="encadres" role="complementary">
                <div class="encadre encadre_fiche encadre--4">
                    <h2 class="encadre__titre--4">Collaborer avec l’INSG</h2>
                    <div class="encadre_contenu encadre__contenu--4 toolbox">
                        <p>Stages, emplois, conférences, projets pédagogiques ou recherche : développons un partenariat adapté à vos objectifs.</p>
                        <p><a class="lien_interne" href="{{ route('contact') }}">Nous contacter</a></p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
    <div class="separateur"></div>
</main>
@endsection
