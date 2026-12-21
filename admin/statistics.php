<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/function.php';

$xoopsLogger->activated = false;
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Cache-Control: no-store, no-cache, must-revalidate');

$id      = Request::getInt('id', 0, 'GET');
$content = '<p class="mod-empty">查無此筆人數統計記錄。</p>';

if ($id > 0) {
    $sql    = 'SELECT message FROM ' . $xoopsDB->prefix('es_log') . " WHERE id = {$id} AND module = 'e_stud_import'";
    $result = $xoopsDB->query($sql);
    if ($result) {
        $row = $xoopsDB->fetchArray($result);
        if ($row && !empty($row['message'])) {
            $content = (string) $row['message'];
        }
    }
}

$mod_dir   = $xoopsModule->getVar('dirname');
$adm_css_v = @filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dir}/css/admin.css") ?: 1;
$css_url   = htmlspecialchars(XOOPS_URL . "/modules/{$mod_dir}/css/admin.css?v={$adm_css_v}", ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>學生人數統計記錄</title>
    <link rel="stylesheet" href="<?php echo $css_url; ?>">
</head>
<body class="mod-estud-admin" style="padding: 1rem;">
    <main class="container-fluid">
        <?php echo $content; ?>
    </main>
</body>
</html>
