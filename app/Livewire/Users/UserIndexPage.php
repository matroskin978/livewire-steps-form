<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;

class UserIndexPage extends Component
{

    public function userDelete(User $user)
    {
        $user->phones()->delete();
        $user->delete();
        session()->flash('success', 'User deleted successfully.');
    }

    public function render()
    {
        $users = User::all();
        return view('livewire.users.user-index-page', compact('users'));
    }
}
