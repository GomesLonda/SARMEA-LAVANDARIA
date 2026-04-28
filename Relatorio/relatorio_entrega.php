
<?php
require_once "../Models/Conexao.php";
require "../Models/Entrega.php";

session_start();

define ('FPDF_FONTPATH', 'font/');
require ('../pdf/fpdf.php');
$pdf = new FPDF ('L', 'cm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', '12');

$id = addslashes($_GET['id']);

$con = new Conexao();
$conect = $con->conectar();
$entrega = new Entrega();
$dados = $entrega->detalhe($id);
extract($dados);



// Tamanho da folha, pula linha, (nome), bordas, pula linha, centraliza
$pdf-> cell(45,2,iconv('UTF-8', 'ISO-8859-1', " "),0,1,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "LAVANDARIA DOS MESTRES                                "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "LOCALIZAÇÃO: SOYO, ZAIRE                                "),0,2,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "CONTACTO: 923-345-678                                         "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "EMAIL: lavandariamestres@gmail.com                 "),0,2,'C');

$pdf-> cell(28,1,iconv('UTF-8', 'ISO-8859-1', "COMPROVATIVO DE ENTREGA"),0,2,'C');


$pdf-> cell(10,1,iconv('UTF-8', 'ISO-8859-1', "Data da entrega: $data_e"),0,2,'L');
$pdf-> cell(10,1,iconv('UTF-8', 'ISO-8859-1', "Agendamento nº $cod_agend  "),0,2,'L');
$pdf-> cell(10,1,iconv('UTF-8', 'ISO-8859-1', "Nome cliente: $nome_c        "),0,2,'L');
$pdf-> cell(10,1,iconv('UTF-8', 'ISO-8859-1', "Artigo: $tipo_artigo                      "),0,2,'L');
$pdf-> cell(10,1,iconv('UTF-8', 'ISO-8859-1', "Qtd. artigo: $qtd_artigo                         "),0,2,'L');
$pdf-> cell(10,1,iconv('UTF-8', 'ISO-8859-1', "Desc. artigo: $descricao_artigo    "),0,2,'L');
$pdf-> cell(10,1,iconv('UTF-8', 'ISO-8859-1', "Entrega: $tipo_e              "),0,2,'L');





$pdf-> cell(30,2,iconv('UTF-8', 'ISO-8859-1', "O Responsável"),0,2,'C');
$pdf-> cell(30,1,iconv('UTF-8', 'ISO-8859-1', "_____________________________________"),0,2,'C');




$pdf-> cell(28,2,iconv('UTF-8', 'ISO-8859-1', "lavandaria dos mestres. impresso por ". $_SESSION['nome'] ." aos ". date('d-m-Y') ),0,2,'R');


$pdf->OutPut();


?>