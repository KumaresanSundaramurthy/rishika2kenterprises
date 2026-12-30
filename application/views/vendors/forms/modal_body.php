<?php defined('BASEPATH') or exit('No direct script access allowed');
/*
 * Partial view — vendors modal form body.
 * Variables: $FormMode ('add'|'edit'|'clone'), $FormData (object|null),
 *            $BankDetails, $BillingAddr, $ShippingAddr,
 *            $CountryInfo, $OrgCCode, $OrgCISO2, $JwtData
 */
$isEdit  = ($FormMode === 'edit');
$isClone = ($FormMode === 'clone');
$d       = $FormData;
?>

<form id="VendorModalForm" data-mode="<?php echo $FormMode; ?>" autocomplete="off" novalidate>

    <input type="hidden" name="VendorUID" id="VendorUID" value="0" />

    <?php if (!$isEdit && !$isClone): ?>
    <div class="gstin-hint-strip" id="gstinPrefillHint">
        <div class="gstin-hint-icon-wrap">
            <i class="ph ph-identification-card gstin-hint-icon"></i>
        </div>
        <div class="gstin-hint-body">
            <div class="gstin-hint-title">Autofill from GSTIN</div>
            <div class="gstin-hint-sub">Have the vendor's GSTIN? Enter it below and click <strong>Fetch</strong> — business name, address &amp; tax category get filled automatically.</div>
        </div>
        <a href="javascript:void(0);" class="gstin-hint-cta" id="gstinPrefillBtn">
            Enter GSTIN <i class="ph ph-caret-right ms-1"></i>
        </a>
    </div>
    <?php endif; ?>

    <div class="p-4">

        <!-- General Details -->
        <div class="card-header modal-header-center-sticky p-1 mb-3">
            <h5 class="modal-title mb-0">General Details</h5>
        </div>
        <div class="row">
            <div class="mb-3 col-md-2">
                <label for="VM_VendorNumber" class="form-label">Vendor Number</label>
                <input class="form-control cust-num-field" type="text" id="VM_VendorNumber" name="VendorNumber"
                    readonly tabindex="-1"
                    placeholder="Auto-generated"
                    value="<?php echo htmlspecialchars($d->VendorNumber ?? ''); ?>" />
            </div>
            <div class="mb-3 col-md-2">
                <label for="VM_SalutationUID" class="form-label">Salutation</label>
                <select class="form-select" id="VM_SalutationUID" name="SalutationUID">
                    <option value="">—</option>
                </select>
            </div>
            <div class="mb-3 col-md-4">
                <label for="VM_Name" class="form-label">Vendor Name <span class="text-danger">*</span></label>
                <input class="form-control" type="text" id="VM_Name" name="Name" placeholder="Name" maxlength="100" required
                    value="<?php echo htmlspecialchars($d->Name ?? ''); ?>" />
            </div>
            <div class="mb-3 col-md-4">
                <label for="VM_Area" class="form-label">Area</label>
                <input class="form-control" type="text" id="VM_Area" name="Area" placeholder="Area" maxlength="100"
                    value="<?php echo htmlspecialchars($d->Area ?? ''); ?>" />
            </div>
            <?php
                $activePhoneCode = (($isEdit || $isClone) && !empty($d->CountryCode)) ? $d->CountryCode : $OrgCCode;
                $activeISO2      = (($isEdit || $isClone) && !empty($d->CountryISO2))  ? $d->CountryISO2  : $OrgCISO2;
            ?>
            <div class="mb-3 col-md-4">
                <label class="form-label" for="VM_MobileNumber">Mobile Number <span class="text-danger">*</span></label>
                <div class="input-group position-relative">
                    <button type="button" class="btn btn-outline-secondary fw-semibold flex-shrink-0 r2k-cc-btn"
                            id="VM_MobileCCBtn" tabindex="-1">
                        <?php echo htmlspecialchars($activePhoneCode); ?>
                    </button>
                    <div id="VM_CCDropdown" class="r2k-cc-dropdown">
                        <div class="p-2 border-bottom">
                            <input type="text" class="form-control form-control-sm" id="VM_CCSearch"
                                   placeholder="Search country..." autocomplete="off">
                        </div>
                        <div id="VM_CCList" class="r2k-cc-list"></div>
                    </div>
                    <input type="hidden" name="CountryCode" id="VM_CountryCode" value="<?php echo htmlspecialchars($activePhoneCode); ?>" />
                    <input type="hidden" name="CountryISO2" id="VM_CountryISO2" value="<?php echo htmlspecialchars($activeISO2); ?>" />
                    <input type="number" id="VM_MobileNumber" name="MobileNumber" class="form-control"
                        placeholder="9790 000 0000" maxlength="20"
                        onkeypress="return (event.charCode!=8 && event.charCode==0 || (event.charCode>=48 && event.charCode<=57))"
                        oninput="this.value=this.value.slice(0,this.maxLength)" pattern="[0-9]*"
                        value="<?php echo htmlspecialchars($d->MobileNumber ?? ''); ?>" />
                </div>
            </div>
            <div class="mb-3 col-md-4">
                <label for="VM_EmailAddress" class="form-label">Email</label>
                <input class="form-control" type="email" id="VM_EmailAddress" name="EmailAddress" maxlength="100"
                    placeholder="Email Address"
                    value="<?php echo htmlspecialchars($d->EmailAddress ?? ''); ?>" />
            </div>
            <div class="mb-3 col-md-4">
                <label for="VM_DebitCreditAmount" class="form-label">Opening Balance</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?></span>
                    <input type="text" inputmode="decimal" class="form-control" name="DebitCreditAmount" id="VM_DebitCreditAmount"
                        placeholder="0"
                        onkeypress="return (event.charCode===8||event.charCode===0||(event.charCode>=48&&event.charCode<=57)||(event.charCode===46&&this.value.indexOf('.')===-1))"
                        oninput="var p=this.value.split('.');if(p.length>1&&p[1].length>9)this.value=p[0]+'.'+p[1].slice(0,9);"
                        value="<?php echo $isEdit ? smartDecimal($d->DebitCreditAmount ?? 0) : '0'; ?>" />
                    <select id="VM_DebitCreditCheck" name="DebitCreditCheck" class="select2 form-select border-start ps-2">
                        <option value="Debit">To Collect</option>
                        <option value="Credit" selected>To Pay</option>
                    </select>
                </div>
            </div>
            <div class="mb-3 col-md-4">
                <label for="VM_PANNumber" class="form-label">PAN Number</label>
                <input class="form-control text-uppercase" type="text" id="VM_PANNumber" name="PANNumber" maxlength="10"
                    placeholder="PAN Number"
                    value="<?php echo htmlspecialchars($d->PANNumber ?? ''); ?>" />
            </div>
            <div class="mb-3 col-md-4">
                <label for="VM_ContactPerson" class="form-label">Contact Person</label>
                <input class="form-control" type="text" id="VM_ContactPerson" name="ContactPerson"
                    placeholder="Contact Name" maxlength="100"
                    value="<?php echo htmlspecialchars($d->ContactPerson ?? ''); ?>" />
            </div>
            <div class="mb-3 col-md-4">
                <label for="VM_CPDateOfBirth" class="form-label">Date of Birth</label>
                <input type="text" id="VM_CPDateOfBirth" name="CPDateOfBirth"
                    class="form-control flatpickr-basic" placeholder="DD Mon YYYY"
                    value="<?php echo htmlspecialchars($d->DateOfBirth ?? ''); ?>" />
            </div>
        </div>
        <hr>

        <!-- Company Details -->
        <div class="card-header modal-header-center-sticky p-1 mb-3">
            <h5 class="modal-title mb-0">Company Details</h5>
        </div>
        <div class="row">
            <div class="col-md-3">
                <!-- Multi-image attachment zone (max 3 images · 3 MB total) -->
                <div id="vendAttachZone" class="prod-attach-zone" onclick="_attachZoneTrigger('Vendor', event)">
                    <div id="vendAttachEmpty" class="prod-attach-empty">
                        <i class="ph ph-image-square-plus" id="vendAttachIcon" style="font-size:2rem;color:#9ca3af;display:block;margin-bottom:6px;"></i>
                        <div class="r2k-text-md" id="vendAttachLabel" style="font-weight:600;color:#6b7280">Drag &amp; drop images</div>
                        <div class="r2k-text-sm" id="vendAttachHint" style="color:#9ca3af;margin-top:3px">JPG, GIF or PNG · Max 3 · 3 MB total</div>
                    </div>
                </div>
                <div id="vendAttachList" class="prod-attach-list mt-2" style="display:none;"></div>
                <input type="file" id="vendAttachInput" multiple accept="image/jpeg,image/png,image/gif" style="display:none;">
                <input type="hidden" id="vendAttachDeleteUIDs" name="VendAttachDeleteUIDs" value="">
            </div>
            <div class="col-md-9">
                <div class="mb-3">
                    <label for="VM_GSTIN" class="form-label">GSTIN</label>
                    <div class="input-group">
                        <input type="text" class="form-control text-uppercase" placeholder="GSTIN" name="GSTIN" id="VM_GSTIN"
                            value="<?php echo htmlspecialchars($d->GSTIN ?? ''); ?>" />
                        <button class="btn btn-outline-primary" type="button" id="GSTIN_Fetch">Fetch</button>
                    </div>
                    <div id="VM_GSTINValidatedMsg" class="gstin-validated-msg<?php echo ($isEdit && (int)($d->GSTINValidated ?? 0) === 1) ? ' show' : ''; ?>">
                        <i class="ph ph-check-circle"></i> GSTIN is validated
                    </div>
                    <input type="hidden" name="GSTINValidated" id="VM_GSTINValidated" value="<?php echo $isEdit ? (int)($d->GSTINValidated ?? 0) : '0'; ?>" />
                </div>
                <div class="mb-3">
                    <label for="VM_CompanyName" class="form-label">Company Name</label>
                    <input class="form-control" type="text" id="VM_CompanyName" name="CompanyName"
                        placeholder="Company Name" maxlength="100"
                        value="<?php echo htmlspecialchars($d->CompanyName ?? ''); ?>" />
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="VM_WorkPhone" class="form-label">Work Phone <span class="r2k-field-hint">(Optional)</span></label>
                        <input type="number" class="form-control" id="VM_WorkPhone" name="WorkPhone"
                            placeholder="Work phone number"
                            onkeypress="return (event.charCode!=8 && event.charCode==0 || (event.charCode>=48 && event.charCode<=57))"
                            oninput="this.value=this.value.slice(0,15)"
                            value="<?php echo htmlspecialchars($d->WorkPhone ?? ''); ?>" />
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="VM_LandlineNumber" class="form-label">Landline Number <span class="r2k-field-hint">(Optional)</span></label>
                        <input type="text" class="form-control" id="VM_LandlineNumber" name="LandlineNumber"
                            placeholder="Landline number" maxlength="15"
                            onkeypress="return (event.charCode!=8 && event.charCode==0 || (event.charCode>=48 && event.charCode<=57))"
                            oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,15)"
                            value="<?php echo htmlspecialchars($d->LandlineNumber ?? ''); ?>" />
                    </div>
                </div>
                <div class="mb-3">
                    <label for="VM_Notes" class="form-label">Notes</label>
                    <textarea class="form-control" rows="2" name="Notes" id="VM_Notes" placeholder="Notes"><?php echo htmlspecialchars($d->Notes ?? ''); ?></textarea>
                </div>
                <div class="mb-3" id="CustomerLinkingDiv">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="CustomerLinkingCheck" id="VM_CreateCustomer" value="NewCustomer" />
                            <label class="form-check-label" for="VM_CreateCustomer">Create customer with same details</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="CustomerLinkingCheck" id="VM_ExistingCustomer" value="OldCustomer" />
                            <label class="form-check-label" for="VM_ExistingCustomer">Link Existing Customer</label>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="ResetCustomerLinking">Reset</button>
                    </div>
                    <div class="d-none mt-2" id="CustomerDiv">
                        <select class="select2 form-select" id="VM_Customers" name="Customers"></select>
                    </div>
                </div>
            </div>
        </div>
        <hr>

        <!-- Bank Details -->
        <div class="card-header modal-header-center-sticky p-1 mb-3">
            <h5 class="modal-title mb-0">
                Bank Details
                <a href="javascript:void(0)" class="btn btn-sm btn-outline-warning ms-1" id="addBankDetails" data-divid="appendBankDetails">
                    <i class="ph ph-plus-circle"></i>
                </a>
            </h5>
        </div>

        <!-- Bank empty state -->
        <div class="d-flex flex-column align-items-center justify-content-center py-4 <?php echo count($BankDetails) > 0 ? 'd-none' : ''; ?>" id="bankEmptyState">
            <i class="ph ph-credit-card text-muted mb-2" style="font-size:2.5rem;"></i>
            <div class="fw-semibold text-muted mb-1">No bank accounts added</div>
            <div class="text-muted small">Add vendor bank information to manage transactions</div>
        </div>

        <div class="table-responsive <?php echo count($BankDetails) > 0 ? '' : 'd-none'; ?>" id="appendBankDetails">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Type</th><th>Account / UPI</th><th>IFSC</th><th>Branch</th><th>Holder</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="bankDetailsBody">
                <?php foreach ($BankDetails as $BDet): ?>
                    <tr data-id="<?php echo $BDet->VendBankDetUID; ?>"
                        data-type="<?php echo $BDet->Type; ?>"
                        data-record='<?php echo json_encode([
                            "id"        => (int)$BDet->VendBankDetUID,
                            "type"      => $BDet->Type,
                            "accNumber" => $BDet->BankAccountNumber ?? "",
                            "ifsc"      => $BDet->BankIFSC_Code ?? "",
                            "branch"    => $BDet->BankBranchName ?? "",
                            "holder"    => $BDet->BankAccountHolderName ?? "",
                            "upiId"     => $BDet->UPI_Id ?? "",
                        ]); ?>'>
                        <td><?php echo $BDet->Type; ?></td>
                        <td><?php echo $BDet->Type === 'Bank' ? $BDet->BankAccountNumber : $BDet->UPI_Id; ?></td>
                        <td><?php echo $BDet->BankIFSC_Code; ?></td>
                        <td><?php echo $BDet->BankBranchName; ?></td>
                        <td><?php echo $BDet->BankAccountHolderName; ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary me-1 editBankDataBtn"><i class="ph ph-note-pencil"></i></button>
                            <button class="btn btn-sm btn-danger deleteBankDataBtn"><i class="ph ph-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <hr id="bankDivider" class="<?php echo count($BankDetails) > 0 ? '' : 'd-none'; ?>">

        <!-- Address Details -->
        <div class="card-header modal-header-center-sticky p-1 mb-3">
            <h5 class="modal-title mb-0">Address Details</h5>
        </div>
        <div class="row">
            <div class="mb-3 col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold small text-muted text-uppercase">Billing Address</span>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-warning" id="addBillingAddress" data-divid="appendBillingAddress">
                            <i class="ph ph-plus-circle"></i>
                        </a>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="copyToShippingBtn">
                        <i class="ph ph-copy me-1"></i>Copy to Shipping
                    </button>
                </div>
                <div id="appendBillingAddress">
                    <div class="r2k-addr-empty">
                        <i class="ph ph-map-pin r2k-addr-empty-icon"></i>
                        <div class="r2k-addr-empty-text">No Billing Address added</div>
                    </div>
                </div>
            </div>
            <div class="mb-3 col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold small text-muted text-uppercase">Shipping Address</span>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-warning" id="addShippingAddress" data-divid="appendShippingAddress">
                            <i class="ph ph-plus-circle"></i>
                        </a>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="copyToBillingBtn">
                        <i class="ph ph-copy me-1"></i>Copy to Billing
                    </button>
                </div>
                <div id="appendShippingAddress">
                    <div class="r2k-addr-empty">
                        <i class="ph ph-map-pin r2k-addr-empty-icon"></i>
                        <div class="r2k-addr-empty-text">No Shipping Address added</div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /p-4 -->

</form>
