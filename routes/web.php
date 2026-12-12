<?php

use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - INSG Gabon
|--------------------------------------------------------------------------
*/

// Accueil
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/assistant/message', [ChatbotController::class, 'respond'])
    ->middleware('throttle:30,1')
    ->name('chatbot.respond');

// Pages Institutionnelles
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/about', function () { return redirect()->route('about', [], 301); });
Route::get('/campus', [PageController::class, 'campus'])->name('campus');
Route::get('/notre-campus', function () { return redirect()->route('campus', [], 301); });
Route::get('/vie-associative', [PageController::class, 'vieAssociative'])->name('vie-associative');
Route::get('/admissions', [PageController::class, 'admissions'])->name('admissions');
Route::get('/admissions/candidature', [\App\Http\Controllers\CandidatureController::class, 'create'])->name('candidature.create');
Route::post('/admissions/candidature', [\App\Http\Controllers\CandidatureController::class, 'store'])->middleware('throttle:5,1')->name('candidature.store');
Route::get('/concours', [PageController::class, 'concours'])->name('concours.index');
Route::get('/annonces-concours', [PageController::class, 'annoncesConcours'])->name('concours.annonces');
Route::get('/concours/resultats', [PageController::class, 'resultatsConcours'])->name('concours.resultats');
Route::post('/concours/resultats/recherche', [PageController::class, 'chercherResultatConcours'])
    ->middleware('throttle:5,1')
    ->name('concours.resultats.recherche');
Route::get('/entreprises-et-partenaires', [PageController::class, 'entreprises'])->name('entreprises');
Route::get('/entreprises', function () { return redirect()->route('entreprises', [], 301); });
Route::get('/partenaires', [PageController::class, 'partenaires'])->name('partenaires');

// Incubateur
Route::get('/incubateur', fn () => redirect()->route('incubateur.page', 'projets'))->name('incubateur.index');
Route::get('/incubateur/{page}', [PageController::class, 'incubateur'])->name('incubateur.page');

// Formations (BTS, Licences, Masters)
Route::prefix('formations')->name('formations.')->group(function () {
    Route::get('/', [FormationController::class, 'index'])->name('index');
    Route::get('/{slug}', [FormationController::class, 'show'])->name('show');
});

// Actualités & Médias
Route::prefix('actualites')->name('actualites.')->group(function () {
    Route::get('/', [ActualiteController::class, 'index'])->name('index');
    Route::get('/{slug}', [ActualiteController::class, 'show'])->name('show');
});

// Événements & Agenda
Route::prefix('evenements')->name('evenements.')->group(function () {
    Route::get('/', [EvenementController::class, 'index'])->name('index');
    Route::get('/{slug}', [EvenementController::class, 'show'])->name('show');
});

// Contact
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// ==========================================
// BACK OFFICE (ADMINISTRATION)
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentification
    Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    // Routes protégées par authentification
    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/concours', [\App\Http\Controllers\Admin\ConcoursController::class, 'index'])->name('concours.index');
        Route::post('/concours/resultats', [\App\Http\Controllers\Admin\ConcoursController::class, 'import'])->name('concours.import');
        Route::post('/concours/annonces', [\App\Http\Controllers\Admin\ConcoursController::class, 'save'])->name('concours.annonces.store');
        Route::put('/concours/annonces/{annonce}', [\App\Http\Controllers\Admin\ConcoursController::class, 'save'])->name('concours.annonces.update');
        Route::get('/candidatures', [\App\Http\Controllers\CandidatureController::class, 'index'])->name('candidatures.index');
        Route::get('/candidatures/{candidature}/document', [\App\Http\Controllers\CandidatureController::class, 'download'])->name('candidatures.download');
        Route::patch('/candidatures/{candidature}', [\App\Http\Controllers\CandidatureController::class, 'update'])->name('candidatures.update');

        // Slides Carrousel
        Route::post('/slides/{slide}/toggle', [\App\Http\Controllers\Admin\SlideController::class, 'toggle'])->name('slides.toggle');
        Route::resource('slides', \App\Http\Controllers\Admin\SlideController::class)->except(['show']);

        // Actualités
        Route::post('/actualites/{actualite}/toggle-featured', [\App\Http\Controllers\Admin\ActualiteController::class, 'toggleFeatured'])->name('actualites.toggle-featured');
        Route::resource('actualites', \App\Http\Controllers\Admin\ActualiteController::class)->except(['show']);

        // Formations
        Route::post('/formations/{formation}/toggle', [\App\Http\Controllers\Admin\FormationController::class, 'toggle'])->name('formations.toggle');
        Route::resource('formations', \App\Http\Controllers\Admin\FormationController::class)->except(['show']);

        // Événements
        Route::resource('evenements', \App\Http\Controllers\Admin\EvenementController::class)->except(['show']);

        // Statistiques
        Route::post('/statistiques/{statistique}/toggle', [\App\Http\Controllers\Admin\StatistiqueController::class, 'toggle'])->name('statistiques.toggle');
        Route::resource('statistiques', \App\Http\Controllers\Admin\StatistiqueController::class)->except(['show']);

        // Témoignages
        Route::post('/temoignages/{temoignage}/toggle-featured', [\App\Http\Controllers\Admin\TemoignageController::class, 'toggleFeatured'])->name('temoignages.toggle-featured');
        Route::resource('temoignages', \App\Http\Controllers\Admin\TemoignageController::class)->except(['show']);

        // Gouvernance
        Route::post('/gouvernances/{gouvernance}/toggle', [\App\Http\Controllers\Admin\GouvernanceController::class, 'toggle'])->name('gouvernances.toggle');
        Route::resource('gouvernances', \App\Http\Controllers\Admin\GouvernanceController::class)->except(['show']);

        // Infrastructures
        Route::post('/infrastructures/{infrastructure}/toggle', [\App\Http\Controllers\Admin\InfrastructureController::class, 'toggle'])->name('infrastructures.toggle');
        Route::resource('infrastructures', \App\Http\Controllers\Admin\InfrastructureController::class)->except(['show']);

        // Partenaires
        Route::resource('partenaires', \App\Http\Controllers\Admin\PartenaireController::class)->except(['show']);

        // Messages de Contact
        Route::get('/messages', [\App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{message}/toggle-read', [\App\Http\Controllers\Admin\ContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/messages/{message}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'destroy'])->name('messages.destroy');
    });
});

// 301 Redirect for any legacy .html requests to clean route
Route::get('/{page}.html', function ($page) {
    return redirect('/' . (config('legacy_page_urls')[$page] ?? $page), 301);
})->where('page', '[\p{L}0-9_\-]+');

// Catch-all route for any submenu or secondary template page
Route::get('/{page}', [PageController::class, 'renderStaticPage'])->name('page.show')->where('page', '[\p{L}0-9_\-]+');

