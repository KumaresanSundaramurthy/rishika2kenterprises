<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today      = date('Y-m-d');
$_listFmt    = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_formFmt    = $JwtData->GenSettings->FormDateFormat ?? 'd-m-Y';
$_initDate   = $_initDate   ?? $_today;
$_initSearch = $_initSearch ?? '';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Day Book',
                    'pageDescription' => 'All transactions recorded on a given date',
                    'pageIconBg'      => '#f0ebff',
                    'pageIconColor'   => '#7c3aed',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <!-- ── Summary Cards ──────────────────────────────────── -->
                    <div class="row g-3 mb-3" id="dbSummaryRow">
                        <div class="col-6 col-md-3">
                            <div class="db-stat-card">
                                <div class="db-stat-icon db-stat-icon-purple"><i class="ph ph-list-bullets"></i></div>
                                <div class="db-stat-body">
                                    <div class="db-stat-label"><?php echo 'Total Entries'; ?></div>
                                    <div class="db-stat-val" id="statTotal">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="db-stat-card">
                                <div class="db-stat-icon db-stat-icon-green"><i class="ph ph-receipt"></i></div>
                                <div class="db-stat-body">
                                    <div class="db-stat-label"><?php echo 'Sales (Invoiced)'; ?></div>
                                    <div class="db-stat-val" id="statSales">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="db-stat-card">
                                <div class="db-stat-icon db-stat-icon-blue"><i class="ph ph-arrow-circle-down"></i></div>
                                <div class="db-stat-body">
                                    <div class="db-stat-label"><?php echo 'Collections'; ?></div>
                                    <div class="db-stat-val" id="statCollections">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="db-stat-card">
                                <div class="db-stat-icon db-stat-icon-emerald"><i class="ph ph-trend-up"></i></div>
                                <div class="db-stat-body">
                                    <div class="db-stat-label"><?php echo 'Net Cash Flow'; ?></div>
                                    <div class="db-stat-val" id="statNet">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── Main Card ──────────────────────────────────────── -->
                    <div class="card">

                        <!-- ── Filter Row ─────────────────────────────────── -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap<?php echo $_initSearch ? ' is-expanded r2k-search-active' : ''; ?>" id="dbSearchWrap">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="dbSearch" placeholder="<?php echo 'Party name or serial no…'; ?>"
                                       value="<?php echo htmlspecialchars($_initSearch, ENT_QUOTES); ?>"
                                       autocomplete="off">
                                <i class="ph ph-x r2k-clear<?php echo $_initSearch ? '' : ' d-none'; ?>" id="dbSearchClear"></i>
                            </div>
                            <div class="db-date-wrap" id="dbDateWrap">
                                <i class="ph ph-calendar-blank db-date-icon"></i>
                                <input type="text" id="dbDateDisplay" class="db-date-input" readonly />
                                <input type="hidden" id="dbDate" value="<?php echo htmlspecialchars($_initDate, ENT_QUOTES); ?>" />
                            </div>
                            <button class="btn btn-sm btn-outline-primary db-today-btn" id="dbTodayBtn"><?php echo 'Today'; ?></button>
                            <a href="javascript:void(0);" id="dbTypeFilterBtn" class="apex-filter-btn" title="Filter by Transaction Type">
                                <i class="ph ph-squares-four me-1"></i><span id="dbTypeFilterLabel"><?php echo 'All Types'; ?></span>
                            </a>
                            <div class="apex-filter-spacer"></div>
                            <?php $this->load->view('common/partials/export_btn'); ?>
                        </div>

                        <!-- ── Table ──────────────────────────────────────── -->
                        <div class="db-table-wrap">
                            <table class="db-table" id="dbTable">
                                <thead>
                                    <tr>
                                        <th class="db-th-time"><?php echo 'Time'; ?></th>
                                        <th class="db-th-ptype"><?php echo 'Party Type'; ?></th>
                                        <th class="db-th-party"><?php echo 'Party Details'; ?></th>
                                        <th class="db-th-type"><?php echo 'Transaction Type'; ?></th>
                                        <th class="db-th-serial"><?php echo 'Serial Number'; ?></th>
                                        <th class="db-th-mode"><?php echo 'Payment Mode'; ?></th>
                                        <th class="db-th-amount"><?php echo 'Amount'; ?></th>
                                    </tr>
                                </thead>
                                <tbody id="dbTableBody">
                                    <tr><td colspan="7" class="db-loading-cell">
                                        <div class="db-loading"><span class="spinner-border spinner-border-sm me-2"></span><?php echo 'Loading…'; ?></div>
                                    </td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="db-table-footer d-none" id="dbTableFooter">
                            <div class="db-footer-left"><span id="dbFooterCount"></span></div>
                            <div class="db-footer-right">
                                <span class="db-footer-item"><span class="text-muted me-1"><?php echo 'In:'; ?></span><strong class="text-success" id="dbFooterIn"></strong></span>
                                <span class="db-footer-sep">|</span>
                                <span class="db-footer-item"><span class="text-muted me-1"><?php echo 'Out:'; ?></span><strong class="text-danger" id="dbFooterOut"></strong></span>
                                <span class="db-footer-sep">|</span>
                                <span class="db-footer-item"><span class="text-muted me-1"><?php echo 'Net:'; ?></span><strong id="dbFooterNet"></strong></span>
                            </div>
                        </div>

                    </div>

                </div>
                </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div><!-- /layout-page -->
    </div><!-- /layout-container -->
