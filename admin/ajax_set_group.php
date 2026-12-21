<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-04-20
// $Id:$
// 使用 e_classteacher 資料表 staff 欄位 來記錄職稱 例：360002-級任教師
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

$uid      = Request::getInt('uid', 0, 'POST');
$group_id = Request::getInt('group_id', 0, 'POST');
$raw_id   = Request::getString('id', '', 'POST');
$do       = Request::getString('do', '', 'POST');

// 向下相容舊格式 tea_<uid>_<name>_group_<gid>
if (($uid <= 0 || $group_id <= 0) && '' !== $raw_id) {
    if (preg_match('/^tea_(\d+)_.*_group_(\d+)$/u', $raw_id, $m)) {
        $uid      = (int) $m[1];
        $group_id = (int) $m[2];
    }
}

$allowed_groups = array_map('intval', (array) ($xoopsModuleConfig['es_studs_group_list'] ?? []));
if (
    $uid <= 0
    || $group_id <= XOOPS_GROUP_ANONYMOUS
    || (!empty($allowed_groups) && !in_array($group_id, $allowed_groups, true))
    || !in_array($do, ['add', 'del'], true)
) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => '參數錯誤或不允許操作的群組'], JSON_UNESCAPED_UNICODE);
    exit;
}

user_in_group($uid, $group_id, $do);

echo json_encode([
    'status'   => 'ok',
    'uid'      => $uid,
    'group_id' => $group_id,
    'do'       => $do,
    'message'  => ('del' === $do) ? '已從群組移除成員' : '已加入群組',
], JSON_UNESCAPED_UNICODE);
