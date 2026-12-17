<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'e_stud_adm_main.tpl';
include_once __DIR__ . '/header.php';
include_once dirname(__DIR__) . '/function.php';

require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel.php';
require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';

/*-----------function區--------------*/
// 取得現在學年
$c_year = (int) date('Y') - 1911;
if ((int) date('m') < 8) {
    $c_year -= 1;
}
$message = '';

// 更新特定班學生偏好
function udList_set()
{
    global $xoopsDB;
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, 'Token 驗證失敗，請重新操作！');
    }
    $updnlist = Request::getString('updnlist', '', 'POST');
    $myts     = \MyTextSanitizer::getInstance();
    $list     = $myts->htmlspecialchars($xoopsDB->escape($updnlist));

    $sql = 'UPDATE ' . $xoopsDB->prefix('config') . " SET conf_value = '{$list}' WHERE conf_name = 'es_stud_stud_dn'";
    $xoopsDB->queryF($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());
    redirect_header($_SERVER['PHP_SELF'], 2, '已更新特定班學生名單設定');
}

// 匯入判別
function import_stud()
{
    global $message;
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, 'Token 驗證失敗，請重新操作！');
    }

    $main = '';
    if (!empty($_FILES['userdata']['name']) && !empty($_FILES['userdata']['tmp_name'])) {
        $orig_name = basename((string) $_FILES['userdata']['name']);
        $ext       = strtoupper(pathinfo($orig_name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['XML', 'XLSX'], true)) {
            $message .= '不支援的檔案格式，僅支援 XML 或 XLSX 檔案。<br />';
            return $main;
        }

        $safe_name = 'estud_import_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
        $file_up   = XOOPS_ROOT_PATH . '/uploads/' . $safe_name;

        if (!move_uploaded_file($_FILES['userdata']['tmp_name'], $file_up)) {
            copy($_FILES['userdata']['tmp_name'], $file_up);
        }

        $main = '開始匯入 ' . htmlspecialchars($orig_name, ENT_QUOTES, 'UTF-8') . '<br>';

        if ('XML' === $ext) {
            import_xml($file_up);
        } elseif ('XLSX' === $ext) {
            import_excel($file_up, 2007);
        }

        if (is_file($file_up)) {
            @unlink($file_up);
        }

        // 把整資料庫中的資料匯整成記錄
        do_statistics();
    }

    return $main;
}

// 要降轉的學生，傳出 身份證 => 降昇、指定班
function stud_dn_list()
{
    global $xoopsModuleConfig;

    $stud_dn_list = [];
    $stud_dn      = (string) ($xoopsModuleConfig['es_stud_stud_dn'] ?? '');
    if ('' === trim($stud_dn)) {
        return $stud_dn_list;
    }

    $lines = preg_split('/\r?\n/', $stud_dn);
    foreach ($lines as $line) {
        $line = trim($line);
        if ('' === $line) {
            continue;
        }
        $parts = explode('-', $line);
        if (count($parts) >= 3 && '' !== trim($parts[0])) {
            $stud_dn_list[trim($parts[0])] = strtoupper(trim($parts[2]));
        }
    }

    return $stud_dn_list;
}

