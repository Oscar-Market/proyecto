<?php
$conexion = new mysqli("localhost", "root", "", "ventas_db");

if ($conexion->connect_error) {
    die("Error de conexión");
}

$cliente = $_POST['cliente'];
$producto = $_POST['producto'];
$cantidad = $_POST['cantidad'];
$precio = $_POST['precio'];
$total = $_POST['total'];

$sql = "INSERT INTO ventas (cliente, producto, cantidad, precio, total)
        VALUES ('$cliente', '$producto', '$cantidad', '$precio', '$total')";

if ($conexion->query($sql) === TRUE) {
    echo "<script>
        alert('Venta registrada correctamente');
        window.location='index.php';
    </script>";
} else {
    echo "Error: " . $conexion->error;
}
?>