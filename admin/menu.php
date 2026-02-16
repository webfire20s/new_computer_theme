<?
require_once 'includes/header.php';
if(isset($_GET['action']) && $_GET['action'] == 'del') 
{
    // It's good practice to sanitize this ID to prevent SQL injection
    $menu_id = mysqli_real_escape_string($con, $_GET['menu_id']);
    
    $con->query("DELETE FROM `menu` WHERE `menu`.`id` = '$menu_id'");
    echo '<script>alert("Menu Deleted.");location.href="menu.php"</script>';
}
?>
<div class="row">
    <div class="col-lg-12">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <form action="" method="post" class="AddMenu">
                    <input type="hidden" name="status" value="Add_Menu">
                    <div class="row align-items-end g-3">
                        <div class="col-md-10">
                            <label class="form-label fw-bold">Menu Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Menu Name" required>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" type="submit">
                                <i class="feather-plus me-2"></i>Add Menu
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">Menu Management</h5>
            </div>
            <div class="card-body custom-card-action p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Menu Name</th>
                                <th>Configuration</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $get_menu = $con->query("SELECT * FROM menu");
                            while($m = $get_menu->fetch_assoc()) {
                                echo '<tr>
                                    <td>
                                        <span class="text-dark fw-bold">' . ucwords($m['name']) . '</span>
                                    </td>
                                    <td>
                                        <a href="set_in_page.php?menu_id='.$m['id'].'" class="btn btn-sm btn-soft-info">
                                            <i class="feather-layers me-2"></i>Set in Page
                                        </a>
                                    </td>
                                    <td class="text-end">
                                        <a href="?menu_id='.$m['id'].'&action=del" class="btn btn-sm btn-soft-danger" onclick="return confirm(\'Permanently delete this menu?\')">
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
        </div>
    </div>
    </div>
<?
include 'includes/footer.php';
?>
<script type="text/javascript">
	$('.AddMenu').submit(function(e){
		// alert($(this).serialize());
		e.preventDefault();
		$.ajax({
				url:"Ajax.php",
				type:"POST",
				data:$(this).serialize(),
				beforeSend:function()
				{

				},
				success:function(res)
				{
					 if(res==1)
					 	location.reload();
				},
				complete:function()
				{

				},
				error:function(q)
				{
					// alert(q);
				}
		});
	})
</script>