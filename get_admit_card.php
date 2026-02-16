<?
require_once 'admin/includes/config.php';
if($_POST['status']=='admit_card')

{
   
    

	$admit = $con->query("SELECT * FROM admit_card where admit_card.enrollment_no = '".$_POST['enrollment_no']."'");

	$stu = $con->query("SELECT * FROM students where enrollment_no = '".$_POST['enrollment_no']."' AND dob = '".$_POST['dob']."'");
	if($stu->num_rows>0 && $admit->num_rows>0)
	{
		$s = $stu->fetch_assoc();
		$a = $admit->fetch_assoc();
    // print_r($a);exit;
		$c = $con->query("SELECT * FROM centers where id = '".$s['center_id']."'")->fetch_assoc();
		$course = $con->query("SELECT * FROM courses where id = '".$s['course_id']."'")->fetch_assoc();
		
		$bg = 'format/admit.jpg';
		$enroll_no = $s['enrollment_no'];
		$photo = '../uploads/students/'.$s['photo'];
		$name = $s['name'];
		$father = $s['father'];
		$dob = $s['dob'];
		$roll_no =$a['roll_no'];
    // print_r($roll_no);exit;
		$sl = str_pad($a['id'], 4, '0', STR_PAD_LEFT);
		$course_name = $course['course_name'];
		$course_short_name = $course['short_name'];
		$exam_date = $a['exam_date'];
		$exam_time = $a['exam_time'];
		$exam_center = $a['exam_center'];
		$center_code = $c['center_number'];
		$center_name = $c['institute_name'];
		include 'admit_card.php';
		exit;
		?>
		<div class="max-w-lg mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">
    
    <div class="mb-4">
        <h5 class="text-xl font-semibold text-gray-800">Admit Card</h5>
    </div>

    <div id="printableArea" class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
            <tbody class="bg-white divide-y divide-gray-200">
                <tr class="hover:bg-gray-50">
                    <th class="px-4 py-2 text-left font-medium text-gray-700 border-b">Institute Name</th>
                    <td class="px-4 py-2 border-b"><?=$c['institute_name']?></td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <th class="px-4 py-2 text-left font-medium text-gray-700 border-b">Enrollment No.</th>
                    <td class="px-4 py-2 border-b"><?=$s['enrollment_no']?></td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <th class="px-4 py-2 text-left font-medium text-gray-700 border-b">Roll No.</th>
                    <td class="px-4 py-2 border-b"><?=$a['roll_no']?></td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <th class="px-4 py-2 text-left font-medium text-gray-700 border-b">Student Name</th>
                    <td class="px-4 py-2 border-b"><?=$s['name']?></td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <th class="px-4 py-2 text-left font-medium text-gray-700 border-b">Father Name</th>
                    <td class="px-4 py-2 border-b"><?=$s['father']?></td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <th class="px-4 py-2 text-left font-medium text-gray-700 border-b">Mother Name</th>
                    <td class="px-4 py-2 border-b"><?=$s['mother']?></td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <th class="px-4 py-2 text-left font-medium text-gray-700 border-b">Course</th>
                    <td class="px-4 py-2 border-b"><?=$course['course_name']?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex justify-end">
        <button onclick="printDiv('printableArea')" 
            class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded-md transition-colors">
            <i class="fa fa-print mr-1"></i> Print
        </button>
    </div>

</div>

		<?
	}
	else
	{
		echo '<script>alert("Enrollment or date of birth not matched.");location.href="get_admit_card.php"</script>';
	}
}
else
{
    require_once 'includes/header.php';
    echo '<br><div class="ContentHolder"><div class="container">';
?>
<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">
    
    <h3 class="text-2xl font-semibold text-center text-gray-800 mb-6">
        DOWNLOAD <span class="text-red-600">ADMIT CARD</span>
    </h3>

    <form action="" method="post" class="space-y-4">
        <div>
            <label class="block text-gray-700 font-medium mb-1">Enrollment No.</label>
            <input type="text" name="enrollment_no" placeholder="Enter Enrollment No." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-red-400">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Date of birth</label>
            <input type="date" name="dob" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-red-400">
        </div>

        <div>
            <button type="submit" name="status" value="admit_card"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 rounded-md transition-colors">
                Submit
            </button>
        </div>
    </form>

</div>

<?
}
echo '</div></div>';
include 'includes/footer.php';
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