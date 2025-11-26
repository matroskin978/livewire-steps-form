<div class="position-relative">

    <div class="update-loading" wire:loading>
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <div class="card-body">

        @if(!empty($quote))
            <figure>
                <blockquote class="blockquote">
                    <p class="fs-6">{{ $quote['quoteText'] }}</p>
                </blockquote>
                <figcaption class="blockquote-footer">
                    @if($quote['quoteAuthor'])
                        {{ $quote['quoteAuthor'] }}
                    @else
                        Автор неизвестен
                    @endif
                </figcaption>
            </figure>
        @else
            <p>Попробуйте обновить компонент...</p>
        @endif

        <p class="text-end"><a href="#" wire:click.prevent="$refresh">Refresh</a></p>
    </div>
</div>

