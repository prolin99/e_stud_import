<div class="mod-estud-front">
    <{$toolbar|default:''}>

    <div class="mod-page-header">
        <h1 class="mod-page-title">尋找學生</h1>
    </div>

    <div class="mod-panel">
        <form method="post" action="search.php">
            <fieldset>
                <legend class="visually-hidden">學生姓名搜尋條件</legend>
                <div class="mb-3">
                    <label for="stud_name" class="form-label fw-semibold">學生姓名</label>
                    <textarea id="stud_name" name="stud_name" class="form-control" rows="4" aria-describedby="stud_name_help" placeholder="請輸入學生姓名，多人請以空白、逗號或換行分隔"><{$data.query|default:''|escape:'html'}></textarea>
                    <div id="stud_name_help" class="form-text">可只輸入部份姓名；查詢多位學生請以空白、逗號或換行分隔。</div>
                </div>
                <button class="btn btn-primary" value="search" name="act_search" type="submit">
                    <i class="fa fa-search" aria-hidden="true"></i> 搜尋
                </button>
            </fieldset>
        </form>
    </div>

    <{if $data.searched|default:false}>
        <div role="status" aria-live="polite" class="mb-3 mod-meta-muted">
            共查詢到 <strong><{$data.student|@count}></strong> 筆符合條件的學生資料。
        </div>

        <{if $data.student|default:false}>
            <div class="mod-table-wrap" tabindex="0" role="region" aria-label="學生搜尋結果">
                <table class="table table-hover mod-table">
                    <caption>學生搜尋結果</caption>
                    <thead>
                        <tr>
                            <th scope="col">班級</th>
                            <th scope="col">座號</th>
                            <th scope="col">姓名</th>
                        </tr>
                    </thead>
                    <tbody>
                        <{foreach key=t_key item=stud from=$data.student}>
                            <tr>
                                <td><{$data.class_name_list_c[$stud.class_id]|default:$stud.class_id|escape:'html'}></td>
                                <td><{$stud.class_sit_num|escape:'html'}></td>
                                <td><{$stud.name|escape:'html'}></td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
            </div>
        <{else}>
            <p class="mod-empty">查無符合條件的學生資料。</p>
        <{/if}>
    <{/if}>
</div>
