<?
require_once 'includes/header.php';
if($_GET['action'] == 'Set')
{
	$chk = $con->query("SELECT * FROM set_menu where page_id = '".$_GET['page_id']."' AND menu_id = '".$_GET['menu_id']."'");
	if(!($chk->num_rows))
	{
		$con->query("INSERT INTO `set_menu` (`id`, `timestamp`, `menu_id`, `page_id`) VALUES (NULL, CURRENT_TIMESTAMP, '".$_GET['menu_id']."', '".$_GET['page_id']."')");
	echo '<script>alert("Set Page in Menu");</script>';
	}
	
}

if($_GET['action'] == 'Unset')
{
	$con->query("DELETE FROM `set_menu` WHERE `set_menu`.`page_id` = '".$_GET['page_id']."'");
	echo '<script>alert("Unpage in Menu");</script>';
}
?>
<div class="col-lg-12">
    <div class="card stretch stretch-full">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title">Link Pages to Menu</h5>
            <a href="menu.php" class="btn btn-sm btn-light">
                <i class="feather-arrow-left me-2"></i>Back to Menus
            </a>
        </div>
        
        <div class="card-body custom-card-action p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Page Name</th>
                            <th>Current Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $pages = $con->query("SELECT * FROM his_page");
                        while($p = $pages->fetch_assoc()) {
                            $ch = $con->query("SELECT * FROM set_menu WHERE page_id = '".$p['id']."' AND menu_id = '".(int)$_GET['menu_id']."' ");
                            
                            echo '<tr>';
                            echo '<td><span class="text-dark fw-bold">' . ucwords($p['page_name']) . '</span></td>';
                            
                            if($ch->num_rows) {
                                // Page is already linked
                                echo '<td><span class="badge bg-soft-success text-success">Linked</span></td>';
                                echo '<td class="text-end">
                                        <a href="?page_id='.$p['id'].'&menu_id='.$_GET['menu_id'].'&action=Unset" class="btn btn-sm btn-soft-danger">
                                            <i class="feather-minus-circle me-2"></i>Unset
                                        </a>
                                      </td>';
                            } else {
                                // Page is not linked
                                echo '<td><span class="badge bg-soft-secondary text-secondary">Not Linked</span></td>';
                                echo '<td class="text-end">
                                        <a href="?page_id='.$p['id'].'&menu_id='.$_GET['menu_id'].'&action=Set" class="btn btn-sm btn-soft-success">
                                            <i class="feather-plus-circle me-2"></i>Set Page
                                        </a>
                                      </td>';
                            }
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?
include 'includes/footer.php';
?>