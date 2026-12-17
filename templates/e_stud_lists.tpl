<div class="mod-estud-front">
    <{$toolbar|default:''}>

    <div class="mod-page-header">
        <h1 class="mod-page-title">班級名冊</h1>
    </div>

    <div class="mod-panel">
        <form method="post" action="students.php" class="row g-3 align-items-end">
            <div class="col-md-4 col-lg-3">
                <label for="class_id" class="form-label fw-semibold">選擇班級</label>
                <{html_options name=class_id id="class_id" class="form-select" options=$data.class_name_list_c selected=$data.select_class_id onchange="this.form.submit();"}>
            </div>
            <div class="col-md-8 col-lg-9 d-flex flex-wrap gap-2">
                <noscript>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search" aria-hidden="true"></i> 檢視班級
                    </button>
                </noscript>
                <{if $data.select_class_id|default:''}>
                    <a class="btn btn-success" href="export_namelist.php?class_id=<{$data.select_class_id|escape:'url'}>" title="匯出本班名冊 EXCEL 檔案">
                        <i class="fa fa-file-excel-o" aria-hidden="true"></i> 本班名冊 (Excel)
                    </a>
                    <a class="btn btn-primary" href="export_namelist.php?grade=1&amp;class_id=<{$data.select_class_id|escape:'url'}>" title="匯出學年名冊 EXCEL 檔案">
                        <i class="fa fa-file-excel-o" aria-hidden="true"></i> 學年名冊 (Excel)
                    </a>
                    <a class="btn btn-info" href="export_parentlist.php?class_id=<{$data.select_class_id|escape:'url'}>" title="匯出家長代表選票 WORD 檔案">
                        <i class="fa fa-file-word-o" aria-hidden="true"></i> 家長代表選票 (Word)
                    </a>
                <{/if}>
            </div>
        </form>
    </div>

    <{if $data.list|default:false}>
        <div class="mod-table-wrap" tabindex="0" role="region" aria-label="班級學生名冊">
            <table class="table table-hover mod-table">
                <caption><{$data.class_name_list_c[$data.select_class_id]|default:$data.select_class_id|escape:'html'}> 學生名冊（共 <{$data.list|@count}> 人）</caption>
                <thead>
                    <tr>
                        <th scope="col">班級</th>
                        <th scope="col">座號</th>
                        <th scope="col">姓名</th>
                    </tr>
                </thead>
                <tbody>
                    <{foreach from=$data.list key=t_key item=list}>
                        <tr>
                            <td><{$data.class_name_list_c[$list.class_id]|default:$list.class_id|escape:'html'}></td>
                            <td><{$list.class_sit_num|escape:'html'}></td>
                            <td><{$list.name|escape:'html'}></td>
                        </tr>
                    <{/foreach}>
                </tbody>
            </table>
        </div>
    <{else}>
        <p class="mod-empty">此班級目前尚無學生資料。</p>
    <{/if}>
</div>
