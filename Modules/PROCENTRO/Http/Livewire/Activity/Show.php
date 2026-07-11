<?php

namespace Modules\PROCENTRO\Http\Livewire\Activity;

use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Modules\SICA\Entities\ProductiveUnit;
use Modules\SICA\Entities\Sector;

class Show extends Component
{

    public string $current_role_livewire = ''; // Current role
    public $sectors; // Productive areas
    public $sector_id; // Selected productive area
    public $productive_units; // Productive units
    public $productive_unit_id; // Selected productive unit
    public $activities; // Activities

    public function mount()
    {
        $this->current_role_livewire = getRoleRouteName(Route::currentRouteName()) ?? '';
        $this->sectors = Sector::orderBy('name')->get();

        // If redirected after a successful activity creation, pre-select the relevant productive unit
        $lastProductiveUnitId = session()->pull('last_productive_unit_id');
        if ($lastProductiveUnitId) {
            $productiveUnit = ProductiveUnit::find($lastProductiveUnitId);
            if ($productiveUnit) {
                $this->sector_id = $productiveUnit->sector_id;
                $this->productive_units = Sector::find($this->sector_id)
                    ->productive_units()->orderBy('name')->get();
                $this->productive_unit_id = $productiveUnit->id;
                $this->activities = $productiveUnit->activities()->orderBy('name')->get();
            }
        }
    }

    public function render()
    {
        return view('procentro::livewire.activity.show');
    }

    // Detect productive area selector value change
    public function updatedSectorId()
    {
        $this->activities = null;
        $this->productive_unit_id = null;
        // Verify that the productive area is not null
        if (!$this->sector_id) {
            $this->productive_units = null;
            return;
        }
        $this->productive_units = Sector::find($this->sector_id)->productive_units()->orderBy('name')->get();
    }

    // Detect productive unit selector value change
    public function updatedProductiveUnitId()
    {
        // Verify that the productive unit is not null
        if (!$this->productive_unit_id) {
            $this->activities = null;
            return;
        }
        $this->activities = ProductiveUnit::find($this->productive_unit_id)->activities()->orderBy('name')->get();
    }

}
