<?php
require_once 'includes/header.php';

// Handle File Upload
if (isset($_POST['status']) && $_POST['status'] == 'insert') {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $chk = $con->query("SELECT * FROM site_manager WHERE title = '$title'");
    
    if (!($chk->num_rows)) {
        $filename = time() . "_" . $_FILES['myfile']['name'];
        $destination = '../uploads/site_manager/' . $filename;
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file = $_FILES['myfile']['tmp_name'];

        if (!in_array($extension, ['jpg', 'pdf', 'docx', 'jpeg', 'png'])) {
            echo '<script>alert("File extension must be .png, .pdf, .docx, .jpg, or .jpeg");location.href="site_manager.php"</script>';
        } elseif ($_FILES['myfile']['size'] > 100000000) { 
            echo '<script>alert("File too large!");location.href="site_manager.php"</script>';
        } else {
            if (move_uploaded_file($file, $destination)) {
                $sql = "INSERT INTO `site_manager` (`id`, `timestamp`, `title`, `file`) VALUES (NULL, CURRENT_TIMESTAMP, '$title', '$filename')";
                if (mysqli_query($con, $sql)) {
                    echo '<script>alert("File uploaded successfully");location.href="site_manager.php"</script>';
                }
            } else {
                echo '<script>alert("Failed to upload file.");location.href="site_manager.php"</script>';
            }
        }
    } else {
        echo '<script>alert("Title already exists.");location.href="site_manager.php"</script>';
    }
}

// Handle Delete Logic
if (isset($_GET['action']) && $_GET['action'] == 'del') {
    $id = intval($_GET['id']);
    $fileName = mysqli_real_escape_string($con, $_GET['file']);
    if (file_exists("../uploads/site_manager/" . $fileName)) {
        unlink("../uploads/site_manager/" . $fileName);
    }
    $con->query("DELETE FROM site_manager WHERE id = '$id'");
    echo '<script>alert("File Deleted Success");location.href="site_manager.php"</script>';
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Site Download Manager</h3>
            <p class="text-muted fs-12 mb-0">Upload and manage public documents and files for the website.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-upload-cloud me-2"></i>Upload New File</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Document Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Admission Form 2026" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Select File</label>
                                <input type="file" name="myfile" class="form-control" required>
                                <div class="form-text fs-11 mt-1 text-muted">Allowed: JPG, PNG, PDF, DOCX (Max 100MB)</div>
                            </div>

                            <div class="d-grid mt-4">
                                <button class="btn btn-primary shadow-sm" type="submit" name="status" value="insert">
                                    <i class="feather-upload me-2"></i>Upload File
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Manage Stored Files</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table class="table table-hover align-middle mb-0 data-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>File Title</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    $get = $con->query("SELECT * FROM site_manager ORDER BY id DESC");
                                    if ($get->num_rows > 0) {
                                        while ($g = $get->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td><span class="text-muted"><?= $i++ ?></span></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($g['title']) ?></div>
                                                    <div class="fs-10 text-muted"><?= htmlspecialchars($g['file']) ?></div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <a href="download_file.php?file=<?= $g['file'] ?>" 
                                                           target="_blank" 
                                                           class="btn btn-icon btn-soft-success me-2" 
                                                           title="Download">
                                                            <i class="feather-download"></i>
                                                        </a>
                                                        <a href="?id=<?= $g['id'] ?>&action=del&file=<?= $g['file'] ?>" 
                                                           class="btn btn-icon btn-soft-danger" 
                                                           onclick="return confirm('Permanently delete this file?')" 
                                                           title="Delete">
                                                            <i class="feather-trash-2"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="3" class="text-center py-5 text-muted">No files found.</td></tr>';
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