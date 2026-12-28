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

<style>
.sov-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 20px 0 32px;
}
@media (max-width: 1100px) { .sov-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px)  { .sov-grid { grid-template-columns: 1fr; } }

.sov-card {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #e9ecef;
    overflow: hidden;
    transition: box-shadow .15s;
}
.sov-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.07); }

.sov-card-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    background: var(--sov-bg);
    border-bottom: 1px solid #e9ecef;
}
.sov-card-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--sov-color);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.sov-card-title {
    font-weight: 600;
    font-size: 0.875rem;
    color: #1e293b;
}

.sov-card-body { padding: 8px 0; }

.sov-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 18px;
    color: #374151;
    font-size: 0.875rem;
    text-decoration: none;
    transition: background .12s, color .12s;
    cursor: pointer;
}
.sov-item:hover {
    background: #f8f9ff;
    color: #696cff;
    text-decoration: none;
}
.sov-item:hover .sov-item-icon { color: #696cff; }

.sov-item-icon {
    font-size: 1rem;
    color: #94a3b8;
    flex-shrink: 0;
    transition: color .12s;
}
.sov-item-disabled {
    opacity: .5;
    cursor: default;
    pointer-events: none;
}
.sov-badge {
    margin-left: auto;
    font-size: 0.625rem;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 20px;
    background: #fef3c7;
    color: #d97706;
    letter-spacing: .3px;
}

/* Dark mode */
[data-bs-theme="dark"] .sov-card { background: #2a2d3e; border-color: #3a3f55; }
[data-bs-theme="dark"] .sov-card-header { border-color: #3a3f55; }
[data-bs-theme="dark"] .sov-card-title { color: #e2e8f0; }
[data-bs-theme="dark"] .sov-item { color: #cbd5e1; }
[data-bs-theme="dark"] .sov-item:hover { background: rgba(99,102,241,.1); color: #818cf8; }
[data-bs-theme="dark"] .sov-item:hover .sov-item-icon { color: #818cf8; }
</style>
