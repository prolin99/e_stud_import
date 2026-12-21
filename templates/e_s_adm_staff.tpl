<div class="container-fluid mod-estud-admin">
    <div class="mod-page-header">
        <h1 class="mod-page-title">職稱設定（配對：先選人再選職稱）</h1>
    </div>

    <div id="ajax_status" class="mod-status-bar" role="status" aria-live="polite"></div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mod-panel" id="tea_div">
                <div class="mod-section-head">
                    <h2 class="mod-section-title">教師列表（校內人員）</h2>
                    <button type="button" id="show_register" class="btn btn-primary btn-sm" data-mode="0">
                        <i class="fa fa-exchange" aria-hidden="true"></i> 校內人員（切換為全部註冊人員）
                    </button>
                </div>
                <div class="mod-chip-grid">
                    <{foreach key=c_key item=teacher from=$data.teacher_list}>
                        <{if isset($data.user_staff_id[$c_key]) && $data.user_staff_id[$c_key]}>
                            <div class="mod-chip-item">
                                <button type="button"
                                        id="tea_<{$c_key}>"
                                        class="mod-chip mod-chip-assigned"
                                        title="<{$teacher.name|escape:'html'}> (<{$teacher.uname|escape:'html'}>) — 點擊可變更職稱"
                                        data-name="<{$teacher.name|escape:'html'}>"
                                        data-uid="<{$c_key}>"
                                        data-staff-id="<{$data.user_staff_id[$c_key]|escape:'html'}>"
                                        aria-pressed="false"><{$teacher.name|escape:'html'}>_<{$data.user_staff_job[$c_key]|escape:'html'}></button>
                                <button type="button"
                                        id="i_<{$c_key}>"
                                        class="btn btn-sm btn-danger mod-chip-del del"
                                        data-ref="sta_<{$data.user_staff_id[$c_key]|escape:'html'}>:tea_<{$c_key}>"
                                        aria-label="移除 <{$teacher.name|escape:'html'}> 的職稱 <{$data.user_staff_job[$c_key]|escape:'html'}>"
                                        title="移除職稱">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </button>
                            </div>
                        <{else}>
                            <div class="mod-chip-item">
                                <button type="button"
                                        id="tea_<{$c_key}>"
                                        class="mod-chip mod-chip-available"
                                        title="<{$teacher.name|escape:'html'}> (<{$teacher.uname|escape:'html'}>)"
                                        data-name="<{$teacher.name|escape:'html'}>"
                                        data-uid="<{$c_key}>"
                                        data-staff-id=""
                                        aria-pressed="false"><{$teacher.name|escape:'html'}></button>
                                <button type="button"
                                        id="i_<{$c_key}>"
                                        class="btn btn-sm btn-danger mod-chip-del del d-none"
                                        data-ref=""
                                        aria-label="移除 <{$teacher.name|escape:'html'}> 的職稱"
                                        title="移除職稱">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </button>
                            </div>
                        <{/if}>
                    <{/foreach}>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="mod-panel" id="staff_div">
                <h2 class="mod-section-title mb-3">職稱列表</h2>
                <div class="mod-chip-grid">
                    <{foreach key=t_key item=staff_list from=$data.staff}>
                        <button type="button"
                                id="sta_<{$t_key|escape:'html'}>"
                                class="mod-chip mod-chip-available<{if isset($data.staff_user_id[$t_key]) && $data.staff_user_id[$t_key]}> d-none<{/if}>"
                                title="<{$t_key|escape:'html'}>_<{$staff_list|escape:'html'}>"
                                data-staff-id="<{$t_key|escape:'html'}>"
                                data-name="<{$staff_list|escape:'html'}>"
                                aria-pressed="false"><{$staff_list|escape:'html'}></button>
                    <{/foreach}>
                </div>
            </div>
        </div>
    </div>

    <div class="mod-hint mt-2">
        <strong>說明：</strong>
        <ul class="mb-0 mt-1">
            <li>點選雙邊項目進行配對（選取中為黃色、設定完成為深灰色）；已設定職稱的人員仍可直接點選並重新指定新職稱，唯一職位更換或移除後會自動恢復顯示。</li>
            <li>職稱會配合群組的指定，詳情請見模組偏好設定中的「職稱設定說明」。</li>
            <li>找不到教師名稱時，可點擊上方切換按鈕查看全部註冊人員，再設定職稱。</li>
            <li>指定為「離職人員」會移除校內教師群組及相關群組權限，其餘權限請於群組設定確認。</li>
        </ul>
    </div>
