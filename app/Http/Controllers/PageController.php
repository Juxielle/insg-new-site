<?php

namespace App\Http\Controllers;

use App\Models\Gouvernance;
use App\Models\Infrastructure;
use App\Models\Partenaire;
use App\Models\Statistique;
use App\Support\StaticPageLayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function incubateur(string $page)
    {
        $pages = json_decode(file_get_contents(resource_path('content/incubateur.json')), true, 512, JSON_THROW_ON_ERROR);
        abort_unless(isset($pages[$page]), 404);

        return view('pages.incubateur', ['page' => $pages[$page], 'pages' => $pages, 'currentPage' => $page]);
    }

    public function about()
    {
        $director = Gouvernance::where('role', 'like', '%Directeur Général%')->first();
        $gouvernances = Gouvernance::active()->get();
        $stats = Statistique::active()->pluck('value', 'key')->toArray();
        $statistiques = Statistique::active()->get();

        return view('pages.about', compact('director', 'gouvernances', 'stats', 'statistiques'));
    }

    public function campus()
    {
        $infrastructures = Infrastructure::active()->get();
        return view('pages.campus', compact('infrastructures'));
    }

    public function vieAssociative()
    {
        $temoignages = \App\Models\Temoignage::featured()->take(3)->get();
        return view('pages.vie-associative', compact('temoignages'));
    }

    public function admissions()
    {
        return view('pages.admissions');
    }

    public function concours()
    {
        return view('pages.concours', ['section' => 'index', 'title' => 'Concours d’entrée']);
    }

    public function annoncesConcours()
    {
        $source = json_decode(file_get_contents(resource_path('content/insg-source.json')), true, 512, JSON_THROW_ON_ERROR);
        $annonces = collect($source['announcements'])
            ->filter(fn (array $annonce) => $annonce['published_at'] <= now()->toDateTimeString())
            ->sortByDesc('published_at');

        return view('pages.concours', [
            'section' => 'annonces',
            'title' => 'Annonces officielles',
            'annonces' => $annonces,
        ]);
    }

    public function resultatsConcours()
    {
        return $this->pageResultatsConcours();
    }

    public function chercherResultatConcours(Request $request)
    {
        $validator = Validator::make($request->only('registration_number', 'verification_code'), [
            'registration_number' => ['required', 'string', 'max:50'],
            'verification_code' => ['required', 'string', 'min:8', 'max:72', 'alpha_num:ascii'],
        ]);

        if ($validator->fails()) {
            return $this->pageResultatsConcours(erreur: 'Saisissez votre matricule et votre code confidentiel (au moins 8 lettres ou chiffres).');
        }

        $data = $validator->validated();
        $resultat = DB::table('resultats_concours')
            ->where('matricule', Str::upper($data['registration_number']))
            ->first();

        $hash = $resultat?->code_hash ?? '$2y$12$AGgSxxuugpEnNprbAL1Cte.m44WnI7hyLhVwsukT9eWjJ9kIwk6cO';
        if (Hash::driver('bcrypt')->check($data['verification_code'], $hash) && $resultat) {
            return $this->pageResultatsConcours(resultat: $resultat);
        }

        return $this->pageResultatsConcours(erreur: 'Aucun résultat trouvé pour ce matricule et ce code confidentiel.');
    }

    private function pageResultatsConcours(?object $resultat = null, ?string $erreur = null)
    {
        return response()->view('pages.concours', [
            'section' => 'resultats',
            'title' => 'Résultats des concours',
            'resultat' => $resultat,
            'erreur' => $erreur,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function partenaires()
    {
        $source = json_decode(file_get_contents(resource_path('content/insg-source.json')), true);
        $localLogos = [
            'ugb' => 'assets/images/partners/ugb.png',
            'bgfi' => 'assets/images/partners/bgfi.png',
        ];
        $logos = Partenaire::query()->whereNotNull('logo')->pluck('logo', 'slug');
        $sectors = collect($source['partners'])->where('active', 1)->map(function (array $partner) use ($logos, $localLogos) {
            $slug = Str::slug($partner['name']);
            $logo = $logos->get($slug === 'bgfi' ? 'bgfi-bank' : $slug);

            if ($slug !== 'bgfi' && $logo === $localLogos['bgfi']) {
                $logo = null;
            }

            $partner['logo'] = $logo ?: ($localLogos[$slug] ?? null);
            $partner['initials'] = Str::upper(Str::substr($partner['name'], 0, 2));

            return $partner;
        })->groupBy('category');

        return view('pages.partenaires', compact('sectors'));
    }

    public function entreprises()
    {
        $partenaires = Partenaire::ordered()->get();
        return view('pages.entreprises', compact('partenaires'));
    }

    /**
     * Dynamically serve any requested template page with clean Laravel route and layout.
     */
    public function renderStaticPage(string $slug)
    {
        // 1. If accessed with .html extension, 301 redirect to clean URL
        if (str_ends_with(strtolower($slug), '.html')) {
            $clean = preg_replace('/\.html$/i', '', $slug);
            return redirect('/' . $clean, 301);
        }

        $cleanSlug = $slug;

        $socialKey = $cleanSlug === 'twitter' ? 'x' : $cleanSlug;
        if (isset(config('social_networks')[$socialKey])) {
            return redirect()->away(config('social_networks')[$socialKey]['url']);
        }
        if ($cleanSlug === 'tous-les-reseaux-sociaux') {
            return view('pages.social-networks');
        }

        $legacyUrls = config('legacy_page_urls', []);
        if (isset($legacyUrls[$cleanSlug])) {
            return redirect('/'.$legacyUrls[$cleanSlug], 301);
        }
        // Clean public addresses reuse the existing templates and layout.
        $templateSlug = array_search($cleanSlug, $legacyUrls, true);
        if ($templateSlug === false) {
            $templateSlug = $cleanSlug;
        }

        // 2. Check aliases for core dedicated routes
        if (in_array($cleanSlug, ['a-propos', 'about', 'l-universite-jean-moulin'])) {
            return redirect()->route('about', [], 301);
        }
        if (in_array($cleanSlug, ['notre-campus', 'nos-campus'])) {
            return redirect()->route('campus', [], 301);
        }
        if (in_array($cleanSlug, ['campus'])) {
            return $this->campus();
        }
        if (in_array($cleanSlug, ['vie-associative', 'engagement-etudiant', 'associations-Libreville-3'])) {
            return redirect()->route('vie-associative', [], 301);
        }
        if (in_array($cleanSlug, ['admissions', 'candidater-et-s-inscrire', 'inscriptions', 'je-choisis-ma-formation'])) {
            return redirect()->route('admissions', [], 301);
        }
        if (in_array($cleanSlug, ['entreprises', 'partenaires', 'entreprises-et-partenaires', 'partenaires-et-entreprises'])) {
            return redirect()->route('entreprises', [], 301);
        }
        if (in_array($cleanSlug, ['formations', 'formation-initiale', 'formation', 'nos-formations'])) {
            return redirect()->route('formations.index', [], 301);
        }
        if (in_array($cleanSlug, ['actualites', 'toute-l-actu', 'toute-l-actu-1', 'actualites-2'])) {
            return redirect()->route('actualites.index', [], 301);
        }
        if (in_array($cleanSlug, ['agenda', 'agenda-2', 'calendrier'])) {
            return redirect()->route('evenements.index', [], 301);
        }
        if (in_array($cleanSlug, ['contact'])) {
            return redirect()->route('contact', [], 301);
        }

        // 3. Search in html_static/
        $candidates = [
            base_path('html_static/' . $templateSlug . '.html'),
        ];

        foreach ($candidates as $filePath) {
            if (file_exists($filePath) && is_file($filePath)) {
                $rawHtml = file_get_contents($filePath);

                // Extract Title
                $title = ucfirst(str_replace('-', ' ', $cleanSlug));
                if (preg_match('/<title>(.*?)<\/title>/is', $rawHtml, $tm)) {
                    $cleanedTitle = trim($tm[1]);
                    $cleanedTitle = preg_replace('/\s*-\s*Institut National.*$/i', '', $cleanedTitle);
                    $cleanedTitle = preg_replace('/\s*-\s*Universit.*$/i', '', $cleanedTitle);
                    if (!empty($cleanedTitle)) {
                        $title = $cleanedTitle;
                    }
                }

                $layout = StaticPageLayout::extract($rawHtml);
                $bodyContent = \App\Support\FormationPortalContent::apply($layout['html'], $cleanSlug);

                // Ensure separateur is present before </main>
                if (!str_contains($bodyContent, 'class="separateur"')) {
                    $bodyContent = str_replace('</main>', '<div class="separateur"></div></main>', $bodyContent);
                }

                // Clean .html links to clean Laravel routes
                $bodyContent = preg_replace('/href=[\'"](?:\/)?index\.html([\'"])/i', 'href="/$1', $bodyContent);
                $bodyContent = preg_replace('/href=[\'"](?:\/)?([a-zA-Z0-9_\-]+)\.html([\'"])/i', 'href="/$1$2', $bodyContent);
                $bodyContent = preg_replace('/href=[\'"](?:\/)?2\.html[\'"]/i', 'href="#"', $bodyContent);

                // Map absolute Univ Lyon 3 URLs to local routes
                $bodyContent = preg_replace('/href=[\'"]https?:\/\/(?:www\.)?univ-lyon3\.fr\/([a-zA-Z0-9_\-]+)(?:\.html)?[\'"]/i', 'href="/$1"', $bodyContent);
                $bodyContent = preg_replace('/href=[\'"]https?:\/\/facdedroit\.univ-lyon3\.fr(?:\/)?[\'"]/i', 'href="/faculte-de-droit"', $bodyContent);
                $bodyContent = preg_replace('/href=[\'"]https?:\/\/iae\.univ-lyon3\.fr(?:\/)?[\'"]/i', 'href="/iaelyon-school-of-management"', $bodyContent);
                $bodyContent = preg_replace('/href=[\'"]https?:\/\/bu\.univ-lyon3\.fr(?:\/)?[\'"]/i', 'href="/bibliotheques-universitaires-3"', $bodyContent);

                // Replace legacy Lyon 3 images with INSG images
                $bodyContent = str_replace('projet-eta-21-26-web-180_1639057980033-png', 'insg-image-2.jpeg', $bodyContent);
                $bodyContent = str_replace('ucs2_1784559040056-png', 'cs.jpeg', $bodyContent);
                $bodyContent = str_replace('logo-aime-encadre-rubrique_1762186612281-jpg', 'logo-aime.jpeg', $bodyContent);
                $bodyContent = str_replace('logo-podcast-encadre-rub_1687168308195-png', 'logo-podcast.jpeg', $bodyContent);

                // Clean relative asset paths to absolute
                $bodyContent = preg_replace('/(src|href)=[\'"]assets\//i', '$1="/assets/', $bodyContent);
                $bodyContent = preg_replace('/(src|href)=[\'"]medias\//i', '$1="/medias/', $bodyContent);

                $bodyContent = \App\Support\PhotoLibrary::replaceLegacyPhotos($bodyContent, $cleanSlug);
                $bodyContent = \App\Support\OfficialSocialLinks::normalize($bodyContent);

                return view('pages.static-page', [
                    'title' => $title,
                    'bodyContent' => $bodyContent,
                    'isLandingPage' => $layout['landing'],
                    'staticLayoutCss' => $layout['css'],
                    'isStaticPage' => true,
                ]);
            }
        }

        abort(404);
    }
}
