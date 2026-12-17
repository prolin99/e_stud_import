<div class="container-fluid mod-estud-admin">
    <div class="mod-page-header">
        <h1 class="mod-page-title">教職員帳號順序</h1>
    </div>

    <{if $data.teacher|default:false}>
        <div class="mod-table-wrap" tabindex="0" role="region" aria-label="教職員帳號順序清單">
            <table class="table table-striped table-hover mod-table">
                <caption>教職員帳號建立順序清單（依帳號編號由新至舊排序）</caption>
                <thead>
                    <tr>
                        <th scope="col">次序</th>
                        <th scope="col">職務</th>
                        <th scope="col">姓名</th>
                        <th scope="col">EMAIL 帳號名稱</th>
                    </tr>
                </thead>
                <tbody>
                    <{assign var="i" value=1}>
                    <{foreach key=key item=tea from=$data.teacher}>
                        <tr>
                            <th scope="row"><{$i++}></th>
                            <td><{$tea.staff|escape:'html'}></td>
                            <td><{$tea.name|escape:'html'}></td>
                            <td><{$tea.email_account|escape:'html'}></td>
                        </tr>
                    <{/foreach}>
                </tbody>
            </table>
        </div>
    <{else}>
        <p class="mod-empty">目前尚無教職員資料。</p>
    <{/if}>
</div>
