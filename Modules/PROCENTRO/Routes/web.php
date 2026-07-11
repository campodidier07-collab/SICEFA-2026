<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['lang'])->group(function () {  // Middleware for internationalization (language handling) and verification of permissions and roles
    Route::prefix('procentro')->group(function () {  // Add the prefix to the URL (sicefa.test/procentro/...)

        // General routes for the PROCENTRO module
        Route::controller(PROCENTROController::class)->group(function () {
            Route::get('index', 'index')->name('cefa.procentro.index'); // Main and public view of the application (Public)
            Route::get('admin', 'admin')->name('procentro.admin.index'); // Administrator control panel (Administrator)
            Route::get('passant', 'passant')->name('procentro.passant.index'); // Passant control panel (Passant)
            Route::get('senaempresa', 'senaempresa')->name('procentro.senaempresa.index'); // Senaempresaa control panel (Senaempresa)
        });

        // Routes for activities
        Route::controller(ActivityController::class)->group(function () {
            Route::get('admin/activity/index', 'index')->name('procentro.admin.activity.index'); // List of registered activities (Administrator)
            Route::get('passant/activity/index', 'index')->name('procentro.passant.activity.index'); // List of registered activities (Passant)
            Route::get('senaempresa/activity/index', 'index')->name('procentro.senaempresa.activity.index'); // List of registered activities (Senaempresa)
            Route::get('admin/activity/create', 'create')->name('procentro.admin.activity.create'); // Activity registration form (Administrator)
            Route::get('passant/activity/create', 'create')->name('procentro.passant.activity.create'); // Activity registration form (Passant)
            Route::get('senaempresa/activity/create', 'create')->name('procentro.senaempresa.activity.create'); // Activity registration form (Senaempresa)
            Route::post('admin/activity/store', 'store')->name('procentro.admin.activity.store'); // Register activity (Administrator)
            Route::post('passant/activity/store', 'store')->name('procentro.passant.activity.store'); // Register activity (Passant)
            Route::post('senaempresa/activity/store', 'store')->name('procentro.senaempresa.activity.store'); // Register activity (Senaempresa)
            Route::get('admin/activity/edit/{activity}', 'edit')->name('procentro.admin.activity.edit'); // Activity update form (Administrator)
            Route::get('passant/activity/edit/{activity}', 'edit')->name('procentro.passant.activity.edit'); // Activity update form (Passant)
            Route::get('senaempresa/activity/edit/{activity}', 'edit')->name('procentro.senaempresa.activity.edit'); // Activity update form (Senaempresa)
            Route::put('admin/activity/update/{activity}', 'update')->name('procentro.admin.activity.update'); // Update activity (Administrator)
            Route::put('passant/activity/update/{activity}', 'update')->name('procentro.passant.activity.update'); // Update activity (Passant)
            Route::put('senaempresa/activity/update/{activity}', 'update')->name('procentro.senaempresa.activity.update'); // Update activity (Senaempresa)
            Route::delete('admin/activity/destroy/{activity}', 'destroy')->name('procentro.admin.activity.destroy'); // Delete activity (Administrator)
            Route::delete('passant/activity/destroy/{activity}', 'destroy')->name('procentro.passant.activity.destroy'); // Delete activity (Passant)
            Route::delete('senaempresa/activity/destroy/{activity}', 'destroy')->name('procentro.senaempresa.activity.destroy'); // Delete activity (Senaempresa)
        });

        // Routes for collaborators
        Route::controller(CollaboratorController::class)->group(function () {
            Route::get('admin/collaborator/index', 'index')->name('procentro.admin.collaborator.index'); // List of registered collaborators (Administrator)
            Route::get('passant/collaborator/index', 'index')->name('procentro.passant.collaborator.index'); // List of registered collaborators (Passant)
            Route::get('senaempresa/collaborator/index', 'index')->name('procentro.senaempresa.collaborator.index'); // List of registered collaborators (Senaempresa)
            Route::get('admin/collaborator/create', 'create')->name('procentro.admin.collaborator.create'); // Collaborator registration form (Administrator)
            Route::get('passant/collaborator/create', 'create')->name('procentro.passant.collaborator.create'); // Collaborator registration form (Passant)
            Route::post('admin/collaborator/store', 'store')->name('procentro.admin.collaborator.store'); // Register collaborator (Administrator)
            Route::post('passant/collaborator/store', 'store')->name('procentro.passant.collaborator.store'); // Register collaborator (Passant)
            Route::get('admin/collaborator/edit/{collaborator}', 'edit')->name('procentro.admin.collaborator.edit'); // Collaborator update form (Administrator)
            Route::get('passant/collaborator/edit/{collaborator}', 'edit')->name('procentro.passant.collaborator.edit'); // Collaborator update form (Passant)
            Route::put('admin/collaborator/update/{collaborator}', 'update')->name('procentro.admin.collaborator.update'); // Update collaborator (Administrator)
            Route::put('passant/collaborator/update/{collaborator}', 'update')->name('procentro.passant.collaborator.update'); // Update collaborator (Passant)
            Route::delete('admin/collaborator/destroy/{collaborator}', 'destroy')->name('procentro.admin.collaborator.destroy'); // Delete collaborator (Administrator)
        });

    });
});
