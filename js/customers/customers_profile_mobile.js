/**
 * Customers page — Customer Profile mobile/tablet enhancements (<=1024px)
 * Design references: 08-profile-statement-mobile.png, 09-profile-notes-mobile.png
 *
 * Adds touch-friendly Statement export chips + entry count and Notes section
 * count, while keeping all existing markup, IDs and handlers intact.
 * Everything is removed and restored when the viewport is desktop (>=1025px).
 */
(function ($) {
    'use strict';

    var mq = window.matchMedia('(max-width: 1024px)');
    var stmtObs = null;
    var notesObs = null;

    function _active() {
        return !!document.querySelector('.customers-page') && mq.matches;
    }

    function _stmtEnhance() {
        var $pane = $('#cpTabContent_statement');
        var $controls = $pane.find('#cpStmtControls');
        if (!$controls.length) return;

        if (stmtObs) stmtObs.disconnect();

        var entries = $pane.find('.cp-stmt-table tbody tr').filter(function () {
            return !$(this).find('td[colspan]').length && !$(this).find('td.text-center').length;
        }).length;

        var chips = [
            { target: '#cpStmtPrintBtn', icon: 'ph-printer',             label: 'Print Preview' },
            { target: '#cpStmtPdfBtn',   icon: 'ph-file-pdf',            label: 'PDF' },
            { target: '#cpStmtExcelBtn', icon: 'ph-microsoft-excel-logo', label: 'Excel' },
            { target: '#cpStmtCsvBtn',   icon: 'ph-file-csv',            label: 'CSV' }
        ];

        var $bar = $pane.find('.cp-stmt-exports');
        if (!$bar.length) {
            $bar = $('<div class="cp-stmt-exports"></div>');
            $controls.after($bar);
        }

        chips.forEach(function (c) {
            var exists = $pane.find(c.target).length > 0;
            var $chip = $bar.find('[data-cpstmt-target="' + c.target + '"]');
            if (exists && !$chip.length) {
                $chip = $(
                    '<button type="button" class="cp-stmt-chip" data-cpstmt-target="' + c.target + '">' +
                        '<i class="ph ' + c.icon + '"></i>' + c.label +
                    '</button>'
                );
                $bar.append($chip);
            } else if (!exists && $chip.length) {
                $chip.remove();
            }
        });

        var $cnt = $bar.find('.cp-stmt-entries');
        if (!$cnt.length) $cnt = $('<span class="cp-stmt-entries"></span>').appendTo($bar);
        var label = entries + (entries === 1 ? ' entry' : ' entries');
        if ($cnt.text() !== label) $cnt.text(label);

        if (stmtObs) stmtObs.observe($pane[0], { childList: true, subtree: true });
    }

    function _notesEnhance() {
        var $pane = $('#cpTabContent_notes');
        if (!$pane.length) return;

        if (notesObs) notesObs.disconnect();

        var $list = $pane.find('#cpNotesList');
        if ($list.length) {
            var cnt = $list.find('.cp-note-item').length;
            var attrVal = cnt ? String(cnt) : null;
            if ($list.attr('data-count') !== attrVal) {
                if (cnt) $list.attr('data-count', cnt);
                else $list.removeAttr('data-count');
            }
        }

        var $btn = $pane.find('#cpSaveNoteBtn');
        if ($btn.length && !$btn.hasClass('cp-note-btn-ready')) {
            if (!$btn.data('cpOrigLabel')) $btn.data('cpOrigLabel', $btn.html());
            $btn.addClass('cp-note-btn-ready').html('<i class="ph ph-floppy-disk me-1"></i>Save Note');
        }

        if (notesObs) notesObs.observe($pane[0], { childList: true, subtree: true });
    }

    function _cleanup() {
        if (stmtObs) { stmtObs.disconnect(); stmtObs = null; }
        if (notesObs) { notesObs.disconnect(); notesObs = null; }
        $('.cp-stmt-exports').remove();
        $('#cpNotesList').removeAttr('data-count');
        $('#cpSaveNoteBtn').each(function () {
            var $b = $(this);
            if (!$b.hasClass('cp-note-btn-ready')) return;
            var orig = $b.data('cpOrigLabel');
            if (orig) $b.html(orig);
            $b.removeClass('cp-note-btn-ready');
        });
    }

    function _sync() {
        if (_active()) {
            _stmtEnhance();
            _notesEnhance();
            if (!stmtObs && $('#cpTabContent_statement')[0]) {
                stmtObs = new MutationObserver(_stmtEnhance);
                stmtObs.observe($('#cpTabContent_statement')[0], { childList: true, subtree: true });
            }
            if (!notesObs && $('#cpTabContent_notes')[0]) {
                notesObs = new MutationObserver(_notesEnhance);
                notesObs.observe($('#cpTabContent_notes')[0], { childList: true, subtree: true });
            }
        } else {
            _cleanup();
        }
    }

    $(function () {
        if (!document.querySelector('.customers-page')) return;
        _sync();

        if (typeof mq.addEventListener === 'function') mq.addEventListener('change', _sync);
        else if (typeof mq.addListener === 'function') mq.addListener(_sync);

        $(document).off('click.cpStmtMobile', '.cp-stmt-chip')
                   .on('click.cpStmtMobile', '.cp-stmt-chip', function () {
            var target = $(this).data('cpstmt-target');
            if (target && $(target).length) $(target).trigger('click');
        });
    });
})(jQuery);
