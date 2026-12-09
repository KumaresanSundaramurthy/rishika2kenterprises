<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php $this->load->view('common/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => $PageTitle       ?? 'Storage',
                    'pageDescription' => $PageDescription ?? '',
                ]); ?>
                <div class="container-xxl flex-grow-1 container-p-y">

                    <div class="card">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3">
                                    <ul class="nav nav-pills flex-row" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" role="tab" href="javascript:void(0);">
                                                <i class="ph ph-hard-drives me-1"></i> Storage
                                            </a>
                                        </li>
                                    </ul>
                                    <?php echo $this->load->view('common/view/action_details', ['redirectUrl' => 'javascript:void(0);', 'clsInfo' => 'addStorage', 'addActionName' => 'Create Storage'], TRUE); ?>
                                </div>
                                <div class="tab-content p-0">
                                    <div class="tab-pane fade show active" id="NavItemPage" role="tabpanel">

                                        <div class="table-responsive text-nowrap h-100 tablecard">
                                            <table class="table table-hover" id="StorageTable">
                                                <thead class="bg-body-tertiary">
                                                    <tr>
                                                        <th class="table-checkbox">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input table-chkbox storageHeaderCheck" type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="table-serialno <?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?>">S.No</th>
                                                        <th>Image</th>
                                                        <th>Name</th>
                                                        <th>Short Name</th>
                                                        <th>Storage Type</th>
                                                        <th>Last Updated</th>
                                                        <th class="text-center">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-border-bottom-0">
                                                    <?php echo $ModRowData; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row mx-3 justify-content-between StoragePagination apex-pag-sticky r2k-pag-hidden" id="StoragePagination">
                                            <?php echo $ModPagination; ?>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php $this->load->view('storage/modals/storage'); ?>

                </div>
            </div>

            <?php $this->load->view('common/footer_desc'); ?>

        </div>
    </div>
</div>

<!-- Filter boxes -->
<div id="storageTypeFilterBox" class="card shadow mp-filterbox p-3" style="z-index:9999;display:none;position:fixed;">
    <?php if (!empty($StorageTypeInfo)): ?>
        <?php echo $this->load->view('storage/storagetypefilter', ['StorageTypeInfo' => $StorageTypeInfo], TRUE); ?>
    <?php endif; ?>
</div>

<?php $this->load->view('common/footer'); ?>

