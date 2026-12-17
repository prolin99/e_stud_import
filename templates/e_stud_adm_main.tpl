<script src="<{$xoops_url}>/modules/tadtools/fancyBox/source/jquery.fancybox.js?v=2.1.4"></script>
<link rel="stylesheet" href="<{$xoops_url}>/modules/tadtools/fancyBox/source/jquery.fancybox.css?v=2.1.4" media="screen">

<div class="container-fluid mod-estud-admin">
    <div class="mod-page-header">
        <h1 class="mod-page-title">學生資料匯入與人數統計</h1>
        <span class="badge mod-badge-ok">現在學生數：<{$data_list.students|default:0}> 人</span>
    </div>

    <div id="ajax_status" class="mod-status-bar" role="status" aria-live="polite"></div>

    <{if $import_main|default:''}>
        <div class="alert alert-success" role="status"><{$import_main}></div>
    <{/if}>

    <{if $message|default:''}>
        <div class="alert alert-danger" role="alert"><{$message}></div>
    <{/if}>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="mod-panel">
                <form action="main.php" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="op" value="import">
                    <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$estu_token|default:''}>">
                    <fieldset>
                        <legend class="mod-section-title mb-3">學生資料檔案匯入</legend>
                        <p class="mb-3">現在學年度：<strong><{$c_year}></strong> 學年度</p>
                        <div class="mb-3">
                            <label for="userdata" class="form-label fw-semibold">上傳 XML 檔案或 XLSX (Excel 2007+) 檔案</label>
                            <input type="file" id="userdata" name="userdata" class="form-control" accept=".xml,.xlsx" aria-describedby="userdata_help" required>
                            <div id="userdata_help" class="form-text text-danger">注意：執行同步時，名冊資料庫會先全部清除再重新寫入！</div>
                        </div>
                        <button type="submit" name="do_key" class="btn btn-primary">
                            <i class="fa fa-upload" aria-hidden="true"></i> 同步匯入
                        </button>
                    </fieldset>
                </form>
            </div>

            <div class="mod-panel">
                <form action="main.php" method="post">
                    <input type="hidden" name="op" value="UpDnListSet">
                    <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$estu_token|default:''}>">
                    <fieldset>
                        <legend class="mod-section-title mb-3">降昇年級、特定班學生名單</legend>
                        <div class="mb-3">
                            <label for="updnlist" class="form-label fw-semibold">特殊名單設定（一人一行）</label>
                            <textarea id="updnlist" name="updnlist" class="form-control" rows="5" aria-describedby="updnlist_help" placeholder="以 - 做分隔，例如：R123456789-葉大雄-D1"><{$es_stud_stud_dn|default:''|escape:'html'}></textarea>
                            <div id="updnlist_help" class="form-text">
                                格式：身份證號-姓名-降(D)昇(A)年數或班級代號（三位數 307 表 3 年 7 班）。<br>
                                範例：<code>R123456789-葉大雄-D1</code>、<code>F123456789-王聰明-A1</code>、<code>R221133441-陳小小-307</code><br>
                                （名單更新後，需重新匯入學生資料檔才會生效）
                            </div>
                        </div>
                        <button type="submit" name="do_key" class="btn btn-primary">
                            <i class="fa fa-save" aria-hidden="true"></i> 設定名單
                        </button>
                    </fieldset>
                </form>
            </div>

            <div class="mod-hint">
                <h2 class="mod-section-title mb-2">相關說明</h2>
                <p class="mb-2">
                    <a href="../health_sample.xlsx" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                        <i class="fa fa-download" aria-hidden="true"></i> 下載 EXCEL 範例檔<span class="visually-hidden">（另開新視窗）</span>
                    </a>
                </p>
                <p class="mb-0">使用 EXCEL 格式匯入，請依範例檔欄位填放資料，不使用的欄位也要保留。代號為學號或判別用的唯一值。</p>
            </div>

            <div class="mod-hint">
                <h2 class="mod-section-title mb-2">資料庫說明</h2>
                <p class="mb-0">
                    若學生姓名包含全字庫造字，請將 <code>xoops_data/data/secure.php</code> 中的 <code>XOOPS_DB_CHARSET</code> 改為 <code>utf8mb4</code>，
                    並將 <code>e_student</code> 資料表 <code>name</code> 欄位改為 <code>utf8mb4_general_ci</code>。
                </p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="mod-panel">
                <h2 class="mod-section-title mb-3">人數統計記錄</h2>
                <{if $recdata|default:false}>
                    <ul class="mod-log-list">
                        <{foreach key=key item=rec from=$recdata}>
                            <li class="mod-log-item" id="log_item_<{$rec.id}>">
                                <a href="statistics.php?id=<{$rec.id}>" class="viewlog_fancy btn btn-info btn-sm flex-grow-1" title="檢視 <{$rec.rec_time|escape:'html'}> 統計記錄">
                                    <i class="fa fa-bar-chart" aria-hidden="true"></i> <{$rec.rec_time|truncate:7:""|escape:'html'}>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm del" data-ref="<{$rec.id}>" aria-label="刪除 <{$rec.rec_time|escape:'html'}> 統計記錄" title="刪除記錄">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </button>
                            </li>
                        <{/foreach}>
                    </ul>
                <{else}>
                    <p class="mod-empty mb-0">目前尚無人數統計記錄。</p>
                <{/if}>
            </div>
        </div>
    </div>
</div>

<script>
(function ($) {
    var estuToken = '<{$estu_token|default:""|escape:"javascript"}>';

    function showStatus(msg, isError) {
        var $bar = $('#ajax_status');
        $bar.removeClass('is-ok is-error').addClass('is-visible ' + (isError ? 'is-error' : 'is-ok')).text(msg);
    }

    $(document).ready(function () {
        if ($.fn.fancybox) {
            $('.viewlog_fancy').fancybox({
                fitToView: true,
                width: '60%',
                height: '75%',
                autoSize: false,
                closeClick: false,
                type: 'iframe'
            });
        }
    });

    $(document).on('click', '.del', function () {
        var $btn = $(this);
        var iid = parseInt($btn.attr('data-ref'), 10);
        if (!iid || !confirm('是否確定要刪除此筆人數統計記錄？')) {
            return;
        }
        $btn.prop('disabled', true);
        $.ajax({
            url: 'ajax_del_log.php',
            type: 'POST',
            dataType: 'json',
            data: {
                id: iid,
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok') {
                $('#log_item_' + iid).remove();
                showStatus(res.message || '已刪除記錄', false);
            } else {
                $btn.prop('disabled', false);
                showStatus((res && res.message) ? res.message : '刪除記錄失敗', true);
            }
        }).fail(function (xhr) {
            $btn.prop('disabled', false);
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '刪除請求失敗（HTTP ' + xhr.status + '）';
            showStatus(msg, true);
        });
    });
})(jQuery);
</script>
