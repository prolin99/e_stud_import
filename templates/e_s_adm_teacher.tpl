<script src="<{$xoops_url}>/modules/tadtools/jquery/ui/jquery-ui.js"></script>

<div class="container-fluid mod-estud-admin">
    <div class="mod-page-header">
        <h1 class="mod-page-title">級任設定</h1>
    </div>

    <div id="ajax_status" class="mod-status-bar" role="status" aria-live="polite"></div>

    <div class="mod-panel">
        <form action="teacher_set.php" method="post" class="row g-3 align-items-end">
            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$estu_token|default:''}>">
            <div class="col-md-5 col-lg-4">
                <label for="class_name_set" class="form-label fw-semibold">自訂班名（以逗號分隔）</label>
                <input type="text"
                       id="class_name_set"
                       name="class_name_set"
                       class="form-control"
                       placeholder="例：忠,孝,仁,愛（數量可超過現有班數）"
                       value="<{$ES_classname_set|default:''|escape:'html'}>">
            </div>
            <div class="col-md-7 col-lg-8 d-flex flex-wrap gap-2">
                <button type="submit" name="act_class_set" value="班名" class="btn btn-primary">
                    <i class="fa fa-save" aria-hidden="true"></i> 班名設定
                </button>
                <button type="submit" name="act_clear" value="刪除" class="btn btn-danger" title="全部清除已設定的級任資料" onclick="return confirm('真的要清空全部級任設定嗎？');">
                    <i class="fa fa-trash" aria-hidden="true"></i> 級任清空
                </button>
                <button type="submit" name="act_up" value="135升級" class="btn btn-warning" title="1、3、5 年級級任往上帶班" onclick="return confirm('確定要將 1、3、5 年級級任升級帶班嗎？');">
                    <i class="fa fa-level-up" aria-hidden="true"></i> 135 升級
                </button>
                <a class="btn btn-success" href="export_class.php" title="匯出班級總表 EXCEL">
                    <i class="fa fa-file-excel-o" aria-hidden="true"></i> 班級總表
                </a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-8" id="class_div">
            <div class="mod-panel">
                <h2 class="mod-section-title mb-3">班級列表</h2>
                <{foreach key=g_key item=g_class_id from=$data.g_class_list}>
                    <h3 class="h6 fw-bold text-secondary mb-2"><{$g_key|escape:'html'}> 年級</h3>
                    <div class="mod-class-grid">
                        <{foreach key=c_key item=class_id from=$g_class_id}>
                            <{if isset($data.class_set[$c_key]) && $data.class_set[$c_key]}>
                                <div class="groupbox" id="class_<{$c_key|escape:'html'}>" data-class-id="<{$c_key|escape:'html'}>" data-has-teacher="<{$data.class_set[$c_key]}>">
                                    <button type="button"
                                            class="mod-class-btn tea js-class-slot"
                                            id="box_<{$data.class_set[$c_key]}>"
                                            data-uid="<{$data.class_set[$c_key]}>"
                                            data-name="<{$data.class_teach[$c_key]|escape:'html'}>"
                                            data-has-class="class_<{$c_key|escape:'html'}>"
                                            data-class-id="<{$c_key|escape:'html'}>"
                                            aria-label="<{$data.class_list_c[$c_key]|escape:'html'}>，目前級任：<{$data.class_teach[$c_key]|escape:'html'}>">
                                        <{$data.class_list_c[$c_key]|escape:'html'}>_<{$data.class_teach[$c_key]|escape:'html'}>
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-danger mod-chip-del del"
                                            id="i_<{$c_key|escape:'html'}>"
                                            data-uid="<{$data.class_set[$c_key]}>"
                                            data-class-id="<{$c_key|escape:'html'}>"
                                            aria-label="清除 <{$data.class_list_c[$c_key]|escape:'html'}> 級任教師 <{$data.class_teach[$c_key]|escape:'html'}>"
                                            title="清除級任">
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            <{else}>
                                <div class="groupbox" id="class_<{$c_key|escape:'html'}>" data-class-id="<{$c_key|escape:'html'}>" data-has-teacher="0">
                                    <button type="button"
                                            class="mod-class-btn js-class-slot"
                                            data-class-id="<{$c_key|escape:'html'}>"
                                            aria-label="指派教師至 <{$data.class_list_c[$c_key]|escape:'html'}>">
                                        <{$data.class_list_c[$c_key]|escape:'html'}>
                                    </button>
                                </div>
                            <{/if}>
                        <{/foreach}>
                    </div>
                <{/foreach}>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="mod-panel" id="teacher_div">
                <div class="mod-section-head">
                    <h2 class="mod-section-title">教師列表（校內人員）</h2>
                </div>
                <p class="mod-meta-muted mb-2">請先點選教師，再點選左側班級進行指定。</p>
                <div class="mod-chip-grid mb-3">
                    <{foreach key=t_key item=teacher_list from=$data.teacher}>
                        <button type="button"
                                class="mod-chip mod-chip-available tea<{if isset($data.teacher_class[$t_key]) && $data.teacher_class[$t_key]}> d-none<{/if}>"
                                id="tea_<{$t_key}>"
                                data-ref="teacher_<{$t_key}>_<{$teacher_list.name|escape:'html'}>"
                                data-uid="<{$t_key}>"
                                data-name="<{$teacher_list.name|escape:'html'}>"
                                title="<{$teacher_list.name|escape:'html'}> (<{$teacher_list.uname|escape:'html'}>)"
                                aria-pressed="false"><{$teacher_list.name|escape:'html'}></button>
                    <{/foreach}>
                </div>
                <div>
                    <button type="button" id="show_register" class="btn btn-primary btn-sm" data-mode="0">
                        <i class="fa fa-exchange" aria-hidden="true"></i> 校內人員（切換）
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="mod-hint mt-2">
        <strong>說明：</strong>
        使用滑鼠或鍵盤先點選右側教師，再點選左側目標班級即可完成指定；點擊班級旁的垃圾桶按鈕即可清除級任設定。
    </div>
