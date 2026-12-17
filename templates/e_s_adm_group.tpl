<script src="<{$xoops_url}>/modules/tadtools/jquery/ui/jquery-ui.js"></script>

<div class="container-fluid mod-estud-admin">
    <div class="mod-page-header">
        <h1 class="mod-page-title">群組設定</h1>
    </div>

    <div id="ajax_status" class="mod-status-bar" role="status" aria-live="polite"></div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="mod-panel" id="tea_div">
                <h2 class="mod-section-title mb-2">教職員列表</h2>
                <p class="mod-meta-muted mb-3">先點選人員，再點選右側群組加入。</p>
                <div class="mod-chip-grid">
                    <{foreach key=c_key item=teacher from=$data.teacher_list}>
                        <button type="button"
                                class="mod-chip mod-chip-available tea"
                                id="tea_<{$c_key}>"
                                data-uid="<{$c_key}>"
                                data-name="<{$teacher.name|escape:'html'}>"
                                data-ref="tea_<{$c_key}>_<{$teacher.name|escape:'html'}>"
                                title="<{$teacher.name|escape:'html'}> (<{$teacher.uname|escape:'html'}>)"
                                aria-pressed="false">
                            <{$teacher.name|escape:'html'}>
                        </button>
                    <{/foreach}>
                </div>
            </div>
        </div>

        <div class="col-lg-8" id="group_div">
            <div class="mod-panel">
                <h2 class="mod-section-title mb-3">群組與成員列表</h2>
                <{foreach key=g_key item=group from=$data.group_list}>
                    <div class="mod-group-row">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-4 col-lg-3">
                                <div class="groupbox" data-group-id="<{$g_key}>" data-group-name="<{$group|escape:'html'}>" data-ref="group_<{$g_key}>">
                                    <button type="button"
                                            class="mod-class-btn js-group-target"
                                            data-group-id="<{$g_key}>"
                                            data-group-name="<{$group|escape:'html'}>"
                                            aria-label="將選取的人員加入群組：<{$group|escape:'html'}>">
                                        <i class="fa fa-users" aria-hidden="true"></i> <{$group|escape:'html'}>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-9">
                                <div class="mod-chip-grid" id="group_<{$g_key}>" data-group-id="<{$g_key}>">
                                    <{if isset($data.group_users_list[$g_key])}>
                                        <{foreach key=u_key item=user from=$data.group_users_list[$g_key]}>
                                            <span class="mod-chip-item" data-uid="<{$u_key}>" data-group-id="<{$g_key}>">
                                                <span class="mod-chip mod-chip-assigned"><{$user.name|escape:'html'}></span>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger mod-chip-del del"
                                                        data-uid="<{$u_key}>"
                                                        data-group-id="<{$g_key}>"
                                                        data-name="<{$user.name|escape:'html'}>"
                                                        data-group-name="<{$group|escape:'html'}>"
                                                        aria-label="從群組 <{$group|escape:'html'}> 移除 <{$user.name|escape:'html'}>"
                                                        title="移出群組">
                                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </span>
                                        <{/foreach}>
                                    <{/if}>
                                </div>
                            </div>
                        </div>
                    </div>
                <{/foreach}>
            </div>
        </div>
    </div>

    <div class="mod-hint mt-2">
        <strong>操作說明：</strong>
        以滑鼠或鍵盤先點選左側人員後，再點選右側群組名稱，即可加入該群組；點擊成員旁的垃圾桶按鈕即可移出該群組。
    </div>
</div>

