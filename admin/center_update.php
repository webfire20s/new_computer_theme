<?
require_once 'includes/header.php';
if(($_POST['status'] ?? '')=='insert')
{
	if(empty($_FILES['image']['name']))
	{
	    $con->query("UPDATE `centers` SET `center_type` = '".$_POST['center_type']."',`session` = '".$_POST['session']."' ,`start_date` = '".$_POST['start_date']."',`valid_upto` = '".$_POST['valid_upto']."' ,`center_number` = '".$_POST['center_number']."' ,`name` = '".$_POST['name']."', `institute_name` = '".$_POST['institute_name']."', `dob` = '".$_POST['dob']."', `pan_number` = '".$_POST['pan_number']."', `aadhar_number` = '".$_POST['aadhar_number']."', `center_full_address` = '".$_POST['center_full_address']."', `state_id` = '".$_POST['state_id']."', `city_id` = '".$_POST['city_id']."', `no_of_computer_operator` = '".$_POST['no_of_computer_operator']."', `no_of_class_room` = '".$_POST['no_of_class_room']."', `total_computer` = '".$_POST['total_computer']."', `space_of_computer_center` = '".$_POST['space_of_computer_center']."', `whatsapp_number` = '".$_POST['whatsapp_number']."', `contact_number` = '".$_POST['contact_number']."', `email_id` = '".$_POST['email_id']."', `qualification_of_center_head` = '".$_POST['qualification_of_center_head']."', `staff_room` = '".$_POST['staff_room']."', `water_supply` = '".$_POST['water_supply']."', `toilet` = '".$_POST['toilet']."', `reception` = '".$_POST['reception']."', `username` = '".$_POST['username']."', `password` = '".$_POST['password']."' WHERE `centers`.`id` = '".$_GET['id']."'");
	    echo '<script>alert("Institute update Success.");location.href="center_update.php?id='.$_GET['id'].'"</script>';
	}
	else
	{
	    $img = photo_upload('image','centers');
    	if($img['status'])
    	{
    	    
    		$con->query("UPDATE `centers` SET `center_type` = '".$_POST['center_type']."',`session` = '".$_POST['session']."' ,`valid_upto` = '".$_POST['valid_upto']."',`start_date` = '".$_POST['start_date']."', ,`center_number` = '".$_POST['center_number']."' , `name` = '".$_POST['name']."', `institute_name` = '".$_POST['institute_name']."', `dob` = '".$_POST['dob']."', `pan_number` = '".$_POST['pan_number']."', `aadhar_number` = '".$_POST['aadhar_number']."', `center_full_address` = '".$_POST['center_full_address']."', `state_id` = '".$_POST['state_id']."', `city_id` = '".$_POST['city_id']."', `no_of_computer_operator` = '".$_POST['no_of_computer_operator']."', `no_of_class_room` = '".$_POST['no_of_class_room']."', `total_computer` = '".$_POST['total_computer']."', `space_of_computer_center` = '".$_POST['space_of_computer_center']."', `whatsapp_number` = '".$_POST['whatsapp_number']."', `contact_number` = '".$_POST['contact_number']."', `email_id` = '".$_POST['email_id']."', `qualification_of_center_head` = '".$_POST['qualification_of_center_head']."', `staff_room` = '".$_POST['staff_room']."', `water_supply` = '".$_POST['water_supply']."', `toilet` = '".$_POST['toilet']."', `reception` = '".$_POST['reception']."', `username` = '".$_POST['username']."', `password` = '".$_POST['password']."', `image` = '".$img['file_name']."' WHERE `centers`.`id` = '".$_GET['id']."'");
    		if(file_exists("../uploads/centers/".$_GET['file']))
    		    unlink("../uploads/centers/".$_GET['file']);
    		echo '<script>alert("Institute update Success.");location.href="center_update.php?id='.$_GET['id'].'"</script>';
    	}
    	else
    	{
    		echo '<script>alert("Error in image uploading...");location.href="center_update.php?id='.$_GET['id'].'"</script>';
    	}
	}
}
$get = $con->query("SELECT * FROM centers where id = '".$_GET['id']."'")->fetch_assoc();
?>


