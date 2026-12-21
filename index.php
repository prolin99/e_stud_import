<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-04-20
// $Id:$
// ------------------------------------------------------------------------- //
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
include_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'e_teacherweb.tpl';
include_once XOOPS_ROOT_PATH . '/header.php';

$mod_dir   = $xoopsModule->getVar('dirname');
$mod_css_v = @filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dir}/css/module.css") ?: 1;
$xoTheme->addStylesheet("modules/{$mod_dir}/css/module.css?v={$mod_css_v}");

/*-----------function區--------------*/
// 校內教師群組代號
$teach_group_id = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
$email_show     = (int) ($xoopsModuleConfig['es_email_show'] ?? 0);
$in_school      = false;

// 學校成員時，全部顯示 EMAIL
if ($xoopsUser && $teach_group_id > 0 && in_array($teach_group_id, array_map('intval', (array) $xoopsUser->groups()), true)) {
    $in_school = true;
}

$data = [];
$data['teacher']           = get_teacher_list($teach_group_id, 1, $email_show, $in_school);
$data['class_name_list_c'] = es_class_name_list_c('long');

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu));
$xoopsTpl->assign('data', $data);

include_once XOOPS_ROOT_PATH . '/footer.php';
