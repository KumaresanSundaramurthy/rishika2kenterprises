<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>
<div class="layout-wrapper layout-horizontal layout-content-navbar">
  <div class="layout-container">
    <?php $this->load->view('common/menu_view'); ?>
    <div class="layout-page">
      <div class="content-wrapper apex-content">
        <?php $this->load->view('common/apex/page_header'); ?>
        <div class="container-xxl flex-grow-1">
          <div class="card">
            <div class="trans-toolbar">
              <div class="r2k-search-wrap ms-2"><i class="ph ph-magnifying-glass r2k-si"></i><input type="text" id="SearchDetails" placeholder="<?php echo 'Search branches…'; ?>"><i class="ph ph-x r2k-clear d-none" id="clearSearch"></i></div>
              <div class="trans-toolbar-actions">
                <a href="#" class="r2k-icon-btn PageRefresh"><i class="ph ph-arrows-clockwise"></i></a>
                <button class="btn btn-sm btn-primary" id="btnNewBranch"
                  data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="<?php echo 'Create a new branch'; ?>">
                  <i class="ph ph-plus me-1"></i><?php echo 'New'; ?>
                </button>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table trans-table MainviewTable mb-0">
                <thead class="r2k-thead">
                  <tr>
                    <th class="<?php echo ($JwtData->GenSettings->SerialNoDisplay ?? 0) == 1 ? '' : 'd-none'; ?>" style="width:44px"><?php echo 'S.No'; ?></th>
                    <th><?php echo 'Branch Name'; ?></th>
                    <th style="width:130px"><?php echo 'Code'; ?></th>
                    <th style="width:170px"><?php echo 'Contact'; ?></th>
                    <th style="width:175px"><?php echo 'GSTIN / Company'; ?></th>
                    <th style="width:90px"><?php echo 'Status'; ?></th>
                    <th class="th-act text-center" style="width:90px"><?php echo 'Actions'; ?></th>
                  </tr>
                </thead>
                <tbody class="r2k-tbody table-border-bottom-0" id="BranchTableBody">
                  <tr><td colspan="6" class="text-center py-4"><span class="spinner-border spinner-border-sm text-primary"></span></td></tr>
                </tbody>
              </table>
            </div>
            <hr class="my-0">
            <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center apex-pag-sticky r2k-pag-hidden" id="BranchesPagination"></div>
          </div>
        </div>
      </div>
      <?php $this->load->view('common/footer_desc'); ?>
    </div>
  </div>
</div>

