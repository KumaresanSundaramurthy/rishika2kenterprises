<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!doctype html>
<?php
$_htmlLang = (isset($JwtData) && !empty($JwtData->User->UILanguage)) ? $JwtData->User->UILanguage : 'en';
$_rtlLangs = ['ar', 'he', 'fa', 'ur'];
$_htmlDir  = in_array($_htmlLang, $_rtlLangs) ? 'rtl' : 'ltr';
?>
<html lang="<?php echo $_htmlLang; ?>" dir="<?php echo $_htmlDir; ?>">

<head>
    <meta charset="utf-8">
    <title><?php echo getSiteConfiguration()->ShortName; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
$_tk = '';
if (isset($JwtData)) {
    $_tk = strtolower($JwtData->Org->OrgToken ?? '');
}
$_env       = defined('ENVIRONMENT') ? ENVIRONMENT : 'production';
$_envFlag   = ($_env === 'production') ? '' : 'S';
$_orgPrefix = $_tk ? ($_envFlag !== '' ? $_tk . '-' . $_envFlag : $_tk) : '';
unset($_tk, $_env, $_envFlag);
?>
    <meta name="upstash-url"    content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_URL')   ?: '') ?>">
    <meta name="upstash-token"  content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_TOKEN') ?: '') ?>">
    <meta name="app-org-prefix" content="<?= htmlspecialchars($_orgPrefix) ?>">
<?php unset($_orgPrefix); ?>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='7' fill='%23206bc4'/><text x='16' y='22.5' font-family='system-ui' font-size='17' font-weight='800' text-anchor='middle' fill='%23fff'>R</text></svg>" type="image/svg+xml">
    <link rel="icon" href="/images/logo/favicon_io/favicon.ico?v=2" type="image/x-icon">
    <link rel="apple-touch-icon" href="/images/logo/favicon_io/apple-touch-icon.png">
    <meta name="theme-color" content="#206bc4">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/fonts/public-sans/public-sans.css'); ?>" />
<?php if (isset($_htmlLang) && $_htmlLang === 'ta'): ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil:wght@400;600;700&display=swap">
<?php endif; ?>

    <!-- Phosphor Icons -->
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/fill/style.css" />

    <!-- Tabler CSS -->
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/tabler/tabler.min.css'); ?>">

    <!-- Third-party component CSS (kept — all Bootstrap 5 compatible) -->
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/flatpickr/flatpickr.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/sweetalert2/sweetalert2.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/select2/select2.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/dropzone/dropzone.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/quill/typography.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/quill/katex.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/libs/quill/editor.css'); ?>">

    <!-- Apex Theme + Tabler App overrides (versioned) -->
    <link rel="stylesheet" href="<?php echo _assetV('/css/apex-theme.css'); ?>">
    <link rel="stylesheet" href="<?php echo _assetV('/assets/css/tabler-app.css'); ?>">

    <!-- Page CSS placeholder -->

</head>
<body class="antialiased">

<div class="wrapper">
