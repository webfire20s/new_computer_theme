<?php
require_once 'includes/header.php';

if ($_POST['status'] == 'insert') {
    $chk = $con->query("SELECT * FROM centers where email_id = '" . $_POST['email_id'] . "' AND contact_number = '" . $_POST['contact_number'] . "'");
    
    if (!($chk->num_rows)) {
        $img = photo_upload('image', 'centers');
        
        if ($img['status']) {
            // Escape all the values using mysqli_real_escape_string to prevent SQL injection
            $name = mysqli_real_escape_string($con, $_POST['name']);
            $institute_name = mysqli_real_escape_string($con, $_POST['institute_name']);
            $dob = mysqli_real_escape_string($con, $_POST['dob']);
            $pan_number = mysqli_real_escape_string($con, $_POST['pan_number']);
            $aadhar_number = mysqli_real_escape_string($con, $_POST['aadhar_number']);
            $center_full_address = mysqli_real_escape_string($con, $_POST['center_full_address']);
            $pincode = mysqli_real_escape_string($con, $_POST['pincode']);
            $whatsapp_number = mysqli_real_escape_string($con, $_POST['whatsapp_number']);
            $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
            $qualification_of_center_head = mysqli_real_escape_string($con, $_POST['qualification_of_center_head']);
            $reception = mysqli_real_escape_string($con, $_POST['reception']);
            $sr_no = mysqli_real_escape_string($con, $_POST['sr_no']);
            $authorization_no = mysqli_real_escape_string($con, $_POST['authorization_no']);
            $center_type = mysqli_real_escape_string($con, $_POST['center_type']);
            // $username = mysqli_real_escape_string($con, $_POST['username']);
            // $password = mysqli_real_escape_string($con, $_POST['password']);
            
            $query = "INSERT INTO `centers` (`center_type`,`sr_no`,`authorization_no`,`id`, `timestamp`, `center_number`, `name`, `institute_name`, `dob`, `pan_number`, `aadhar_number`, `center_full_address`,`pincode`, `state_id`, `city_id`, `no_of_computer_operator`, `no_of_class_room`, `total_computer`, `space_of_computer_center`, `whatsapp_number`, `contact_number`, `email_id`, `qualification_of_center_head`, `staff_room`, `water_supply`, `toilet`, `reception`,  `transection_id`, `status`, `image`) VALUES 
            ('$center_type','$sr_no','$authorization_no',NULL, CURRENT_TIMESTAMP, '" . time() . "', '$name', '$institute_name', '$dob', '$pan_number', '$aadhar_number', '$center_full_address','$pincode', '" . $_POST['state_id'] . "', '" . $_POST['city_id'] . "', '" . $_POST['no_of_computer_operator'] . "', '" . $_POST['no_of_class_room'] . "', '" . $_POST['total_computer'] . "', '" . $_POST['space_of_computer_center'] . "', '$whatsapp_number', '" . $_POST['contact_number'] . "', '$email_id', '$qualification_of_center_head', '" . $_POST['staff_room'] . "', '" . $_POST['water_supply'] . "', '" . $_POST['toilet'] . "', '$reception', '', '1', '$img[file_name]')";

            $data = $con->query($query);

            if ($data) {
                echo '<script>alert("Registration Success,Please Contact in BIIM");location.href="franchisee_form.php"</script>';
            } else {
                die('Error: ' . $con->error . '<br>Query: ' . $query);
            }
        } else {
            echo '<script>alert("Error in image uploading...");location.href="franchisee_form.php"</script>';
        }
    } else {
        echo '<script>alert("Already exists.");location.href="franchisee_form.php"</script>';
    }
}
?>
<!-- Your HTML form goes here -->

<!-- Your HTML form goes here -->

