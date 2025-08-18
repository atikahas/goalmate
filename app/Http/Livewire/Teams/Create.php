<?php

namespace App\Http\Livewire\Teams;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Team;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Create extends Component
{
    use WithFileUploads;

    public $name = '';
    public $logo;
    public $description = '';
    public $sport_type = '';
    public $region = '';

    protected $rules = [
        'name' => 'required|string|max:255|unique:teams,name',
        'logo' => 'nullable|image|max:2048', // 2MB max
        'description' => 'nullable|string',
        'sport_type' => 'nullable|string|max:100',
        'region' => 'nullable|string|max:100',
    ];

    public function save()
    {
        $validatedData = $this->validate();

        if ($this->logo) {
            $path = $this->logo->store('public/teams');
            $validatedData['logo'] = str_replace('public/', '', $path);
        }

        Team::create($validatedData);

        session()->flash('message', 'Team created successfully.');
        return redirect()->route('teams.index');
    }

    public function render()
    {
        return view('livewire.teams.create');
    }
}