</div>

<script>
(function ($) {
    var estuToken = '<{$estu_token|default:""|escape:"javascript"}>';
    var selectedTeacherId = '';
    var selectedStaffId = '';

    function showStatus(msg, isError) {
        var $bar = $('#ajax_status');
        $bar.removeClass('is-ok is-error').addClass('is-visible ' + (isError ? 'is-error' : 'is-ok')).text(msg);
    }

    function restoreTeacherChip($el) {
        var hasStaff = ($el.attr('data-staff-id') || '') !== '';
        $el.removeClass('mod-chip-selected mod-chip-available mod-chip-assigned')
            .addClass(hasStaff ? 'mod-chip-assigned' : 'mod-chip-available')
            .attr('aria-pressed', 'false');
    }

    function clearSelection() {
        if (selectedTeacherId) {
            restoreTeacherChip($('#' + selectedTeacherId));
            selectedTeacherId = '';
        }
        if (selectedStaffId) {
            $('#' + selectedStaffId).removeClass('mod-chip-selected').addClass('mod-chip-available').attr('aria-pressed', 'false');
            selectedStaffId = '';
        }
    }

    function pairStaff() {
        if (!selectedTeacherId || !selectedStaffId) {
            return;
        }

        var $tea = $('#' + selectedTeacherId);
        var $sta = $('#' + selectedStaffId);
        var uid = parseInt($tea.attr('data-uid'), 10);
        var teacherName = $tea.attr('data-name') || '';
        var oldStaffCode = $tea.attr('data-staff-id') || '';
        var staffCode = $sta.attr('data-staff-id') || '';
        var jobName = $sta.attr('data-name') || '';
        var markId = selectedStaffId + ':' + selectedTeacherId;

        if (staffCode === '990000') {
            if (!confirm('設定為「離職人員」會移除校內教師的群組權限，確定要繼續嗎？')) {
                clearSelection();
                return;
            }
        }

        $.ajax({
            url: 'ajax_set_staff.php',
            type: 'POST',
            dataType: 'json',
            data: {
                uid: uid,
                staff_id: staffCode,
                id: markId,
                job: jobName,
                do: 'set',
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok') {
                // 若原本持有唯一職稱，更換後自動將舊職稱還原顯示於右側
                if (oldStaffCode && oldStaffCode !== staffCode) {
                    $('#sta_' + oldStaffCode)
                        .removeClass('d-none mod-chip-selected')
                        .addClass('mod-chip-available')
                        .attr('aria-pressed', 'false');
                }

                $tea.removeClass('mod-chip-available mod-chip-selected')
                    .addClass('mod-chip-assigned')
                    .attr('data-staff-id', staffCode)
                    .attr('aria-pressed', 'false')
                    .text(teacherName + '_' + jobName);

                var $delBtn = $('#i_' + uid);
                $delBtn.removeClass('d-none')
                    .attr('data-ref', markId)
                    .attr('aria-label', '移除 ' + teacherName + ' 的職稱 ' + jobName)
                    .prop('disabled', false);

                // 第四碼為 1 代表唯一職稱
                if (staffCode.length >= 4 && staffCode.charAt(3) === '1') {
                    $sta.addClass('d-none').removeClass('mod-chip-selected').addClass('mod-chip-available').attr('aria-pressed', 'false');
                } else {
                    $sta.removeClass('mod-chip-selected').addClass('mod-chip-available').attr('aria-pressed', 'false');
                }

                selectedTeacherId = '';
                selectedStaffId = '';
                showStatus('已將 ' + teacherName + ' 設定為「' + jobName + '」。', false);
            } else {
                showStatus((res && res.message) ? res.message : '設定職稱失敗', true);
                clearSelection();
            }
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '設定職稱失敗（HTTP ' + xhr.status + '）';
            showStatus(msg, true);
            clearSelection();
        });
    }

    // 點選左側教師（未設定或已設定職稱皆可選取／重新指定）
    $(document).on('click', '#tea_div .mod-chip', function () {
        var $this = $(this);
        var id = $this.attr('id');
        if (selectedTeacherId === id) {
            restoreTeacherChip($this);
            selectedTeacherId = '';
            return;
        }
        if (selectedTeacherId) {
            restoreTeacherChip($('#' + selectedTeacherId));
        }
        selectedTeacherId = id;
        $this.removeClass('mod-chip-available mod-chip-assigned').addClass('mod-chip-selected').attr('aria-pressed', 'true');
        pairStaff();
    });

    // 點選右側職稱
    $(document).on('click', '#staff_div .mod-chip', function () {
        var $this = $(this);
        var id = $this.attr('id');
        if (selectedStaffId === id) {
            $this.removeClass('mod-chip-selected').addClass('mod-chip-available').attr('aria-pressed', 'false');
            selectedStaffId = '';
            return;
        }
        if (selectedStaffId) {
            $('#' + selectedStaffId).removeClass('mod-chip-selected').addClass('mod-chip-available').attr('aria-pressed', 'false');
        }
        selectedStaffId = id;
        $this.removeClass('mod-chip-available').addClass('mod-chip-selected').attr('aria-pressed', 'true');
        pairStaff();
    });

    // 消除配對，還原
    $(document).on('click', '#tea_div .del', function () {
        var $btn = $(this);
        var markId = $btn.attr('data-ref') || '';
        if (!markId || markId.indexOf(':') === -1) {
            return;
        }
        var parts = markId.split(':');
        var staDomId = parts[0];
        var teaDomId = parts[1];
        var staffCode = staDomId.replace(/^sta_/, '');
        var uid = parseInt(teaDomId.replace(/^tea_/, ''), 10);

        clearSelection();
        $btn.prop('disabled', true);

        $.ajax({
            url: 'ajax_set_staff.php',
            type: 'POST',
            dataType: 'json',
            data: {
                uid: uid,
                staff_id: staffCode,
                id: markId,
                do: 'del',
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok') {
                var $tea = $('#' + teaDomId);
                var teacherName = $tea.attr('data-name') || '';
                $('#' + staDomId).removeClass('d-none mod-chip-selected').addClass('mod-chip-available').attr('aria-pressed', 'false');
                $tea.removeClass('mod-chip-assigned mod-chip-selected')
                    .addClass('mod-chip-available')
                    .attr('data-staff-id', '')
                    .attr('aria-pressed', 'false')
                    .text(teacherName);
                $btn.addClass('d-none').attr('data-ref', '').prop('disabled', false);
                showStatus('已移除 ' + teacherName + ' 的職稱。', false);
            } else {
                $btn.prop('disabled', false);
                showStatus((res && res.message) ? res.message : '移除職稱失敗', true);
            }
        }).fail(function (xhr) {
            $btn.prop('disabled', false);
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '移除職稱失敗（HTTP ' + xhr.status + '）';
            showStatus(msg, true);
        });
    });

    // 切換顯示校內人員／全部註冊人員
    $(document).on('click', '#show_register', function () {
        var $btn = $(this);
        var smode = parseInt($btn.attr('data-mode'), 10) || 0;
        clearSelection();
        $btn.prop('disabled', true);

        $.ajax({
            url: 'ajax_redisp_staff.php',
            type: 'POST',
            dataType: 'json',
            data: {
                mode: smode,
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok' && typeof res.html === 'string') {
                $('#tea_div').html(res.html);
                showStatus('已切換教師列表（共 ' + (res.count || 0) + ' 人）。', false);
            } else {
                $btn.prop('disabled', false);
                showStatus('切換教師列表失敗', true);
            }
        }).fail(function (xhr) {
            $btn.prop('disabled', false);
            showStatus('切換教師列表失敗（HTTP ' + xhr.status + '）', true);
        });
    });
})(jQuery);
</script>