// xml 格式
function import_xml($file_up)
{
    global $xoopsDB, $c_year, $message, $xoopsModuleConfig;

    $emp_stud_id_set = (int) ($xoopsModuleConfig['es_stud_sit_id'] ?? 35);
    $deny_personid   = !empty($xoopsModuleConfig['es_stud_deny_personid']);
    $dn_list         = stud_dn_list();

    // 清空資料庫中學生資料
    $sql = 'TRUNCATE TABLE ' . $xoopsDB->prefix('e_student');
    $xoopsDB->queryF($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());

    // 讀入 XML 檔案
    $xmlDoc = new DOMDocument();
    if (!$xmlDoc->load($file_up) || !$xmlDoc->documentElement) {
        $message .= 'XML 檔案解析失敗，請確認檔案格式。<br />';
        return;
    }
    $x = $xmlDoc->documentElement;

    foreach ($x->childNodes as $y) {
        if ('#text' === $y->nodeName) {
            continue;
        }

        $user = [
            '身份證字號'           => '',
            '姓名'                 => '',
            '性別'                 => '',
            '入學年'               => 0,
            '班級'                 => 0,
            '父親姓名'             => '',
            '監護人'               => '',
            '座號'                 => 0,
            '生日_x0028_西元_x0029_' => '',
            '代號'                 => '',
        ];

        foreach ($y->childNodes as $item) {
            if ('#text' !== $item->nodeName) {
                $user[$item->nodeName] = trim((string) $item->nodeValue);
            }
        }

        $stud_person_id = $user['身份證字號'];
        $stud_name      = $user['姓名'];
        $stud_sex       = $user['性別'];
        $stud_year      = $c_year + 1 - (int) $user['入學年'];
        $stud_class     = (int) $user['班級'];
        $stud_class_id  = sprintf('%03d', $stud_year * 100 + $stud_class);
        $stud_father    = $user['父親姓名'];
        $stud_dom       = ('' !== $user['監護人']) ? $user['監護人'] : $stud_father;
        $stud_sit       = (int) $user['座號'];
        $stud_birthday  = $user['生日_x0028_西元_x0029_'];
        $stud_tn_id     = $user['代號'];

        if (0 === $stud_sit) {
            $stud_sit = $emp_stud_id_set;
            $message .= htmlspecialchars("{$stud_class_id} {$stud_name}，座號指定為 {$emp_stud_id_set} 號 ({$stud_person_id})", ENT_QUOTES, 'UTF-8') . '<br />';
        }

        if (0 === (int) $stud_tn_id) {
            $message .= htmlspecialchars("{$stud_class_id} {$stud_name}，沒有指定代號(學號)資料", ENT_QUOTES, 'UTF-8') . '<br />';
        }

        if (0 === (int) $user['入學年']) {
            $stud_year     = 1;
            $stud_class_id = sprintf('%03d', $stud_year * 100 + $stud_class);
            $message      .= htmlspecialchars("{$stud_class_id} {$stud_name} 未設定入學年(尚未指定學號所致?) ({$stud_person_id})", ENT_QUOTES, 'UTF-8') . '<br />';
        }

        // 昇降年度、指定班
        if ('' !== $stud_person_id && isset($dn_list[$stud_person_id])) {
            $rule = $dn_list[$stud_person_id];
            if ('D' === substr($rule, 0, 1)) {
                $stud_year -= (int) substr($rule, 1, 1);
            } elseif ('A' === substr($rule, 0, 1)) {
                $stud_year += (int) substr($rule, 1, 1);
            }
            $stud_class_id = sprintf('%03d', $stud_year * 100 + $stud_class);
            if (is_numeric($rule)) {
                $stud_class_id = sprintf('%03d', (int) $rule);
            }
            $message .= htmlspecialchars("{$stud_name}，指定為 {$stud_class_id} 班 ({$stud_person_id})", ENT_QUOTES, 'UTF-8') . '<br />';
        }

        $tn_sql   = $xoopsDB->escape($stud_tn_id);
        $name_sql = $xoopsDB->escape($stud_name);
        $pid_sql  = $xoopsDB->escape($stud_person_id);
        $bday_sql = $xoopsDB->escape($stud_birthday);
        $cid_sql  = $xoopsDB->escape($stud_class_id);
        $dom_sql  = $xoopsDB->escape($stud_dom);
        $sex_sql  = $xoopsDB->escape($stud_sex);

        if ($deny_personid) {
            $sql = 'INSERT INTO ' . $xoopsDB->prefix('e_student')
                . " (`id`, `stud_id`, `name`, `person_id`, `birthday`, `class_id`, `class_sit_num`, `parent`, `chk_date`, `tn_id`, `sex`) "
                . "VALUES (0, '{$tn_sql}', '{$name_sql}', '', null, '{$cid_sql}', '{$stud_sit}', '{$dom_sql}', now(), '{$tn_sql}', '{$sex_sql}')";
        } else {
            $sql = 'INSERT INTO ' . $xoopsDB->prefix('e_student')
                . " (`id`, `stud_id`, `name`, `person_id`, `birthday`, `class_id`, `class_sit_num`, `parent`, `chk_date`, `tn_id`, `sex`) "
                . "VALUES (0, '{$tn_sql}', '{$name_sql}', '{$pid_sql}', '{$bday_sql}', '{$cid_sql}', '{$stud_sit}', '{$dom_sql}', now(), '{$tn_sql}', '{$sex_sql}')";
        }

        if (!$xoopsDB->queryF($sql)) {
            $message .= htmlspecialchars('寫入失敗：' . $xoopsDB->error(), ENT_QUOTES, 'UTF-8') . '<br />';
        }
    }
}

