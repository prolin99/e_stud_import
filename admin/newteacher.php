<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'e_s_adm_new.tpl';
include_once __DIR__ . '/header.php';
include_once dirname(__DIR__) . '/function.php';

/*-----------function區--------------*/
$teach_group_id = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
$email_show     = (int) ($xoopsModuleConfig['es_email_show'] ?? 0);
$in_school      = false;

if ($xoopsUser && $teach_group_id > 0 && in_array($teach_group_id, array_map('intval', (array) $xoopsUser->groups()), true)) {
    $in_school = true;
}

$data                      = [];
$data['teacher']           = get_teacher_list($teach_group_id, 1, $email_show, $in_school, 'new');
$data['class_name_list_c'] = es_class_name_list_c('long');

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('data', $data);

include_once __DIR__ . '/footer.php';
