<?php
include 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">Page Item Schema</h3>
            <p class="text-muted fs-12 mb-0">Select which pages should display specific global elements like Forms or Galleries.</p>
        </div>

        <div class="row g-4">
            <?php
                $arr = ['get_form', 'get_gallery'];
                foreach($arr as $item){
            ?>
            <div class="col-xl-6 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-primary">
                            <i class="feather-layers me-2"></i><?= ucwords(str_replace('_',' ',$item)); ?> Visibility
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted fs-11 mb-3">Check the pages where you want the <strong><?= str_replace('get_','',$item) ?></strong> component to appear:</p>
                        
                        <div class="row g-3">
                            <?php
                                $pages = $con->query("SELECT * FROM `his_page` ORDER BY page_name ASC");
                                $page_idx = 0;
                                while($p = $pages->fetch_assoc()){
                                    $chk = $con->query("SELECT * FROM `web_schema` WHERE `page_id` = '".$p['id']."' AND `type` = '$item' ");
                                    $checked = $chk->num_rows ? 'checked' : '';
                            ?>
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox border rounded p-2 px-3 bg-light-soft">
                                        <input class="form-check-input useItem me-2" type="checkbox" 
                                               value="<?= $p['id'] ?>" 
                                               data-type="<?= $item ?>" 
                                               id="<?= $item.'_'.$page_idx ?>" 
                                               <?= $checked ?>>
                                        <label class="form-check-label fw-medium text-dark cursor-pointer" for="<?= $item.'_'.$page_idx ?>">
                                            <?= $p['page_name']; ?>
                                        </label>
                                    </div>
                                </div>
                            <?php
                                $page_idx++; 
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            ?>
        </div>

    </div>
</div>

<?php
include 'includes/footer.php';
?>

<script>
    $(document).on('click', '.useItem', function(){
        var id = $(this).val();
        var type = $(this).data('type');
        var $checkbox = $(this);

        // Optional: Disable while processing
        $checkbox.prop('disabled', true);

        $.ajax({
            url: 'Ajax.php',
            type: 'post',
            dataType: 'json',
            data: {
                page_id: id,
                type: type,
                status: 'useItems'
            },
            success: function(res){
                // Using a non-blocking toast would be better for Duralux, 
                // but keeping alert for functional consistency
                alert('Schema visibility updated successfully.');
            },
            error: function(){
                alert('An error occurred. Please try again.');
            },
            complete: function(){
                $checkbox.prop('disabled', false);
            }
        });
    });
</script>

<style>
    .cursor-pointer { cursor: pointer; }
    .bg-light-soft { background-color: #f8f9fa; border-color: #ebedf2 !important; transition: all 0.2s; }
    .bg-light-soft:hover { background-color: #ffffff; border-color: #3454d1 !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .form-check-input:checked + .form-check-label { color: #3454d1 !important; }
</style>