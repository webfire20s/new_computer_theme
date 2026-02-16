<?php
define('environment','production');
include 'includes/header.php';
// if(isset($_POST['status'])){
//      $status =  $con->query("INSERT INTO `exams` (`id`, `exam_name`, `no_questions`, `course_id`) VALUES (NULL, '".$_POST['exam_name']."', '".$_POST['max_questions']."', '".$_POST['course_id']."')");
//           print_r($con);
//           exit;
//     echo '<script>alert("Exam create successfully..");location.href="'.BASE_URL.'admin/exam-area.php";</script>';
// }
// ?>
<div class="row">
    <div class="col-md-4">
        <form action="" id="exam-form" method="POST">
            <input type="hidden" name="status" value="create_exam">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title"><i class="feather-plus me-2"></i>Add Exam</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Course</label>
                        <select name="course_id" required class="form-control select2" data-placeholder="Select A Course">
                            <option value="">Select Course</option>
                            <?php
                            $courses = $con->query("SELECT * FROM courses");
                            while($row = $courses->fetch_assoc()){
                                echo '<option value="'.$row['id'].'">'.$row['course_name'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Enter Exam Name</label>
                        <input type="text" name="exam_name" required class="form-control" placeholder="Enter Exam Name..">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Max Question List ON Paper</label>
                        <input type="number" name="max_questions" required class="form-control" placeholder="Enter Max Questions.." value="20">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary w-100 save-btn">
                        <i class="feather-save me-2"></i>Save Exam
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="col-md-8">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">List Exam</h5>
            </div>
            <div class="card-body custom-card-action p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="list-exams">
                        <thead>
                            <tr>
                                <th>#.</th>
                                <th>Course Name</th>
                                <th>Exam Title</th>
                                <th>Max Questions</th>
                                <th>Questions</th>
                                <th>Schedule</th>
                                <th>Status</th>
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
include 'includes/footer.php';
?>

<script>var base_url = '<?=BASE_URL?>';</script>

<link rel="stylesheet" href="theme/bower_components/select2/dist/css/select2.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
<script src="theme/bower_components/select2/dist/js/select2.full.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.3/js/bootstrapValidator.min.js"></script>

<script src="<?=BASE_URL?>admin/exam.js"></script>

<style>
    .flatpickr-calendar { z-index:99999999!important; }
    /* Ensure Select2 matches Duralux theme height */
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 1px solid #e2e7f1 !important;
        border-radius: 4px !important;
    }
</style>