<!-- Branch Modal -->
<div class="modal fade" id="branchModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-xl modal-fullheight">
    <div class="modal-content">
      <div class="modal-header border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
        <div class="d-flex align-items-center gap-3">
          <div class="modal-doc-icon bg-primary bg-opacity-10">
            <i class="ph ph-storefront text-primary modal-doc-icon-inner"></i>
          </div>
          <h5 class="modal-title mb-0" id="branchModalTitle"><?php echo 'New Branch'; ?></h5>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-sm btn-primary" id="btnSaveBranch">
            <i class="ph ph-check me-1"></i><?php echo 'Save'; ?>
          </button>
          <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
            <i class="ph ph-x me-1"></i><?php echo 'Close'; ?>
          </button>
        </div>
      </div>
      <div class="modal-body p-4">
        <form id="branchForm" autocomplete="off">
          <input type="hidden" id="branchUID" value="0">
          <div class="row g-3">
            <!-- Name + Code -->
            <div class="col-md-8">
              <label class="form-label"><?php echo 'Branch Name'; ?> <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="branchName" placeholder="e.g. Chennai Branch" maxlength="100">
              <div class="invalid-feedback"><?php echo 'Branch name is required.'; ?></div>
            </div>
            <div class="col-md-4">
              <label class="form-label"><?php echo 'Branch Code'; ?> <span class="text-danger">*</span></label>
              <input type="text" class="form-control text-uppercase" id="branchCode" placeholder="e.g. CHN" maxlength="20">
              <div class="form-text small branch-code-hint"><?php echo 'Short unique code for this branch.'; ?></div>
              <div class="invalid-feedback" id="branchCodeError"><?php echo 'Branch code is required.'; ?></div>
            </div>
            <!-- Description -->
            <div class="col-12">
              <label class="form-label"><?php echo 'Description'; ?></label>
              <input type="text" class="form-control" id="branchShortDesc" placeholder="Optional short description" maxlength="100">
            </div>
            <!-- Branch Type + Contact + PAN -->
            <div class="col-md-4">
              <label class="form-label"><?php echo 'Branch Type'; ?></label>
              <select class="form-select" id="branchTypeUID">
                <option value="">— Select —</option>
                <?php foreach (($BranchTypes ?? []) as $bt): ?>
                <option value="<?php echo $bt->BranchTypeUID; ?>"><?php echo htmlspecialchars($bt->Name); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label"><?php echo 'Contact Person'; ?></label>
              <input type="text" class="form-control" id="branchContact" placeholder="Manager name" maxlength="100">
            </div>
            <div class="col-md-4">
              <label class="form-label"><?php echo 'PAN Number'; ?></label>
              <input type="text" class="form-control text-uppercase" id="branchPAN" placeholder="e.g. ABCDE1234F" maxlength="10">
            </div>
            <!-- Mobile + Alternate Number -->
            <div class="col-md-6">
              <label class="form-label"><?php echo 'Mobile Number'; ?></label>
              <?php
                $bmDefaultISO2 = $JwtData->Org->OrgCountryISO2 ?? 'IN';
                $bmDefaultCode = $JwtData->Org->OrgCountryCode  ?? '+91';
              ?>
              <div class="input-group position-relative">
                <button type="button" class="btn btn-outline-secondary fw-semibold flex-shrink-0 r2k-cc-btn"
                        id="BM_MobileCCBtn" tabindex="-1"><?php echo htmlspecialchars($bmDefaultCode); ?></button>
                <div id="BM_CCDropdown" class="r2k-cc-dropdown">
                  <div class="p-2 border-bottom">
                    <input type="text" class="form-control form-control-sm" id="BM_CCSearch"
                           placeholder="<?php echo 'Search country...'; ?>" autocomplete="off">
                  </div>
                  <div id="BM_CCList" class="r2k-cc-list"></div>
                </div>
                <input type="hidden" id="BM_CountryCode" value="<?php echo htmlspecialchars($bmDefaultCode); ?>">
                <input type="hidden" id="BM_CountryISO2" value="<?php echo htmlspecialchars($bmDefaultISO2); ?>">
                <input type="text" class="form-control" id="branchMobile" placeholder="<?php echo 'Branch phone number'; ?>" maxlength="20">
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label"><?php echo 'Alternate Number'; ?></label>
              <input type="text" class="form-control" id="branchAltNumber" placeholder="Alternate phone / landline" maxlength="20">
            </div>
            <!-- Email + GSTIN -->
            <div class="col-md-6">
              <label class="form-label"><?php echo 'Email Address'; ?></label>
              <input type="email" class="form-control" id="branchEmail" placeholder="branch@company.com" maxlength="100">
            </div>
            <div class="col-md-6">
              <label class="form-label"><?php echo 'GSTIN'; ?></label>
              <div class="input-group">
                <input type="text" class="form-control text-uppercase" id="branchGSTIN" name="GSTIN" placeholder="e.g. 33XXXXX..." maxlength="20">
                <button type="button" class="btn btn-outline-primary" id="GSTIN_Fetch"><?php echo 'Fetch'; ?></button>
              </div>
              <div id="branchGSTINValidatedMsg" class="gstin-validated-msg d-none">
                <i class="ph ph-check-circle"></i> <?php echo 'GSTIN is validated'; ?>
              </div>
              <input type="hidden" name="GSTINValidated" id="branchGSTINValidated" value="0">
            </div>
            <!-- Address click-box -->
            <div class="col-12">
              <label class="form-label"><?php echo 'Address'; ?></label>
              <div id="branchAddrBox" class="form-control branch-addr-box">
                <span id="branchAddrPlaceholder" class="text-muted"><i class="ph ph-map-pin me-1"></i><?php echo 'Click to add address...'; ?></span>
                <span id="branchAddrText" class="d-none"></span>
              </div>
            </div>
            <!-- Landmark -->
            <div class="col-12">
              <label class="form-label"><?php echo 'Landmark'; ?></label>
              <input type="text" class="form-control" id="branchLandmark" placeholder="e.g. Near bus stand, opposite to..." maxlength="100">
            </div>
            <!-- Branch Capabilities -->
            <div class="col-12">
              <label class="form-label d-block"><?php echo 'Branch Capabilities'; ?></label>
              <div class="d-flex flex-wrap gap-4">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="branchIsWarehouse">
                  <label class="form-check-label" for="branchIsWarehouse"><?php echo 'Warehouse'; ?></label>
                </div>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="branchIsDispatchPoint">
                  <label class="form-check-label" for="branchIsDispatchPoint"><?php echo 'Dispatch Point'; ?></label>
                </div>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="branchIsSalesPoint">
                  <label class="form-check-label" for="branchIsSalesPoint"><?php echo 'Sales Point'; ?></label>
                </div>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="branchIsServiceCenter">
                  <label class="form-check-label" for="branchIsServiceCenter"><?php echo 'Service Center'; ?></label>
                </div>
              </div>
            </div>
            <!-- Head Office toggle -->
            <div class="col-12">
              <div class="form-check form-switch mt-1">
                <input class="form-check-input" type="checkbox" id="branchIsHeadOffice">
                <label class="form-check-label" for="branchIsHeadOffice">
                  <?php echo 'Mark as Head Office'; ?>
                </label>
                <small class="text-muted d-block mt-1"><?php echo 'Marking this as HQ will automatically unmark the current HQ.'; ?></small>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('common/form/address_form'); ?>
<?php $this->load->view('common/modals/gstin_confirm_modal'); ?>

<?php $this->load->view('common/footer'); ?>
<script>var _bmOrgISO2 = '<?php echo addslashes($bmDefaultISO2); ?>';</script>
<script src="<?php echo _assetV('/js/common/phone_cc_dropdown.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/address.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/gstin_fetch.js'); ?>"></script>
<script src="<?php echo _assetV('/js/core/pagination.js'); ?>"></script>
<script src="/js/settings/branches.js"></script>
