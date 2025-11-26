<div class="position-relative">

    <div class="update-loading" wire:loading>
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <div class="card-body">

        @if(!empty($weather))
            <b>City:</b> {{ $weather['name'] }} <br>
            <b>Description:</b> {{ $weather['weather'][0]['description'] }} <br>
            <b>Temp:</b> {{ $weather['main']['temp'] }} <br>
            <b>Temp feels like:</b> {{ $weather['main']['feels_like'] }} <br>
        @else
            <p>Попробуйте обновить компонент...</p>
        @endif

        <p class="text-end"><a href="#" wire:click.prevent="$refresh">Refresh</a></p>
    </div>
</div>


