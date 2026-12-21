<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-04-20
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
include_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'e_stud_search.tpl';
include_once XOOPS_ROOT_PATH . '/header.php';

$mod_dir   = $xoopsModule->getVar('dirname');
$mod_css_v = @filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dir}/css/module.css") ?: 1;
$xoTheme->addStylesheet("modules/{$mod_dir}/css/module.css?v={$mod_css_v}");

/*-----------權限檢查--------------*/
if (!$xoopsUser) {
    redirect_header(XOOPS_URL, 3, '需要登入，才能使用！');
}

$teach_group_id = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
if ($teach_group_id <= 0 || !in_array($teach_group_id, array_map('intval', (array) $xoopsUser->groups()), true)) {
    redirect_header(XOOPS_URL, 3, '教職員，才能使用！');
}

/*-----------執行動作判斷區----------*/
$data = [
    'class_name_list_c' => es_class_name_list_c('long'),
    'student'           => [],
    'searched'          => false,
    'query'             => '',
];

$act_search = trim(Request::getString('act_search', '', 'POST'));
$stud_name  = trim(Request::getString('stud_name', '', 'POST'));

if ('search' === $act_search && '' !== $stud_name) {
    $data['searched'] = true;
    $data['query']    = $stud_name;
    $stud_list        = array_slice(preg_split('/[,\r\n\s]+/', $stud_name), 0, 50);
    foreach ($stud_list as $stud_name2) {
        $stud_name2 = trim($stud_name2);
        if ('' !== $stud_name2) {
            $stud_name2_sql = $xoopsDB->escape(addcslashes($stud_name2, '%_\\'));
            $sql            = 'SELECT class_id, class_sit_num, name FROM ' . $xoopsDB->prefix('e_student')
                . " WHERE name LIKE '%{$stud_name2_sql}%' ORDER BY class_id, class_sit_num";
            $result = $xoopsDB->query($sql);
            if ($result) {
                while ($stud = $xoopsDB->fetchArray($result)) {
                    $data['student'][] = $stud;
                }
            }
        }
    }
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu));
$xoopsTpl->assign('data', $data);

include_once XOOPS_ROOT_PATH . '/footer.php';
