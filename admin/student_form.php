<?php
require_once 'includes/header.php';

// Recommended: Move these to a global config for production security
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['student']) && $_POST['student'] === 'insert') {
    
    // 1. Sanitize and Collect Text Data
    // Using filter_input for basic sanitization
    $mobile = filter_input(INPUT_POST, 'mobile_no', FILTER_SANITIZE_SPECIAL_CHARS);
    $email  = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $enrollment_no = filter_input(INPUT_POST, 'enrollment_no', FILTER_SANITIZE_SPECIAL_CHARS);
    $name   = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_SPECIAL_CHARS);
    $father_name = filter_input(INPUT_POST, 'father_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $mother_name = filter_input(INPUT_POST, 'mother_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $dob    = filter_input(INPUT_POST, 'dob', FILTER_SANITIZE_SPECIAL_CHARS);
    $state_id = filter_input(INPUT_POST, 'state_id', FILTER_SANITIZE_NUMBER_INT);
    $city_id  = filter_input(INPUT_POST, 'city_id', FILTER_SANITIZE_NUMBER_INT);
    $address1 = filter_input(INPUT_POST, 'address1', FILTER_SANITIZE_SPECIAL_CHARS);
    $address2 = filter_input(INPUT_POST, 'address2', FILTER_SANITIZE_SPECIAL_CHARS);
    $address3 = filter_input(INPUT_POST, 'address3', FILTER_SANITIZE_SPECIAL_CHARS);
    $course_id = filter_input(INPUT_POST, 'course_id', FILTER_SANITIZE_NUMBER_INT);
    $center_id = filter_input(INPUT_POST, 'center_id', FILTER_SANITIZE_NUMBER_INT);
    $categary = filter_input(INPUT_POST, 'categary', FILTER_SANITIZE_SPECIAL_CHARS);
    $pincode = filter_input(INPUT_POST, 'pincode', FILTER_SANITIZE_SPECIAL_CHARS);
    $aadhar = filter_input(INPUT_POST, 'aadhar_no', FILTER_SANITIZE_SPECIAL_CHARS);
    $session = filter_input(INPUT_POST, 'session', FILTER_SANITIZE_SPECIAL_CHARS);
    $reg_date = filter_input(INPUT_POST, 'reg_date', FILTER_SANITIZE_SPECIAL_CHARS);
    $qualification = filter_input(INPUT_POST, 'qualification', FILTER_SANITIZE_SPECIAL_CHARS);
    $p_year = filter_input(INPUT_POST, 'p_year', FILTER_SANITIZE_SPECIAL_CHARS);
    $status = 0;
    $is_deleted = 0;

    // Helper Function for Secure File Uploads
    function secureUpload($fileKey, $prefix) {
        if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== 0) return '';

        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/gif'];
        
        $fileName = $_FILES[$fileKey]['name'];
        $fileTmp  = $_FILES[$fileKey]['tmp_name'];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Security Check 1: Extension
        if (!in_array($fileExt, $allowedExts)) return '';

        // Security Check 2: Actual File Content (Mime-type)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $fileTmp);
        finfo_close($finfo);
        if (!in_array($mime, $allowedMime)) return '';

        // Security Check 3: Rename to random string to prevent execution
        $uniqueName = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $fileExt;
        $dest = '../uploads/students/' . $uniqueName;

        if (!is_dir('../uploads/students/')) {
            mkdir('../uploads/students/', 0755, true);
        }

        return move_uploaded_file($fileTmp, $dest) ? $uniqueName : '';
    }

    $image = secureUpload('photo', 'photo');
    $sign  = secureUpload('sign', 'sign');
    $th    = secureUpload('thumb', 'thumb');

    // 2. Use Prepared Statement for Database Entry
    $sql = "INSERT INTO students 
            (p_year, qualification, enrollment_no, name, gender, father, mother, dob, mobile, email, state, distric, address1, address2, address3, year, course_id, center_id, photo, status, is_deleted, categary, sign, thumb, pincode, adhar, session, reg_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);
    
    // "ssssssssssiisssiiisiiissss" represents the data types (s=string, i=integer)
    $stmt->bind_param(
        "ssssssssssiisssiiisiiissss", 
        $p_year, $qualification, $enrollment_no, $name, $gender, $father_name, $mother_name, $dob, $mobile, $email, 
        $state_id, $city_id, $address1, $address2, $address3, $p_year, $course_id, $center_id, $image, $status, 
        $is_deleted, $categary, $sign, $th, $pincode, $aadhar, $session, $reg_date
    );

    if ($stmt->execute()) {
        $id = $stmt->insert_id;
        echo '<script>alert("Student Registration Success."); location.href="' . BASE_URL . 'student_details.php?id=' . $id . '"</script>';
    } else {
        // Log error for admin, show generic message to user
        error_log("Insert Error: " . $stmt->error);
        echo '<script>alert("Something Went Wrong. Please try again."); location.href="' . BASE_URL . 'student_form.php"</script>';
    }
    $stmt->close();
}

