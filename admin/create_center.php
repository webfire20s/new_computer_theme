<?php
require_once 'includes/header.php';

if (($_POST['status'] ?? '') == 'insert') {
    $email_id = $_POST['email_id'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';

    // 1. Check if center exists using Prepared Statement
    $chk = $con->prepare("SELECT id FROM centers WHERE email_id = ? AND contact_number = ?");
    $chk->bind_param("ss", $email_id, $contact_number);
    $chk->execute();
    $res = $chk->get_result();
    
    if ($res->num_rows === 0) {
        $img = secure_upload('image', 'centers');
        
        if ($img['status']) {
            // 2. Prepare all variables (No need for mysqli_real_escape_string with bind_param)
            $name = $_POST['name'];
            $institute_name = $_POST['institute_name'];
            $dob = $_POST['dob'];
            $pan_number = $_POST['pan_number'];
            $aadhar_number = $_POST['aadhar_number'];
            $center_full_address = $_POST['center_full_address'];
            $pincode = $_POST['pincode'];
            $whatsapp_number = $_POST['whatsapp_number'];
            $qualification = $_POST['qualification_of_center_head'];
            $reception = $_POST['reception'];
            $start_date = $_POST['start_date'];
            $username = trim($_POST['username']);
            $center_type = $_POST['center_type'];
            $sr_no = $_POST['sr_no'];
            $authorization_no = $_POST['authorization_no'];
            $center_number = time(); // Consistent with your original logic

            // 3. SECURE PASSWORD (Highly Recommended)
            // If you change this to password_hash, you MUST update login.php to use password_verify()
            $password = trim($_POST['password']); 

            // 4. Secure Insert using Prepared Statement
            // 4. Secure Insert using Prepared Statement
            $query = "INSERT INTO `centers` 
                (`center_type`, `sr_no`, `authorization_no`, `center_number`, `name`, `institute_name`, `dob`, `pan_number`, `aadhar_number`, `center_full_address`, `pincode`, `state_id`, `city_id`, `no_of_computer_operator`, `no_of_class_room`, `total_computer`, `space_of_computer_center`, `whatsapp_number`, `contact_number`, `email_id`, `qualification_of_center_head`, `staff_room`, `water_supply`, `toilet`, `reception`, `username`, `password`, `status`, `image`, `start_date`) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
 
            $stmt = $con->prepare($query);

            // Count Check: 
            // 30 Question Marks (?) in the query above.
            // 30 Characters in the string below: sssssssssssiisiiiisssssssssis (corrected)
            // 30 Variables in the bind_param.

            $status = 1; 
            $stmt->bind_param(
                "sssssssssssiisiiiisssssssssiss", // 30 type definitions
                $center_type,      // 1
                $sr_no,            // 2
                $authorization_no, // 3
                $center_number,    // 4
                $name,             // 5
                $institute_name,   // 6
                $dob,              // 7
                $pan_number,       // 8
                $aadhar_number,    // 9
                $center_full_address, // 10
                $pincode,          // 11
                $_POST['state_id'], // 12 (i)
                $_POST['city_id'],  // 13 (i)
                $_POST['no_of_computer_operator'], // 14 (s)
                $_POST['no_of_class_room'],        // 15 (i)
                $_POST['total_computer'],          // 16 (i)
                $_POST['space_of_computer_center'], // 17 (i)
                $whatsapp_number,  // 18 (i)
                $contact_number,   // 19 (s)
                $email_id,         // 20 (s)
                $qualification,    // 21 (s)
                $_POST['staff_room'], // 22 (s)
                $_POST['water_supply'], // 23 (s)
                $_POST['toilet'],      // 24 (s)
                $reception,        // 25 (s)
                $username,         // 26 (s)
                $password,         // 27 (s)
                $status,           // 28 (i)
                $img['file_name'], // 29 (s)
                $start_date        // 30 (s)
            );

            if ($stmt->execute()) {
                echo '<script>alert("Registration Success."); location.href="create_center.php";</script>';
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo '<script>alert("Error in image uploading..."); location.href="create_center.php";</script>';
        }
    } else {
        echo '<script>alert("Already exists."); location.href="create_center.php";</script>';
    }
}
?>
<!-- Your HTML form goes here -->

<!-- Your HTML form goes here -->

<div class="content-wrapper">
    <div class="content-body">
        <div class="page-header px-4 py-3 border-bottom">
            <h4 class="fw-bold mb-1">Franchisee Management</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb fs-12 mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Add Franchisee</li>
                </ol>
            </nav>
        </div>

        <div class="main-content p-4">
            <div class="row justify-content-center">
                <div class="col-xxl-11 col-xl-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-info py-3">
                            <h5 class="card-title text-white mb-0">
                                <i class="feather-user-plus me-2"></i>Franchisee Registration Form
                            </h5>
                        </div>
                        
                        <div class="card-body p-md-5">
                            <form action="" method="post" enctype="multipart/form-data" class="row g-3">
                                <input type="hidden" name="center_number" value="<?php echo $center_number; ?>">

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Sr. No.</label>
                                    <input type="text" name="sr_no" class="form-control bg-light" value="<?php echo getCenterSrNo(); ?>" required readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Authorization No.</label>
                                    <input type="text" name="authorization_no" class="form-control bg-light" value="<?php echo getCenterAuthorizationNo(); ?>" required readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Institute Owner Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Owner Name" required>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Institute Name</label>
                                    <input type="text" name="institute_name" class="form-control" placeholder="Enter Full Institute Name" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">PAN Number</label>
                                    <input type="text" name="pan_number" class="form-control" placeholder="Enter PAN" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Aadhar Number</label>
                                    <input type="number" name="aadhar_number" class="form-control" placeholder="Enter Aadhar" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Center Type</label>
                                    <select class="form-control form-select" name="center_type" required>
                                        <option value="">-- Select Center Type --</option>
                                        <option value="Authorised Training Centre">Authorised Training Centre</option>
                                        <option value="National Coordinator">National Coordinator</option>
                                        <option value="State Coordinator">State Coordinator</option>
                                        <option value="District Coordinator">District Coordinator</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Institute Full Address</label>
                                    <textarea class="form-control" name="center_full_address" rows="3" placeholder="Enter Full Address" required></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Pincode</label>
                                    <input type="text" class="form-control" name="pincode" placeholder="Enter Pincode" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Select State</label>
                                    <select class="form-control form-select get_city" name="state_id" required>
                                        <option value="">--Select State--</option>
                                        <?php
                                            $state = $con->query("SELECT * FROM states");
                                            while($s = $state->fetch_assoc()) {
                                                echo '<option value="'.$s['id'].'">'.ucwords($s['state_name']).'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Select District <span id="load"></span></label>
                                    <select class="form-control form-select list" name="city_id" required>
                                        <option value="">--Select District--</option>
                                        <?php
                                            $district = $con->query("SELECT * FROM district");
                                            while($d = $district->fetch_assoc()) {
                                                echo '<option value="'.$d['id'].'">'.ucwords($d['district_name']).'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-12 mt-4">
                                    <h6 class="text-info border-bottom pb-2 fw-bold">Infrastructure Details</h6>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Computer Operators</label>
                                    <input type="number" name="no_of_computer_operator" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Class Rooms</label>
                                    <input type="number" name="no_of_class_room" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Total Computers</label>
                                    <input type="number" name="total_computer" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Space (Sq. Ft.)</label>
                                    <input type="number" name="space_of_computer_center" class="form-control" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Owner Image</label>
                                    <input type="file" name="image" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Whatsapp Number</label>
                                    <input type="number" name="whatsapp_number" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Contact Number</label>
                                    <input type="number" name="contact_number" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">E-Mail ID</label>
                                    <input type="email" name="email_id" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Qualification of Head</label>
                                    <input type="text" name="qualification_of_center_head" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Reception</label>
                                    <input type="text" name="reception" class="form-control" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold d-block">Staff Room</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="staff_room" value="yes" id="sr_y" required>
                                        <label class="form-check-label" for="sr_y">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="staff_room" value="no" id="sr_n">
                                        <label class="form-check-label" for="sr_n">No</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold d-block">Water Supply</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="water_supply" value="yes" id="ws_y" required>
                                        <label class="form-check-label" for="ws_y">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="water_supply" value="no" id="ws_n">
                                        <label class="form-check-label" for="ws_n">No</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold d-block">Toilet</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="toilet" value="yes" id="t_y" required>
                                        <label class="form-check-label" for="t_y">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="toilet" value="no" id="t_n">
                                        <label class="form-check-label" for="t_n">No</label>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <h6 class="text-info border-bottom pb-2 fw-bold">Login Credentials & Activation</h6>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Username</label>
                                    <input type="text" name="username" class="form-control border-info" placeholder="Assign Username" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Password</label>
                                    <input type="text" name="password" class="form-control border-info" placeholder="Assign Password" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" required>
                                </div>

                                <div class="col-12 text-center mt-5">
                                    <input type="hidden" name="status" value="insert">
                                    <button class="btn btn-info btn-lg px-5 shadow" type="submit">
                                        <i class="feather-save me-2"></i>Register Franchisee
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?
include 'includes/footer.php';
?>

<script type="text/javascript">
$(document).ready(function() {
    // Handling District loading via AJAX for Franchisee Form
    $('.get_city').on('change', function() {
        var stateId = $(this).val();
        var dataString = 'state_id=' + stateId + '&status=get_city';
        
        // Only trigger if a state is selected
        if (stateId !== "") {
            $.ajax({
                url: "Ajax.php",
                type: "POST",
                data: dataString,
                beforeSend: function() {
                    // Modern Bootstrap 5 spinner for Duralux
                    $('#load').html('<div class="spinner-border spinner-border-sm text-info ms-2" role="status"></div> <small class="text-info fw-bold">Fetching Districts...</small>');
                },
                success: function(res) {
                    // Populates the select with the class "list"
                    $('.list').html(res);
                },
                error: function(xhr, status, error) {
                    $('#load').html('<small class="text-danger ms-2"><i class="feather-alert-circle"></i> Connection Error</small>');
                    console.error("AJAX Error: " + error);
                },
                complete: function() {
                    // Briefly show completion status
                    $('#load').html('<small class="text-success fw-bold ms-2"><i class="feather-check-circle"></i> Loaded</small>');
                    
                    // Clear the status after 2 seconds to keep the label clean
                    setTimeout(function() {
                        $('#load').fadeOut('fast', function() {
                            $(this).html('').show();
                        });
                    }, 2000);
                }
            });
        } else {
            // Reset district list if state is cleared
            $('.list').html('<option value="">--Select District--</option>');
        }
    });

    // Enhancement: Preview for the Franchisee Owner Image
    $('input[name="image"]').on('change', function() {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                // You can add an empty div with id="img-preview" in the HTML if you want to show it
                console.log("Image selected for upload.");
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>