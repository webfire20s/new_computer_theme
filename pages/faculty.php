<div class="container mx-auto px-4 py-10">
    
    <!-- Section Heading -->
    <h1 class="text-3xl font-bold mb-10 text-center text-gray-800">
        Our Faculty
    </h1>

    <!-- Faculty Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        <?php 
        $teams = $con->query("SELECT * FROM `team` ORDER BY id DESC");
        while ($team = $teams->fetch_assoc()) {
        ?>
            <!-- Faculty Card -->
            <div class="bg-white shadow-lg rounded-xl border border-gray-200 pt-14 relative hover:shadow-xl transition duration-300">
                
                <!-- Circular Passport Photo -->
                <div class="absolute -top-12 left-1/2 transform -translate-x-1/2">
                    <img 
                        src="<?php echo htmlspecialchars('../uploads/team/' . $team['image']); ?>" 
                        alt="<?php echo htmlspecialchars($team['name']); ?>" 
                        class="w-28 h-28 object-cover rounded-full border-4 border-white shadow-md"
                        onerror="this.onerror=null;this.src='https://placehold.co/300x300/e0f2f1/064e3b?text=Photo';"
                    >
                </div>

                <!-- Faculty Info -->
                <div class="p-6 text-center">
                    <h4 class="text-xl font-semibold text-gray-800">
                        <?php echo htmlspecialchars($team['name']); ?>
                    </h4>
                    <p class="text-sm text-gray-500 mt-1">
                        <?php echo htmlspecialchars($team['job']); ?>
                    </p>
                </div>

            </div>
        <?php } ?>
    </div>

</div>
