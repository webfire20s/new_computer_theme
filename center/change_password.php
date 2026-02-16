<?
require_once 'includes/header.php';
if(($_POST['status'] ?? '')=='password')
{
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $con_pass = $_POST['con_pass'];
    if($new_pass==$con_pass)
    {
        $chk = $con->query("SELECT * FROM centers where password = '".$old_pass."'");
        if($chk->num_rows)
        {
            $con->query("UPDATE `centers` SET `password` = '".$new_pass."' WHERE `centers`.`id` = '".$_SESSION['center']['id']."'");
            echo '<script>alert("Your Password is Changed.");location.href="change_password.php"</script>';
        }
        else
        {
            echo '<script>alert("Current Password not matched!!");location.href="change_password.php"</script>';
        }
    }
    else
    {
        echo '<script>alert("Confirm Password not matched!!");location.href="change_password.php"</script>';
    }
}
if(isset($_POST['action']) && $_POST['action'] == 'upload-sign'){
    $img = photo_upload('image','centers');
    if($img['status']){
    	$img = $img['status'] ? $img['file_name'] : '';
    	$con->query("UPDATE `centers` SET `sign` = '".$img."' WHERE `centers`.`id` = '".$_SESSION['center']['id']."'");
        echo '<script>alert("Uploading successfully.");location.href="change_password.php"</script>';
    }else{
        echo '<script>alert("File uploading error.");location.href="change_password.php"</script>';
    }
}
$get = $con->query("SELECT * FROM centers where id = '".$_SESSION['center']['id']."'")->fetch_assoc();
?>
<div class="row">
    <div class="col-xl-8">
        <div class="card stretch stretch-full border border-dashed border-danger">
            <div class="card-header">
                <h5 class="card-title text-danger">Security & Credentials</h5>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Current Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-soft-danger text-danger"><i class="feather-lock"></i></span>
                                <input type="password" id="old_pass" name="old_pass" class="form-control" placeholder="Current Password" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-soft-danger text-danger"><i class="feather-key"></i></span>
                                <input type="password" id="new_pass" name="new_pass" class="form-control" placeholder="New Password" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-soft-danger text-danger"><i class="feather-shield"></i></span>
                                <input type="password" id="con_pass" name="con_pass" onkeyup="check_pass(this.value)" class="form-control" placeholder="Repeat Password" required>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button class="btn btn-danger" type="submit" name="status" value="password">
                                <i class="feather-save me-2"></i> Update Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card stretch stretch-full border border-dashed border-info">
            <div class="card-header">
                <h5 class="card-title text-info">Director Signature</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-4 text-center">
                        <label class="form-label d-block text-start">Current Signature</label>
                        <div class="p-3 border rounded bg-light mb-3">
                            <?php if(!empty($get['sign'])): ?>
                                <img src="../uploads/centers/<?php echo $get['sign']; ?>" class="img-fluid rounded shadow-sm" style="max-height: 80px;" alt="Signature">
                            <?php else: ?>
                                <div class="text-muted fs-11 py-3">No signature uploaded</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Upload New Sign</label>
                        <input type="file" name="image" class="form-control form-control-sm" required>
                        <div class="form-text fs-10 text-muted mt-2">Recommended: PNG or JPG with white background.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="action" value="upload-sign" class="btn btn-info text-white">
                            <i class="feather-upload-cloud me-2"></i> Save Signature
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?
include 'includes/footer.php';
?>
<script>
    function check_pass(con_pass)
    {
        var new_pass = $('#new_pass').val();
        if(new_pass==con_pass)
        {
            document.getElementById("new_pass").style.border = "1px solid green";
            document.getElementById("con_pass").style.border = "1px solid green";
        }
        else
        {
            document.getElementById("new_pass").style.border = "1px solid red";
            document.getElementById("con_pass").style.border = "1px solid red";
        }
    }
</script>