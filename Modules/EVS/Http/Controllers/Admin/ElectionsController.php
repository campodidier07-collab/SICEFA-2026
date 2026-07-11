<?php

namespace Modules\EVS\Http\Controllers\Admin;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Gate;

use Modules\EVS\Entities\Election;

class ElectionsController extends Controller
{

    // 🔹 LISTAR ELECCIONES
    public function getElections(){
        $elections = Election::orderBy('id','Desc')->get();
        return view('evs::admin.elections.home', ['elections'=>$elections]);
    }

    // 🔹 VISTA CREAR
    public function getElectionAdd(){
        Gate::authorize('haveaccess', 'evs.admin.elections.add');
        return view('evs::admin.elections.add');
    }

    // 🔹 GUARDAR ELECCIÓN
    public function postElectionAdd(Request $request){

        $rules = [
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'
        ];

        $messages = [
            'name.required' => 'Se requiere un nombre para la elección.',
            'start_date.required' => 'Se requiere la fecha de inicio.',
            'end_date.required' => 'Se requiere la fecha de finalización.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if($validator->fails()){
            return back()->withErrors($validator)
                         ->with('message', 'Error en el formulario')
                         ->with('typealert', 'danger');
        }

        $e = new Election;
        $e->name = e($request->name);
        $e->start_date = e($request->start_date);
        $e->end_date = e($request->end_date);
        $e->status = 'Inactivo';

        if($e->save()){
            return redirect(route('evs.admin.elections'))
                ->with('message', 'Elección creada correctamente')
                ->with('typealert', 'success');
        }
    }

    // 🔹 EDITAR
    public function getElectionEdit($id): Factory|View{
        $election = Election::findOrFail($id);
        return view('evs::admin.elections.edit', ['election'=>$election]);
    }

    // 🔹 ELIMINAR
    public function getElectionDelete($id){
        $election = Election::findOrFail($id);

        if ($election->delete()) {
            return back()->with('message', 'Elección eliminada correctamente')
                         ->with('typealert', 'success');
        }

        return back()->with('message', 'Error al eliminar')
                     ->with('typealert', 'danger');
    }

    // 🔥 ACTUALIZAR ELECCIÓN (CORREGIDO)
    public function postElectionEdit(Request $request, $id){

        $rules = [
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required'
        ];

        $messages = [
            'name.required' => 'Se requiere un nombre.',
            'start_date.required' => 'Fecha de inicio requerida.',
            'end_date.required' => 'Fecha de fin requerida.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return back()->withErrors($validator)
                         ->with('message', 'Error en el formulario')
                         ->with('typealert', 'danger');
        }

        $e = Election::findOrFail($id);

        // 🔥 VALIDACIÓN CORRECTA (NO CONTAR LA MISMA ELECCIÓN)
        if ($request->status == 'Activo') {

            $activeCount = Election::where('status', 'Activo')
                ->where('id', '!=', $id) // ✅ CLAVE
                ->count();

            if ($activeCount >= 2) {
                return back()->with('message', 'Solo se permiten máximo 2 elecciones activas.')
                             ->with('typealert', 'danger');
            }
        }

        // 🔹 ACTUALIZAR DATOS
        $e->name = e($request->name);
        $e->start_date = e($request->start_date);
        $e->end_date = e($request->end_date);
        $e->status = e($request->status);

        if ($e->save()) {
            return redirect(route('evs.admin.elections'))
                ->with('message', 'Elección actualizada correctamente')
                ->with('typealert', 'success');
        }
    }

}