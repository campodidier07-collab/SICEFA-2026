<?php

namespace Modules\PROCENTRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\SICA\Entities\EPS;
use Modules\SICA\Entities\PensionEntity;
use Modules\SICA\Entities\Person;
use Modules\SICA\Entities\PopulationGroup;

class PeopleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Consult or register Population Group
        $population_group = PopulationGroup::firstOrCreate(['name' => 'NINGUNA']);

        // Consult or register EPS
        $eps = EPS::firstOrCreate(['name' => 'NO REGISTRA']);

        // Consult or register Pension Entity
        $pension_entity = PensionEntity::firstOrCreate(['name' => 'NO REGISTRA']);

        // Consult or register data for Jesús David Guevara Munar (Superadministrator)
        Person::firstOrCreate(['document_number' => 1004494010], [
            'document_type' => 'Cédula de ciudadanía',
            'first_name' => 'JESÚS DAVID',
            'first_last_name' => 'GUEVARA',
            'second_last_name' => 'MUNAR',
            'eps_id' => $eps->id,
            'population_group_id' => $population_group->id,
            'pension_entity_id' => $pension_entity->id
        ]);

        // Consult or register data for Luz Angela Mazabel Ramirez (PROCENTRO Administrator)
        Person::firstOrCreate(['document_number' => 1080186910], [
            'document_type' => 'Cédula de ciudadanía',
            'first_name' => 'LUZ ANGELA',
            'first_last_name' => 'MAZABEL',
            'second_last_name' => 'RAMIREZ',
            'eps_id' => $eps->id,
            'population_group_id' => $population_group->id,
            'pension_entity_id' => $pension_entity->id
        ]);

        // Consult or register data for Miguel Andrés Fajardo Polanía (PROCENTRO Passant)
        Person::firstOrCreate(['document_number' => 1109187149], [
            'document_type' => 'Cédula de ciudadanía',
            'first_name' => 'MIGUEL ANDRES',
            'first_last_name' => 'FAJARDO',
            'second_last_name' => 'POLANIA',
            'eps_id' => $eps->id,
            'population_group_id' => $population_group->id,
            'pension_entity_id' => $pension_entity->id
        ]);

        // Consult or register data for Manuel Steven Ossa Lievano (PROCENTRO Senaempresa)
        Person::firstOrCreate(['document_number' => 1000226706], [
            'document_type' => 'Cédula de ciudadanía',
            'first_name' => 'MANUEL STEVEN',
            'first_last_name' => 'OSSA',
            'second_last_name' => 'LIEVANO',
            'eps_id' => $eps->id,
            'population_group_id' => $population_group->id,
            'pension_entity_id' => $pension_entity->id
        ]);
    }
}
