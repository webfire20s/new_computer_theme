<div class="row g-4">
    <div class="col-md-12">
        <form class="extra_setting" action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="status" value="extra_setting">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="feather-map-pin me-2"></i>Global Contact Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="form-group col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Office Address</label>
                            <textarea name="contact_address" class="form-control shadow-none" rows="3"><?=getSetting('contact_address');?></textarea>
                        </div>
                
                        <div class="form-group col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Mobile Number</label>
                            <textarea name="contact_mobile" class="form-control shadow-none" rows="3"><?=getSetting("contact_mobile");?></textarea>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Official Email</label>
                            <textarea name="contact_email" class="form-control shadow-none" rows="3"><?=getSetting('contact_email');?></textarea>
                        </div>

                        <div class="form-group col-md-6">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Google Map Embed Code</label>
                            <textarea name="contact_map" class="form-control shadow-none" rows="3"><?=getSetting('contact_map');?></textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white py-3">
                    <button class="btn btn-primary shadow-sm px-4">
                        <i class="feather-save me-1"></i> Save Details
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <?php $type = 'contact_tabs'; ?>

    <div class="col-md-12">
         <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-success">
                    <i class="feather-plus-circle me-2"></i>Add Contact Tab Info
                </h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="<?=$type?>">
                    <div class="row g-3">
                        <div class="form-group col-md-12">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Title</label>
                            <input type="text" name="title" class="form-control shadow-none" placeholder="e.g. Sales Department">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="form-label fw-bold fs-11 text-uppercase text-muted">Description</label>
                            <textarea name="description" class="form-control ckeditor shadow-none" placeholder="Enter Description"></textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <button class="btn btn-success shadow-sm px-4" name="submit" value="add" type="submit">
                                <i class="feather-check-circle me-1"></i> Add Record
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 fs-11 text-uppercase fw-bold">Title</th>
                            <th class="fs-11 text-uppercase fw-bold">Description</th>
                            <th class="text-end pe-4 fs-11 text-uppercase fw-bold">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $get = $con->query("SELECT * FROM student_files WHERE `type` = '$type' ");
                            while($m = $get->fetch_assoc()) {
                                echo '
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark">'.ucwords($m['title']).'</td>
                                        <td><div class="text-muted small">'.$m['description'].'</div></td>
                                        <td class="text-end pe-4">
                                            <a href="?id='.$m['id'].'&action=del" 
                                               class="btn btn-icon btn-soft-danger btn-sm" 
                                               onclick="return confirm(\'Delete this contact record?\')">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </td>
                                    </tr>
                                ';
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-top py-3 text-center">
                <small class="text-muted">Managed contact departments and tabbed info for the contact page.</small>
            </div>
        </div>
    </div>
</div>