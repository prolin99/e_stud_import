<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-09-01
// $Id:$
// ------------------------------------------------------------------------- //
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Xmf\Request;

/*-----------引入檔案區--------------*/
include_once __DIR__ . '/header.php';

$xoopsLogger->activated = false;

require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/autoload.php';

/*-----------權限檢查--------------*/
if (!$xoopsUser) {
    redirect_header(XOOPS_URL, 3, '需要登入，才能使用！');
}

$teach_group_id = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
$user_groups    = array_map('intval', (array) $xoopsUser->groups());
if ($teach_group_id <= 0 || !in_array($teach_group_id, $user_groups, true)) {
    redirect_header(XOOPS_URL, 3, '教職員，才能使用！');
}

$show_doc = (string) ($xoopsModuleConfig['es_stud_parent_doc'] ?? '');

/*-----------執行動作判斷區----------*/
$class_name_list_c = es_class_name_list_c('long');
$class_id          = trim(Request::getString('class_id', '', 'GET'));

if ('' === $class_id || !preg_match('/^[A-Za-z0-9]+$/', $class_id)) {
    redirect_header('students.php', 3, '無效的班級代號！');
}

$cid_sql = $xoopsDB->escape($class_id);
$sql     = 'SELECT class_id, class_sit_num, name, parent FROM ' . $xoopsDB->prefix('e_student')
    . " WHERE class_id = '{$cid_sql}' ORDER BY class_id, class_sit_num";

$result = $xoopsDB->query($sql);
if (!$result) {
    redirect_header('students.php', 3, '資料查詢失敗，請稍後再試。');
}

$data            = [];
$class_sit_order = 0;
while ($stud = $xoopsDB->fetchArray($result)) {
    $class_sit_order++;
    $data[$class_sit_order] = $stud;
}

if (empty($data)) {
    redirect_header('students.php', 3, '查無可匯出的學生資料。');
}

$PHPWord = new PhpWord();
$PHPWord->setDefaultFontName('標楷體');
$PHPWord->setDefaultFontSize(14);

$section            = $PHPWord->createSection();
$styleFont_h1       = ['name' => 'Tahoma', 'size' => 24, 'bold' => true];
$styleParagraph_h1  = ['align' => 'center', 'spaceAfter' => 100];
$style_cell         = ['align' => 'center'];
$styleFont_cell     = ['name' => 'Tahoma', 'size' => 14];
$cellStyle          = ['bgColor' => 'FFFFFF', 'valign' => 'center'];
$styleFont_cell_top = ['name' => 'Tahoma', 'size' => 14, 'bold' => true];
$style_cell_top     = ['align' => 'center'];
$styleTable         = ['borderColor' => '000000', 'borderSize' => 2, 'cellMargin' => 50];
$styleFirstRow      = ['bgColor' => 'FFFFFF'];

$class_title = (string) ($class_name_list_c[$class_id] ?? $class_id);
$section->addText($class_title . ' 家長代表圈選單', $styleFont_h1, $styleParagraph_h1);

$PHPWord->addTableStyle('myTable', $styleTable, $styleFirstRow);
$table = $section->addTable('myTable');

$table->addRow(1000);
$table->addCell(2000, $cellStyle)->addText('圈選處', $styleFont_cell_top, $style_cell_top);
$table->addCell(1000, $cellStyle)->addText('座號', $styleFont_cell_top, $style_cell_top);
$table->addCell(2000, $cellStyle)->addText('學生', $styleFont_cell_top, $style_cell_top);
$table->addCell(2000, $cellStyle)->addText('家長', $styleFont_cell_top, $style_cell_top);
$table->addCell(100, $cellStyle)->addText('', $styleFont_cell_top, $style_cell_top);
$table->addCell(2000, $cellStyle)->addText('圈選處', $styleFont_cell_top, $style_cell_top);
$table->addCell(1000, $cellStyle)->addText('座號', $styleFont_cell_top, $style_cell_top);
$table->addCell(2000, $cellStyle)->addText('學生', $styleFont_cell_top, $style_cell_top);
$table->addCell(2000, $cellStyle)->addText('家長', $styleFont_cell_top, $style_cell_top);

for ($s = 1; $s <= 20; $s++) {
    $left  = $data[$s] ?? ['class_sit_num' => '', 'name' => '', 'parent' => ''];
    $right = $data[$s + 20] ?? ['class_sit_num' => '', 'name' => '', 'parent' => ''];

    $table->addRow();
    $table->addCell(2000)->addText('', $styleFont_cell, $style_cell);
    $table->addCell(1000)->addText((string) ($left['class_sit_num'] ?? ''), $styleFont_cell, $style_cell);
    $table->addCell(2000)->addText((string) ($left['name'] ?? ''), $styleFont_cell, $style_cell);
    $table->addCell(2000)->addText((string) ($left['parent'] ?? ''), $styleFont_cell, $style_cell);
    $table->addCell(100)->addText('', $styleFont_cell, $style_cell);

    $table->addCell(2000)->addText('', $styleFont_cell, $style_cell);
    $table->addCell(1000)->addText((string) ($right['class_sit_num'] ?? ''), $styleFont_cell, $style_cell);
    $table->addCell(2000)->addText((string) ($right['name'] ?? ''), $styleFont_cell, $style_cell);
    $table->addCell(2000)->addText((string) ($right['parent'] ?? ''), $styleFont_cell, $style_cell);
}

$section->addText($show_doc);

while (ob_get_level() > 0) {
    ob_end_clean();
}

$ascii_filename = 'parent_ballot_' . $class_id . '.docx';
$utf8_filename  = rawurlencode('家長代表選單_' . $class_id . '.docx');
header('X-Content-Type-Options: nosniff');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header("Content-Disposition: attachment; filename=\"{$ascii_filename}\"; filename*=UTF-8''{$utf8_filename}");
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$objWriter = IOFactory::createWriter($PHPWord, 'Word2007');
$objWriter->save('php://output');
exit;
