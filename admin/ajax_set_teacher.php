<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 指定級任
// 製作日期：2014-03-01
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/function.php';

$xoopsLogger->activated = false;
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate');

if ('POST' !== Request::getMethod()) {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$GLOBALS['xoopsSecurity']->check(false)) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Token 驗證失敗，請重新整理頁面後再試。'], JSON_UNESCAPED_UNICODE);
    exit;
}

$uid       = Request::getInt('uid', 0, 'POST');
$class_id  = trim(Request::getString('class_id', '', 'POST'));
$raw_id    = Request::getString('id', '', 'POST');
$staff_cfg = get_staff_list();
$job       = trim((string) ($staff_cfg['class_tid'] ?? ''));

// 向下相容舊格式 tea_<uid>:class_<class_id> 或 box_<uid>:class_<class_id>
if (($uid <= 0 || '' === $class_id) && '' !== $raw_id) {
    $id_array = preg_split('/[_:]/', $raw_id);
    if (count($id_array) >= 4) {
        $uid      = (int) $id_array[1];
        $class_id = trim((string) $id_array[3]);
    }
}

if ($uid <= 0 || '' === $class_id || !preg_match('/^[A-Za-z0-9]+$/', $class_id)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => '參數格式錯誤'], JSON_UNESCAPED_UNICODE);
    exit;
}

$class_id_sql = $xoopsDB->escape($class_id);
$staff_sql    = $xoopsDB->escape($job);

// 清除目前班級原級任設定
if ('' !== $job) {
    $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET staff = '', class_id = '' WHERE TRIM(staff) = '{$staff_sql}' AND class_id = '{$class_id_sql}'";
    if (!$xoopsDB->queryF($sql)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => '更新原級任資料失敗'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET class_id = '' WHERE class_id = '{$class_id_sql}'";
if (!$xoopsDB->queryF($sql)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '清除原班級設定失敗'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 檢查教師是否已在表中
$sql    = 'SELECT uid, staff FROM ' . $xoopsDB->prefix('e_classteacher') . " WHERE uid = {$uid}";
$result = $xoopsDB->queryF($sql);
$row    = $result ? $xoopsDB->fetchArray($result) : false;
$guid   = $row ? (int) $row['uid'] : 0;
$gstaff = $row ? trim((string) $row['staff']) : '';

if ($guid > 0) {
    $set_staff = ('' === $gstaff && '' !== $job) ? ", staff = '{$staff_sql}'" : '';
    $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET class_id = '{$class_id_sql}'{$set_staff} WHERE uid = {$uid}";
} else {
    $sql = 'INSERT INTO ' . $xoopsDB->prefix('e_classteacher') . " (`uid`, `class_id`, `staff`) VALUES ({$uid}, '{$class_id_sql}', '{$staff_sql}')";
}

if (!$xoopsDB->queryF($sql)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '寫入級任設定失敗'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 指定為校內人員
$gid = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);
if ($gid > XOOPS_GROUP_ANONYMOUS) {
    user_in_group($uid, $gid, 'add');
}

echo json_encode([
    'status'   => 'ok',
    'uid'      => $uid,
    'class_id' => $class_id,
    'message'  => '已更新級任設定',
], JSON_UNESCAPED_UNICODE);
