<div class="container-fluid mod-estud-admin">
    <div class="mod-page-header">
        <h1 class="mod-page-title">網頁樣式匯出</h1>
    </div>

    <{if $save_msg|default:''}>
        <div class="alert alert-success" role="status" aria-live="polite"><{$save_msg|escape:'html'}></div>
    <{/if}>

    <div class="mod-panel">
        <form method="post" action="students_web.php">
            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$estu_token|default:''}>">
            <fieldset>
                <legend class="mod-section-title mb-3">選擇班級與輸出樣版</legend>

                <div class="row g-3 mb-3">
                    <div class="col-md-4 col-lg-3">
                        <label for="class_id" class="form-label fw-semibold">班級</label>
                        <{html_options name=class_id id="class_id" class="form-select" options=$data.class_name_list_c selected=$data.select_class_id onchange="this.form.submit();"}>
                    </div>
                    <div class="col-md-8 col-lg-9">
                        <label for="tpl" class="form-label fw-semibold">個人樣版</label>
                        <input type="text" id="tpl" name="tpl" class="form-control" value="<{$tpl_str|default:''|escape:'html'}>" aria-describedby="tpl_vars_help">
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="notable" value="notable" name="notable" <{if $Notable|default:false}>checked<{/if}>>
                        <label class="form-check-label" for="notable">不使用表格（純逐行輸出）</label>
                    </div>
                    <button class="btn btn-primary" value="更新" name="act_renew" type="submit">
                        <i class="fa fa-refresh" aria-hidden="true"></i> 更新預覽
                    </button>
                </div>

                <div id="tpl_vars_help" class="mod-hint mb-0">
                    <strong>可用變數代碼：</strong>
                    <code>__class_id</code> 班級代號、
                    <code>__sitid</code> 座號、
                    <code>__00sitid</code> 座號(補0二位數)、
                    <code>__name</code> 學生姓名、
                    <code>__00name</code> 學生姓名(*同學)、
                    <code>__person_id</code> 身份證號、
                    <code>__birthday</code> 生日、
                    <code>__stud_id</code> 學生代號、
                    <code>__parent</code> 學生監護人、
                    <code>__00paren</code> 學生監護人(*家長)、
                    <code>__sex</code> 性別代碼
                </div>
            </fieldset>
        </form>
    </div>

    <div class="mod-panel">
        <form method="post" action="students_web.php">
            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$estu_token|default:''}>">
            <input type="hidden" name="op" value="save_preset_tpl">
            <input type="hidden" name="class_id" value="<{$data.select_class_id|default:''|escape:'html'}>">
            <div class="mod-section-head">
                <label for="preset_tpl_list" class="mod-section-title mb-0">常用匯出樣式（可含 HTML 語法，一行一筆）</label>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-save" aria-hidden="true"></i> 儲存常用樣式
                </button>
            </div>
            <p class="mod-meta-muted mb-2">因 XOOPS 系統偏好設定會自動過濾 HTML 標籤，請直接在此編輯並儲存含 HTML 語法的常用樣式。</p>
            <textarea id="preset_tpl_list" name="preset_tpl" class="form-control font-monospace mb-3" rows="4" aria-label="常用匯出樣式"><{$raw_exweb|default:''|escape:'html'}></textarea>
        </form>

        <{if $tpl_list|default:false}>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="mod-meta-muted fw-semibold">快速套用：</span>
                <{foreach key=t_key item=list from=$tpl_list}>
                    <button type="button" class="btn btn-info btn-sm js-apply-tpl" data-tpl="<{$list|escape:'html'}>">
                        <i class="fa fa-magic" aria-hidden="true"></i> 套用樣式 <{$t_key+1}>
                    </button>
                <{/foreach}>
            </div>
        <{/if}>
    </div>

    <div class="mod-panel">
        <h2 class="mod-section-title mb-3"><{$data.class_name_list_c[$data.select_class_id]|default:$data.select_class_id|escape:'html'}> 名冊匯出結果預覽</h2>
        <div class="mod-table-wrap" tabindex="0" role="region" aria-label="名冊匯出結果預覽">
            <{$main|default:''}>
        </div>
    </div>

    <div class="mod-panel">
        <div class="mod-section-head">
            <label for="export_source" class="mod-section-title mb-0">網頁原始碼</label>
            <button type="button" id="btn_copy_source" class="btn btn-info btn-sm">
                <i class="fa fa-copy" aria-hidden="true"></i> 複製原始碼
            </button>
        </div>
        <div id="copy_status" class="mod-status-bar" role="status" aria-live="polite"></div>
        <textarea id="export_source" class="form-control font-monospace" rows="16" name="dhcp"><{$main|default:''|escape:'html'}></textarea>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('btn_copy_source');
    var textarea = document.getElementById('export_source');
    var status = document.getElementById('copy_status');
    var tplInput = document.getElementById('tpl');
    document.querySelectorAll('.js-apply-tpl').forEach(function (applyBtn) {
        applyBtn.addEventListener('click', function () {
            if (tplInput) {
                tplInput.value = applyBtn.getAttribute('data-tpl') || '';
                tplInput.form.submit();
            }
        });
    });
    if (btn && textarea) {
        btn.addEventListener('click', function () {
            textarea.select();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(textarea.value).then(function () {
                    status.className = 'mod-status-bar is-visible is-ok';
                    status.textContent = '已複製網頁原始碼到剪貼簿。';
                });
            } else {
                document.execCommand('copy');
                status.className = 'mod-status-bar is-visible is-ok';
                status.textContent = '已複製網頁原始碼到剪貼簿。';
            }
        });
    }
});
</script>
