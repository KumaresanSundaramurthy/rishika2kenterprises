<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
    /** @var CI_Controller&object{uri:CI_URI,input:CI_Input} $CI */
    $CI = &get_instance();
    $ControllerName = get_class($CI);

    $firstSeg  = strtolower($CI->uri->segment(1) ?? '');
    $secondSeg = strtolower($CI->uri->segment(2) ?? '');

    /* Use CI3's uri_string() — already stripped of base URL path (e.g. no leading /app/).
       REQUEST_URI includes the server subfolder (/app/settings/...) which never matches
       the plain paths stored in SubMenusTbl.UrlPath. */
    $_ciUriPath      = $CI->uri->uri_string();          // e.g. 'settings/profile'
    $_rawQuery       = $CI->input->server('QUERY_STRING') ?? '';
    $currentPathFull = strtolower($_ciUriPath . ($_rawQuery ? '?' . $_rawQuery : ''));

    $UserMainModule = $this->redisservice->getUserCache('menus')    ?? [];
    $UserSubModule  = $this->redisservice->getUserCache('submenus') ?? [];

    /* Cache miss — rebuild from DB and re-store with full session TTL */
    if (empty($UserMainModule) || empty($UserSubModule)) {
        $JwtData  = $CI->pageData['JwtData'] ?? null;
        $roleUID  = (int)($JwtData->User->RoleUID    ?? 0);
        $orgUID   = (int)($JwtData->Org->OrgUID      ?? 0);
        $userUID  = (int)($JwtData->User->UserUID    ?? 0);
        $orgToken = $JwtData->Org->OrgToken ?? '';
        $ttl      = (int)(getenv('LOGIN_EXPIRE_SECS') ?: 7200);
        if ($roleUID && $orgUID && $userUID) {
            $CI->load->model('login_model');
            $menuRes    = $CI->login_model->getRoleMainMenus($roleUID, $orgUID, $orgToken);
            $subMenuRes = $CI->login_model->getRoleSubMenus($roleUID, $orgUID, $orgToken);
            $UserMainModule = !$menuRes->Error    ? ($menuRes->Data    ?? []) : [];
            $UserSubModule  = !$subMenuRes->Error ? ($subMenuRes->Data ?? []) : [];
            $CI->redisservice->setUserCache('menus',    $userUID, $UserMainModule, $ttl, $orgToken);
            $CI->redisservice->setUserCache('submenus', $userUID, $UserSubModule,  $ttl, $orgToken);
        }
    }

    /* Determine if the current page belongs to the Settings section.
       Check every leaf-submenu URL under the last MainMenu entry (Settings),
       so pages like subscription/dashboard are correctly treated as settings pages. */
    $_settingsSubMenuData = (!empty($UserMainModule) && !empty($UserSubModule))
        ? filterByMainMenuUID($UserSubModule, $UserMainModule[count($UserMainModule) - 1]->MainMenuUID)
        : [];
    $_settingsPaths = [];
    foreach ($_settingsSubMenuData as $_sm) {
        if (!empty($_sm->IsParent)) continue;
        $_p = strtolower(ltrim($_sm->UrlPath ?? $_sm->ControllerName ?? '', '/'));
        if ($_p) $_settingsPaths[] = strtok($_p, '?');
    }
    $isSettingsPage = $firstSeg === 'settings' || in_array(strtok($currentPathFull, '?'), $_settingsPaths);
    $currentSettingsController = $isSettingsPage ? ucfirst($secondSeg) : null;
?>

<!-- Menu -->
<?php
    $_CI_sidebar  = $CI->pageData['JwtData']->GenSettings->appSidebar ?? 'dark';
    $_lightSidebars = ['light', 'light-warm', 'light-tint'];
    $_sidebarBsTheme = in_array($_CI_sidebar, $_lightSidebars, true) ? 'light' : 'dark';
