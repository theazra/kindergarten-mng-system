<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Zaposlenik;  // Dodajte ovu liniju
use App\Models\Uplata;  // Dodajte ovu liniju
use App\Models\Upis;  // Dodajte ovu liniju
use App\Models\Polaznik;  // Dodajte ovu liniju

use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

     
        $courses = Course::with('zaposlenik')->get(); // Učitavanje zaposlenika
        return view('courses.index', compact('courses'));

        /*
        $courses = Course::all();
        return view ('courses.index')->with('courses',$courses); */
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $zaposlenici = Zaposlenik::pluck('ime','id');
        return view('courses.create',compact('zaposlenici'));

        //return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->all();
        Course::create($input);  // Koristite ispravan naziv modela
        return redirect('courses')->with('flash_message', 'Grupa Dodana!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::with('zaposlenik')->find($id);  // Učitajte povezane podatke
        return view('courses.show', compact('course'));  // Prosledite $course u view
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $courses = Course::find($id);
        $zaposlenici = Zaposlenik::pluck('ime', 'id');  // Učitajte sve zaposlenike
        return view('courses.edit', compact('courses', 'zaposlenici'));  // Proslijedite zaposlenike u view
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::find($id);
        $input = $request->all();
        $course->update($input);
        return redirect('courses')->with('flash_message', 'Spremljene promjene!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $course = Course::findOrFail($id);  // Preuzmi kurs iz baze
            $course->delete();  // Obrisi kurs
        
            // Resetuj auto-increment vrednost na 1
            \DB::statement('ALTER TABLE courses AUTO_INCREMENT = 1');
            
            // Alternativa za resetovanje auto-increment-a u MySQL-u
            \DB::statement('SET @COUNT = 0; UPDATE courses SET id = @COUNT := @COUNT + 1; ALTER TABLE courses AUTO_INCREMENT = 1;');
    
            return redirect('courses')->with('flash_message', 'Grupa obrisana!');
        } catch (\Exception $e) {
            return back()->with('error_message', 'Greška prilikom brisanja grupe: ' . $e->getMessage());
        }
    }

    
}
