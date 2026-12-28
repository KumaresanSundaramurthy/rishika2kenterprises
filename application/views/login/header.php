<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Sign In'; ?> &#8212; <?php echo getSiteConfiguration()->ShortName; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='7' fill='%23182A25'/><text x='16' y='22.5' font-family='Georgia,serif' font-size='18' font-weight='700' text-anchor='middle' fill='%23F6F3ED'>R</text></svg>" type="image/svg+xml">
    <link rel="icon" href="/images/logo/favicon_io/favicon.ico?v=2" type="image/x-icon">
    <link rel="apple-touch-icon" href="/images/logo/favicon_io/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#182A25">
    <meta name="theme-color" media="(max-width: 767px)" content="#009b68">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="R2K ERP">
    <script defer src="/assets/js/pwa-register.js"></script>

    <!-- Upstash REST client config (global keys only - no org prefix on public pages) -->
    <meta name="upstash-url"    content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_URL')   ?: '') ?>">
    <meta name="upstash-token"  content="<?= htmlspecialchars(getenv('UPSTASH_REDIS_REST_TOKEN') ?: '') ?>">
    <meta name="app-org-prefix" content="">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/fill/style.css" />

    <!-- Auth CSS -->
    <link rel="stylesheet" href="/assets/css/login.css?v=<?= file_exists(FCPATH.'assets/css/login.css') ? filemtime(FCPATH.'assets/css/login.css') : time() ?>" />

    <!-- jQuery -->
    <script src="/assets/vendor/libs/jquery/jquery.js"></script>

<!-- Visitor tracking is disabled: the tracker script is not loaded and no visit data is sent to the services endpoint. -->

    <link rel="stylesheet" href="/assets/css/global-scrollbar.css?v=<?php echo file_exists(FCPATH . 'assets/css/global-scrollbar.css') ? filemtime(FCPATH . 'assets/css/global-scrollbar.css') : time(); ?>" />
</head>

<body>
