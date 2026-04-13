<?php
require('../libs/fpdf.php');
require('../config/conexion.php');
require('../modelos/reposo.php');

// Obtener el ID del reposo de la URL
$id_reposo = isset($_GET['id_reposo']) ? intval($_GET['id_reposo']) : 0;

// Validar que se recibió un ID válido
if ($id_reposo <= 0) {
    die('ID de reposo inválido');
}

// Instanciar el modelo
$reposo = new Reposo();

// Consultar el reposo correspondiente
$row = $reposo->obtenerReposoPorId($id_reposo);

// Validar que se encontró el reposo
if (!$row) {
    die('No se encontró el reposo con el ID proporcionado.');
}

// Crear el PDF
class PDF extends FPDF {
    function Header() {
        $logo_upts = '../files/usuarios/cabecera.png';
        $this->Image($logo_upts, 25, 10, 170, 20); // Logotipo
        $this->Ln(25);
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Reporte de Reposo', 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10,  utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// Configurar colores para las celdas
$pdf->SetFillColor(230, 230, 230);
$pdf->SetDrawColor(50, 50, 50);

// *** Fecha de emisión ***
$pdf->Cell(0, 7, utf8_decode('Fecha de Emisión:'), 1, 1, 'L', true);
$pdf->Cell(0, 7, utf8_decode($row['fecha_emision']), 1, 1, 'L');

// *** Datos del empleado ***
$pdf->Ln(5); // Separación visual
$pdf->Cell(0, 7, 'Datos del Empleado:', 1, 1, 'L', true);
$pdf->Cell(60, 10, 'Nombre y Apellido:', 1, 0, 'L');
$pdf->Cell(130, 10, utf8_decode($row['empleado']), 1, 1, 'L');
$pdf->Cell(60, 10, 'Documento:', 1, 0, 'L');
$pdf->Cell(130, 10, utf8_decode($row['documento_numero']), 1, 1, 'L');
$pdf->Cell(60, 10, 'Departamento:', 1, 0, 'L');
$pdf->Cell(130, 10, utf8_decode($row['departamento']), 1, 1, 'L');

// *** Datos del reposo ***
$pdf->Ln(5); // Separación visual
$pdf->Cell(0, 7, 'Datos del Reposo:', 1, 1, 'L', true);
$pdf->Cell(60, 10, 'Tipo:', 1, 0, 'L');
$pdf->Cell(130, 10, utf8_decode($row['tipo']), 1, 1, 'L');
$pdf->Cell(60, 10, utf8_decode('Inicio del reposo:'), 1, 0, 'L');
$pdf->Cell(130, 10, utf8_decode($row['fecha_inicio']), 1, 1, 'L');
$pdf->Cell(60, 10, utf8_decode('Fin del reposo:'), 1, 0, 'L');
$pdf->Cell(130, 10, utf8_decode($row['fecha_fin']), 1, 1, 'L');
$pdf->Cell(60, 10, utf8_decode('Código del justificante:'), 1, 0, 'L');
$pdf->Cell(130, 10, utf8_decode($row['codigo_justificante']), 1, 1, 'L');

// *** Justificativo ***
$pdf->Ln(5); // Separación visual
$pdf->Cell(0, 10, 'Justificativo:', 1, 1, 'L', true);
$pdf->MultiCell(0, 10, utf8_decode($row['Justificante']), 1, 'J');

// *** Imagen del justificativo en segunda página ***
$image_path = '../files/reposos/' . $row['imagen'];
if (!empty($row['imagen']) && file_exists($image_path)) {
    $pdf->AddPage(); // Agregar una nueva página
    $pdf->Cell(0, 10, 'Imagen del Justificativo:', 1, 1, 'L', true);

    // Mostrar la imagen dentro de un área fija
    $max_width = 190; // Máximo ancho de la página
    $max_height = 160; // Máximo alto de la página
    list($original_width, $original_height) = getimagesize($image_path);

    // Calcular las proporciones para ajustar la imagen
    $scale = min($max_width / $original_width, $max_height / $original_height);
    $image_width = $original_width * $scale;
    $image_height = $original_height * $scale;

    // Centrar la imagen
    $x = (210 - $image_width) / 2; // 210 es el ancho de la página A4
    $y = (297 - $image_height) / 2; // 297 es el alto de la página A4

    $pdf->Image($image_path, $x, $y, $image_width, $image_height);
}

// Generar el PDF
$pdf->Output('I', 'Reporte_Reposo_' . $id_reposo . '.pdf');
?>
