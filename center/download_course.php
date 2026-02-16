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
        <h5 class="card-title">Course Study Material</h5>
        <div class="card-header-action">
            <span class="badge bg-soft-info text-info">Course Content</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="centerTable" class="table table-hover mb-0 align-middle">
                <thead class="bg-soft-light">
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
                    // Added your specific course type filter
                    $get = $con->query("SELECT * FROM `study_material` WHERE type = 'course' ORDER BY id DESC");
                    $i = 1;
                    if ($get->num_rows) {
                        while ($row = $get->fetch_assoc()) {
                            echo '<tr>
                                    <td class="ps-4 fw-bold">' . $i++ . '</td>
                                    <td>' . date('d M, Y', strtotime($row['date'])) . '</td>
                                    <td>';
                            if (!empty($row['link_url'])) {
                                echo '<div class="d-flex align-items-center">
                                        <i class="feather-link-2 text-primary me-2"></i>
                                        <a href="' . $row['link_url'] . '" target="_blank" class="text-truncate" style="max-width: 250px;">' . $row['link_url'] . '</a>
                                      </div>';
                            } else {
                                echo '<div class="d-flex align-items-center">
                                        <i class="feather-file-text text-muted me-2"></i>
                                        <span class="text-dark">' . htmlspecialchars($row['file']) . '</span>
                                      </div>';
                            }
                            echo '</td>
                                    <td><span class="text-muted fs-12">' . htmlspecialchars($row['description']) . '</span></td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">';
                            
                            if (!empty($row['link_url'])) {
                                echo '<a href="' . $row['link_url'] . '" target="_blank" class="btn btn-sm btn-light-success" title="View on Drive">
                                        <i class="feather-external-link"></i>
                                      </a>';
                            }
                            
                            if (!empty($row['file'])) {
                                echo '<a href="'.BASE_URL.'uploads/study_material/' . $row['file'] . '" download class="btn btn-sm btn-light-primary" title="Download PDF">
                                        <i class="feather-download"></i>
                                      </a>';
                            }
                            
                            echo '      </div>
                                    </td>
                                  </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center py-5 text-muted">No course materials available at the moment.</td></tr>';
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