<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\Polaznik;
use App\Models\Razred;
use App\Models\Uplata;

class PolaznikController extends Controller
{
    // Prikaz svih polaznika
    public function index(): View
    {
        // Eager loading za razred
        $polaznici = Polaznik::with('razred')->get();
        return view('polaznici.index')->with('polaznici', $polaznici);
    }

    public function create()
    {
        // Preuzmite razrede (ako je potrebno) i prosledite ih u pogled
        $razredi = Razred::pluck('naziv_razreda', 'id'); // Preuzimanje naziva razreda i ID-ja
        
        return view('polaznici.create', compact('razredi'));
    }
    

    // Čuvanje novog polaznika u bazi
    public function store(Request $request)
    {
    
        // Kreiranje novog polaznika
        Polaznik::create($request->all());
    
        return redirect()->route('polaznici.index')->with('flash_message', 'Polaznik je uspešno dodat!');
    }
    
    
    // Prikaz detalja o polazniku
    public function show(string $id): View
    {
        $polaznik = Polaznik::with('razred')->findOrFail($id);  // Preuzmi polaznika sa razredom
        return view('polaznici.show')->with('polaznik', $polaznik);
    }

    // Forma za editovanje postojećeg polaznika
    public function edit($id)
    {
        $polaznik = Polaznik::findOrFail($id);  // Preuzmi polaznika
        $razredi = Razred::pluck('naziv_razreda', 'id');  // Preuzmi razrede za select
        return view('polaznici.edit', compact('polaznik', 'razredi'));  // Prosledi polaznika i razrede u view
    }
    
    // Ažuriranje podataka o polazniku
    public function update(Request $request, string $id): RedirectResponse
    {
        $polaznik = Polaznik::findOrFail($id);
        $input = $request->all();

        $polaznik->update($input);  // Ažuriranje podataka u bazi
        return redirect('polaznici')->with('flash_message', 'Polaznik je uspešno ažuriran!');
    }

    // Brisanje polaznika
    public function destroy(string $id): RedirectResponse
    {
        $polaznik = Polaznik::findOrFail($id);  // Preuzmi polaznika
        $polaznik->delete();  // Obriši polaznika
        
        // Resetuj auto-increment vrednost na 1
        \DB::statement('ALTER TABLE polaznici AUTO_INCREMENT = 1');
    
        return redirect('polaznici')->with('flash_message', 'Polaznik je uspešno obrisan!');
    }

    
}
