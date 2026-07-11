<?php

namespace Modules\PROCENTRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\SICA\Entities\App;
use Modules\SICA\Entities\Permission;
use Modules\SICA\Entities\Role;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Define permission arrays to be assigned to roles
        $permissions_admin = [];
        $permissions_passant = [];
        $permissions_senaempresa = [];

        // Consult PROCENTRO application to register roles
        $app = App::where('name', 'PROCENTRO')->first();


        // ===================== Permissions to PROCENTRO ==================
        // Administrator control panel (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.index'], [
            'name' => 'Panel de control del Administrador (Administrador)',
            'description' => 'Panel de control del Administrador',
            'description_english' => 'Administrator Control Panel',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Passant control panel (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.index'], [
            'name' => 'Panel de control del Pasante (Pasante)',
            'description' => 'Panel de control del Passante',
            'description_english' => 'Passant Control Panel',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // Senaempresaa control panel (Senaempresa)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.senaempresa.index'], [
            'name' => 'Panel de control del Senaempresa (Senaempresa)',
            'description' => 'Panel de control de Senaempresa',
            'description_english' => 'Senaempresa Control Panel',
            'app_id' => $app->id
        ]);
        $permissions_senaempresa[] = $permission->id;

        // List of registered activities (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.activity.index'], [
            'name' => 'Lista de actividades registradas (Administrador)',
            'description' => 'Lista de actividades registradas',
            'description_english' => 'List of registered activities',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // List of registered activities (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.activity.index'], [
            'name' => 'Lista de actividades registradas (Pasante)',
            'description' => 'Lista de actividades registradas',
            'description_english' => 'List of registered activities',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // List of registered activities (Senaempresa)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.senaempresa.activity.index'], [
            'name' => 'Lista de actividades registradas (Senaempresa)',
            'description' => 'Lista de actividades registradas',
            'description_english' => 'List of registered activities',
            'app_id' => $app->id
        ]);
        $permissions_senaempresa[] = $permission->id;

        // Activity registration form (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.activity.create'], [
            'name' => 'Formulario de regitro de actividad (Administrador)',
            'description' => 'Formulario de regitro de actividad',
            'description_english' => 'Activity registration form',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Activity registration form (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.activity.create'], [
            'name' => 'Formulario de regitro de actividada (Pasante)',
            'description' => 'Formulario de regitro de actividad',
            'description_english' => 'Activity registration form',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // Activity registration form (Senaempresa)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.senaempresa.activity.create'], [
            'name' => 'Formulario de regitro de actividada (Senaempresa)',
            'description' => 'Formulario de regitro de actividad',
            'description_english' => 'Activity registration form',
            'app_id' => $app->id
        ]);
        $permissions_senaempresa[] = $permission->id;

        // Register activity (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.activity.store'], [
            'name' => 'Registro de actividad (Administrador)',
            'description' => 'Registro de actividad',
            'description_english' => 'Activity registration',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Register activity (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.activity.store'], [
            'name' => 'Registro de actividad (Pasante)',
            'description' => 'Registro de actividad',
            'description_english' => 'Activity registration',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // Register activity (Senaempresa)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.senaempresa.activity.store'], [
            'name' => 'Registro de actividad (Senaempresa)',
            'description' => 'Registro de actividad',
            'description_english' => 'Activity registration',
            'app_id' => $app->id
        ]);
        $permissions_senaempresa[] = $permission->id;   

        // Activity update form (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.activity.edit'], [
            'name' => 'Formulario de actualización de actividad (Administrador)',
            'description' => 'Formulario de actualización de actividad',
            'description_english' => 'Activity update form',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Activity update form (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.activity.edit'], [
            'name' => 'Formulario de actualización de actividad (Pasante)',
            'description' => 'Formulario de actualización de actividad',
            'description_english' => 'Activity update form',
            'app_id' => $app->id
        ]);                 
        $permissions_passant[] = $permission->id;

        // Activity update form (Senaempresa)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.senaempresa.activity.edit'], [
            'name' => 'Formulario de actualización de actividad (Senaempresa)',
            'description' => 'Formulario de actualización de actividad',
            'description_english' => 'Activity update form',
            'app_id' => $app->id
        ]);     
        $permissions_senaempresa[] = $permission->id;

        // Update activity (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.activity.update'], [
            'name' => 'Actualización de actividad (Administrador)',
            'description' => 'Actualización de actividad',
            'description_english' => 'Activity update',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Update activity (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.activity.update'], [
            'name' => 'Actualización de actividad (Pasante)',
            'description' => 'Actualización de actividad',
            'description_english' => 'Activity update',
            'app_id' => $app->id
        ]);             
        $permissions_passant[] = $permission->id;

        // Update activity (Senaempresa)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.senaempresa.activity.update'], [
            'name' => 'Actualización de actividad (Senaempresa)',
            'description' => 'Actualización de actividad',
            'description_english' => 'Activity update',
            'app_id' => $app->id
        ]);
        $permissions_senaempresa[] = $permission->id;

        // Delete activity (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.activity.destroy'], [
            'name' => 'Eliminación de actividad (Administrador)',
            'description' => 'Eliminación de actividad',
            'description_english' => 'Activity deletion',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;


        // ===================== Permissions to Collaborators ==================
        // List of registered collaborators (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.collaborator.index'], [
            'name' => 'Lista de colaboradores registrados (Administrador)',
            'description' => 'Lista de colaboradores registrados',
            'description_english' => 'List of registered collaborators',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // List of registered collaborators (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.collaborator.index'], [
            'name' => 'Lista de colaboradores registrados (Pasante)',
            'description' => 'Lista de colaboradores registrados',
            'description_english' => 'List of registered collaborators',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // List of registered collaborators (Senaempresa)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.senaempresa.collaborator.index'], [
            'name' => 'Lista de colaboradores registrados (Senaempresa)',
            'description' => 'Lista de colaboradores registrados',
            'description_english' => 'List of registered collaborators',
            'app_id' => $app->id
        ]);
        $permissions_senaempresa[] = $permission->id;

        // Collaborator registration form (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.collaborator.create'], [
            'name' => 'Formulario de registro de colaborador (Administrador)',
            'description' => 'Formulario de registro de colaborador',
            'description_english' => 'Collaborator registration form',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Collaborator registration form (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.collaborator.create'], [
            'name' => 'Formulario de registro de colaborador (Pasante)',
            'description' => 'Formulario de registro de colaborador',
            'description_english' => 'Collaborator registration form',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // Register collaborator (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.collaborator.store'], [
            'name' => 'Registro de colaborador (Administrador)',
            'description' => 'Registro de colaborador',
            'description_english' => 'Collaborator registration',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Register collaborator (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.collaborator.store'], [
            'name' => 'Registro de colaborador (Pasante)',
            'description' => 'Registro de colaborador',
            'description_english' => 'Collaborator registration',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // Collaborator update form (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.collaborator.edit'], [
            'name' => 'Formulario de actualización de colaborador (Administrador)',
            'description' => 'Formulario de actualización de colaborador',
            'description_english' => 'Collaborator update form',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Collaborator update form (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.collaborator.edit'], [
            'name' => 'Formulario de actualización de colaborador (Pasante)',
            'description' => 'Formulario de actualización de colaborador',
            'description_english' => 'Collaborator update form',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // Update collaborator (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.collaborator.update'], [
            'name' => 'Actualización de colaborador (Administrador)',
            'description' => 'Actualización de colaborador',
            'description_english' => 'Collaborator update',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;

        // Update collaborator (Passant)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.passant.collaborator.update'], [
            'name' => 'Actualización de colaborador (Pasante)',
            'description' => 'Actualización de colaborador',
            'description_english' => 'Collaborator update',
            'app_id' => $app->id
        ]);
        $permissions_passant[] = $permission->id;

        // Delete collaborator (Administrator)
        $permission = Permission::updateOrCreate(['slug' => 'procentro.admin.collaborator.destroy'], [
            'name' => 'Eliminación de colaborador (Administrador)',
            'description' => 'Eliminación de colaborador',
            'description_english' => 'Collaborator deletion',
            'app_id' => $app->id
        ]);
        $permissions_admin[] = $permission->id;


        // Consulta de ROLES
        $rol_admin = Role::where('slug', 'procentro.admin')->first(); // Rol Administrador
        $rol_passant = Role::where('slug', 'procentro.passant')->first(); // Rol Pasante
        $rol_senaempresa = Role::where('slug', 'procentro.senaempresa')->first(); // Rol Senaempresa

        // Asignación de PERMISOS para los ROLES de la aplicación PROCENTRO (Sincronización de las relaciones sin eliminar las relaciones existentes)
        $rol_admin->permissions()->syncWithoutDetaching($permissions_admin);
        $rol_passant->permissions()->syncWithoutDetaching($permissions_passant);
        $rol_senaempresa->permissions()->syncWithoutDetaching($permissions_senaempresa);
    }
}
