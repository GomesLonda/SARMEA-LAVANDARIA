
<?php
require_once "../Models/Conexao.php";
require "../Models/Artigo.php";

session_start();

define ('FPDF_FONTPATH', 'font/');
require ('../pdf/fpdf.php');
$pdf = new FPDF ('L', 'cm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', '12');

$id = addslashes($_GET['id']);

$con = new Conexao();
$conect = $con->conectar();
$artigo = new Artigo();
$dados = $artigo->detalhe($id);
extract($dados);



// Tamanho da folha, pula linha, (nome), bordas, pula linha, centraliza
$pdf-> cell(45,2,iconv('UTF-8', 'ISO-8859-1', " "),0,1,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "LAVANDARIA DOS MESTRES                                "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "LOCALIZAÇÃO: SOYO, ZAIRE                                "),0,2,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "CONTACTO: 923-345-678                                         "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "EMAIL: lavandariamestres@gmail.com                 "),0,2,'C');

$pdf-> cell(28,2,iconv('UTF-8', 'ISO-8859-1', "COMPROVATIVO DE ARTIGO"),0,2,'C');

$pdf-> cell(12,0,iconv('UTF-8', 'ISO-8859-1', "Código de agendamento: $cod_agend         "),0,2,'C');
$pdf-> cell(12,2,iconv('UTF-8', 'ISO-8859-1', "Nome do cliente: $nome_c                        "),0,2,'C');
$pdf-> cell(9,0,iconv('UTF-8', 'ISO-8859-1', "Tipo de artigo: $tipo_artigo     "),0,2,'C');
$pdf-> cell(8,2,iconv('UTF-8', 'ISO-8859-1', "Qtd. do artigo: $qtd_artigo       "),0,2,'C');
$pdf-> cell(11,0,iconv('UTF-8', 'ISO-8859-1', "Situcão lavandaria: $situacao_artigo         "),0,2,'C');
$pdf-> cell(11,2,iconv('UTF-8', 'ISO-8859-1', "Status do artigo: $status_artigo            "),0,2,'C');
$pdf-> cell(11,0,iconv('UTF-8', 'ISO-8859-1', "Desc. do artigo: $descricao_artigo           "),0,2,'C');



$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');
$pdf-> cell(30,2,iconv('UTF-8', 'ISO-8859-1', "O Responsável"),0,2,'C');
$pdf-> cell(30,0,iconv('UTF-8', 'ISO-8859-1', "_____________________________________"),0,2,'C');



$pdf-> cell(25,2,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');

$pdf-> cell(28,0,iconv('UTF-8', 'ISO-8859-1', "lavandaria dos mestres. impresso por ". $_SESSION['nome'] ." aos ". date('d-m-Y') ),0,2,'R');


$pdf->OutPut();


?>