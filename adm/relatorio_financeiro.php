<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_nome'] != "admin") {
    echo "Acesso restrito.";
    exit;
}

require_once __DIR__ . '/fpdf/fpdf.php';

// --- Resumo Financeiro ---
$sqlResumo = "SELECT COUNT(*) AS total_pedidos, SUM(total) AS faturamento, AVG(total) AS ticket_medio 
              FROM pedidos";
$resResumo = $conn->query($sqlResumo)->fetch_assoc();

$sqlClientes = "SELECT COUNT(DISTINCT usuario_id) AS total_clientes FROM pedidos";
$resClientes = $conn->query($sqlClientes)->fetch_assoc();

// --- Pedidos detalhados ---
$sql = "SELECT p.*, u.nome FROM pedidos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        ORDER BY p.data_pedido DESC";
$result = $conn->query($sql);

// --- Criar PDF ---
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Relatorio de Vendas - Comida Italiana',0,1,'C');
$pdf->Ln(10);

// Resumo Financeiro
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Resumo Financeiro',0,1);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Total de Pedidos: '.$resResumo['total_pedidos'],0,1);
$pdf->Cell(0,8,'Total de Clientes: '.$resClientes['total_clientes'],0,1);
$pdf->Cell(0,8,'Faturamento: R$ '.number_format($resResumo['faturamento'],2,',','.'),0,1);
$pdf->Cell(0,8,'Ticket Medio: R$ '.number_format($resResumo['ticket_medio'],2,',','.'),0,1);
$pdf->Ln(10);

// Tabela de pedidos
$pdf->SetFont('Arial','B',12);
$pdf->Cell(20,10,'ID',1);
$pdf->Cell(50,10,'Cliente',1);
$pdf->Cell(40,10,'Data',1);
$pdf->Cell(40,10,'Status',1);
$pdf->Cell(40,10,'Total',1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);
while($pedido = $result->fetch_assoc()) {
    $pdf->Cell(20,10,$pedido['id'],1);
    $pdf->Cell(50,10,$pedido['nome'],1);
    $pdf->Cell(40,10,$pedido['data_pedido'],1);
    $pdf->Cell(40,10,$pedido['status'],1);
    $pdf->Cell(40,10,'R$ '.number_format($pedido['total'],2,',','.'),1);
    $pdf->Ln();
}

$pdf->Output();
?>
