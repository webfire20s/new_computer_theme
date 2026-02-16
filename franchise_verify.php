<?
include 'includes/header.php';
if(isset($_POST['status'])){
     $get = $con->query("SELECT * FROM centers where center_number = '".$_POST['center_number']."' AND status = 1");
    if($get->num_rows)
    {
        $g = $get->fetch_assoc();
        ?>
        <div class="bg-white shadow-lg border border-gray-200 rounded-xl p-6">
    
    <h3 class="text-2xl font-bold text-center mb-6">
        FRANCHISE <span class="text-red-600">VERIFICATION DETAILS</span>
    </h3>

    <div id="printableArea">
        <table class="w-full border border-gray-300 rounded-lg overflow-hidden">
            <tbody>

                <tr class="bg-gray-100">
                    <th colspan="2" class="text-left px-4 py-2 font-semibold text-gray-700">
                        Franchise Verification
                    </th>
                </tr>

                <tr class="border-t">
                    <th class="w-40 px-4 py-2 bg-gray-50 font-medium text-gray-700">Institute Id</th>
                    <td class="px-4 py-2"><?= $g['center_number']; ?></td>
                </tr>

                <tr class="border-t">
                    <th class="px-4 py-2 bg-gray-50 font-medium text-gray-700">Name</th>
                    <td class="px-4 py-2"><?= $g['name']; ?></td>
                </tr>

                <tr class="border-t">
                    <th class="px-4 py-2 bg-gray-50 font-medium text-gray-700">Institute Name</th>
                    <td class="px-4 py-2"><?= $g['institute_name']; ?></td>
                </tr>

                <tr class="border-t">
                    <th class="px-4 py-2 bg-gray-50 font-medium text-gray-700">Address</th>
                    <td class="px-4 py-2"><?= $g['center_full_address']; ?></td>
                </tr>

            </tbody>
        </table>
    </div>

    <div class="mt-5 text-center">
        <button 
            onclick="printDiv('printableArea')"
            class="px-5 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition inline-flex items-center"
        >
            <i class="fa fa-print mr-2"></i> Print
        </button>
    </div>

</div>

        <?
       
    }else{
        echo '<div class="alert alert-danger">Invalid  Institute Id!</div>';
    }
}
?>
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-200">
        
        <h3 class="text-2xl font-bold text-center mb-6">
            FRANCHISE <span class="text-red-600">VERIFICATION</span>
        </h3>

        <form action="" method="post" class="space-y-5">

            <div>
                <label class="block text-gray-700 font-medium mb-1">Institute Id.</label>
                <input 
                    type="text" 
                    name="center_number" 
                    placeholder="Enter Institute Id."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                >
            </div>

            <!--
            <div>
                <label class="block text-gray-700 font-medium mb-1">Date of birth</label>
                <input 
                    type="date"
                    name="dob"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                >
            </div>
            -->

            <div>
                <button 
                    type="submit" 
                    name="status" 
                    value="verify"
                    class="w-full bg-red-600 text-white font-semibold py-2 rounded-lg hover:bg-red-700 transition"
                >
                    Submit
                </button>
            </div>

        </form>
    </div>
</div>

<?
include 'includes/footer.php';
?>
<script type="text/javascript">
	function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>