<br>
<div class="container mx-auto px-4">
    
	<div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
		<h1 class="text_heading text-center">FRANCHISE <span class="highlight_color">FORM</span></h1>

		<div class="mt-6">
			<form action="" method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-6">
				<div class="flex flex-col">
					<label class="font-medium mb-1">Sr. No.</label>
					<input type="text" name="sr_no" class="border rounded p-2 w-full" value="<?php echo getCenterSrNo(); ?>" required readonly>
				</div>
				<div class="flex flex-col">
					<label class="font-medium mb-1">Authorization No.</label>
					<input type="text" name="authorization_no" class="border rounded p-2 w-full" value="<?php echo getCenterAuthorizationNo(); ?>" required readonly>
				</div>
				<div class="flex flex-col">
					<label class="font-medium mb-1">Institute Owner Name</label>
					<input type="text" name="name" class="border rounded p-2 w-full" placeholder="Enter Institute Owner Name" required>
				</div>

				<div class="flex flex-col md:col-span-2">
					<label class="font-medium mb-1">Institute Name</label>
					<input type="text" name="institute_name" class="border rounded p-2 w-full" placeholder="Enter Institute Name" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Date of birth</label>
					<input type="date" name="dob" class="border rounded p-2 w-full" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Pan Number</label>
					<input type="text" name="pan_number" class="border rounded p-2 w-full" placeholder="Enter Pan Number" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Aadhar Number</label>
					<input type="number" name="aadhar_number" class="border rounded p-2 w-full" placeholder="Enter Aadhar Number" required>
				</div>
				
				<div class="flex flex-col">
                    <label class="font-medium mb-1">Center Type</label>
                    <select name="center_type" class="border rounded p-2 w-full" required>
                        <option value="">-- Select Center Type --</option>
                        <option value="Authorised Training Centre">Authorised Training Centre</option>
                        <option value="National Coordinator">National Coordinator</option>
                        <option value="State Coordinator">State Coordinator</option>
                        <option value="District Coordinator">District Coordinator</option>
                    </select>
                </div>


				<div class="flex flex-col md:col-span-3">
					<label class="font-medium mb-1">Institite Full Address</label>
					<textarea class="border rounded p-2 w-full" name="center_full_address" placeholder="Institite Full Address" required></textarea>
				</div>

				<div class="flex flex-col md:col-span-3">
					<label class="font-medium mb-1">Pincode</label>
					<input class="border rounded p-2 w-full" name="pincode" placeholder="Enter Pincode" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Upload Image of franchise Owner</label>
					<input type="file" name="image" class="border rounded p-2 w-full" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Select State</label>
					<select class="border rounded p-2 w-full get_city" name="state_id" required>
						<option value="">--Select--</option>
						<?
							$state = $con->query("SELECT * FROM states");
							while($s = $state->fetch_assoc())
							{
								echo '<option value="'.$s['id'].'">'.ucwords($s['state_name']).'</option>';
							}
						?>
					</select>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Select District <span id="load"></span></label>
					<select class="border rounded p-2 w-full list" name="city_id" required>
						<option value="">--Select--</option>
					</select>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Number of computer operators</label>
					<input type="number" name="no_of_computer_operator" class="border rounded p-2" placeholder="Enter Number of computer operators" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Number of class rooms</label>
					<input type="number" name="no_of_class_room" class="border rounded p-2" placeholder="Enter Number of class rooms" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Total Computers</label>
					<input type="number" name="total_computer" class="border rounded p-2" placeholder="Enter Total Computers" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Space of Computer Center</label>
					<input type="number" name="space_of_computer_center" class="border rounded p-2" placeholder="Enter Space of Computer Center" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Whatsapp Number</label>
					<input type="number" name="whatsapp_number" class="border rounded p-2" placeholder="Enter Whatsapp Number" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Contact Number</label>
					<input type="number" name="contact_number" class="border rounded p-2" placeholder="Enter Contact Number" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">E-Mail ID</label>
					<input type="email" name="email_id" class="border rounded p-2" placeholder="Enter E-Mail ID" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Qualification of institute head</label>
					<input type="text" name="qualification_of_center_head" class="border rounded p-2" placeholder="Enter Qualification of institute head" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Reception</label>
					<input type="text" name="reception" class="border rounded p-2" placeholder="Enter Reception" required>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Staff Room</label>
					<div class="flex gap-4 mt-2">
						<label class="flex items-center gap-1">Yes <input type="radio" name="staff_room" value="yes" required></label>
						<label class="flex items-center gap-1">No <input type="radio" name="staff_room" value="no" required></label>
					</div>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Water Supply</label>
					<div class="flex gap-4 mt-2">
						<label class="flex items-center gap-1">Yes <input type="radio" name="water_supply" value="yes" required></label>
						<label class="flex items-center gap-1">No <input type="radio" name="water_supply" value="no" required></label>
					</div>
				</div>

				<div class="flex flex-col">
					<label class="font-medium mb-1">Toilet</label>
					<div class="flex gap-4 mt-2">
						<label class="flex items-center gap-1">Yes <input type="radio" name="toilet" value="yes" required></label>
						<label class="flex items-center gap-1">No <input type="radio" name="toilet" value="no" required></label>
					</div>
				</div>

				<div class="md:col-span-3 text-center mt-4">
					<input type="hidden" name="status" value="insert">
					<button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Submit</button>
				</div>

			</form>
		</div>
	</div>
</div>

<?
include 'includes/footer.php';
?>

<script type="text/javascript">
    $(document).ready(function() {
        $('.get_city').change(function() {
            var stateId = $(this).val();
            var dataString = 'state_id=' + stateId + '&status=get_city';

            $.ajax({
                url: "admin/Ajax.php", // Update with the correct URL
                type: "POST",
                data: dataString,
                beforeSend: function() {
                    $('#load').html('<i class="text-danger"><i class="fa fa-spinner fa-spin"></i> Loading...</i>');
                },
                success: function(response) {
                    $('.list').html(response);
                },
                complete: function() {
                    $('#load').html('<i class="text-success"> Complete <i class="fa fa-check-circle"></i></i>');
                }
            });
        });
    });
</script>
