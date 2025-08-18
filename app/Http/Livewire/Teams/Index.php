<?php

namespace App\Http\Livewire\Teams;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Team;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $sportType = '';
    public $region = '';
    public $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
        'sportType' => ['except' => ''],
        'region' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teams = Team::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->sportType, function ($query) {
                $query->where('sport_type', $this->sportType);
            })
            ->when($this->region, function ($query) {
                $query->where('region', $this->region);
            })
            ->latest()
            ->paginate($this->perPage);

        $sportTypes = Team::distinct()->pluck('sport_type')->filter();
        $regions = Team::distinct()->pluck('region')->filter();

        return view('livewire.teams.index', [
            'teams' => $teams,
            'sportTypes' => $sportTypes,
            'regions' => $regions,
        ]);
    }
}
