<?
require_once 'includes/header.php';
if(($_POST['status'] ?? '')=='add')
{
    $chk = $con->query("SELECT * FROM gallery_category where category_name = '".$_POST['category_name']."'")->num_rows;
    if(!$chk)
        $con->query("INSERT INTO `gallery_category` (`id`, `timestamp`, `category_name`) VALUES (NULL, CURRENT_TIMESTAMP, '".$_POST['category_name']."')");
    else
        echo '<script>alert("Category Already Exists.");location.href="gallery_category.php"</script>';
    echo '<script>alert("Category successfully add.");location.href="gallery_category.php"</script>';
}
if(($_GET['type'] ?? '')=='delete')
{
    $temp = $con->query("SELECT * FROM gallery where category_id = '".$_GET['id']."'");
    while($t = $temp->fetch_assoc()){
        if(file_exists("../uploads/gallery/".$t['image']))
            unlink("../uploads/gallery/".$t['image']);
    }
    $con->query("DELETE FROM gallery where category_id = '".$_GET['id']."'");
    $con->query("DELETE FROM gallery_category where id = '".$_GET['id']."'");
    echo '<script>alert("Category & Category Data are deleted.");location.href="gallery_category.php"</script>';
}
?>
<div class="row">
    <div class="col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title"><i class="feather-plus-circle me-2 text-success"></i>Add Gallery Category</h5>
            </div>
            <div class="card-body">
                <form action="" method="post" class="d-flex gap-2">
                    <div class="flex-grow-1">
                        <input type="text" class="form-control" name="category_name" placeholder="Enter Category Name" required>
                    </div>
                    <button class="btn btn-success px-4" type="submit" name="status" value="add">
                        <i class="feather-save me-1"></i> Save
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title"><i class="feather-list me-2 text-info"></i>Category List</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4" style="width: 80px;">#</th>
                                <th>Category Name</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody id="sortable">
                            <?php
                                $i=1;
                                $get = $con->query("SELECT * FROM gallery_category order by seq asc");
                                while($g = $get->fetch_assoc())
                                {
                                    echo '<tr id="'.$g['id'].'" class="align-middle">
                                            <td class="ps-4">
                                                <span class="badge bg-soft-secondary text-secondary">'.$i++.'</span>
                                            </td>
                                            <td class="fw-bold text-dark">'.ucwords($g['category_name']).'</td>
                                            <td class="text-end pe-4">
                                                <a onclick="return confirm(\'Delete Gallery Category And All sub gallery image. Are you sure?\')" 
                                                   href="?id='.$g['id'].'&type=delete" 
                                                   class="btn btn-sm btn-soft-danger" 
                                                   title="Delete">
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
            <div class="card-footer py-2">
                <small class="text-muted"><i class="feather-info me-1"></i> Drag and drop rows to reorder categories.</small>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Initialize sortable on the table body
    $("#sortable").sortable({
        opacity: 0.8,
        cursor: "move",
        handle: "td", // Allows dragging from anywhere on the row
        placeholder: "bg-soft-light", // Visual cue for where the row will land
        update: function(event, ui) {
            var order = $("#sortable").sortable("toArray");
            console.log("New Order:", order);
            
            $.ajax({
                type: "POST",
                url: "Ajax.php",
                data: {
                    status: "change_seq_of_sliders",
                    order: order
                },
                dataType: "json",
                beforeSend: function() {
                    // Show a small toast to let the user know saving is in progress
                    toastr.info("Updating sequence...");
                },
                success: function(res) {
                    if(res.status || res.success) {
                        toastr.success(res.text || "Sequence updated successfully!");
                    } else {
                        toastr.error(res.text || "Failed to update sequence.");
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "Sorting Error",
                        text: "Server responded with an error: " + xhr.statusText,
                        confirmButtonClass: "btn btn-danger",
                        buttonsStyling: false
                    });
                }
            });
        }
    }).disableSelection();
});
</script>