
<?php
require_once "../Models/Conexao.php";
require "../Models/Artigo.php";


session_start();

define ('FPDF_FONTPATH', 'font/');
require ('../pdf/fpdf.php');
$pdf = new FPDF ('L', 'cm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', '12');

$con = new Conexao();
$conect = $con->conectar();
$artigo = new Artigo();
$dados = $artigo->listar();
extract($dados);

//$sql = $this->dados;

// Tamanho da folha, pula linha, (nome), bordas, pula linha, centraliza
$pdf-> cell(45,2,iconv('UTF-8', 'ISO-8859-1', " "),0,1,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "LAVANDARIA DOS MESTRES                                "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "LOCALIZAÇÃO: SOYO, ZAIRE                                "),0,2,'C');
$pdf-> cell(45,0,iconv('UTF-8', 'ISO-8859-1', "CONTACTO: 923-345-678                                         "),0,2,'C');
$pdf-> cell(45,1,iconv('UTF-8', 'ISO-8859-1', "EMAIL: lavandariamestres@gmail.com                 "),0,2,'C');


$pdf-> cell(28,3,iconv('UTF-8', 'ISO-8859-1', "COMPROVATIVO ARTIGOS"),0,2,'C');

$pdf-> cell(3,1,iconv('UTF-8', 'ISO-8859-1', "Código"),1,0,'C');
$pdf-> cell(4,1,iconv('UTF-8', 'ISO-8859-1', "Nome Cliente"),1,0,'C');
$pdf-> cell(3,1,iconv('UTF-8', 'ISO-8859-1', "Telefone"),1,0,'C');
$pdf-> cell(3,1,iconv('UTF-8', 'ISO-8859-1', "Artigo"),1,0,'C');
$pdf-> cell(2,1,iconv('UTF-8', 'ISO-8859-1', "Qtd."),1,0,'C');
$pdf-> cell(3,1,iconv('UTF-8', 'ISO-8859-1', "S. artigo"),1,0,'C');
$pdf-> cell(4,1,iconv('UTF-8', 'ISO-8859-1', "Status"),1,0,'C');
$pdf-> cell(6,1,iconv('UTF-8', 'ISO-8859-1', "Descrição"),1,1,'C');


foreach($dados as $resultado)
{ extract($resultado);
    $pdf->cell (3,1,iconv('UTF-8', 'ISO-8859-1', $cod_agend),1,0,'C');
    $pdf->cell (4,1,iconv('UTF-8', 'ISO-8859-1', $nome_c),1,0,'C');
    $pdf->cell (3,1,iconv('UTF-8', 'ISO-8859-1', $telefone_c),1,0,'C');
    $pdf->cell (3,1,iconv('UTF-8', 'ISO-8859-1', $tipo_artigo),1,0,'C');
    $pdf->cell (2,1,iconv('UTF-8', 'ISO-8859-1', $qtd_artigo),1,0,'C');
    $pdf->cell (3,1,iconv('UTF-8', 'ISO-8859-1', $situacao_artigo),1,0,'C');
    $pdf->cell (4,1,iconv('UTF-8', 'ISO-8859-1', $status_artigo),1,0,'C');
    $pdf->cell (6,1,iconv('UTF-8', 'ISO-8859-1', $descricao_artigo),1,1,'C');
}

$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');
$pdf-> cell(14,2,iconv('UTF-8', 'ISO-8859-1', "O Responsável"),0,2,'C');
$pdf-> cell(14,0,iconv('UTF-8', 'ISO-8859-1', "_____________________________________"),0,2,'C');

$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');
$pdf-> cell(25,1,iconv('UTF-8', 'ISO-8859-1', ""),0,2,'R');

$pdf-> cell(27,2,iconv('UTF-8', 'ISO-8859-1', "lavandaria dos mestres, impresso por ". $_SESSION['nome'] ." aos ". date('d-m-Y')),0,2,'R');

$pdf->OutPut();

?>