// excel 格式
function import_excel($file_up, $ver = 2007)
{
    global $xoopsDB, $c_year, $message, $xoopsModuleConfig;

    $deny_personid = !empty($xoopsModuleConfig['es_stud_deny_personid']);
    $dn_list       = stud_dn_list();

    // 清空資料庫中學生資料
    $sql = 'TRUNCATE TABLE ' . $xoopsDB->prefix('e_student');
    $xoopsDB->queryF($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());

    $reader     = PHPExcel_IOFactory::createReader('Excel2007');
    $PHPExcel   = $reader->load($file_up);
    $sheet      = $PHPExcel->getSheet(0);
    $maxCell    = $PHPExcel->getActiveSheet()->getHighestRowAndColumn();
    $highestRow = (int) $maxCell['row'];

    for ($row = 2; $row <= $highestRow; $row++) {
        $v = [];
        for ($col = 0; $col <= 15; $col++) {
            if (6 === $col) {
                $raw_date = $sheet->getCellByColumnAndRow($col, $row)->getValue();
                $val      = is_numeric($raw_date)
                    ? PHPExcel_Shared_Date::ExcelToPHPObject($raw_date)->format('Y-m-d')
                    : (string) $raw_date;
            } else {
                $val = (string) $sheet->getCellByColumnAndRow($col, $row)->getCalculatedValue();
            }
            $v[$col] = trim($val);
        }

        if ('' === ($v[1] ?? '')) {
            continue;
        }

        $stud_person_id = $v[0];
        $stud_name      = $v[1];
        $stud_year      = (int) $c_year + 1 - (int) $v[3];
        $class_id       = sprintf('%03d', $stud_year * 100 + (int) $v[4]);

        if (0 === (int) $v[3]) {
            $stud_year = 1;
            $class_id  = sprintf('%03d', $stud_year * 100 + (int) $v[4]);
            $message  .= htmlspecialchars("{$class_id} {$v[1]} 未設定入學年 ({$v[0]})", ENT_QUOTES, 'UTF-8') . '<br />';
        }

        if (0 === (int) $v[15]) {
            $message .= htmlspecialchars("{$class_id} {$v[1]}，沒有指定代號(學號)資料", ENT_QUOTES, 'UTF-8') . '<br />';
        }

        // 昇降年度、指定班
        if ('' !== $stud_person_id && isset($dn_list[$stud_person_id])) {
            $rule = $dn_list[$stud_person_id];
            if ('D' === substr($rule, 0, 1)) {
                $stud_year -= (int) substr($rule, 1, 1);
            } elseif ('A' === substr($rule, 0, 1)) {
                $stud_year += (int) substr($rule, 1, 1);
            }
            $class_id = sprintf('%03d', $stud_year * 100 + (int) $v[4]);
            if (is_numeric($rule)) {
                $class_id = sprintf('%03d', (int) $rule);
            }
            $message .= htmlspecialchars("{$stud_name}，指定為 {$class_id} 班 ({$stud_person_id})", ENT_QUOTES, 'UTF-8') . '<br />';
        }

        $tn_sql   = $xoopsDB->escape($v[15]);
        $name_sql = $xoopsDB->escape($v[1]);
        $pid_sql  = $xoopsDB->escape($v[0]);
        $bday_sql = $xoopsDB->escape($v[6]);
        $cid_sql  = $xoopsDB->escape($class_id);
        $sit_sql  = (int) $v[5];
        $par_sql  = $xoopsDB->escape($v[10]);
        $sex_sql  = $xoopsDB->escape($v[2]);

        if ($deny_personid) {
            $sql = 'INSERT INTO ' . $xoopsDB->prefix('e_student')
                . " (`id`, `stud_id`, `name`, `person_id`, `birthday`, `class_id`, `class_sit_num`, `parent`, `chk_date`, `tn_id`, `sex`) "
                . "VALUES (0, '{$tn_sql}', '{$name_sql}', '', null, '{$cid_sql}', '{$sit_sql}', '{$par_sql}', now(), '{$tn_sql}', '{$sex_sql}')";
        } else {
            $sql = 'INSERT INTO ' . $xoopsDB->prefix('e_student')
                . " (`id`, `stud_id`, `name`, `person_id`, `birthday`, `class_id`, `class_sit_num`, `parent`, `chk_date`, `tn_id`, `sex`) "
                . "VALUES (0, '{$tn_sql}', '{$name_sql}', '{$pid_sql}', '{$bday_sql}', '{$cid_sql}', '{$sit_sql}', '{$par_sql}', now(), '{$tn_sql}', '{$sex_sql}')";
        }

        if (!$xoopsDB->queryF($sql)) {
            $message .= htmlspecialchars('寫入失敗：' . $xoopsDB->error(), ENT_QUOTES, 'UTF-8') . '<br />';
        }
    }
}

/*-----------執行動作判斷區----------*/
$op   = Request::getString('op', '');
$main = '';

switch ($op) {
    case 'import':
        $main = import_stud();
        break;

    case 'UpDnListSet':
        $main = udList_set();
        break;
}

// 取得目前學生總人數
$sql       = 'SELECT count(*) as students FROM ' . $xoopsDB->prefix('e_student');
$result    = $xoopsDB->query($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());
$data_list = $xoopsDB->fetchArray($result) ?: ['students' => 0];

// 取得人數統計記錄
$recdata = [];
$sql     = 'SELECT id, rec_time FROM ' . $xoopsDB->prefix('es_log') . " WHERE module = 'e_stud_import' ORDER BY rec_time DESC";
$result  = $xoopsDB->query($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());
while ($row = $xoopsDB->fetchArray($result)) {
    $recdata[] = $row;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('data_list', $data_list);
$xoopsTpl->assign('recdata', $recdata);
$xoopsTpl->assign('c_year', $c_year);
$xoopsTpl->assign('message', $message);
$xoopsTpl->assign('import_main', $main);
$xoopsTpl->assign('es_stud_stud_dn', (string) ($xoopsModuleConfig['es_stud_stud_dn'] ?? ''));

include_once __DIR__ . '/footer.php';
