<?php
$conexion = new mysqli("localhost", "root", "", "calculadora");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir datos
$num1 = $_POST['num1'];
$num2 = $_POST['num2'];
$num3 = $_POST['num3'];

// Calcular
$suma = $num1 + $num2 + $num3;
$multiplicacion = $num1 * $num2 * $num3;

// Insertar en BD
$sql = "INSERT INTO operaciones (num1, num2, num3, suma, multiplicacion)
        VALUES ('$num1', '$num2', '$num3', '$suma', '$multiplicacion')";

if ($conexion->query($sql) === TRUE) {
    echo "Datos guardados correctamente<br>";
    echo "Suma: $suma <br>";
    echo "Multiplicación: $multiplicacion";
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();
?>