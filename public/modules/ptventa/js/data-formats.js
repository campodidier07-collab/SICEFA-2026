// Formatear el número con separador de miles usando puntos y símbolo de moneda "$", redondeando decimales a enteros
function priceFormat(numero) {
    return "$" + Math.round(numero).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Formatear el número con separador de miles, separador de decimal
function numberFormat(numero) {
    // Eliminar decimales innecesarios (0.50 → 0.5, 1.00 → 1)
    var clean = parseFloat(parseFloat(numero).toString());
    var parts = clean.toString().split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return parts.length === 2 ? parts[0] + ',' + parts[1] : parts[0];
}

// Eliminamos el símbolo de moneda "$" y los puntos separadores de miles
function revertPriceFormat(precioFormateado) {
    const numeroSinFormato = precioFormateado.replace(/\$|\.+/g, '');
    const numero = parseFloat(numeroSinFormato);
    return numero;
}

// Generar clase para aplicar formato de precio en un input de formulario
$('.price-format').toArray().forEach(function(field){
    new Cleave(field, { /* Format for price data $ #.###,## */
        prefix: '$',
        numeral: true,
        numeralDecimalMark: ',',
        delimiter: '.',
        numeralDecimalScale: 2
    });
});
