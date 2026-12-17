<div class="mod-estud-front">
    <{$toolbar|default:''}>

    <div class="mod-page-header">
        <h1 class="mod-page-title">學生人數統計</h1>
    </div>

    <{if $data|default:''}>
        <div class="mod-panel">
            <{$data}>
        </div>
    <{else}>
        <p class="mod-empty">目前尚無學生人數統計記錄。</p>
    <{/if}>
</div>
