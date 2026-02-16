<?php
require_once 'includes/header.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

function photo_uploads($file, $path) {
    $allowedExts = array("gif", "jpeg", "jpg", "png");
    $temp = explode(".", $_FILES[$file]["name"]);
    $extension = end($temp);
    $return = array();
    if ((($_FILES[$file]["type"] == "image/gif")
        || ($_FILES[$file]["type"] == "image/jpeg")
        || ($_FILES[$file]["type"] == "image/jpg")
        || ($_FILES[$file]["type"] == "image/pjpeg")
        || ($_FILES[$file]["type"] == "image/x-png")
        || ($_FILES[$file]["type"] == "image/png"))
        && in_array($extension, $allowedExts)) {
        if ($_FILES[$file]["error"] > 0) {
            echo '<div class="alert alert-danger">Return Code: ' . $_FILES[$file]["error"] . '</div>';
        } else {
            $originalFilename = $_FILES[$file]["name"];
            $fileExtension = pathinfo($originalFilename, PATHINFO_EXTENSION);
            $uniqueIdentifier = uniqid(); // Generates a unique identifier
            $newfilename = 'product__' . $uniqueIdentifier . '.' . $fileExtension;

            $uploadDir = 'uploads/' . $path . '/';
            $uploadPath = $uploadDir . $newfilename;
            if (file_exists($uploadPath)) {
                $return['error'] = '<div class="alert alert-danger">' . $_FILES[$file]["name"] . ' already exists</div>';
            } else {
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                move_uploaded_file($_FILES[$file]["tmp_name"], $uploadPath);
                $return['file_name'] = $newfilename;
                $return['status'] = 1;
            }
        }
    } else {
        $return['status'] = 0;
    }
    return $return;
}

