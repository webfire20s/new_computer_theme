<?php
require_once 'includes/header.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['status']) && $_POST['status'] == 'admit_card') {
    $enrollment_no = mysqli_real_escape_string($con, $_POST['enrollment_no']);
    $roll_no = mysqli_real_escape_string($con, $_POST['roll_no']);
    
    $chk = $con->query("SELECT * FROM admit_card WHERE enrollment_no = '$enrollment_no' OR roll_no = '$roll_no'");

    if (!($chk->num_rows)) {
        $center_id = isset($_POST['center_id']) ? mysqli_real_escape_string($con, $_POST['center_id']) : '';
        $exam_center = mysqli_real_escape_string($con, $_POST['exam_center']);
        $exam_date = mysqli_real_escape_string($con, $_POST['exam_date']);
        $exam_time = mysqli_real_escape_string($con, $_POST['exam_time']);
        $duration = mysqli_real_escape_string($con, $_POST['duration']);
        $course_id = mysqli_real_escape_string($con, $_POST['course_id']);

        $data = $con->query("INSERT INTO `admit_card` (`duration`,`id`, `timestamp`, `enrollment_no`, `roll_no`, `course_id`, `center_id`, `exam_center`, `exam_date`, `exam_time`) VALUES ('$duration', NULL, CURRENT_TIMESTAMP, '$enrollment_no', '$roll_no', '$course_id', '$center_id', '$exam_center', '$exam_date', '$exam_time')");
        
        if (!$data) {
            die('Error: ' . $con->error);
        }
        echo '<script>alert("Admit Card Generated Successfully.");location.href="create_admit_card.php"</script>';
        exit;
    } else {
        echo '<script>alert("Admit Card Already Exists.");location.href="create_admit_card.php"</script>';
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $con->query("DELETE FROM admit_card WHERE id = '$id'");
    echo '<script>alert("Admit Card Deleted.");location.href="create_admit_card.php"</script>';
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Examination Management</h3>
            <p class="text-muted fs-12 mb-0">Generate and manage student admit cards for upcoming exams.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-printer me-2"></i>Generate Admit Card</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $student = $con->query("SELECT * FROM students WHERE status = '1'");
                        if($student->num_rows) {
                        ?>
                        <form action="" method="post" class="row">
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-label fw-semibold">Enrollment No.</label>
                                <select class="form-control form-select get_course" name="enrollment_no" required>
                                    <option value="">--Select Student--</option>
                                    <?php
                                    while($stu = $student->fetch_assoc()) {
                                        $chk = $con->query("SELECT * FROM admit_card where enrollment_no = '".$stu['enrollment_no']."' ");
                                        if($chk->num_rows) continue;
                                        echo '<option value="'.$stu['enrollment_no'].'">'.$stu['enrollment_no'].' ('.$stu['name'].')</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-label fw-semibold">Roll No.</label>
                                <input type="number" class="form-control" name="roll_no" placeholder="Enter Roll No." required>
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-label fw-semibold">Course <span id="load"></span></label>
                                <input type="hidden" name="course_id" value="" id="course_id">
                                <input type="text" class="form-control bg-light" value="" id="data" readonly placeholder="Auto-fills on selection">
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-label fw-semibold">Exam Center</label>
                                <input type="text" class="form-control" name="exam_center" placeholder="Center Name" required>
                            </div>
                            <div class="form-group col-md-2 mb-3">
                                <label class="form-label fw-semibold">Exam Date</label>
                                <input type="date" class="form-control" name="exam_date" required>
                            </div>
                            <div class="form-group col-md-2 mb-3">
                                <label class="form-label fw-semibold">Exam Time</label>
                                <input type="time" class="form-control" name="exam_time" required>
                            </div>
                            <div class="form-group col-md-4 mb-3">
                                <label class="form-label fw-semibold">Duration</label>
                                <input type="text" class="form-control" name="duration" placeholder="e.g. 3 Hours" required>
                            </div>
                            <div class="col-md-12 mt-2">
                                <button class="btn btn-primary shadow-sm" type="submit" name="status" value="admit_card">
                                    <i class="feather-save me-2"></i>Generate Admit Card
                                </button>
                            </div>
                        </form>
                        <?php
                        } else {
                            echo '<div class="alert alert-custom bg-soft-danger text-danger border-danger">No active students available to generate cards.</div>';
                        }
                        ?>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Generated Admit Cards</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Enrollment No.</th>
                                        <th>Roll No.</th>
                                        <th>Course Name</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = $con->query("SELECT * FROM admit_card ORDER BY id DESC");
                                    while($g = $get->fetch_assoc()) {
                                        $c = $g['course_id'] ? $con->query("SELECT * FROM courses where id = '".$g['course_id']."'")->fetch_assoc() : null;
                                        ?>
                                        <tr>
                                            <td><span class="fw-bold text-primary"><?= $g['enrollment_no'] ?></span></td>
                                            <td><span class="badge bg-soft-info text-info fs-11"><?= $g['roll_no'] ?></span></td>
                                            <td><?= ($c ? $c['course_name'] : '<span class="text-muted">N/A</span>') ?></td>
                                            <td class="text-center">
                                                <a href="?id=<?= $g['id'] ?>&action=del" 
                                                   class="btn btn-icon btn-soft-danger" 
                                                   onclick="return confirm('Delete this Admit Card?')"
                                                   title="Delete">
                                                    <i class="feather-trash-2"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$('.get_course').change(function () {
    var dataString = 'enrollment_no=' + $(this).val() + '&status=get_courses';
    $.ajax({
        url: "Ajax.php",
        type: "POST",
        data: dataString,
        dataType : 'json',
        beforeSend: function () {
            $('#load').html('<span class="spinner-border spinner-border-sm text-primary" role="status"></span>');
        },
        success: function (res) {
            $('#data').val(res.course_name);
            $('#course_id').val(res.id);
        },
        error: function (xhr, status, error) {
            console.error('AJAX Error:', status, error);
        },
        complete: function () {
            $('#load').html('<i class="feather-check-circle text-success fs-12"></i>');
        }
    });
});
</script>