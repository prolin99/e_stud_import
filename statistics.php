<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
include_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'e_stat.tpl';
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

// 取得最新統計記錄檔
$sql    = 'SELECT message FROM ' . $xoopsDB->prefix('es_log') . " WHERE module = 'e_stud_import' ORDER BY id DESC LIMIT 0, 1";
$result = $xoopsDB->query($sql);
$row    = $result ? $xoopsDB->fetchArray($result) : false;
$data   = $row ? (string) ($row['message'] ?? '') : '';

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu));
$xoopsTpl->assign('data', $data);

include_once XOOPS_ROOT_PATH . '/footer.php';
