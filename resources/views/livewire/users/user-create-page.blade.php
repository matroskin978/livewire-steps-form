<div class="container my-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">

            <a href="{{ route('users.index') }}" class="btn btn-primary mb-3">Users</a>

            <form wire:submit="save">

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" placeholder="Name">
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input wire:model="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" placeholder="Email">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input wire:model="password" type="password"
                           class="form-control @error('password') is-invalid @enderror" id="password"
                           placeholder="Password">
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                @foreach($phones as $index => $phone)
                    <div class="row mb-3">
                        <div class="{{ $loop->first ? 'col-md-6' : 'col-md-4' }}">
                            <label for="phones.{{ $index }}.phone_mobile" class="form-label">Mobile phone</label>
                            <input
                                wire:model="phones.{{ $index }}.phone_mobile"
                                class="form-control @error("phones.$index.phone_mobile") is-invalid @enderror"
                                x-mask="+99(999)999-99-99"
                                type="tel"
                                id="phones.{{ $index }}.phone_mobile"
                                placeholder="Mobile phone">
                            @error("phones.$index.phone_mobile")
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="{{ $loop->first ? 'col-md-6' : 'col-md-4' }}">
                            <label for="phones.{{ $index }}.phone_city" class="form-label">City phone</label>
                            <input
                                wire:model="phones.{{ $index }}.phone_city"
                                class="form-control @error("phones.$index.phone_city") is-invalid @enderror"
                                x-mask="+99(999)999-99-99"
                                type="tel"
                                id="phones.{{ $index }}.phone_city"
                                placeholder="City phone">
                            @error("phones.$index.phone_city")
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        @if(!$loop->first)
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="button" class="btn btn-danger" wire:click="removePhones({{ $index }})">Remove</button>
                            </div>
                        @endif
                    </div>
                @endforeach

                <button type="button" class="btn btn-success mb-3" wire:click="addPhones">Add phones</button>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <div wire:loading wire:target="save">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>
