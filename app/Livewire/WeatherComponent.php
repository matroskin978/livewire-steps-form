<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class WeatherComponent extends Component
{

    public function placeholder()
    {
        return <<<'HTML'
            <div class="position-relative" style="min-height: 50px;">
                <div class="update-loading" >
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        HTML;
    }

    public function render()
    {
        try {
            $weather = Http::get('https://api.openweathermap.org/data/2.5/weather', [
                'q' => 'париж,fr',
                'units' => 'metric',
                'lang' => 'ru',
                'appid' => config('app.weather_key')
            ])->throw()->json();
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
//            $this->js('alert("Error component")');
        }
        return view('livewire.weather-component', [
            'weather' => $weather ?? []
        ]);
    }
}
