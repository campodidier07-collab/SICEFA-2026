<?php

namespace Modules\PROCENTRO\Http\Livewire\Collaborator;

use Livewire\Component;
use Modules\SICA\Entities\Person;
use Modules\SICA\Entities\EPS;
use Modules\SICA\Entities\PopulationGroup;
use Modules\SICA\Entities\PensionEntity;

class PersonSearch extends Component
{
    public $document_number;  // Document number to search
    public $person;           // Found person (or null)
    public $person_exists;    // Whether the person was found
    public $searched;         // Whether a search has been performed

    // Data for new person form
    public $eps_list;
    public $population_groups;
    public $pension_entities;

    public function mount()
    {
        $this->person = null;
        $this->person_exists = false;
        $this->searched = false;
        $this->document_number = old('document_number');
        $this->eps_list = EPS::orderBy('name')->get();
        $this->population_groups = PopulationGroup::orderBy('name')->get();
        $this->pension_entities = PensionEntity::orderBy('name')->get();

        // Restore search state after validation failure
        if ($this->document_number) {
            $this->searchPerson();
        }
    }

    public function render()
    {
        return view('procentro::livewire.collaborator.person-search');
    }

    // Search person by document number
    public function searchPerson()
    {
        $this->searched = true;
        if (!$this->document_number) {
            $this->person = null;
            $this->person_exists = false;
            return;
        }

        $person = Person::where('document_number', $this->document_number)->first();
        if ($person) {
            $this->person = $person;
            $this->person_exists = true;
        } else {
            $this->person = null;
            $this->person_exists = false;
        }
    }

    // Reset search when document number changes
    public function updatedDocumentNumber()
    {
        $this->searched = false;
        $this->person = null;
        $this->person_exists = false;
    }
}
