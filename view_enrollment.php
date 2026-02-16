<?php
require_once 'includes/header.php';
error_reporting(E_ALL); ini_set('display_errors', 1);

// Fetch the student details for the form
$id = $_GET['enrollment_no'];
$stmt = $con->prepare("SELECT * FROM students WHERE enrollment_no = ?");
$stmt->bind_param('s', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$course = $con->query("SELECT * FROM courses WHERE id = '".$row['course_id']."' ")->fetch_assoc();
$center = $con->query("SELECT * FROM centers WHERE id = '".$row['center_id']."'")->fetch_assoc();
$state = $con->query("SELECT * FROM states WHERE id = '".$row['state']."'")->fetch_assoc();
$city = $con->query("SELECT * FROM city WHERE id = '".$row['distric']."'")->fetch_assoc();
?>







<div class="max-w-7xl mx-auto p-4" id="printable">
    <div class="bg-white border border-gray-300 rounded shadow">
        <div class="border-b px-4 py-3">
            <h3 class="text-center text-lg font-semibold">Enrollment Verification Details</h3>
        </div>

        <div class="p-4">
            <form method="POST" enctype="multipart/form-data">
                <h5 class="font-semibold mb-3">1. Registration Details / पंजीयन का विवरण</h5>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Registration Date</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['reg_date']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Registration sought for / के लिए पंजीयन</label>
                        <input readonly class="w-full border rounded px-3 py-2" value="<?php echo $row['session']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Enrollment_no</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['enrollment_no']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Course</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $course['course_name']; ?>">
                    </div>
                </div>

                <h5 class="font-semibold mt-6 mb-3">2. मान्यता प्राप्त संस्थान के नाम का चयन करें</h5>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Applied Through</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="Through institute">
                    </div>

                    <div>
                        <label class="block font-medium">Select Center</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $center['institute_name']; ?>">
                    </div>
                </div>

                <h5 class="font-semibold mt-6 mb-3">3. Applicants Personal Details / आवेदक का व्यक्तिगत विवरण</h5>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Applicant name / आवेदक का पूरा नाम</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['name']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Father name / पिता का नाम</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['father']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Mother name / माता का नाम</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['mother']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Gender / लिंग</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['gender']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Date of Birth / जन्म की तारीख</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['dob']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">State / राज्य</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $state['state_name']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">District / जिला</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo @$city['city_name']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Address Line 1 / पता पंक्ति 1</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['address1']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Address Line 2 / पता पंक्ति 2</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['address2']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Address Line 3 / पता पंक्ति 3</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['address3']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Pin Code / पिन कोड</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['pincode']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Mobile No / मोबाइल नंबर</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['mobile']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Email Id / ईमेल आईडी</label>
                        <input readonly type="email" class="w-full border rounded px-3 py-2" value="<?php echo $row['email']; ?>">
                    </div>
                </div>

                <h5 class="font-semibold mt-6 mb-3">4. Details of Last Qualifying Examination Passed / अंतिम उत्तीर्ण परीक्षा का विवरण</h5>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Highest Education Qualification</label>
                        <input readonly class="w-full border rounded px-3 py-2" value="<?php echo $row['qualification']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Year Of Passing</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['p_year']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Duration Start</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['dur_start']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Duration Ends</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['dur_ends']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Aadhar No</label>
                        <input readonly type="text" class="w-full border rounded px-3 py-2" value="<?php echo $row['adhar']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Category</label>
                        <input readonly class="w-full border rounded px-3 py-2" value="<?php echo $row['categary']; ?>">
                    </div>

                    <div>
                        <label class="block font-medium">Photo</label>
                        <img src="../uploads/students/<?php echo $row['photo']; ?>" class="mt-2 h-24">
                    </div>

                    <div>
                        <label class="block font-medium">Sign</label>
                        <img src="../uploads/students/<?php echo $row['sign']; ?>" class="mt-2 h-12">
                    </div>

                    <div>
                        <label class="block font-medium">Thumb</label>
                        <img src="../uploads/students/<?php echo $row['thumb']; ?>" class="mt-2 h-12">
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <a onclick="printDiv('printable')" class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">
                        <i class="fa fa-print mr-2"></i> Print
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>
<?php
require_once 'includes/footer.php';
?>
