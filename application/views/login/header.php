<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!doctype html>
<html lang="en" data-layout="horizontal" data-topbar="dark" data-sidebar-size="lg" data-sidebar="light" data-sidebar-image="none" data-preloader="disable" dir="ltr" data-skin="default" data-assets-path="/assets/" data-template="vertical-menu-template" data-bs-theme="light">

<head>

    <meta charset="utf-8">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Sign In'; ?> &#8212; <?php echo getSiteConfiguration()->ShortName; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='7' fill='%23696cff'/><text x='16' y='22.5' font-family='system-ui' font-size='17' font-weight='800' text-anchor='middle' fill='%23fff'>R</text></svg>" type="image/svg+xml">
    <link rel="icon" href="/images/logo/favicon_io/favicon.ico?v=2" type="image/x-icon">
    <link rel="apple-touch-icon" href="/images/logo/favicon_io/apple-touch-icon.png">
    <meta name="theme-color" content="#696cff">

    <!-- Upstash REST client config (global keys only — no org prefix on public pages) -->
    <meta name="upstash-url"    content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_URL')   ?: '') ?>">
    <meta name="upstash-token"  content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_TOKEN') ?: '') ?>">
    <meta name="app-org-prefix" content="">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="/assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="/assets/vendor/libs/pickr/pickr-themes.css">
    <link rel="stylesheet" href="/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Authentication Page CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />

    <!-- Page CSS -->

    <!-- jQuery — loaded here so inline scripts in views have $ available -->
    <script src="/assets/vendor/libs/jquery/jquery.js"></script>

    <!-- Helpers -->
    <script src="/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer + layout padding suppressed on auth pages -->
    <style>
    .template-customizer-open-btn,.template-customizer{display:none!important;}
    html,body{padding:0!important;margin:0!important;}
    </style>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="/assets/js/config.js"></script>

</head>

<body>