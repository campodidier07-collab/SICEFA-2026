<?php

namespace Modules\PROCENTRO\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\PROCENTRO\Entities\Collaborator;
use Modules\SICA\Entities\Person;
use Illuminate\Support\Facades\Route;

class CollaboratorController extends Controller
{
    // List of registered collaborators
    public function index()
    {
        $collaborators = Collaborator::with('person')->orderBy('updated_at', 'DESC')->get();
        $view = [
            'title_page' => trans('procentro::controllers.collaborator_index_tp'),
            'title_view' => trans('procentro::controllers.collaborator_index_tv')
        ];
        return view('procentro::collaborator.index', compact('view', 'collaborators'));
    }

    // Collaborator registration form
    public function create()
    {
        $view = [
            'title_page' => trans('procentro::controllers.collaborator_create_tp'),
            'title_view' => trans('procentro::controllers.collaborator_create_tv')
        ];
        return view('procentro::collaborator.create', compact('view'));
    }

    // Register collaborator
    public function store(Request $request)
    {
        $person_exists = $request->input('person_exists');

        // Base rules for collaborator
        $rules = [
            'type'   => 'required|in:Trabajador,Pasante,Apoyo',
            'status' => 'required|in:Activo,Inactivo',
        ];

        $messages = [];

        // If person does not exist, validate person fields
        if (!$person_exists) {
            $rules['document_type']       = 'required';
            $rules['document_number']     = 'required|numeric|unique:people,document_number';
            $rules['first_name']          = 'required|max:100';
            $rules['first_last_name']     = 'required|max:100';
            $rules['second_last_name']    = 'nullable|max:100';
            $rules['eps_id']              = 'required|exists:e_p_s,id';
            $rules['population_group_id'] = 'required|exists:population_groups,id';
            $rules['pension_entity_id']   = 'required|exists:pension_entities,id';
        } else {
            $rules['person_id'] = 'required|exists:people,id';
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Get or create person
        if ($person_exists) {
            $person = Person::findOrFail($request->input('person_id'));
        } else {
            $person = new Person();
            $person->document_type       = $request->input('document_type');
            $person->document_number     = $request->input('document_number');
            $person->first_name          = $request->input('first_name');
            $person->first_last_name     = $request->input('first_last_name');
            $person->second_last_name    = $request->input('second_last_name');
            $person->eps_id              = $request->input('eps_id');
            $person->population_group_id = $request->input('population_group_id');
            $person->pension_entity_id   = $request->input('pension_entity_id');
            $person->save();
        }

        // Check if person is already a collaborator
        $existing = Collaborator::where('person_id', $person->id)->first();
        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['document_number' => trans('procentro::controllers.cs_already_exists')]);
        }

        // Create collaborator
        $collaborator = new Collaborator();
        $collaborator->person_id = $person->id;
        $collaborator->type      = $request->input('type');
        $collaborator->status    = $request->input('status');

        if ($collaborator->save()) {
            $message_procentro = trans('procentro::controllers.cs_success');
            $message_procentro_type = 'success';
        } else {
            $message_procentro = trans('procentro::controllers.cs_error');
            $message_procentro_type = 'error';
        }

        return redirect(route('procentro.'.getRoleRouteName(Route::currentRouteName()).'.collaborator.index'))
            ->with('message_procentro', $message_procentro)
            ->with('message_procentro_type', $message_procentro_type);
    }

    // Collaborator edit form
    public function edit(Collaborator $collaborator)
    {
        $collaborator->load('person');
        $view = [
            'title_page' => trans('procentro::controllers.collaborator_edit_tp'),
            'title_view' => trans('procentro::controllers.collaborator_edit_tv')
        ];
        return view('procentro::collaborator.edit', compact('view', 'collaborator'));
    }

    // Update collaborator
    public function update(Request $request, $collaborator)
    {
        $collaborator = Collaborator::with('person')->findOrFail($collaborator);
        $rules = [
            'first_name'       => 'required|max:100',
            'first_last_name'  => 'required|max:100',
            'second_last_name' => 'nullable|max:100',
            'type'             => 'required|in:Trabajador,Pasante,Apoyo',
            'status'           => 'required|in:Activo,Inactivo',
        ];
        $messages = [];
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update person basic data (never document_type or document_number)
        $person = $collaborator->person;
        $person->first_name       = $request->input('first_name');
        $person->first_last_name  = $request->input('first_last_name');
        $person->second_last_name = $request->input('second_last_name');
        $person->save();

        // Update collaborator
        $collaborator->type   = $request->input('type');
        $collaborator->status = $request->input('status');

        if ($collaborator->save()) {
            $message_procentro = trans('procentro::controllers.cu_success');
            $message_procentro_type = 'success';
        } else {
            $message_procentro = trans('procentro::controllers.cu_error');
            $message_procentro_type = 'error';
        }

        return redirect(route('procentro.'.getRoleRouteName(Route::currentRouteName()).'.collaborator.index'))
            ->with('message_procentro', $message_procentro)
            ->with('message_procentro_type', $message_procentro_type);
    }

    // Delete collaborator
    public function destroy(Collaborator $collaborator){
        if ($collaborator->delete()) {
            $message_procentro = trans('procentro::controllers.cd_success');
            $message_procentro_type = 'success';
        } else {
            $message_procentro = trans('procentro::controllers.cd_error');
            $message_procentro_type = 'error';
        }
        return redirect(route('procentro.'.getRoleRouteName(Route::currentRouteName()).'.collaborator.index'))
            ->with('message_procentro', $message_procentro)
            ->with('message_procentro_type', $message_procentro_type);
    }
}
