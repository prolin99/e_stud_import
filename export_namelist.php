<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-07-20
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;

/*-----------引入檔案區--------------*/
include_once __DIR__ . '/header.php';

$xoopsLogger->activated = false;

require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel.php';
require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';

/*-----------權限檢查--------------*/
if (!$xoopsUser) {
    redirect_header(XOOPS_URL, 3, '需要登入，才能使用！');
}

$teach_group_id = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
$user_groups    = array_map('intval', (array) $xoopsUser->groups());
if ($teach_group_id <= 0 || !in_array($teach_group_id, $user_groups, true)) {
    redirect_header(XOOPS_URL, 3, '教職員，才能使用！');
}

/*-----------執行動作判斷區----------*/
$class_name_list_c = es_class_name_list_c('long');

$grade    = Request::getInt('grade', 0, 'GET');
$class_id = trim(Request::getString('class_id', '', 'GET'));

if ('' === $class_id || !preg_match('/^[A-Za-z0-9]+$/', $class_id)) {
    redirect_header('students.php', 3, '無效的班級代號！');
}

if (1 === $grade) {
    $g     = substr($class_id, 0, 1);
    $g_sql = $xoopsDB->escape($g);
    $sql   = 'SELECT class_id, class_sit_num, name FROM ' . $xoopsDB->prefix('e_student')
        . " WHERE class_id LIKE '{$g_sql}%' ORDER BY class_id, class_sit_num";
} else {
    $cid_sql = $xoopsDB->escape($class_id);
    $sql     = 'SELECT class_id, class_sit_num, name FROM ' . $xoopsDB->prefix('e_student')
        . " WHERE class_id = '{$cid_sql}' ORDER BY class_id, class_sit_num";
}

$data   = [];
$result = $xoopsDB->query($sql);
if (!$result) {
    redirect_header('students.php', 3, '資料查詢失敗，請稍後再試。');
}
while ($stud = $xoopsDB->fetchArray($result)) {
    $data[] = $stud;
}

if (empty($data)) {
    redirect_header('students.php', 3, '查無可匯出的學生資料。');
}

$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$objActSheet = $objPHPExcel->getActiveSheet();
$objActSheet->setTitle('班級名冊');

$objBorder = $objActSheet->getDefaultStyle()->getBorders();
$objBorder->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('000000');
$objBorder->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('000000');
$objBorder->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('000000');
$objBorder->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('000000');
$objActSheet->getDefaultRowDimension()->setRowHeight(15);

$row       = 0;
$now_class = '';

foreach ($data as $stud) {
    $cid = (string) ($stud['class_id'] ?? '');
    if ($now_class !== $cid) {
        if ($row > 1) {
            $objActSheet->setBreak('A' . $row, PHPExcel_Worksheet::BREAK_ROW);
        }
        ++$row;
        $objActSheet->setCellValue('A' . $row, '班級');
        $objActSheet->setCellValue('B' . $row, '座號');
        $objActSheet->setCellValue('C' . $row, '姓名');

        $col = 'C';
        for ($i = 1; $i <= 6; ++$i) {
            ++$col;
            $objActSheet->setCellValue($col . $row, $i);
        }
        $now_class = $cid;
    }

    ++$row;
    $class_label = es_safe_excel_cell($class_name_list_c[$cid] ?? $cid);
    $sit_num     = (string) ($stud['class_sit_num'] ?? '');
    $stud_name   = es_safe_excel_cell($stud['name'] ?? '');

    $objActSheet->setCellValueExplicit('A' . $row, $class_label, PHPExcel_Cell_DataType::TYPE_STRING);
    $objActSheet->setCellValueExplicit('B' . $row, $sit_num, PHPExcel_Cell_DataType::TYPE_STRING);
    $objActSheet->setCellValueExplicit('C' . $row, $stud_name, PHPExcel_Cell_DataType::TYPE_STRING);
}

while (ob_get_level() > 0) {
    ob_end_clean();
}

$filename = 'class_' . date('mdHi') . '.xlsx';
header('X-Content-Type-Options: nosniff');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