?>
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme d-flex flex-column" data-bs-theme="<?= $_sidebarBsTheme ?>" style="height: 100vh;">
    <div class="app-brand demo">
        <a href="<?= site_url('dashboard') ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" width="30px;" height="30px;" alt="<?php echo strtoupper(getSiteConfiguration()->MenuName); ?>" />
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2"><?php echo strtoupper(getSiteConfiguration()->MenuName); ?></span>
        </a>
        <a href="javascript: void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ph ph-caret-left align-middle menu-toggle-desktop-icon"></i>
            <i class="ph ph-x align-middle menu-toggle-mobile-icon"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>


    <ul id="ModulesMenuBar" class="menu-inner py-1 flex-grow-1 overflow-auto <?php echo $isSettingsPage ? 'd-none' : ''; ?>">

        <!-- Dashboard -->
        <li class="menu-item <?php echo $ControllerName == "Dashboard" ? 'active' : ''; ?>">
            <a href="<?= site_url('dashboard') ?>" class="menu-link">
                <i class="menu-icon tf-icons ph ph-house"></i>
                <div data-i18n="Main Menu">Dashboard</div>
            </a>
        </li>


        <?php if (count($UserMainModule) > 0) {
            $lastSettings    = count($UserMainModule) - 1;
            $menuActiveFound = false; // ensure only ONE main menu item is ever highlighted
            foreach ($UserMainModule as $MMKey => $MMVal) {

                if ($MMKey === $lastSettings) continue;

                $SubMenuData  = (count($UserSubModule) > 0) ? filterByMainMenuUID($UserSubModule, $MMVal->MainMenuUID) : [];
                $isDirectLink = !empty($MMVal->IsDirectLink);
                $directUrl    = $isDirectLink ? site_url(ltrim($MMVal->DirectUrl ?? '', '/')) : null;

                // Only leaf (non-parent) submenu items represent actual pages — parent/group items
                // can carry a ControllerName that falsely matches another page's controller.
                $leafSubMenus = array_values(array_filter($SubMenuData, fn($sm) => empty($sm->IsParent)));

                // Use $firstSeg (URL path) for matching; lowercase both sides for reliability.
                // Stop after the first match so only one main menu item is ever active.
                // A sub-menu may point to a route slug instead of the module's controller name
                // (for example, packing-list => packinglists). Match both so its parent opens.
                $leafRouteKeys = array_values(array_unique(array_filter(array_map(function ($sm) {
                    $routePath = strtolower(strtok(ltrim($sm->UrlPath ?? $sm->ControllerName ?? '', '/'), '?'));
                    $controller = strtolower($sm->ControllerName ?? '');
                    return $routePath !== '' ? $routePath : $controller;
                }, $leafSubMenus))));
                $isMenuActive = !$menuActiveFound && ($isDirectLink
                    ? ($firstSeg === strtolower(ltrim($MMVal->DirectUrl ?? '', '/')))
                    : in_array($firstSeg, $leafRouteKeys));
                if ($isMenuActive) $menuActiveFound = true;
                ?>

                <!-- All Pages -->
                <li class="menu-item <?php echo $isMenuActive ? ($isDirectLink ? 'active' : 'active open') : ''; ?>">
                    <?php
                        $_mmIcon = $MMVal->MainMenuPhosphorIcon ?? '';
                    ?>
                    <?php if ($isDirectLink): ?>
                        <a href="<?php echo htmlspecialchars($directUrl); ?>" class="menu-link">
                            <i class="menu-icon tf-icons <?php echo htmlspecialchars($_mmIcon); ?>"></i>
                            <div data-i18n="<?php echo $MMVal->MainMenuName; ?>"><?php echo $MMVal->MainMenuName; ?></div>
                        </a>
                    <?php else: ?>
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons <?php echo htmlspecialchars($_mmIcon); ?>"></i>
                            <div data-i18n="<?php echo $MMVal->MainMenuName; ?>"><?php echo $MMVal->MainMenuName; ?></div>
                        </a>
                        <?php if (count($SubMenuData) > 0): ?>
                        <ul class="menu-sub">
                            <?php $this->globalservice->renderSubMenu($ControllerName, $SubMenuData, null, $currentPathFull); ?>
                        </ul>
                        <?php endif; ?>
                    <?php endif; ?>
                </li>

        <?php }
        } ?>


    </ul>

    <ul id="SettingsMenuBar" style="margin-top: 0 !important;" class="menu-inner py-1 flex-grow-1 overflow-auto <?php echo $isSettingsPage ? '' : 'd-none'; ?>">

        <li class="menu-item">
            <a href="javascript: void(0);" id="SettingsBackMenuBarBtn" class="menu-link backtodashboard-btn d-flex align-items-center">
                <i class="menu-icon tf-icons ph ph-arrow-left"></i>
                <div data-i18n="Main Menu">Back to Menu</div>
            </a>
        </li>

    <?php
        $SubMenuData = [];
        if (count($UserSubModule) > 0) {
            $SubMenuData = filterByMainMenuUID($UserSubModule, $UserMainModule[count($UserMainModule) - 1]->MainMenuUID);
        }
        $topItems = array_values(array_filter($SubMenuData, function($sm) { return empty($sm->ParentSubMenuUID); }));
        usort($topItems, fn($a, $b) => ($a->Sorting ?? 0) <=> ($b->Sorting ?? 0));
        foreach ($topItems as $item):
            $_smIconClass = $item->SubMenuPhosphorIcon ?? '';
            $icon = !empty($_smIconClass) ? '<i class="menu-icon tf-icons ' . htmlspecialchars($_smIconClass) . '"></i>' : '';
            $hasChildren = !empty(array_filter($SubMenuData, fn($sm) => $sm->ParentSubMenuUID == $item->SubMenuUID));
            if (!empty($item->IsParent) && $hasChildren):
                $isAnyChildActive = $this->globalservice->hasActiveDescendant($SubMenuData, $item->SubMenuUID, $ControllerName, $currentPathFull);
                $liClass = $isAnyChildActive ? 'menu-item open active' : 'menu-item';
    ?>
            <li class="<?php echo $liClass; ?>">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <?php echo $icon; ?>
                    <div data-i18n="<?php echo htmlspecialchars($item->SubMenuName); ?>"><?php echo htmlspecialchars($item->SubMenuName); ?></div>
                </a>
                <ul class="menu-sub">
                    <?php $this->globalservice->renderSubMenu($ControllerName, $SubMenuData, $item->SubMenuUID, $currentPathFull); ?>
                </ul>
            </li>
    <?php
            else:
                $itemPath = strtolower(ltrim($item->UrlPath ?? $item->ControllerName, '/'));
                /* If the stored path has no query string, match on path only so that
                   tab-suffixed URLs (e.g. settings/profile?tab=personal) still highlight. */
                $isActive = (strpos($itemPath, '?') !== false)
                    ? ($itemPath === $currentPathFull)
                    : ($itemPath === strtok($currentPathFull, '?'));
                $liClass  = $isActive ? 'menu-item active' : 'menu-item';
                $href     = $isActive ? 'javascript:void(0);' : site_url($itemPath);
    ?>
            <li class="<?php echo $liClass; ?>">
                <a href="<?php echo $href; ?>" class="menu-link">
                    <?php echo $icon; ?>
                    <div data-i18n="<?php echo htmlspecialchars($item->SubMenuName); ?>"><?php echo htmlspecialchars($item->SubMenuName); ?></div>
                </a>
            </li>
    <?php
            endif;
        endforeach;
    ?>

    </ul>

    <!-- Pinned Settings button — lives outside the scrollable UL so it is
         always visible at the bottom. Hidden on Settings pages because the
         SettingsMenuBar already shows a Back button there.                -->
    <div class="menu-settings-pinned <?php echo $isSettingsPage ? 'd-none' : ''; ?>">
        <ul class="menu-inner" style="flex-direction:column; block-size:auto; flex:0 0 auto;">
            <li class="menu-item">
                <a href="<?php echo site_url('settings'); ?>" id="SettingsMenuBarBtn" class="menu-link">
                    <i class="menu-icon tf-icons ph ph-gear"></i>
                    <div data-i18n="Settings">Settings</div>
                </a>
            </li>
        </ul>
    </div>

    <!-- Static profile card — always at the bottom of the sidebar -->
    <?php
    $_mpInitials = strtoupper(
        substr($JwtData->User->FirstName ?? '', 0, 1) .
        substr($JwtData->User->LastName  ?? '', 0, 1)
    );
    $_mpName = htmlspecialchars(trim(($JwtData->User->FirstName ?? '') . ' ' . ($JwtData->User->LastName ?? '')));
    $_mpRole = htmlspecialchars($JwtData->User->RoleName ?? '');
    $_mpImg  = !empty($JwtData->User->UserImage) ? htmlspecialchars(avatarUrl($JwtData->User->UserImage), ENT_QUOTES) : '';
    ?>
    <div class="menu-profile-card">
        <div class="menu-profile-left">
            <?php if ($_mpImg): ?>
                <img src="<?php echo $_mpImg; ?>" alt="" class="menu-profile-img"
                     onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                <div class="menu-profile-initials d-none"><?php echo $_mpInitials; ?></div>
            <?php else: ?>
                <div class="menu-profile-initials"><?php echo $_mpInitials; ?></div>
            <?php endif; ?>
            <div class="menu-profile-info">
                <div class="menu-profile-name"><?php echo $_mpName; ?></div>
                <div class="menu-profile-role"><?php echo $_mpRole; ?></div>
            </div>
        </div>
        <div class="menu-profile-actions">
            <a href="<?= site_url('settings/profile') ?>" class="menu-profile-action" title="My Profile">
                <i class="ph ph-user-circle"></i>
            </a>
            <a href="<?= site_url('logout') ?>" class="menu-profile-action menu-profile-logout" title="Log Out">
                <i class="ph ph-sign-out"></i>
            </a>
        </div>
    </div>

</aside>
<!-- / Menu -->