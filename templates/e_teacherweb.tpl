<div class="mod-estud-front">
    <{$toolbar|default:''}>

    <div class="mod-page-header">
        <h1 class="mod-page-title">教職員電子郵件帳號、網頁一覽表</h1>
    </div>

    <{if $data.teacher|default:false}>
        <div class="mod-table-wrap" tabindex="0" role="region" aria-label="教職員電子郵件帳號、網頁一覽表">
            <table class="table table-striped table-hover mod-table">
                <caption>教職員電子郵件帳號、網頁一覽表</caption>
                <thead>
                    <tr>
                        <th scope="col">次序</th>
                        <th scope="col">職務</th>
                        <th scope="col">姓名</th>
                        <th scope="col">郵件</th>
                        <th scope="col">網頁</th>
                    </tr>
                </thead>
                <tbody>
                    <{assign var="i" value=1}>
                    <{foreach from=$data.teacher key=key item=tea}>
                        <tr>
                            <th scope="row"><{$i++}></th>
                            <td><{$tea.staff|escape:'html'}></td>
                            <td><{$tea.name|escape:'html'}></td>
                            <td><{$tea.email_show}></td>
                            <td>
                                <{if $tea.url|default:''}>
                                    <a href="<{$tea.url|escape:'html'}>" target="_blank" rel="noopener noreferrer" title="另開新視窗前往 <{$tea.name|escape:'html'}> 的個人網站">
                                        <i class="fa fa-home" aria-hidden="true"></i> 個人網站<span class="visually-hidden">（另開新視窗）</span>
                                    </a>
                                <{/if}>
                            </td>
                        </tr>
                    <{/foreach}>
                </tbody>
            </table>
        </div>
    <{else}>
        <p class="mod-empty">目前尚無教職員資料。</p>
    <{/if}>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.mod-email-protect').forEach(function (el) {
        var u = el.getAttribute('data-u') || '';
        var d = el.getAttribute('data-d') || '';
        if (u && d) {
            var addr = u + '@' + d;
            var a = document.createElement('a');
            a.href = 'mailto:' + addr;
            a.textContent = addr;
            el.textContent = '';
            el.appendChild(a);
        }
    });
});
</script>
