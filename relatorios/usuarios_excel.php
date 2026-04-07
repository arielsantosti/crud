<?php

/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/

require '../model/conecta.php';
require '../model/usuarioRepository.php';
require '../assets/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Puxa os dados da tabela
$usuarios = usuarioRepository($conn);

// Cria planilha
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Cabeçalho
$sheet->fromArray(['ID', 'Nome', 'Email', 'Perfil', 'Status'], null, 'A1');

// Dados
$linha = 2;
foreach ($usuarios as $u) {
    $sheet->setCellValue("A$linha", $u['id_usuario']);
    $sheet->setCellValue("B$linha", $u['nome_usuario']);
    $sheet->setCellValue("C$linha", $u['email_usuario']);
    $sheet->setCellValue("D$linha", $u['perfil_usuario']);
    $sheet->setCellValue("E$linha", $u['ativo_usuario'] == 1 ? 'Ativo' : 'Inativo');
    $linha++;
}

// Autofit (automático)
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="usuarios.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;