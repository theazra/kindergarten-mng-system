<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HolidayController extends Controller
{
    public function getHolidays()
    {
        // API ključ koji ste dobili
        $apiKey = 'f3aNJNxPB5LFX2vQzy4bR3EtUYfLQbkv';
        $country = 'BA';  // Zamijenite sa željenom zemljom (npr. BA za Bosnu i Hercegovinu)
        $year = now()->year;

        // Pozivanje API-a Calendarific
        $response = Http::get('https://calendarific.com/api/v2/holidays', [
            'api_key' => $apiKey,
            'country' => $country,
            'year' => $year,
        ]);

        // Provera da li je API uspešno odgovorio
        if ($response->successful()) {
            // Vraćanje podataka u JSON formatu
            return response()->json($response->json());
        }

        // Ako dođe do greške, vratite poruku o grešci
        return response()->json(['error' => 'Failed to fetch holidays'], 500);
    }
}
