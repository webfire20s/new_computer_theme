<div class="row g-4">
    <div class="col-md-6">
        <form class="extra_setting" action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="status" value="extra_setting">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="feather-settings me-2"></i>Helpline Header Settings
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-11 text-uppercase text-muted">Section Title</label>
                        <input type="text" name="helpline_no_title" class="form-control shadow-none" value="<?=isset($setting['helpline_no_title'])?$setting['helpline_no_title']:'Helpline Numbers @ UGC';?>">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold fs-11 text-uppercase text-muted">Read More Link</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="feather-external-link fs-13"></i></span>
                            <input type="text" name="helpline_readmore_link" class="form-control shadow-none" value="<?=isset($setting['helpline_readmore_link'])?$setting['helpline_readmore_link']:'';?>" placeholder="https://example.com/helplines">
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <button type="submit" class="btn btn-primary shadow-sm px-4">
                        <i class="feather-save me-1"></i> Save Config
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-6">
        <?php $type = 'helpline_nos'; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="type" value="<?=$type?>">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-success">
                        <i class="feather-phone-call me-2"></i>Add Helpline Entry
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-11 text-uppercase text-muted">First Line (Label)</label>
                        <input name="label" class="form-control shadow-none" value="Covid-19 Helpline: 1800-111-657">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold fs-11 text-uppercase text-muted">Second Line (Detail/Email)</label>
                        <input type="text" name="link" class="form-control shadow-none" placeholder="Enter details..." value="Email: covid19help.ugc@gov.in">
                    </div>
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <button type="submit" class="btn btn-success shadow-sm px-4">
                        <i class="feather-plus me-1"></i> Add Number
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 text-dark">
                    <i class="feather-list me-2 text-info"></i>Managed Helpline Directory
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 fs-11 text-uppercase fw-bold">First Line</th>
                                <th class="fs-11 text-uppercase fw-bold">Second Line</th>
                                <th class="text-end pe-4 fs-11 text-uppercase fw-bold">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $get = $con->query("SELECT * FROM `links` WHERE `type` = '$type'");
                        if($get->num_rows){
                            while($row = $get->fetch_assoc()){
                                echo '<tr id="row_'.$row['id'].'">
                                        <td class="ps-4 fw-bold text-dark">'.$row['label'].'</td>
                                        <td><span class="text-muted small">'.$row['link'].'</span></td>
                                        <td class="text-end pe-4">
                                            <a href="javascript:void(0)" class="btn btn-icon btn-soft-danger btn-sm deleteRow" data-id="'.$row['id'].'" data-table="links">
                                                <i class="feather-trash-2"></i>
                                            </a>
                                        </td>
                                    </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="3" class="text-center py-4 text-muted">No helpline numbers found.</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top py-3">
                <p class="mb-0 fs-11 text-muted"><i class="feather-info me-1"></i> These entries usually appear in the sidebar or footer of the public-facing website.</p>
            </div>
        </div>
    </div>
</div>