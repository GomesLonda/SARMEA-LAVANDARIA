
<?php
require_once "../../Models/Conexao.php";
require "../../Models/Projeto.php";

session_start();

define ('FPDF_FONTPATH', 'font/');
require ('../../pdf/fpdf.php');
$pdf = new FPDF ('P', 'cm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', '12');

$id = addslashes($_GET['id']);

$con = new Conexao();
$conect = $con->conectar();
$despesa = new Despesa();
$dados = $despesa->monitorar($id);
extract($dados);
$nome = $dados[0]['nome_p']; $orcamento_total = $dados[0]['orcamento_total']; $data_inicio = $dados[0]['data_inicio'];
$data_final = $dados[0]['data_final']; $situacao_p = $dados[0]['situacao_p'];


// Tamanho da folha, pula linha, (nome), bordas, pula linha, centraliza
$pdf-> cell(20,0,iconv('UTF-8', 'ISO-8859-1', "REPÚBLICA DE ANGOLA"),0,1,'C');
$pdf-> cell(20,1,iconv('UTF-8', 'ISO-8859-1', "GOVERNO PROVINCIAL DO ZAIRE"),0,1,'C');
$pdf-> cell(20,0,iconv('UTF-8', 'ISO-8859-1', "ADMINISTRAÇÃO MUNICIPAL DO SOYO"),0,1,'C');

$pdf-> cell(20,3,iconv('UTF-8', 'ISO-8859-1', "RELATÓRIO DE MONITORAMENTO"),0,2,'C');

$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "DADOS DO PROJECTO"),0,2,'L');
$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "NOME DO PROJECTO: $nome"),0,2,'L');
$pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', "ORÇAMENTO TOTAL: $orcamento_total Kz"),0,2,'L');
$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "DATA INICIO: $data_inicio"),0,2,'L');
$pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'L');
$pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', "DATA FINAL: $data_final"),0,2,'L');
$pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'L');
$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "Status: $situacao_p"),0,2,'L');

/* foreach($dados as $resultado)
{ extract($resultado); $n++; $soma_d += $valor_real;

    $pdf-> cell(25,2,iconv('UTF-8', 'ISO-8859-1', "$n º DESPESA"),0,2,'L');
    $pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', "DATA PAGAMENTO: $data_pagamento"),0,2,'L');
    $pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "CATEGORIA DO PROJECTO: $nome_c"),0,2,'L');
    $pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', "RESPONSÁVEL: $nome_e"),0,2,'L');
    $pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "VALOR DA DESPESA: $valor_real Kz"),0,2,'L');
    $pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'L');
    $pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', "STATUS DA DESPESA: $status_d"),0,2,'L');
    $pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'L');
    $pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "DESCRIÇÃO DA DESPESA: $descricao_d"),0,2,'L');
} 
$porcentagem = ($soma_d/$orcamento_total)*100;
$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', "OBSERVAÇÃO: Com base as despesas deste projecto até a data actual $hoje registra-se"),0,2,'L');
$pdf-> cell(25,0,iconv('UTF-8', 'ISO-8859-1', " um consumo de $porcentagem% que equivale a $soma_d Kz do orçamento total do projecto."),0,2,'L');
*/


$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');
$pdf-> cell(18,1,iconv('UTF-8', 'ISO-8859-1', "O Responsável"),0,2,'C');
$pdf-> cell(18,0,iconv('UTF-8', 'ISO-8859-1', "_____________________________________"),0,2,'C');


$pdf->OutPut();


?>