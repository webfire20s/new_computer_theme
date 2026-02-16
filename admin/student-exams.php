<?php
require 'includes/header.php';
?>
<div class="row">
    <div class="col-md-12">
        <div class="card stretch stretch-full">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title">
                    <i class="feather-users me-2"></i>List Student Exams
                </h5>
                <div class="card-header-action">
                    <span class="badge bg-soft-primary text-primary">Exam Records</span>
                </div>
            </div>
            
            <div class="card-body custom-card-action p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="students_exams">
                        <thead>
                            <tr>
                                <th>#.</th>
                                <th>Student Name</th>
                                <th>Exam Name</th>
                                <th>Questions</th>
                                <th>Total Attempts</th>
                                <th>Total Right</th>
                                <th>Result</th>
                                <th>Move Tabs</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require 'includes/footer.php';
?>

<script>
    var sn = 1;
    var base_url = '<?=BASE_URL?>';
    var table = $('#students_exams').DataTable({
        ajax: {
            url: base_url + 'admin/ExamAjax.php',
            data: { status: 'students_exam_list' },
            dataSrc: 'data',
            success: function (d) {
                if (d.data && d.data.length) {
                    sn = 1; // reset serial number
                    table.clear();
                    table.rows.add(d.data).draw();
                } else {
                    toastr.error('Table Data Not Found.');
                }
            },
            error: function (a, b, v) {
                console.warn(a.responseText);
            }
        },
        columns: [
            { 'data': 'id' },
            { 'data': 'student_name' },
            { 'data': 'exam_name' },
            { 'data': 'max_marks' },
            { 'data': 'ttl_attempts' },
            { 'data': null }, // Percentage logic
            { 'data': null }, // Total Right logic
            { 'data': 'nextTabsOpen' },
            { 'data': null }  // Actions
        ],
        columnDefs: [
            {
                targets: 0,
                render: function (data, type, row) {
                    return `<span class="text-muted fw-semibold">${sn++}.</span>`;
                }
            },
            {
                targets: 1,
                render: function (data, type, row) {
                    return `
                        <div class="d-flex flex-column">
                            <span class="text-dark fw-bold">${data}</span>
                            <span class="badge bg-soft-success text-success fs-10" style="width: fit-content;">${row.enrollment_no}</span>
                        </div>`;
                }
            },
            {
                targets: 2,
                render: function (data, type, row) {
                    return `
                        <div class="d-flex flex-column">
                            <span>${data}</span>
                            <span class="text-muted small">${row.course_name}</span>
                        </div>`;
                }
            },
            {
                targets: 3,
                render: function (data, type, row) {
                    return `<span class="badge border border-gray-300 text-dark">${data} Qs</span>`;
                }
            },
            {
                targets: 4,
                render: function (data, type, row) {
                    return `<span class="text-dark">${data} Attempts</span>`;
                }
            },
            {
                targets: 5,
                render: function (data, type, row) {
                    var per = ((row.total / row.max_marks) * 100).toFixed(2);
                    let color = per >= 50 ? 'text-success' : 'text-danger';
                    return `<span class="${color} fw-bold">${per} %</span>`;
                }
            },
            {
                targets: 6,
                render: function (data, type, row) {
                    return `<span class="badge bg-soft-info text-info">${row.total} Correct</span>`;
                }
            },
            {
                targets: 7,
                render: function (data, type, row) {
                    return `<span class="badge bg-soft-danger text-danger"><i class="feather-alert-triangle me-1"></i>${data} Tab Switches</span>`;
                }
            },
            {
                targets: -1,
                data: null,
                orderable: false,
                className: 'text-end',
                render: function (data, type, row) {
                    return `
                        <button class="btn btn-sm btn-soft-danger delete-row" data-id="${row.student_exam_id}">
                            <i class="feather-trash-2"></i>
                        </button>`;
                }
            }
        ]
    });

    // Delete event with delegation
    // Final logic for deleting student exam records
    $('#students_exams tbody').on('click', '.delete-row', function () {
        var id = $(this).data('id');
        
        Swal.fire({
            title: "Delete Record?",
            text: "Are you sure you want to delete this student's exam entry? This action cannot be undone.",
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "No, keep it",
            customClass: {
                confirmButton: "btn btn-danger me-2",
                cancelButton: "btn btn-light"
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: base_url + 'admin/ExamAjax.php',
                    type: 'POST',
                    data: {
                        status: 'delete_student_exam',
                        id: id
                    },
                    dataType: 'json', // Automatically parses JSON response
                    success: function (res) {
                        if (res.status) {
                            toastr.success("Record deleted successfully");
                            // Refresh table while staying on the current page
                            table.ajax.reload(null, false); 
                            // Reset serial number if necessary for display
                            sn = 1; 
                        } else {
                            toastr.error(res.message || "Failed to delete the record.");
                        }
                    },
                    error: function (xhr) {
                        toastr.error("Server error. Please try again.");
                        console.error(xhr.responseText);
                    }
                });
            }
        });
    });
</script>