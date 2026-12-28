<?php defined('BASEPATH') or exit('No direct script access allowed');

$_listFmt    = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_fyStart    = (int)($JwtData->GenSettings->FYStartMonth ?? 4);
$_curMonth   = (int)date('n');
$_curYear    = (int)date('Y');
$_fyFromYear = $_curMonth >= $_fyStart ? $_curYear : $_curYear - 1;
$_fyFrom     = sprintf('%04d-%02d-01', $_fyFromYear, $_fyStart);
$_from       = $this->input->get('from') ?: $_fyFrom;
$_to         = $this->input->get('to')   ?: date('Y-m-d');
$this->load->view('common/transactions/header'); ?>

<style>
.rpt-filter-bar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:8px 12px;border-bottom:1px solid #e2e8f0}
.rpt-filter-bar .btn{display:inline-flex;align-items:center;padding:6px 14px;font-size:var(--r2k-text-85);border-radius:8px}
.rpt-filter-group{display:flex;flex-direction:row;align-items:center;gap:8px}
.rpt-filter-label{font-size:var(--r2k-text-sm);font-weight:600;color:#64748b;white-space:nowrap}
.rpt-filter-control{min-width:200px}
.rpt-filter-date{width:150px}
.rpt-stat-card{background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:9px 12px;display:flex;align-items:center;gap:10px;transition:box-shadow .15s}
.rpt-stat-card:hover{box-shadow:0 2px 12px rgba(0,0,0,.07)}
.rpt-stat-icon{width:30px;height:30px;border-radius:8px;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.rpt-stat-icon i{font-size:.95rem}
.rpt-icon-blue{background:#dbeafe}.rpt-icon-blue i{color:#2563eb}
.rpt-icon-green{background:#dcfce7}.rpt-icon-green i{color:#16a34a}
.rpt-icon-red{background:#fee2e2}.rpt-icon-red i{color:#dc2626}
.rpt-icon-purple{background:#ede9fe}.rpt-icon-purple i{color:#7c3aed}
.rpt-stat-body{flex:1;min-width:0}
.rpt-stat-label{font-size:var(--r2k-text-sm);color:#64748b;font-weight:500;text-transform:uppercase;letter-spacing:.03em}
.rpt-stat-val{font-size:1rem;font-weight:700;color:#1e293b;margin-top:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.rpt-table-wrap{overflow-x:auto}
.rpt-table{width:100%;border-collapse:collapse;font-size:var(--r2k-text-82)}
.rpt-table thead th{background:#f8fafc;padding:10px 14px;font-size:var(--r2k-text-70);font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid #e2e8f0;white-space:nowrap;position:sticky;top:0;z-index:1}
.rpt-table tbody tr{border-bottom:1px solid #f1f5f9;transition:background .1s}
.rpt-table tbody tr:hover{background:#f8fafc}
.rpt-table td{padding:9px 14px;vertical-align:middle}
.rpt-table tfoot td{padding:9px 14px;font-weight:700;font-size:var(--r2k-text-82);background:#f8fafc;border-top:2px solid #e2e8f0}
.rpt-col-num{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
.rpt-col-num-hd{text-align:right}
.rpt-num-blue{color:#2563eb;font-weight:700}
.rpt-num-green{color:#16a34a;font-weight:700}
.rpt-num-red{color:#dc2626;font-weight:700}
.rpt-num-orange{color:#ea580c;font-weight:700}
.rpt-loading-cell{padding:48px 0!important;text-align:center}
.rpt-loading{display:flex;align-items:center;justify-content:center;color:#64748b;font-size:var(--r2k-text-85);gap:8px}
.rpt-empty{display:flex;flex-direction:column;align-items:center;padding:50px 20px;color:#94a3b8}
.rpt-empty i{font-size:2.5rem;margin-bottom:8px;opacity:.5}
.rpt-empty-title{font-size:var(--r2k-text-90);font-weight:600;color:#64748b;margin-bottom:4px}
.rpt-tbl-footer{display:flex;align-items:center;justify-content:space-between;padding:10px 14px;border-top:1px solid #e2e8f0;background:#f8fafc;font-size:var(--r2k-text-md);flex-wrap:wrap;gap:8px}
.rpt-footer-left{color:#64748b}
.rpt-footer-chip{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:8px;font-size:var(--r2k-text-78);font-weight:600}
.rpt-footer-chip-blue{background:#dbeafe;color:#1d4ed8}
.rpt-footer-chip-red{background:#fee2e2;color:#991b1b}
.cl-type-chip{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:6px;font-size:var(--r2k-text-sm);font-weight:600;white-space:nowrap}
.cl-type-invoice{background:#dbeafe;color:#1d4ed8}
.cl-type-return{background:#fef9c3;color:#854d0e}
.cl-type-payment{background:#dcfce7;color:#15803d}
.cl-ob-row td{background:#f0fdf4!important;font-style:italic;color:#15803d}
.cl-placeholder{display:flex;flex-direction:column;align-items:center;padding:36px 20px;color:#94a3b8}
.cl-placeholder i{font-size:3rem;margin-bottom:10px;opacity:.4}
.cl-placeholder-title{font-size:var(--r2k-text-90);font-weight:600;color:#64748b;margin-bottom:4px}
.cl-cust-wrap{position:relative}
.cl-cust-dropdown{position:absolute;top:100%;left:0;right:0;z-index:1050;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,.1);max-height:260px;overflow-y:auto;display:none;margin-top:2px}
.cl-cust-item{display:flex;align-items:center;gap:10px;padding:9px 14px;cursor:pointer;border-bottom:1px solid #f1f5f9}
.cl-cust-item:last-child{border-bottom:none}
.cl-cust-item:hover,.cl-cust-item:focus{background:#f8fafc}
.cl-cust-av{width:32px;height:32px;border-radius:50%;background:#dbeafe;color:#1d4ed8;font-size:.7rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cl-cust-info{flex:1;min-width:0}
.cl-cust-name{display:block;font-size:var(--r2k-text-85);font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cl-cust-meta{display:block;font-size:var(--r2k-text-78);color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cl-cust-empty,.cl-cust-loading{padding:14px;text-align:center;color:#94a3b8;font-size:var(--r2k-text-82)}
.cl-cust-clear{position:absolute;right:8px;top:50%;transform:translateY(-50%);border:none;background:none;color:#94a3b8;cursor:pointer;padding:2px 4px;line-height:1;z-index:2}
.cl-cust-clear:hover{color:#475569}
@media(prefers-color-scheme:dark){
    .cl-cust-dropdown{background:#1e293b;border-color:#334155}
    .cl-cust-item{border-color:#334155}
    .cl-cust-item:hover{background:#0f172a}
    .cl-cust-name{color:#f1f5f9}
}
:root[data-theme="dark"] .cl-cust-dropdown{background:#1e293b;border-color:#334155}
:root[data-theme="dark"] .cl-cust-item{border-color:#334155}
:root[data-theme="dark"] .cl-cust-item:hover{background:#0f172a}
:root[data-theme="dark"] .cl-cust-name{color:#f1f5f9}
.cl-print-hd{display:none;padding-bottom:14px;border-bottom:2px solid #1e293b;margin-bottom:16px}
.cl-ph-org-name{font-size:1.15rem;font-weight:700;color:#1e293b}
.cl-ph-org-meta{font-size:.8rem;color:#475569;margin-top:2px}
.cl-ph-report{font-size:.78rem;font-weight:600;color:#475569;text-transform:uppercase;letter-spacing:.05em;margin-top:10px}
.cl-ph-cust{font-size:.98rem;font-weight:600;color:#1e293b;margin-top:3px}
.cl-ph-period{font-size:.8rem;color:#64748b;margin-top:2px}
@media print {
    .apex-page-header,.rpt-filter-bar,.layout-menu,.apex-menu,.common-footer,
    .dropdown { display:none !important; }
    .rpt-table thead th { background:#f8fafc !important; -webkit-print-color-adjust:exact; }
    .cl-ob-row td { background:#f0fdf4 !important; -webkit-print-color-adjust:exact; }
    .cl-print-hd { display:block !important; }
    #clStatsRow { display:flex !important; }
}
@media(prefers-color-scheme:dark){
    .rpt-filter-bar{border-color:#334155}
    .rpt-stat-card{background:#1e293b;border-color:#334155}
    .rpt-stat-val{color:#f1f5f9}
    .rpt-table thead th{background:#0f172a;color:#94a3b8;border-color:#334155}
    .rpt-table tbody tr{border-color:#1e293b}
    .rpt-table tbody tr:hover,.rpt-table tfoot td,.rpt-tbl-footer{background:#0f172a}
    .rpt-tbl-footer{border-color:#334155}
    .cl-ob-row td{background:#052e16!important}
}
:root[data-theme="dark"] .rpt-filter-bar,.rpt-tbl-footer{border-color:#334155}
:root[data-theme="dark"] .rpt-stat-card{background:#1e293b;border-color:#334155}
:root[data-theme="dark"] .rpt-stat-val{color:#f1f5f9}
:root[data-theme="dark"] .rpt-table thead th{background:#0f172a;border-color:#334155}
:root[data-theme="dark"] .rpt-tbl-footer{background:#0f172a;border-color:#334155}
:root[data-theme="light"] .rpt-stat-card{background:#fff;border-color:#e2e8f0}
</style>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Customer Ledger',
                    'pageDescription' => 'Transaction-wise customer account statement',
                    'pageIconBg'      => '#dbeafe',
                    'pageIconColor'   => '#2563eb',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group cl-cust-wrap" style="flex:1;min-width:220px">
                                <div class="rpt-filter-label">Customer</div>
                                <div style="position:relative">
                                    <input type="text" id="clCustSearch" class="form-control rpt-filter-control" placeholder="Search customer…" autocomplete="off">
                                    <button id="clCustClear" class="cl-cust-clear d-none" type="button"><i class="ph ph-x"></i></button>
                                    <input type="hidden" id="clCustomerUID" value="0">
                                    <div id="clCustDropdown" class="cl-cust-dropdown"></div>
                                </div>
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="clFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="clFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="clToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="clTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="clApplyBtn">
                                <i class="ph ph-magnifying-glass me-1"></i>Apply
                            </button>
                            <div class="ms-auto d-flex align-items-center gap-2">
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Print-only org + customer header -->
                    <div class="cl-print-hd" id="clPrintHd">
                        <div class="cl-ph-org-name" id="clPhOrgName"></div>
                        <div class="cl-ph-org-meta" id="clPhOrgMeta"></div>
                        <div class="cl-ph-report">Customer Ledger</div>
                        <div class="cl-ph-cust" id="clPhCustName"></div>
                        <div class="cl-ph-period" id="clPhPeriod"></div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3" id="clStatsRow" style="display:none!important">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-wallet"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Opening Balance</div>
                                    <div class="rpt-stat-val" id="clStatOpening">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Debit (Invoices)</div>
                                    <div class="rpt-stat-val" id="clStatDebit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Credit (Payments)</div>
                                    <div class="rpt-stat-val" id="clStatCredit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-trend-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Closing Balance</div>
                                    <div class="rpt-stat-val" id="clStatClosing">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Ref No</th>
                                        <th class="rpt-col-num-hd">Debit</th>
                                        <th class="rpt-col-num-hd">Credit</th>
                                        <th class="rpt-col-num-hd">Balance</th>
                                    </tr>
                                </thead>
                                <tbody id="clTableBody">
                                    <tr><td colspan="7">
                                        <div class="cl-placeholder">
                                            <i class="ph ph-user-circle"></i>
                                            <div class="cl-placeholder-title">Select a customer to view ledger</div>
                                            <div style="font-size:var(--r2k-text-82)">Choose a customer and date range, then click Apply</div>
                                        </div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="clTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td class="rpt-col-num rpt-num-blue" id="clFtDebit"></td>
                                        <td class="rpt-col-num rpt-num-green" id="clFtCredit"></td>
                                        <td class="rpt-col-num rpt-num-red" id="clFtBalance"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="clTblFooter">
                            <div class="rpt-footer-left"><span id="clRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-blue">Debit: <span id="clFooterDebit"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-red">Balance: <span id="clFooterBalance"></span></span>
                            </div>
                        </div>
                    </div>
                    </div><!-- /px-3 -->
                </div>
                </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div><!-- /layout-page -->
    </div><!-- /layout-container -->
</div><!-- /layout-wrapper -->

        <?php $this->load->view('common/footer.php'); ?>

<script>
var _clInitFrom   = '<?php echo addslashes($_from); ?>';
var _clInitTo     = '<?php echo addslashes($_to); ?>';
var _clListFmt    = '<?php echo addslashes($_listFmt); ?>';
var _clOrgName    = <?php echo json_encode((string)($JwtData->Org->OrgName   ?? '')); ?>;
var _clOrgMobile  = <?php echo json_encode((string)($JwtData->Org->OrgMobile ?? '')); ?>;
var _clOrgBranch  = <?php echo json_encode((string)($JwtData->Org->BranchName ?? '')); ?>;
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/customer_ledger.js"></script>
