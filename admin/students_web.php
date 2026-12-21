<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'e_s_adm_studweb.tpl';
include_once __DIR__ . '/header.php';
include_once dirname(__DIR__) . '/function.php';

/*-----------執行動作判斷區----------*/
$save_msg = '';
if ('POST' === Request::getMethod()) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, 'Token 驗證失敗，請重新操作！');
    }

    // 儲存常用匯出樣式（直接寫入模組設定，保留完整 HTML 語法）
    if ('save_preset_tpl' === Request::getString('op', '', 'POST')) {
        $raw_preset = isset($_POST['preset_tpl']) ? trim((string) $_POST['preset_tpl']) : '';
        $mid        = (int) $xoopsModule->getVar('mid');
        $val_sql    = $xoopsDB->escape($raw_preset);
        $sql        = 'UPDATE ' . $xoopsDB->prefix('config')
            . " SET conf_value = '{$val_sql}' WHERE conf_modid = {$mid} AND conf_name = 'es_studs_exweb'";
        if ($xoopsDB->queryF($sql)) {
            $xoopsModuleConfig['es_studs_exweb'] = $raw_preset;
            $save_msg                            = '已儲存常用匯出樣式設定（完整保留 HTML 語法）。';
        } else {
            redirect_header($_SERVER['PHP_SELF'], 3, '儲存常用匯出樣式失敗，請稍後再試。');
        }
    }
}

$tpl_used      = [];
$tpl_list_show = [];
$raw_exweb     = (string) ($xoopsModuleConfig['es_studs_exweb'] ?? '');
$tpl_list      = preg_split('/[\r\n]+/', $raw_exweb);
foreach ($tpl_list as $v) {
    $v = trim($v);
    if ('' !== $v) {
        $tpl_used[]      = $v;
        $tpl_list_show[] = $v;
    }
}

$data                      = [];
$data['class_name_list_c'] = es_class_name_list_c('long');
$tmp_id                    = !empty($data['class_name_list_c']) ? (string) array_key_first($data['class_name_list_c']) : '';

$patterns = [
    '/__class_id/',
    '/__sitid/',
    '/__name/',
    '/__person_id/',
    '/__birthday/',
    '/__stud_id/',
    '/__parent/',
    '/__sex/',
    '/__00sitid/',
    '/__00name/',
    '/__00paren/',
];

$posted_class_id         = trim(Request::getString('class_id', '', 'POST'));
$data['select_class_id'] = ('' !== $posted_class_id && preg_match('/^[A-Za-z0-9]+$/', $posted_class_id)) ? $posted_class_id : $tmp_id;

// 個人樣版需完整保留管理員輸入的 HTML 網頁語法（不用 Request::getString 避免濾除標籤）
$posted_tpl = isset($_POST['tpl']) ? (string) $_POST['tpl'] : '';
$tpl_str    = ('' !== trim($posted_tpl)) ? $posted_tpl : ($tpl_used[0] ?? '');
$notable    = ('' !== Request::getString('notable', '', 'POST'));

$sexstr       = [1 => '男', 2 => '女'];
$table_html   = [];
$notable_html = [];

if ('' !== $data['select_class_id']) {
    $c_id_sql = $xoopsDB->escape($data['select_class_id']);
    $sql      = 'SELECT * FROM ' . $xoopsDB->prefix('e_student') . " WHERE class_id = '{$c_id_sql}' ORDER BY `class_sit_num`";
    $result   = $xoopsDB->query($sql);

    if ($result) {
        while ($stud = $xoopsDB->fetchArray($result)) {
            $replacements = [
                htmlspecialchars((string) ($stud['class_id'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) ($stud['class_sit_num'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) ($stud['name'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) ($stud['person_id'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) ($stud['birthday'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) ($stud['stud_id'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars((string) ($stud['parent'] ?? ''), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($sexstr[(int) ($stud['sex'] ?? 0)] ?? '', ENT_QUOTES, 'UTF-8'),
                sprintf('%02d', (int) ($stud['class_sit_num'] ?? 0)),
                htmlspecialchars(mb_substr((string) ($stud['name'] ?? ''), 0, 1, 'UTF-8') . '同學', ENT_QUOTES, 'UTF-8'),
                htmlspecialchars(mb_substr((string) ($stud['parent'] ?? ''), 0, 1, 'UTF-8') . '家長', ENT_QUOTES, 'UTF-8'),
            ];

            $begstr         = preg_replace($patterns, $replacements, $tpl_str);
            $table_html[]   = '<td>' . $begstr . '</td>';
            $notable_html[] = $begstr;
        }
    }
}

if ($notable) {
    $main = "\n";
    foreach ($notable_html as $v) {
        $main .= "{$v}\n";
    }
} else {
    $main = "<table class=\"table table-bordered mod-table\">\n<tbody>\n<tr>\n";
    $i    = 0;
    foreach ($table_html as $v) {
        $i++;
        if (0 === ($i % 4)) {
            $main .= "{$v}\n</tr>\n<tr>\n";
        } else {
            $main .= "{$v}\n";
        }
    }
    if (0 !== ($i % 4)) {
        $main .= "</tr>\n";
    }
    $main .= "</tbody>\n</table>\n";
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('data', $data);
$xoopsTpl->assign('sexstr', $sexstr);
$xoopsTpl->assign('main', $main);
$xoopsTpl->assign('tpl_list', $tpl_list_show);
$xoopsTpl->assign('raw_exweb', $raw_exweb);
$xoopsTpl->assign('save_msg', $save_msg);
$xoopsTpl->assign('tpl_str', $tpl_str);
$xoopsTpl->assign('Notable', $notable);

include_once __DIR__ . '/footer.php';
