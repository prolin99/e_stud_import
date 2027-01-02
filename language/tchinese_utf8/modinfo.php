<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //
xoops_loadLanguage('modinfo_common', 'tadtools');

defined('_MI_ESTUDENTS_NAME') || define('_MI_ESTUDENTS_NAME', '單位名冊');
defined('_MI_ESTUDENTS_AUTHOR') || define('_MI_ESTUDENTS_AUTHOR', 'prolin (prolin@tn.edu.tw)');
defined('_MI_ESTUDENTS_CREDITS') || define('_MI_ESTUDENTS_CREDITS', 'prolin');
defined('_MI_ESTUDENTS_DESC') || define('_MI_ESTUDENTS_DESC', '此模組的用途是匯入學生資料、設定教職員資料，以提供相關模組使用。');
//define("_BACK_MODULES_PAGE","回模組首頁");
//define("_MI_MODULE_ADMENU1", "主管理介面");

defined('_MI_ESTUDENTS_CONFIG_TITLE1') || define('_MI_ESTUDENTS_CONFIG_TITLE1', '教師的群組');
defined('_MI_ESTUDENTS_CONFIG_DESC1') || define('_MI_ESTUDENTS_CONFIG_DESC1', '要設定教師所在的群組，才能呈現教師的姓名');

defined('_MI_ESTUDENTS_CONFIG_TITLE2') || define('_MI_ESTUDENTS_CONFIG_TITLE2', '職稱');
defined('_MI_ESTUDENTS_CONFIG_DESC2') || define('_MI_ESTUDENTS_CONFIG_DESC2', '以逗號或行分隔， 1 2 5 1 01-教務主任 (無空白)<br/>表示(職別_處室別_群組別_僅一人_序號-職稱)<br/>說明：<br/>1.職別：0校長 1主任 2組長 3教師 4職員 <br/>2.處室：0校長 1教務 2學務 3總務 4輔導 5職員 6教師 7幼稚園 <br/>3.群組：5教務 6學務 7總務 8輔導 (配合輕鬆架設定) <br/>4.唯一值：1唯一 (設定後會自動消失)<br/>5.兩位數代號<br/>990000-離職人員，會移出校內人員群組。  ');

defined('_MI_ESTUDENTS_CONFIG_TITLE3') || define('_MI_ESTUDENTS_CONFIG_TITLE3', '常用匯出樣式');
defined('_MI_ESTUDENTS_CONFIG_DESC3') || define('_MI_ESTUDENTS_CONFIG_DESC3', '分行分隔（因 XOOPS 系統偏好設定會過濾 HTML 標籤，含 HTML 語法的樣式請至後台「網頁樣式匯出」頁面直接編輯儲存）。<br />__class_id 班級代號 <br />__sitid 座號 <br />__name 學生姓名 <br />__person_id 身份証號 <br />__birthday 生日<br />__stud_id 學生代號 <br />__parent 學生監護人<br /> __sex 性別代碼 ');

defined('_MI_ESTUDENTS_CONFIG_TITLE4') || define('_MI_ESTUDENTS_CONFIG_TITLE4', '無座號預填入');
defined('_MI_ESTUDENTS_CONFIG_DESC4') || define('_MI_ESTUDENTS_CONFIG_DESC4', '台南市學籍轉入，座號預設值為 0 ，在某些程式會出錯，在此修改預設填入值。');

defined('_MI_ESTUDENTS_CONFIG_TITLE5') || define('_MI_ESTUDENTS_CONFIG_TITLE5', '家長代表選票，最後提醒文字');
defined('_MI_ESTUDENTS_CONFIG_DESC5') || define('_MI_ESTUDENTS_CONFIG_DESC5', '家長代表選票，最後提醒文字');

defined('_MI_ESTUDENTS_CONFIG_G_LIST') || define('_MI_ESTUDENTS_CONFIG_G_LIST', '顯示指定群組');
defined('_MI_ESTUDENTS_CONFIG_DG_LIST') || define('_MI_ESTUDENTS_CONFIG_DG_LIST', '在群組設定頁時，要出現的群組。多選項');

defined('_MI_ESTUDENTS_CONFIG_TITLE6') || define('_MI_ESTUDENTS_CONFIG_TITLE6', '教師 EMAIL 公開');
defined('_MI_ESTUDENTS_CONFIG_DESC6') || define('_MI_ESTUDENTS_CONFIG_DESC6', '訪客可以查看教師 EMAIL ');

defined('_MI_ESTUDENTS_CONFIG_STUD_DOWN') || define('_MI_ESTUDENTS_CONFIG_STUD_DOWN', '降昇、特定班級學生名單');
defined('_MI_ESTUDENTS_CONFIG_DESC_STUD_DOWN') || define('_MI_ESTUDENTS_CONFIG_DESC_STUD_DOWN', '多人分行分隔，格式為 身份字號-姓名-降(D1)昇(U1)年數或班級(310三個數字表3年10班)，例 R123456789-王小明-D1');

defined('_MI_ESTUDENTS_CONFIG_T_PERSON') || define('_MI_ESTUDENTS_CONFIG_T_PERSON', '不保留身份証號、生日');
defined('_MI_ESTUDENTS_CONFIG_D_PERSON') || define('_MI_ESTUDENTS_CONFIG_D_PERSON', '保留最少資料，但注意檢查其它模組可是會使用到該欄位。');
?>
