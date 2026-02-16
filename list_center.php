<?
require_once 'includes/header.php';
?>
<br>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <!-- Search Card -->
    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <h1 class="text-2xl font-bold text-center mb-4">
            SEARCH <span class="text-red-600">CENTER</span>
        </h1>
        <form method="get" class="flex flex-col md:flex-row md:items-end md:space-x-4">
            <div class="flex-1 mb-4 md:mb-0">
                <label class="block mb-1 font-medium">Select State</label>
                <select name="state_id" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600">
                    <option value="">--Select--</option>
                    <?php
                        $state = $con->query("SELECT * FROM states");
                        while($s = $state->fetch_assoc()) {
                            echo '<option value="'.$s['id'].'">'.ucwords($s['state_name']).'</option>';
                        }
                    ?>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full md:w-auto bg-red-600 hover:bg-red-700 text-white font-medium px-6 py-2 rounded-md transition">Search</button>
            </div>
        </form>
    </div>

    <!-- Results Table -->
    <?php if(isset($_GET['state_id'])) { ?>
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border-b text-left">Photo</th>
                    <th class="px-4 py-2 border-b text-left">Institute ID</th>
                    <th class="px-4 py-2 border-b text-left">Institute Name</th>
                    <th class="px-4 py-2 border-b text-left">Institute Address</th>
                    <th class="px-4 py-2 border-b text-left">State</th>
                    <th class="px-4 py-2 border-b text-left">Distric</th>
                    <th class="px-4 py-2 border-b text-left">Institute Owner Name</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $get = $con->query("SELECT * FROM centers where status = 1 AND state_id = '".$_GET['state_id']."' order by id desc");
                    while($g = $get->fetch_assoc()) {
                        $s = $con->query("SELECT * FROM states where id = '".$g['state_id']."'")->fetch_assoc();
                        $c = $con->query("SELECT * FROM city where id = '".$g['city_id']."'")->fetch_assoc();
                        echo '
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border-b"><a href="uploads/centers/'.$g['image'].'" target="_blank"><img src="uploads/centers/'.$g['image'].'" class="w-24 h-24 object-cover rounded-md"></a></td>
                                <td class="px-4 py-2 border-b">'.$g['center_number'].'</td>
                                <td class="px-4 py-2 border-b">'.$g['institute_name'].'</td>
                                <td class="px-4 py-2 border-b">'.$g['center_full_address'].'</td>
                                <td class="px-4 py-2 border-b">'.$s['state_name'].'</td>
                                <td class="px-4 py-2 border-b">'.$c['city_name'].'</td>
                                <td class="px-4 py-2 border-b">'.$g['name'].'</td>
                            </tr>
                        ';
                    }
                ?>
            </tbody>
        </table>
    </div>
    <?php } ?>

</div>
<?
include 'includes/footer.php';
?>