
<?php
require_once "../Models/Conexao.php";
require "../Models/Artigo.php";

session_start();

define ('FPDF_FONTPATH', 'font/');
require ('../pdf/fpdf.php');
$pdf = new FPDF ('L', 'cm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', '12');

$codigo = addslashes($_GET['codigo']);

$con = new Conexao();
$conect = $con->conectar();
$artigo = new Artigo();
$dados = $artigo->pesquisar($codigo);
extract($dados);



// Tamanho da folha, pula linha, (nome), bordas, pula linha, centraliza
$pdf-> cell(45,2,iconv('UTF-8', 'ISO-8859-1', " "),0,1,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "LAVANDARIA DOS MESTRES                                "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "LOCALIZAÇÃO: SOYO, ZAIRE                                "),0,2,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "CONTACTO: 923-345-678                                         "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "EMAIL: lavandariamestres@gmail.com                 "),0,2,'C');

$pdf-> cell(28,3,iconv('UTF-8', 'ISO-8859-1', "COMPROVATIVO AGENDAMENTO Nº $codigo"),0,2,'C');


$pdf-> cell(12,2,iconv('UTF-8', 'ISO-8859-1', "Nome do cliente: $nome_c           "),0,2,'L');
$pdf-> cell(12,0,iconv('UTF-8', 'ISO-8859-1', "Tipo de artigo: $tipo_artigo        "),0,2,'L');
$pdf-> cell(12,2,iconv('UTF-8', 'ISO-8859-1', "Qtd. do artigo: $qtd_artigo   "),0,2,'L');
$pdf-> cell(11,0,iconv('UTF-8', 'ISO-8859-1', "Desc. do artigo: $descricao_artigo       "),0,2,'L');
$pdf-> cell(11,2,iconv('UTF-8', 'ISO-8859-1', "Situcão lavandaria: $situacao_artigo     "),0,2,'L');
$pdf-> cell(11,0,iconv('UTF-8', 'ISO-8859-1', "Status do artigo: $status_artigo"),0,2,'L');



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


$pdf-> cell(25,2,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');
$pdf-> cell(18,2,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'C');

$pdf-> cell(28,0,iconv('UTF-8', 'ISO-8859-1', "lavandaria dos mestres. impresso por $nome_c aos ". date('d-m-Y') ),0,2,'R');


$pdf->OutPut();


?>