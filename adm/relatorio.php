<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

// Apenas administradores
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_nome'] != "admin") {
    echo "Acesso restrito.";
    exit;
}

// Biblioteca para PDF (FPDF é uma das mais usadas)
require_once __DIR__ . '/fpdf/fpdf.php';

// Consulta pedidos
$sql = "SELECT p.*, u.nome FROM pedidos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        ORDER BY p.data_pedido DESC";
$result = $conn->query($sql);

// Cria PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Relatorio de Vendas - Comida Italiana',0,1,'C');
$pdf->Ln(10);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(30,10,'ID',1);
$pdf->Cell(50,10,'Cliente',1);
$pdf->Cell(40,10,'Data',1);
$pdf->Cell(40,10,'Status',1);
$pdf->Cell(30,10,'Total',1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);
while($pedido = $result->fetch_assoc()) {
    $pdf->Cell(30,10,$pedido['id'],1);
    $pdf->Cell(50,10,$pedido['nome'],1);
    $pdf->Cell(40,10,$pedido['data_pedido'],1);
    $pdf->Cell(40,10,$pedido['status'],1);
    $pdf->Cell(30,10,'R$ '.number_format($pedido['total'],2,',','.'),1);
    $pdf->Ln();
}

// Saída do PDF
$pdf->Output();
?>
