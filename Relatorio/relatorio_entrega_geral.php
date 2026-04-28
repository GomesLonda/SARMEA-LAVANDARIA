
<?php
require_once "../Models/Conexao.php";
require "../Models/Entrega.php";


session_start();

define ('FPDF_FONTPATH', 'font/');
require ('../pdf/fpdf.php');
$pdf = new FPDF ('L', 'cm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', '12');

$con = new Conexao();
$conect = $con->conectar();
$entrega = new Entrega();
$dados = $entrega->listar();
extract($dados);

//$sql = $this->dados;

// Tamanho da folha, pula linha, (nome), bordas, pula linha, centraliza
$pdf-> cell(45,2,iconv('UTF-8', 'ISO-8859-1', " "),0,1,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "LAVANDARIA DOS MESTRES                                "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "LOCALIZAÇÃO: SOYO, ZAIRE                                "),0,2,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "CONTACTO: 923-345-678                                         "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "EMAIL: lavandariamestres@gmail.com                 "),0,2,'C');


$pdf-> cell(28,3,iconv('UTF-8', 'ISO-8859-1', "COMPROVATIVO ENTREGAS"),0,2,'C');

$pdf-> cell(3,1,iconv('UTF-8', 'ISO-8859-1', "Data"),1,0,'C');
$pdf-> cell(4,1,iconv('UTF-8', 'ISO-8859-1', "Agendamento"),1,0,'C');
$pdf-> cell(4,1,iconv('UTF-8', 'ISO-8859-1', "Nome cliente"),1,0,'C');
$pdf-> cell(2,1,iconv('UTF-8', 'ISO-8859-1', "Artigo"),1,0,'C');
$pdf-> cell(2,1,iconv('UTF-8', 'ISO-8859-1', "Qtd."),1,0,'C');
$pdf-> cell(7,1,iconv('UTF-8', 'ISO-8859-1', "Desc. artigo"),1,0,'C');
$pdf-> cell(3,1,iconv('UTF-8', 'ISO-8859-1', "Entrega"),1,0,'C');
$pdf-> cell(3,1,iconv('UTF-8', 'ISO-8859-1', "Status"),1,1,'C');


foreach($dados as $resultado)
{ extract($resultado);
    $pdf->cell (3,1,iconv('UTF-8', 'ISO-8859-1', $data_e),1,0,'C');
    $pdf->cell (4,1,iconv('UTF-8', 'ISO-8859-1', $cod_agend),1,0,'C');
    $pdf->cell (4,1,iconv('UTF-8', 'ISO-8859-1', $nome_c),1,0,'C');
    $pdf->cell (2,1,iconv('UTF-8', 'ISO-8859-1', $tipo_artigo),1,0,'C');
    $pdf->cell (2,1,iconv('UTF-8', 'ISO-8859-1', $qtd_artigo),1,0,'C');
    $pdf->cell (7,1,iconv('UTF-8', 'ISO-8859-1', $descricao_artigo),1,0,'C');
    $pdf->cell (3,1,iconv('UTF-8', 'ISO-8859-1', $tipo_e),1,0,'C');
    $pdf->cell (3,1,iconv('UTF-8', 'ISO-8859-1', $status_e),1,1,'C');
}

$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');
$pdf-> cell(14,2,iconv('UTF-8', 'ISO-8859-1', "O Responsável"),0,2,'C');
$pdf-> cell(14,0,iconv('UTF-8', 'ISO-8859-1', "_____________________________________"),0,2,'C');

$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');
$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');

$pdf-> cell(27,2,iconv('UTF-8', 'ISO-8859-1', "lavandaria dos mestres, impresso por ". $_SESSION['nome'] ." aos ". date('d-m-Y')),0,2,'R');

$pdf->OutPut();

?>