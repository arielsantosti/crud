<?php
declare(strict_types=1);

require '../model/conecta.php';
require '../model/usuarioRepository.php';

// 1) Buscar dados
$rows = usuarioRepository($conn);

// 2) Montar HTML
$agora = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('d/m/Y H:i');

$logoPath = '../assets/img/logo.png';
$cssPath  = '../assets/css/relatorio.css';

$headerHtml = '
<div class="header">
  <table width="100%" style="border:0">
    <tr>
      <td width="20%"><img src="' . htmlspecialchars($logoPath) . '" style="height:32px"></td>
      <td width="60%" style="text-align:center"><strong>Relatório de Usuários</strong></td>
      <td width="20%" style="text-align:right">Gerado em: ' . htmlspecialchars($agora) . '</td>
    </tr>
  </table>
</div>';

$footerHtml = '
<div class="footer">
  <table width="100%" style="border:0">
    <tr>
      <td width="50%">CRUD - PDF</td>
      <td width="50%" style="text-align:right">Página {PAGENO} de {nbpg}</td>
    </tr>
  </table>
</div>';

$thead = '
  <tr>
    <th style="width:8%">ID</th>
    <th style="width:18%">Login</th>
    <th style="width:34%">Email</th>
    <th style="width:12%">Perfil</th>
    <th style="width:28%">Ativo</th>
  </tr>
';

$tbody = '';
foreach ($rows as $r) {
    $ativo = (int)($r['ativo_usuario'] ?? 0) === 1
        ? '<span class="badge-ativo">Ativo</span>'
        : '<span class="badge-inativo">Inativo</span>';

    $tbody .= '<tr>'
        . '<td>' . htmlspecialchars((string)$r['id_usuario']) . '</td>'
        . '<td>' . htmlspecialchars((string)$r['login_usuario']) . '</td>'
        . '<td>' . htmlspecialchars((string)$r['email_usuario']) . '</td>'
        . '<td>' . htmlspecialchars((string)$r['perfil_usuario']) . '</td>'
        . '<td>' . $ativo . '</td>'
        . '</tr>';
}

$html = $headerHtml . '
<table class="table zebra">
  <thead>' . $thead . '</thead>
  <tbody>' . $tbody . '</tbody>
</table>
'. $footerHtml;

// 3) Renderizar com mPDF
require_once '../assets/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf([
    'mode'   => 'utf-8',
    'format' => 'A4',
    'margin_top'    => 35, // espaço p/ header
    'margin_bottom' => 20, // espaço p/ footer
]);

// Cabeçalho e rodapé (aceitam HTML)
//$mpdf->SetHTMLHeader($headerHtml);
//$mpdf->SetHTMLFooter($footerHtml);

// CSS + HTML
$mpdf->WriteHTML(file_get_contents($cssPath), \Mpdf\HTMLParserMode::HEADER_CSS);
$mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

// Saída inline no navegador
$mpdf->SetTitle('relatorio-usuarios');
$mpdf->Output('relatorio-usuarios.pdf', \Mpdf\Output\Destination::INLINE);
?>