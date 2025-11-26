<?php

namespace App\Livewire;

use App\Models\Employee;
use Livewire\Component;

class EmployeeCreateComponent extends Component
{

    public $name;
    public $lastname;
    public $dob;
    public $country;
    public $city;
    public $state;
    public $zip;
    public $phone;
    public $email;
    public $salary;

    public $steps = [
        1 => true,
        2 => false,
        3 => false,
    ];

    public function goToStep($step)
    {
        if (isset($this->steps[$step])) {
            $this->steps = array_map(fn() => false, $this->steps);
            $this->steps[$step] = true;
        }
    }

    public function save()
    {
        $valadated = $this->validate([
            'name' => 'required|max:255',
            'lastname' => 'required|max:255',
            'dob' => 'required|max:255',
            'country' => 'required|max:255',
            'city' => 'required|max:255',
            'state' => 'required|max:255',
            'zip' => 'required|max:255',
            'phone' => 'required|max:255',
            'email' => 'required|max:255',
            'salary' => 'required|max:255',
        ]);

        Employee::create($valadated);
        $this->js('alert("Employee Created Successfully");');
        $this->reset();
        $this->dispatch('close-employee-modal');
    }

    public function render()
    {
        return view('livewire.employee-create-component');
    }

    public function setSteps(array $steps): EmployeeCreateComponent
    {
        $this->steps = $steps;
        return $this;
    }
}
