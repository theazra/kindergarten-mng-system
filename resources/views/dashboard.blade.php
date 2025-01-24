@extends('layout')

@section('title')

@section('content')
    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h2 class="display-4">Dobrodošli, {{ Auth::user()->name }}!</h2>
                        <p class="lead">Dobrodošli u sistem dječijeg vrtića Pinokio! Ovdje možete upravljati svim funkcijama sistema i pratiti važne informacije.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Polaznici</h5>
                        <p class="card-text">Pregledajte podatke o polaznicima vrtića.</p>
                        <a href="{{ url('/polaznici') }}" class="btn btn-light">Pogledajte više</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Zaposlenici</h5>
                        <p class="card-text">Pregledajte podatke o zaposlenicima u vrtiću.</p>
                        <a href="{{ url('/zaposlenici') }}" class="btn btn-light">Pogledajte više</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Grupe Polaznika</h5>
                        <p class="card-text">Pregledajte grupe polaznika prema razredima.</p>
                        <a href="{{ url('/prati') }}" class="btn btn-light">Pogledajte više</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Content Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h4>Pravilnik vrtića</h4>
                    </div>
                    <div class="card-body">
                        <p>Dobrodošli u sekciju pravilnika vrtića. Ovdje možete pročitati sve važne smjernice i pravila koja se primjenjuju unutar ustanove. Ova pravila osiguravaju sigurno, stimulativno i zdravo okruženje za djecu.</p>
                        <ul>
                            <li>Radno vrijeme vrtića: od 7:00 do 17:00 sati.</li>
                            <li>Roditelji su dužni dovesti dijete najkasnije do 9:00 sati.</li>
                            <li>Vrtić ne radi vikendom.</li>
                            <li>U slučaju bolesti djeteta, potrebno je obavijestiti upravu.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h4>Kalendar događaja</h4>
                    </div>
                    <div class="card-body">
                        <div id="calendar" style="max-width: 80%; margin: 0 auto;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                dayCellClassNames: function(arg) {
                    // Isticanje današnjeg dana
                    if (arg.dateStr === new Date().toISOString().split('T')[0]) {
                        return ['fc-day-today']; // Dodeljujemo FullCalendar-ovu klasu za današnji dan
                    }
    
                    // Isticanje vikenda
                    if (arg.date.getDay() === 0 || arg.date.getDay() === 6) {
                        return ['weekend']; // Klasa za vikend (subota i nedelja)
                    }
                },
                events: function(info, successCallback, failureCallback) {
                    fetch('/holidays')
                        .then(response => response.json())
                        .then(data => {
                            const events = data.response.holidays.map(holiday => ({
                                title: holiday.name,
                                start: holiday.date.iso,
                                description: holiday.description || 'No description available',
                                className: 'holiday'  // Dodajemo klasu za praznike
                            }));
                            successCallback(events);
                        })
                        .catch(error => {
                            console.error('Error fetching holidays:', error);
                            failureCallback(error);
                        });
                }
            });
            calendar.render();
        });
    </script>
    
    <style>
        /* Istakni današnji dan */
        .fc-day-today {
            background-color: #8378a1;  /* Žuta pozadina */
            font-weight: bold;          /* Podebljan tekst */
            border: 2px solid #f44336;  /* Okvir */
        }
    
        /* Istakni vikende (subota i nedelja) - crvena boja */
        .fc-day.weekend {
            background-color: #fa6d63;  /* Crvena pozadina */
            color: rgb(0, 0, 0);               /* Bela boja teksta */
        }
    
        /* Istakni praznik - svetlija crvena boja */
        .fc-day.holiday {
            background-color: #e57373;  /* Svetlija crvena pozadina */
            color: white;               /* Bela boja teksta */
            font-weight: bold;          /* Podebljan tekst */
            border: 2px solid #f44336;  /* Okvir za praznik */
        }
    </style>
    
    
@endsection
