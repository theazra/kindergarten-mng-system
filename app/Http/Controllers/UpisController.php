<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\Upis;
use App\Models\Polaznik;
use App\Models\Course;

class UpisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Učitavamo sve upise sa povezanim polaznicima i grupama
        $upis = Upis::with(['polaznik', 'course'])->get();
        return view('upis.index', compact('upis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // Prikupljamo sve polaznike i grupe (kurseve)
        $polaznici = Polaznik::pluck('ime', 'id'); // Imena polaznika i njihove ID-ove
        $grupe = Course::pluck('naziv_grupe', 'id'); // Nazivi grupa i njihove ID-ove
    
        return view('upis.create', compact('polaznici', 'grupe'));  // Prosleđujemo podatke u view
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validacija podataka koje korisnik unosi
        $request->validate([
            'id_polaznika' => 'required|exists:polaznici,id',  // Polaznik mora postojati u bazi
            'id_grupe' => 'required|exists:courses,id',  // Grupa mora postojati u bazi
            'datum_polaska' => 'required|date',  // Datum mora biti validan
        ]);
        
        // Kreiramo novi upis sa validiranim podacima
        Upis::create($request->all());
        return redirect('upis')->with('flash_message', 'Upis uspešno dodat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        // Učitavamo upis sa povezanim polaznikom i grupom
        $upis = Upis::with(['polaznik', 'course'])->findOrFail($id);
        return view('upis.show', compact('upis'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $upis = Upis::findOrFail($id);  // Preuzimanje upisa sa datim ID-jem
        $courses = Course::pluck('naziv_grupe', 'id');  // Preuzimanje svih kurseva za dropdown (naziv i ID)
        return view('upis.edit', compact('upis', 'courses'));  // Prosleđivanje podataka u pogled
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        // Validacija podataka koje korisnik unosi
        $request->validate([
            'id_polaznika' => 'required|exists:polaznici,id',  // Polaznik mora postojati u bazi
            'id_grupe' => 'required|exists:courses,id',  // Grupa mora postojati u bazi
            'datum_polaska' => 'required|date',  // Datum mora biti validan
        ]);

        // Učitavamo upis koji treba ažurirati
        $upis = Upis::findOrFail($id);
        $upis->update($request->all());  // Ažuriramo upis sa novim podacima

        return redirect('upis')->with('flash_message', 'Upis uspešno ažuriran!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        // Pokušavamo da pronađemo i obrišemo upis
        try {
            $upis = Upis::findOrFail($id);  // Preuzimamo upis sa datim ID-om
            $upis->delete();  // Brišemo upis

            // Resetujemo auto-increment vrednost na 1
            \DB::statement('ALTER TABLE upis AUTO_INCREMENT = 1');

            return redirect('upis')->with('flash_message', 'Upis uspešno obrisan!');
        } catch (\Exception $e) {
            return back()->with('error_message', 'Greška prilikom brisanja upisa: ' . $e->getMessage());
        }
    }
}
