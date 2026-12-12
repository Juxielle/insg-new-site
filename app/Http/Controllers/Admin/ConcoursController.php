<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ContestResultImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class ConcoursController extends Controller
{
    private const TYPES = ['Concours', 'Résultats', 'Recrutement'];

    public function index(Request $request)
    {
        $selected = $request->integer('annonce');
        $annonce = $selected ? DB::table('annonces_concours')->find($selected) : null;
        abort_if($selected && !$annonce, 404);

        return view('admin.concours.index', [
            'annonces' => DB::table('annonces_concours')->orderByDesc('id')->paginate(15),
            'annonce' => $annonce,
            'types' => self::TYPES,
            'resultCount' => DB::table('resultats_concours')->count(),
        ]);
    }

    public function save(Request $request, ?int $annonce = null)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(self::TYPES)],
            'description' => ['required', 'string', 'max:10000'],
            'published_at' => ['nullable', 'date_format:Y-m-d'],
            'deadline_at' => ['nullable', 'date_format:Y-m-d'],
        ]);

        if ($annonce === null) {
            DB::table('annonces_concours')->insert($data);
        } else {
            abort_unless(DB::table('annonces_concours')->where('id', $annonce)->exists(), 404);
            DB::table('annonces_concours')->where('id', $annonce)->update($data);
        }

        return redirect()->route('admin.concours.index')->with('success', 'Annonce enregistrée.');
    }

    public function import(Request $request, ContestResultImport $importer)
    {
        $request->validate(['csv' => ['required', 'file', 'extensions:csv', 'max:2048']]);

        try {
            $count = $importer->import($request->file('csv')->getPathname());
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['csv' => $exception->getMessage()]);
        }

        return redirect()->route('admin.concours.index')->with('success', "{$count} résultat(s) importé(s).");
    }
}
