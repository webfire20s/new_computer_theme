<?php
    include 'includes/header.php';

    // Handle delete request
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        // Fetch filename to delete physical file if needed, 
        // but keeping your original logic of just DB delete to be safe.
        $con->query("DELETE FROM `crousel` WHERE `id` = $id");
        echo '<script>alert("Success");location.href="middle_content.php"</script>';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_FILES['image']['name'])) {
            $image = photo_upload('image', 'crousel');
            if ($image['status']) {
                $con->query("INSERT INTO `crousel` (`id`, `image`) 
                VALUES (NULL, '".$image['file_name']."')");
                echo '<script>alert("Success");location.href="middle_content.php"</script>';
            } else {
                echo '<script>alert("Error in image uploading...");location.href="middle_content.php"</script>';
            }
        }
    }

    // Fetch all images
    $query = "SELECT * FROM `crousel` ORDER BY id DESC";
    $result = $con->query($query);
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Footer Carousel Manager</h3>
            <p class="text-muted fs-12 mb-0">Manage the scrolling images displayed in the website footer section.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary">
                            <i class="feather-plus-circle me-2"></i>Add Carousel Image
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Select Image</label>
                                <input class="form-control" name="image" type="file" required>
                                <div class="form-text fs-11 mt-2">Recommended size: 200x100 pixels (PNG/JPG).</div>
                            </div>
                            
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary shadow-sm">
                                    <i class="feather-save me-2"></i>Save to Carousel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Active Carousel Items</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 150px;">Preview</th>
                                        <th>File Name</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="avatar avatar-xl rounded border bg-light p-1">
                                                        <img src="../uploads/crousel/<?= $row['image'] ?>" 
                                                             alt="Carousel" 
                                                             class="img-fluid" 
                                                             style="height: 40px; object-fit: contain;">
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-muted fs-12"><?= $row['image'] ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="?action=delete&id=<?= $row['id'] ?>" 
                                                       class="btn btn-icon btn-soft-danger" 
                                                       onclick="return confirm('Are you sure you want to remove this image?')">
                                                        <i class="feather-trash-2"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="3" class="text-center py-5 text-muted">No images found in carousel.</td></tr>';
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

<?php
    include 'includes/footer.php';
?>