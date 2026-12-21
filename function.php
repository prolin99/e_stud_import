<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //

include_once __DIR__ . '/es_comm_function.php';

/********************* 自訂函數 *********************/

// 驗證外部網址僅允許 http / https，防止 javascript: / data: XSS
function es_safe_url($url)
{
    $url = trim((string) $url);
    if ('' === $url) {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        return '';
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

// 防止 Excel / CSV 公式注入 (Formula Injection)
function es_safe_excel_cell($value)
{
    $str = (string) $value;
    if ('' !== $str && preg_match('/^[=+\-@\t\r]/', $str)) {
        return "'" . $str;
    }
    return $str;
}

// 檢查群組權限是否訪客可以查看 (true 代表權限設定是 ok，否則提醒)
function is_safe_chk()
{
    global $xoopsDB, $xoopsModule;
    $mod_id   = (int) $xoopsModule->getVar('mid');
    $mod_name = $xoopsModule->getVar('name', 'n');

    $cc  = 0;
    $sql = 'SELECT count(*) as cc FROM ' . $xoopsDB->prefix('group_permission')
        . " WHERE gperm_itemid = {$mod_id} AND (gperm_groupid = " . XOOPS_GROUP_ANONYMOUS . ' OR gperm_groupid = ' . XOOPS_GROUP_USERS . ')';

    $result = $xoopsDB->query($sql);
    if (!$result) {
        return false;
    }
    while ($date_list = $xoopsDB->fetchArray($result)) {
        $cc = (int) $date_list['cc'];
    }
    if ($cc > 0) {
        redirect_header(XOOPS_URL, 3, $mod_name . '模組，使用權限設定不正確，請把訪客、註冊者權限移除');

        return false;
    }

    return true;
}

// 取得職稱陣列
function get_staff_list()
{
    global $xoopsModuleConfig;
    $staff = [
        'class_tid' => '',
        'sect_tid'  => '',
        'id'        => [],
        'job'       => [],
    ];

    $raw_job    = (string) ($xoopsModuleConfig['es_studs_teacher_job'] ?? '');
    $staff_list = preg_split('/[,\r\n]+/', $raw_job);
    foreach ($staff_list as $v) {
        $v = trim($v);
        if ('' === $v || false === strpos($v, '-')) {
            continue;
        }
        $staff_job = explode('-', $v, 2);
        $sid       = trim($staff_job[0] ?? '');
        $job       = trim($staff_job[1] ?? '');
        if ('' !== $sid && '' !== $job) {
            if ('級任教師' === $job) {
                $staff['class_tid'] = "{$sid}-{$job}";
            }
            if ('科任教師' === $job) {
                $staff['sect_tid'] = "{$sid}-{$job}";
            }
            $staff['id'][$sid]  = $job;
            $staff['job'][$job] = $sid;
        }
    }

    return $staff;
}

// 取得教師名冊：群組代碼、顯示模式 (0: 只取資料, 1: 轉換 EMAIL、職稱)
function get_teacher_list($teach_group_id, $show = 0, $email_show = 0, $in_school = 0, $order_mode = 'staff')
{
    global $xoopsDB;

    $teach_group_id = (int) $teach_group_id;
    $teacher        = [];
    $class_name_c   = es_class_name_list_c('long');

    $sql = 'SELECT u.uid, u.name, u.uname, u.email, u.user_viewemail, u.url, c.staff, g.groupid, c.class_id FROM '
        . $xoopsDB->prefix('groups_users_link') . ' AS g LEFT JOIN ' . $xoopsDB->prefix('users') . ' AS u ON u.uid = g.uid '
        . 'LEFT JOIN ' . $xoopsDB->prefix('e_classteacher') . ' AS c ON u.uid = c.uid '
        . "WHERE g.groupid = {$teach_group_id} GROUP BY u.uid ";

    if ('staff' === $order_mode) {
        $sql .= 'ORDER BY c.staff, c.class_id, u.name';
    } else {
        $sql .= 'ORDER BY u.uid DESC';
    }

    $result = $xoopsDB->query($sql);
    if (!$result) {
        return $teacher;
    }
    while ($row = $xoopsDB->fetchArray($result)) {
        if (empty($row['uid'])) {
            continue;
        }
        $row['email_show']    = '';
        $row['email_account'] = '';
        $row['staff']         = (string) ($row['staff'] ?? '');
        $row['class_id']      = (string) ($row['class_id'] ?? '');
        $row['url']           = es_safe_url($row['url'] ?? '');

        if ($show) {
            if ($email_show || $in_school) {
                if (!empty($row['email']) && (!empty($row['user_viewemail']) || $in_school)) {
                    $row['email_show']    = email_protect($row['email']);
                    $row['email_account'] = (string) strstr($row['email'], '@', true);
                }
            }

            $job_arr      = explode('-', $row['staff'], 2);
            $row['staff'] = trim((string) ($job_arr[1] ?? $job_arr[0] ?? ''));
            if ('' !== $row['class_id'] && isset($class_name_c[$row['class_id']])) {
                $row['staff'] .= ('' !== $row['staff'] ? '-' : '') . $class_name_c[$row['class_id']];
            }
        }

        // 無真名出現帳號
        if ('' === trim((string) ($row['name'] ?? ''))) {
            $row['name'] = (string) ($row['uname'] ?? '');
        }
        $teacher[$row['uid']] = $row;
    }

    return $teacher;
}

// EMAIL 保護（避免直接曝露原始信箱，並維持無障礙可存取）
function email_protect($email)
{
    $email = trim((string) $email);
    if ('' === $email || false === strpos($email, '@')) {
        return '';
    }
    list($user, $domain) = explode('@', $email, 2);
    $user_esc   = htmlspecialchars($user, ENT_QUOTES, 'UTF-8');
    $domain_esc = htmlspecialchars($domain, ENT_QUOTES, 'UTF-8');
    $fallback   = htmlspecialchars($user . ' [at] ' . $domain, ENT_QUOTES, 'UTF-8');

    return '<span class="mod-email-protect" data-u="' . $user_esc . '" data-d="' . $domain_esc . '">'
        . '<noscript>' . $fallback . '</noscript>'
        . '</span>';
}

// 使用者加入(移除)群組
function user_in_group($uid, $gid, $mode = 'add')
{
    global $xoopsDB;
    $uid = (int) $uid;
    $gid = (int) $gid;
    if ($uid <= 0) {
        return;
    }

    if ('add' === $mode) {
        if ($gid <= 0) {
            return;
        }
        $sql    = 'SELECT uid FROM ' . $xoopsDB->prefix('groups_users_link') . " WHERE groupid = {$gid} AND uid = {$uid}";
        $result = $xoopsDB->queryF($sql);
        $row    = $result ? $xoopsDB->fetchArray($result) : false;

        if (!$row || empty($row['uid'])) {
            $sql = 'INSERT INTO ' . $xoopsDB->prefix('groups_users_link') . " (`uid`, `groupid`) VALUES ({$uid}, {$gid})";
            $xoopsDB->queryF($sql);
        }
    } elseif ('delall' === $mode) {
        // 刪除全部群組，只留註冊者 (groupid = 2)
        $sql = 'DELETE FROM ' . $xoopsDB->prefix('groups_users_link') . " WHERE groupid <> 2 AND uid = {$uid}";
        $xoopsDB->queryF($sql);
    } else {
        if ($gid <= 0) {
            return;
        }
        $sql = 'DELETE FROM ' . $xoopsDB->prefix('groups_users_link') . " WHERE groupid = {$gid} AND uid = {$uid}";
        $xoopsDB->queryF($sql);
    }
}

// 在學生資料更新前把學生人數做統計，寫入記錄檔
function do_statistics()
{
    global $xoopsDB;

    $class_name_list_c  = es_class_name_list_c('long');
    $class_teacher_list = es_get_class_teacher_list();

    $grade_array = [];
    $grade_sum   = [];
    $all         = 0;

    // 年級人數統計
    $sql    = 'SELECT SUBSTR(class_id,1,1) as grade, sex, count(*) cc FROM ' . $xoopsDB->prefix('e_student') . ' GROUP BY SUBSTR(class_id,1,1), sex';
    $result = $xoopsDB->queryF($sql);
    if (!$result) {
        return;
    }
    while ($row = $xoopsDB->fetchArray($result)) {
        $grade                       = $row['grade'];
        $sex                         = (int) $row['sex'];
        $cc                          = (int) $row['cc'];
        $grade_array[$grade][$sex]   = $cc;
        $grade_sum[$grade]           = ($grade_sum[$grade] ?? 0) + $cc;
        $all                        += $cc;
    }

    $grade_rows = '';
    foreach ($grade_sum as $y => $sum) {
        $boys        = (int) ($grade_array[$y][1] ?? 0);
        $girls       = (int) ($grade_array[$y][2] ?? 0);
        $y_esc       = htmlspecialchars((string) $y, ENT_QUOTES, 'UTF-8');
        $grade_rows .= "<tr><th scope=\"row\">{$y_esc} 年級</th><td>{$boys}</td><td>{$girls}</td><td>{$sum}</td></tr>\n";
    }
    $grade_table = "<div class=\"mod-table-wrap mb-4\" tabindex=\"0\" role=\"region\" aria-label=\"年級人數統計表\">"
        . "<table class=\"table table-hover mod-table\">"
        . "<caption>年級人數統計（總人數：{$all} 人）</caption>"
        . "<thead><tr><th scope=\"col\">年級</th><th scope=\"col\">男</th><th scope=\"col\">女</th><th scope=\"col\">小計</th></tr></thead>"
        . "<tbody>{$grade_rows}</tbody>"
        . "</table></div>\n";

    // 單月只保留一份
    $thisMonth = date('Y-m') . '-01';
    $sql       = 'DELETE FROM ' . $xoopsDB->prefix('es_log') . " WHERE rec_time >= '{$thisMonth}' AND module = 'e_stud_import'";
    $xoopsDB->queryF($sql);

    $class_array = [];
    $class_sum   = [];

    $sql    = 'SELECT class_id, sex, count(*) cc FROM ' . $xoopsDB->prefix('e_student') . ' GROUP BY class_id, sex ORDER BY class_id, sex';
    $result = $xoopsDB->queryF($sql);
    if (!$result) {
        return;
    }
    while ($row = $xoopsDB->fetchArray($result)) {
        $cid                      = $row['class_id'];
        $sex                      = (int) $row['sex'];
        $cc                       = (int) $row['cc'];
        $class_array[$cid][$sex]  = $cc;
        $class_sum[$cid]          = ($class_sum[$cid] ?? 0) + $cc;
    }

    $i          = 0;
    $class_rows = '';
    foreach ($class_sum as $c => $sum) {
        ++$i;
        $class_label   = htmlspecialchars((string) ($class_name_list_c[$c] ?? $c), ENT_QUOTES, 'UTF-8');
        $teacher_label = htmlspecialchars((string) ($class_teacher_list[$c] ?? ''), ENT_QUOTES, 'UTF-8');
        $boys          = (int) ($class_array[$c][1] ?? 0);
        $girls         = (int) ($class_array[$c][2] ?? 0);
        $class_rows   .= "<tr><th scope=\"row\">{$class_label}</th><td>{$teacher_label}</td><td>{$boys}</td><td>{$girls}</td><td>{$sum}</td></tr>\n";
    }
    $class_table = "<div class=\"mod-table-wrap mb-3\" tabindex=\"0\" role=\"region\" aria-label=\"班級人數統計表\">"
        . "<table class=\"table table-hover mod-table\">"
        . "<caption>班級人數統計（共計 {$i} 班）</caption>"
        . "<thead><tr><th scope=\"col\">班級</th><th scope=\"col\">級任教師</th><th scope=\"col\">男</th><th scope=\"col\">女</th><th scope=\"col\">小計</th></tr></thead>"
        . "<tbody>{$class_rows}</tbody>"
        . "</table></div>\n";

    $main     = '<h2 class="mod-section-title mb-3">' . date('Y-m-d') . ' 學生人數統計表</h2>' . $grade_table . $class_table . "<p class=\"mod-meta-muted\">總人數：{$all} 人，共計 {$i} 班</p>\n";
    $main_sql = $xoopsDB->escape($main);

    $sql = 'INSERT INTO ' . $xoopsDB->prefix('es_log') . " (`module`, `message`) VALUES ('e_stud_import', '{$main_sql}')";
    $xoopsDB->queryF($sql);
}

// 取得群組的名稱
function get_group_list($teach_group_id_list = [4, 5, 6, 7, 8, 9])
{
    global $xoopsDB;
    $data = [];
    $ids  = array_filter(array_map('intval', (array) $teach_group_id_list), static function ($id) {
        return $id > 0;
    });
    if (empty($ids)) {
        return $data;
    }

    $glist  = implode(',', $ids);
    $sql    = 'SELECT * FROM ' . $xoopsDB->prefix('groups') . " WHERE groupid IN ({$glist}) ORDER BY groupid";
    $result = $xoopsDB->queryF($sql);
    if (!$result) {
        return $data;
    }
    while ($row = $xoopsDB->fetchArray($result)) {
        $data[(int) $row['groupid']] = $row['name'];
    }

    return $data;
}

// 取得群組中目前的成員
function get_group_users_list($teach_group_id_list = [4, 5, 6, 7, 8, 9])
{
    global $xoopsDB;
    $data = [];
    $ids  = array_filter(array_map('intval', (array) $teach_group_id_list), static function ($id) {
        return $id > 0;
    });
    if (empty($ids)) {
        return $data;
    }

    $glist  = implode(',', $ids);
    $sql    = 'SELECT u.uid, u.name, u.uname, g.groupid FROM ' . $xoopsDB->prefix('groups_users_link')
        . ' AS g LEFT JOIN ' . $xoopsDB->prefix('users') . " AS u ON u.uid = g.uid WHERE g.groupid IN ({$glist}) ORDER BY g.groupid, u.name";
    $result = $xoopsDB->queryF($sql);
    if (!$result) {
        return $data;
    }
    while ($row = $xoopsDB->fetchArray($result)) {
        if (empty($row['uid'])) {
            continue;
        }
        $id       = (int) $row['groupid'];
        $uid      = (int) $row['uid'];
        $dt       = [
            'uid'  => $uid,
            'name' => ('' !== trim((string) ($row['name'] ?? ''))) ? $row['name'] : ($row['uname'] ?? ''),
        ];
        $data[$id][$uid] = $dt;
    }

    return $data;
}
