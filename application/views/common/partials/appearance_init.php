<?php defined('BASEPATH') or exit('No direct script access allowed');
/* Shared resolver for org-wide font & desktop theme attributes (used by both ERP headers). */
$_appFontMap = [
    'public-sans'       => '',
    'plus-jakarta-sans' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap',
    'inter'             => 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
    'dm-sans'           => 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap',
    'manrope'           => 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap',
];

$_gsObj      = isset($JwtData) ? ($JwtData->GenSettings ?? null) : null;
$_appFont    = $_gsObj->fontFamily ?? 'public-sans';
if (!array_key_exists($_appFont, $_appFontMap)) { $_appFont = 'public-sans'; }
$_appFontUrl = $_appFontMap[$_appFont];

$_allowedAppThemes = [
    'light-indigo', 'light-emerald', 'light-sapphire', 'light-obsidian', 'light-plum',
    'moderate-linen', 'moderate-sage', 'moderate-slate', 'moderate-lavender', 'moderate-nordic',
    'dark-midnight', 'dark-carbon', 'dark-ocean', 'dark-graphite', 'dark-velvet',
];
$_allowedAppAccents  = ['', 'indigo', 'emerald', 'sapphire', 'violet', 'teal', 'amber', 'rose', 'obsidian'];
$_allowedAppSidebars = ['dark', 'tinted', 'light', 'light-warm', 'light-tint', 'moderate-grey', 'moderate-soft', 'dark-deep', 'dark-tinted'];
$_allowedAppDensity  = ['compact', 'comfortable', 'spacious'];
$_allowedAppRadii    = ['sharp', 'default', 'rounded'];
$_allowedAppSurfaces = ['elevated', 'bordered', 'flat'];
$_allowedAppFontSizes = [11, 12, 13, 14, 15, 16, 17, 18];

$_appTheme   = $_gsObj->appTheme   ?? 'light-indigo';
$_appAccent  = trim((string)($_gsObj->appAccent ?? ''));
$_appSidebar = $_gsObj->appSidebar ?? 'dark';
$_appDensity = $_gsObj->appDensity ?? 'comfortable';
$_appRadius  = $_gsObj->appRadius  ?? 'default';
$_appSurface = $_gsObj->appSurface ?? 'elevated';
$_appFontSize = (int)($_gsObj->appFontSize ?? 13);

if (!in_array($_appTheme, $_allowedAppThemes, true))     { $_appTheme = 'light-indigo'; }
if (!in_array($_appSidebar, $_allowedAppSidebars, true)) { $_appSidebar = 'dark'; }
if (!in_array($_appDensity, $_allowedAppDensity, true))  { $_appDensity = 'comfortable'; }
if (!in_array($_appRadius, $_allowedAppRadii, true))     { $_appRadius = 'default'; }
if (!in_array($_appSurface, $_allowedAppSurfaces, true)) { $_appSurface = 'elevated'; }
if (!in_array($_appFontSize, $_allowedAppFontSizes, true)) { $_appFontSize = 13; }

$_isCustomAccentHex = (bool)preg_match('/^#[0-9a-fA-F]{6}$/', $_appAccent);
if (!$_isCustomAccentHex && !in_array($_appAccent, $_allowedAppAccents, true)) { $_appAccent = ''; }

$_appThemeMode = str_starts_with($_appTheme, 'dark-')
    ? 'dark'
    : (str_starts_with($_appTheme, 'moderate-') ? 'moderate' : 'light');
$_bsThemeAttr = $_appThemeMode === 'dark' ? 'dark' : 'light';

$_htmlAppearanceAttrs =
    'data-bs-theme="' . $_bsThemeAttr . '"'
    . ' data-app-font="' . htmlspecialchars($_appFont, ENT_QUOTES, 'UTF-8') . '"'
    . ' data-app-theme="' . htmlspecialchars($_appTheme, ENT_QUOTES, 'UTF-8') . '"'
    . ' data-theme-mode="' . $_appThemeMode . '"'
    . ((!$_isCustomAccentHex && $_appAccent !== '') ? ' data-app-accent="' . htmlspecialchars($_appAccent, ENT_QUOTES, 'UTF-8') . '"' : '')
    . ' data-app-sidebar="' . htmlspecialchars($_appSidebar, ENT_QUOTES, 'UTF-8') . '"'
    . ' data-app-density="' . htmlspecialchars($_appDensity, ENT_QUOTES, 'UTF-8') . '"'
    . ' data-app-radius="' . htmlspecialchars($_appRadius, ENT_QUOTES, 'UTF-8') . '"'
    . ' data-app-surface="' . htmlspecialchars($_appSurface, ENT_QUOTES, 'UTF-8') . '"'
    . ' data-app-font-size="' . $_appFontSize . '"';

/* Every authenticated ERP header includes this partial, so the saved org font
   size applies app-wide. 13px maps to the existing 16px root (a no-op). */
$_appRootFontSize = rtrim(rtrim(number_format(16 * ($_appFontSize / 13), 4, '.', ''), '0'), '.');
$_htmlAppearanceAttrs .= ' style="--bs-root-font-size:' . $_appRootFontSize . 'px;--bs-menu-width:224px;--bs-menu-collapsed-width:68px"';
