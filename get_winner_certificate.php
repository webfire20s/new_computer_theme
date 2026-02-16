<?php
require_once 'includes/header.php';
?>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">

    <!-- Header -->
    <div class="mb-4">
        <h3 class="text-center text-xl font-semibold text-gray-800">Winner Certificate</h3>
    </div>

    <!-- Form -->
    <div>
        <form action="winner-certificate.php" method="get" class="space-y-4">
            
            <!-- Enrollment No -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Enrollment No.</label>
                <input type="text" name="enrollment_no" placeholder="Enter Certificate No." required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"/>
            </div>
            
            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded transition-colors">
                    Submit
                </button>
            </div>

        </form>
    </div>
    
</div>

<?php
require_once 'includes/footer.php';
?>
