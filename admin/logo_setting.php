<?php
require_once 'includes/header.php';

if(isset($_POST['status']) && $_POST['status'] == 'Upload')
{
    // Handle Logo Upload
    if(isset($_FILES['logo']) && !empty($_FILES['logo']['name'])){
        $logo = photo_upload('logo','logo');
        if($logo['status']==1)
        {
            $con->query("UPDATE `logo_setting` SET `logo` = '".$logo['file_name']."' WHERE `id` = 1");
            echo '<script>alert("Logo Updated.");location.href="logo_setting.php"</script>';
        }
    }
    
    // Handle Favicon Upload
    if(isset($_FILES['favicon']) && !empty($_FILES['favicon']['name'])){
        $favicon = photo_upload('favicon','logo');
        if($favicon['status']==1)
        {
            $con->query("UPDATE `logo_setting` SET `favicon` = '".$favicon['file_name']."' WHERE `id` = 1");
            echo '<script>alert("Favicon Updated.");location.href="logo_setting.php"</script>';
        }
    }
}

// Fetch current settings for display
$logo_data = $con->query("SELECT * FROM logo_setting where id = 1")->fetch_assoc();
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Branding Settings</h3>
            <p class="text-muted fs-12 mb-0">Update your website's primary logo and browser favicon.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-danger"><i class="feather-image me-2"></i>Main Logo</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="status" value="Upload">
                            <div class="mb-4 text-center p-3 border rounded bg-light">
                                <label class="d-block mb-3 text-muted fs-11 fw-bold text-uppercase">Current Logo</label>
                                <img src="../uploads/logo/<?=$logo_data['logo']?>" class="img-fluid" style="max-height: 80px; object-fit: contain;" alt="Current Logo">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Select New Logo</label>
                                <input type="file" class="form-control shadow-none" name="logo" required>
                                <div class="form-text fs-11 mt-2">Recommended: PNG with transparent background.</div>
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-danger w-100 shadow-sm" type="submit">
                                    <i class="feather-upload-cloud me-2"></i>Update Logo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-warning"><i class="feather-layout me-2"></i>Favicon Setting</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="status" value="Upload">
                            <div class="mb-4 text-center p-3 border rounded bg-light">
                                <label class="d-block mb-3 text-muted fs-11 fw-bold text-uppercase">Current Favicon</label>
                                <div class="bg-white d-inline-block p-2 border rounded shadow-sm">
                                    <img src="../uploads/logo/<?=$logo_data['favicon']?>" style="width: 32px; height: 32px; object-fit: cover;" alt="Favicon">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Select New Favicon</label>
                                <input type="file" class="form-control shadow-none" name="favicon" required>
                                <div class="form-text fs-11 mt-2">Recommended: .ico or .png (Square 32x32 px).</div>
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-warning w-100 shadow-sm text-white" type="submit">
                                    <i class="feather-upload-cloud me-2"></i>Update Favicon
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
include 'includes/footer.php';
?>