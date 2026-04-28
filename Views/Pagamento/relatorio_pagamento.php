<?php
define ('FPDF_FONTPATH', 'font/');
require ('../../pdf/fpdf.php');
$pdf = new FPDF ('L', 'cm', 'A4');
$pdf->AddPage();
$pdf -> SetFont('Arial', 'B', '12');
$pdo = new PDO ('mysql:host=localhost; dbname=lavandaria', 'root', '');
$sql = $pdo ->prepare("SELECT id_p, qtd_pagar, forma_p, status_p, data_p, nome_f, codigo_a, nome_c FROM tb_pagamento INNER JOIN tb_funcionario ON idf=id_f INNER JOIN tb_agendamento ON ida=id_a INNER JOIN tb_cliente ON idc=id_c");
$sql->execute();

//Adicionando Imagen
$pdf->Image("../../images/inicial1.jpg", $x=null, $y=null, $w=3, $h=3, $type='jpg', $link='');

// Tamanho da folha, pula linha, (nome) bordas, pula linha, centraliza
$pdf-> cell(25,1,utf8_decode("LAVANDARIA DOS MESTRES"),0,2,);
$pdf-> cell(27,2,utf8_decode("Relatório de Pagamentos"),0,3,'C');
$pdf-> cell(4,1,utf8_decode("Data Pagamento"),1,0,'C');
$pdf-> cell(4,1,utf8_decode("Cód. Agendamento"),1,0,'C');
$pdf-> cell(4,1,utf8_decode("Nome Cliente"),1,0,'C');
$pdf-> cell(4,1,utf8_decode("Valor Pago"),1,0,'C');
$pdf-> cell(4,1,utf8_decode("Forma Pagamento"),1,0,'C');
$pdf-> cell(4,1,utf8_decode("Status Pagamento"),1,0,'C');
$pdf-> cell(4,1,utf8_decode("Confir. Por"),1,1,'C');

foreach($sql as $resultado)
{ extract($resultado);
    $pdf-> cell (4,1,$data_p,1,0,'C');
    $pdf-> cell (4,1,utf8_encode($codigo_a),1,0,'C');
    $pdf-> cell (4,1,utf8_encode($nome_c),1,0,'C');
    $pdf-> cell (4,1,utf8_encode($qtd_pagar),1,0,'C');
    $pdf-> cell (4,1,utf8_decode($forma_p),1,0,'C');
    $pdf-> cell (4,1,utf8_encode($status_p),1,0,'C');
    $pdf-> cell (4,1,utf8_encode($nome_f),1,1,'C');
}
$pdf-> OutPut();
?>
