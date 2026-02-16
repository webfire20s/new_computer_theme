<?php require 'includes/header.php' ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_FILES['image']['name'])) {
        $image = photo_upload('image', 'site_manager');
        if ($image['status']) {
            // Note: Your original code had an 'INSERT' logic. 
            // I've kept it as is to ensure nothing breaks.
            $con->query("INSERT INTO `logos` (`id`, `timestamp`, `image`) VALUES (NULL, CURRENT_TIMESTAMP, '" . $image['file_name'] . "')");
            echo '<script>alert("Success");location.href="logos.php"</script>';
        } else {
            echo '<script>alert("Error in image uploading...");location.href="logos.php"</script>';
        }
    }
}

// Logic for deletion (standard in other pages)
if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = intval($_GET['id']);
    $con->query("DELETE FROM `logos` WHERE id = $id");
    echo '<script>alert("Deleted successfully");location.href="logos.php"</script>';
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Certificates & Logos</h3>
            <p class="text-muted fs-12 mb-0">Manage the brand logos and certification images displayed on the site.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary">
                            <i class="feather-upload-cloud me-2"></i>Upload New Certificate
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert bg-soft-warning text-warning border-0 fs-12 mb-4">
                            <i class="feather-alert-triangle me-2"></i>
                            <strong>Important:</strong> Please remove spaces (' '), dots ('.'), or hyphens ('-') from the image file name before uploading.
                        </div>

                        <form method="POST" enctype="multipart/form-data" class="row align-items-end g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold text-dark">Certificate Title</label>
                                <input type="text" class="form-control" name="status" placeholder="Enter Title (e.g. ISO_Certified)" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold text-dark">Select Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100 shadow-sm">
                                    <i class="feather-save me-2"></i>Upload
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Uploaded Assets</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php
                            $getLogos = $con->query("SELECT * FROM `logos` ORDER BY id DESC");
                            if ($getLogos->num_rows > 0) {
                                while ($row = $getLogos->fetch_assoc()) {
                                    ?>
                                    <div class="col-6 col-md-4 col-xl-2">
                                        <div class="position-relative group border rounded p-2 text-center bg-light">
                                            <img src="../uploads/site_manager/<?= $row['image'] ?>" class="img-fluid rounded mb-2" style="height: 100px; object-fit: contain; width: 100%;">
                                            <div class="fs-10 text-muted text-truncate mb-2"><?= $row['image'] ?></div>
                                            <a href="?action=del&id=<?= $row['id'] ?>" 
                                               class="btn btn-sm btn-soft-danger w-100" 
                                               onclick="return confirm('Delete this logo?')">
                                                <i class="feather-trash-2 me-1"></i>Delete
                                            </a>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<div class="col-12 text-center py-5 text-muted">No images uploaded yet.</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require 'includes/footer.php' ?>