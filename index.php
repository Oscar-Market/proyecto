<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Ventas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            background: #fff;
            padding: 20px;
            margin: 50px auto;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        h1 { color: #333; }
        label {
            display: block;
            margin-top: 10px;
            text-align: left;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            margin-top: 10px;
            padding: 10px;
            width: 100%;
            color: white;
            border: none;
            cursor: pointer;
        }
        .calcular { background: #28a745; }
        .calcular:hover { background: #218838; }
        .registrar { background: #007bff; }
        .registrar:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h1>Sistema de Ventas</h1>

    <!-- FORMULARIO -->
    <form action="guardar.php" method="POST" onsubmit="return validarFormulario()">

        <label>Cliente:</label>
        <input type="text" name="cliente" id="cliente">

        <label>Producto:</label>
        <input type="text" name="producto" id="producto">

        <label>Cantidad:</label>
        <input type="number" name="cantidad" id="cantidad" min="0">

        <label>Precio Unitario:</label>
        <input type="number" name="precio" id="precio" min="0">

        <label>Total:</label>
        <input type="number" name="total" id="total" readonly>

        <button type="button" class="calcular" onclick="calcularTotal()">Calcular Total</button>
        <button type="submit" class="registrar">Registrar Venta</button>

    </form>
</div>

<script>
// CALCULAR TOTAL
function calcularTotal() {
    let cantidad = parseFloat(document.getElementById("cantidad").value);
    let precio = parseFloat(document.getElementById("precio").value);

    if (isNaN(cantidad) || isNaN(precio)) {
        alert("Ingresa valores válidos.");
        return;
    }

    if (cantidad < 0 || precio < 0) {
        alert("No se permiten valores negativos.");
        return;
    }

    let total = cantidad * precio;
    document.getElementById("total").value = total;
}

// VALIDAR FORMULARIO
function validarFormulario() {
    let cliente = document.getElementById("cliente").value;
    let producto = document.getElementById("producto").value;
    let cantidad = document.getElementById("cantidad").value;
    let precio = document.getElementById("precio").value;
    let total = document.getElementById("total").value;

    if (cliente === "" || producto === "" || cantidad === "" || precio === "" || total === "") {
        alert("Por favor completa todos los campos antes de registrar la venta.");
        return false; // NO envía el formulario
    }

    return true; // SÍ envía
}
</script>

</body>
</html>