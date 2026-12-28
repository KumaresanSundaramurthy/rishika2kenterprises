    

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script type="text/javascript" src="/assets/vendor/libs/jquery/jquery.js"></script>
    <script type="text/javascript" src="/assets/vendor/libs/popper/popper.js"></script>
    <script type="text/javascript" src="/assets/vendor/js/bootstrap.js"></script>
    <script type="text/javascript" src="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script type="text/javascript" src="/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <?php $this->load->view('common/common_form'); ?>

    <!-- Vendors JS -->
    <script src="/assets/vendor/libs/quill/katex.js"></script>
    <script src="/assets/vendor/libs/quill/quill.js"></script>

    <!-- Select2 JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
    <script src="/assets/vendor/libs/select2/select2.js"></script>

    <script src="/assets/vendor/libs/dropzone/dropzone.js"></script>

    <!-- Main JS (versioned) -->
    <script type="text/javascript" src="<?php echo _assetV('/assets/js/main.js'); ?>"></script>

    <script type="text/javascript" src="/assets/vendor/libs/flatpickr/flatpickr.js"></script>

    <!-- Vendors JS (vendor — no versioning needed) -->
    <script src="/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
    <script type="text/javascript" src="/bootstrap/js/jquery.blockUI.js"></script>
    <script src="/assets/vendor/libs/sortablejs/Sortable.min.js"></script>

    <!-- App JS (versioned) -->
    <script type="text/javascript" src="<?php echo _assetV('/assets/js/services/upstash-service.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/categoryappend.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/productappend.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/item_filter.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/dropdown_cache.js'); ?>"></script>
    <script>var R2K_STATS_DEFAULT_OPEN = <?php echo json_encode(isset($JwtData->GenSettings->StatsDefaultOpen) ? (bool)$JwtData->GenSettings->StatsDefaultOpen : true); ?>;</script>
    <script>window._autoDraftSave = <?php echo isset($JwtData->TransSettings->AutoDraftSave) ? (int)$JwtData->TransSettings->AutoDraftSave : 1; ?>;</script>
    <script>
    <?php
    $CI =& get_instance();
    echo 'window._appLang=' . json_encode($CI->lang->language ?: new stdClass()) . ';';
    $_lp_packs = [];
    foreach (['en' => 'english', 'ta' => 'tamil'] as $_lp_code => $_lp_dir) {
        $lang = [];
        $_lp_file = APPPATH . 'language/' . $_lp_dir . '/app_lang.php';
        if (file_exists($_lp_file)) { include $_lp_file; }
        $_lp_packs[$_lp_code] = $lang;
    }
    unset($_lp_code, $_lp_dir, $_lp_file, $lang);
    echo 'window._langPacks=' . json_encode($_lp_packs, JSON_UNESCAPED_UNICODE) . ';';
    unset($_lp_packs);
    ?>
    </script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/time_ago.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/datetime.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/default.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/floating_pagination.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/customer_search.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/transactions/product_search.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/datefilter.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/export.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/trans_calc.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/pending_toast.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/autoDraft.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/transactions/common.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/core/thermal_print.js'); ?>"></script>
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/css/attachments.css'); ?>">
    <script type="text/javascript" src="<?php echo _assetV('/js/common/attachments.js'); ?>"></script>

    <?php $this->load->view('common/transactions/remove_cart_modal'); ?>
    <?php $this->load->view('common/modals/brand_picker_modal'); ?>
    <?php $this->load->view('common/modals/variant_picker_modal'); ?>
    <?php $this->load->view('common/transactions/trans_footer_script'); ?>
    <script type="text/javascript" src="<?php echo _assetV('/js/common/additional_charge_form.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/transactions/brand_picker.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo _assetV('/js/transactions/variant_picker.js'); ?>"></script>

</body>

</html>