<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'e_s_adm_teacher.tpl';
include_once __DIR__ . '/header.php';
include_once dirname(__DIR__) . '/function.php';

if ('POST' === Request::getMethod()) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, 'Token 驗證失敗，請重新操作！');
    }

    // 設定班名 ------------------------------------------------------------
    if ('' !== Request::getString('act_class_set', '', 'POST')) {
        $myts          = \MyTextSanitizer::getInstance();
        $classname_set = $myts->htmlspecialchars($xoopsDB->escape(trim(Request::getString('class_name_set', '', 'POST'))));

        $sql = 'DELETE FROM ' . $xoopsDB->prefix('es_log') . " WHERE module = 'es_classname'";
        if (!$xoopsDB->queryF($sql)) {
            redirect_header($_SERVER['PHP_SELF'], 3, '更新班名設定失敗，請稍後再試。');
        }

        if ('' !== $classname_set) {
            $sql = 'INSERT INTO ' . $xoopsDB->prefix('es_log') . " (id, module, message, rec_time) VALUES (0, 'es_classname', '{$classname_set}', now())";
            if (!$xoopsDB->queryF($sql)) {
                redirect_header($_SERVER['PHP_SELF'], 3, '寫入班名設定失敗，請稍後再試。');
            }
            $ES_ClassName     = preg_split('/[,\s]+/', $classname_set);
            $ES_classname_set = $classname_set;
        } else {
            $ES_ClassName     = [];
            $ES_classname_set = '';
        }
    }

    // 清除全部級任 ------------------------------------------------------------
    if ('' !== Request::getString('act_clear', '', 'POST')) {
        $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET class_id = ''";
        if (!$xoopsDB->queryF($sql)) {
            redirect_header($_SERVER['PHP_SELF'], 3, '清除級任設定失敗，請稍後再試。');
        }

        $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET staff = '' WHERE (staff LIKE '%級任%') OR (staff LIKE '%學年主任%')";
        if (!$xoopsDB->queryF($sql)) {
            redirect_header($_SERVER['PHP_SELF'], 3, '清除級任職稱失敗，請稍後再試。');
        }
    }

    // 135 級任升級 ------------------------------------------------------------
    if ('' !== Request::getString('act_up', '', 'POST')) {
        // 清除 246
        $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET staff = '' WHERE (SUBSTR(class_id, 1, 1) IN (2, 4, 6)) AND ((staff LIKE '%級任%') OR (staff LIKE '%學年主任%'))";
        if (!$xoopsDB->queryF($sql)) {
            redirect_header($_SERVER['PHP_SELF'], 3, '級任升級作業失敗，請稍後再試。');
        }

        $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET `class_id` = '' WHERE SUBSTR(class_id, 1, 1) IN (2, 4, 6)";
        if (!$xoopsDB->queryF($sql)) {
            redirect_header($_SERVER['PHP_SELF'], 3, '級任升級作業失敗，請稍後再試。');
        }

        // 升級 135
        $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . ' SET `class_id` = CONCAT((SUBSTR(class_id, 1, 1) + 1), SUBSTR(class_id, 2, 2)) WHERE SUBSTR(class_id, 1, 1) IN (1, 3, 5)';
        if (!$xoopsDB->queryF($sql)) {
            redirect_header($_SERVER['PHP_SELF'], 3, '級任升級作業失敗，請稍後再試。');
        }
    }
}

/*-----------function區--------------*/
$data = [];

// 校內教師群組代號
$teach_group_id  = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
$teacher         = get_teacher_list($teach_group_id);
$data['teacher'] = $teacher;

// 找級任教師代號
$staff                    = get_staff_list();
$data['staff_teacher_id'] = $staff['class_tid'];

// 取得班級列表
$class_list   = [];
$g_class_list = [];
$sql          = 'SELECT class_id FROM ' . $xoopsDB->prefix('e_student') . ' GROUP BY class_id ORDER BY class_id';
$result       = $xoopsDB->query($sql);
if ($result) {
    while ($data_row = $xoopsDB->fetchArray($result)) {
        $cid                    = $data_row['class_id'];
        $class_list[$cid]       = $cid;
        $g                      = substr((string) $cid, 0, 1);
        $g_class_list[$g][$cid] = $cid;
    }
}
$data['class_list']   = $class_list;
$data['g_class_list'] = $g_class_list;
$data['class_list_c'] = es_class_name_list_c();

// 取得已指定的級任代號
$class_set     = [];
$class_teach   = [];
$teacher_class = [];
$sql           = 'SELECT * FROM ' . $xoopsDB->prefix('e_classteacher') . ' ORDER BY class_id';
$result        = $xoopsDB->query($sql);
if ($result) {
    while ($data_row = $xoopsDB->fetchArray($result)) {
        $cid = (string) ($data_row['class_id'] ?? '');
        $uid = (int) ($data_row['uid'] ?? 0);
        if ('' !== $cid && $uid > 0) {
            $class_set[$cid]     = $uid;
            $class_teach[$cid]   = $teacher[$uid]['name'] ?? '';
            $teacher_class[$uid] = $cid;
        }
    }
}
$data['class_set']     = $class_set;
$data['class_teach']   = $class_teach;
$data['teacher_class'] = $teacher_class;

/*-----------秀出結果區--------------*/
Utility::get_jquery(true);
$xoopsTpl->assign('data', $data);
$xoopsTpl->assign('ES_classname_set', $ES_classname_set);

include_once __DIR__ . '/footer.php';
