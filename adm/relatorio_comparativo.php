<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';

if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_nome'] != "admin") {
    echo "Acesso restrito.";
    exit;
}

require_once __DIR__ . '/fpdf/fpdf.php';

// Captura períodos escolhidos
$inicio1 = $_POST['inicio1'] ?? date("Y-m-01", strtotime("-1 month"));
$fim1    = $_POST['fim1'] ?? date("Y-m-t", strtotime("-1 month"));
$inicio2 = $_POST['inicio2'] ?? date("Y-m-01");
$fim2    = $_POST['fim2'] ?? date("Y-m-t");

// Função para resumo de período
function resumoPeriodo($conn, $inicio, $fim) {
    $sql = "SELECT COUNT(*) AS total_pedidos, SUM(total) AS faturamento, AVG(total) AS ticket_medio 
            FROM pedidos WHERE data_pedido BETWEEN ? AND ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $inicio, $fim);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

$res1 = resumoPeriodo($conn, $inicio1, $fim1);
$res2 = resumoPeriodo($conn, $inicio2, $fim2);

// Criar PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Relatorio Comparativo de Vendas',0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','I',12);
$pdf->Cell(0,10,"Periodo 1: $inicio1 a $fim1 | Periodo 2: $inicio2 a $fim2",0,1,'C');
$pdf->Ln(10);

// Cabeçalho da tabela
$pdf->SetFont('Arial','B',12);
$pdf->Cell(60,10,'Indicador',1);
$pdf->Cell(65,10,'Periodo 1',1);
$pdf->Cell(65,10,'Periodo 2',1);
$pdf->Ln();

// Dados comparativos
$pdf->SetFont('Arial','',12);
$pdf->Cell(60,10,'Total de Pedidos',1);
$pdf->Cell(65,10,$res1['total_pedidos'],1);
$pdf->Cell(65,10,$res2['total_pedidos'],1);
$pdf->Ln();

$pdf->Cell(60,10,'Faturamento',1);
$pdf->Cell(65,10,'R$ '.number_format($res1['faturamento'],2,',','.'),1);
$pdf->Cell(65,10,'R$ '.number_format($res2['faturamento'],2,',','.'),1);
$pdf->Ln();

$pdf->Cell(60,10,'Ticket Medio',1);
$pdf->Cell(65,10,'R$ '.number_format($res1['ticket_medio'],2,',','.'),1);
$pdf->Cell(65,10,'R$ '.number_format($res2['ticket_medio'],2,',','.'),1);
$pdf->Ln();

$pdf->Output();
?>
<form method="POST" action="relatorio_comparativo.php">
    <h3>Periodo 1</h3>
    <label>Data Início:</label>
    <input type="date" name="inicio1" required>
    <label>Data Fim:</label>
    <input type="date" name="fim1" required>

    <h3>Periodo 2</h3>
    <label>Data Início:</label>
    <input type="date" name="inicio2" required>
    <label>Data Fim:</label>
    <input type="date" name="fim2" required>

    <button type="submit">Gerar Relatório Comparativo</button>
</form>
