<?php

namespace Modules\PROCENTRO\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\SICA\Entities\Activity;
use Modules\SICA\Entities\Sector;
use Modules\SICA\Entities\ActivityType;
use Illuminate\Support\Facades\Route;

class ActivityController extends Controller
{
    // List of registeres activities
    public function index()
    {
        $view = [
            'title_page' => trans('procentro::controllers.activity_index_tp'),
            'title_view' => trans('procentro::controllers.activity_index_tv')
        ];
        return view('procentro::activity.index', compact('view'));
    }

    // Activity registration form
    public function create()
    {
        $view = [
            'title_page' => trans('procentro::controllers.activity_create_tp'),
            'title_view' => trans('procentro::controllers.activity_create_tv')
        ];
        return view('procentro::activity.create', compact('view'));
    }

    // Register activity
    public function store(Request $request)
    {
        $rules = [
            'name'               => 'required|max:100|regex:/^[A-ZÁÉÍÓÚÑ][a-záéíóúña-z0-9\s\-\_\,\.]*$/u',
            'period'             => 'required|max:20|regex:/^[A-ZÁÉÍÓÚÑ][a-záéíóúña-z0-9\s\-\_\,\.]*$/u',
            'sector_id'          => 'required',
            'description'        => 'required|max:300'
        ];
        // Only validate productive_unit_id if the checkbox is NOT checked
        if (!$request->has('all_productive_units')) {
            $rules['productive_unit_id']   = 'required';
        }
        $messages = [
            'name.regex'   => trans('procentro::controllers.as_name_validation'),
            'period.regex' => trans('procentro::controllers.as_period_validation')
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('all_productive_units', $request->has('all_productive_units'));
        }

        // Activity record
        if ($request->has('all_productive_units')) {
            $productive_unit_ids = Sector::find($request->input('sector_id'))
                ->productive_units()
                ->orderBy('name')
                ->pluck('id');
        } else {
            $productive_unit_ids = $request->input('productive_unit_id', []);
        }
        $activity = new Activity();
        $activity->name = e($request->input('name'));
        $activity->activity_type_id = ActivityType::where('name','Producción')->first()->id;
        $activity->period = e($request->input('period'));
        $activity->description = e($request->input('description'));
        $saved = true;
        $last_productive_unit_id = null;

        foreach ($productive_unit_ids as $productive_unit_id) {
            $record = $activity->replicate(); // Clone the model
            $record->productive_unit_id = $productive_unit_id;
            if (!$record->save()) {
                $saved = false;
                break;
            }
            $last_productive_unit_id = $productive_unit_id;
        }

        if ($saved) {
            $message_procentro = trans('procentro::controllers.as_success');
            $message_procentro_type = 'success';
        } else {
            $message_procentro = trans('procentro::controllers.as_error');
            $message_procentro_type = 'error';
        }

        $redirect = redirect(route('procentro.'.getRoleRouteName(Route::currentRouteName()).'.activity.index'))
            ->with('message_procentro', $message_procentro)
            ->with('message_procentro_type', $message_procentro_type);

        if ($saved && $last_productive_unit_id) {
            $redirect->with('last_productive_unit_id', $last_productive_unit_id);
        }

        return $redirect;
    }

    // Activity edit form
    public function edit(Activity $activity)
    {
        $view = [
            'title_page' => trans('procentro::controllers.activity_edit_tp'),
            'title_view' => trans('procentro::controllers.activity_edit_tv')
        ];
        return view('procentro::activity.edit', compact('view', 'activity'));
    }

    // Update activity
    public function update(Request $request, $activity)
    {
        $activity = Activity::findOrFail($activity);
        $rules = [
            'name' => 'required|max:100|regex:/^[A-ZÁÉÍÓÚÑ][a-záéíóúña-z0-9\s\-\_\,\.]*$/u',
            'period' => 'required|max:20|regex:/^[A-ZÁÉÍÓÚÑ][a-záéíóúña-z0-9\s\-\_\,\.]*$/u',
            'description' => 'required|max:300'
        ];
        $messages = [
            'name.regex' => trans('procentro::controllers.au_name_validation'),
            'period.regex' => trans('procentro::controllers.au_period_validation')
        ];
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $activity->name = e($request->input('name'));
        $activity->period = e($request->input('period'));
        $activity->description = e($request->input('description'));
        $saved = true;
        if ($activity->save()) {
            $message_procentro = trans('procentro::controllers.au_success');
            $message_procentro_type = 'success';
        } else {
            $saved = false;
            $message_procentro = trans('procentro::controllers.au_error');
            $message_procentro_type = 'error';
        }

        $redirect =  redirect(route('procentro.'.getRoleRouteName(Route::currentRouteName()).'.activity.index'))
            ->with('message_procentro', $message_procentro)
            ->with('message_procentro_type', $message_procentro_type);

        if ($saved) {
            $redirect->with('last_productive_unit_id', $activity->productive_unit_id);
        }

        return $redirect;
    }

    // Delete activity
    public function destroy(Activity $activity){
        $productive_unit_id = $activity->productive_unit_id;
        if ($activity->delete()) {
            $message_procentro = trans('procentro::controllers.ad_success');
            $message_procentro_type = 'success';
        } else {
            $message_procentro = trans('procentro::controllers.ad_error');
            $message_procentro_type = 'error';
        }
        return redirect(route('procentro.'.getRoleRouteName(Route::currentRouteName()).'.activity.index'))
            ->with('message_procentro', $message_procentro)
            ->with('message_procentro_type', $message_procentro_type)
            ->with('last_productive_unit_id', $productive_unit_id);
    }
}
