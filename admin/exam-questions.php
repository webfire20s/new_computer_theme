<?php
include 'includes/header.php';
$exam_id=0;
if(isset($_GET['exam_id'])){
    $exam_id = $_GET['exam_id'];
    $res = $con->query("SELECT * FROM exams WHERE id = '$exam_id'");
    if($res->num_rows){
        $exam_name = $res->fetch_assoc()['exam_name'];
?>
<div class="row">
    <div class="col-md-5">
        <form action="" method="POST" id="add-question">
            <input type="hidden" name="status" value="add_question">
            <input type="hidden" name="exam_id" value="<?=$exam_id?>">
            
            <div class="card stretch stretch-full">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title">
                        <i class="feather-plus-circle me-2"></i>Add Question
                    </h5>
                    <span class="badge bg-soft-info text-info fs-10 px-2">
                        <?=ucwords($exam_name)?>
                    </span>
                </div>
                
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Enter Question</label>
                        <textarea class="form-control math-editor" placeholder="Enter Question.." required name="question"></textarea>
                    </div>
                    
                    <div class="answer-area">
                        </div>
                    
                    <div class="mt-4">
                        <button type="button" class="btn btn-sm btn-soft-primary add-a-new-answer w-100">
                            <i class="feather-plus me-1"></i> Add A New Answer Option
                        </button>
                    </div>
                </div>
                
                <div class="card-footer bg-light-subtle">
                    <button class="btn btn-primary">
                        <i class="feather-save me-1"></i> Save Question
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="col-md-7">
        <div class="card stretch stretch-full">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title">
                    <i class="feather-list me-2"></i>Questions List
                </h5>
                <span class="text-muted small">Exam: <b><?=ucwords($exam_name)?></b></span>
            </div>
            
            <div class="card-body custom-card-action p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="list_questions">
                        <thead>
                            <tr>
                                <th>#.</th>
                                <th>Question</th>
                                <th>Show Answer(s)</th>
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
    } // End of the 'if exam exists' block from previous chunk
    else {
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card stretch stretch-full">
                    <div class="card-body">
                        <div class="alert alert-soft-danger d-flex align-items-center mb-0" role="alert">
                            <i class="feather-alert-octagon me-3 fs-5"></i>
                            <div>
                                <h5 class="alert-heading mb-1">Exam Not Found</h5>
                                <p class="mb-2">The exam you are looking for might have been deleted or the link is invalid.</p>
                                <a href="exam-area.php" class="btn btn-sm btn-danger">
                                    <i class="feather-arrow-left me-2"></i>Return to Exam List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
include 'includes/footer.php';
?>
<script>var base_url = '<?=BASE_URL?>';</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.3/js/bootstrapValidator.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script>
    $(document).ready(function(){
        var index = 1;
        const table = $('#list_questions').DataTable({
            ajax: {
                url: base_url + 'admin/ExamAjax.php',
                data : {status : 'question_list', exam_id : '<?=$exam_id?>'},
                dataSrc: 'data', // Ensures DataTable maps correctly to the array
                success: function (d) {
                    if (d.data && d.data.length) {
                        table.clear();
                        table.rows.add(d.data).draw();
                    } else {
                        toastr.error('Table Data Not Found.');
                    }
                },
                error : function(a,b,v){
                    console.warn(a.responseText);
                }
            },
            columns: [
                {'data' : null},
                {'data' : 'question'},
                {'data' : null},
                {'data' : null},
            ],
            columnDefs: [
                {
                    targets : 0,
                    render : function(data,type,row){
                        return `<span class="text-muted">${index++}.</span>`;
                    }
                },
                {
                    targets : 1,
                    render : function(data, type, row) {
                        // Added a wrapper to ensure question text looks clean
                        return `<div class="text-dark fw-medium">${data}</div>`;
                    }
                },
                {
                    targets : 2,
                    render : function(data,type,row){
                        // Updated to Soft Info button with Feather Icon
                        return `<a href="javascript:;" class="btn btn-soft-info btn-sm view-answer-list" data-question_id="${row.id}">
                                    <i class="feather-eye me-1"></i> Answer List
                                </a>`;
                    }
                },
                {
                    targets : 3,
                    data: null,
                    orderable: false,
                    className: 'text-end',
                    render : function(data,type,row){
                        // Updated to Soft Danger button with Feather Icon
                        return `<button class="btn btn-sm btn-soft-danger delete-row" data-id="${row.id}">
                                    <i class="feather-trash-2"></i>
                                </button>`;
                    }
                },
            ]
        });        
        $(document).on('click', '.view-answer-list', function() {
            var question_id = $(this).data('question_id');
            
            $.dialog({
                title: 'List Answers',
                icon: 'feather-file-text', // Modern Feather icon
                theme: 'modern', // Duralux-friendly theme
                type: 'blue',
                columnClass: 'medium',
                content: function() {
                    var self = this;
                    return $.ajax({
                        type: 'POST',
                        url: base_url + 'admin/ExamAjax.php',
                        data: { question_id: question_id, status: 'get_answer' },
                        dataType: 'json',
                        success: function(res) {
                            self.setContent(res.html);
                        },
                        error: function() {
                            self.setContent('Something went wrong. Please try again.');
                        }
                    });
                }
            });
        });

        $(document).on('click', '.delete-row', function() {
            var id = $(this).data('id');
            
            Swal.fire({
                title: "Are you sure?",
                html: "Deleting this question will <b class='text-danger'>permanently remove</b> all associated answers.",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel",
                customClass: {
                    confirmButton: "btn btn-danger me-2",
                    cancelButton: "btn btn-light"
                }
            }).then(function(result) {
                if (result.value) {
                    $.post(base_url + 'admin/ExamAjax.php', {
                        status: 'delete_question',
                        'question_id': id
                    }, function(res) {
                        toastr.success('Question and all associated answers removed successfully.');
                        // Smoother UX: Refresh the table instead of the whole page
                        table.ajax.reload(null, false); 
                    });
                } else if (result.dismiss === 'cancel') {
                    Swal.fire({
                        text: "Your question is safe.",
                        icon: "info",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, got it!",
                        customClass: {
                            confirmButton: "btn btn-primary",
                        }
                    });
                }
            });
        });    
        
        // $('#exam-form')
        $(document).on('submit', '#add-question', function(e) {
            e.preventDefault();
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var originalBtnHtml = $submitBtn.html();
            var right_answer = $form.find('input[type="radio"]:checked');

            // Validation: Ensure answers exist
            if ($('.answer_in').length == 0) {
                toastr.error('Please enter at least one answer option.');
                return false;
            } else {
                var values = [];
                var hasDuplicates = false;

                $(".answer_in").each(function() {
                    var value = $(this).val().trim();
                    if (value !== "" && values.indexOf(value) !== -1) {
                        hasDuplicates = true;
                        return false; 
                    }
                    values.push(value);
                });

                if (hasDuplicates) {
                    toastr.error("Duplicate answer values detected. Each option must be unique.");
                    return false;
                }
            }

            // Validation: Ensure a correct answer is selected
            if (right_answer.length) {
                // Show loading state on button
                $submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span> Saving...').prop('disabled', true);

                $.ajax({
                    type: 'POST',
                    url: base_url + 'admin/ExamAjax.php',
                    data: $form.serialize(),
                    dataType: 'json',
                    success: function(re) {
                        if (re.status) {
                            toastr.success('Question created successfully.');
                            $form[0].reset();
                            $('.answer-area').html(''); // Clear dynamic answers
                            
                            // Refresh the table without reloading the page
                            table.ajax.reload(null, false); 
                            
                            // Reset the index counter for the table if needed
                            index = 1; 
                        } else {
                            toastr.error(re.message || 'Failed to save question.');
                        }
                    },
                    error: function(a) {
                        console.warn(a.responseText);
                        toastr.error('A server error occurred.');
                    },
                    complete: function() {
                        // Restore button state
                        $submitBtn.html(originalBtnHtml).prop('disabled', false);
                    }
                });
            } else {
                toastr.error('Please select the correct answer radio button.');
            }
        });
        
        
        
        
        var i = 1;
        $('.add-a-new-answer').click(function() {
            console.log('add new answer');
            var answerIndex = $('.answer-area .input-group').length;
            
            // Modernized Template for Bootstrap 5 & Duralux UI
            var template = `
                <div class="input-group mb-2" style="display:none">
                    <div class="input-group-text">
                        <input class="form-check-input mt-0" type="radio" name="right_answer" value="${answerIndex}" title="Mark as correct answer">
                    </div>
                    <input type="text" class="form-control answer_in" name="answer[]" required autocomplete="off" placeholder="Enter Answer Option">
                    <button type="button" class="btn btn-soft-danger remove-answer">
                        <i class="feather-trash-2"></i>
                    </button>
                </div>`;
            
            $('.answer-area').append(template).children(':last').fadeIn(400).find('input[type="text"]').focus();
        });

        // Duplicate Answer Detection
        $(document).on('keyup', '.answer_in', function() {
            var answer = $(this).val().trim();
            if(answer === "") return;

            $('.answer_in').removeClass('active');
            $(this).addClass('active');

            $('.answer_in').each(function() {
                if (!$(this).hasClass('active')) {
                    if ($(this).val().trim() == answer) {
                        toastr.warning('Duplicate answer detected. Please provide unique options.');
                    }
                }
            });
        });

        // Remove Answer Option Logic
        $(document).on('click', '.remove-answer', function() {
            var div = $(this).closest('.input-group');
            
            Swal.fire({
                title: "Remove Option?",
                text: "Are you sure you want to remove this answer choice?",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Yes, remove",
                cancelButtonText: "Cancel",
                customClass: {
                    confirmButton: "btn btn-danger me-2",
                    cancelButton: "btn btn-light"
                }
            }).then(function(result) {
                if (result.value) {
                    div.fadeOut(300, function() {
                        $(this).remove();
                        // Optional: re-index radio values here if your backend strictly requires sequential indexes
                    });
                }
            });
        });
    }); // End of $(document).ready
</script>