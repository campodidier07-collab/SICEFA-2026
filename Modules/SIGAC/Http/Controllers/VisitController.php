<?php

namespace Modules\SIGAC\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


use Carbon\Carbon;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function calendar () 
    {
        $view = ['titlePage'=>trans('sigac::controllers.SIGAC_visit_calendar'), 'titleView'=>trans('sigac::controllers.SIGAC_visit_calendar')];
        return view('sigac::visit.calendar', $view);
    }
     
    public function visit_request(Request $request){
        $view = ['titlePage'=>trans('sigac::controllers.SIGAC_visit_request'), 'titleView'=>trans('sigac::controllers.SIGAC_visit_request')];
        return view('sigac::visit.request', $view);
    }

    public function request_management(){
        $view = ['titlePage'=>trans('sigac::controllers.SIGAC_request_management'), 'titleView'=>trans('sigac::controllers.SIGAC_request_management')];
        return view('sigac::visit.management', $view);
    }


}
