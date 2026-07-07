<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_nome'] != "admin") {
    echo "Acesso restrito.";
    exit;
}

require_once __DIR__ . '/fpdf/fpdf.php';

// Captura período escolhido
$data_inicio = $_POST['data_inicio'] ?? date("Y-m-01"); // padrão: início do mês atual
$data_fim = $_POST['data_fim'] ?? date("Y-m-t");       // padrão: fim do mês atual

// --- Resumo Financeiro ---
$sqlResumo = "SELECT COUNT(*) AS total_pedidos, SUM(total) AS faturamento, AVG(total) AS ticket_medio 
              FROM pedidos 
              WHERE data_pedido BETWEEN ? AND ?";
$stmtResumo = $conn->prepare($sqlResumo);
$stmtResumo->bind_param("ss", $data_inicio, $data_fim);
$stmtResumo->execute();
$resResumo = $stmtResumo->get_result()->fetch_assoc();

$sqlClientes = "SELECT COUNT(DISTINCT usuario_id) AS total_clientes 
                FROM pedidos WHERE data_pedido BETWEEN ? AND ?";
$stmtClientes = $conn->prepare($sqlClientes);
$stmtClientes->bind_param("ss", $data_inicio, $data_fim);
$stmtClientes->execute();
$resClientes = $stmtClientes->get_result()->fetch_assoc();

// --- Pedidos detalhados ---
$sql = "SELECT p.*, u.nome FROM pedidos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        WHERE p.data_pedido BETWEEN ? AND ?
        ORDER BY p.data_pedido DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $data_inicio, $data_fim);
$stmt->execute();
$result = $stmt->get_result();

// --- Criar PDF ---
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Relatorio de Vendas - Comida Italiana',0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','I',12);
$pdf->Cell(0,10,"Periodo: $data_inicio a $data_fim",0,1,'C');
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

<form method="POST" action="relatorio_porPeriodo.php">
    <label>Data Início:</label>
    <input type="date" name="data_inicio" required>
    <label>Data Fim:</label>
    <input type="date" name="data_fim" required>
    <button type="submit">Gerar Relatório</button>
</form>
