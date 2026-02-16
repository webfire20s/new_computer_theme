<?php
include 'includes/header.php';

// Processing Upload
if (isset($_POST['status']) && $_POST['status'] == 'study_material') {
    $img = image_upload('image', 'study_material');
    if ($img['status']) {
        $image = $img['file_name'];
    } else {
        $image = $img['error'];
    }

    $linkUrl = mysqli_real_escape_string($con, $_POST['link_url']);
    $fileName = $_FILES['image']['name'];
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    
    if($fileName != '' || $linkUrl != ''){
        $con->query("INSERT INTO `study_material` (file, link_url, description, type) VALUES ('$fileName', '$linkUrl', '$description', '$type')");
        echo '<script>alert("Study material Uploaded Successfully"); window.location.href="upload_material.php"</script>';
    } else {
        echo '<script>alert("Please upload the document or provide a link")</script>';
    }
}

// Processing Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = intval($_GET['id']);
    $con->query("DELETE FROM `study_material` WHERE id = '$id'");
    echo '<script>alert("Document is deleted."); window.location.href="upload_material.php"</script>';
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Study Material Management</h3>
            <p class="text-muted fs-12 mb-0">Upload documents or provide external links for student resources.</p>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-upload-cloud me-2"></i>Upload New Material</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="" enctype="multipart/form-data" class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">File Upload (PDF, Word, PPT)</label>
                                <input type="file" class="form-control" name="image">
                                <div class="form-text fs-11 mt-1 text-info">Maximum file size: 5MB</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Link URL (External Source)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="feather-link"></i></span>
                                    <input type="text" class="form-control" name="link_url" placeholder="https://example.com/material.pdf">
                                </div>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Brief Description</label>
                                <input type="text" class="form-control" name="description" placeholder="e.g. MS Office Complete Guide" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Category Type</label>
                                <select name="type" class="form-control form-select" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="course">Course</option>
                                    <option value="software">Software</option>
                                    <option value="video_training">Video Training</option>
                                </select>
                            </div>

                            <div class="col-md-12 mt-3">
                                <button type="submit" class="btn btn-primary shadow-sm" name="status" value="study_material">
                                    <i class="feather-save me-2"></i>Publish Material
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Existing Study Materials</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table id="centerTable" class="table table-hover align-middle mb-0 data-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Upload Date</th>
                                        <th>Resource</th>
                                        <th>Category</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $get = $con->query("SELECT * FROM `study_material` ORDER BY id DESC");
                                    $i = 1;
                                    if ($get->num_rows) {
                                        while ($row = $get->fetch_assoc()) {
                                            $typeColor = ($row['type'] == 'course') ? 'primary' : (($row['type'] == 'software') ? 'warning' : 'info');
                                            ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td class="fs-12"><?= $row['date'] ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= $row['description'] ?></div>
                                                    <div class="fs-11">
                                                        <?php if (!empty($row['link_url'])): ?>
                                                            <a href="<?= $row['link_url'] ?>" target="_blank" class="text-primary"><i class="feather-external-link me-1"></i>External Link</a>
                                                        <?php else: ?>
                                                            <span class="text-muted"><i class="feather-file me-1"></i><?= $row['file'] ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-soft-<?= $typeColor ?> text-<?= $typeColor ?> text-capitalize"><?= str_replace('_', ' ', $row['type']) ?></span></td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <?php if (!empty($row['link_url'])): ?>
                                                            <a href="<?= $row['link_url'] ?>" target="_blank" class="btn btn-icon btn-soft-info" title="Google Drive"><i class="feather-globe"></i></a>
                                                        <?php else: ?>
                                                            <a href="<?= BASE_URL ?>uploads/study_material/<?= $row['file'] ?>" target="_blank" class="btn btn-icon btn-soft-success" title="Download"><i class="feather-download"></i></a>
                                                        <?php endif; ?>
                                                        
                                                        <a href="?action=delete&id=<?= $row['id'] ?>" class="btn btn-icon btn-soft-danger" onclick="return confirm('Delete this document?')" title="Delete"><i class="feather-trash-2"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center py-4">No materials uploaded yet.</td></tr>';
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

<?php include 'includes/footer.php'; ?>