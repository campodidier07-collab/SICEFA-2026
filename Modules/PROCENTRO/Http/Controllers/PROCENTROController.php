<?php

namespace Modules\PROCENTRO\Http\Controllers;

use Illuminate\Routing\Controller;

class PROCENTROController extends Controller
{
    // Vista principal y pública de la aplicación
    public function index(){
        $view = [
            'title_page' => trans('procentro::controllers.index_tp'),
            'title_view' => trans('procentro::controllers.index_tv')
        ];
        return view('procentro::index', compact('view'));
    }

    // Panel de control del Administrador
    public function admin(){
        $view = [
            'title_page' => trans('procentro::controllers.admin_tp'),
            'title_view' => trans('procentro::controllers.admin_tv')
        ];
        return view('procentro::index', compact('view'));
    }

    // Panel de control del Pasante
    public function passant(){
        $view = [
            'title_page' => trans('procentro::controllers.passant_tp'),
            'title_view' => trans('procentro::controllers.passant_tv')
        ];
        return view('procentro::index', compact('view'));
    }

    // Panel de control del Pasante
    public function senaempresa(){
        $view = [
            'title_page' => trans('procentro::controllers.senaempresa_tp'),
            'title_view' => trans('procentro::controllers.senaempresa_tv')
        ];
        return view('procentro::index', compact('view'));
    }

}
