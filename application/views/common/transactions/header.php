<?php
defined('BASEPATH') or exit('No direct script access allowed');
$_mobileTheme = isset($JwtData) ? ($JwtData->GenSettings->MobileTheme ?? 'classic') : 'classic';
if (!in_array($_mobileTheme, ['classic', 'ocean', 'violet', 'sunset'], true)) { $_mobileTheme = 'classic'; }
include APPPATH . 'views/common/partials/appearance_init.php';
?>
<!doctype html>
<html lang="en" class="layout-compact layout-menu-fixed" data-layout="horizontal" data-topbar="dark" data-sidebar-size="lg" data-sidebar="light" data-sidebar-image="none" data-preloader="disable" dir="ltr" data-skin="default" data-assets-path="/assets/" data-template="vertical-menu-template" data-mobile-theme="<?php echo htmlspecialchars($_mobileTheme, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $_htmlAppearanceAttrs; ?>>
<head>

    <meta charset="utf-8">
    <title><?php echo getSiteConfiguration()->ShortName; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
<?php
    $_jwt_user  = isset($JwtData) ? ($JwtData->Org ?? null) : null;
    $_tk        = strtolower($_jwt_user->OrgToken ?? '');
    $_env       = defined('ENVIRONMENT') ? ENVIRONMENT : 'production';
    $_envFlag   = ($_env === 'production') ? '' : 'S';
    $_orgPrefix = $_tk ? ($_envFlag !== '' ? $_tk . '-' . $_envFlag : $_tk) : '';
    unset($_jwt_user, $_tk, $_env, $_envFlag);
?>
    <meta name="upstash-url"    content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_URL')   ?: '') ?>">
    <meta name="upstash-token"  content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_TOKEN') ?: '') ?>">
    <meta name="app-org-prefix" content="<?= htmlspecialchars($_orgPrefix) ?>">

<?php unset($_orgPrefix); ?>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='7' fill='%23696cff'/><text x='16' y='22.5' font-family='system-ui' font-size='17' font-weight='800' text-anchor='middle' fill='%23fff'>R</text></svg>" type="image/svg+xml">
    <link rel="icon" href="/images/logo/favicon_io/favicon.ico?v=2" type="image/x-icon">
    <link rel="apple-touch-icon" href="/images/logo/favicon_io/apple-touch-icon.png">
    <meta name="theme-color" content="#696cff">

    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/fonts/public-sans/public-sans.css'); ?>" />

    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" />

    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/pickr/pickr-themes.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/css/core.css'); ?>" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/css/theme-default.css'); ?>" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/css/transactions.css'); ?>" />

    <link rel="stylesheet" href="<?php echo _assetV('/assets/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?php echo _assetV('/assets/css/core.css'); ?>" />

    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css'); ?>" />
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/flatpickr/flatpickr.css'); ?>" />
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/sweetalert2/sweetalert2.css'); ?>">

    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/quill/typography.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/quill/katex.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/quill/editor.css'); ?>">

    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/select2/select2.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/dropzone/dropzone.css'); ?>">

    <!-- Transaction theme (versioned) -->
    <link rel="stylesheet" href="<?php echo _assetV('/css/transactions-theme.css'); ?>">

    <!-- Apex Theme (versioned) -->
    <link rel="stylesheet" href="<?php echo _assetV('/css/apex-theme.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/css/mobile-themes.css'); ?>">
<?php include APPPATH . 'views/common/partials/appearance_assets.php'; ?>

    <!-- Helpers -->
    <script src="/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <script src="/assets/vendor/libs/pickr/pickr.js"></script>
    <script src="/assets/vendor/js/template-customizer.js"></script>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?php echo _assetV('/assets/js/config.js'); ?>"></script>
    

    <link rel="stylesheet" href="/assets/css/global-scrollbar.css?v=<?php echo file_exists(FCPATH . 'assets/css/global-scrollbar.css') ? filemtime(FCPATH . 'assets/css/global-scrollbar.css') : time(); ?>" />
</head>
<body>
<?php
$_hideNavOnTransForm = (int)(isset($JwtData) ? ($JwtData->TransSettings->HideNavOnTransForm ?? 0) : 0);
// Only apply on create/edit form pages, not on view/detail pages.
if ($_hideNavOnTransForm) {
    $_ci     = &get_instance();
    $_method = strtolower($_ci->router->fetch_method());
    $_hideNavOnTransForm = (
        strpos($_method, 'create') === 0 ||
        strpos($_method, 'edit')   === 0 ||
        strpos($_method, 'add')    === 0 ||
        strpos($_method, 'update') === 0
    ) ? 1 : 0;
    unset($_ci, $_method);
}
?>
<?php if ($_hideNavOnTransForm): ?>
<style>
#layout-menu { display: none !important; }
.layout-page  { margin-left: 0 !important; padding-left: 0 !important; }
</style>
<?php endif; unset($_hideNavOnTransForm); ?>
