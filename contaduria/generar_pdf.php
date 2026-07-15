<?php
require('fpdf/fpdf.php');
include 'config.php';

$tipo = $_GET['tipo'];
$programa = $_GET['programa'];

// Aquí puedes definir modalidad, versión y gestión según el programa
// (puedes guardarlos en la tabla programas o inscripciones para que se carguen dinámicamente)
$modalidad = "VIRTUAL"; 
$version   = "PRIMERA"; 
$gestion   = "2026"; 

$result = $conn->query("SELECT * FROM inscripciones WHERE programa_tipo='$tipo' AND programa_nombre='$programa' ORDER BY id ASC");

$pdf = new FPDF();
$pdf->AddPage();

// Logo institucional (ajusta ruta y tamaño)
$pdf->Image('fotosiica/UPEA LOGO.png', 10, 8, 30);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'UNIVERSIDAD PUBLICA DE EL ALTO',0,1,'C');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'UNIDAD DE POSGRADO - CONTADURIA PUBLICA',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'LISTA DE INSCRIPCION',0,1,'C');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,10,'Posgrado: '.$tipo.' en '.$programa,0,1,'C');
$pdf->Cell(0,10,'Modalidad: '.$modalidad.'   Version: '.$version.'   Gestion: '.$gestion,0,1,'C');
$pdf->Ln(5);

// Encabezado tabla
$pdf->SetFont('Arial','B',9);
$pdf->Cell(10,10,'N°',1);
$pdf->Cell(25,10,'AP PATERNO',1);
$pdf->Cell(25,10,'AP MATERNO',1);
$pdf->Cell(40,10,'NOMBRE(S)',1);
$pdf->Cell(25,10,'CI',1);
$pdf->Cell(15,10,'EXP.',1);
$pdf->Cell(40,10,'CORREO',1);
$pdf->Cell(25,10,'CELULAR',1);
$pdf->Cell(25,10,'FECHA',1);
$pdf->Ln();

$pdf->SetFont('Arial','',9);
$n=1;
while($row = $result->fetch_assoc()){
    $pdf->Cell(10,10,$n++,1);
    $pdf->Cell(25,10,$row['ap_paterno'],1);
    $pdf->Cell(25,10,$row['ap_materno'],1);
    $pdf->Cell(40,10,$row['nombres'],1);
    $pdf->Cell(25,10,$row['ci'],1);
    $pdf->Cell(15,10,$row['exp'],1);
    $pdf->Cell(40,10,$row['correo'],1);
    $pdf->Cell(25,10,$row['celular'],1);
    $pdf->Cell(25,10,$row['fecha_inscripcion'],1);
    $pdf->Ln();
}

$pdf->Output();
?>
