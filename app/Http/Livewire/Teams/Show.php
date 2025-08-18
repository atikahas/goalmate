<?php

namespace App\Http\Livewire\Teams;

use Livewire\Component;
use App\Models\Team;

class Show extends Component
{
    public Team $team;

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function render()
    {
        return view('livewire.teams.show', [
            'team' => $this->team
        ]);
    }
}