</div><!-- /layout-wrapper -->

        <?php $this->load->view('common/footer.php'); ?>

<!-- ── Type Filter Box ───────────────────────────────────────────── -->
<div id="dbTypeBox" class="card mp-filterbox" style="z-index:9999;display:none;position:fixed;width:240px;">
    <div class="catg-filter-header">
        <span class="catg-filter-title"><i class="ph ph-squares-four me-1"></i><?php echo 'Filter by Type'; ?></span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge" id="dbTypeBoxBadge"></span>
            <button type="button" class="catg-filter-close-btn" id="dbTypeBoxClose" title="Close">&times;</button>
        </div>
    </div>
    <div class="catg-filter-search-wrap">
        <div class="catg-search-inner">
            <input type="text" class="form-control form-control-sm" id="dbTypeBoxSearch" placeholder="<?php echo 'Search type...'; ?>">
            <button type="button" class="catg-search-clear" id="dbTypeBoxSearchClear" title="Clear" style="display:none;">
                <i class="ph ph-x"></i>
            </button>
        </div>
    </div>
    <div class="catg-select-all-wrap">
        <input type="checkbox" class="form-check-input" id="dbTypeBoxSelectAll" checked>
        <label class="small fw-semibold mb-0" for="dbTypeBoxSelectAll"><?php echo 'Select All'; ?></label>
    </div>
    <div class="catg-list" id="dbTypeBoxList" style="max-height:240px;overflow-y:auto;">
        <!-- populated by JS -->
    </div>
    <div class="catg-filter-footer">
        <button type="button" class="btn btn-primary btn-sm" id="dbTypeBoxApply">
            <i class="ph ph-check me-1"></i><?php echo 'Apply'; ?>
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="dbTypeBoxReset">
            <i class="ph ph-arrows-clockwise me-1"></i><?php echo 'Reset'; ?>
        </button>
    </div>
</div>

<script>
var _dbToday      = '<?php echo $_today; ?>';
var _dbInitDate   = '<?php echo htmlspecialchars($_initDate, ENT_QUOTES); ?>';
var _dbInitSearch = '<?php echo addslashes($_initSearch); ?>';
var _dbListFmt    = '<?php echo addslashes($_listFmt); ?>';
var _dbFormFmt    = '<?php echo addslashes($_formFmt); ?>';

/* Globals required by viewmodal.js */
ajaxLoading(0);
var CsrfName    = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken   = '<?php echo $this->security->get_csrf_hash(); ?>';
var CDN_URL     = '<?php echo getenv('FILE_UPLOAD') == 'amazonaws' ? getenv('CDN_URL') : getenv('CFLARE_R2_CDN'); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/daybook.js"></script>
<script src="/js/core/viewmodal.js"></script>

<?php $this->load->view('common/transactions/print_modals'); ?>
