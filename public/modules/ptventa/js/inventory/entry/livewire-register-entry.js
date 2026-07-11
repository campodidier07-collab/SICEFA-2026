// lanzar mensajes
Livewire.on('message', function(type, action, message) {
    const color = {
        success: 'green',
        error: 'red'
    };
    if(type=='alert-success'){
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 1500
        })
    }else if(type=='alert-warning'){
        Swal.fire({
            position: 'center',
            icon: 'warning',
            title: message,
            showConfirmButton: false,
            timer: 2000
        })
    }else{
        Swal.fire({
            title: action,
            text: message,
            icon: type,
            iconColor: color[type],
            confirmButtonText: 'Aceptar',
            confirmButtonColor: 'green'
        });
    }
});

// Establecer el precio del producto de acuerdo al elemento seleccionado
$('#product_element_id').change(function() {
    value = $(this).find(':selected').data('price');
    $('#product_price').val(value);
    if(value!=''){
        $('#product_amount').focus();
    }
});

// Validación en tiempo real del campo product_amount
$('#product_amount').off('input').on('input', function () {
    var input = this;

    // Impide la digitación de más de 2 decimales
    var strVal = input.value.toString();
    if (strVal.includes('.')) {
        var decimals = strVal.split('.')[1];
        if (decimals && decimals.length > 2) {
            input.value = parseFloat(strVal).toFixed(2);
        }
    }

    // Muestra alerta nativa de HTML5 si el valor es negativo o inválido
    input.reportValidity();
});

// Ejecutar orden para imprimir comprobante de entrada de inventario
Livewire.on('printTicket', async function(movement) {
    try {
        await print_entry_inventory(movement); // Imprimir factura de entrada de inventario
    } catch (error) {
        /* Lanzar notificación toastr */
        toastr.options.timeOut = 0;
        toastr.options.closeButton = true;
        toastr.error('Es posible que no este en ejecución el plugin_impresora_termica en el equipo.', 'Error de impresión');
    }
});
