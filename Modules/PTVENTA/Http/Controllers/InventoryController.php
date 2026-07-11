<?php

namespace Modules\PTVENTA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SICA\Entities\Inventory;
use Modules\SICA\Entities\Movement;

class InventoryController extends Controller
{
    // Listado del inventario actual
    public function index(){
        $inventories = Inventory::where('productive_unit_warehouse_id', PUW::getAppPuw()->id)
            ->where('amount', '<>', 0)
            ->orderBy('updated_at', 'DESC')
            ->get();
        $groupedInventories = collect(); // Creamos una nueva colección para almacenar el resultado
        $groups = []; // Creamos un array para mantener el seguimiento de los grupos

        foreach ($inventories as $inventory) {
            $elementId = $inventory->element_id;

            // Verificamos si el grupo ya existe en el array de grupos
            if (array_key_exists($elementId, $groups)) {
                // Si el grupo ya existe, agregamos el registro al grupo existente
                $groups[$elementId]->push($inventory);
            } else {
                // Si el grupo no existe, lo creamos y agregamos el registro al nuevo grupo
                $groups[$elementId] = collect([$inventory]);
            }
        }

        // Convertimos los grupos a la colección final
        foreach ($groups as $group){
            $groupedInventories->push($group);
        }
        $view = ['titlePage' => trans('ptventa::controllers.PTVENTA_inventory_index_title_page'), 'titleView' => trans('ptventa::controllers.PTVENTA_inventory_index_title_view')];
        return view('ptventa::inventory.index', compact('view', 'groupedInventories'));
    }

    // Formulario de registro (entrada) de inventario
    public function create(){
        $view = ['titlePage' => trans('ptventa::controllers.PTVENTA_inventory_create_title_page'), 'titleView' => trans('ptventa::controllers.PTVENTA_inventory_create_title_view')];
        return view('ptventa::inventory.create', compact('view'));
    }

    // Lista de productos vencidos y por vencer
    public function status(Request $request) {
        $view = ['titlePage' => trans('ptventa::controllers.PTVENTA_inventory_status_title_page'), 'titleView' => trans('ptventa::controllers.PTVENTA_inventory_status_title_view')];
        $productosVencidos = Inventory::where('productive_unit_warehouse_id', PUW::getAppPuw()->id)
                                        ->where('state', 'Disponible')
                                        ->where('expiration_date', '<', now())
                                        ->orderBy('expiration_date')
                                        ->get();
        $productosPorVencer = Inventory::where('productive_unit_warehouse_id', PUW::getAppPuw()->id)
                                        ->where('state', 'Disponible')
                                        ->where('expiration_date', '>', now())
                                        ->where('expiration_date', '<=', now()->addDays(3))
                                        ->orderBy('expiration_date')
                                        ->get();
        return view('ptventa::inventory.status', compact('view', 'productosVencidos', 'productosPorVencer'));
    }

    // Formulario de registro de baja de inventario
    public function low_create(){
        $view = ['titlePage' => trans('ptventa::controllers.PTVENTA_inventory_low_create_title_page'), 'titleView' => trans('ptventa::controllers.PTVENTA_inventory_low_create_title_view')];
        return view('ptventa::inventory.low', compact('view'));
    }

    // Ver detalle de entrada de inventario
    public function show_entry(Movement $movement){
        $view = ['titlePage' => trans('ptventa::controllers.PTVENTA_inventory_show_title_page'), 'titleView' => trans('ptventa::controllers.PTVENTA_inventory_show_title_view')];
        return view('ptventa::inventory.show-entry', compact('view', 'movement'));
    }

    /* Ver detalle de baja de inventario */
    public function showLow(Movement $movement){
        $view = ['titlePage' => trans('ptventa::controllers.PTVENTA_inventory_show_low_title_page'), 'titleView' => trans('ptventa::controllers.PTVENTA_inventory_show_low_title_view')];
        return view('ptventa::inventory.show-low', compact('view', 'movement'));
    }
}
