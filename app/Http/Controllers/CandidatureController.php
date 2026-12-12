<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CandidatureController extends Controller
{
    private const STATUSES = ['recu' => 'Reçu', 'en_cours' => 'En cours', 'traite' => 'Traité'];

    public function create()
    {
        $formations = Formation::active()->orderBy('title')->get(['id', 'title']);

        return view('pages.candidature', [
            'formations' => $formations,
            'maxSizeMb' => $this->documentLimitKb() / 1024,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'formation_id' => ['required', 'integer'],
            'document' => ['required', 'file', 'mimes:pdf', 'max:'.$this->documentLimitKb()],
        ]);
        $formation = Formation::active()->find($data['formation_id']);
        if (!$formation) {
            return back()->withErrors(['formation_id' => 'Choisissez une formation proposée.'])->withInput();
        }

        $id = DB::table('candidatures')->insertGetId([
            'name' => $data['name'],
            'email' => $data['email'],
            'formation' => $formation->title,
            'document' => base64_encode($data['document']->get()),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('candidature.create')->with('success', "Votre dossier a été reçu. Référence : INSG-{$id}.");
    }

    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $candidatures = DB::table('candidatures')->select('id', 'name', 'email', 'formation', 'status', 'created_at')
            ->when(isset(self::STATUSES[$status]), fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')->paginate(20)->withQueryString();

        return response()->view('admin.candidatures.index', [
            'candidatures' => $candidatures,
            'statuses' => self::STATUSES,
            'status' => $status,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function download(int $candidature)
    {
        $document = DB::table('candidatures')->where('id', $candidature)->value('document');
        abort_if($document === null, 404);

        return response(base64_decode($document, true), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="candidature-INSG-'.$candidature.'.pdf"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function update(Request $request, int $candidature)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(self::STATUSES))]]);
        abort_unless(DB::table('candidatures')->where('id', $candidature)->exists(), 404);
        DB::table('candidatures')->where('id', $candidature)->update($data + ['updated_at' => now()]);

        return back()->with('success', 'Statut du dossier mis à jour.');
    }

    private function documentLimitKb(): int
    {
        return (int) min(5120, floor(UploadedFile::getMaxFilesize() / 1024));
    }
}
