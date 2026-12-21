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
$staff_id = trim(Request::getString('staff_id', '', 'POST'));
$raw_id   = Request::getString('id', '', 'POST');
$job      = trim(Request::getString('job', '', 'POST'));
$do       = Request::getString('do', 'set', 'POST');

// 向下相容舊格式 sta_<staff_id>:tea_<uid>
if (($uid <= 0 || '' === $staff_id) && '' !== $raw_id) {
    $id_array = preg_split('/[_:]/', $raw_id);
    if (count($id_array) >= 4) {
        $staff_id = trim((string) $id_array[1]);
        $uid      = (int) $id_array[3];
    }
}

if ($uid <= 0 || '' === $staff_id || !preg_match('/^[A-Za-z0-9]+$/', $staff_id) || !in_array($do, ['set', 'del'], true)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => '參數格式錯誤'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 由後端偏好設定白名單驗證職稱代號並取得職稱名稱，避免前端偽造
$staff_cfg = get_staff_list();
$staff_map = $staff_cfg['id'] ?? [];
if ('set' === $do) {
    if (!isset($staff_map[$staff_id])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => '無效的職稱代號'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $job = (string) $staff_map[$staff_id];
}

$staff_sql      = $xoopsDB->escape($staff_id . '-' . $job);
$teach_group_id = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0);

if ('del' === $do) {
    // 移除職稱
    $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET staff = '' WHERE uid = {$uid}";
    if (!$xoopsDB->queryF($sql)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => '移除職稱失敗'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ('990000' === $staff_id && $teach_group_id > XOOPS_GROUP_ANONYMOUS) {
        // 把離職條件去除，再加回校內群組中
        user_in_group($uid, $teach_group_id, 'add');
    }
} else {
    // 指定職稱
    if ('990000' === $staff_id) {
        // 離職人員，無職稱，去群組
        $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET staff = '' WHERE uid = {$uid}";
        if (!$xoopsDB->queryF($sql)) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => '更新離職人員資料失敗'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        // 把全部群組移除，只留註冊者
        user_in_group($uid, $teach_group_id, 'delall');
    } else {
        // 檢查是否已在表中，並取得舊職稱以便同步群組
        $sql          = 'SELECT uid, staff FROM ' . $xoopsDB->prefix('e_classteacher') . " WHERE uid = {$uid}";
        $result       = $xoopsDB->queryF($sql);
        $row          = $result ? $xoopsDB->fetchArray($result) : false;
        $guid         = $row ? (int) $row['uid'] : 0;
        $old_staff    = $row ? trim((string) ($row['staff'] ?? '')) : '';
        $old_staff_id = ('' !== $old_staff) ? trim((string) explode('-', $old_staff, 2)[0]) : '';

        if ($guid > 0) {
            $sql = 'UPDATE ' . $xoopsDB->prefix('e_classteacher') . " SET staff = '{$staff_sql}' WHERE uid = {$uid}";
        } else {
            $sql = 'INSERT INTO ' . $xoopsDB->prefix('e_classteacher') . " (`uid`, `class_id`, `staff`) VALUES ({$uid}, '', '{$staff_sql}')";
        }
        if (!$xoopsDB->queryF($sql)) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => '設定職稱失敗'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if ($teach_group_id > XOOPS_GROUP_ANONYMOUS) {
            user_in_group($uid, $teach_group_id, 'add');
        }

        // 若原本已有職稱且對應不同處室群組，先移除舊職稱對應群組
        if ('' !== $old_staff_id && $old_staff_id !== $staff_id) {
            $old_group_set = (int) substr($old_staff_id, 2, 1);
            $new_group_set = (int) substr($staff_id, 2, 1);
            if ($old_group_set > XOOPS_GROUP_ANONYMOUS && $old_group_set !== $new_group_set && $old_group_set !== $teach_group_id) {
                user_in_group($uid, $old_group_set, 'del');
            }
        }
    }
}

// 加入群組設定：第三字為群組代號
$group_set = (int) substr($staff_id, 2, 1);
if ($group_set > XOOPS_GROUP_ANONYMOUS) {
    if ('del' === $do) {
        user_in_group($uid, $group_set, 'del');
    } else {
        user_in_group($uid, $group_set, 'add');
    }
}

echo json_encode([
    'status'   => 'ok',
    'uid'      => $uid,
    'staff_id' => $staff_id,
    'do'       => $do,
    'message'  => ('del' === $do) ? '已移除職稱' : '已設定職稱',
], JSON_UNESCAPED_UNICODE);
