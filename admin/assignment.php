<?php
include 'includes/header.php';

/**
 * 1. HANDLE ASSIGNMENT UPLOAD
 */
if (isset($_POST['status']) && $_POST['status'] === 'assignment') {
    
    // Use the secure function we built in header.php
    $upload = secure_upload('image', 'assignment');

    if ($upload['status'] === 1) {
        $finalFileName = $upload['file_name']; // This is the safe, renamed version
        
        // Sanitize text description
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
        
        // Prepared Statement for Insert
        $stmt = $con->prepare("INSERT INTO `assignment` (file, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $finalFileName, $description);
        
        if ($stmt->execute()) {
            echo '<script>alert("Assignment Uploaded Successfully"); window.location.href="assignment.php"</script>';
        } else {
            echo '<script>alert("Database error. Please try again.");</script>';
        }
        $stmt->close();
        
    } else {
        // If upload failed, show the specific error message from secure_upload
        $errorMsg = strip_tags($upload['error']); 
        echo '<script>alert("' . $errorMsg . '");</script>';
    }
}

/**
 * 2. HANDLE DELETE ACTION
 */
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    
    if ($id) {
        // First, get the filename to delete it from the physical folder (Storage cleanup)
        $stmt = $con->prepare("SELECT file FROM `assignment` WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($row = $res->fetch_assoc()) {
            $filePath = "../uploads/assignment/" . $row['file'];
            if (file_exists($filePath)) {
                unlink($filePath); // Physically deletes the file from the server
            }
        }
        $stmt->close();

        // Now delete the record from the database
        $delStmt = $con->prepare("DELETE FROM `assignment` WHERE id = ?");
        $delStmt->bind_param("i", $id);
        
        if ($delStmt->execute()) {
            echo '<script>alert("Document and file deleted successfully."); window.location.href="assignment.php"</script>';
        }
        $delStmt->close();
    } else {
        echo '<script>alert("Invalid ID."); window.location.href="assignment.php"</script>';
    }
}
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Assignment Management</h3>
            <p class="text-muted fs-12 mb-0">Upload and manage downloadable assignments for students.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary"><i class="feather-upload-cloud me-2"></i>Upload Downloads</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="" enctype="multipart/form-data" class="row align-items-end">
                            <div class="col-md-5 mb-3">
                                <label class="form-label fw-semibold">Document (PDF, Word, or PPT)</label>
                                <input type="file" class="form-control" name="image" required>
                            </div>
                            <div class="col-md-5 mb-3">
                                <label class="form-label fw-semibold">Brief Description</label>
                                <input type="text" class="form-control" name="description" placeholder="e.g. Final Term Project Brief" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <button type="submit" class="btn btn-primary w-100 shadow-sm" name="status" value="assignment">
                                    <i class="feather-save me-2"></i>Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-dark">Recent Uploads</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive p-3">
                            <table id="centerTable" class="table table-hover align-middle mb-0 data-table">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Date</th>
                                        <th>Document Details</th>
                                        <th>Description</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Use a secure query
                                    $get = $con->query("SELECT * FROM `assignment` ORDER BY id DESC");
                                    $i = 1;

                                    if ($get && $get->num_rows > 0) {
                                        while ($row = $get->fetch_assoc()) {
                                            // 1. Sanitize all output to prevent XSS
                                            $safeFile = htmlspecialchars($row['file'], ENT_QUOTES, 'UTF-8');
                                            $safeDesc = htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8');
                                            $safeID   = (int)$row['id'];
                                            
                                            // Handle potential null/empty dates gracefully
                                            $rawDate  = $row['date'] ?? date("Y-m-d H:i:s");
                                            $displayDate = date("d M, Y", strtotime($rawDate));
                                            ?>
                                            <tr>
                                                <td><span class="text-muted"><?= $i++ ?></span></td>
                                                <td class="fs-12 text-nowrap"><?= $displayDate ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="feather-file text-info me-2 fs-5"></i>
                                                        <span class="text-dark fw-medium text-truncate" style="max-width: 200px;" title="<?= $safeFile ?>">
                                                            <?= $safeFile ?>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-muted fs-12">
                                                        <?= $safeDesc ?>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <a href="download_assignment.php?file=<?= urlencode($row['file']) ?>" 
                                                        target="_blank" 
                                                        class="btn btn-icon btn-soft-success me-2" 
                                                        title="Download">
                                                            <i class="feather-download"></i>
                                                        </a>
                                                        
                                                        <a href="?action=delete&id=<?= $safeID ?>" 
                                                        class="btn btn-icon btn-soft-danger" 
                                                        onclick="return confirm('Security Warning: Are you sure you want to permanently delete this document?')" 
                                                        title="Delete">
                                                            <i class="feather-trash-2"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center py-5">
                                                <i class="feather-folder-minus d-block fs-1 mb-2 text-muted"></i>
                                                <span class="text-muted">No assignments found in the database.</span>
                                            </td></tr>';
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