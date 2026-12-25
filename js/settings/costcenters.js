/* global $, global_services_url, JwtData, JwtToken, RowLimit, ajaxLoading, showTabSpinner, showToastNotification, Swal, UpstashService */
'use strict';
(function () {

  var currentPage   = 1;
  var filterData    = {};
  var _isDirty      = false;
  var _isCreateMode = false;

  /**
   * @param {string} val
   * @returns {string}
   */
  function _esc(val) {
    return $('<div>').text(val).html();
  }

  /**
   * @param {Array}  rows
   * @param {number} offset
   * @returns {string}
   */
  function _renderRows(rows, offset) {
    if (!rows || !rows.length) {
      return '<tr class="r2k-empty-row"><td colspan="6">' +
        '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">' +
        '<div class="r2k-empty-icon icon-primary"><i class="ph ph-buildings"></i></div>' +
        '<div class="r2k-empty-title">No cost centers yet</div>' +
        '<div class="r2k-empty-sub">Create cost centers to tag transactions to departments, projects or branches and track P&amp;L per unit.</div>' +
        '<a href="javascript:void(0);" class="btn btn-primary px-4" id="btnNewCCEmpty"><i class="ph ph-plus me-1"></i> New Cost Center</a>' +
        '</div></div></td></tr>';
    }
    var snoClass = (JwtData && JwtData.GenSettings && parseInt(JwtData.GenSettings.SerialNoDisplay || 0, 10) === 1) ? '' : 'd-none';
    var html = '';
    $.each(rows, function (i, row) {
      var uid       = row.CostCenterUID;
      var isActive  = parseInt(row.IsActive  || 0, 10);
      var isDefault = parseInt(row.IsDefault || 0, 10);
      html += '<tr>'
        + '<td class="' + snoClass + '">' + (offset + i + 1) + '</td>'
        + '<td class="fw-semibold">' + _esc(row.Name || '—') + '</td>'
        + '<td class="text-muted">' + _esc(row.Description || '—') + '</td>'
        + '<td>'
        + (isDefault
            ? '<span class="badge bg-label-primary"><i class="ph ph-star-fill me-1"></i>Default</span>'
            : '<button class="btn btn-icon btn-sm text-muted cc-setdefault-btn" data-uid="' + uid + '" title="Set as Default"><i class="ph ph-star"></i></button>')
        + '</td>'
        + '<td><span class="badge bg-label-' + (isActive ? 'success' : 'warning') + '">' + (isActive ? 'Active' : 'Inactive') + '</span></td>'
        + '<td class="text-center"><div class="d-flex align-items-center justify-content-center gap-1">'
        + '<button class="btn btn-icon btn-sm text-primary cc-edit-btn"'
        + ' data-uid="' + uid + '"'
        + ' data-name="' + _esc(row.Name || '') + '"'
        + ' data-desc="' + _esc(row.Description || '') + '"'
        + ' title="Edit"><i class="ph ph-note-pencil"></i></button>'
        + '<button class="btn btn-icon btn-sm ' + (isActive ? 'text-warning' : 'text-success') + ' cc-toggle-btn"'
        + ' data-uid="' + uid + '"'
        + ' data-active="' + isActive + '"'
        + ' title="' + (isActive ? 'Deactivate' : 'Activate') + '"><i class="ph ph-' + (isActive ? 'pause' : 'play') + '"></i></button>'
        + '<button class="btn btn-icon btn-sm text-danger cc-delete-btn" data-uid="' + uid + '" title="Delete"><i class="ph ph-trash"></i></button>'
        + '</div></td>'
        + '</tr>';
    });
    return html;
  }

  /**
   * @param {number} total
   * @param {number} page
   * @param {number} limit
   * @returns {string}
   */
  function _buildPagination(total, page, limit) {
    var totalPages = Math.ceil(total / limit);
    if (totalPages <= 1) return '';
    var from = (page - 1) * limit + 1;
    var to   = Math.min(page * limit, total);
    var html = '<div class="col-auto text-muted small">Showing ' + from + '–' + to + ' of ' + total + '</div>';
    html += '<nav class="col-auto"><ul class="pagination pagination-sm mb-0 gap-1">';
    html += '<li class="page-item' + (page <= 1 ? ' disabled' : '') + '"><a class="page-link" href="#" data-page="' + (page - 1) + '">&laquo;</a></li>';
    var start = Math.max(1, page - 2);
    var end   = Math.min(totalPages, start + 4);
    start     = Math.max(1, end - 4);
    for (var p = start; p <= end; p++) {
      html += '<li class="page-item' + (p === page ? ' active' : '') + '"><a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>';
    }
    html += '<li class="page-item' + (page >= totalPages ? ' disabled' : '') + '"><a class="page-link" href="#" data-page="' + (page + 1) + '">&raquo;</a></li>';
    html += '</ul></nav>';
    return html;
  }

  /**
   * @param {number} [page]
   * @param {Object} [filter]
   * @returns {void}
   */
  function loadPage(page, filter) {
    currentPage = page || 1;
    if (filter !== undefined) filterData = filter;
    ajaxLoading(0);
    showTabSpinner('.MainviewTable', '#CCPagination');
    $.ajax({
      url:      global_services_url + 'api/cost-centers/getPageDetails/' + currentPage,
      method:   'GET',
      data:     { orgId: parseInt(JwtData.Org.OrgUID, 10), RowLimit: RowLimit, SearchAllData: filterData.SearchAllData || '' },
      dataType: 'json',
      success: function (r) {
        ajaxLoading(1);
        if (r.Error) { showToastNotification(r.Message || 'Failed to load.', 'error'); return; }
        var rows   = Array.isArray(r.Data) ? r.Data : [];
        var total  = parseInt(r.TotalCount || 0, 10);
        var offset = (currentPage - 1) * RowLimit;
        $('#CCTableBody').html(_renderRows(rows, offset));
        var paginationHtml = _buildPagination(total, currentPage, RowLimit);
        $('#CCPagination').html(paginationHtml).toggleClass('d-none', !paginationHtml);
        $('#CCPaginationHr').toggleClass('d-none', !paginationHtml);
      },
      error: function () { ajaxLoading(1); showToastNotification('Failed to load cost centers.', 'error'); },
    });
  }

  /**
   * @returns {void}
   */
  function _resetModal() {
    _isCreateMode = false;
    _isDirty      = false;
    $('#ccUID').val(0);
    $('#ccName').val('').removeClass('is-invalid');
    $('#ccDesc').val('');
  }

  // New
  $(document).on('click', '#btnNewCC, #btnNewCCEmpty', function () {
    _resetModal();
    $('#ccModalTitle').text('New Cost Center');
    $('#ccModal').modal('show');
    _isCreateMode = true;
    _isDirty      = false;
  });

  // Edit
  $(document).on('click', '.cc-edit-btn', function () {
    _resetModal();
    $('#ccUID').val($(this).data('uid'));
    $('#ccName').val($(this).data('name'));
    $('#ccDesc').val($(this).data('desc'));
    $('#ccModalTitle').text('Edit Cost Center');
    $('#ccModal').modal('show');
  });

  $(document).on('input', '#ccName', function () { $(this).removeClass('is-invalid'); });

  // Save
  $(document).on('click', '#btnSaveCC', function () {
    var name = $.trim($('#ccName').val());
    if (!name) { $('#ccName').addClass('is-invalid').focus(); return; }
    $('#ccName').removeClass('is-invalid');

    var payload = {
      orgId:         parseInt(JwtData.Org.OrgUID, 10),
      userId:        parseInt(JwtData.User.UserUID, 10),
      CostCenterUID: parseInt($('#ccUID').val() || 0, 10),
      Name:          name,
      Description:   $.trim($('#ccDesc').val()),
    };

    var $btn     = $(this).prop('disabled', true);
    var $spinner = $('<span class="spinner-border spinner-border-sm me-1" role="status"></span>');
    $btn.prepend($spinner);

    $.ajax({
      url:         global_services_url + 'api/cost-centers/save',
      method:      'POST',
      headers:     { Authorization: 'Bearer ' + JwtToken },
      contentType: 'application/json',
      data:        JSON.stringify(payload),
      dataType:    'json',
      success: function (r) {
        $spinner.remove();
        $btn.prop('disabled', false);
        if (!r.Error) {
          _isDirty      = false;
          _isCreateMode = false;
          UpstashService.del(UpstashService.orgKey('cost-centers'));
          $('#ccModal').modal('hide');
          loadPage(currentPage);
          showToastNotification(r.Message || 'Saved.', 'success');
        } else {
          showToastNotification(r.Message || 'Error saving.', 'error');
        }
      },
      error: function () {
        $spinner.remove();
        $btn.prop('disabled', false);
        showToastNotification('Request failed. Please try again.', 'error');
      },
    });
  });

  // Toggle active/inactive
  $(document).on('click', '.cc-toggle-btn', function () {
    var uid      = parseInt($(this).data('uid') || 0, 10);
    var isActive = parseInt($(this).data('active') || 0, 10);
    var newState = isActive ? 0 : 1;
    var payload  = { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), CostCenterUID: uid, IsActive: newState };
    $.ajax({
      url:         global_services_url + 'api/cost-centers/toggle',
      method:      'POST',
      headers:     { Authorization: 'Bearer ' + JwtToken },
      contentType: 'application/json',
      data:        JSON.stringify(payload),
      dataType:    'json',
      success: function (r) {
        if (!r.Error) { UpstashService.del(UpstashService.orgKey('cost-centers')); showToastNotification(r.Message || 'Updated.', 'success'); loadPage(currentPage); }
        else showToastNotification(r.Message || 'Failed.', 'error');
      },
      error: function () { showToastNotification('Request failed.', 'error'); },
    });
  });

  // Set as default
  $(document).on('click', '.cc-setdefault-btn', function () {
    var uid     = parseInt($(this).data('uid') || 0, 10);
    var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), CostCenterUID: uid };
    $.ajax({
      url:         global_services_url + 'api/cost-centers/setDefault',
      method:      'POST',
      headers:     { Authorization: 'Bearer ' + JwtToken },
      contentType: 'application/json',
      data:        JSON.stringify(payload),
      dataType:    'json',
      success: function (r) {
        if (!r.Error) { UpstashService.del(UpstashService.orgKey('cost-centers')); showToastNotification('Default updated.', 'success'); loadPage(currentPage); }
        else showToastNotification(r.Message || 'Failed.', 'error');
      },
      error: function () { showToastNotification('Request failed.', 'error'); },
    });
  });

  // Delete
  $(document).on('click', '.cc-delete-btn', function () {
    var uid = parseInt($(this).data('uid') || 0, 10);
    Swal.fire({
      title:              'Delete Cost Center?',
      text:               'This cannot be undone.',
      icon:               'warning',
      showCancelButton:   true,
      confirmButtonText:  'Delete',
      cancelButtonText:   'Cancel',
      confirmButtonColor: '#d33',
      cancelButtonColor:  '#3085d6',
    }).then(function (result) {
      if (!result.isConfirmed) return;
      var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), CostCenterUID: uid };
      $.ajax({
        url:         global_services_url + 'api/cost-centers/delete',
        method:      'POST',
        headers:     { Authorization: 'Bearer ' + JwtToken },
        contentType: 'application/json',
        data:        JSON.stringify(payload),
        dataType:    'json',
        success: function (r) {
          if (!r.Error) { UpstashService.del(UpstashService.orgKey('cost-centers')); showToastNotification('Deleted.', 'success'); loadPage(currentPage); }
          else showToastNotification(r.Message || 'Cannot delete.', 'error');
        },
        error: function () { showToastNotification('Request failed.', 'error'); },
      });
    });
  });

  // Search
  var searchTimer;
  $(document).on('input', '#SearchDetails', function () {
    clearTimeout(searchTimer);
    var q = $.trim($(this).val());
    $('#clearSearch').toggleClass('d-none', !q);
    searchTimer = setTimeout(function () { loadPage(1, { SearchAllData: q }); }, 350);
  });
  $(document).on('click', '#clearSearch', function () {
    $('#SearchDetails').val('');
    $(this).addClass('d-none');
    loadPage(1, {});
  });

  // Refresh & pagination
  $(document).on('click', '.PageRefresh', function (e) { e.preventDefault(); loadPage(currentPage); });
  $(document).on('click', '.page-link', function (e) {
    e.preventDefault();
    var pg = $(this).data('page');
    if (pg) loadPage(pg);
  });

  // Dirty-tracking
  $(document).on('input change', '#ccName, #ccDesc', function () {
    if (_isCreateMode) _isDirty = true;
  });

  // Unsaved-changes guard
  $(document).on('hide.bs.modal', '#ccModal', function (e) {
    if (!_isDirty || !_isCreateMode) return;
    e.preventDefault();
    Swal.fire({
      title:              'Unsaved Changes',
      text:               'Your changes will be lost if you close now.',
      icon:               'warning',
      showCancelButton:   true,
      confirmButtonText:  'Close Anyway',
      cancelButtonText:   'Stay',
      confirmButtonColor: '#d33',
      cancelButtonColor:  '#3085d6',
    }).then(function (result) {
      if (result.isConfirmed) {
        _isDirty      = false;
        _isCreateMode = false;
        $('#ccModal').modal('hide');
      }
    });
  });

  $(function () { loadPage(1); });

})();
