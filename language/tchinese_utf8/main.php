<?php
//  ------------------------------------------------------------------------ //
// 本模組由 無名氏 製作
// 製作日期：2014-02-16
// $Id:$
// ------------------------------------------------------------------------- //
xoops_loadLanguage('main', 'tadtools');
//需加入模組語系
defined('_TAD_NEED_TADTOOLS') || define('_TAD_NEED_TADTOOLS', " 需要 tadtools 模組，可至<a href='http://www.tad0616.net/modules/tad_uploader/index.php?of_cat_sn=50' target='_blank'>Tad教材網</a>下載。");

defined('_MA_INPUT_FORM') || define('_MA_INPUT_FORM', '輸入表單');

defined('_MD_INPUT_VALID') || define('_MD_INPUT_VALID', '「%s」欄位檢查');
defined('_MD_INPUT_VALIDATOR') || define('_MD_INPUT_VALIDATOR', '請輸入「%s」欄位');
defined('_MD_INPUT_VALIDATOR_ERROR') || define('_MD_INPUT_VALIDATOR_ERROR', '「%s」資料不正確');
defined('_MD_INPUT_VALIDATOR_CHK') || define('_MD_INPUT_VALIDATOR_CHK', '最少 %s 個字，最多 %s 個字');
defined('_MD_INPUT_VALIDATOR_MIN') || define('_MD_INPUT_VALIDATOR_MIN', '最少 %s 個字');
defined('_MD_INPUT_VALIDATOR_MAX') || define('_MD_INPUT_VALIDATOR_MAX', '最多 %s 個字');
defined('_MD_INPUT_VALIDATOR_EQUAL') || define('_MD_INPUT_VALIDATOR_EQUAL', '限定 %s 個字');
defined('_MD_INPUT_VALIDATOR_NEED') || define('_MD_INPUT_VALIDATOR_NEED', '不可空白');
defined('_MD_INPUT_VALIDATOR_RANGE') || define('_MD_INPUT_VALIDATOR_RANGE', '範圍： %s ～ %s');
defined('_MD_INPUT_VALIDATOR_RANGE_MIN') || define('_MD_INPUT_VALIDATOR_RANGE_MIN', '最小： %s');
defined('_MD_INPUT_VALIDATOR_RANGE_MAX') || define('_MD_INPUT_VALIDATOR_RANGE_MAX', '最大： %s');
