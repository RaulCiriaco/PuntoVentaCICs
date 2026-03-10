<?php
session_start();
require_once '../fpdf/fpdf.php';

if (!isset($_SESSION['compra_realizada'])) {
    die("No hay datos de compra.");
}

$datos = $_SESSION['compra_realizada'];
$carrito = $datos['carrito'];
$total = $datos['total'];
$pago = $datos['pago'];
$cambio = $datos['cambio'];

class PDF extends FPDF {
    // Tabla con encabezados y filas
    function FancyTable($header, $data) {
        // Colores, ancho de línea y fuente en negrita
        $this->SetFillColor(106, 27, 154); // morado oscuro
        $this->SetTextColor(255);
        $this->SetDrawColor(128, 0, 128);
        $this->SetLineWidth(.3);
        $this->SetFont('Arial', 'B', 12);
        // Anchos de las columnas
        $w = [80, 25, 40, 40]; 
        // Encabezado
        for($i=0;$i<count($header);$i++)
            $this->Cell($w[$i],7,$header[$i],1,0,'C',true);
        $this->Ln();
        // Restaurar colores y fuente
        $this->SetFillColor(224,235,255);
        $this->SetTextColor(0);
        $this->SetFont('Arial','',12);
        // Datos
        $fill = false;
        foreach($data as $row)
        {
            $this->Cell($w[0],6,$row['nombre'],'LR',0,'L',$fill);
            $this->Cell($w[1],6,$row['cantidad'],'LR',0,'C',$fill);
            $this->Cell($w[2],6,'$'.number_format($row['precio'],2),'LR',0,'R',$fill);
            $this->Cell($w[3],6,'$'.number_format($row['precio'] * $row['cantidad'],2),'LR',0,'R',$fill);
            $this->Ln();
            $fill = !$fill;
        }
        // Línea de cierre
        $this->Cell(array_sum($w),0,'','T');
    }
}

$pdf = new PDF();
$pdf->AddPage();

// Título principal arriba
$pdf->SetFont('Arial','B',18);
$pdf->SetTextColor(106, 27, 154); // morado
$pdf->Cell(0,15,'CIBER Y PAPELERIA CICS',0,1,'C');
$pdf->Ln(5);

// Encabezado de la tabla
$header = ['Producto', 'Cant.', 'Precio Unit.', 'Subtotal'];
$pdf->FancyTable($header, $carrito);

$pdf->Ln(10);
$pdf->SetFont('Arial','B',14);
$pdf->SetTextColor(0);
$pdf->Cell(140,10,'Total:',0,0,'R');
$pdf->Cell(40,10,'$' . number_format($total, 2),0,1,'R');

$pdf->Cell(140,10,'Pago recibido:',0,0,'R');
$pdf->Cell(40,10,'$' . number_format($pago, 2),0,1,'R');

$pdf->Cell(140,10,'Cambio:',0,0,'R');
$pdf->Cell(40,10,'$' . number_format($cambio, 2),0,1,'R');

$pdf->Ln(15);
$pdf->SetFont('Arial','I',12);
$pdf->Cell(0,10,'¡Gracias por su compra!',0,1,'C');

$pdf->Output();
?>
