<?php
require_once 'includes/header.php';
?>
<br>

<div class="container mx-auto px-4">
    <div class="max-w-md mx-auto">
        <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-200">

            <h3 class="text-2xl font-bold text-center mb-6">
                STUDENT <span class="text-red-600">LOGIN</span>
            </h3>

            <form action="" method="post" class="space-y-4">

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        placeholder="Enter Username" 
                        required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="Enter Password" 
                        required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:outline-none"
                    >
                </div>

                <div>
                    <button 
                        type="submit" 
                        name="status" 
                        value="student_login"
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg transition"
                    >
                        Login
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
