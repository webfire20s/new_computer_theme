<div class="row g-4">
    <div class="col-md-12">
        <form class="extra_setting" action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="status" value="extra_setting">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="feather-settings me-2"></i>General Settings
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-end">
                        <div class="col-md-8">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Section Display Title</label>
                            <input type="text" name="digital_initiatives_title" class="form-control shadow-none" value="<?=isset($setting['digital_initiatives_title'])?$setting['digital_initiatives_title']:'Digital Initiatives';?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100 shadow-sm">
                                <i class="feather-save me-1"></i> Save Title
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php $type = 'digital_initiatives'; ?>

    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-success">
                    <i class="feather-plus-circle me-2"></i>Add New Initiative
                </h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="<?=$type?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Thumbnail Image</label>
                            <input type="file" name="file" class="form-control shadow-none">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Initiative Title</label>
                            <input type="text" name="title" class="form-control shadow-none" placeholder="e.g. SWAYAM Portal">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Redirection Link</label>
                            <input type="text" name="description" class="form-control shadow-none" placeholder="https://...">
                        </div>
                        <div class="col-md-12 text-end">
                            <button class="btn btn-success px-4 shadow-sm" name="submit" value="add" type="submit">
                                <i class="feather-plus me-1"></i> Add Initiative
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-dark">
                    <i class="feather-list me-2 text-info"></i>Existing Initiatives
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 fs-11 text-uppercase fw-bold">Preview</th>
                                <th class="fs-11 text-uppercase fw-bold">Title</th>
                                <th class="fs-11 text-uppercase fw-bold">Link</th>
                                <th class="text-end pe-4 fs-11 text-uppercase fw-bold">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $get = $con->query("SELECT * FROM student_files WHERE `type` = '$type' ");
                        while($m = $get->fetch_assoc()) {
                            echo '
                            <tr>
                                <td class="ps-4">
                                    <div class="avatar-image avatar-lg rounded shadow-sm border" style="width: 80px; height: 50px; overflow: hidden;">
                                        <img src="../uploads/downloads/'.$m['file'].'" class="img-fluid w-100 h-100 object-fit-cover" alt="thumb">
                                    </div>
                                </td>
                                <td class="fw-bold text-dark">'.$m['title'].'</td>
                                <td><code class="text-primary small">'.$m['description'].'</code></td>
                                <td class="text-end pe-4">
                                    <a href="?id='.$m['id'].'&action=del" class="btn btn-icon btn-soft-danger btn-sm rounded-circle">
                                        <i class="feather-trash-2"></i>
                                    </a>
                                </td>
                            </tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top py-3 text-center">
                <small class="text-muted">Digital initiatives usually appear as clickable cards with icons on the home page.</small>
            </div>
        </div>
    </div>
</div>