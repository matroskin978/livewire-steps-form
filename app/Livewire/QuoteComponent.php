<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class QuoteComponent extends Component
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
            $quote = Http::get('http://api.forismatic.com/api/1.0/', [
                'method' => 'getQuote',
                'format' => 'json',
                'lang' => 'ru',
            ])->throw()->json();
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
//            $this->js('alert("Error component")');
        }
        return view('livewire.quote-component', [
            'quote' => $quote ?? [],
        ]);
    }
};