if (isset($_POST['student']) && $_POST['student'] == 'insert') {
    $mobile = isset($_POST['mobile_no']) ? $_POST['mobile_no'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';

    // $result = $con->query("SELECT * FROM students WHERE mobile = '$mobile' AND email = '$email'");

    // if ($result->num_rows == 0) {
        $img = photo_uploads('photo', 'students');
    	$image = $img['status'] ? $img['file_name'] : '';

        $signature = photo_uploads('sign', 'students');
        $sign = $signature['status'] ? $signature['file_name'] : '';

        $thumb = photo_uploads('thumb', 'students');
        $th = $thumb['status'] ? $thumb['file_name'] : '';

        // Collect all POST data into variables
        $enrollment_no = $_POST['enrollment_no'];
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $father_name = $_POST['father_name'];
        $mother_name = $_POST['mother_name'];
        $dob = $_POST['dob'];
        $state_id = $_POST['state_id'];
        $city_id = $_POST['city_id'];
        $address1 = $_POST['address1'];
    	 $address2 = $_POST['address2'];
     $address3 = $_POST['address3'];
        $year = $_POST['p_year'];
        $course_id = $_POST['course_id'];
        $center_id = $_POST['center_id'];
     
        $categary = $_POST['categary'];
        $pincode = $_POST['pincode'];
        $aadhar = $_POST['aadhar_no'];
    	$session = $_POST['session'];
        $status = 0;  // Set status value as required
    	$qualification = $_POST['qualification'];
        $reg_date = date('Y-m-d');
        

        $query = "INSERT INTO students 
                  (reg_date,qualification,enrollment_no, name, gender, father, mother, dob, mobile, email, state, distric, address1,address2 ,address3,p_year, course_id, center_id, photo, status,  is_deleted, categary, sign, thumb, pincode, adhar,session) 
                  VALUES 
                  ('$reg_date','$qualification','$enrollment_no', '$name', '$gender', '$father_name', '$mother_name', '$dob', '$mobile', '$email', '$state_id', '$city_id', '$address1','$address2','$address3', '$year', '$course_id', '$center_id', '$image', '$status',  '0', '$categary', '$sign', '$th', '$pincode', '$aadhar','$session')";

        if ($con->query($query)) {
            $id = $con->insert_id;
            echo '<script>alert("Student Registration Success."); location.href="' . BASE_URL . 'student_details.php?id=' . $id . '"</script>';
        } else {
            echo '<script>alert("Something Went Wrong."); location.href="' . BASE_URL . 'student_form.php"</script>';
        }
    // } else {
    //     echo '<script>alert("Student already exists."); location.href="' . BASE_URL . 'student_form.php"</script>';
    // }
}

$max_id_query = $con->query("SELECT MAX(id) AS max_id FROM students");
$max_id_row = $max_id_query->fetch_assoc();
$new_id_no = $max_id_row['max_id'] + 1;
$new_id_no = str_pad($new_id_no, 4, "0", STR_PAD_LEFT);
?>
<div class="max-w-6xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">

    <h3 class="text-2xl font-bold text-center mb-6">REGISTRATION APPLICATION FORM</h3>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">

        <!-- 1. Registration Details -->
        <div>
            <h5 class="text-lg font-semibold mb-3">1. Registration Details / पंजीयन का विवरण</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label for="registration-sought" class="block mb-1 font-medium">Registration sought for / के लिए पंजीयन</label>
                    <select name="session" id="registration-sought" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600" required>
                        <option value="">Select Session</option>
                        <option value="2022">2022</option>
                        <option value="2022-2023">2022-2023</option>
                        <option value="2023">2023</option>
                        <option value="2023-2024">2023-2024</option>
                        <option value="2024">2024</option>
                        <option value="2024-2025">2024-2025</option>
                        <option value="2025">2025</option>
                        <option value="2025-2026">2025-2026</option>
                        <option value="2026">2026</option>
                        <option value="2026-2027">2026-2027</option>
                        <option value="2027">2027</option>
                        <option value="2027-2028">2027-2028</option>
                        <option value="2028">2028</option>
                        <option value="2028-2029">2028-2029</option>
                        <option value="2029">2029</option>
                        <option value="2029-2030">2029-2030</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Enrollment No</label>
                    <input type="text" name="enrollment_no" value="<?= ENROLLMENT_NO . $new_id_no ?>" readonly
                        class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 cursor-not-allowed">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Course</label>
                    <select name="course_id" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option>--SELECT COURSE--</option>
                        <?php
                        $course = $con->query("SELECT * FROM `courses`");
                        if ($course->num_rows > 0) {
                            while ($c = $course->fetch_assoc()) {
                                echo '<option value=' . $c['id'] . '>' . $c['course_name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

            </div>
        </div>

        <!-- 2. Selected Institute -->
        <div>
            <h5 class="text-lg font-semibold mb-3">2. मान्यता प्राप्त संस्थान के नाम का चयन करें</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-medium">Applied Through</label>
                    <input type="text" value="Through institute" readonly
                        class="w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 cursor-not-allowed">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Select Center</label>
                    <select name="center_id" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option>--SELECT CENTER--</option>
                        <?php
                        $center = $con->query("SELECT * FROM `centers`");
                        if ($center->num_rows > 0) {
                            while ($c = $center->fetch_assoc()) {
                                echo '<option value=' . $c['id'] . '>' . $c['institute_name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

            </div>
        </div>

        <!-- 3. Personal Details -->
        <div>
            <h5 class="text-lg font-semibold mb-3">3. Applicants Personal Details / आवेदक का व्यक्तिगत विवरण</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-medium">Applicant name / आवेदक का पूरा नाम</label>
                    <input type="text" name="name" placeholder="Applicant name" class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Father name / पिता का नाम</label>
                    <input type="text" name="father_name" placeholder="Enter Father name" class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Mother Name / माता का नाम</label>
                    <input type="text" name="mother_name" placeholder="Enter Mother Name" class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Gender / लिंग</label>
                    <div class="flex items-center gap-4">
                        <label><input type="radio" name="gender" value="Male" class="mr-1"> Male</label>
                        <label><input type="radio" name="gender" value="Female" class="mr-1"> Female</label>
                    </div>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Date of Birth / जन्म दिनांक (DD-MM-YYYY)</label>
                    <input type="date" name="dob" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Category / वर्ग</label>
                    <select name="categary" class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option value="">Select Category</option>
                        <option value="general">General</option>
                        <option value="OBC">OBC</option>
                        <option value="SC/ST">SC/ST</option>
                    </select>
                </div>

            </div>
        </div>

        <!-- 4. Contact Details -->
        <div>
            <h5 class="text-lg font-semibold mb-3">4. Contact Details / संपर्क विवरण</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-medium">Mobile No / मोबाइल नंबर</label>
                    <input type="text" name="mobile_no" placeholder="Enter Mobile No" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Email Address / ईमेल पता</label>
                    <input type="email" name="email" placeholder="Enter Email Address" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

            </div>
        </div>

        <!-- 5. Permanent Address -->
        <div>
            <h5 class="text-lg font-semibold mb-3">5. Permanent Address Details / स्थाई पता विवरण</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-medium">Address Line 1./ पता पंक्ति 1</label>
                    <input type="text" name="address1" placeholder="Enter Address Line 1" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Address Line 2/ पता पंक्ति 2</label>
                    <input type="text" name="address2" placeholder="Enter Address Line 2" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Address Line 3 / पता पंक्ति 3</label>
                    <input type="text" name="address3" placeholder="Enter Address Line 3" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Select State / राज्य का नाम</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 get_city" name="state_id" required>
                        <option value="">--Select--</option>
                        <?php
                        $state = $con->query("SELECT * FROM states");
                        while ($s = $state->fetch_assoc()) {
                            echo '<option value="' . $s['id'] . '">' . ucwords($s['state_name']) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Select District / शहर का नाम <span id="load"></span></label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 list" name="city_id" required>
                        <option value="">--Select--</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Pincode / पिन कोड</label>
                    <input type="text" name="pincode" placeholder="Enter Pincode" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

            </div>
        </div>

        <!-- 6. Education Details -->
        <div>
            <h5 class="text-lg font-semibold mb-3">6. Educational/ Qualification Details / शैक्षिक / योग्यता का विवरण</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-medium">Highest Education Qualification / उच्चतम शैक्षिक योग्यता</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2" name="qualification">
                        <option value="">Select Qualification</option>
                        <option value="High School Below">High School Below</option>
                        <option value="High School ">High School </option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Graduate">Graduate</option>
                        <option value="Post Graduate">Post Graduate</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Year Of Passing / उत्तीर्ण वर्ष</label>
                    <input type="text" name="p_year" placeholder="Enter Year Of Passing" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>

            </div>
        </div>

        <!-- 7. Identification -->
        <div>
            <h5 class="text-lg font-semibold mb-3">7. Identification details / पहचान विवरण</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-medium">Upload Photo / फोटो अपलोड करें</label>
                    <input type="file" name="photo" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Upload Signature / हस्ताक्षर अपलोड करें</label>
                    <input type="file" name="sign" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                </div>

                <!--<div>-->
                <!--    <label class="block mb-1 font-medium">Upload Thumb Impression / अंगूठे का निशान अपलोड करें</label>-->
                <!--    <input type="file" name="thumb" class="w-full border border-gray-300 rounded-md px-3 py-2" required>-->
                <!--</div>-->

                <div>
                    <label class="block mb-1 font-medium">Aadhar No / आधार संख्या</label>
                    <input type="text" name="aadhar_no" placeholder="Enter Adhar No" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                </div>

            </div>
        </div>

        <!-- Declaration -->
        <div>
            <h5 class="text-lg font-semibold mb-3">Declaration / घोषणा</h5>
            <div class="flex items-start gap-3">
                <input type="checkbox" class="mt-1" id="declaration" required>
                <label for="declaration" class="text-sm">
                    I certify that all the information submitted by me in this Online Registration Application Form is true...
                    <br>
                    यह प्रमाणित किया जाता है कि मेरे द्वारा ऑनलाइन पंजीकरण आवेदन प्रपत्र में दी गई सूचना मेरे ज्ञान विश्वास से सत्य व सही है...
                </label>
            </div>
        </div>

        <!-- Submit -->
        <div class="text-center">
            <button type="submit" name="student" value="insert" class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2 rounded-md transition">
                <i class="fa fa-save"></i> Submit
            </button>
        </div>

    </form>

</div>


<?php
require_once 'includes/footer.php';
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script type="text/javascript">
   $('.get_city').change(function(){
    var dataString = 'state_id=' + $(this).find(':selected').val() + '&status=get_city';
    $.ajax({
        url: "../admin/Ajax.php",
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
