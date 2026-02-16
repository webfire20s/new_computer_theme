<?
require_once 'includes/header.php';
if(($_POST['status'] ?? '')=='insert')
{
    $chk = $con->query("SELECT * FROM gallery where title = '".$_POST['title']."' AND category_id = '".$_POST['category_id']."'");
    if(!($chk->num_rows))
    {
        $img = photo_upload('image','gallery');
      
        if($img['status']){
            $con->query("INSERT INTO `gallery` (`id`, `timestamp`, `title`, `image`, `category_id`) VALUES (NULL, CURRENT_TIMESTAMP, '".$_POST['title']."', '".$img['file_name']."', '".$_POST['category_id']."')");
            echo '<script>alert("Image upload success");location.href="gallery_image.php"</script>';
        }else{
            echo '<script>alert("Error in Image uploading...");location.href="gallery_image.php"</script>';
        }
    }
}
if(($_GET['action'] ?? '')=='del')
{
    if(file_exists("../uploads/gallery/".$_GET['file']))
        unlink("../uploads/gallery/".$_GET['file']);
    $con->query("DELETE FROM gallery where id = '".$_GET['id']."'");
    echo '<script>alert("Image deleted.");location.href="gallery_image.php"</script>';
}
?>
<div class="row">
    <div class="col-md-4">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title"><i class="feather-image me-2 text-success"></i>Add Image</h5>
            </div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-control form-select" name="category_id" required>
                            <option value="">-- Select Category --</option>
                            <?php
                                $getCat = $con->query("SELECT * FROM gallery_category order by seq asc");
                                while($g = $getCat->fetch_assoc()){
                                    echo '<option value="'.$g['id'].'">'.ucwords($g['category_name']).'</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter Image Title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Image</label>
                        <input type="file" class="form-control" name="image" required>
                    </div>
                    <button class="btn btn-success w-100" type="submit" name="status" value="insert">
                        <i class="feather-plus me-1"></i> Add to Gallery
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title"><i class="feather-list me-2 text-primary"></i>Gallery List</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th>Title</th>
                                <th>Preview</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody id="sortable">
                            <?php
                                $i=1;
                                $get = $con->query("SELECT * FROM gallery order by seq asc");
                                while($g = $get->fetch_assoc())
                                {
                                    echo '<tr id="'.$g['id'].'" class="align-middle">
                                            <td class="ps-4">
                                                <span class="text-muted fw-bold">'.$i++.'</span>
                                            </td>
                                            <td><span class="fw-semibold">'.$g['title'].'</span></td>
                                            <td>
                                                <a href="../uploads/gallery/'.$g['image'].'" target="_blank"> 
                                                    <img class="rounded border shadow-sm" style="width:50px; height:50px; object-fit:cover;" src="../uploads/gallery/'.$g['image'].'">
                                                </a>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a onclick="return confirm(\'Are you sure you want to delete this image?\')" 
                                                   href="?id='.$g['id'].'&action=del&file='.$g['image'].'" 
                                                   class="btn btn-sm btn-soft-danger">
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
                <small class="text-muted"><i class="feather-move me-1"></i> Drag rows to change gallery display order.</small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $("#sortable").sortable({
        opacity: 0.8,
        cursor: "move",
        placeholder: "bg-soft-light",
        update: function(event, ui) {
            var order = $("#sortable").sortable("toArray");
            $.ajax({
                type: "POST",
                url: "Ajax.php",
                data: { status: "change_seq_of_gallery", order: order },
                dataType: "json",
                beforeSend: function() {
                    toastr.info("Updating gallery order...");
                },
                success: function(res) {
                    toastr.success(res.text || "Order updated!");
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: xhr.responseText,
                        confirmButtonClass: "btn btn-danger",
                        buttonsStyling: false
                    });
                }
            });
        }
    }).disableSelection();
});
</script>