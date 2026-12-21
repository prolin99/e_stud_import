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

$current_mode = Request::getInt('mode', 0, 'POST');
$next_mode    = $current_mode ? 0 : 1;

if ($next_mode === 1) {
    $gid        = XOOPS_GROUP_USERS; // 註冊者
    $btn_class  = 'btn btn-warning btn-sm';
    $btn_label  = '全部註冊人員（切換為校內人員）';
    $list_title = '教師列表（全部註冊人員）';
} else {
    $gid        = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0); // 校內人員
    $btn_class  = 'btn btn-primary btn-sm';
    $btn_label  = '校內人員（切換為全部註冊人員）';
    $list_title = '教師列表（校內人員）';
}

$teacher_list = get_teacher_list($gid);
$items_html   = '';

foreach ($teacher_list as $uid => $teacher) {
    $uid_int    = (int) $uid;
    $name_esc   = htmlspecialchars((string) ($teacher['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $uname_esc  = htmlspecialchars((string) ($teacher['uname'] ?? ''), ENT_QUOTES, 'UTF-8');
    $title_esc  = htmlspecialchars("{$teacher['name']} ({$teacher['uname']})", ENT_QUOTES, 'UTF-8');
    $staff_raw  = trim((string) ($teacher['staff'] ?? ''));

    if ('' !== $staff_raw) {
        $parts   = explode('-', $staff_raw, 2);
        $sid_esc = htmlspecialchars(trim((string) ($parts[0] ?? '')), ENT_QUOTES, 'UTF-8');
        $job_esc = htmlspecialchars(trim((string) ($parts[1] ?? '')), ENT_QUOTES, 'UTF-8');
        $items_html .= "<div class=\"mod-chip-item\">"
            . "<button type=\"button\" id=\"tea_{$uid_int}\" class=\"mod-chip mod-chip-assigned\" title=\"{$title_esc} — 點擊可變更職稱\" data-name=\"{$name_esc}\" data-uid=\"{$uid_int}\" data-staff-id=\"{$sid_esc}\" aria-pressed=\"false\">{$name_esc}_{$job_esc}</button>"
            . "<button type=\"button\" id=\"i_{$uid_int}\" class=\"btn btn-sm btn-danger mod-chip-del del\" data-ref=\"sta_{$sid_esc}:tea_{$uid_int}\" aria-label=\"移除 {$name_esc} 的職稱 {$job_esc}\" title=\"移除職稱\"><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></button>"
            . "</div>\n";
    } else {
        $items_html .= "<div class=\"mod-chip-item\">"
            . "<button type=\"button\" id=\"tea_{$uid_int}\" class=\"mod-chip mod-chip-available\" title=\"{$title_esc}\" data-name=\"{$name_esc}\" data-uid=\"{$uid_int}\" data-staff-id=\"\" aria-pressed=\"false\">{$name_esc}</button>"
            . "<button type=\"button\" id=\"i_{$uid_int}\" class=\"btn btn-sm btn-danger mod-chip-del del d-none\" data-ref=\"\" aria-label=\"移除 {$name_esc} 的職稱\" title=\"移除職稱\"><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></button>"
            . "</div>\n";
    }
}

$html = "<div class=\"mod-section-head\">"
    . "<h2 class=\"mod-section-title\">{$list_title}</h2>"
    . "<button type=\"button\" id=\"show_register\" class=\"{$btn_class}\" data-mode=\"{$next_mode}\"><i class=\"fa fa-exchange\" aria-hidden=\"true\"></i> {$btn_label}</button>"
    . "</div>"
    . "<div class=\"mod-chip-grid\">{$items_html}</div>";

echo json_encode([
    'status' => 'ok',
    'mode'   => $next_mode,
    'count'  => count($teacher_list),
    'html'   => $html,
], JSON_UNESCAPED_UNICODE);