// 3. Securely fetch Max ID
$max_id_query = $con->query("SELECT MAX(id) AS max_id FROM students");
$max_id_row = $max_id_query->fetch_assoc();
$new_id_no = (int)$max_id_row['max_id'] + 1;
?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">
            <form method="POST" enctype="multipart/form-data">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4 text-center">
                        <h3 class="fw-bold text-primary mb-0">REGISTRATION APPLICATION FORM</h3>
                        <p class="text-muted mb-0">RJ DIGITAL COMPUTER EDUCATION</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">
                            <i class="feather-info me-2 text-primary"></i>1. Registration Details / पंजीयन का विवरण
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Registration Date</label>
                                <input type="date" name="reg_date" class="form-control shadow-none">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Registration sought for / के लिए पंजीयन</label>
                                <select class="form-select shadow-none" name="session" id="registration-sought">
                                    <option value="">Select Session</option>
                                    <?php 
                                        for($y=2022; $y<=2029; $y++) {
                                            $next = $y+1;
                                            echo "<option value='$y'>$y</option>";
                                            echo "<option value='$y-$next'>$y-$next</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Enrollment No</label>
                                <input type="text" name="enrollment_no" class="form-control bg-light shadow-none" value="<?= ENROLLMENT_NO . $new_id_no ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Course / कोर्स</label>
                                <select name="course_id" class="form-select shadow-none">
                                    <option>--SELECT COURSE--</option>
                                    <?php
                                    $course = $con->query("SELECT * FROM `courses`");
                                    if($course->num_rows > 0) {
                                        while($c = $course->fetch_assoc()) {
                                            echo '<option value='.$c['id'].'>'.$c['course_name'].'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">
                            <i class="feather-home me-2 text-success"></i>2. Institute Details / संस्थान का विवरण
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Applied Through</label>
                                <input type="text" class="form-control bg-light shadow-none" value="Through institute" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Select Center / केंद्र का चयन करें</label>
                                <select name="center_id" class="form-select shadow-none">
                                    <option>--SELECT CENTER--</option>
                                    <?php
                                    $center = $con->query("SELECT * FROM `centers`");
                                    if($center->num_rows > 0) {
                                        while($c = $center->fetch_assoc()) {
                                            echo '<option value='.$c['id'].'>'.$c['institute_name'].'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">
                            <i class="feather-user me-2 text-info"></i>3. Applicants Personal Details / व्यक्तिगत विवरण
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Applicant name / पूरा नाम</label>
                                <input type="text" name="name" class="form-control shadow-none" placeholder="Enter Full Name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Father name / पिता का नाम</label>
                                <input type="text" name="father_name" class="form-control shadow-none" placeholder="Enter Father Name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Mother Name / माता का नाम</label>
                                <input type="text" name="mother_name" class="form-control shadow-none" placeholder="Enter Mother name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted d-block">Gender / लिंग</label>
                                <div class="mt-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input shadow-none" type="radio" name="gender" id="male" value="Male">
                                        <label class="form-check-label" for="male">Male</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input shadow-none" type="radio" name="gender" id="female" value="Female">
                                        <label class="form-check-label" for="female">Female</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Date of Birth / जन्म दिनांक</label>
                                <input type="date" name="dob" class="form-control shadow-none" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Category / वर्ग</label>
                                <select name="categary" class="form-select shadow-none">
                                    <option value="">Select Category</option>
                                    <option value="General">General</option>
                                    <option value="OBC">OBC</option>
                                    <option value="SC">SC</option>
                                    <option value="ST">ST</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">
                            <i class="feather-map-pin me-2 text-warning"></i>4 & 5. Contact & Address Details / संपर्क एवं पता
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Mobile No / मोबाइल नंबर</label>
                                <input type="text" name="mobile_no" class="form-control shadow-none" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Email Address / ईमेल पता</label>
                                <input type="email" name="email" class="form-control shadow-none" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Address Line 1 / पता पंक्ति 1</label>
                                <input type="text" name="address1" class="form-control shadow-none" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Address Line 2</label>
                                <input type="text" name="address2" class="form-control shadow-none">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Address Line 3</label>
                                <input type="text" name="address3" class="form-control shadow-none">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Select State / राज्य</label>
                                <select class="form-select shadow-none get_city" name="state_id" required>
                                    <option value="">--Select--</option>
                                    <?php
                                    $state = $con->query("SELECT * FROM states");
                                    while($s = $state->fetch_assoc()) {
                                        echo '<option value="'.$s['id'].'">'.ucwords($s['state_name']).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Select District / शहर <span id="load"></span></label>
                                <select class="form-select shadow-none list" name="city_id" required>
                                    <option value="">--Select--</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Pincode / पिन कोड</label>
                                <input type="text" name="pincode" class="form-control shadow-none" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">
                            <i class="feather-file-text me-2 text-danger"></i>6 & 7. Education & Identification / योग्यता एवं पहचान
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Highest Qualification</label>
                                <select class="form-select shadow-none" name="qualification">
                                    <option value="">Select Qualification</option>
                                    <option value="High School Below">Below High School</option>
                                    <option value="High School">High School</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Graduate">Graduate</option>
                                    <option value="Post Graduate">Post Graduate</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Year Of Passing / उत्तीर्ण वर्ष</label>
                                <input type="text" name="p_year" class="form-control shadow-none" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Upload Photo</label>
                                <input type="file" name="photo" class="form-control shadow-none" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Upload Signature</label>
                                <input type="file" name="sign" class="form-control shadow-none" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold fs-11 text-uppercase text-muted">Aadhar No / आधार संख्या</label>
                                <input type="text" name="aadhar_no" class="form-control shadow-none" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-5">
                    <div class="card-body p-4">
                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input shadow-none" id="declaration" required>
                            <label class="form-check-label small text-muted px-2" for="declaration">
                                I certify that all information submitted is true... (मेरे द्वारा ऑनलाइन पंजीकरण आवेदन प्रपत्र में दी गई सूचना सत्य है...)
                            </label>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="student" value="insert" class="btn btn-primary btn-lg px-5 shadow-sm">
                                <i class="feather-save me-2"></i>Submit Application
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
   require_once 'includes/footer.php';
   ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script type="text/javascript">
   $('.get_city').change(function(){
    var dataString = 'state_id=' + $(this).find(':selected').val() + '&status=get_city';
    $.ajax({
        url: "Ajax.php",
        type: "POST",
        data: dataString,
        beforeSend: function() {
            $('#load').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
        },
        success: function($res) {
            $('.list').html($res);
        },
        complete: function() {
            $('#load').html('<i class="text-success"> Complete <i class="fa fa-check-circle"></i></i>');
        }
    });
   });
</script>