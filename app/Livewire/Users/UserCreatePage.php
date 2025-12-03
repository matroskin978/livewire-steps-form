<?php

namespace App\Livewire\Users;

use App\Models\Phone;
use App\Models\User;
use Livewire\Component;

class UserCreatePage extends Component
{

    public $name;
    public $email;
    public $password;
    public $phones = [];

    public function mount()
    {
        $this->phones = [
            ['phone_mobile' => '', 'phone_city' => ''],
        ];
    }

    public function addPhones()
    {
        $this->phones[] = ['phone_mobile' => '', 'phone_city' => ''];
    }

    public function removePhones($index)
    {
        unset($this->phones[$index]);
        $this->phones = array_values($this->phones);
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6',
            'phones.*.phone_mobile' => 'max:17',
            'phones.*.phone_city' => 'max:17',
        ]);

        $user = User::create($validated);
        foreach ($validated['phones'] as $phone) {
            $user->phones()->create($phone);
        }
        session()->flash('success', 'User created successfully.');
        $this->redirectRoute('users.index');
    }

    public function render()
    {
        return view('livewire.users.user-create-page');
    }
}
