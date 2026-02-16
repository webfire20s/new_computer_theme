<?php
if (isset($_POST['status']) && $_POST['status'] == 'admit_card') {
    require_once 'includes/config.php';
    
    // Sanitize inputs
    $enrollment_no = mysqli_real_escape_string($con, $_POST['enrollment_no']);
    $dob = mysqli_real_escape_string($con, $_POST['dob']);

    $admit = $con->query("SELECT * FROM admit_card WHERE enrollment_no = '$enrollment_no'");
    $stu = $con->query("SELECT * FROM students WHERE enrollment_no = '$enrollment_no' AND dob = '$dob'");

    if ($stu->num_rows > 0 && $admit->num_rows > 0) {
        $s = $stu->fetch_assoc();
        $a = $admit->fetch_assoc();
        $c = $con->query("SELECT * FROM centers WHERE id = '".$s['center_id']."'")->fetch_assoc();
        $course = $con->query("SELECT * FROM courses WHERE id = '".$s['course_id']."'")->fetch_assoc();
        
        // Variables for the included admit_card.php template
        $bg = '../format/admit.jpg';
        $enroll_no = $s['enrollment_no'];
        $photo = '../uploads/students/'.$s['photo'];
        $name = $s['name'];
        $father = $s['father'];
        $dob_fmt = date("d-m-Y", strtotime($s['dob']));
        $roll_no = isset($a['roll_no']) ? $a['roll_no'] : 'N/A';
        $sl = str_pad($a['id'], 4, '0', STR_PAD_LEFT);
        $course_name = $course['course_name'];
        $course_short_name = $course['short_name'];
        $exam_date = date("d-m-Y", strtotime($a['exam_date']));
        $exam_time = $a['exam_time'];
        $exam_center = $a['exam_center'];
        $center_code = $c['center_number'];
        $center_name = $c['institute_name'];
        $duration = $a['duration'];

        // This triggers the full-page print template
        include '../admit_card.php';
        exit;
    } else {
        echo '<script>alert("Enrollment or Date of Birth does not match.");location.href="get_admit_card.php"</script>';
    }
} else {
    require_once 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Download Admit Card</h3>
            <p class="text-muted fs-12 mb-0">Enter student credentials to generate the official examination permit.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom text-center">
                        <h5 class="card-title mb-0 text-primary">Student Verification</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="post">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Enrollment Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-hash"></i></span>
                                    <input type="text" class="form-control" name="enrollment_no" placeholder="e.g., EN12345" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">Date of Birth</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-calendar"></i></span>
                                    <input type="date" class="form-control" name="dob" required>
                                </div>
                                <div class="form-text fs-11 mt-2">Format: Month / Day / Year</div>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-primary btn-lg shadow-sm" type="submit" name="status" value="admit_card">
                                    <i class="feather-download-cloud me-2"></i>Fetch Admit Card
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 py-3 text-center">
                        <small class="text-muted">Ensure pop-ups are allowed to view the print format.</small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
    include 'includes/footer.php';
}
?>

<script type="text/javascript">
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>