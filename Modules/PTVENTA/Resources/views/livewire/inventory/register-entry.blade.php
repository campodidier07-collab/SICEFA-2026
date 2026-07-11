<div>

    <!-- Seleccionar y agregar producto -->
    <div class="row mx-3">
        <!-- Responsables y bodegas -->
        <div class="col-md-3">
            <div class="card card-success">
                <div class="card-header text-center py-1">
                    <strong>{{ trans('ptventa::inventory.Title_Responsible') }}</strong>
                </div>
                <div class="card-body tex-center pt-0">
                    {{-- Unidad productiva de origen --}}
                    <label class="form-label my-0 mt-1">{{ trans('ptventa::inventory.SubTitle_Productive_Warehouse') }}</label>
                    <select class="form-select form-select-sm mb-2" id="dpu_id" wire:model="dpu_id">
                        <option value="">{{ trans('ptventa::inventory.Text_Productive_Unit') }}</option>
                        @foreach ($productive_units as $pw)
                            <option value="{{ $pw->id }}">{{ $pw->name }}</option>
                        @endforeach
                    </select>
                    {{-- Bodega de origen --}}
                    <select class="form-select form-select-sm" wire:model="dpuw_id"
                        @if (empty($puwarehouses)) disabled @endif>
                        <option value="" data-name="">{{ trans('ptventa::inventory.Text_Warehouse') }}</option>
                        @if (!empty($puwarehouses))
                            @foreach ($puwarehouses as $puwarehouse)
                                <option value="{{ $puwarehouse->id }}">{{ $puwarehouse->warehouse->name }}</option>
                            @endforeach
                        @endif
                    </select>
                    {{-- Entrega (Persona) --}}
                    <label class="form-label my-0">{{ trans('ptventa::inventory.SubTitle_Delivery') }}</label>
                    {!! Form::text(null, $delivery_person ? $delivery_person->full_name : null, [
                        'class' => 'form-control form-control-sm',
                        'readonly',
                    ]) !!}
                    <hr class="mb-1">
                    {{-- Bodega de destino --}}
                    <label class="form-label my-0">{{ trans('ptventa::inventory.SubTitle_Destination_Warehouse') }}</label>
                    {!! Form::text(null, $puw->warehouse->name, [
                        'class' => 'form-control form-control-sm',
                        'disabled',
                    ]) !!}
                    {{-- Recibe (Persona) --}}
                    <label class="form-label my-0">{{ trans('ptventa::inventory.SubTitle_Recieve') }}</label>
                    {!! Form::text(null, Auth::user()->person->full_name, [
                        'class' => 'form-control form-control-sm',
                        'disabled',
                    ]) !!}
                </div>
            </div>
        </div>

        <!-- Formulario para seleccionar productos a ingresar -->
        <div class="col-md-9 h-100">
            <form wire:submit.prevent="addProduct" method="POST">
                <div class="row mx-3 align-items-end">
                    {{-- Seleccionar producto --}}
                    <div class="col-md-8">
                        <div class="form-group">
                            <label><strong class="text-danger">*
                                </strong>{{ trans('ptventa::inventory.Title_Form_Product') }}</label>
                            <select class="form-select" name="product_element_id" id="product_element_id" wire:model.defer="product_element_id" required>
                                <option value="" data-price="">
                                    {{ trans('ptventa::inventory.Select_Form_Product') }}</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        data-price="{{ priceFormat($product->price) }}">{{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- Precio del producto --}}
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>{{ trans('ptventa::inventory.Title_Form_Price') }}</label>
                            {!! Form::text('product_price', priceFormat($product_price), [
                                'class' => 'form-control text-center',
                                'wire:model' => 'product_price',
                                'id' => 'product_price',
                                'readonly',
                                'required',
                            ]) !!}
                        </div>
                    </div>
                    {{-- Cantidad a ingresar del producto --}}
                    <div class="col-2">
                        <div class="form-group">
                            <label>
                                <strong class="text-danger">*</strong>{{ trans('ptventa::inventory.Title_Form_Amount') }}
                            </label>
                            {!! Form::number('product_amount', $product_amount, [
                                'class' => 'form-control text-center',
                                'wire:model.defer' => 'product_amount',
                                'id' => 'product_amount',
                                'step' => '0.01',
                                'min' => 0,
                                'required',
                            ]) !!}
                        </div>
                    </div>
                    {{-- Fecha de produccción --}}
                    <div class="col-3">
                        <div class="form-group">
                            <label>{{ trans('ptventa::inventory.Title_Form_Production_Date') }}</label>
                            {!! Form::date(null, null, [
                                'class' => 'form-control',
                                'wire:model.defer' => 'product_production_date',
                            ]) !!}
                        </div>
                    </div>
                    {{-- Fecha de expiración o vencimiento --}}
                    <div class="col-3">
                        <div class="form-group">
                            <label>{{ trans('ptventa::inventory.Title_Form_Expiration_Date') }}</label>
                            {!! Form::date(null, null, [
                                'class' => 'form-control',
                                'wire:model.defer' => 'product_expiration_date',
                            ]) !!}
                        </div>
                    </div>
                    {{-- Número de lote de producción --}}
                    <div class="col-3">
                        <div class="form-group">
                            <label>{{ trans('ptventa::inventory.Title_Form_Lot_Number') }}</label>
                            {!! Form::number(null, null, [
                                'class' => 'form-control',
                                'wire:model.defer' => 'product_lot_number',
                            ]) !!}
                        </div>
                    </div>
                    {{-- Código de inventario --}}
                    <div class="col-3">
                        <div class="form-group">
                            <label>{{ trans('ptventa::inventory.Title_Form_Inventory_Code') }}</label>
                            {!! Form::number(null, null, [
                                'class' => 'form-control',
                                'wire:model.defer' => 'product_inventory_code',
                            ]) !!}
                        </div>
                    </div>
                    {{-- Observación general del producto --}}
                    <div class="col-6">
                        <div class="form-group my-0">
                            <div class="form-floating">
                                {!! Form::textarea(null, null, [
                                    'class' => 'form-control',
                                    'style' => 'height: 124px',
                                    'placeholder' => 'Registre alguna observación',
                                    'wire:model.defer' => 'observation',
                                ]) !!}
                                <label>{{ trans('ptventa::inventory.Title_Form_Observation') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="row">
                            {{-- Marca del product --}}
                            <div class="col">
                                <div class="form-group">
                                    <label>{{ trans('ptventa::inventory.Title_Form_Mark') }}</label>
                                    {!! Form::text(null, null, [
                                        'class' => 'form-control',
                                        'wire:model.defer' => 'product_mark',
                                    ]) !!}
                                </div>
                            </div>
                            {{-- Destino del producto --}}
                            <div class="col">
                                <div class="form-group">
                                    <label>
                                        <strong class="text-danger">*</strong>
                                        {{ trans('ptventa::inventory.Title_Form_Destination') }}
                                    </label>
                                    {!! Form::select(null, $destinations, 'null', [
                                        'class' => 'form-select',
                                        'placeholder' => trans('ptventa::inventory.Select_Form_Destination'),
                                        'wire:model.defer' => 'product_destination',
                                        'required',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        {{-- Botón de Agregar Producto --}}
                        <div class="col-auto mx-auto">
                            <button type="submit" class="btn btn-success form-control text-truncate">{{ trans('ptventa::inventory.Btn_Add_Product') }}
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Productos seleccionados -->
    <div class="row mx-3 mt-1">
        <div class="card shadow-sm">
            <div class="col-md-12 h-100">
                <div class="card-body">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">{{ trans('ptventa::inventory.2T_Number') }}</th>
                                <th>{{ trans('ptventa::inventory.2T_Mark_Product') }}</th>
                                <th class="text-center" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-title="{{ trans('ptventa::inventory.2T_Inventory_Code') }}">
                                    <i class="fas fa-barcode"></i>
                                </th>
                                <th class="text-center" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-title="{{ trans('ptventa::inventory.2T_Description') }}">
                                    <i class="far fa-file-alt"></i>
                                </th>
                                <th class="text-center">{{ trans('ptventa::inventory.2T_Price') }}</th>
                                <th class="text-center">{{ trans('ptventa::inventory.2T_Amount') }}</th>
                                <th class="text-center">{{ trans('ptventa::inventory.2T_Production_Date') }}</th>
                                <th class="text-center">{{ trans('ptventa::inventory.2T_Expiration_Date') }}</th>
                                <th class="text-center">{{ trans('ptventa::inventory.2T_Lot_Number') }}</th>
                                <th class="text-center" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-title="{{ trans('ptventa::inventory.2T_Actions') }}"><i
                                        class="fas fa-arrow-circle-down"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($selected_products as $index => $sp)
                                <tr>
                                    {{-- Iteración --}}
                                    <th class="text-center">{{ $loop->iteration }}</th>
                                    {{-- Producto --}}
                                    <td>{{ $sp['product_name'] }}</td>
                                    {{-- Código de inventario --}}
                                    <td class="text-center">
                                        @if (empty($sp['product_inventory_code']))
                                            <i class="fas fa-times text-danger"></i>
                                        @else
                                            <i class="fas fa-check text-success"></i>
                                        @endif
                                    </td>
                                    {{-- Descripción --}}
                                    <td class="text-center">
                                        @if (empty($sp['product_description']))
                                            <i class="fas fa-times text-danger"></i>
                                        @else
                                            <i class="fas fa-check text-success"></i>
                                        @endif
                                    </td>
                                    {{-- Precio --}}
                                    <td class="text-center">{{ priceFormat($sp['product_price']) }}</td>
                                    {{-- Cantidad --}}
                                    <td class="text-center">{{ numberFormat($sp['product_amount']) }}</td>
                                    {{-- Fecha de producción --}}
                                    <td class="text-center">
                                        @if (empty($sp['product_production_date']))
                                            <i class="fas fa-times text-danger"></i>
                                        @else
                                            {{ $sp['product_production_date'] }}
                                        @endif
                                    </td>
                                    {{-- Fecha de Vencimiento --}}
                                    <td class="text-center">
                                        @if (empty($sp['product_expiration_date']))
                                            <i class="fas fa-times text-danger"></i>
                                        @else
                                            {{ $sp['product_expiration_date'] }}
                                        @endif
                                    </td>
                                    {{-- Número de lote --}}
                                    <td class="text-center">
                                        @if (empty($sp['product_lot_number']))
                                            <i class="fas fa-times text-danger"></i>
                                        @else
                                            {{ $sp['product_lot_number'] }}
                                        @endif
                                    </td>
                                    {{-- Botones de acciones --}}
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-warning btn-sm py-0"
                                            data-toggle="tooltip" data-placement="right"
                                            title="{{ trans('ptventa::inventory.Tooltip1') }}"
                                            wire:click="editProduct({{ $index }})"
                                            wire:loading.attr="disabled" wire:target="editProduct">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm py-0"
                                            data-toggle="tooltip" data-placement="right"
                                            title="{{ trans('ptventa::inventory.Tooltip2') }}"
                                            wire:click="deleteProduct({{ $index }})"
                                            wire:loading.attr="disabled" wire:target="deleteProduct">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Registro de entrada -->
    <div class="d-flex justify-content-evenly">
        <div class="row">
            <div class="col-12 mb-3">
                @if (Auth::user()->havePermission('ptventa.admin-cashier.inventory.store'))
                    <button type="button" class="btn btn-success form-control text-truncate"
                        wire:click="registerEntry" wire:loading.attr="disabled" wire:targer="registerEntry">
                        {{ trans('ptventa::inventory.Btn_Register_Entry') }} <i class="fas fa-save"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>

    @section('sripts-register-entry')
        <!-- Scripts del plugin para imprimer en impresoras termicas -->
        <script src="{{ asset('modules/ptventa/js/sale/conector_javascript_POS80C.js') }}"></script>
        <!-- Formateadores de datos -->
        <script src="{{ asset('modules/ptventa/js/data-formats.js') }}"></script>
        <!-- Scripts del componente register-entry -->
        <script src="{{ asset('modules/ptventa/js/inventory/entry/livewire-register-entry.js') }}"></script>
        <!-- Scripts para impresión en impresora pos termica -->
        <script src="{{ asset('modules/ptventa/js/pos_print/prints.js') }}"></script>
    @endsection

</div>
