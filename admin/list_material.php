<?php
    include 'includes/header.php';

    // Delete Logic
    if (isset($_GET['action']) && $_GET['action'] == 'delete') {
        $id = intval($_GET['id']);
        $con->query("DELETE FROM `study_material` WHERE id = '$id'");
        echo '<script>alert("Document is deleted.");window.location.href="list_material.php"</script>';
    }
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4 d-flex align-items-center justify-content-between">
            <div>
                <h3 class="fw-bold text-dark mb-1">Study Material List</h3>
                <p class="text-muted fs-12 mb-0">View and manage all uploaded educational resources.</p>
            </div>
            <a href="upload_material.php" class="btn btn-primary shadow-sm">
                <i class="feather-upload me-2"></i>Upload New
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-dark">Resource Repository</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table id="centerTable" class="table table-hover align-middle mb-0 data-table">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Upload Date</th>
                                <th>Resource Name / Link</th>
                                <th>Description</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $get = $con->query("SELECT * FROM `study_material` ORDER BY id DESC");
                            $i = 1;
                            if ($get->num_rows) {
                                while ($row = $get->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><span class="text-muted"><?= $i++ ?></span></td>
                                        <td class="fs-12 text-dark"><?= date("d M, Y", strtotime($row['date'])) ?></td>
                                        <td>
                                            <?php if (!empty($row['link_url'])): ?>
                                                <a href="<?= htmlspecialchars($row['link_url']) ?>" target="_blank" class="text-primary fw-semibold">
                                                    <i class="feather-link me-1"></i> External Resource
                                                </a>
                                                <div class="fs-11 text-muted text-truncate" style="max-width: 200px;"><?= htmlspecialchars($row['link_url']) ?></div>
                                            <?php else: ?>
                                                <span class="text-dark fw-semibold"><i class="feather-file-text me-1"></i> <?= htmlspecialchars($row['file']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="text-muted fs-13"><?= htmlspecialchars($row['description']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <?php if (!empty($row['link_url'])): ?>
                                                    <a href="<?= htmlspecialchars($row['link_url']) ?>" target="_blank" class="btn btn-icon btn-soft-info me-1" title="Open Link">
                                                        <i class="feather-external-link"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?= BASE_URL ?>uploads/study_material/<?= $row['file'] ?>" target="_blank" class="btn btn-icon btn-soft-success me-1" title="Download File">
                                                        <i class="feather-download"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <a href="?action=delete&id=<?= $row['id'] ?>" 
                                                   class="btn btn-icon btn-soft-danger" 
                                                   onclick="return confirm('Are you sure you want to permanently delete this item?')" 
                                                   title="Delete">
                                                    <i class="feather-trash-2"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center py-5 text-muted">No materials found in the database.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
    include 'includes/footer.php';
?>