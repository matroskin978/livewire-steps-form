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

    public $step = 1;

    protected $rules = [
        1 => [
            'name' => 'required|max:255',
            'lastname' => 'required|max:255',
            'dob' => 'required|max:255',
        ],
        2 => [
            'country' => 'required|max:255',
            'city' => 'required|max:255',
            'state' => 'required|max:255',
            'zip' => 'required|max:255',
        ],
        3 => [
            'phone' => 'required|max:255',
            'email' => 'required|max:255',
            'salary' => 'required|max:255',
        ]
    ];

    public function goToStep($step)
    {
        if (in_array($step, [1, 2, 3])) {
            if ($this->step < $step) {
                $this->validate($this->rules[$this->step]);
            }
            $this->step = $step;
        }
    }

    public function save()
    {
        $validated = $this->validate(array_merge(...array_values($this->rules)));

        Employee::create($validated);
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