</div>

<script>
(function ($) {
    var estuToken = '<{$estu_token|default:""|escape:"javascript"}>';
    var staffTeacherId = '<{$data.staff_teacher_id|default:""|escape:"javascript"}>';
    var classNameMap = {
        <{foreach key=cid item=cname from=$data.class_list_c name=cl}>
        '<{$cid|escape:"javascript"}>': '<{$cname|escape:"javascript"}>'<{if !$smarty.foreach.cl.last}>,<{/if}>
        <{/foreach}>
    };
    var selectedTeacher = null;

    function showStatus(msg, isError) {
        var $bar = $('#ajax_status');
        $bar.removeClass('is-ok is-error').addClass('is-visible ' + (isError ? 'is-error' : 'is-ok')).text(msg);
    }

    function escapeHtml(str) {
        return $('<div>').text(str || '').html();
    }

    function getClassName(cid) {
        return classNameMap[String(cid)] || String(cid);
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

    function bindDraggable($elements) {
        if (!$.fn.draggable) {
            return;
        }
        var zindex = 1000;
        $elements.draggable({
            helper: 'clone',
            revert: 'invalid',
            start: function () {
                $(this).css('z-index', zindex++);
            }
        });
    }

    function renderEmptyClassCell(classId) {
        var cname = escapeHtml(getClassName(classId));
        var $cell = $('#class_' + classId);
        $cell.attr('data-has-teacher', '0').html(
            '<button type="button" class="mod-class-btn js-class-slot" data-class-id="' + escapeHtml(classId) + '"'
            + ' aria-label="指派教師至 ' + cname + '">' + cname + '</button>'
        );
    }

    function renderAssignedClassCell(classId, uid, teacherName) {
        var cname = escapeHtml(getClassName(classId));
        var safeName = escapeHtml(teacherName);
        var safeCid = escapeHtml(classId);
        var $cell = $('#class_' + classId);
        $cell.attr('data-has-teacher', String(uid)).html(
            '<button type="button" class="mod-class-btn tea js-class-slot" id="box_' + uid + '"'
            + ' data-uid="' + uid + '" data-name="' + safeName + '" data-has-class="class_' + safeCid + '" data-class-id="' + safeCid + '"'
            + ' aria-label="' + cname + '，目前級任：' + safeName + '">'
            + cname + '_' + safeName + '</button>'
            + '<button type="button" class="btn btn-sm btn-danger mod-chip-del del" id="i_' + safeCid + '"'
            + ' data-uid="' + uid + '" data-class-id="' + safeCid + '"'
            + ' aria-label="清除 ' + cname + ' 級任教師 ' + safeName + '" title="清除級任">'
            + '<i class="fa fa-trash" aria-hidden="true"></i></button>'
        );
        bindDraggable($cell.find('.tea'));
    }

    function assignTeacherToClass(classId, uid, teacherName, oldClassId) {
        var $cell = $('#class_' + classId);
        var prevUid = parseInt($cell.attr('data-has-teacher'), 10) || 0;
        if (oldClassId && oldClassId === classId) {
            return;
        }

        $.ajax({
            url: 'ajax_set_teacher.php',
            type: 'POST',
            dataType: 'json',
            data: {
                uid: uid,
                class_id: classId,
                job: staffTeacherId,
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok') {
                if (oldClassId) {
                    renderEmptyClassCell(oldClassId);
                } else {
                    $('#tea_' + uid).addClass('d-none');
                }
                if (prevUid > 0 && prevUid !== uid) {
                    $('#tea_' + prevUid).removeClass('d-none');
                }
                renderAssignedClassCell(classId, uid, teacherName);
                showStatus('已將 ' + teacherName + ' 指定為 ' + getClassName(classId) + ' 級任教師。', false);
            } else {
                showStatus((res && res.message) ? res.message : '指定級任失敗', true);
            }
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '指定級任失敗（HTTP ' + xhr.status + '）';
            showStatus(msg, true);
        });
    }

    function removeClassTeacher(classId, uid) {
        $.ajax({
            url: 'ajax_del_teacher.php',
            type: 'POST',
            dataType: 'json',
            data: {
                uid: uid,
                class_id: classId,
                job: staffTeacherId,
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok') {
                renderEmptyClassCell(classId);
                $('#tea_' + uid).removeClass('d-none');
                showStatus('已清除 ' + getClassName(classId) + ' 的級任教師設定。', false);
            } else {
                showStatus((res && res.message) ? res.message : '清除級任失敗', true);
            }
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '清除級任失敗（HTTP ' + xhr.status + '）';
            showStatus(msg, true);
        });
    }

    $(function () {
        bindDraggable($('.tea'));

        if ($.fn.droppable) {
            $('.groupbox').droppable({
                hoverClass: 'mod-dropzone-active',
                drop: function (event, ui) {
                    var classId = $(this).attr('data-class-id') || '';
                    var uid = parseInt(ui.draggable.attr('data-uid'), 10);
                    var teacherName = ui.draggable.attr('data-name') || '';
                    var oldClassAttr = ui.draggable.attr('data-has-class') || '';
                    var oldClassId = oldClassAttr ? oldClassAttr.replace(/^class_/, '') : '';
                    if (classId && uid > 0) {
                        assignTeacherToClass(classId, uid, teacherName, oldClassId);
                    }
                }
            });
        }
    });

    // 鍵盤／點擊選取右側教師
    $(document).on('click', '#teacher_div .tea', function () {
        var uid = parseInt($(this).attr('data-uid'), 10);
        var name = $(this).attr('data-name') || '';
        if (selectedTeacher && selectedTeacher.uid === uid) {
            clearSelectedTeacher();
            showStatus('已取消選取教師。', false);
            return;
        }
        clearSelectedTeacher();
        selectedTeacher = { uid: uid, name: name };
        $(this).removeClass('mod-chip-available').addClass('mod-chip-selected').attr('aria-pressed', 'true');
        $('.groupbox').addClass('mod-dropzone-active');
        showStatus('已選取「' + name + '」，請點選左側班級以指派級任。', false);
    });

    // 鍵盤／點擊目標班級
    $(document).on('click', '#class_div .js-class-slot', function () {
        if (!selectedTeacher) {
            return;
        }
        var classId = $(this).attr('data-class-id') || '';
        if (classId) {
            assignTeacherToClass(classId, selectedTeacher.uid, selectedTeacher.name, '');
            clearSelectedTeacher();
        }
    });

    // 刪除級任
    $(document).on('click', '#class_div .del', function () {
        var $btn = $(this);
        var classId = $btn.attr('data-class-id') || '';
        var uid = parseInt($btn.attr('data-uid'), 10);
        if (classId && uid > 0) {
            $btn.prop('disabled', true);
            removeClassTeacher(classId, uid);
        }
    });

    // 切換顯示校內人員／全部註冊人員
    $(document).on('click', '#show_register', function () {
        var $btn = $(this);
        var smode = parseInt($btn.attr('data-mode'), 10) || 0;
        clearSelectedTeacher();
        $btn.prop('disabled', true);

        $.ajax({
            url: 'ajax_redisp_teacher.php',
            type: 'POST',
            dataType: 'json',
            data: {
                mode: smode,
                XOOPS_TOKEN_REQUEST: estuToken
            }
        }).done(function (res) {
            if (res && res.status === 'ok' && typeof res.html === 'string') {
                $('#teacher_div').html(res.html);
                bindDraggable($('#teacher_div .tea'));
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
