<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-10-16
// $Id:$
// ------------------------------------------------------------------------- //

//global $xoopsDB, $ES_classname_set, $ES_ClassName;

if (!isset($xoopsDB) || !is_object($xoopsDB)) {
    $xoopsDB = $GLOBALS['xoopsDB'] ?? null;
}

$ES_classname_set = '';
$ES_ClassName     = [];

// 取得自訂班級名稱設定
if ($xoopsDB) {
    $sql    = 'SELECT id, rec_time, message FROM ' . $xoopsDB->prefix('es_log') . " WHERE module = 'es_classname' ORDER BY rec_time DESC LIMIT 0, 1";
    $result = $xoopsDB->query($sql);
    if ($result) {
        while ($row = $xoopsDB->fetchArray($result)) {
            $ES_classname_set = (string) ($row['message'] ?? '');
        }
    }
    if ('' !== trim($ES_classname_set)) {
        $ES_ClassName = preg_split('/[,\s]+/', trim($ES_classname_set));
    }
}

// 取得班級使用名稱
function es_class_name_c($class_id, $mode = 'short')
{
    global $ES_ClassName;
    $grade = [1 => '一', 2 => '二', 3 => '三', 4 => '四', 5 => '五', 6 => '六', 7 => '七', 8 => '八', 9 => '九'];

    $class_id = (string) $class_id;
    if (!empty($ES_ClassName)) {
        $class_order = (int) substr($class_id, -2) - 1;
        $grade_key   = substr($class_id, 0, 1);
        $g           = $grade[$grade_key] ?? $grade_key;
        $c           = (!empty($ES_ClassName[$class_order])) ? $ES_ClassName[$class_order] : substr($class_id, -2);

        if ('short' === $mode) {
            $class_name = $g . $c;
        } else {
            $class_name = $g . '年' . $c . '班';
        }
    } else {
        $class_name = $class_id;
    }

    return $class_name;
}

function es_class_name_list_c($mode = 'short')
{
    global $xoopsDB;
    $class_list = [];

    // 取得班級列表
    $sql    = 'SELECT class_id FROM ' . $xoopsDB->prefix('e_student') . ' GROUP BY class_id ORDER BY class_id';
    $result = $xoopsDB->query($sql);
    if ($result) {
        while ($data_row = $xoopsDB->fetchArray($result)) {
            $class_list[$data_row['class_id']] = es_class_name_c($data_row['class_id'], $mode);
        }
    }

    return $class_list;
}

function es_get_class_teacher_list()
{
    // 取得全部級任名冊
    global $xoopsDB;
    $class_id = [];
    $sql      = 'SELECT t.uid, t.class_id, u.name FROM ' . $xoopsDB->prefix('e_classteacher') . ' t, ' . $xoopsDB->prefix('users') . " u WHERE t.uid = u.uid AND t.class_id <> ''";

    $result = $xoopsDB->query($sql);
    if ($result) {
        while ($data_row = $xoopsDB->fetchArray($result)) {
            $class_id[$data_row['class_id']] = $data_row['name'];
        }
    }

    return $class_id;
}
