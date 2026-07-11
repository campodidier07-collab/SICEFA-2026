<?php

namespace Modules\PROCENTRO\Http\Livewire\Activity;

use Livewire\Component;
use Modules\SICA\Entities\Sector;

class Create extends Component
{
    public $sectors; // Productive areas
    public $sector_id; // Selected productive area
    public $productive_units; // Productive units
    public $productive_unit_id; // Selected productive units
    public $description; // Activity description

    public function mount()
    {
        $this->sectors = Sector::orderBy('name')->get();
        $this->productive_units = collect(); 
        $this->sector_id = old('sector_id');
        $this->productive_unit_id = old('productive_unit_id', []);
        $this->description = old('description');

        if ($this->sector_id) {
            $this->productive_units = Sector::find($this->sector_id)
                ->productive_units()->orderBy('name')->get();
        }
    }

    public function render()
    {
        return view('procentro::livewire.activity.create');
    }

    // Detect productive area selector value change
    public function updatedSectorId()
    {
        $this->productive_unit_id = [];
        // Verify that the productive area is not null
        if (!$this->sector_id) {
            $this->productive_units = collect(); 
            return;
        }
        $this->productive_units = Sector::find($this->sector_id)->productive_units()->orderBy('name')->get();
    }
}