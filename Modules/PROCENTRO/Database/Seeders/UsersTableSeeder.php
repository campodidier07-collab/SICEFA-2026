<?php

namespace Modules\PROCENTRO\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\SICA\Entities\Person;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Register or update user for Jesús David Guevara Munar (Superadministrdor)
        $person = Person::where('document_number', 1004494010)->first();
        User::withTrashed()->updateOrCreate(['person_id' => $person->id], [
            'nickname' => 'JDGM0331',
            'email' => 'jdguevara01@soy.sena.edu.co',
            'deleted_at' => null
        ]);

        // Register or update user for Luz Angela Mazabel Ramirez (Administradora PROCENTRO)
        $person = Person::where('document_number', 1080186910)->first();
        User::withTrashed()->updateOrCreate(['person_id' => $person->id], [
            'nickname' => 'LUANMARA',
            'email' => 'lamazabel@sena.edu.co',
            'deleted_at' => null
        ]);

        // Register or update user for Miguel Andrés Fajardo Polanía (Pasante PROCENTRO)
        $person = Person::where('document_number', 1109187149)->first();
        User::withTrashed()->updateOrCreate(['person_id' => $person->id], [
            'nickname' => 'MIANFAPO',
            'email' => 'fajardopolaniamiguelandres19@gmail.com',
            'deleted_at' => null
        ]);

        // Register or update user for Manuel Steven Ossa Lievano (Senaempresa PROCENTRO)
        $person = Person::where('document_number', 1000226706)->first();
        User::withTrashed()->updateOrCreate(['person_id' => $person->id], [
            'nickname' => 'MASTOSLI',
            'email' => 'stevenlievano7575@gmail.com',
            'deleted_at' => null
        ]);
    }
}
