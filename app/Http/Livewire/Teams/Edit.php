<?php

namespace App\Http\Livewire\Teams;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Team;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public Team $team;
    public $logo;
    public $name;
    public $description;
    public $sport_type;
    public $region;
    public $currentLogo;

    protected $rules = [
        'name' => 'required|string|max:255|unique:teams,name',
        'logo' => 'nullable|image|max:2048',
        'description' => 'nullable|string',
        'sport_type' => 'nullable|string|max:100',
        'region' => 'nullable|string|max:100',
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->name = $team->name;
        $this->description = $team->description;
        $this->sport_type = $team->sport_type;
        $this->region = $team->region;
        $this->currentLogo = $team->logo;
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:teams,name,' . $this->team->id,
            'logo' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'sport_type' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
        ];
    }

    public function update()
    {
        $validatedData = $this->validate();

        if ($this->logo) {
            // Delete old logo if it exists
            if ($this->currentLogo && Storage::exists('public/' . $this->currentLogo)) {
                Storage::delete('public/' . $this->currentLogo);
            }
            
            $path = $this->logo->store('public/teams');
            $validatedData['logo'] = str_replace('public/', '', $path);
        } else {
            unset($validatedData['logo']);
        }

        $this->team->update($validatedData);

        session()->flash('message', 'Team updated successfully.');
        return redirect()->route('teams.index');
    }

    public function render()
    {
        return view('livewire.teams.edit');
    }
}
