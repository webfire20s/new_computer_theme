<?
require_once 'includes/header.php';

if($_POST['status']=='enrollment_verification')
{
    $get = $con->query("SELECT * FROM students where enrollment_no = '".$_POST['enrollment_no']."' AND dob = '".$_POST['dob']."' AND status = 1");
   
    if($get->num_rows)
    {
        $g = $get->fetch_assoc();
         $center = $con->query("SELECT * FROM centers where id = '".$g['center_id']."'")->fetch_assoc();
         $course = $con->query("SELECT * FROM courses where id = '".$g['course_id']."'")->fetch_assoc();
    	 
        ?>
        <style>
        .enrollment-verification {
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
        }
        .enrollment-verification h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .enrollment-verification table {
            width: 100%;
        }
        .enrollment-verification td {
            padding: 8px;
            vertical-align: middle;
        }
        .enrollment-verification .photo {
            text-align: center;
        }
        .enrollment-verification .photo img {
            max-width: 100px;
            border-radius: 4px;
        }
        .btn-print {
            text-align: center;
            margin-top: 20px;
        }
    </style>
    
    <div class="max-w-4xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg" id="printable">
    
    <h2 class="text-2xl font-bold text-center mb-6">Enrollment Verification</h2>
    
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 text-left">
            <tbody class="divide-y divide-gray-200">
                <tr class="bg-gray-50">
                    <td class="px-4 py-2 font-medium w-1/3">Institute</td>
                    <td class="px-4 py-2 w-1/3"><?php echo $center['institute_name']; ?></td>
                    <td class="px-4 py-2 w-1/3" rowspan="10" class="flex justify-center">
                        <img src="../uploads/students/<?php echo $g['photo']; ?>" alt="Student Photo" class="w-32 h-32 object-cover rounded-lg">
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-2 font-medium">Name</td>
                    <td class="px-4 py-2"><?php echo $g['name']; ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2 font-medium">Father's Name</td>
                    <td class="px-4 py-2"><?php echo $g['father']; ?></td>
                </tr>
                <tr>
                    <td class="px-4 py-2 font-medium">Enrollment NO</td>
                    <td class="px-4 py-2"><?php echo $g['enrollment_no']; ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2 font-medium">Education Period</td>
                    <td class="px-4 py-2"><?php echo $g['dur_start']?> To <?=$g['dur_ends']?></td>
                </tr>
                <tr>
                    <td class="px-4 py-2 font-medium">Session</td>
                    <td class="px-4 py-2"><?php echo $g['session']; ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2 font-medium">Course</td>
                    <td class="px-4 py-2"><?php echo $course['course_name']; ?></td>
                </tr>
                <tr>
                    <td class="px-4 py-2 font-medium">Mobile</td>
                    <td class="px-4 py-2"><?php echo $g['mobile']; ?></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2 font-medium">Email</td>
                    <td class="px-4 py-2"><?php echo $g['email']; ?></td>
                </tr>
                <tr>
                    <td class="px-4 py-2 font-medium">Aadhar No</td>
                    <td class="px-4 py-2"><?php echo $g['adhar']; ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex gap-4 justify-center">
        <a href="view_enrollment.php?enrollment_no=<?=$g['enrollment_no']?>">
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded flex items-center gap-2">
                <i class="fa fa-eye"></i> View
            </button>
        </a>
        <button onclick="printDiv('printable')" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded flex items-center gap-2">
            <i class="fa fa-print"></i> Print
        </button>
    </div>

</div>

                <?
    }
    else
    {
        echo '<div class="alert alert-danger">Invalid Enrollment No. OR Date of birth!</div>';
    }
}else{
?>
<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">
    
    <h3 class="text-2xl font-bold text-center mb-6">
        ENROLLMENT <span class="text-red-600">VERIFICATION</span>
    </h3>
    
    <form action="" method="post" class="space-y-4">
        
        <div class="flex flex-col">
            <label class="mb-1 font-medium text-gray-700">Enrollment No.</label>
            <input type="text" name="enrollment_no" placeholder="Enter Enrollment No."
                class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
        </div>
        
        <div class="flex flex-col">
            <label class="mb-1 font-medium text-gray-700">Date of Birth</label>
            <input type="date" name="dob"
                class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
        </div>
        
        <div class="flex justify-center">
            <button type="submit" name="status" value="enrollment_verification"
                class="bg-red-600 hover:bg-red-700 text-white font-medium px-6 py-2 rounded-md transition-colors">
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