<script>
(function ($) {
    var estuToken = '<{$estu_token|default:""|escape:"javascript"}>';
    var selectedTeacher = null;

    function showStatus(msg, isError) {
        var $bar = $('#ajax_status');
        $bar.removeClass('is-ok is-error').addClass('is-visible ' + (isError ? 'is-error' : 'is-ok')).text(msg);
    }

    function escapeHtml(str) {
        return $('<div>').text(str || '').html();
    }

    function clearSelectedTeacher() {
        if (selectedTeacher) {
            $('#tea_' + selectedTeacher.uid)
                .removeClass('mod-chip-selected')
                .addClass('mod-chip-available')
                .attr('aria-pressed', 'false');
            selectedTeacher = null;
        }
        $('.groupbox').removeClass('mod-dropzone-active');
    }

    function addUserToGroup(uid, userName, groupId, groupName) {
        var $container = $('#group_' + groupId);
        if ($container.find('.mod-chip-item[data-uid="' + uid + '"]').length > 0) {
            showStatus(userName + ' 已在「' + groupName + '」群組中。', false);
            return;
        }

        $.ajax({
            url: 'ajax_set_group.php',
            type: 'POST',
            dataType: 'json',
            data: {
                uid: uid,
                group_id: groupId,
                do: 'add',
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok') {
                var safeUser = escapeHtml(userName);
                var safeGroup = escapeHtml(groupName);
                var html = '<span class="mod-chip-item" data-uid="' + uid + '" data-group-id="' + groupId + '">'
                    + '<span class="mod-chip mod-chip-assigned">' + safeUser + '</span>'
                    + '<button type="button" class="btn btn-sm btn-danger mod-chip-del del"'
                    + ' data-uid="' + uid + '" data-group-id="' + groupId + '"'
                    + ' data-name="' + safeUser + '" data-group-name="' + safeGroup + '"'
                    + ' aria-label="從群組 ' + safeGroup + ' 移除 ' + safeUser + '" title="移出群組">'
                    + '<i class="fa fa-trash" aria-hidden="true"></i></button></span>';
                $container.append(html);
                showStatus('已將 ' + userName + ' 加入「' + groupName + '」群組。', false);
            } else {
                showStatus((res && res.message) ? res.message : '加入群組失敗', true);
            }
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '加入群組失敗（HTTP ' + xhr.status + '）';
            showStatus(msg, true);
        });
    }

    $(function () {
        var zindex = 1000;
        if ($.fn.draggable) {
            $('.tea').draggable({
                helper: 'clone',
                revert: 'invalid',
                start: function () {
                    $(this).css('z-index', zindex++);
                }
            });
        }

        if ($.fn.droppable) {
            $('.groupbox').droppable({
                hoverClass: 'mod-dropzone-active',
                drop: function (event, ui) {
                    var groupId = parseInt($(this).attr('data-group-id'), 10);
                    var groupName = $(this).attr('data-group-name') || '';
                    var uid = parseInt(ui.draggable.attr('data-uid'), 10);
                    var userName = ui.draggable.attr('data-name') || '';
                    if (uid > 0 && groupId > 0) {
                        addUserToGroup(uid, userName, groupId, groupName);
                    }
                }
            });
        }
    });

    // 鍵盤與點擊替代方案：選取教師
    $(document).on('click', '#tea_div .tea', function () {
        var uid = parseInt($(this).attr('data-uid'), 10);
        var userName = $(this).attr('data-name') || '';
        if (selectedTeacher && selectedTeacher.uid === uid) {
            clearSelectedTeacher();
            showStatus('已取消選取人員。', false);
            return;
        }
        clearSelectedTeacher();
        selectedTeacher = { uid: uid, name: userName };
        $(this).removeClass('mod-chip-available').addClass('mod-chip-selected').attr('aria-pressed', 'true');
        $('.groupbox').addClass('mod-dropzone-active');
        showStatus('已選取「' + userName + '」，請點選右側目標群組以加入。', false);
    });

    // 鍵盤與點擊替代方案：點選目標群組
    $(document).on('click', '.js-group-target', function () {
        if (!selectedTeacher) {
            showStatus('請先點選左側教職員，再點選目標群組。', true);
            return;
        }
        var groupId = parseInt($(this).attr('data-group-id'), 10);
        var groupName = $(this).attr('data-group-name') || '';
        addUserToGroup(selectedTeacher.uid, selectedTeacher.name, groupId, groupName);
        clearSelectedTeacher();
    });

    // 移除群組成員
    $(document).on('click', '.del', function () {
        var $btn = $(this);
        var $item = $btn.closest('.mod-chip-item');
        var uid = parseInt($btn.attr('data-uid'), 10);
        var groupId = parseInt($btn.attr('data-group-id'), 10);
        var userName = $btn.attr('data-name') || '';
        var groupName = $btn.attr('data-group-name') || '';
        if (!uid || !groupId) {
            return;
        }

        $btn.prop('disabled', true);
        $.ajax({
            url: 'ajax_set_group.php',
            type: 'POST',
            dataType: 'json',
            data: {
                uid: uid,
                group_id: groupId,
                do: 'del',
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok') {
                $item.remove();
                showStatus('已將 ' + userName + ' 從「' + groupName + '」群組移除。', false);
            } else {
                $btn.prop('disabled', false);
                showStatus((res && res.message) ? res.message : '移除成員失敗', true);
            }
        }).fail(function (xhr) {
            $btn.prop('disabled', false);
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '移除成員失敗（HTTP ' + xhr.status + '）';
            showStatus(msg, true);
        });
    });
})(jQuery);
</script>
