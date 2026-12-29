<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if (!(isset($JwtData->GenSettings->StatsDefaultOpen) ? (bool)$JwtData->GenSettings->StatsDefaultOpen : true)): ?>

<?php endif; ?>
<?php
$_icon = !empty($pageIcon) ? $pageIcon : (!empty($PageIcon) ? $PageIcon : 'ph ph-file');
$_iconBg  = (isset($pageIconBg)      && $pageIconBg)      ? $pageIconBg      : ((isset($PageIconBg)      ? $PageIconBg      : '') ?: '#eef2ff');
$_iconClr = (isset($pageIconColor)   && $pageIconColor)   ? $pageIconColor   : ((isset($PageIconColor)   ? $PageIconColor   : '') ?: '#696cff');
$_title   = (isset($pageTitle)       && $pageTitle)       ? $pageTitle       : ((isset($PageTitle)       ? $PageTitle       : '') ?: 'Page');
$_desc    = (isset($pageDescription) && $pageDescription) ? $pageDescription : (isset($PageDescription)  ? $PageDescription  : '');
$_backUrl = (isset($pageBackUrl) && $pageBackUrl) ? $pageBackUrl : (isset($PageBackUrl) ? $PageBackUrl : '');
/* Prepend base_url for root-relative paths (e.g. '/reports') so /app prefix is preserved */
if ($_backUrl && $_backUrl[0] === '/') { $_backUrl = rtrim(base_url(), '/') . $_backUrl; }

// ── Quick Access palette data — built once at render, zero AJAX on open ──────
$_qaMenus    = $this->redisservice->getUserCache('menus')    ?? [];
$_qaSubMenus = $this->redisservice->getUserCache('submenus') ?? [];
$_qaData = [];
foreach ($_qaMenus as $_qaMM) {
    if (empty($_qaMM->MainMenuUID)) continue;
    $_leaves = [];
    foreach ($_qaSubMenus as $_qaSM) {
        if ($_qaSM->MainMenuUID != $_qaMM->MainMenuUID) continue;
        if (!empty($_qaSM->IsParent))                   continue;
        $_smName = $_qaSM->SubMenuName ?? ($_qaSM->Name  ?? '');
        if (empty($_smName))                            continue;
        $_smIcon = $_qaSM->SubMenuPhosphorIcon ?? '';
        $_smUrl  = $_qaSM->UrlPath     ?? ($_qaSM->ControllerName ?? '');
        $_leaves[] = ['name' => $_smName, 'icon' => trim($_smIcon), 'url' => '/' . ltrim($_smUrl, '/')];
    }
    if (empty($_leaves)) continue;
    $_qaData[] = ['name' => $_qaMM->MainMenuName ?? '', 'icon' => trim($_qaMM->MainMenuPhosphorIcon ?? 'ph ph-grid-four'), 'modules' => $_leaves];
}
?>
<script>window._APEX_QA_DATA=<?php echo json_encode($_qaData, JSON_UNESCAPED_UNICODE); ?>;</script>

<?php if (!empty($IsInGrace)): ?>
<div class="r2k-grace-banner">
    <i class="ph ph-warning r2k-grace-banner-icon"></i>
    <span class="r2k-grace-banner-text">
        <strong>Your subscription has expired.</strong>
        You are in a grace period &mdash;
        <?php if ((int)$GraceDaysRemaining > 0): ?>
            <strong><?php echo (int)$GraceDaysRemaining; ?> day<?php echo (int)$GraceDaysRemaining > 1 ? 's' : ''; ?></strong> remaining before access is locked.
        <?php else: ?>
            access will be locked soon.
        <?php endif; ?>
    </span>
    <a href="<?= site_url('subscription/dashboard') ?>" class="r2k-grace-banner-btn">Renew Now</a>
</div>
<?php endif; ?>

