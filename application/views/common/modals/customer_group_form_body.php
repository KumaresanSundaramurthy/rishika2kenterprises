<?php
defined('BASEPATH') or exit('No direct script access allowed');
/*
 * Self-contained Customer Group modal form body.
 * Loaded by customer_group_form.php — no external variables required.
 * Reads org data directly from CI instance.
 */
$CI        =& get_instance();
$_orgCCode = $CI->pageData['JwtData']->Org->OrgCCode ?? '+91';
$_orgCISO2 = $CI->pageData['JwtData']->Org->OrgCISO2 ?? 'IN';
?>

<form id="CGroupModalForm" data-mode="add" autocomplete="off" novalidate>
    <input type="hidden" id="CGroupUID"          name="GroupUID"          value="">
    <input type="hidden" id="CG_CountryISO2"                              value="<?php echo htmlspecialchars($_orgCISO2); ?>">
    <input type="hidden" name="MobileCountryCode" id="CG_MobileCountryCode" value="<?php echo htmlspecialchars($_orgCCode); ?>">
    <!-- Address hidden fields — populated by address modal save -->
    <input type="hidden" name="AddrLine1"    id="CG_AddrLine1"    value="">
    <input type="hidden" name="AddrLine2"    id="CG_AddrLine2"    value="">
    <input type="hidden" name="AddrPincode"  id="CG_AddrPincode"  value="">
    <input type="hidden" name="AddrState"    id="CG_AddrState"    value="">
    <input type="hidden" name="AddrStateCode" id="CG_AddrStateCode" value="">
    <input type="hidden" name="AddrCity"     id="CG_AddrCity"     value="">

    <div class="p-4">

        <!-- ── Group Details ──────────────────────────────────── -->
        <div class="card-header modal-header-center-sticky p-1 mb-3">
            <h5 class="modal-title mb-0">Group Details</h5>
        </div>
        <div class="row">

            <div class="mb-3 col-md-5">
                <label class="form-label">Group Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="CG_GroupName" name="GroupName"
                       maxlength="200" placeholder="e.g. ABC Tractors Group" required>
                <div class="invalid-feedback">Group name is required.</div>
            </div>
            <div class="mb-3 col-md-3">
                <label class="form-label">Group Code</label>
                <input type="text" class="form-control" id="CG_GroupCode" name="GroupCode"
                       maxlength="50" placeholder="e.g. ABC-GRP">
            </div>
            <div class="mb-3 col-md-4">
                <label class="form-label">Group Type</label>
                <select class="form-select" id="CG_GroupType" name="GroupType">
                    <option value="">Loading...</option>
                </select>
            </div>

            <div class="mb-3 col-md-4">
                <label class="form-label">Contact Person</label>
                <input type="text" class="form-control" id="CG_ContactPerson" name="ContactPerson"
                       maxlength="150" placeholder="Name">
            </div>

            <!-- Mobile with searchable country-code dropdown -->
            <div class="mb-3 col-md-4">
                <label class="form-label">Mobile</label>
                <div class="input-group position-relative">
                    <button type="button" class="btn btn-outline-secondary fw-semibold flex-shrink-0 r2k-cc-btn"
                            id="CG_MobileCCBtn" tabindex="-1">
                        <?php echo htmlspecialchars($_orgCCode); ?>
                    </button>
                    <!-- Country-code dropdown panel -->
                    <div id="CG_CCDropdown" class="r2k-cc-dropdown">
                        <div class="p-2 border-bottom">
                            <input type="text" class="form-control form-control-sm" id="CG_CCSearch"
                                   placeholder="Search country..." autocomplete="off">
                        </div>
                        <div id="CG_CCList" class="r2k-cc-list"></div>
                    </div>
                    <input type="text" class="form-control" id="CG_Mobile" name="Mobile"
                           maxlength="15" placeholder="9999 000 000"
                           onkeypress="return (event.charCode!=8 && event.charCode==0 || (event.charCode>=48 && event.charCode<=57))"
                           oninput="this.value=this.value.slice(0,this.maxLength)">
                </div>
                <div class="text-danger small mt-1 r2k-form-err" id="CG_MobileErr">Enter a valid mobile number (min 7 digits).</div>
            </div>

            <div class="mb-3 col-md-4">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="CG_Email" name="Email"
                       maxlength="150" placeholder="email@example.com">
                <div class="invalid-feedback">Enter a valid email address.</div>
            </div>

            <div class="mb-3 col-md-4">
                <label class="form-label">GSTIN</label>
                <div class="input-group">
                    <input type="text" class="form-control text-uppercase" id="CG_GSTNo" name="GSTIN"
                           maxlength="15" placeholder="33XXXXX...">
                    <button type="button" class="btn btn-outline-primary" id="GSTIN_Fetch">Fetch</button>
                    <div class="invalid-feedback" id="CG_GSTErr">Enter a valid 15-character GSTIN (e.g. 33XXXXX...).</div>
                </div>
                <div id="CG_GSTINValidatedMsg" class="gstin-validated-msg">
                    <i class="ph ph-check-circle"></i> GSTIN is validated
                </div>
                <input type="hidden" name="GSTINValidated" id="CG_GSTINValidated" value="0">
            </div>

            <!-- Address click-box — opens address modal -->
            <div class="mb-3 col-md-12">
                <label class="form-label">Address</label>
                <div id="CG_AddrBox" class="form-control"
                     style="cursor:pointer;min-height:58px;display:flex;align-items:center;font-size:.875rem;line-height:1.4;user-select:none;">
                    <span style="color:#adb5bd;"><i class="ph ph-map-pin me-1"></i>Click to add address...</span>
                </div>
            </div>

            <div class="mb-3 col-md-12">
                <label class="form-label">Notes</label>
                <textarea class="form-control" id="CG_Notes" name="Notes" rows="2"
                          placeholder="Internal notes about this group"></textarea>
            </div>

        </div>

        <!-- ── Group Members — hidden when opened from customer form context ── -->
        <div id="cgGroupMembersSection">

        <hr>

        <div class="card-header modal-header-center-sticky p-1 mb-3 d-flex align-items-center justify-content-between">
            <h5 class="modal-title mb-0">Group Members</h5>
            <small class="text-muted">
                <i class="ph ph-star" style="color:#f59e0b;"></i> marks primary contact
            </small>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-md-9">
                <div class="position-relative">
                    <input type="text" class="form-control" id="CG_MemberSearch"
                           placeholder="Search &amp; add customer..." autocomplete="off">
                    <div id="CG_MemberDropdown"
                         style="display:none;position:absolute;top:100%;left:0;width:100%;max-height:220px;
                                overflow-y:auto;z-index:1055;background:#fff;border:1px solid #dee2e6;
                                border-radius:4px;box-shadow:0 4px 8px rgba(0,0,0,.1);margin-top:2px;">
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-outline-primary w-100" id="CG_BtnAddMember">
                    <i class="ph ph-user-plus me-1"></i>Add
                </button>
            </div>
        </div>

        <div id="CG_MemberInputs"></div>

        <div id="CG_MembersBox">
            <div class="text-center py-4 text-muted">
                <i class="ph ph-user-plus fs-2 d-block mb-2"></i>
                <div class="r2k-text-85">No members yet. Search and add customers above.</div>
            </div>
        </div>

        </div><!-- /#cgGroupMembersSection -->

    </div><!-- /p-4 -->

</form>
