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
                <h4 class="card-title">Enquiries</h4>
                <button class="btn btn-primary" onclick="downloadExcel()">Download File</button>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table id="enquiry-table" class="display table" style="min-width: 845px">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Course</th>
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
    var table = $('#enquiry-table').DataTable({
        processing: true,
        ajax: {
            url: '/admin/app/enquiries/server',
            type: 'POST'
        },
        columns: [
            { data: 'No' },
            { data: 'Name' },
            { data: 'Phone' },
            { data: 'Email' },
            { data: 'Course' },
            {
                data: 'ID',
                render: function (data) {
                    return `
                    <a href="javascript:void(0)"
                       onclick="destroy('enquiries','${data}')"
                       class="btn btn-danger btn-xs sharp">
                       <i class="fa fa-trash"></i>
                    </a>`;
                }
            }
        ]
    });
});

function downloadExcel() {
    window.location.href = '/admin/app/enquiry/downloadexcel.php';
}
</script>

<?php include($_SERVER['DOCUMENT_ROOT'].'/admin/includes/footer-bottom.php'); ?>
