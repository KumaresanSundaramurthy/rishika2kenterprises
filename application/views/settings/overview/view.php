<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php $this->load->view('common/apex/page_header', $this->pageData); ?>
                <div class="container-xxl flex-grow-1">

                    <?php
                    $groups = [
                        [
                            'title' => 'Organisation',
                            'icon'  => 'ph ph-buildings',
                            'color' => '#696cff',
                            'bg'    => '#eef2ff',
                            'items' => [
                                ['icon' => 'ph ph-buildings',    'label' => 'Organisation Profile',  'url' => 'organisation'],
                                ['icon' => 'ph ph-git-branch',   'label' => 'Branches',              'url' => 'branches'],
                                ['icon' => 'ph ph-credit-card',  'label' => 'Manage Subscription',   'url' => 'subscription/dashboard'],
                            ],
                        ],
                        [
                            'title' => 'Users & Access',
                            'icon'  => 'ph ph-users',
                            'color' => '#8b5cf6',
                            'bg'    => '#f3f0ff',
                            'items' => [
                                ['icon' => 'ph ph-users',                   'label' => 'Users',              'url' => 'users'],
                                ['icon' => 'ph ph-shield-check',            'label' => 'Roles & Permissions', 'url' => 'roles'],
                                ['icon' => 'ph ph-clock-counter-clockwise', 'label' => 'Activity Log',       'url' => 'activitylog'],
                            ],
                        ],
                        [
                            'title' => 'Setup & Configuration',
                            'icon'  => 'ph ph-gear-six',
                            'color' => '#f59e0b',
                            'bg'    => '#fffbeb',
                            'items' => [
                                ['icon' => 'ph ph-gear-six',      'label' => 'General Settings',    'url' => 'settings/generalsettings'],
                                ['icon' => 'ph ph-hash',          'label' => 'Transaction Prefix',  'url' => 'settings/prefixconfig'],
                                ['icon' => 'ph ph-plus-circle',   'label' => 'Additional Charges',  'url' => 'settings/additionalcharges'],
                                ['icon' => 'ph ph-funnel',         'label' => 'Cost Centers',         'url' => 'costcenters'],
                                ['icon' => 'ph ph-chat-text',     'label' => 'Message Templates',   'url' => 'settings/msgtemplates'],
                                ['icon' => 'ph ph-bank',          'label' => 'Bank Accounts',       'url' => 'settings/banks'],
                                ['icon' => 'ph ph-printer',       'label' => 'Thermal Print',       'url' => 'settings/thermalconfig'],
                            ],
                        ],
                        [
                            'title' => 'Customisation',
                            'icon'  => 'ph ph-palette',
                            'color' => '#10b981',
                            'bg'    => '#ecfdf5',
                            'items' => [
                                ['icon' => 'ph ph-palette',  'label' => 'Print Themes',   'url' => 'printthemes'],
                                ['icon' => 'ph ph-barcode',  'label' => 'Barcode Config', 'url' => 'barcodeconfig'],
                            ],
                        ],
                        [
                            'title' => 'HRMS',
                            'icon'  => 'ph ph-identification-badge',
                            'color' => '#0ea5e9',
                            'bg'    => '#f0f9ff',
                            'items' => [
                                ['icon' => 'ph ph-tree-structure',         'label' => 'Departments',  'url' => 'departments'],
                                ['icon' => 'ph ph-identification-badge',   'label' => 'Designations', 'url' => 'designations'],
                                ['icon' => 'ph ph-calendar-x',             'label' => 'Holidays',     'url' => 'holidays'],
                            ],
                        ],
                        [
                            'title' => 'Notifications',
                            'icon'  => 'ph ph-bell',
                            'color' => '#f43f5e',
                            'bg'    => '#fff1f2',
                            'items' => [
                                ['icon' => 'ph ph-bell',         'label' => 'All Notifications',  'url' => 'notifications'],
                                ['icon' => 'ph ph-bell-ringing', 'label' => 'Reminder Rules',     'url' => 'settings/reminders'],
                                ['icon' => 'ph ph-lightning',    'label' => 'Workflow Rules',     'url' => 'settings/workflowrules'],
                            ],
                        ],
                    ];
                    ?>

                    <div class="sov-grid">
                        <?php foreach ($groups as $group): ?>
                        <div class="sov-card">
                            <div class="sov-card-header" style="--sov-color:<?php echo $group['color']; ?>; --sov-bg:<?php echo $group['bg']; ?>;">
                                <span class="sov-card-icon"><i class="<?php echo $group['icon']; ?>"></i></span>
                                <span class="sov-card-title"><?php echo $group['title']; ?></span>
                            </div>
                            <div class="sov-card-body">
                                <?php foreach ($group['items'] as $item): ?>
                                <?php if (!empty($item['url'])): ?>
                                <a href="<?php echo site_url($item['url']); ?>" class="sov-item">
                                    <i class="<?php echo $item['icon']; ?> sov-item-icon"></i>
                                    <span><?php echo $item['label']; ?></span>
                                    <?php if (!empty($item['badge'])): ?>
                                    <span class="sov-badge"><?php echo $item['badge']; ?></span>
                                    <?php endif; ?>
                                </a>
                                <?php else: ?>
                                <div class="sov-item sov-item-disabled">
                                    <i class="<?php echo $item['icon']; ?> sov-item-icon"></i>
                                    <span><?php echo $item['label']; ?></span>
                                    <?php if (!empty($item['badge'])): ?>
                                    <span class="sov-badge"><?php echo $item['badge']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>


