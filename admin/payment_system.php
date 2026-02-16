<?php
require_once 'includes/header.php';

if(isset($_POST['status']) && $_POST['status'] == 'update')
{
    // Sanitize inputs
    $certificate = mysqli_real_escape_string($con, $_POST['certificate']);
    $marksheet = mysqli_real_escape_string($con, $_POST['marksheet']);
    $online = mysqli_real_escape_string($con, $_POST['online']);
    $secret_key = mysqli_real_escape_string($con, $_POST['secret_key']);
    $salt_key = mysqli_real_escape_string($con, $_POST['salt_key']);
    $amount1 = mysqli_real_escape_string($con, $_POST['set_amount1']);
    $amount2 = mysqli_real_escape_string($con, $_POST['set_amount2']);

    $con->query("UPDATE `payment_system` SET 
        `certificate` = '$certificate',
        `marksheet` = '$marksheet',
        `online` = '$online',
        `secret_key` = '$secret_key', 
        `salt_key` = '$salt_key', 
        `set_amount1` = '$amount1', 
        `set_amount2` = '$amount2' 
        WHERE `id` = 1");

    echo '<script>alert("Details Update Success");location.href="payment_system.php"</script>';
}

$get = $con->query("SELECT * FROM payment_system where id = 1")->fetch_assoc();
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Payment Gateway Configuration</h3>
            <p class="text-muted fs-12 mb-0">Manage your RazorPay API credentials and service fee structures.</p>
        </div>

        <form action="" method="post">
            <div class="row g-4">
                
                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 text-primary">
                                <i class="feather-key me-2"></i>RazorPay Credentials
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">API Key</label>
                                <input type="text" class="form-control" name="secret_key" value="<?=$get['secret_key']?>" placeholder="rzp_live_xxxxxxxxxxxx">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">AUTH TOKEN (Secret Key)</label>
                                <input type="password" class="form-control" name="salt_key" value="<?=$get['salt_key']?>" placeholder="Enter your secret token">
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-bold">Online Payment Status</label>
                                <select name="online" class="form-select border-primary shadow-none">
                                    <option value="1" <?=$get['online']?'selected':'';?>>✅ Enabled (Accepting Payments)</option>
                                    <option value="0" <?=$get['online']?'':'selected';?>>❌ Disabled (Maintenance Mode)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 text-success">
                                <i class="feather-settings me-2"></i>Service Fee Settings
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Center Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="text" class="form-control" name="set_amount1" value="<?=$get['set_amount1']?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Student Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="text" class="form-control" name="set_amount2" value="<?=$get['set_amount2']?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Certificate Fee</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="text" class="form-control" name="certificate" value="<?=$get['certificate']?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Result/Marksheet Fee</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="text" class="form-control" name="marksheet" value="<?=$get['marksheet']?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body py-3">
                            <button class="btn btn-primary btn-lg shadow-sm" type="submit" name="status" value="update">
                                <i class="feather-save me-2"></i>Save Payment Configuration
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<?php
include 'includes/footer.php';
?>