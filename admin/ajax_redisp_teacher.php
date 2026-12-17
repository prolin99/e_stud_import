<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/function.php';

$xoopsLogger->activated = false;
header('Content-Type: application/json; charset=UTF-8');

$current_mode = Request::getInt('mode', 0);
$next_mode    = $current_mode ? 0 : 1;

if ($next_mode === 1) {
    $gid        = XOOPS_GROUP_USERS; // 註冊者
    $btn_class  = 'btn btn-warning btn-sm';
    $btn_label  = '全部註冊人員（切換）';
    $list_title = '教師列表（全部註冊人員）';
} else {
    $gid        = (int) ($xoopsModuleConfig['es_studs_teacher_group'] ?? 0); // 校內人員
    $btn_class  = 'btn btn-primary btn-sm';
    $btn_label  = '校內人員（切換）';
    $list_title = '教師列表（校內人員）';
}

$teacher_list = get_teacher_list($gid);
$items_html   = '';

foreach ($teacher_list as $uid => $teacher) {
    $uid_int   = (int) $uid;
    $name_esc  = htmlspecialchars((string) ($teacher['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $uname_esc = htmlspecialchars((string) ($teacher['uname'] ?? ''), ENT_QUOTES, 'UTF-8');
    $title_esc = htmlspecialchars("{$teacher['name']} ({$teacher['uname']})", ENT_QUOTES, 'UTF-8');
    $hidden    = !empty($teacher['class_id']) ? ' d-none' : '';

    $items_html .= "<button type=\"button\" class=\"mod-chip mod-chip-available tea{$hidden}\" id=\"tea_{$uid_int}\" data-ref=\"teacher_{$uid_int}_{$name_esc}\" data-uid=\"{$uid_int}\" data-name=\"{$name_esc}\" title=\"{$title_esc}\" aria-pressed=\"false\">{$name_esc}</button>\n";
}

$html = "<div class=\"mod-section-head\">"
    . "<h2 class=\"mod-section-title\">{$list_title}</h2>"
    . "</div>"
    . "<p class=\"mod-meta-muted mb-2\">請先點選教師，再點選左側班級進行指定。</p>"
    . "<div class=\"mod-chip-grid mb-3\">{$items_html}</div>"
    . "<div><button type=\"button\" id=\"show_register\" class=\"{$btn_class}\" data-mode=\"{$next_mode}\"><i class=\"fa fa-exchange\" aria-hidden=\"true\"></i> {$btn_label}</button></div>";

echo json_encode([
    'status' => 'ok',
    'mode'   => $next_mode,
    'count'  => count($teacher_list),
    'html'   => $html,
], JSON_UNESCAPED_UNICODE);