<script src="<?php echo _assetV('/js/core/pagination.js'); ?>"></script>
<script src="/js/storage/storage.js"></script>
<script src="/js/common/pagecheckbox.js"></script>
<script>var _storageFirstPage = <?php echo json_encode($StorageFirstPage ?? null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;</script>

<script>
const ModuleTable  = '#StorageTable';
const ModulePag    = '.StoragePagination';
const ModuleHeader = '.storageHeaderCheck';
const ModuleRow    = '.storageCheck';
let imgData;
let sortState = 0;

$(function() {
    'use strict';

    $('#SearchDetails').val('');
    $(ModuleRow).prop('checked', false).trigger('change');

    // Page 1 came with the page (services getPageData); later pages load through getStorageDetails()
    if (_storageFirstPage) {
        var _first = _storageListResponse(_storageFirstPage);
        $(ModuleTable + ' tbody').html(_first.List);
        $(ModulePag).html(_first.Pagination);
    } else {
        getStorageDetails(1, RowLimit, Filter);
    }

    basePaginationFunc(ModulePag, getStorageDetails);
    baseRefreshPageFunc('.PageRefresh', getStorageDetails);
    basePageHeaderFunc(ModuleHeader, ModuleTable, ModuleRow);

    $(document).on('click', ModuleRow, function() {
        onClickOfCheckbox($(this), ModuleTable, ModuleHeader, ModuleRow);
        MultipleDeleteOption();
    });

    QuillEditor('.ql-toolbar', 'Enter storage description...');

    $('.SearchDetails').on('input', inputDelay(function() {
        PageNo = 1;
        let searchText = $('#SearchDetails').val();
        if (searchText.length >= 3) {
            SelectedUIDs = [];
            delete Filter['SearchAllData'];
            $('#clearSearch').removeClass('d-none');
            if (searchText) Filter['SearchAllData'] = searchText;
            $('#SearchDetails').blur();
            getStorageDetails(PageNo, RowLimit, Filter);
        }
    }, 1500));

    $('#clearSearch').click(function(e) {
        e.preventDefault();
        var searchText = $('#SearchDetails').val();
        $('#SearchDetails').val('');
        $('#clearSearch').addClass('d-none');
        if ($.trim(searchText) !== '') {
            PageNo = 1;
            SelectedUIDs = [];
            delete Filter['SearchAllData'];
            $('#SearchDetails').blur();
            getStorageDetails(PageNo, RowLimit, Filter);
        }
    });

    $(document).on('click', '.DeleteStorage', function(e) {
        e.preventDefault();
        var GetId = $(this).data('storageuid');
        if (GetId) {
            Swal.fire({
                title: "Do you want to delete the storage?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonColor: "#3085d6",
            }).then((result) => {
                if (result.isConfirmed) deleteStorage(GetId);
            });
        }
    });

    $('#btnDelete').click(function(e) {
        e.preventDefault();
        if (SelectedUIDs.length > 0) {
            Swal.fire({
                title: 'Do you want to delete all the selected storage?',
                text: "You won't be able to revert this!",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonColor: "#3085d6",
            }).then((result) => {
                if (result.isConfirmed) deleteMultipleStorage();
            });
        }
    });

    $(document).on('click', '.addStorage', function(e) {
        e.preventDefault();
        formOpenCloseDefActions();
        $('#storageModal').modal('show');
    });

    $('#storageModal').on('shown.bs.modal', function() {
        $('#Name').trigger('focus');
    });

    $('#storageForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData($('#storageForm')[0]);
        var StorageUID = $('#storageForm').find('#StorageUID').val();

        if (StorageUID && hasValue(imgData) && myOneDropzone.files.length == 0) {
            formData.append('ImageRemoved', 1);
        }
        if (myOneDropzone.files.length > 0) {
            const file = myOneDropzone.files[0];
            if (!file.isStored) formData.append('UploadImage', myOneDropzone.files[0]);
        }
        const Description = quill.getText().trim();
        if ($.trim(Description) !== '') formData.append('Description', $('#Description .ql-editor').html());

        formData.append('PageNo', PageNo);
        formData.append('RowLimit', RowLimit);
        if (Object.keys(Filter).length > 0) formData.append('Filter', JSON.stringify(Filter));

        if (StorageUID == 0) {
            addStorageData(formData);
        } else {
            updateStorageData(formData);
        }
    });

    $('#storageModal').on('hide.bs.modal', function() {
        formOpenCloseDefActions();
    });

    $(document).on('click', '.editStorage', function(e) {
        e.preventDefault();
        var getVal = $(this).data('uid');
        if (getVal) {
            var getName       = $(this).data('name');
            var getSName      = $(this).data('shortname');
            var getDesc       = $(this).data('description');
            var getImg        = $(this).data('image');
            var getStrTypeUid = $(this).data('storagetypeuid');

            $('#storageForm').trigger('reset');
            $('#StorageModalTitle').text('Edit Storage');
            $('#StorageSaveButton').text('Update');
            $('#storageModal').modal('show');

            $('#StorageUID').val(getVal);
            $('#Name').val(getName ? atob(getName) : '');
            $('#ShortName').val(getSName ? atob(getSName) : '');
            $('#StorageTypeUID').val(atob(getStrTypeUid)).trigger('change');
            if (getDesc) appendToQuill(atob(getDesc), true);
            if (hasValue(getImg)) {
                var ImageUrl = CDN_URL + atob(getImg);
                commonSetDropzoneImageOne(ImageUrl);
                imgData = ImageUrl;
            }
        }
    });
});
</script>
