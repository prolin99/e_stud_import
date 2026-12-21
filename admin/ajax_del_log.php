<?php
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

$id = Request::getInt('id', 0, 'POST');
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => '無效的記錄編號'], JSON_UNESCAPED_UNICODE);
    exit;
}

$sql = 'DELETE FROM ' . $xoopsDB->prefix('es_log') . " WHERE id = {$id} AND module = 'e_stud_import'";
$result = $xoopsDB->queryF($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '刪除記錄失敗，請稍後再試。'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['status' => 'ok', 'id' => $id, 'message' => '已刪除記錄'], JSON_UNESCAPED_UNICODE);
