<?
require_once 'includes/header.php';
if(($_POST['status'] ?? '')=='admit_card')
{
	$chk = $con->query("SELECT * FROM admit_card where enrollment_no = '".$_POST['enrollment_no']."' OR roll_no = '".$_POST['roll_no']."'");
	if(!($chk->num_rows))
	{
		$con->query("INSERT INTO `admit_card` (`id`, `timestamp`, `enrollment_no`, `roll_no`, `course_id`, `center_id`, `exam_center`, `exam_date`, `exam_time`) VALUES (NULL, CURRENT_TIMESTAMP, '".$_POST['enrollment_no']."', '".$_POST['roll_no']."', '".$_POST['course_id']."', '".$_GET['center_id']."', '".$_POST['exam_center']."', '".$_POST['exam_date']."', '".$_POST['exam_time']."')");
		echo '<script>alert("Admit Card Generate Successfully.");location.href="create_admit_card.php"</script>';
	}
	else
	{
	    echo '<script>alert("Admit Card Already Exists.");location.href="create_admit_card.php"</script>';
	}
}
if(($_GET['action'] ?? '')=='del')
{
	$con->query("DELETE FROM admit_card where id = '".$_GET['id']."'");
	echo '<script>alert("Admit Card Deleted.");location.href="create_admit_card.php"</script>';
}
// Replace line 21 with this:
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enrollment_no'])) {
    $enrollment_no = $_POST['enrollment_no'];
    error_log("Received enrollment_no: " . $enrollment_no);
    // Move the rest of your form processing logic inside this block
}
?>
<div class="row">
    <div class="col-12">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">Generate Admit Card</h5>
            </div>
            <div class="card-body">
                <?php
                $student = $con->query("SELECT * FROM students WHERE status = '1' AND center_id = '".$_SESSION['center']['id']."'");
                if($student->num_rows > 0):
                ?>
                    <form action="" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Enrollment No.</label>
                                <select class="form-control get_course" name="enrollment_no" required data-select2-selector="default">
                                    <option value="">--Select--</option>
                                    <?php
                                    while($stu = $student->fetch_assoc()) {
                                        $chk = $con->query("SELECT * FROM admit_card where enrollment_no = '".$stu['enrollment_no']."' ");
                                        if($chk->num_rows) continue;
                                        echo '<option value="'.$stu['enrollment_no'].'">'.$stu['enrollment_no'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Roll No.</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-hash"></i></span>
                                    <input type="number" class="form-control" name="roll_no" placeholder="Enter Roll No." required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course <span id="load" class="ms-1"></span></label>
                                <input type="hidden" name="course_id" value="" id="course_id">
                                <div class="input-group">
                                    <span class="input-group-text bg-soft-light"><i class="feather-book-open"></i></span>
                                    <input type="text" class="form-control" value="" id="data" readonly placeholder="Course details will auto-fill">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exam Center</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-map-pin"></i></span>
                                    <input type="text" class="form-control" name="exam_center" placeholder="Exam Center Name" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exam Date</label>
                                <input type="date" class="form-control" name="exam_date" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exam Time</label>
                                <input type="time" class="form-control" name="exam_time" required>
                            </div>

                            <div class="col-12 mt-3">
                                <button class="btn btn-primary" type="submit" name="status" value="admit_card">
                                    <i class="feather-save me-2"></i> Generate & Save
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-soft-danger d-flex align-items-center mt-4" role="alert">
                        <i class="feather-alert-octagon me-3"></i>
                        <div>Student Not Available or all admit cards already generated for this center.</div>
                    </div>
                <?php endif; ?>
            
	<div class="card-header">
        <h5 class="card-title">Generated Admit Cards</h5>
    </div>
    <div class="card-body custom-card-action p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Enrollment No.</th>
                        <th>Roll No.</th>
                        <th>Course Name</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $get = $con->query("SELECT * FROM admit_card");
                        while($g = $get->fetch_assoc())
                        {
                            $chk = $con->query("SELECT * FROM students WHERE `enrollment_no` = '".$g['enrollment_no']."' AND center_id = '".$_SESSION['center']['id']."'");
                            if(!$chk->num_rows)
                                continue;
                            
                            $course_data = $con->query("SELECT * FROM courses where id = '".$g['course_id']."'")->fetch_assoc();
                            
                            echo '<tr>
                                    <td class="ps-4 fw-bold text-dark">'.$g['enrollment_no'].'</td>
                                    <td><span class="badge bg-soft-primary text-primary">'.$g['roll_no'].'</span></td>
                                    <td>'.($course_data['course_name'] ?? 'N/A').'</td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="?id='.$g['id'].'&action=del" 
                                               class="btn btn-sm btn-light-danger" 
                                               onclick="return confirm(\'Are you sure you want to delete this admit card?\')">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>';
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($get->num_rows == 0): ?>
    <div class="card-footer text-center">
        <p class="text-muted mb-0">No records found.</p>
    </div>
    <?php endif; ?>
</div
<?
include 'includes/footer.php';
?>

<script>
    $('.get_course').change(function(){
    var dataString = 'enrollment_no='+$(this).val()+'&status=get_courses';
    $.ajax({
        url: "Ajax.php",
        type: "POST",
        data: dataString,
        beforeSend: function() {
            $('#load').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
        },
        success: function(res) {
            // Split the response into course name and course ID
            var data = res.split('|');
            var courseName = data[0];
            var courseId = data[1];
            
            // Set the value of the course input field and course_id hidden field
            $('#data').val(courseName);
            $('#course_id').val(courseId);
        },
        complete: function() {
            $('#load').html('<i class="text-success"><i class="fa fa-check-circle"></i> Complete</i>');
        }
    });
});

</script>