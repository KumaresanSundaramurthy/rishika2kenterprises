<?php defined('BASEPATH') or exit('No direct script access allowed');
/* Outputs active org Google Font link, desktop theme CSS, and optional custom accent hex CSS. */
?>
<?php if (!empty($_appFontUrl)): ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="r2k-active-font-link" rel="stylesheet" href="<?php echo htmlspecialchars($_appFontUrl, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
    <link rel="stylesheet" href="<?php echo _assetV('/assets/css/app-themes.css'); ?>" media="(min-width: 992px)">
<?php if (!empty($_isCustomAccentHex)):
    $_hx = ltrim($_appAccent, '#');
    $_r  = hexdec(substr($_hx, 0, 2));
    $_g  = hexdec(substr($_hx, 2, 2));
    $_b  = hexdec(substr($_hx, 4, 2));
    $_lin = function (int $v): float {
        $s = $v / 255.0;
        return $s <= 0.03928 ? $s / 12.92 : pow(($s + 0.055) / 1.055, 2.4);
    };
    $_lum = 0.2126 * $_lin($_r) + 0.7152 * $_lin($_g) + 0.0722 * $_lin($_b);
    $_btnInk = ((1.05 / ($_lum + 0.05)) >= (($_lum + 0.05) / 0.058)) ? '#ffffff' : '#0b0f14';
    $_hr = max(0, $_r - 22);
    $_hg = max(0, $_g - 22);
    $_hb = max(0, $_b - 22);
?>

<?php endif; ?>
