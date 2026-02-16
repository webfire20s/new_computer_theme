<?php
require_once 'includes/header.php';

// Update Admin Details
if (isset($_POST['status']) && $_POST['status'] == 'details') {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
    
    $con->query("UPDATE `login` SET `name` = '$name', `username` = '$username', `email` = '$email', `mobile` = '$mobile' WHERE `id` = '".$_SESSION['admin']['id']."'");
    echo '<script>alert("Details updated successfully.");location.href="change_password.php"</script>';
}

// Fetch Admin Data
$get = $con->query("SELECT * FROM login WHERE id = '".$_SESSION['admin']['id']."'")->fetch_assoc();

// Update Password
if (isset($_POST['status']) && $_POST['status'] == 'password') {
    $old_pass = md5($_POST['old_pass']);
    $new_pass = $_POST['new_pass'];
    $con_pass = $_POST['con_pass'];

    if ($new_pass == $con_pass) {
        $chk = $con->query("SELECT * FROM login WHERE password = '$old_pass' AND id = '".$_SESSION['admin']['id']."'");
        if ($chk->num_rows) {
            $con->query("UPDATE `login` SET `password` = '".md5($new_pass)."' WHERE `id` = '".$_SESSION['admin']['id']."'");
            echo '<script>alert("Your Password has been changed.");location.href="change_password.php"</script>';
        } else {
            echo '<script>alert("Current Password does not match!");location.href="change_password.php"</script>';
        }
    } else {
        echo '<script>alert("Confirm Password does not match!");location.href="change_password.php"</script>';
    }
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Account Settings</h3>
            <p class="text-muted fs-12 mb-0">Update your profile information and security credentials.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-user me-2"></i>Admin Details</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control shadow-none" value="<?= htmlspecialchars($get['name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Username</label>
                                    <input type="text" name="username" class="form-control shadow-none" value="<?= htmlspecialchars($get['username']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">E-Mail Address</label>
                                    <input type="email" name="email" class="form-control shadow-none" value="<?= htmlspecialchars($get['email']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Mobile No.</label>
                                    <input type="text" name="mobile" class="form-control shadow-none" value="<?= htmlspecialchars($get['mobile']) ?>" required>
                                </div>
                                <div class="col-12 mt-4">
                                    <button class="btn btn-primary shadow-sm" type="submit" name="status" value="details">
                                        <i class="feather-save me-1"></i> Update Profile
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-danger"><i class="feather-lock me-2"></i>Security & Password</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Current Password</label>
                                    <input type="password" name="old_pass" class="form-control shadow-none" placeholder="••••••••" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">New Password</label>
                                    <input type="password" id="new_pass" name="new_pass" class="form-control shadow-none" placeholder="••••••••" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Confirm New Password</label>
                                    <input type="password" id="con_pass" name="con_pass" onkeyup="check_pass(this.value)" class="form-control shadow-none" placeholder="••••••••" required>
                                </div>
                                <div class="col-12 mt-4">
                                    <button class="btn btn-danger shadow-sm" type="submit" name="status" value="password">
                                        <i class="feather-shield me-1"></i> Change Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    function check_pass(con_pass) {
        var new_pass = $('#new_pass').val();
        var newPassInput = document.getElementById("new_pass");
        var conPassInput = document.getElementById("con_pass");

        if (con_pass == "") {
            newPassInput.style.borderColor = "#dcdfe8";
            conPassInput.style.borderColor = "#dcdfe8";
            return;
        }

        if (new_pass == con_pass) {
            newPassInput.style.borderColor = "#2ecc71";
            conPassInput.style.borderColor = "#2ecc71";
        } else {
            newPassInput.style.borderColor = "#e74c3c";
            conPassInput.style.borderColor = "#e74c3c";
        }
    }
</script>