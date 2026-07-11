<?php

namespace Modules\PROCENTRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\SICA\Entities\App;

class AppTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Registro o actualización de la nueva aplicación praa producción de centro
        $app = App::updateOrCreate(['name' => 'PROCENTRO'], [
            'url' => '/procentro/index',
            'color' => '#FFB74D',
            'icon' => 'fas fa-hat-cowboy',
            'description' => 'Producción de Centro',
            'description_english' => 'Center Production'
        ]);

    }
}
