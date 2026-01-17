<?php
include($_SERVER['DOCUMENT_ROOT'].'/admin/includes/header-top.php');
include($_SERVER['DOCUMENT_ROOT'].'/admin/includes/header-bottom.php');
include($_SERVER['DOCUMENT_ROOT'].'/admin/includes/top-menu.php');
include($_SERVER['DOCUMENT_ROOT'].'/admin/includes/menu.php');
?>

<div class="container-fluid pt-0 ps-0 pe-lg-4 pe-0">
    <div class="col-xl-12">
        <div class="card dz-card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title">Application Mail Sender</h4>

                <button type="button"
                        class="btn btn-primary mb-2"
                        data-bs-toggle="modal"
                        onclick="add('MailSender','md')"
                        data-bs-target="#modalGrid">
                    Import Excel
                </button>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table id="emails-table" class="display table" style="min-width: 1000px">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Attempts</th>
                                <th>Last Error</th>
                                <th>Sent At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'].'/admin/includes/footer-top.php'); ?>

<script>
$(document).ready(function () {

    $('#emails-table').DataTable({
        processing: true,
        ajax: {
            url: '/admin/app/MailSender/server',
            type: 'POST'
        },
        columns: [
            { data: 'No' },
            { data: 'Email' },
            {
                data: 'Status',
                render: function (data) {
                    if (data === 'DONE') {
                        return `<span class="badge bg-success">DONE</span>`;
                    }
                    if (data === 'FAILED') {
                        return `<span class="badge bg-danger">FAILED</span>`;
                    }
                    return `<span class="badge bg-warning">PENDING</span>`;
                }
            },
            { data: 'Attempts' },
            {
                data: 'Last_Error',
                render: function (data) {
                    return data
                        ? `<span title="${data}">${data.substring(0,30)}...</span>`
                        : '-';
                }
            },
            { data: 'Sent_At' },
            {
                data: 'ID',
                render: function (id, type, row) {

                    if (row.Status === 'FAILED') {
                        return `
                        <a href="javascript:void(0)"
                           onclick="retryMail('${row.Email}')"
                           class="btn btn-warning btn-xs sharp">
                           <i class="fa fa-refresh"></i>
                        </a>`;
                    }

                    return `
                    <a href="javascript:void(0)"
                       onclick="destroy('application_emails','${id}')"
                       class="btn btn-danger btn-xs sharp">
                       <i class="fa fa-trash"></i>
                    </a>`;
                }
            }
        ]
    });

});

/* Retry single failed mail */
function retryMail(email) {
    if (!confirm('Retry sending mail to ' + email + '?')) return;

    $.post('/admin/app/application-mails/retry', { email: email }, function (res) {
        if (res.status === 200) {
            toastr.success(res.message);
            $('#emails-table').DataTable().ajax.reload(null,false);
        } else {
            toastr.error(res.message);
        }
    }, 'json');
}
</script>

<?php include($_SERVER['DOCUMENT_ROOT'].'/admin/includes/footer-bottom.php'); ?>