<div class="apex-page-header">
    <div class="apex-page-header-left">
        <!-- Hamburger — mobile only; hooks into template's sidebar toggle -->
        <button class="apex-mobile-menu-btn layout-menu-toggle" type="button" title="Menu">
            <i class="ph ph-list"></i>
        </button>
        <?php if (!empty($_backUrl)): ?>
        <a href="<?php echo htmlspecialchars($_backUrl, ENT_QUOTES); ?>" class="apex-back-btn" title="Back">
            <i class="ph ph-arrow-left"></i>
        </a>
        <?php endif; ?>
        <div class="apex-page-icon" style="background:<?php echo $_iconBg; ?>;">
            <i class="<?php echo $_icon; ?>" style="color:<?php echo $_iconClr; ?>;"></i>
        </div>
        <div>
            <h5 class="apex-page-title mb-0"><?php echo htmlspecialchars($_title); ?></h5>
            <?php if (!empty($_desc)): ?>
            <div class="apex-page-desc"><?php echo htmlspecialchars($_desc); ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="apex-page-header-right">
        <?php if (!empty($pageHeaderActions)): ?>
            <?php echo $pageHeaderActions; ?>
            <div class="apex-nav-divider"></div>
        <?php endif; ?>
        <!-- Quick Access trigger -->
        <button class="apex-header-search-btn" id="apexHeaderSearch" type="button">
            <i class="ph ph-magnifying-glass"></i>
            <span><?php echo 'Search or go to a module'; ?>...</span>
            <kbd class="apex-header-search-kbd">Ctrl K</kbd>
        </button>
        <div class="apex-nav-divider"></div>
        <!-- Quick Create -->
        <div class="apex-qc-wrap">
            <button class="apex-qc-btn" id="apexQuickCreateBtn" type="button" title="Quick Create">
                <i class="ph ph-plus"></i>
            </button>
            <div class="apex-qc-dropdown" id="apexQcDropdown">
                <?php
                /* Build active controller set from user's cached submenus */
                $_qcActive = [];
                foreach ($_qaSubMenus as $_sm) {
                    $p = explode('/', ltrim($_sm->UrlPath ?? '', '/'));
                    if (!empty($p[0])) $_qcActive[$p[0]] = true;
                }
                $_qcHas = static function(string $ctrl) use ($_qcActive): bool {
                    return isset($_qcActive[$ctrl]);
                };
                $_salesCol    = $_qcHas('quotations') || $_qcHas('proformainvoices') || $_qcHas('salesorders') || $_qcHas('invoices') || $_qcHas('deliverychallans') || $_qcHas('salesreturns');
                $_purchaseCol = $_qcHas('purchaseorders') || $_qcHas('purchases') || $_qcHas('purchasereturns');
                $_partyCol    = $_qcHas('customers') || $_qcHas('vendors') || $_qcHas('products');
                $_accountCol  = $_qcHas('expenses') || $_qcHas('indirectincome');
                ?>
                <div class="apex-qc-grid">
                    <?php if ($_salesCol): ?>
                    <div class="apex-qc-col apex-qc-col--sales">
                        <div class="apex-qc-col-header">
                            <div class="apex-qc-col-icon"><i class="ph ph-receipt"></i></div>
                            <span class="apex-qc-col-label">Sales</span>
                        </div>
                        <?php if ($_qcHas('quotations')): ?><a href="<?= site_url('quotations/create') ?>" class="apex-qc-item"><i class="ph ph-notepad"></i>Quotation</a><?php endif; ?>
                        <?php if ($_qcHas('proformainvoices')): ?><a href="<?= site_url('proformainvoices/create') ?>" class="apex-qc-item"><i class="ph ph-file-magnifying-glass"></i>Proforma Invoice</a><?php endif; ?>
                        <?php if ($_qcHas('salesorders')): ?><a href="<?= site_url('salesorders/create') ?>" class="apex-qc-item"><i class="ph ph-shopping-cart-simple"></i>Sales Order</a><?php endif; ?>
                        <?php if ($_qcHas('invoices')): ?><a href="<?= site_url('invoices/create') ?>" class="apex-qc-item"><i class="ph ph-receipt"></i>Invoice</a><?php endif; ?>
                        <?php if ($_qcHas('deliverychallans')): ?><a href="<?= site_url('deliverychallans/create') ?>" class="apex-qc-item"><i class="ph ph-package"></i>Delivery Challan</a><?php endif; ?>
                        <?php if ($_qcHas('salesreturns')): ?><a href="<?= site_url('salesreturns/create') ?>" class="apex-qc-item"><i class="ph ph-arrow-counter-clockwise"></i>Sales Return</a><?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($_purchaseCol): ?>
                    <div class="apex-qc-col apex-qc-col--purchase">
                        <div class="apex-qc-col-header">
                            <div class="apex-qc-col-icon"><i class="ph ph-shopping-bag"></i></div>
                            <span class="apex-qc-col-label">Purchase</span>
                        </div>
                        <?php if ($_qcHas('purchaseorders')): ?><a href="<?= site_url('purchaseorders/create') ?>" class="apex-qc-item"><i class="ph ph-list-bullets"></i>Purchase Order</a><?php endif; ?>
                        <?php if ($_qcHas('purchases')): ?><a href="<?= site_url('purchases/create') ?>" class="apex-qc-item"><i class="ph ph-shopping-bag"></i>Purchase</a><?php endif; ?>
                        <?php if ($_qcHas('purchasereturns')): ?><a href="<?= site_url('purchasereturns/create') ?>" class="apex-qc-item"><i class="ph ph-arrows-left-right"></i>Purchase Return</a><?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($_partyCol): ?>
                    <div class="apex-qc-col apex-qc-col--party">
                        <div class="apex-qc-col-header">
                            <div class="apex-qc-col-icon"><i class="ph ph-users-three"></i></div>
                            <span class="apex-qc-col-label">Party</span>
                        </div>
                        <?php if ($_qcHas('customers')): ?><a href="<?= site_url('customers') ?>?action=create" class="apex-qc-item" data-qc-page="customers"><i class="ph ph-user-plus"></i>Customer</a><?php endif; ?>
                        <?php if ($_qcHas('vendors')): ?><a href="<?= site_url('vendors') ?>?action=create" class="apex-qc-item" data-qc-page="vendors"><i class="ph ph-storefront"></i>Vendor</a><?php endif; ?>
                        <?php if ($_qcHas('products')): ?>
                        <div class="apex-qc-subsection">
                            <div class="apex-qc-sub-header">
                                <div class="apex-qc-sub-icon"><i class="ph ph-cube"></i></div>
                                <span class="apex-qc-sub-label">Inventory</span>
                            </div>
                            <a href="<?= site_url('products') ?>?action=create" class="apex-qc-item" data-qc-page="products"><i class="ph ph-cube"></i>Product</a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($_accountCol): ?>
                    <div class="apex-qc-col apex-qc-col--accounting">
                        <div class="apex-qc-col-header">
                            <div class="apex-qc-col-icon"><i class="ph ph-wallet"></i></div>
                            <span class="apex-qc-col-label">Accounting</span>
                        </div>
                        <?php if ($_qcHas('expenses')): ?><a href="<?= site_url('expenses/create') ?>" class="apex-qc-item"><i class="ph ph-money"></i>Expense</a><?php endif; ?>
                        <?php if ($_qcHas('indirectincome')): ?><a href="<?= site_url('indirectincome') ?>?action=create" class="apex-qc-item"><i class="ph ph-trend-up"></i>Indirect Income</a><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- Language Switcher (hidden — remove d-none to re-enable) -->
        <?php $_apexLang = $JwtData->User->UILanguage ?? 'en'; ?>
        <div class="apex-lang-wrap d-none" id="apexLangWrap">
            <button class="apex-lang-trigger" id="apexLangBtn" type="button"
                    title="<?php echo 'Language'; ?>">
                <span class="apex-lang-label"><?php echo $_apexLang === 'ta' ? 'த' : 'En'; ?></span>
                <i class="ph ph-caret-down apex-lang-caret"></i>
            </button>
            <div class="apex-lang-dropdown" id="apexLangDropdown">
                <button class="apex-lang-option <?php echo $_apexLang === 'en' ? 'active' : ''; ?>" data-lang="en" type="button">
                    <span class="apex-lang-opt-name">English</span>
                    <i class="ph ph-check apex-lang-check"></i>
                </button>
                <button class="apex-lang-option <?php echo $_apexLang === 'ta' ? 'active' : ''; ?>" data-lang="ta" type="button">
                    <span class="apex-lang-opt-name">தமிழ்</span>
                    <i class="ph ph-check apex-lang-check"></i>
                </button>
            </div>
        </div>
        <!-- Help -->
        <button class="apex-nav-btn" id="apexHelpBtn" title="<?php echo 'Help'; ?>" type="button">
            <i class="ph ph-question"></i>
        </button>
        <!-- Notifications -->
        <div class="apex-notif-wrap" id="apexNotifWrap">
            <button class="apex-nav-btn" id="apexNotifBtn" title="<?php echo 'Notifications'; ?>" type="button">
                <i class="ph ph-bell"></i>
                <span class="apex-notif-badge" id="apexNotifCount" style="display:none;">0</span>
            </button>
            <div class="apex-notif-drawer" id="apexNotifDrawer" style="display:none;">
                <div class="apex-notif-drawer-header">
                    <span class="apex-notif-drawer-title"><?php echo 'Notifications'; ?></span>
                    <button class="apex-notif-mark-all" id="apexNotifMarkAll" type="button"><?php echo 'Mark all read'; ?></button>
                </div>
                <div class="apex-notif-list" id="apexNotifList">
                    <div class="apex-notif-empty" id="apexNotifEmpty" style="display:none;">
                        <i class="ph ph-bell-slash"></i>
                        <span><?php echo 'No notifications'; ?></span>
                    </div>
                </div>
            </div>
        </div>
        <!-- User Dropdown -->
        <div class="apex-user-wrap" id="apexUserWrap">
            <button class="apex-user-btn" id="apexUserBtn" type="button">
                <?php if (!empty($JwtData->User->UserImage)): ?>
                    <img src="<?php echo htmlspecialchars(avatarUrl($JwtData->User->UserImage), ENT_QUOTES); ?>"
                         alt="<?php echo htmlspecialchars($JwtData->User->FirstName); ?>"
                         class="apex-user-avatar"
                         onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                    <div class="apex-user-initials d-none">
                        <?php echo strtoupper(substr($JwtData->User->FirstName, 0, 1) . substr($JwtData->User->LastName ?? '', 0, 1)); ?>
                    </div>
                <?php else: ?>
                    <div class="apex-user-initials">
                        <?php echo strtoupper(substr($JwtData->User->FirstName, 0, 1) . substr($JwtData->User->LastName ?? '', 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <div class="apex-user-text">
                    <div class="apex-user-name"><?php echo htmlspecialchars($JwtData->User->FirstName . ' ' . ($JwtData->User->LastName ?? '')); ?></div>
                    <div class="apex-user-role"><?php echo htmlspecialchars($JwtData->User->RoleName ?? ''); ?></div>
                </div>
                <i class="ph ph-caret-down apex-user-caret"></i>
            </button>
            <div class="apex-user-dropdown" id="apexUserDropdown">
                <div class="apex-user-dd-header">
                    <div class="apex-user-dd-name"><?php echo htmlspecialchars($JwtData->User->FirstName . ' ' . ($JwtData->User->LastName ?? '')); ?></div>
                    <?php $_ddOrgLogo = !empty($JwtData->Org->OrgLogo) ? avatarUrl($JwtData->Org->OrgLogo) : ''; ?>
                    <div class="apex-dd-org-row">
                        <?php if (!empty($_ddOrgLogo)): ?>
                            <img src="<?php echo htmlspecialchars($_ddOrgLogo, ENT_QUOTES); ?>"
                                 alt="<?php echo htmlspecialchars($JwtData->Org->OrgName ?? ''); ?>"
                                 class="apex-dd-org-avatar"
                                 onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                            <div class="apex-dd-org-initials d-none"><?php echo strtoupper(substr($JwtData->Org->OrgName ?? 'O', 0, 1)); ?></div>
                        <?php else: ?>
                            <div class="apex-dd-org-initials"><?php echo strtoupper(substr($JwtData->Org->OrgName ?? 'O', 0, 1)); ?></div>
                        <?php endif; ?>
                        <span class="apex-user-dd-org"><?php echo htmlspecialchars($JwtData->Org->OrgName ?? ''); ?></span>
                    </div>
                    <?php
                    $_llOn = $JwtData->User->LastLoginOn ?? null;
                    if (!empty($_llOn)):
                        $_llTs = viewPageDateTimeFormat($_llOn, $JwtData->User->Timezone ?? 'UTC', 2);
                    ?>
                    <div class="apex-user-dd-lastlogin">
                        <span class="apex-user-dd-ll-label"><?php echo 'Last login'; ?></span>
                        <span class="apex-user-dd-ll-time"><i class="ph ph-clock"></i><?php echo $_llTs->formatted; ?></span>
                        <?php if (!empty($JwtData->User->LastLoginDevice ?? null)): ?>
                        <span class="apex-user-dd-ll-device"><?php echo htmlspecialchars(mb_strimwidth($JwtData->User->LastLoginDevice, 0, 42, '…')); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="apex-user-dd-divider"></div>
                <a href="<?= site_url('settings/profile') ?>" class="apex-user-dd-item">
                    <i class="ph ph-user"></i> <?php echo 'My Profile'; ?>
                </a>
                <a href="<?= site_url('settings/generalsettings') ?>" class="apex-user-dd-item">
                    <i class="ph ph-gear"></i> <?php echo 'Settings'; ?>
                </a>
                <button class="apex-user-dd-item ChangePasswordBtn" type="button">
                    <i class="ph ph-lock"></i> <?php echo 'Change Password'; ?>
                </button>
                <div class="apex-user-dd-divider"></div>
                <a href="<?= site_url('logout') ?>" class="apex-user-dd-item apex-user-dd-logout">
                    <i class="ph ph-power"></i> <?php echo 'Log Out'; ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($SubscriptionModalType)): ?>
<div class="modal fade" id="subReminderModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content r2k-sub-modal r2k-sub-modal--<?= htmlspecialchars($SubscriptionModalType) ?>">
            <div class="modal-body r2k-sub-modal-body">
                <?php if ($SubscriptionModalType === 'expiring_soon'): ?>
                    <div class="r2k-sub-modal-icon r2k-sub-modal-icon--blue">
                        <i class="ph ph-clock-countdown"></i>
                    </div>
                    <div class="r2k-sub-modal-title">Subscription Expiring Soon</div>
                    <div class="r2k-sub-modal-text">
                        <?php if ((int)$SubscriptionModalDays === 0): ?>
                            Your subscription expires <strong>today</strong>.
                        <?php elseif ((int)$SubscriptionModalDays === 1): ?>
                            Your subscription expires <strong>tomorrow</strong>.
                        <?php else: ?>
                            Your subscription expires in <strong><?= (int)$SubscriptionModalDays ?> days</strong>.
                        <?php endif; ?>
                        Renew now to avoid any interruption.
                    </div>
                <?php else: ?>
                    <div class="r2k-sub-modal-icon r2k-sub-modal-icon--orange">
                        <i class="ph ph-warning-circle"></i>
                    </div>
                    <div class="r2k-sub-modal-title">Subscription Expired</div>
                    <div class="r2k-sub-modal-text">
                        Your subscription has expired.
                        <?php if ((int)$SubscriptionModalDays > 0): ?>
                            You have <strong><?= (int)$SubscriptionModalDays ?> day<?= (int)$SubscriptionModalDays > 1 ? 's' : '' ?></strong>
                            remaining in your grace period before access is locked.
                        <?php else: ?>
                            Your access will be locked soon.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="r2k-sub-modal-actions">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Remind Me Later</button>
                    <a href="<?= site_url('subscription/dashboard') ?>" class="btn btn-sm r2k-sub-modal-renew-btn">Renew Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ── Quick Access Modal ────────────────────────────────────────────────── -->
<div class="apex-qa-overlay" id="apexQuickAccessModal">
    <div class="r2k-qs-box">
        <!-- Header: title + subtitle + close -->
        <div class="r2k-qs-header">
            <div>
                <div class="r2k-qs-title"><?php echo 'Quick Access'; ?></div>
                <div class="r2k-qs-subtitle"><?php echo 'Search or go to any module'; ?></div>
            </div>
            <button class="r2k-qs-close" id="apexQuickAccessClose" type="button" title="Close">
                <i class="ph ph-x"></i>
            </button>
        </div>
        <!-- Search bar with Ctrl K badge -->
        <div class="r2k-qs-search-row">
            <i class="ph ph-magnifying-glass r2k-qs-search-icon"></i>
            <input type="text" id="apexQuickSearchInput" class="r2k-qs-search-input"
                   placeholder="<?php echo 'Search or go to a module'; ?>..." autocomplete="off" spellcheck="false">
            <span class="r2k-qs-kbd-badge"><kbd>Ctrl</kbd><kbd>K</kbd></span>
        </div>
        <div class="r2k-qs-body" id="apexQABody">
            <!-- built by ApexHeader on DOMReady -->
        </div>
        <div class="r2k-qs-footer">
            <i class="ph ph-lightbulb r2k-qs-footer-tip-icon"></i>
            <span><?php echo 'Tip: Press Ctrl K anywhere to open Quick Access'; ?></span>
            <span class="r2k-qs-footer-sep"></span>
            <span><kbd>ESC</kbd> to close</span>
        </div>
    </div>
</div>
