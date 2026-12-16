<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
    /** @var CI_Controller&object{uri:CI_URI,input:CI_Input} $CI */
    $CI = &get_instance();
    $ControllerName = get_class($CI);

    $firstSeg  = strtolower($CI->uri->segment(1) ?? '');
    $secondSeg = strtolower($CI->uri->segment(2) ?? '');

    $_ciUriPath      = $CI->uri->uri_string();
    $_rawQuery       = $CI->input->server('QUERY_STRING') ?? '';
    $currentPathFull = strtolower($_ciUriPath . ($_rawQuery ? '?' . $_rawQuery : ''));

    $UserMainModule = $this->redisservice->getUserCache('menus')    ?? [];
    $UserSubModule  = $this->redisservice->getUserCache('submenus') ?? [];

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
?>

<!-- Tabler Sidebar (folded by default, expands on hover) -->
<aside class="navbar navbar-vertical" data-bs-theme="dark">

    <!-- Brand -->
    <a href="<?= site_url('dashboard') ?>" class="navbar-brand">
        <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" width="30" height="30"
             alt="<?php echo strtoupper(getSiteConfiguration()->MenuName); ?>">
        <span class="app-brand-text"><?php echo strtoupper(getSiteConfiguration()->MenuName); ?></span>
    </a>

    <!-- Module nav -->
    <ul id="ModulesMenuBar" class="navbar-nav <?php echo $isSettingsPage ? 'd-none' : ''; ?>">

        <!-- Dashboard -->
        <li class="nav-item menu-item <?php echo $ControllerName === 'Dashboard' ? 'active' : ''; ?>">
            <a href="<?= site_url('dashboard') ?>" class="nav-link menu-link" data-label="Dashboard">
                <i class="ph ph-house menu-icon"></i>
                <span class="nav-link-title">Dashboard</span>
            </a>
        </li>

        <?php if (count($UserMainModule) > 0):
            $lastSettings    = count($UserMainModule) - 1;
            $menuActiveFound = false;
            foreach ($UserMainModule as $MMKey => $MMVal):
                if ($MMKey === $lastSettings) continue;

                $SubMenuData  = count($UserSubModule) > 0 ? filterByMainMenuUID($UserSubModule, $MMVal->MainMenuUID) : [];
                $isDirectLink = !empty($MMVal->IsDirectLink);
                $directUrl    = $isDirectLink ? site_url(ltrim($MMVal->DirectUrl ?? '', '/')) : null;
                $leafSubMenus = array_values(array_filter($SubMenuData, fn($sm) => empty($sm->IsParent)));
                $isMenuActive = !$menuActiveFound && ($isDirectLink
                    ? ($firstSeg === strtolower(ltrim($MMVal->DirectUrl ?? '', '/')))
                    : in_array($firstSeg, array_map('strtolower', array_column($leafSubMenus, 'ControllerName'))));
                if ($isMenuActive) $menuActiveFound = true;
                $_mmIcon = $MMVal->MainMenuPhosphorIcon ?? '';
                $_mmName = htmlspecialchars($MMVal->MainMenuName);
        ?>
        <li class="nav-item menu-item <?php echo $isMenuActive ? 'active' : ''; ?>">
            <?php if ($isDirectLink): ?>
                <a href="<?php echo htmlspecialchars($directUrl); ?>" class="nav-link menu-link" data-label="<?php echo $_mmName; ?>">
                    <i class="<?php echo htmlspecialchars($_mmIcon); ?> menu-icon"></i>
                    <span class="nav-link-title"><?php echo $_mmName; ?></span>
                </a>
            <?php else: ?>
                <a href="javascript:void(0);" class="nav-link menu-link menu-toggle" data-label="<?php echo $_mmName; ?>">
                    <i class="<?php echo htmlspecialchars($_mmIcon); ?> menu-icon"></i>
                    <span class="nav-link-title"><?php echo $_mmName; ?></span>
                </a>
                <?php if (count($SubMenuData) > 0): ?>
                <ul class="menu-sub">
                    <?php $this->globalservice->renderSubMenu($ControllerName, $SubMenuData, null, $currentPathFull); ?>
                </ul>
                <?php endif; ?>
            <?php endif; ?>
        </li>
        <?php endforeach; endif; ?>

    </ul><!-- /#ModulesMenuBar -->

    <!-- Settings nav -->
    <ul id="SettingsMenuBar" class="navbar-nav <?php echo $isSettingsPage ? '' : 'd-none'; ?>">

        <li class="nav-item menu-item">
            <a href="javascript:void(0);" id="SettingsBackMenuBarBtn" class="nav-link menu-link" data-label="Back">
                <i class="ph ph-arrow-left menu-icon"></i>
                <span class="nav-link-title">Back to Menu</span>
            </a>
        </li>

        <?php
            $SubMenuData = [];
            if (count($UserSubModule) > 0) {
                $SubMenuData = filterByMainMenuUID($UserSubModule, $UserMainModule[count($UserMainModule) - 1]->MainMenuUID);
            }
            $topItems = array_values(array_filter($SubMenuData, fn($sm) => empty($sm->ParentSubMenuUID)));
            usort($topItems, fn($a, $b) => ($a->Sorting ?? 0) <=> ($b->Sorting ?? 0));
            foreach ($topItems as $item):
                $_smIconClass = $item->SubMenuPhosphorIcon ?? '';
                $smName = htmlspecialchars($item->SubMenuName);
                if (!empty($item->IsParent)):
                    $isAnyChildActive = $this->globalservice->hasActiveDescendant($SubMenuData, $item->SubMenuUID, $ControllerName, $currentPathFull);
                    $liClass = $isAnyChildActive ? 'nav-item menu-item open active' : 'nav-item menu-item';
        ?>
        <li class="<?php echo $liClass; ?>">
            <a href="javascript:void(0);" class="nav-link menu-link menu-toggle" data-label="<?php echo $smName; ?>">
                <?php if ($_smIconClass): ?><i class="<?php echo htmlspecialchars($_smIconClass); ?> menu-icon"></i><?php endif; ?>
                <span class="nav-link-title"><?php echo $smName; ?></span>
            </a>
            <ul class="menu-sub">
                <?php $this->globalservice->renderSubMenu($ControllerName, $SubMenuData, $item->SubMenuUID, $currentPathFull); ?>
            </ul>
        </li>
        <?php
                else:
                    $itemPath = strtolower(ltrim($item->UrlPath ?? $item->ControllerName, '/'));
                    $isActive = (strpos($itemPath, '?') !== false)
                        ? ($itemPath === $currentPathFull)
                        : ($itemPath === strtok($currentPathFull, '?'));
                    $liClass  = $isActive ? 'nav-item menu-item active' : 'nav-item menu-item';
                    $href     = $isActive ? 'javascript:void(0);' : site_url($itemPath);
        ?>
        <li class="<?php echo $liClass; ?>">
            <a href="<?php echo $href; ?>" class="nav-link menu-link" data-label="<?php echo $smName; ?>">
                <?php if ($_smIconClass): ?><i class="<?php echo htmlspecialchars($_smIconClass); ?> menu-icon"></i><?php endif; ?>
                <span class="nav-link-title"><?php echo $smName; ?></span>
            </a>
        </li>
        <?php
                endif;
            endforeach;
        ?>

    </ul><!-- /#SettingsMenuBar -->

    <!-- Pinned Settings button -->
    <div class="mt-auto <?php echo $isSettingsPage ? 'd-none' : ''; ?>">
        <ul class="navbar-nav">
            <li class="nav-item menu-item">
                <a href="javascript:void(0);" id="SettingsMenuBarBtn" class="nav-link menu-link" data-label="Settings">
                    <i class="ph ph-gear menu-icon"></i>
                    <span class="nav-link-title">Settings</span>
                </a>
            </li>
        </ul>
    </div>

</aside>
<!-- / Tabler Sidebar -->
