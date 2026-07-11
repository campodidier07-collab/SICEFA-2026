@extends('ptventa::layouts.master')

@push('head')
    <link rel="stylesheet" href="{{ asset('modules/ptventa/css/custom_styles.css') }}">
@endpush

@push('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('ptventa.' . getRoleRouteName(Route::currentRouteName()) . '.reports.index') }}"
            class="text-decoration-none">{{ trans('ptventa::reports.Breadcrumb_Reports_1') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ trans('ptventa::reports.Breadcrumb_Active_Sales_1') }}</li>
@endpush

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="row mb-3">
                        {{-- Formulario para consultar ventas --}}
                        <div class="col-md-auto">
                            <form class="form-inline"
                                action="{{ route('ptventa.' . getRoleRouteName(Route::currentRouteName()) . '.reports.generate.sales') }}"
                                method="POST">
                                @csrf
                                {{-- Campo Fecha de Inicio --}}
                                <div class="form-group mr-3">
                                    <label class="mr-2">{{ trans('ptventa::reports.Title_Form_Start_Date') }}</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date"
                                        value="{{ $start_date }}" required>
                                </div>
                                {{-- Campo Fecha Final --}}
                                <div class="form-group mr-3">
                                    <label class="mr-2">{{ trans('ptventa::reports.Title_Form_End_Date') }}</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date"
                                        value="{{ $end_date }}" required>
                                </div>
                                {{-- Botón Buscar --}}
                                @if (Auth::user()->havePermission('ptventa.' . getRoleRouteName(Route::currentRouteName()) . '.reports.generate.sales'))
                                    <button type="submit" class="btn btn-primary">
                                        {{ trans('ptventa::reports.Btn_Search') }}
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                    <hr>

                    {{-- Resultados de la consulta para el reporte de ventas --}}
                    @if (!empty($sales))
                        <div class="container-fluid">
                            <div class="row">
                                <!-- Columna ancha (25% del ancho) -->
                                <div class="col-md-3">
                                    <div class="p-3 bg-light border">
                                        {{-- Filtros de busqueda --}}
                                        <div class="mb-3">
                                            {{-- Filtro por categorías --}}
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <label for="category-filter" class="form-label">
                                                        {{ trans('ptventa::reports.rvp_filter_category') }}
                                                    </label>
                                                    <select class="form-select" id="category-filter" multiple>
                                                        <option value="">
                                                            {{ trans('ptventa::reports.rvp_all_categories') }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            {{-- Búsqueda por productos --}}
                                            <div class="row">
                                                <div class="col-12">
                                                    <label for="product-search" class="form-label">
                                                        {{ trans('ptventa::reports.rvp_search_product') }}
                                                    </label>
                                                    <input type="text" class="form-control" id="product-search"
                                                        placeholder="{{ trans('ptventa::reports.rvp_search_product_placeholder') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Columna angosta (75% del ancho) -->
                                <div class="col-md-9">
                                    <div class="p-3 bg-light border">
                                        {{-- Tabla de ventas realizadas con los detalles --}}
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover" id="sales-report-table">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th class="text-center no-export">
                                                            {{ trans('ptventa::reports.rvp_number') }}
                                                        </th>
                                                        <th>{{ trans('ptventa::reports.rvp_category') }}</th>
                                                        <th>{{ trans('ptventa::reports.rvp_product') }}</th>
                                                        <th class="text-center">{{ trans('ptventa::reports.rvp_price') }}
                                                        </th>
                                                        <th class="text-center">{{ trans('ptventa::reports.rvp_amount') }}
                                                        </th>
                                                        <th class="text-center">
                                                            {{ trans('ptventa::reports.rvp_subtotal') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($sales as $sale)
                                                        <tr>
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td>{{ $sale->c_name }}</td>
                                                            <td>{{ $sale->e_name }} ({{ $sale->su_name }})</td>
                                                            <td class="text-center">{{ priceFormat($sale->md_price) }}</td>
                                                            <td class="text-center">{{ numberFormat($sale->md_amount) }}</td>
                                                            <td class="text-center" data-subtotal="{{ $sale->subtotal }}">{{ priceFormat($sale->subtotal) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                @php
                                                    $total = collect($sales)->sum('subtotal');
                                                @endphp
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="5" class="text-end fw-bold">
                                                            {{ trans('ptventa::reports.rvp_total') }}:</td>
                                                        <td class="text-center fw-bold" id="dynamic-total">
                                                            {{ priceFormat($total) }}</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <p>{{ trans('ptventa::reports.rvp_no_records') }}.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@include('ptventa::layouts.partials.plugins.datatables')
@include('ptventa::layouts.partials.plugins.select2')
@push('scripts')
    {{-- Inicializadores de rangos de fechas --}}
    <script>
        // Función para actualizar los atributos min y max de los campos de fecha
        function updateDateAttributes() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');

            endDateInput.min = startDateInput.value;
            startDateInput.max = endDateInput.value;
        }
        // Eventos para actualizar los atributos al cambiar las fechas
        document.getElementById('start_date').addEventListener('change', updateDateAttributes);
        document.getElementById('end_date').addEventListener('change', updateDateAttributes);
    </script>

    {{-- Función para formatear las fechas y que sean legibles para el archivo excel --}}
    <script>
        function formatearFecha(fecha) {
            if (!fecha) return null;

            var meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ];

            var partes = fecha.split('-'); // fecha viene como "2025-01-15"
            var año = partes[0];
            var mes = parseInt(partes[1]) - 1; // -1 porque los meses empiezan en 0
            var dia = parseInt(partes[2]);

            return ('0' + dia).slice(-2) + ' de ' + meses[mes] + ' de ' + año;
        }
    </script>

    {{-- Función para exportar a Excel con ExcelJS --}}
    <script>
        function exportarExcelPersonalizado() {
            // Crear un nuevo libro de Excel
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet('Reporte de Ventas');

            // PARTE 1: CONFIGURACIÓN DE FECHAS
            var fechaInicioInput = document.getElementById('start_date').value;
            var fechaFinInput = document.getElementById('end_date').value;
            var fechaInicio = formatearFecha(fechaInicioInput) || '01 de Enero 2025';
            var fechaFin = formatearFecha(fechaFinInput) || '31 de Enero 2025';

            // PARTE 2: AGREGAR TÍTULOS
            // Fila 1: REPORTE DE VENTAS
            worksheet.mergeCells('A1:F1');
            const titulo1 = worksheet.getCell('A1');
            titulo1.value = 'REPORTE DE VENTAS';
            titulo1.font = {
                name: 'Arial',
                size: 16,
                bold: true
            };
            titulo1.alignment = {
                vertical: 'middle',
                horizontal: 'center'
            };
            worksheet.getRow(1).height = 25;

            // Fila 2: PERIODO
            worksheet.mergeCells('A2:F2');
            const titulo2 = worksheet.getCell('A2');
            titulo2.value = 'PERIODO DEL ' + fechaInicio + ' AL ' + fechaFin;
            titulo2.font = {
                name: 'Arial',
                size: 12,
                bold: true
            };
            titulo2.alignment = {
                vertical: 'middle',
                horizontal: 'center'
            };
            worksheet.getRow(2).height = 20;

            // Fila 3: CENTRO DE FORMACIÓN
            worksheet.mergeCells('A3:F3');
            const titulo3 = worksheet.getCell('A3');
            titulo3.value = 'CENTRO DE FORMACIÓN AGROINDUSTRIAL LA ANGOSTURA';
            titulo3.font = {
                name: 'Arial',
                size: 12,
                bold: true
            };
            titulo3.alignment = {
                vertical: 'middle',
                horizontal: 'center'
            };
            worksheet.getRow(3).height = 20;

            // Fila 4: Vacía (separación)
            worksheet.getRow(4).height = 10;

            // PARTE 3: AGREGAR ENCABEZADOS DE LA TABLA (Fila 5)
            const encabezados = ['Nº', 'Categoría', 'Producto', 'Precio', 'Cantidad', 'Subtotal'];
            const headerRow = worksheet.getRow(5);

            encabezados.forEach((encabezado, index) => {
                const cell = headerRow.getCell(index + 1);
                cell.value = encabezado;
                cell.font = {
                    name: 'Arial',
                    size: 11,
                    bold: true,
                    color: {
                        argb: 'FFFFFFFF'
                    }
                };
                cell.fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: {
                        argb: 'FF4472C4'
                    }
                };
                cell.alignment = {
                    vertical: 'middle',
                    horizontal: 'center'
                };
                cell.border = {
                    top: {
                        style: 'thin'
                    },
                    left: {
                        style: 'thin'
                    },
                    bottom: {
                        style: 'thin'
                    },
                    right: {
                        style: 'thin'
                    }
                };
            });

            headerRow.height = 20;

            // PARTE 4: OBTENER DATOS DE LA TABLA
            var table = $('#sales-report-table').DataTable(); // CAMBIA 'tuTablaID' por el ID real de tu tabla
            var datos = [];
            var total = 0;
            var filaNumero = 1;

            table.rows({
                search: 'applied'
            }).every(function() {
                var data = this.data();


                var node = this.node();
                var categoria = $(node).find('td').eq(1).text().trim();
                var producto = $(node).find('td').eq(2).text().trim();
                var precio = $(node).find('td').eq(3).text().trim();
                var cantidad = $(node).find('td').eq(4).text().trim();
                var subtotal = $(node).find('td').eq(5).text().trim();

                // Limpiar y convertir valores numéricos
                var precioNum = parseFloat(precio.toString().replace(/\$/g, '').replace(/\./g, '').replace(/,/g,''));
                var cantidadNum = parseFloat(cantidad.toString().replace(/\./g, '').replace(/,/g, '.'));
                var subtotalNum = parseFloat(subtotal.toString().replace(/\$/g, '').replace(/\./g, '').replace(/,/g,''));

                datos.push([
                    filaNumero,
                    categoria,
                    producto,
                    precioNum,
                    cantidadNum,
                    subtotalNum
                ]);

                total += subtotalNum;
                filaNumero++;
            });

            // PARTE 5: AGREGAR DATOS A LA HOJA
            datos.forEach((fila, index) => {
                const row = worksheet.getRow(6 + index);

                fila.forEach((valor, colIndex) => {
                    const cell = row.getCell(colIndex + 1);
                    cell.value = valor;

                    // Formato de número para Precio, Cantidad y Subtotal
                    if (colIndex === 3 || colIndex === 5) { // Precio y Subtotal
                        cell.numFmt = '$#,##0';
                    } else if (colIndex === 4) { // Cantidad
                        cell.numFmt = '#.##0,##';
                    }

                    // Alineación
                    if (colIndex === 0 || colIndex === 4) { // Nº y Cantidad
                        cell.alignment = {
                            horizontal: 'center'
                        };
                    } else if (colIndex === 3 || colIndex === 5) { // Precio y Subtotal
                        cell.alignment = {
                            horizontal: 'right'
                        };
                    }

                    // Bordes
                    cell.border = {
                        top: {
                            style: 'thin'
                        },
                        left: {
                            style: 'thin'
                        },
                        bottom: {
                            style: 'thin'
                        },
                        right: {
                            style: 'thin'
                        }
                    };
                });

                row.height = 18;
            });

            // PARTE 6: AGREGAR FILA DE TOTAL
            const totalRowNum = 6 + datos.length;
            const totalRow = worksheet.getRow(totalRowNum);

            totalRow.getCell(5).value = 'TOTAL:';
            totalRow.getCell(5).font = {
                bold: true,
                size: 12
            };
            totalRow.getCell(5).alignment = {
                horizontal: 'right'
            };
            totalRow.getCell(5).fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: {
                    argb: 'FFD9D9D9'
                }
            };

            totalRow.getCell(6).value = total;
            totalRow.getCell(6).font = {
                bold: true,
                size: 12
            };
            totalRow.getCell(6).numFmt = '$#,##0';
            totalRow.getCell(6).alignment = {
                horizontal: 'right'
            };
            totalRow.getCell(6).fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: {
                    argb: 'FFD9D9D9'
                }
            };

            // Bordes para la fila de total
            for (let i = 1; i <= 6; i++) {
                totalRow.getCell(i).border = {
                    top: {
                        style: 'thin'
                    },
                    left: {
                        style: 'thin'
                    },
                    bottom: {
                        style: 'thin'
                    },
                    right: {
                        style: 'thin'
                    }
                };
            }

            totalRow.height = 20;

            // PARTE 7: AJUSTAR ANCHO DE COLUMNAS
            worksheet.columns = [{
                    width: 8
                }, // Nº
                {
                    width: 15
                }, // Categoría
                {
                    width: 40
                }, // Producto
                {
                    width: 12
                }, // Precio
                {
                    width: 12
                }, // Cantidad
                {
                    width: 15
                } // Subtotal
            ];

            // PARTE 8: AGREGAR FILTROS A LOS ENCABEZADOS
            worksheet.autoFilter = {
                from: {
                    row: 5,
                    column: 1
                },
                to: {
                    row: 5 + datos.length,
                    column: 6
                }
            };

            // PARTE 9: DESCARGAR EL ARCHIVO
            workbook.xlsx.writeBuffer().then(function(buffer) {
                const blob = new Blob([buffer], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;

                // Nombre del archivo con fecha
                var fecha = new Date();
                var nombreArchivo = 'reporte_ventas_' +
                    fecha.getFullYear() +
                    ('0' + (fecha.getMonth() + 1)).slice(-2) +
                    ('0' + fecha.getDate()).slice(-2) +
                    '.xlsx';

                a.download = nombreArchivo;
                a.click();
                window.URL.revokeObjectURL(url);
            });
        }
    </script>

    {{-- Configuración de datatables para la table de reporte de ventas --}}
    <script>
        $(document).ready(function() {
            // Opciones comunes para todas las tablas DataTable
            var dataTableOptions = {
                drawCallback: function(settings) {
                    var api = this.api();

                    // Recalcula los números iterados en la primera columna después de cada redibujado
                    api.column(0, {
                        search: 'applied',
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });

                    // Actualiza el total dinámicamente
                    updateDynamicTotal(api);
                },
                dom: '<"row mb-3"<"col-sm-6 d-flex align-items-center"l><"col-sm-6 d-flex justify-content-end align-items-center"B>>rtip',

                // Configuración del botón de exportar en excel
                buttons: [{
                    text: '<i class="fas fa-file-excel me-2"></i> Descargar Excel',
                    className: 'btn btn-success',
                    attr: {
                        style: 'background-color: #28a745; border-color: #28a745; color: white; font-weight: 500; padding: 8px 16px; border-radius: 6px; box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);'
                    },
                    action: function(e, dt, node, config) {
                        exportarExcelPersonalizado();
                    }
                }]
            };

            // Verificar el idioma actual y decidir si agregar la opción de idioma
            if ('{{ session('lang') }}' === 'es') {
                dataTableOptions.language = language_datatables;
            }

            // Inicializar DataTables con las opciones configuradas
            var table = $('#sales-report-table').DataTable(dataTableOptions);

            // Poblar el select de categorías con valores únicos
            populateCategoryFilter(table);

            // Inicializar Select2 para múltiple selección (opcional pero recomendado)
            $('#category-filter').select2({
                placeholder: '{{ trans('ptventa::reports.rvp_select_categories') }}',
                allowClear: true,
                width: '100%',
                theme: 'bootstrap-5'
            });

            // Función para poblar el filtro de categorías
            function populateCategoryFilter(table) {
                var categories = [];
                table.column(1).data().each(function(value) {
                    if (value && categories.indexOf(value) === -1) {
                        categories.push(value);
                    }
                });

                categories.sort();

                categories.forEach(function(category) {
                    $('#category-filter').append(
                        $('<option></option>').val(category).text(category)
                    );
                });
            }

            // Filtro personalizado por categorías
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    var selectedCategories = $('#category-filter').val();
                    var rowCategory = data[1]; // Columna de categoría (índice 1)

                    // Si no hay categorías seleccionadas, mostrar todo
                    if (!selectedCategories || selectedCategories.length === 0 || selectedCategories.includes(
                            '')) {
                        return true;
                    }

                    // Verificar si la categoría de la fila está en las seleccionadas
                    return selectedCategories.includes(rowCategory);
                }
            );

            // Evento de cambio en el filtro de categorías
            $('#category-filter').on('change', function() {
                table.draw();
            });

            // Búsqueda exclusiva por productos (columna 2)
            $('#product-search').on('keyup', function() {
                table.column(2).search(this.value).draw();
            });

            // Función para actualizar el total dinámico
            function updateDynamicTotal(api) {
                var total = 0;

                // Sumar solo las filas visibles (filtradas)
                api.rows({
                    search: 'applied'
                }).every(function() {
                    var data = this.data();
                    var subtotalCell = $(this.node()).find('td[data-subtotal]');
                    var subtotal = parseFloat(subtotalCell.attr('data-subtotal')) || 0;
                    total += subtotal;
                });

                // Formatear y actualizar el total
                $('#dynamic-total').text(formatPrice(total));
            }

            // Función para formatear precio (ajusta según tu función priceFormat de PHP)
            function formatPrice(value) {
                // Formato colombiano: $X.XXX
                return '$' + Math.round(value).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            // Actualizar total al cargar la página
            updateDynamicTotal(table);
        });
    </script>
@endpush
