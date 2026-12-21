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
$xoopsOption['template_main'] = 'e_stud_lists.tpl';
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

/*-----------資料取得--------------*/
$data = [
    'class_name_list_c' => es_class_name_list_c('long'),
    'select_class_id'   => '',
    'list'              => [],
];

$default_class_id = !empty($data['class_name_list_c']) ? (string) array_key_first($data['class_name_list_c']) : '101';
$posted_class_id  = trim(Request::getString('class_id', '', 'POST'));
$class_id         = ('' !== $posted_class_id && preg_match('/^[A-Za-z0-9]+$/', $posted_class_id)) ? $posted_class_id : $default_class_id;

if ('' !== $class_id) {
    $data['select_class_id'] = $class_id;
    $class_id_sql            = $xoopsDB->escape($class_id);
    $sql                     = 'SELECT class_id, class_sit_num, name FROM ' . $xoopsDB->prefix('e_student')
        . " WHERE class_id = '{$class_id_sql}' ORDER BY class_id, class_sit_num";
    $result = $xoopsDB->query($sql);
    if ($result) {
        while ($stud = $xoopsDB->fetchArray($result)) {
            $data['list'][] = $stud;
        }
    }
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu));
$xoopsTpl->assign('data', $data);

include_once XOOPS_ROOT_PATH . '/footer.php';
