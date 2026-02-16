<?php
    include 'includes/header.php';
    if (($_GET['action'] ?? '') == 'delete') {
    $id = $_GET['id'];
    
    $con->query("Delete from `study_material` WHERE id = '$id'");
    echo '<script>alert("Document is deleted.");window.location.href="upload_material.php"</script>';
}

?>
<div class="card stretch stretch-full">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title">All Study Material</h5>
        <div class="card-header-action">
            <span class="badge bg-soft-primary text-primary">Resources</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="centerTable" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Date</th>
                        <th>Document Name / Link</th>
                        <th>Description</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $get = $con->query("SELECT * FROM `study_material` ORDER BY id DESC");
                    $i = 1;
                    if ($get->num_rows) {
                        while ($row = $get->fetch_assoc()) {
                            echo '<tr>
                                    <td class="ps-4">' . $i++ . '</td>
                                    <td>' . date('d M, Y', strtotime($row['date'])) . '</td>
                                    <td>';
                            if (!empty($row['link_url'])) {
                                echo '<div class="d-flex align-items-center">
                                        <i class="feather-link text-primary me-2"></i>
                                        <a href="' . $row['link_url'] . '" target="_blank" class="text-truncate" style="max-width: 200px;">' . $row['link_url'] . '</a>
                                      </div>';
                            } else {
                                echo '<div class="d-flex align-items-center">
                                        <i class="feather-file text-muted me-2"></i>
                                        <span>' . htmlspecialchars($row['file']) . '</span>
                                      </div>';
                            }
                            echo '</td>
                                    <td><small class="text-muted">' . htmlspecialchars($row['description']) . '</small></td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">';
                            
                            if (!empty($row['link_url'])) {
                                echo '<a href="' . $row['link_url'] . '" target="_blank" class="btn btn-sm btn-light-success" title="Google Drive">
                                        <i class="feather-external-link me-1"></i> Drive
                                      </a>';
                            }
                            
                            if (!empty($row['file'])) {
                                echo '<a href="'.BASE_URL.'uploads/study_material/' . $row['file'] . '" download class="btn btn-sm btn-light-primary" title="Download File">
                                        <i class="feather-download me-1"></i> Download
                                      </a>';
                            }
                            
                            echo '      </div>
                                    </td>
                                  </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center py-4 text-muted">No study material found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
    include 'includes/footer.php';
?>