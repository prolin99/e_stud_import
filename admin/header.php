<?php
/**
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright    XOOPS Project (https://xoops.org)
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package
 * @since        2.5.0
 * @author
 * @version      $Id $
 **/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';

xoops_loadLanguage('main', $xoopsModule->getVar('dirname'));

if (!isset($xoopsTpl) || !is_object($xoopsTpl)) {
    require_once XOOPS_ROOT_PATH . '/class/template.php';
    $xoopsTpl = new \XoopsTpl();
}

xoops_cp_header();

// Define Stylesheet and JScript (參考 tadnews 載入 Bootstrap 樣式與版本控制)
$mod_dir    = $xoopsModule->getVar('dirname');
$bootstrap  = $_SESSION['bootstrap'] ?? '5';
$mod_css_v  = @filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dir}/css/module.css") ?: 1;
$adm_css_v  = @filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dir}/css/admin.css") ?: 1;

$xoTheme->addStylesheet('modules/tadtools/css/iconize.css');
$xoTheme->addStylesheet(XOOPS_URL . "/modules/tadtools/css/xoops_adm{$bootstrap}.css");
$xoTheme->addStylesheet("modules/{$mod_dir}/css/module.css?v={$mod_css_v}");
$xoTheme->addStylesheet("modules/{$mod_dir}/css/admin.css?v={$adm_css_v}");

// 產生全後台頁面與 AJAX 共用的 CSRF Token
$xoopsTpl->assign('estu_token', $GLOBALS['xoopsSecurity']->createToken());
