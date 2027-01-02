<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //

use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'e_s_adm_group.tpl';
include_once __DIR__ . '/header.php';
include_once dirname(__DIR__) . '/function.php';

/*-----------function區--------------*/
$data = [];

// 取得職稱陣列
$staff                   = get_staff_list();
$data['staff']           = $staff['id'];
$data['staff_job2id']    = $staff['job'];
$data['staff_class_id']  = $staff['class_tid'];
$data['staff_sect_id']   = $staff['sect_tid'];

// 校內教師群組代號
$teach_group_id       = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
$data['teacher_list'] = get_teacher_list($teach_group_id);

// 取得 group 名稱及代號
$teach_group_list         = (array) ($xoopsModuleConfig['es_studs_group_list'] ?? []);
$data['group_list']       = get_group_list($teach_group_list);
$data['group_users_list'] = get_group_users_list($teach_group_list);

$user_staff_id  = [];
$user_staff_job = [];
$staff_user_id  = [];

foreach ($data['teacher_list'] as $uid => $user) {
    $staff_raw = (string) ($user['staff'] ?? '');
    if ('' !== $staff_raw && false !== strpos($staff_raw, '-')) {
        $job_arr              = explode('-', $staff_raw, 2);
        $user_staff_id[$uid]  = trim((string) ($job_arr[0] ?? ''));
        $user_staff_job[$uid] = trim((string) ($job_arr[1] ?? ''));
        if (strlen($user_staff_id[$uid]) >= 4 && '1' === substr($user_staff_id[$uid], 3, 1)) {
            $staff_user_id[$user_staff_id[$uid]] = $uid;
        }
    }
}

$data['user_staff_id']  = $user_staff_id;
$data['user_staff_job'] = $user_staff_job;
$data['staff_user_id']  = $staff_user_id;

/*-----------秀出結果區--------------*/
Utility::get_jquery(true);
$xoopsTpl->assign('data', $data);

include_once __DIR__ . '/footer.php';
