<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Zaposlenik;  
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use App\Models\Razred;
use App\Models\Polaznik;
use Illuminate\View\View;

class RazredController extends Controller
{

    public function index()
    {
        // Učitavanje razreda sa brojem polaznika
        $razredi = Razred::withCount('polaznici')->get(); // Prebroji polaznike za svaki razred
        return view('razredi.index', compact('razredi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $zaposlenici = Zaposlenik::pluck('ime','id');
        return view('razredi.create',compact('zaposlenici'));
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        $input = $request->all();
        Razred::create($input);  // Koristite ispravan naziv modela
        return redirect('razredi')->with('flash_message', 'Razred Dodan!');
    } 
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $razredi = Razred::with('zaposlenik')->find($id);  // Učitajte povezane podatke
        return view('razredi.show', compact('razredi'));  // Prosledite $course u view
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $razredi = Razred::find($id);
        $zaposlenici = Zaposlenik::pluck('ime', 'id');  // Učitajte sve zaposlenike
        return view('razredi.edit', compact('razredi', 'zaposlenici'));  // Proslijedite zaposlenike u view
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $razredi = Razred::find($id);
        $input = $request->all();
        $razredi->update($input);
        return redirect('razredi')->with('flash_message', 'Spremljene promjene!');
    }


    public function destroy(string $id)
    {
        try {
            $razredi = Razred::findOrFail($id);  // Preuzmi uplatu iz baze
            $razredi->delete();  // Obrisi uplatu
    
            // Resetuj auto-increment vrednost na 1
            \DB::statement('ALTER TABLE razredi AUTO_INCREMENT = 1');
    
            return redirect('razredi')->with('flash_message', 'Razred obrisan!');
        } catch (\Exception $e) {
            return back()->with('error_message', 'Greška prilikom brisanja razreda: ' . $e->getMessage());
        }
    }

    public function prati()
    {
        // Učitavanje razreda sa brojem polaznika
        $razredi = Razred::withCount('polaznici')->get();

        return view('prati.index', compact('razredi'));
    }

    
}
