<?php
require_once 'includes/header.php';
require_once 'admin/includes/config.php';

if ($_POST['status'] == 'get_certificate' || isset($_GET['certificate-no'])) {
    if (isset($_GET['certificate-no'])) {
        $certificate_no = $_GET['certificate-no'];
    } else {
        $certificate_no = $_POST['certificate_no'];
    }
    
    $dob = isset($_GET['dob']) ?  $_GET['dob'] :$_POST['dob'];
	// $dob = date('Y-d-m',strtotime($dob));
 	// print_r($dob);exit;
    // Prepare the statement to fetch certificate details
    $stmt = $con->prepare("SELECT * FROM certificates WHERE certificate_no = ? AND dob = ?");
    $stmt->bind_param("ss", $certificate_no, $dob);
    $stmt->execute();
    $admit = $stmt->get_result();

    if (!$admit->num_rows) {
        echo '<script>alert("Certificate not found.");location.href="get_certificate.php"</script>';
        return false;
    }

    $a = $admit->fetch_assoc();
    $enrollment_no = $a['enrollment_no'];
    $total_marks = $a['total_marks'];
    $obtain_marks = $a['obtain_marks'];
    $percentage = $a['percentage'];

    // Prepare the statement to fetch student details
    $stmt = $con->prepare("SELECT * FROM students WHERE enrollment_no = ?");
    $stmt->bind_param("s", $enrollment_no);
    $stmt->execute();
    $stu = $stmt->get_result();

    if ($stu->num_rows > 0) {
        $s = $stu->fetch_assoc();

        // Prepare the statement to fetch result details
        $stmt = $con->prepare("SELECT * FROM results WHERE enrollment_no = ?");
        $stmt->bind_param("s", $s['enrollment_no']);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();

        // Prepare the statement to fetch center details
        $stmt = $con->prepare("SELECT * FROM centers WHERE id = ?");
        $stmt->bind_param("s", $s['center_id']);
        $stmt->execute();
        $c = $stmt->get_result()->fetch_assoc();

        // Prepare the statement to fetch course details
        $stmt = $con->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->bind_param("s", $s['course_id']);
        $stmt->execute();
        $course = $stmt->get_result()->fetch_assoc();

        $bg = 'format/certificate.jpg';
        $photo = 'uploads/students/' . $s['photo'];
        $name = $s['name'];
        $father = $s['father'];
        $serial_no = $a['serial_no'];
        $duration = $course['duration'];
        $dob = date("m-d-Y", strtotime($s['dob']));
        $issue_date = $a['issue_date'];
        $du_start = date("d-m-Y", strtotime($s['dur_start']));
        $serial = $a['id'];
        $du_end = date("d-m-Y", strtotime($s['dur_ends']));
        $grade = $a['grade'];
        $isu_date = date("d-m-Y", strtotime($issue_date));
        $course_name = $course['course_name'];
        $course_short_name = $course['short_name'];
        $center_code = $c['center_number'];
        $center_name = $c['institute_name'];
        $session = $a['session'];
    // print_r($_POST);EXIT;
?>

        <div class="max-w-2xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">

    <div class="mb-4">
        <h5 class="text-center text-xl font-semibold text-gray-800">Certificate Verification</h5>
    </div>

    <div id="printableArea" class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
            <tbody class="divide-y divide-gray-200">
                <tr class="bg-gray-50">
                    <th class="text-left px-4 py-2 font-medium">Name</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($s['name']); ?></td>
                </tr>
                <tr>
                    <th class="text-left px-4 py-2 font-medium">Father Name</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($s['father']); ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <th class="text-left px-4 py-2 font-medium">Enrollment NO</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($s['enrollment_no']); ?></td>
                </tr>
                <tr>
                    <th class="text-left px-4 py-2 font-medium">Certificate No</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($certificate_no); ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <th class="text-left px-4 py-2 font-medium">Issue Date</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($isu_date); ?></td>
                </tr>
                <tr>
                    <th class="text-left px-4 py-2 font-medium">Course</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($course['course_name']); ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <th class="text-left px-4 py-2 font-medium">Session</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($du_start); ?> to <?php echo htmlspecialchars($du_end)?></td>
                </tr>
                <tr>
                    <th class="text-left px-4 py-2 font-medium">Course Duration</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($course['duration']); ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <th class="text-left px-4 py-2 font-medium">Total Marks</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($total_marks); ?></td>
                </tr>
                <tr>
                    <th class="text-left px-4 py-2 font-medium">Obtain Marks</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($obtain_marks); ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <th class="text-left px-4 py-2 font-medium">Total Percentage</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($percentage); ?>%</td>
                </tr>
                <tr>
                    <th class="text-left px-4 py-2 font-medium">Grade</th>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($grade); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a target="_blank" href="/view-certificate.php?certificate-no=<?php echo htmlspecialchars($certificate_no); ?>"
               class="text-red-600 hover:text-red-700 font-medium">View Certificate</a>
        </div>
    </div>

    <div class="mt-4 text-center">
        <button onclick="printDiv('printableArea')"
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded transition-colors">
            <i class="fa fa-print mr-2"></i> Print
        </button>
    </div>

</div>

<?php
    } else {
        echo '<script>alert("Enrollment or date of birth not matched.");location.href="get_certificate.php"</script>';
    }
} else {
?>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">

    <div class="mb-4">
        <h3 class="text-center text-xl font-semibold text-gray-800">Certificate</h3>
    </div>

    <div>
        <form action="" method="post" class="space-y-4">
            
            <div>
                <label class="block text-gray-700 font-medium mb-1">Certificate No.</label>
                <input type="text" name="certificate_no" placeholder="Enter Certificate No."
                       required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"/>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-1">Date of Birth</label>
                <input type="date" name="dob" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"/>
            </div>

            <div class="text-center">
                <button type="submit" name="status" value="get_certificate"
                        class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded transition-colors">
                    Submit
                </button>
            </div>

        </form>
    </div>
    
</div>

<?php
}
require_once 'includes/footer.php';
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
