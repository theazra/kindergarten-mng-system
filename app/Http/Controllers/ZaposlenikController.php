<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\Zaposlenik;



class ZaposlenikController extends Controller
{
    //
    public function index(): View
    {
        $zaposlenici = Zaposlenik::all();
        return view ('zaposlenici.index')->with('zaposlenici',$zaposlenici);
    }
    public function create(): View
    {
        //
        return view('zaposlenici.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $input = $request->all();
        Zaposlenik::create($input);  // Koristite ispravan naziv modela
        return redirect('zaposlenici')->with('flash_message', 'Zaposlenik Dodan!');
    }
    
    public function show(string $id): View
    {
        $zaposlenici = Zaposlenik::find($id);
        return view('zaposlenici.show')->with('zaposlenici', $zaposlenici);
    }

    public function edit(string $id): View
    {
        $zaposlenici = Zaposlenik::find($id);
        return view('zaposlenici.edit')->with('zaposlenici', $zaposlenici);
    }

    public function update(Request $request,string $id): RedirectResponse
    {
        $zaposlenici = Zaposlenik::find($id);
        $input = $request->all();
        $zaposlenici->update($input);
        return redirect('zaposlenici')->with('flash_message', 'Spremljene promjene!');
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $zaposlenik = Zaposlenik::findOrFail($id);  // Preuzmi zaposlenika iz baze
            $zaposlenik->delete();  // Obrisi zaposlenika
    
            // Resetuj auto-increment vrednost na 1
            \DB::statement('ALTER TABLE zaposlenici AUTO_INCREMENT = 1');
    
            return redirect('zaposlenici')->with('flash_message', 'Zaposlenik obrisan!');
        } catch (\Exception $e) {
            return back()->with('error_message', 'Greška prilikom brisanja zaposlenika: ' . $e->getMessage());
        }
    }
    
}
