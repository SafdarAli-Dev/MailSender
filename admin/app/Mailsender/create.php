<?php require '../../includes/db-config.php'; ?>

<div class="modal-header">
  <h3 class="modal-title">Import Emails & Send Applications</h3>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="card-body">
  <form id="form-send-mails" method="POST" enctype="multipart/form-data"
        action="/admin/app/Mailsender/store">

    <div class="row">
      <div class="mb-3 col-md-12">
        <label class="form-label">
          Upload Excel File <span class="text-danger">*</span>
        </label>
        <input type="file"
               name="excel"
               class="form-control"
               accept=".xls,.xlsx"
               required>
        <small class="text-muted">Excel must contain header: <b>email</b></small>
      </div>
    </div>

    <div class="modal-footer text-end">
      <button type="submit" class="btn btn-primary">
        <span id="btn-text">Start Sending</span>
        <span id="btn-loader" style="display:none;">
          <i class="fa fa-spinner fa-spin"></i> Sending...
        </span>
      </button>
    </div>

  </form>
</div>

<script>
$(function () {

  $('#form-send-mails').validate();

  $('#form-send-mails').on('submit', function (e) {
    e.preventDefault();

    if (!$(this).valid()) return;

    let formData = new FormData(this);

    // Show loader
    $('#btn-text').hide();
    $('#btn-loader').show();

    $.ajax({
      url: this.action,
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',

      success: function (res) {
        // Hide loader
        $('#btn-text').show();
        $('#btn-loader').hide();

        if (res.status === 200) {
          $('.modal').modal('hide');
          toastr.success(res.message, 'Success');
          $('#emails-table').DataTable().ajax.reload(null, false);
        } else {
          toastr.error(res.message, 'Error');
        }
      },

      error: function () {
        // Hide loader
        $('#btn-text').show();
        $('#btn-loader').hide();

        toastr.error('Something went wrong', 'Error');
      }
    });
  });

});
</script>
