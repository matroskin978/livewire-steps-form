<div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeModal">Create employee</button>

    <!-- Modal -->
    <div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">


            <div class="modal-content position-relative">

                <div class="update-loading" wire:loading>
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="employeeModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form wire:submit="save">

                        <div @if($step != 1) class="d-none" @endif>
                            <h3>General</h3>

                            <div class="mb-3">
                                <label for="name" class="col-form-label">Name:</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" wire:model="name">
                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="lastname" class="col-form-label">Lastname:</label>
                                <input type="text" class="form-control @error('lastname') is-invalid @enderror" id="lastname" wire:model="lastname">
                                @error('lastname')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="dob" class="col-form-label">DOB:</label>
                                <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" wire:model="dob">
                                @error('dob')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <button type="button" class="btn btn-secondary" wire:click="goToStep(2)">Next</button>
                        </div>

                        <div @if($step != 2) class="d-none" @endif>
                            <h3>Address</h3>

                            <div class="mb-3">
                                <label for="country" class="col-form-label">Country:</label>
                                <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" wire:model="country">
                                @error('country')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="state" class="col-form-label">State:</label>
                                <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" wire:model="state">
                                @error('state')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="city" class="col-form-label">City:</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" wire:model="city">
                                @error('city')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="zip" class="col-form-label">ZIP:</label>
                                <input type="text" class="form-control @error('zip') is-invalid @enderror" id="zip" wire:model="zip">
                                @error('zip')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <button type="button" class="btn btn-secondary" wire:click="goToStep(1)">Prev</button>
                            <button type="button" class="btn btn-secondary" wire:click="goToStep(3)">Next</button>
                        </div>

                        <div @if($step != 3) class="d-none" @endif>
                            <h3>Additional</h3>

                            <div class="mb-3">
                                <label for="email" class="col-form-label">Email:</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" wire:model="email">
                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="col-form-label">Phone:</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" wire:model="phone">
                                @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="salary" class="col-form-label">Salary:</label>
                                <input type="text" class="form-control @error('salary') is-invalid @enderror" id="salary" wire:model="salary">
                                @error('salary')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <button type="button" class="btn btn-secondary" wire:click="goToStep(2)">Prev</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>

</div>

@script
<script>

    window.addEventListener('close-employee-modal', e => {
        let modalEl = document.getElementById('employeeModal');
        let modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) {
            modalInstance.hide();
        }
    });

</script>
@endscript
