<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-07-20
// $Id:$
// ------------------------------------------------------------------------- //

/*-----------引入檔案區--------------*/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/function.php';

$xoopsLogger->activated = false;

require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel.php';
require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';

/*-----------執行動作判斷區----------*/
$class_name_list_c = es_class_name_list_c('long');
$teach_group_id    = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
$teacher           = get_teacher_list($teach_group_id);

// 取得班級列表
$class_list   = [];
$g_class_list = [];
$sql          = 'SELECT class_id FROM ' . $xoopsDB->prefix('e_student') . ' GROUP BY class_id ORDER BY class_id';
$result       = $xoopsDB->query($sql);
if (!$result) {
    redirect_header('teacher_set.php', 3, '資料查詢失敗，請稍後再試。');
}
while ($data_row = $xoopsDB->fetchArray($result)) {
    $cid                    = (string) $data_row['class_id'];
    $class_list[$cid]       = $cid;
    $g                      = substr($cid, 0, 1);
    $g_class_list[$g][$cid] = $cid;
}

// 班級人數統計
$class_sex = [];
$class_sum = [];
$sql       = 'SELECT class_id, sex, count(*) cc FROM ' . $xoopsDB->prefix('e_student') . ' GROUP BY class_id, sex ORDER BY class_id, sex';
$result    = $xoopsDB->queryF($sql);
if (!$result) {
    redirect_header('teacher_set.php', 3, '資料統計失敗，請稍後再試。');
}
while ($row = $xoopsDB->fetchArray($result)) {
    $cid                    = (string) $row['class_id'];
    $sex                    = (int) $row['sex'];
    $cc                     = (int) $row['cc'];
    $class_sex[$cid][$sex]  = $cc;
    $class_sum[$cid]        = ($class_sum[$cid] ?? 0) + $cc;
}

// 取得已指定的級任代號
$class_teach = [];
$sql         = 'SELECT * FROM ' . $xoopsDB->prefix('e_classteacher') . ' ORDER BY class_id';
$result      = $xoopsDB->query($sql);
if ($result) {
    while ($data_row = $xoopsDB->fetchArray($result)) {
        $cid = (string) ($data_row['class_id'] ?? '');
        $uid = (int) ($data_row['uid'] ?? 0);
        if ('' !== $cid) {
            $class_teach[$cid] = (string) ($teacher[$uid]['name'] ?? '');
        }
    }
}

$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$objActSheet = $objPHPExcel->getActiveSheet();
$objActSheet->setTitle('班級統計表');

$objBorder = $objActSheet->getDefaultStyle()->getBorders();
$objBorder->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('000000');
$objActSheet->getDefaultRowDimension()->setRowHeight(15);

$row = 1;
$objActSheet->setCellValue('A' . $row, '時間：' . date('Y-m-d'));
$objActSheet->getRowDimension($row)->setRowHeight(34);

foreach ($g_class_list as $class_array) {
    $row++;
    $col = 'A';
    foreach ($class_array as $cid) {
        $boys  = (int) ($class_sex[$cid][1] ?? 0);
        $girls = (int) ($class_sex[$cid][2] ?? 0);
        $sum   = (int) ($class_sum[$cid] ?? 0);

        $objActSheet->setCellValueExplicit($col . $row, es_safe_excel_cell($class_name_list_c[$cid] ?? $cid), PHPExcel_Cell_DataType::TYPE_STRING);
        $objActSheet->setCellValueExplicit($col . ($row + 1), es_safe_excel_cell($class_teach[$cid] ?? ''), PHPExcel_Cell_DataType::TYPE_STRING);
        $objActSheet->setCellValueExplicit($col . ($row + 2), $sum . '人', PHPExcel_Cell_DataType::TYPE_STRING);
        $objActSheet->setCellValueExplicit($col . ($row + 3), "({$boys} , {$girls})", PHPExcel_Cell_DataType::TYPE_STRING);

        $col++;
    }
    $row += 5;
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
