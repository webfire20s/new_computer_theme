<?php
    include 'includes/header.php';
   


?>
<div class="card stretch stretch-full">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title">Video Training Sessions</h5>
        <div class="card-header-action">
            <span class="badge bg-soft-danger text-danger">Video Training</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="centerTable" class="table table-hover mb-0 align-middle">
                <thead class="bg-soft-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Upload Date</th>
                        <th>Video Title / Link</th>
                        <th>Description</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Filtered for video training type
                    $get = $con->query("SELECT * FROM `study_material` WHERE type = 'video_training' ORDER BY id DESC");
                    $i = 1;
                    if ($get->num_rows > 0) {
                        while ($row = $get->fetch_assoc()) {
                            echo '<tr>
                                    <td class="ps-4 fw-bold">' . $i++ . '</td>
                                    <td>' . date('d M, Y', strtotime($row['date'])) . '</td>
                                    <td>';
                            if (!empty($row['link_url'])) {
                                echo '<div class="d-flex align-items-center">
                                        <i class="feather-video text-danger me-2"></i>
                                        <a href="' . $row['link_url'] . '" target="_blank" class="text-truncate" style="max-width: 250px;">' . $row['link_url'] . '</a>
                                      </div>';
                            } else {
                                echo '<div class="d-flex align-items-center">
                                        <i class="feather-play-circle text-muted me-2"></i>
                                        <span class="text-dark">' . htmlspecialchars($row['file']) . '</span>
                                      </div>';
                            }
                            echo '</td>
                                    <td><span class="text-muted fs-12">' . htmlspecialchars($row['description']) . '</span></td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">';
                            
                            if (!empty($row['link_url'])) {
                                echo '<a href="' . $row['link_url'] . '" target="_blank" class="btn btn-sm btn-light-danger" title="Watch Video">
                                        <i class="feather-play me-1"></i> Watch
                                      </a>';
                            }
                            
                            if (!empty($row['file'])) {
                                echo '<a href="'.BASE_URL.'uploads/study_material/' . $row['file'] . '" download class="btn btn-sm btn-light-primary" title="Download Video">
                                        <i class="feather-download me-1"></i> Save
                                      </a>';
                            }
                            
                            echo '      </div>
                                    </td>
                                  </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center py-5 text-muted">No video training modules found.</td></tr>';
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