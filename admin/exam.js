$(document).ready(function() {

    const ajax_url = base_url + 'admin/ExamAjax.php';
    $('.select2').select2();

    const SwalShowloading = (message = '') => {
        Swal.fire({
            title: 'Loading....',
            html: message,
            allowOutsideClick: false,
            showCancelButton: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    const SwalHideLoading = () => {
        Swal.close();
    };

    const SwalWarning = (message) => {
        Swal.fire({
            title: 'Notice',
            icon: 'warning',
            html: message,
            buttonsStyling: false,
            customClass: {
                confirmButton: "btn btn-primary"
            }
        });
    }

    var sn = 1;
    const list_Exams = $('#list-exams').DataTable({
        ajax: {
            url: ajax_url,
            data: { status: 'exam_list' },
            dataSrc: 'data'
        },
        columns: [
            { 'data': 'id' },
            { 'data': null },
            { 'data': 'exam_name' },
            { 'data': 'max_questions' },
            { 'data': null },
            { 'data': null },
            { 'data': null },
            { 'data': null }
        ],
        columnDefs: [
            {
                targets: 0,
                render: function(data, type, row) {
                    return `<span class="text-muted">${sn++}.</span>`;
                }
            },
            {
                targets: 1,
                render: function(data, type, row) {
                    return `<span class="fw-bold text-dark">${row.course_name}</span>`;
                }
            },
            {
                targets: 3,
                render: function(data, typ, row) {
                    return `<span class="badge bg-soft-info text-info">${data} Question(s)</span>`;
                }
            },
            {
                targets: 4,
                orderable: false,
                render: function(data, type, row) {
                    return `<a href="${base_url}admin/exam-questions.php?exam_id=${row.id}" class="btn btn-sm btn-soft-primary" title="Add Questions"><i class="feather-plus-circle me-1"></i> Add</a>`;
                }
            },
            {
                targets: 5,
                orderable: false,
                render: function(data, type, row) {
                    return `<button class="btn btn-sm btn-soft-warning set-schedual" data-id="${row.id}" data-start="${row.start}" data-end="${row.end}"><i class="feather-calendar me-1"></i> Schedule</button>`;
                }
            },
            {
                targets: 6,
                orderable: false,
                render: function(data, type, row) {
                    return `<div class="form-check form-switch d-flex justify-content-center">
                                <label data-id="${row.id}">
                                <select class="form-select form-select-sm change-status">
                                    <option value="1" ${row.status == '1' ? 'selected' : ''}>Active</option>
                                    <option value="0" ${row.status == '0' ? 'selected' : ''}>In-Active</option>
                                </select></label>
                            </div>`;
                }
            },
            {
                targets: -1,
                className: 'text-end',
                render: function(data, type, row) {
                    return `<button class="btn btn-sm btn-soft-danger delete-row" data-id="${row.id}"><i class="feather-trash-2"></i></button>`;
                }
            }
        ]
    });

    $(document).on('click', '.set-schedual', function() {
        var id = $(this).data('id'),
            start_date = $(this).data('start'),
            end_date = $(this).data('end'),
            btn = this;
            
        $.confirm({
            title: 'Set Exam Schedule',
            icon: 'feather-clock',
            theme: 'modern', // Updated for cleaner UI
            type: 'blue',
            content: `<form action="" class="form-schedule">
                            <div class="mb-3">
                                <label class="form-label">Exam Start</label>
                                <input type="text" name="start" class="form-control start" value="${start_date}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Exam End</label>
                                <input type="text" name="end" class="form-control end" value="${end_date}">
                            </div>
                        </form>`,
            buttons: {
                formSubmit: {
                    text: 'Save Schedule',
                    btnClass: 'btn-primary',
                    action: function() {
                        var start = this.$content.find('.start').val();
                        var end = this.$content.find('.end').val();
                        var status = 'set-exam-schedule';
                        if (!start || !end) {
                            $.alert('Please provide valid dates');
                            return false;
                        }
                        if (start > end) {
                            $.alert('End date must be after Start date');
                            return false;
                        }

                        SwalShowloading('Updating Schedule...');
                        $.post(ajax_url, { id, start, end, status }, function(res) {
                            $(btn).data('start', start);
                            $(btn).data('end', end);
                            toastr.success("Schedule Updated Successfully");
                            SwalHideLoading();
                        });
                    }
                },
                cancel: function() {}
            },
            onContentReady: function() {
                var options = {
                    enableTime: true,
                    dateFormat: "Y-m-d H:i",
                    minDate: 'today'
                };
                this.$content.find('input[name="start"]').flatpickr(options);
                this.$content.find('input[name="end"]').flatpickr(options);
            }
        });
    });

    $(document).on('change', '.change-status', function() {
        var id = $(this).val();
        var exam_id = $(this).closest('label').data('id');
        $.post(ajax_url, { status: 'change-exam-status', eStatus: id, exam_id: exam_id }, function(r) {
            toastr.success('Status Updated Successfully');
        });
    });

    $(document).on('click', '.delete-row', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: "Delete Exam?",
            text: "This will remove all associated questions and answers.",
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "No, keep it",
            customClass: {
                confirmButton: "btn btn-danger me-3",
                cancelButton: "btn btn-light"
            }
        }).then(function(result) {
            if (result.value) {
                $.post(ajax_url, { status: 'delete_exam', 'id': id }, function(res) {
                    toastr.success('Exam Deleted Successfully');
                    list_Exams.ajax.reload(); // Smoother than location.reload()
                })
            }
        });
    });

    var i = 1;
    $('#exam-form').on('submit', function(e) {
        e.preventDefault();
        if ($(this).find('.has-error').length == 0 && i) {
            i = 0;
            var btn = $(this).find('.save-btn'),
                btnHtml = $(btn).html();

            $(btn).html('<span class="spinner-border spinner-border-sm me-2"></span> Saving...').prop('disabled', true);
            
            $.ajax({
                type: 'POST',
                url: ajax_url,
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    i = 1;
                    if (res.status) {
                        toastr.success('Exam Created Successfully');
                        $('#exam-form')[0].reset();
                        list_Exams.ajax.reload();
                    } else {
                        toastr.error(res.message);
                    }
                    $(btn).html(btnHtml).prop('disabled', false);
                },
                error: function(a) {
                    i = 1;
                    $(btn).html(btnHtml).prop('disabled', false);
                }
            });
        }
    });
});