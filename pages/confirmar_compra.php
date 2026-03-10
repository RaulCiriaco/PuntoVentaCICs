<?php
session_start();
require "../fpdf/fpdf.php"; // Cargar la biblioteca FPDF
include "../config/conexion.php"; // Conexión a la base de datos

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header("Location: dashboard.php");
    exit();
}

// Crear el PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont("Arial", "B", 16);
$pdf->Cell(0, 10, "Comprobante de Compra", 0, 1, "C");
$pdf->Ln(10);

$pdf->SetFont("Arial", "", 12);
$pdf->Cell(60, 10, "Producto", 1, 0, "C");
$pdf->Cell(30, 10, "Cantidad", 1, 0, "C");
$pdf->Cell(30, 10, "Precio", 1, 0, "C");
$pdf->Cell(40, 10, "Subtotal", 1, 1, "C");

$total = 0;

// Reducir el stock y agregar productos al PDF
foreach ($_SESSION['carrito'] as $item) {
    $id_producto = $item['id'];
    $cantidad_comprada = $item['cantidad'];
    $subtotal = $item['precio'] * $cantidad_comprada;
    $total += $subtotal;

    // Reducir el stock en la base de datos
    $sql_update_stock = "UPDATE Productos SET Stock = Stock - $cantidad_comprada WHERE IdProducto = $id_producto";
    $conn->query($sql_update_stock);

    // Agregar producto al PDF
    $pdf->Cell(60, 10, utf8_decode($item['nombre']), 1, 0, "C");
    $pdf->Cell(30, 10, $cantidad_comprada, 1, 0, "C");
    $pdf->Cell(30, 10, "$" . number_format($item['precio'], 2), 1, 0, "C");
    $pdf->Cell(40, 10, "$" . number_format($subtotal, 2), 1, 1, "C");
}

$pdf->Ln(10);
$pdf->SetFont("Arial", "B", 14);
$pdf->Cell(160, 10, "Total a pagar:", 1, 0, "R");
$pdf->Cell(40, 10, "$" . number_format($total, 2), 1, 1, "C");

// Guardar el PDF y descargarlo
$pdf->Output("D", "Comprobante_Compra.pdf");

// Limpiar el carrito después de la compra
unset($_SESSION['carrito']);

$conn->close();

// Confirmación de compra
echo "<script>
        alert('Compra confirmada. Stock actualizado y comprobante generado.');
        window.location.href='dashboard.php';
      </script>";
exit();
?>
