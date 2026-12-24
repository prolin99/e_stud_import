<?php
use XoopsModules\E_stud_import\Update;
use XoopsModules\Tadtools\Utility;

if (!class_exists(\XoopsModules\E_stud_import\Update::class, false)) {
    require_once dirname(__DIR__) . '/class/Update.php';
}

function xoops_module_update_e_stud_import(&$module, $old_version) {
    GLOBAL $xoopsDB;

    if( ! Update::chk_add_log() )
        Update::go_update_add_log();
    if( ! Update::chk_add_staff() )
        Update::go_update_add_staff();

    return true;
}


?>
