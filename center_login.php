<?
require_once 'includes/header.php';
?>
<br>
<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">

    <h1 class="text-2xl font-bold text-center mb-6">
        CENTER <span class="text-red-600">LOGIN</span>
    </h1>

    <form action="" method="post" class="space-y-4">

        <div>
            <label class="block mb-1 font-medium">Username</label>
            <input type="text" name="username" placeholder="Enter Username" required
                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600">
        </div>

        <div>
            <label class="block mb-1 font-medium">Password</label>
            <input type="password" name="password" placeholder="Enter Password" required
                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600">
        </div>

        <div>
            <button type="submit" name="status" value="center_login"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-2 rounded-md transition">
                Login
            </button>
        </div>

        <div class="text-center">
            <a href="forgot.php" class="text-red-600 hover:underline">Forgot Password</a>
        </div>

    </form>

</div>
<?
include 'includes/footer.php';
?>