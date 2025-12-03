<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;

class UserEditPage extends Component
{

    public User $user;
    public $name;
    public $email;
    public $password;
    public $phones = [];

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phones = $this->user->phones()->select('phone_mobile', 'phone_city')->get()->toArray();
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
            'email' => 'required|email|max:255|unique:users,email,' . $this->user->id,
            'password' => 'nullable|min:6',
            'phones.*.phone_mobile' => 'max:17',
            'phones.*.phone_city' => 'max:17',
        ]);

        if (!$validated['password']) {
            unset($validated['password']);
        }

        $this->user->update($validated);
        $this->user->phones()->delete();
        foreach ($validated['phones'] as $phone) {
            $this->user->phones()->create($phone);
        }
        session()->flash('success', 'User updated successfully.');
        $this->redirectRoute('users.index');
    }

    public function render()
    {
        return view('livewire.users.user-create-page');
    }
}
