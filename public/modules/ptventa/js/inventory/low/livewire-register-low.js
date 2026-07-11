// Escucha el evento de Livewire 'input-product-amount' que recibe la cantidad disponible del producto
Livewire.on('input-product-amount', function (product_total_amount) {
    var $product_amount = $('#product_amount'); // Obtener cantidad a bajar
    if (product_total_amount == 0) {
        $product_amount.prop('disabled', true); // Desactivar campo cantidad
    } else {
        $product_amount.prop('disabled', false).focus(); // Enfocar el puntero al campo
        // Remueve cualquier evento 'input' previo para evitar duplicados y registra uno nuevo
        $product_amount.off('input').on('input', function () {
            var input = $(this)[0];

            // Impide la digitación de más de 2 decimales
            var strVal = input.value.toString();
            if (strVal.includes('.')) {
                var decimals = strVal.split('.')[1];
                if (decimals && decimals.length > 2) {
                    input.value = parseFloat(strVal).toFixed(2);
                }
            }

            // Permitir que HTML5 valide y reporte mensaje automaticamente
            input.reportValidity();
        });
    }
});

// lanzar mensajes
Livewire.on('message', function (type, action, message) {
    const color = {
        success: 'green',
        error: 'red'
    };
    if (type == 'alert-success') {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 2000
        })
    } else if (type == 'alert-warning') {
        Swal.fire({
            position: 'top-end',
            icon: 'warning',
            title: message,
            showConfirmButton: false,
            timer: 1500
        })
    } else {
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

/* Generar impresión de factura de baja de inventario */
Livewire.on('printTicket', async function (movement) {
    try {
        await print_low_inventory(movement); // Imprimir factura de baja de inventario
    } catch (error) {
        /* Lanzar notificación toastr */
        toastr.options.timeOut = 0;
        toastr.options.closeButton = true;
        toastr.error('Es posible que no este en ejecución el plugin_impresora_termica en el equipo.', 'Error de impresión');
    }
});
