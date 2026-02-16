<?php
include 'includes/header.php';

// Handle Quick Links Insertion
if(isset($_POST['type'])){
    extract($_POST);
    $con->query("INSERT INTO `links`(`type`, `label`, `link`) VALUES ('$type','$label','$link')");
    echo '<script>alert("Successfully saved");</script>';
}

// Handle Footer About Us Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['primary_heading'])) {
    $primaryHeading = mysqli_real_escape_string($con, $_POST['primary_heading']);
    $secondaryHeading = mysqli_real_escape_string($con, $_POST['secondary_heading']);
    $mainHeading = mysqli_real_escape_string($con, $_POST['main_heading']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    $updateQuery = "UPDATE footer_about_us 
                    SET primary_heading = '$primaryHeading', 
                        secondary_heading = '$secondaryHeading', 
                        main_heading = '$mainHeading', 
                        description = '$description'
                    WHERE id = 1";

    if ($con->query($updateQuery)) {
        echo '<script>alert("Data Successfully Saved!");</script>';
    } else {
        echo '<script>alert("Error: ' . $con->error . '");</script>';
    }
}

// Fetch Initial Data
$footer_about_us = $con->query("SELECT * FROM footer_about_us WHERE id = 1");
$row = $footer_about_us->fetch_assoc();
$footer_heading = $row['primary_heading'];
$footer_description = $row['description'];
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Footer Settings</h3>
            <p class="text-muted fs-12 mb-0">Customize your website footer content and quick navigation links.</p>
        </div>

        <div class="row g-4">
            
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary">
                            <i class="feather-info me-2"></i>Footer About Us
                        </h5>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Primary Heading</label>
                                <input type="text" name="primary_heading" class="form-control" placeholder="Enter Primary Heading" required value="<?php echo $footer_heading; ?>">
                            </div>
                            
                            <div style="display:none">
                                <input type="text" name="secondary_heading" value="test">
                                <input type="text" name="main_heading" value="test">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Description</label>
                                <textarea name="description" class="form-control" placeholder="Enter Description" rows="6" required><?php echo $footer_description; ?></textarea>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top py-3">
                            <button type="submit" class="btn btn-primary shadow-sm">
                                <i class="feather-save me-1"></i> Update Content
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="row g-4">
                    <div class="col-12">
                        <?php $type = 'legal_links'; ?>
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3 border-bottom">
                                <h5 class="card-title mb-0 text-success">
                                    <i class="feather-link me-2"></i>Add Quick Link
                                </h5>
                            </div>
                            <form action="" method="POST">
                                <input type="hidden" name="type" value="<?=$type?>">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fs-12 fw-bold text-muted">Label</label>
                                            <input type="text" name="label" class="form-control" placeholder="e.g. Privacy Policy" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fs-12 fw-bold text-muted">URL Link</label>
                                            <input type="text" name="link" class="form-control" placeholder="e.g. privacy-policy.php" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top py-3 text-end">
                                    <button class="btn btn-success shadow-sm">
                                        <i class="feather-plus me-1"></i> Add Link
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3 border-bottom">
                                <h5 class="card-title mb-0 text-dark">Active Quick Links</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="ps-4">Label</th>
                                                <th>Link</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $get = $con->query("SELECT * FROM `links` WHERE `type` = '$type' ORDER BY id DESC");
                                            if($get->num_rows){
                                                while($row = $get->fetch_assoc()){
                                                    echo '<tr>
                                                            <td class="ps-4 fw-bold text-dark">'.$row['label'].'</td>
                                                            <td><code class="fs-11">'.$row['link'].'</code></td>
                                                            <td class="text-center">
                                                                <button class="btn btn-icon btn-soft-danger deleteRow" data-id="'.$row['id'].'" data-table="links">
                                                                    <i class="feather-trash-2"></i>
                                                                </button>
                                                            </td>
                                                        </tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="3" class="text-center py-4 text-muted">No links added yet.</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    // Handle AJAX Row Deletion
    $('.deleteRow').click(function(){
        if(!confirm('Are you sure you want to delete this link?')) return;
        
        var id = $(this).data('id');
        var table = $(this).data('table');
        var $row = $(this).closest('tr');

        $.ajax({
            url: 'Ajax.php',
            type: 'post',
            dataType: 'json',
            data: {id: id, table: table, status: 'deleteRow'},
            success: function(res){
                alert(res);
                window.location.reload();
            }
        });
    });

    // Handle Extra Settings (CKEditor if applicable)
    $('.extra_setting').submit(function(e){
        e.preventDefault();
        if(typeof CKEDITOR !== 'undefined') {
            for (instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }
        $.ajax({
            url: 'Ajax.php',
            type: 'post',
            dataType: 'json',
            data: $(this).serialize(),
            success: function(res){
                alert(res);
                window.location.reload();
            }
        });
    });
</script>