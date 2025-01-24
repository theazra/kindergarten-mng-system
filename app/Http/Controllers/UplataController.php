<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Uplata;
use App\Models\Polaznik;
use App\Models\Razred;

class UplataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $uplate = Uplata::with(['polaznik.razred'])->get();
        return view('uplate.index', compact('uplate'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // Izbacujemo polaznike koji već imaju uplatu
        $polazniciSaUplatama = Uplata::pluck('id_polaznika')->toArray();
        $polaznici = Polaznik::with('razred')->whereNotIn('id', $polazniciSaUplatama)->get();
        
        return view('uplate.create', compact('polaznici'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'id_polaznika' => 'required|exists:polaznici,id',
            'broj_racuna' => 'required|string',
            'iznos' => 'required|numeric',
            'datum_uplate' => 'required|date',
        ]);

        if (Uplata::where('id_polaznika', $request->id_polaznika)->exists()) {
            return redirect()->back()->withErrors(['id_polaznika' => 'Uplata za izabranog polaznika već postoji.']);
        }

        Uplata::create($request->all());
        return redirect()->route('uplate.index')->with('flash_message', 'Uplata uspješno dodata.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $uplata = Uplata::with(['polaznik.razred'])->findOrFail($id);
        return view('uplate.show', compact('uplata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $uplata = Uplata::findOrFail($id);
        $polaznici = Polaznik::with('razred')->get();
        return view('uplate.edit', compact('uplata', 'polaznici'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'id_polaznika' => 'required|exists:polaznici,id',
            'broj_racuna' => 'required|string',
            'iznos' => 'required|numeric',
            'datum_uplate' => 'required|date',
        ]);

        $uplata = Uplata::findOrFail($id);
        $uplata->update($request->all());
        return redirect()->route('uplate.index')->with('flash_message', 'Uplata uspješno ažurirana!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Uplata::findOrFail($id)->delete();
        \DB::statement('ALTER TABLE uplate AUTO_INCREMENT = 1');
        return redirect()->route('uplate.index')->with('flash_message', 'Uplata uspješno obrisana!');
    }
}
