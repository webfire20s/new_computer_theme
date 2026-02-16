<?php
// Handle POST request for certificate fetching
if (isset($_POST['status']) && $_POST['status'] == 'get_certificate') {
    require_once 'includes/config.php';
    
    $certificate_no = mysqli_real_escape_string($con, $_POST['certificate_no']);
    $admit = $con->query("SELECT * FROM certificates WHERE certificate_no = '$certificate_no'");
    
    if (!$admit->num_rows) {
        echo '<script>alert("Certificate not found.");location.href="get_certificate.php"</script>';
        exit;
    }

    $a = $admit->fetch_assoc();
    $enrollment_no = $a['enrollment_no'];
    $stu = $con->query("SELECT * FROM students WHERE enrollment_no = '$enrollment_no'");
    
    if ($stu->num_rows > 0) {
        $s = $stu->fetch_assoc();
        $r = $con->query("SELECT * FROM results WHERE enrollment_no = '".$s['enrollment_no']."'")->fetch_assoc();
        $c = $con->query("SELECT * FROM centers WHERE id = '".$s['center_id']."'")->fetch_assoc();
        $course_data = $con->query("SELECT * FROM courses WHERE id = '".$s['course_id']."'")->fetch_assoc();
        
        // Variables for the included certificate template
        $bg = '../format/certificate.jpg';
        $enroll_no = $s['enrollment_no'];
        $photo = '../uploads/students/'.$s['photo'];
        $name = $s['name'];
        $father = $s['father'];
        $serial_no = $a['serial_no'];
        $duration = $course_data['duration'];
        $dob = date("m-d-Y", strtotime($s['dob']));
        $issue_date = $a['issue_date'];
        $certificate_number = $c['id'];
        $du_start = date("d-m-Y", strtotime($s['dur_start']));
        $serial = $a['id'];
        $du_end = date("d-m-Y", strtotime($s['dur_ends']));
        $grade = $r['grade'];
        $isu_date = date("d-m-Y", strtotime($issue_date));
        $course_name = $course_data['course_name'];
        $course_short_name = $course_data['short_name'];
        $center_code = $c['center_number'];
        $center_name = $c['institute_name'];
        $course = $course_data['course_name'];
        $percentage = @$a['percentage'];
        $exam_month = date("M, Y", strtotime($issue_date));
        $session = $a['session'];

        // Triggers the external high-quality print template
        include '../certificate-backup-12-07-24.php';
        exit;
    } else {
        echo '<script>alert("Student records not matched.");location.href="get_certificate.php"</script>';
    }
} else {
    // Standard View (Search Form)
    require_once 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4 text-center">
            <h3 class="fw-bold text-dark mb-1">Verify & Download Certificate</h3>
            <p class="text-muted fs-12 mb-0">Enter the unique certificate number to retrieve student credentials.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-header bg-primary py-3 border-0 text-center">
                        <h5 class="card-title mb-0 text-white"><i class="feather-award me-2"></i>Certificate Search</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="post">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark">Certificate Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="feather-file-text text-primary"></i></span>
                                    <input type="text" class="form-control ps-1" name="certificate_no" placeholder="e.g. CERT/2024/001" required>
                                </div>
                                <div class="form-text fs-11 mt-2">Check the bottom of your physical certificate for this number.</div>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-primary btn-lg shadow-sm" type="submit" name="status" value="get_certificate">
                                    <i class="feather-search me-2"></i>Fetch Digital Copy
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-soft-light border-0 py-3 text-center">
                        <small class="text-muted fst-italic">Generated certificates are official documents of the institute.</small>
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