<div class="row g-4">
    <div class="col-md-6">
        <form class="extra_setting" action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="status" value="extra_setting">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="feather-user me-2"></i>Header Configuration
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-0">
                        <label class="form-label fw-bold fs-11 text-uppercase text-muted">Section Title</label>
                        <input type="text" name="student_corner_title" class="form-control shadow-none" value="<?=isset($setting['student_corner_title'])?$setting['student_corner_title']:'Student Corner';?>">
                        <div class="form-text fs-11 text-muted">This title is displayed on the student portal landing page.</div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <button type="submit" class="btn btn-primary shadow-sm px-4">
                        <i class="feather-save me-1"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-6">
        <?php $type = 'student_corner_links'; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="type" value="<?=$type?>">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-success">
                        <i class="feather-plus-circle me-2"></i>Add Resource Link
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Display Label</label>
                            <input name="label" class="form-control shadow-none" placeholder="e.g. Examination Results">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Resource URL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="feather-link fs-13"></i></span>
                                <input type="text" name="link" class="form-control shadow-none" placeholder="https://...">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <button type="submit" class="btn btn-success shadow-sm px-4">
                        <i class="feather-plus me-1"></i> Add Item
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-dark">
                    <i class="feather-book-open me-2 text-info"></i>Active Resource Links
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 fs-11 text-uppercase fw-bold">Title</th>
                                <th class="fs-11 text-uppercase fw-bold">Link Path</th>
                                <th class="text-end pe-4 fs-11 text-uppercase fw-bold">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $get = $con->query("SELECT * FROM `links` WHERE `type` = '$type'");
                        if($get->num_rows > 0){
                            while($row = $get->fetch_assoc()){
                                echo '<tr id="row_'.$row['id'].'">
                                        <td class="ps-4 fw-bold text-dark">'.htmlspecialchars($row['label']).'</td>
                                        <td><code class="text-primary small">'.$row['link'].'</code></td>
                                        <td class="text-end pe-4">
                                            <a href="javascript:void(0)" class="btn btn-icon btn-soft-danger btn-sm deleteRow" data-id="'.$row['id'].'" data-table="links">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </td>
                                    </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="3" class="text-center py-5 text-muted">No student corner links found.</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top py-3">
                <small class="text-muted"><i class="feather-info me-1"></i> These links appear in the student sidebar/section for quick access to portals and PDFs.</small>
            </div>
        </div>
    </div>
</div>