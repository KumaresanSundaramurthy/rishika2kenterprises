    <!-- Core JS -->
    <script type="text/javascript" src="/assets/vendor/libs/jquery/jquery.js"></script>
    <script type="text/javascript" src="/assets/vendor/libs/popper/popper.js"></script>
    <script type="text/javascript" src="/assets/vendor/js/bootstrap.js"></script>
    <script type="text/javascript" src="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <!-- Tabler JS (replaces Sneat menu.js + main.js) -->
    <script type="text/javascript" src="<?php echo _assetV('/assets/vendor/libs/tabler/tabler.min.js'); ?>"></script>

    <!-- Vendor JS -->
    <script src="/assets/vendor/libs/quill/katex.js"></script>
    <script src="/assets/vendor/libs/quill/quill.js"></script>
    <script src="/assets/vendor/libs/select2/select2.js"></script>
    <script src="/assets/vendor/libs/dropzone/dropzone.js"></script>
    <script type="text/javascript" src="/assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
    <script type="text/javascript" src="/bootstrap/js/jquery.blockUI.js"></script>

    <!-- App JS -->
    <script type="text/javascript" src="<?php echo _assetV('/assets/js/services/upstash-service.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/categoryappend.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/dropdown_cache.js'); ?>"></script>
    <script>var R2K_STATS_DEFAULT_OPEN = <?php echo json_encode(isset($JwtData->GenSettings->StatsDefaultOpen) ? (bool)$JwtData->GenSettings->StatsDefaultOpen : true); ?>;</script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/default.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/export.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/customer_search.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/internet_monitor.js'); ?>"></script>

    <?php $this->load->view('common/footer_script'); ?>

    <?php $this->load->view('common/common_form'); ?>

    <!-- AI Business Assistant widget — only when enabled in General Settings -->
    <?php if (($JwtData->GenSettings->EnableAIAssistant ?? 'No') === 'Yes'): ?>
    <?php $this->load->view('common/ai_assistant_widget'); ?>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/ai_assistant.js'); ?>"></script>
    <?php endif; ?>

    <!-- Help Drawer -->
    <?php $this->load->view('common/help_drawer'); ?>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/help_drawer.js'); ?>"></script>

    <!-- Tabler sidebar toggle — Tabler JS handles its own data-bs-toggle structure;
         our sidebar uses Sneat class names (menu-toggle / menu-sub / open),
         so we wire the click manually with jQuery. -->
    <script>
    $(function () {

        /**
         * Toggle a sidebar submenu open/closed.
         * @param {jQuery} $toggle - The clicked .menu-toggle anchor
         * @returns {void}
         */
        function toggleSubMenu($toggle) {
            var $item = $toggle.closest('.menu-item');
            var isOpen = $item.hasClass('open');

            /* Close all siblings at the same level first (accordion behaviour) */
            $item.siblings('.menu-item.open').each(function () {
                $(this).removeClass('open active');
                $(this).find('> .menu-sub').slideUp(150);
            });

            if (isOpen) {
                $item.removeClass('open');
                $item.find('> .menu-sub').slideUp(150);
            } else {
                $item.addClass('open');
                $item.find('> .menu-sub').slideDown(180);
            }
        }

        /* Top-level and nested toggle clicks */
        $(document).on('click', '.navbar-vertical .menu-link.menu-toggle', function (e) {
            e.preventDefault();
            toggleSubMenu($(this));
        });

        /* Keep active ancestor open on page load */
        $('.navbar-vertical .menu-item.active').parents('.menu-item').each(function () {
            $(this).addClass('open');
            $(this).find('> .menu-sub').show();
        });

    });
    </script>

</div><!-- /.wrapper -->
</body>

</html>
