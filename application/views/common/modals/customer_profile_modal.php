<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- ── Customer Profile Modal ──────────────────────────────────────────────── -->
<div class="modal fade" id="customerProfileModal" tabindex="-1"
     aria-labelledby="cpModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable profile-modal-dialog">
        <div class="modal-content" style="min-height:520px;">

            <!-- ── Modal Header (vtm-banner theme) ──────────────────────── -->
            <div class="vtm-banner flex-shrink-0"
                 style="--vtm-color:#696cff;--vtm-bg:#eff0ff;--vtm-icon-bg:rgba(105,108,255,.18);">
                <div class="cp-profile-hero-bg" aria-hidden="true">
                    <div class="cp-profile-hero-layer is-active"></div>
                    <div class="cp-profile-hero-layer"></div>
                </div>
                <div class="vtm-banner-inner">
                    <div class="vtm-banner-left">
                        <div class="vtm-banner-icon">
                            <span id="cpAvatarInitials" class="cp-avatar-initials">?</span>
                        </div>
                        <div>
                            <div class="vtm-doc-number" id="cpModalTitle">Customer Profile</div>
                            <div class="vtm-doc-meta" id="cpModalSubtitle"></div>
                        </div>
                    </div>
                    <div class="vtm-banner-right">
                        <!-- Single Transaction dropdown replaces individual shortcut buttons -->
                        <div class="dropdown">
                            <button type="button"
                                    class="btn btn-sm btn-primary cp-qa-btn dropdown-toggle"
                                    id="cpTxDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="ph ph-plus me-1"></i>Transaction
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="cpTxDropdown">
                                <li><h6 class="dropdown-header r2k-text-xs" style="letter-spacing:.04em">SALES</h6></li>
                                <li><a class="dropdown-item cp-tx-dd-item" href="javascript:void(0);" data-route="/invoices/create">
                                    <i class="ph ph-file me-2 text-primary"></i>Invoice</a></li>
                                <li><a class="dropdown-item cp-tx-dd-item" href="javascript:void(0);" data-route="/quotations/create">
                                    <i class="ph ph-file me-2 text-warning"></i>Quotation</a></li>
                                <li><a class="dropdown-item cp-tx-dd-item" href="javascript:void(0);" data-route="/salesorders/create">
                                    <i class="ph ph-shopping-cart me-2 text-info"></i>Sales Order</a></li>
                                <li><a class="dropdown-item cp-tx-dd-item" href="javascript:void(0);" data-route="/proformainvoices/create">
                                    <i class="ph ph-clipboard me-2 text-secondary"></i>Proforma Invoice</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item cp-tx-dd-item" href="javascript:void(0);" data-route="/payments/create">
                                    <i class="ph ph-currency-circle-dollar me-2 text-success"></i>Record Payment</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item cp-tx-dd-item" href="javascript:void(0);" data-route="/deliverychallans/create">
                                    <i class="ph ph-package me-2 text-secondary"></i>Delivery Challan</a></li>
                                <li><a class="dropdown-item cp-tx-dd-item" href="javascript:void(0);" data-route="/salesreturns/create">
                                    <i class="ph ph-arrow-u-up-left me-2 text-danger"></i>Sales Return</a></li>
                            </ul>
                        </div>
                        <?php if (($RoleModuleActions['edit'] ?? 1) != 0): ?>
                        <div class="cp-qa-sep"></div>
                        <button type="button" class="vtm-edit-btn" id="cpBtnEdit">
                            <i class="ph ph-note-pencil"></i>Edit
                        </button>
                        <?php endif; ?>
                        <button type="button" class="vtm-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ph ph-x"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ── Tab Nav ────────────────────────────────────────────────── -->
            <div class="px-3 border-bottom flex-shrink-0" id="cpTabNav"
                 style="background:#fff;overflow-x:auto;white-space:nowrap;">
                <ul class="nav nav-tabs border-bottom-0 flex-nowrap">
                    <li class="nav-item">
                        <a class="nav-link cp-tab-link active px-3" id="cpTab_overview"
                           data-tab="overview" href="javascript:void(0);">
                            <i class="ph ph-user-circle me-1"></i>Overview
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link cp-tab-link px-3" id="cpTab_transactions"
                           data-tab="transactions" href="javascript:void(0);">
                            <i class="ph ph-receipt me-1"></i>Transactions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link cp-tab-link px-3" id="cpTab_statement"
                           data-tab="statement" href="javascript:void(0);">
                            <i class="ph ph-file me-1"></i>Statement
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link cp-tab-link px-3" id="cpTab_notes"
                           data-tab="notes" href="javascript:void(0);">
                            <i class="ph ph-note me-1"></i>Notes
                        </a>
                    </li>
                </ul>
            </div>

            <!-- ── Tab Content ────────────────────────────────────────────── -->
            <div class="modal-body p-0" id="cpTabContent">
                <div class="cp-tab-pane d-block" id="cpTabContent_overview"></div>
                <div class="cp-tab-pane d-none"  id="cpTabContent_transactions"></div>
                <div class="cp-tab-pane d-none"  id="cpTabContent_statement"></div>
                <div class="cp-tab-pane d-none"  id="cpTabContent_notes"></div>
            </div>

        </div>
    </div>
</div>
