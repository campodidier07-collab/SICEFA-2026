<?php

namespace Modules\PROCENTRO\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\SICA\Entities\App;
use Modules\SICA\Entities\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Consult PROCENTRO application to register roles
        $app = App::where('name', 'PROCENTRO')->firstOrFail();

        // Register or update Superadministrator role
        $role_super_admin = Role::updateOrCreate(['slug' => 'superadmin'], [
            'name' => 'Super Administrador',
            'description' => 'Rol Superadministrador de SICEFA',
            'description_english' => 'Role Super administrator of SICEFA',
            'full_access' => 'Si',
            'app_id' => $app->id
        ]);

        // Register or update PROCENTRO Administrator role
        $role_admin = Role::updateOrCreate(['slug' => 'procentro.admin'], [
            'name' => 'Administrador',
            'description' => 'Rol Administrador de la aplicación PROCENTRO',
            'description_english' => 'PROCENTRO application Administrator role',
            'full_access' => 'No',
            'app_id' => $app->id
        ]);

        // Register or update PROCENTRO Passant role
        $role_passant = Role::updateOrCreate(['slug' => 'procentro.passant'], [
            'name' => 'Pasante',
            'description' => 'Rol Pasante de la aplicación PROCENTRO',
            'description_english' => 'PROCENTRO application Passant role',
            'full_access' => 'No',
            'app_id' => $app->id
        ]);

        // Register or update PROCENTRO Senaempresa role
        $role_senaempresa = Role::updateOrCreate(['slug' => 'procentro.senaempresa'], [
            'name' => 'Senaempresa',
            'description' => 'Rol Senaempresa de la aplicación PROCENTRO',
            'description_english' => 'PROCENTRO application Senaempresa role',
            'full_access' => 'No',
            'app_id' => $app->id
        ]);


        // Consult users
        $user_super_admin = User::where('nickname','JDGM0331')->firstOrFail();
        $user_admin = User::where('nickname', 'LUANMARA')->firstOrFail();
        $user_passant = User::where('nickname', 'MIANFAPO')->firstOrFail();
        $user_senaempresa = User::where('nickname', 'MASTOSLI')->firstOrFail();


        // Role assignment for PROCENTRO application users
        // (Syncing relationships without deleting existing ones)
        $user_super_admin->roles()->syncWithoutDetaching([$role_super_admin->id]);
        $user_admin->roles()->syncWithoutDetaching([$role_admin->id]);
        $user_passant->roles()->syncWithoutDetaching([$role_passant->id]);
        $user_senaempresa->roles()->syncWithoutDetaching([$role_senaempresa->id]);
    }
}
