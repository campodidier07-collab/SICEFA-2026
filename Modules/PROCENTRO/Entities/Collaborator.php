<?php

namespace Modules\PROCENTRO\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\SICA\Entities\Person;
use OwenIt\Auditing\Contracts\Auditable;

class Collaborator extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable, // Audit trail of chages made to the database
        SoftDeletes; // Soft delete

    protected $fillable = [ // Fillable attributes (mass assignment)
        'person_id',
        'type',
        'status'
    ];

    protected $dates = ['deleted_at']; // Attributes that must be treated as Carbon objects

    protected $hidden = [ // Attributes hidden to not represent them in the outputs with JSON format
        'created_at',
        'updated_at'
    ];

    // RELACIONES
    public function person(){ // Access to the information of the person associated with the collaborator
        return $this->belongsTo(Person::class);
    }

}