<div class="card stretch stretch-full mt-4">
    <div class="card-header">
        <h5 class="card-title"><i class="feather-edit me-2"></i>Franchisee Form</h5>
    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="file" value="<?=$get['image']?>">
            
            <div class="row">
                <div class="col-12 mb-3">
                    <div class="form-group">
                        <label class="form-label">Institute ID</label>
                        <input type="text" name="center_number" class="form-control" value="<?=$get['center_number']?>">
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Institute Owner Name</label>
                        <input type="text" name="name" class="form-control" value="<?=$get['name']?>">
                    </div>
                </div>

                <div class="col-md-8 mb-3">
                    <div class="form-group">
                        <label class="form-label">Institute Name</label>
                        <input type="text" name="institute_name" class="form-control" value="<?=$get['institute_name']?>">
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control" value="<?=$get['dob']?>">
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Pan Number</label>
                        <input type="text" name="pan_number" class="form-control" value="<?=$get['pan_number']?>" style="text-transform:uppercase">
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Aadhar Number</label>
                        <input type="number" name="aadhar_number" class="form-control" value="<?=$get['aadhar_number']?>">
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Center Type</label>
                        <select class="form-control form-select" name="center_type" required>
                            <option value="">-- Select Center Type --</option>
                            <option value="Authorised Training Centre" <?php echo ($get['center_type'] == 'Authorised Training Centre') ? 'selected' : ''; ?>>Authorised Training Centre</option>
                            <option value="National Coordinator" <?php echo ($get['center_type'] == 'National Coordinator') ? 'selected' : ''; ?>>National Coordinator</option>
                            <option value="State Coordinator" <?php echo ($get['center_type'] == 'State Coordinator') ? 'selected' : ''; ?>>State Coordinator</option>
                            <option value="District Coordinator" <?php echo ($get['center_type'] == 'District Coordinator') ? 'selected' : ''; ?>>District Coordinator</option>
                        </select>
                    </div>
                </div>

				
				<div class="col-12 mb-3">
                    <div class="form-group">
                        <label class="form-label">Institute Full Address</label>
                        <textarea class="form-control" name="center_full_address" rows="3"><?=$get['center_full_address']?></textarea>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Update Institute Image</label>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Leave blank to keep current image</small>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Select State</label>
                        <select class="form-control form-select get_city" name="state_id" required>
                            <option value="">--Select--</option>
                            <?php
                                $state = $con->query("SELECT * FROM states");
                                while($s = $state->fetch_assoc()) {
                                    $sel = ($s['id'] == $get['state_id']) ? "selected" : "";
                                    echo '<option value="'.$s['id'].'" '.$sel.'>'.ucwords($s['state_name']).'</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Select District <span id="load"></span></label>
                        <select class="form-control form-select list" name="city_id" required>
                            <option value="">--Select--</option>
                            <?php
                                // Optimized to only load cities for the selected state initially
                                $city = $con->query("SELECT * FROM city WHERE state_id = '".$get['state_id']."'");
                                while($c = $city->fetch_assoc()) {
                                    $sel = ($c['id'] == $get['city_id']) ? "selected" : "";
                                    echo '<option value="'.$c['id'].'" '.$sel.'>'.ucwords($c['city_name']).'</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Number of Computer Operators</label>
                        <input type="number" name="no_of_computer_operator" class="form-control" value="<?=$get['no_of_computer_operator']?>">
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Number of Class Rooms</label>
                        <input type="number" name="no_of_class_room" class="form-control" value="<?=$get['no_of_class_room']?>">
                    </div>
                </div>
				<div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Total Computers</label>
                        <input type="number" name="total_computer" class="form-control" value="<?=$get['total_computer']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Space of Computer Center (Sq. Ft.)</label>
                        <input type="number" name="space_of_computer_center" class="form-control" value="<?=$get['space_of_computer_center']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Whatsapp Number</label>
                        <input type="number" name="whatsapp_number" class="form-control" value="<?=$get['whatsapp_number']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Contact Number</label>
                        <input type="number" name="contact_number" class="form-control" value="<?=$get['contact_number']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">E-Mail ID</label>
                        <input type="email" name="email_id" class="form-control" value="<?=$get['email_id']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Qualification of Institute Head</label>
                        <input type="text" name="qualification_of_center_head" class="form-control" value="<?=$get['qualification_of_center_head']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Reception</label>
                        <input type="text" name="reception" class="form-control" value="<?=$get['reception']?>">
                    </div>
                </div>

                <div class="col-md-8 mb-3">
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <label class="form-label d-block">Staff Room</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="staff_room" id="sr_yes" value="yes" required <?=($get['staff_room']=='yes'?'checked':'')?>>
                                <label class="form-check-label" for="sr_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="staff_room" id="sr_no" value="no" required <?=($get['staff_room']=='no'?'checked':'')?>>
                                <label class="form-check-label" for="sr_no">No</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label d-block">Water Supply</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="water_supply" id="ws_yes" value="yes" required <?=($get['water_supply']=='yes'?'checked':'')?>>
                                <label class="form-check-label" for="ws_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="water_supply" id="ws_no" value="no" required <?=($get['water_supply']=='no'?'checked':'')?>>
                                <label class="form-check-label" for="ws_no">No</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label d-block">Toilet</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="toilet" id="t_yes" value="yes" required <?=($get['toilet']=='yes'?'checked':'')?>>
                                <label class="form-check-label" for="t_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="toilet" id="t_no" value="no" required <?=($get['toilet']=='no'?'checked':'')?>>
                                <label class="form-check-label" for="t_no">No</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?=$get['username']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" value="<?=$get['password']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3 text-center">
                    <label class="form-label d-block">Current Center Image</label>
                    <img class="img-thumbnail shadow-sm rounded" style="width: 150px; height: 150px; object-fit: cover;" src="../uploads/centers/<?=$get['image']?>">
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Session</label>
                        <input type="text" name="session" class="form-control" value="<?=$get['session']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Valid Upto</label>
                        <input type="date" name="valid_upto" class="form-control" value="<?=$get['valid_upto']?>">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?=$get['start_date']?>">
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <button class="btn btn-primary w-100 py-2 fs-16 fw-bold" type="submit" name="status" value="insert">
                        <i class="feather-save me-2"></i> Update Center Information
                    </button>
                </div>
            </div> 
		</form>
    </div> 
</div> 


<?php include 'includes/footer.php'; ?>

<script type="text/javascript">
    $(document).ready(function() {
        // City Loading Logic
        $('.get_city').change(function() {
            var stateId = $(this).val();
            var dataString = 'state_id=' + stateId + '&status=get_city';
            
            $.ajax({
                url: "Ajax.php",
                type: "POST",
                data: dataString,
                beforeSend: function() {
                    $('#load').html('<span class="spinner-border spinner-border-sm text-primary mx-2" role="status"></span><small class="text-primary fw-bold">Fetching Districts...</small>');
                },
                success: function(res) {
                    $('.list').html(res);
                },
                error: function() {
                    toastr.error("Failed to load cities. Please try again.");
                },
                complete: function() {
                    $('#load').html('<small class="text-success fw-bold mx-2"><i class="feather-check-circle me-1"></i>Updated</small>');
                    // Optional: Clear the "Updated" text after 2 seconds
                    setTimeout(function() { $('#load').html(''); }, 2000);
                }
            });
        });

        // Handle PHP feedback messages via SweetAlert2
        <?php if (isset($message)): ?>
            <?php if ($message == "success"): ?>
                Swal.fire({
                    title: 'Update Successful!',
                    text: 'Institute details have been updated.',
                    icon: 'success',
                    confirmButtonClass: 'btn btn-primary',
                    buttonsStyling: false
                });
            <?php elseif ($message == "error_img"): ?>
                Swal.fire({
                    title: 'Upload Error',
                    text: 'There was an issue uploading the image. Please try again.',
                    icon: 'error',
                    confirmButtonClass: 'btn btn-danger',
                    buttonsStyling: false
                });
            <?php endif; ?>
        <?php endif; ?>
    });
</script>