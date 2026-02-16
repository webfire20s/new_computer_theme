<?php
require_once('admin/includes/config.php');

function photo_upload($file, $path)
{
   $allowedExts = array("gif", "jpeg", "jpg", "png");
   $temp = explode(".", $_FILES[$file]["name"]);
   $extension = end($temp);
   $return = array();
   if (
      (($_FILES[$file]["type"] == "image/gif")
         || ($_FILES[$file]["type"] == "image/jpeg")
         || ($_FILES[$file]["type"] == "image/jpg")
         || ($_FILES[$file]["type"] == "image/pjpeg")
         || ($_FILES[$file]["type"] == "image/x-png")
         || ($_FILES[$file]["type"] == "image/png"))
      && in_array($extension, $allowedExts)
   ) {
      if ($_FILES[$file]["error"] > 0) {
         echo '<div class="alert alert-danger">Return Code: ' . $_FILES[$file]["error"] . '</div>';
      } else {
         $_FILESName = $temp[0] . "." . $temp[1];
         $temp[0] = rand(0, 3000);

         if (file_exists("<?=THEME_PATH?>/uploads/" . $path . '/' . $_FILES[$file]["name"])) {
            $return['error'] = '<div class="alert alert-danger">' . $_FILES[$file]["name"] . 'Already Exists</div>';
         } else {
            //   $newfilename = time().end(explode('.',$_FILES[$file]["name"]));

            $originalFilename = $_FILES[$file]["name"];
            $fileExtension = pathinfo($originalFilename, PATHINFO_EXTENSION);
            $uniqueIdentifier = uniqid(); // Generates a unique identifier

            $newfilename = 'product__' . $uniqueIdentifier . '.' . $fileExtension;


            $aa = 'product__' . $newfilename;
            $a = 'uploads/' . $path . '/' . $aa;
            $photo_address = '../uploads/';
            $z = move_uploaded_file($_FILES[$file]["tmp_name"], $a);
            $return['file_name'] = $aa;
            $return['status'] = 1;
         }
      }
   } else {
      $return['status'] = 0;
   }
   return $return;
}

// CENTER LOGIN LOGIC 

if (isset($_POST['status']) && $_POST['status'] == 'center_login') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // 1. Use Prepared Statement to find the user
    // Note: We removed password from SQL to handle hashing if needed later
    $stmt = $con->prepare("SELECT * FROM centers WHERE username = ? AND password = ? AND status = 1");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $rand = rand(111111, 999999);

        $_SESSION['center']['id'] = $row[ 'id'];
        $_SESSION['center']['session_id'] = $rand;
        $_SESSION['center']['login'] = TRUE;

        // 2. Fix the space bug in the session insert
        $sess_stmt = $con->prepare("INSERT INTO `check_session` (`user_id`, `session_id`) VALUES (?, ?)");
        $sess_stmt->bind_param("is", $row['id'], $rand);
        
        if ($sess_stmt->execute()) {
            echo '<script>location.href="center/"</script>';
            die();
        }
        $sess_stmt->close();
    } else {
        echo '<script>alert("Invalid Login. Please check your username, password, or account status."); location.href="center_login.php";</script>';
    }
    $stmt->close();
}
if (isset($_POST['status']) && $_POST['status'] == 'student_login') {
   $post = $_POST;
   $username = mysqli_real_escape_string($con, $post['username']);
   $password = mysqli_real_escape_string($con, $post['password']);
   $login = $con->query("SELECT * FROM students where username = '" . $username . "' AND password = '" . $password . "' AND status = 1");
   if ($login->num_rows) {
      $row = $login->fetch_assoc();
      $rand = rand(111111, 999999);
      $_SESSION['student']['id'] = $row['id'];
      $_SESSION['student']['session_id'] = $rand;
      $_SESSION['student']['login'] = TRUE;
      $con->query("INSERT INTO `check_session` (`id`, `timestamp`, `user_id`, `session_id`) VALUES (NULL, CURRENT_TIMESTAMP, '" . $row['id'] . "', '" . $rand . "')");
      echo '<script>alert("Login Success.");location.href="/"</script>';
   } else {
      echo '<script>alert("Invalid Login");location.href="student_login.php"</script>';
   }
}
if (isset($_POST['status']) && $_POST['status'] == 'contact_query') {
   if ($_SESSION['digit'] == $_POST['captcha']) {
      $chk = $con->query("INSERT INTO `contact_query` (`id`, `timestamp`, `name`, `mobile`, `email`, `message`) VALUES (NULL, CURRENT_TIMESTAMP, '" . $_POST['name'] . "', '" . $_POST['mobile'] . "', '" . $_POST['email'] . "', '" . $_POST['message'] . "')");
      echo '<script>alert("Your query is sent.");location.href="/"</script>';
   } else {
      echo '<script>alert("Invalid Captcha!!");location.href="contact_us.php"</script>';
   }

}
$setting = [];
$set = $con->query("SELECT * FROM setting");
while ($rr = $set->fetch_assoc())
   $setting[$rr['type']] = $setting[$rr['id']] = $rr['value'];
$logo = $con->query("SELECT * FROM logo_setting where id = 1")->fetch_assoc();
define('WEB_LOGO', 'uploads/logo/' . $logo['logo']);
define('WEB_FAVICON', 'uploads/logo/' . $logo['favicon']);
function getSetting($key, $res = '')
{
   global $setting;
   if (isset($setting[$key])) {
      $res = $setting[$key];
   }
   return $res;
}


// Fetch SEO settings from the database
$seoSettings = $con->query("SELECT * FROM seo_settings")->fetch_assoc();

// Define default values in case settings are not found
$webTitle = isset($seoSettings['web_title']) ? $seoSettings['web_title'] : 'Website';
$metaTitle = isset($seoSettings['meta_title']) ? $seoSettings['meta_title'] : '';
$metaDescription = isset($seoSettings['meta_description']) ? $seoSettings['meta_description'] : '';
$metaKeywords = isset($seoSettings['meta_keywords']) ? $seoSettings['meta_keywords'] : '';
$metaAuthor = isset($seoSettings['meta_author']) ? $seoSettings['meta_author'] : '';
$metaOgTitle = isset($seoSettings['meta_og_title']) ? $seoSettings['meta_og_title'] : '';
$metaOgDescription = isset($seoSettings['meta_og_description']) ? $seoSettings['meta_og_description'] : '';

// Fetch existing social links from the database
$socialLinks = $con->query("SELECT * FROM social_links")->fetch_assoc();

// Define default values in case links are not found
$headerMobile = isset($socialLinks['header_mobile']) ? $socialLinks['header_mobile'] : '';
$headerEmail = isset($socialLinks['header_email']) ? $socialLinks['header_email'] : '';
$headerFacebook = isset($socialLinks['header_facebook']) ? $socialLinks['header_facebook'] : '';
$headerTwitter = isset($socialLinks['header_twitter']) ? $socialLinks['header_twitter'] : '';
$headerInstagram = isset($socialLinks['header_instagram']) ? $socialLinks['header_instagram'] : '';
$headerLinkedin = isset($socialLinks['header_linkedin']) ? $socialLinks['header_linkedin'] : '';
$headerYoutube = isset($socialLinks['header_youtube']) ? $socialLinks['header_youtube'] : '';
$headerAddress = isset($socialLinks['header_address']) ? $socialLinks['header_address'] : '';

$logo = $con->query("SELECT  * FROM logo_setting where id = 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html class="">

<head>
   <title><?= $webTitle ?></title>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <link rel="shortcut icon" href="uploads/logo/<?= $logo['favicon'] ?>">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
   <META HTTP-EQUIV="EXPIRES" CONTENT="0">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="description" content="<?= $metaDescription ?>">
   <meta name="keywords" content="<?= $metaKeywords ?>">
   <meta name="title" content="<?= $webTitle ?> ">
   <meta name="robots" content="index, follow">
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <meta name="language" content="English">
   <meta name="revisit-after" content="days">
   <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link href="https://unpkg.com/flowbite@1.8.4/dist/flowbite.min.css" rel="stylesheet" />
<script src="https://unpkg.com/flowbite@1.8.4/dist/flowbite.bundle.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1d4ed8', // Blue 700
                        secondary: '#f97316', // Orange 600
                        accent: '#10b981', // Emerald 500
                    }
                }
            }
        }
    </script>
    <style>
        /* General styling for the Inter font */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }

        /* Custom scrollbar style for aesthetics (optional) */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-thumb {
            background: #9ca3af;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-track {
            background: #e5e7eb;
        }

        /* Slider specific styles */
        .slider-item {
            display: none;
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            /* HEIGHT ADJUSTMENT HERE: Changed from 350px to 300px */
            height: 300px; 
            background-size: cover;
            background-position: center;
        }
        .slider-item.active {
            display: block;
            opacity: 1;
        }

        /* Ensure equal column heights for the main 3-column section */
        .equal-height-grid {
            /* Using grid with flex alignment ensures that inner content aligns vertically across columns */
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.5rem;
        }

        @media (min-width: 1024px) {
            .equal-height-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        
        /* Helper class for blocks that stack to take up space */
        .stack-block {
            margin-bottom: 1.5rem; /* Equivalent to gap-6 */
        }

        /* Remove margin from last element in a column stack */
        .stack-col > *:last-child {
            margin-bottom: 0;
        }

        /* Adjusting for mobile/tablet stacking */
        @media (max-width: 1023px) {
            .stack-block {
                margin-bottom: 0;
            }
        }

    </style>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>

<body class="min-h-screen">
   <!-- Top Header Bar -->
<!--    <header class="bg-white shadow-md">-->
<!--        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">-->
            <!-- Logo and Institution Name -->
<!--            <div class="flex items-center space-x-3">-->

    <!-- Logo: Mobile only -->
<!--    <div class="text-primary block md:hidden">-->
<!--        <a href="/">-->
<!--            <img src="uploads/logo/<?= $logo['logo'] ?>" -->
<!--                 alt="<?php echo $webTitle; ?>" -->
<!--                 style="height:50px;">-->
<!--        </a>-->
<!--    </div>-->

    <!-- Banner: Desktop only -->
<!--    <div class="hidden md:block">-->
<!--        <img src="<?php echo BASE_URL.'theme/new/banner/banner.jpg'; ?>" -->
<!--             alt="Banner"-->
<!--             style="height:100px;">-->
<!--    </div>-->

<!--</div>-->


            <!-- Entry Number and Login Buttons -->
<!--            <div class="flex items-center space-x-3 sm:space-x-4">-->
<!--                <a href="#" class="text-sm font-medium text-gray-600 hover:text-primary transition duration-150">Entry Number</a>-->
<!--                <div class="hidden md:flex space-x-2">-->
<!--                    <a href="<?= BASE_URL ?>admin" class="px-3 py-1 text-sm font-medium text-white bg-secondary rounded-lg hover:bg-orange-700 transition duration-150 shadow-md">-->
<!--                        Admin Login-->
<!--                    </a>-->
<!--                    <a href="<?= BASE_URL ?>center_login.php" class="px-3 py-1 text-sm font-medium text-white bg-primary rounded-lg hover:bg-blue-700 transition duration-150 shadow-md">-->
<!--                        Center Login-->
<!--                    </a>-->
<!--                    <a href="<?= BASE_URL ?>student_login.php" class="px-3 py-1 text-sm font-medium text-white bg-accent rounded-lg hover:bg-emerald-600 transition duration-150 shadow-md">-->
<!--                        Student Login-->
<!--                    </a>-->
<!--                </div>-->
                <!-- Mobile Login Menu -->
<!--                <div class="md:hidden">-->
<!--                    <button class="p-2 text-gray-600 hover:text-primary rounded-full bg-gray-100 hover:bg-gray-200 transition duration-150">-->
<!--                        <i data-lucide="log-in" class="w-5 h-5"></i>-->
<!--                    </button>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </header>-->
<header class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-3 flex-1"> <div class="text-primary block md:hidden">
                <a href="/">
                    <img src="uploads/logo/<?= $logo['logo'] ?>" 
                         alt="<?php echo $webTitle; ?>" 
                         style="height:50px;">
                </a>
            </div>

            <div class="hidden md:block flex-1 mx-4"> 
    <img src="<?php echo BASE_URL.'theme/new/banner/banner.jpg'; ?>" 
         alt="Banner"
         class="w-full h-auto block" 
         style="object-fit: fill;"> 
         </div>
        </div>

<div class="hidden md:flex flex-col space-y-3 items-stretch">

    <!-- Help Line -->
    <a href="tel:9258445476"
       class="px-6 py-3 text-center text-sm font-semibold text-white 
              bg-gray-800 rounded-xl 
              hover:bg-black transition duration-200 shadow-lg flex items-center justify-center gap-2">
        <i data-lucide="phone" class="w-4 h-4"></i>
        Help Line No. 9258445476
    </a>

    <a href="<?= BASE_URL ?>admin" 
       class="px-6 py-3 text-center text-sm font-semibold text-white 
              bg-secondary rounded-xl 
              hover:bg-orange-700 transition duration-200 shadow-lg">
        Admin Login
    </a>

    <a href="<?= BASE_URL ?>center_login.php" 
       class="px-6 py-3 text-center text-sm font-semibold text-white 
              bg-primary rounded-xl 
              hover:bg-blue-700 transition duration-200 shadow-lg">
        Center Login
    </a>

    <a href="<?= BASE_URL ?>student_login.php" 
       class="px-6 py-3 text-center text-sm font-semibold text-white 
              bg-accent rounded-xl 
              hover:bg-emerald-600 transition duration-200 shadow-lg">
        Student Login
    </a>

</div>

    </div>
</header>
<?php
include 'menu.php';
?>


<nav class="bg-primary shadow-lg sticky top-0 z-[9999]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-12">
                <div class="flex">
    
                    
                    
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-2 lg:space-x-4 items-center">
    <ul class="flex items-center space-x-3 lg:space-x-5">

<?php foreach ($MENU as $item): ?>

    <?php if (empty($item['children'])): ?>
        <!-- NORMAL LINK -->
        <li>
            <a href="<?= $item['link'] ?>"
               <?= !empty($item['target']) ? 'target="'.$item['target'].'"' : '' ?>
               class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
                <?= $item['label'] ?>
            </a>
        </li>

    <?php else: ?>
        <!-- DROPDOWN -->
        <li class="relative group">
            <a href="javascript:void(0);"
               class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
                <?= $item['label'] ?>
            </a>

            <ul class="absolute left-0 top-full mt-1 hidden group-hover:block 
           bg-white text-gray-800 rounded-lg shadow-lg w-56 
           z-[9999] pointer-events-auto">
    <?php foreach ($item['children'] as $child): ?>
                    <li>
                        <a href="<?= $child['link'] ?>"
                           <?= !empty($child['target']) ? 'target="'.$child['target'].'"' : '' ?>
                           class="block px-4 py-2 hover:bg-gray-100">
                            <?= $child['label'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </li>
    <?php endif; ?>

<?php endforeach; ?>

</ul>

</div>

                </div>
                <!-- Mobile Menu Button -->
                <!-- Mobile Menu Button -->
<!-- Mobile Menu Wrapper with Alpine.js -->
<div class="sm:hidden" x-data="{ openMenu: false }">

    <!-- Menu Button -->
    <button @click="openMenu = !openMenu"
        class="inline-flex items-center justify-center p-2 rounded-lg text-blue-200 hover:text-white hover:bg-blue-600">
        <i data-lucide="menu" class="w-6 h-6"></i>
    </button>

    <!-- Mobile Menu -->
    <div x-show="openMenu" x-transition x-cloak
        class="mt-2 px-2 pt-2 pb-3 space-y-1 bg-blue-800 rounded-md shadow-lg">

        <?php foreach ($MENU as $item): ?>

            <?php if (empty($item['children'])): ?>
                <!-- NORMAL LINK -->
                <a href="<?= $item['link'] ?>"
                   <?= !empty($item['target']) ? 'target="'.$item['target'].'"' : '' ?>
                   class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
                    <?= $item['label'] ?>
                </a>

            <?php else: ?>
                <!-- DROPDOWN -->
                <div x-data="{ open: false }">
                    <button @click="open = !open"
                        class="w-full text-left text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
                        <?= $item['label'] ?>
                    </button>

                    <div x-show="open" x-transition x-cloak class="ml-4 mt-1 space-y-1">
                        <?php foreach ($item['children'] as $child): ?>
                            <a href="<?= $child['link'] ?>"
                               <?= !empty($child['target']) ? 'target="'.$child['target'].'"' : '' ?>
                               class="block text-white bg-blue-900/40 hover:bg-blue-700 px-3 py-2 rounded-lg text-base">
                                <?= $child['label'] ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php endforeach; ?>

        <!-- MOBILE EXTRA BUTTONS -->
        <div class="pt-4 border-t border-blue-600 space-y-2">
            <button class="w-full px-3 py-2 text-white bg-secondary rounded-lg">Admin Login</button>
            <button class="w-full px-3 py-2 text-white bg-primary rounded-lg">Center Login</button>
            <button class="w-full px-3 py-2 text-white bg-accent rounded-lg">Student Login</button>
        </div>

    </div>
</div>

            </div>
        </div>

    </nav>
    
<?/*
    <!-- Main Navigation Bar -->
    <nav class="bg-primary shadow-lg sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-12">
                <div class="flex">
    
                    
                    
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-2 lg:space-x-4 items-center">
    <ul class="flex items-center space-x-3 lg:space-x-5">

        <?php
        $pages = $con->query("SELECT * FROM his_page WHERE status = 1 ORDER BY id ASC");
        while($p = $pages->fetch_assoc())
        {
            if($p['id'] == 13) continue;

            $sub = $con->query("SELECT * FROM set_menu,menu 
                                WHERE set_menu.page_id = '".$p['id']."' 
                                AND menu.id = set_menu.menu_id");

            if(!$sub->num_rows)
            {
                if($p['default_page'] == 1){
                    echo '
                    <li>
                        <a href="/" 
                            class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
                            '.ucwords($p['page_name']).'
                        </a>
                    </li>';
                }else{
                    $link = is_null($p['link']) || $p['link'] == '' ? BASE_URL.'?page_id='.$p['id'] : $p['link'];
                    $redirect = $p['redirect'] ? 'target="_blank"' : '';

                    echo '
                    <li>
                        <a '.$redirect.' href="'.$link.'" 
                            class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
                            '.ucwords($p['page_name']).'
                        </a>
                    </li>';
                }
            }
        }

        $menu = $con->query("SELECT * FROM menu");
        if($menu->num_rows){
            while($m = $menu->fetch_assoc())
            {
                echo '
                <li class="relative group">
                    <a href="javascript:void(0);" 
                       class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
                        '.ucwords($m['name']).'
                    </a>

                    <ul class="absolute left-0 top-full hidden group-hover:block bg-white text-gray-800 rounded-lg shadow-lg w-48 z-50">
';

                        $l = $con->query("SELECT *,his_page.id as _id 
                                          FROM his_page,set_menu 
                                          WHERE set_menu.menu_id = '".$m['id']."' 
                                          AND his_page.id = set_menu.page_id ");

                while($mm = $l->fetch_assoc()){
                    $link = is_null($mm['link']) || $mm['link'] == '' ? BASE_URL.'?page_id='.$mm['_id'] : $mm['link'];
                    $redirect = $mm['redirect'] ? 'target="_blank"' : '';

                    echo '
                        <li>
                            <a '.$redirect.' href="'.$link.'" 
                               class="block px-4 py-2 hover:bg-gray-100">
                                '.ucwords($mm['page_name']).'
                            </a>
                        </li>';
                }

                echo '
                    </ul>
                </li>';
            }
        }

        // CUSTOM MANUAL MENUS
        $menuArr = array(
            'Franchise' => array(
                ['label'=>'Get Franchise','link'=>'/?page_id=38'],
                ['label'=>'Apply For Franchise','link'=>'franchisee_form.php'],
                ['label'=>'Franchise Verfication','link'=>'franchise_verify.php'],
                ['label'=>'Study Center List','link'=>'list_center.php'],
                ['label'=>'Center Login','link'=>'center_login.php'],
            ),
            'Student Zone' => array(
                ['label'=>'Registration Process','link'=>'/?page_id=39'],
                ['label'=>'Online Admission','link'=>'student_form.php'],
                ['label'=>'Enrollment Verification','link'=>'enrollment_verification.php'],
                ['label'=>'Examination Process','link'=>'/?page_id=40'],
                ['label'=>'Admit Card','link'=>'get_admit_card.php'],
                ['label'=>'Certificate Verification','link'=>'get_certificate.php'],
                ['label'=>'Winner Certificate','link'=>'get_winner_certificate.php'],
            ),
        );

        if(isset($_SESSION['student'])){
            $newStudent = array(
                ['label'=>'Pdf Download','link'=>'student_files.php?_type=pdf'],
                ['label'=>'Video Download','link'=>'student_files.php?_type=video'],
                ['label'=>'Student Notifications','link'=>'student_messages.php'],
                ['label'=>'Logout','link'=>'student_logout.php'],
                ['label'=>'My Exam','link'=>'my-course.php'],
            );
        }else{
            $newStudent = array(
                ['label'=>'Student Login','link'=>'student_login.php'],
            );
        }

        $menuArr['Student Zone'] = array_merge($menuArr['Student Zone'],$newStudent);

        foreach($menuArr as $key => $val){
            echo '
            <li class="relative group">
                <a href="javascript:void(0);" 
                    class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
                    '.ucwords($key).'
                </a>

                <ul class="absolute left-0 top-full hidden group-hover:block bg-white text-gray-800 rounded-lg shadow-lg w-48 z-50">';

                foreach($val as $data){
                    echo '
                    <li>
                        <a href="'.$data['link'].'" 
                           class="block px-4 py-2 hover:bg-gray-100">
                           '.ucwords($data['label']).'
                        </a>
                    </li>';
                }

                echo '
                </ul>
            </li>';
        }

        ?>

        <!-- STATIC LINKS -->
        <li>
            <a href="course.php" 
               class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
               Courses
            </a>
        </li>

        <li>
            <a href="<?=BASE_URL?>contact_us.php" 
               class="text-white px-3 py-2 rounded-lg hover:bg-blue-600 text-sm">
               Contact Query
            </a>
        </li>

    </ul>
</div>

                </div>
                <!-- Mobile Menu Button -->
                <!-- Mobile Menu Button -->
<!-- Mobile Menu Wrapper with Alpine.js -->
<div class="sm:hidden" x-data="{ openMenu: false }">

    <!-- Menu Button -->
    <div class="flex items-center">
        <button type="button" @click="openMenu = !openMenu" 
                class="inline-flex items-center justify-center p-2 rounded-lg text-blue-200 hover:text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white transition duration-150">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div x-show="openMenu" x-transition x-cloak class="mt-2 px-2 pt-2 pb-3 space-y-1 bg-blue-800 rounded-md shadow-lg">

        <?php
        // 1. Top-level pages
        $pages = $con->query("SELECT * FROM his_page WHERE status = 1 ORDER BY id ASC");
        while($p = $pages->fetch_assoc()) {
            if($p['id'] == 13) continue;

            $sub = $con->query("SELECT * FROM set_menu,menu WHERE set_menu.page_id = '".$p['id']."' AND menu.id = set_menu.menu_id");
            if(!$sub->num_rows) {
                $link = ($p['default_page']==1) ? "/" : (empty($p['link']) ? BASE_URL.'?page_id='.$p['id'] : $p['link']);
                $target = $p['redirect'] ? 'target="_blank"' : '';
                echo '<a '.$target.' href="'.$link.'" class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">'.ucwords($p['page_name']).'</a>';
            }
        }

        // 2. Menu table dropdowns
        $menu = $con->query("SELECT * FROM menu");
        if($menu->num_rows){
            while($m = $menu->fetch_assoc()){
                echo '<div x-data="{ open: false }" class="ml-0">';
                echo '<button @click="open = !open" class="w-full text-left block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">'.ucwords($m['name']).'</button>';
                echo '<div x-show="open" x-transition x-cloak class="ml-4 mt-1 space-y-1">';
                
                $l = $con->query("SELECT *,his_page.id as _id FROM his_page,set_menu WHERE set_menu.menu_id = '".$m['id']."' AND his_page.id = set_menu.page_id");
                while($mm = $l->fetch_assoc()){
                    $link = empty($mm['link']) ? BASE_URL.'?page_id='.$mm['_id'] : $mm['link'];
                    $target = $mm['redirect'] ? 'target="_blank"' : '';
                    echo '<a '.$target.' href="'.$link.'" class="block text-white bg-blue-900/40 hover:bg-blue-700 px-3 py-2 rounded-lg text-base">'.ucwords($mm['page_name']).'</a>';
                }

                echo '</div></div>';
            }
        }

        // 3. Custom menus (Franchise, Student Zone)
        $menuArr = array(
            'Franchise' => array(
                ['label'=>'Get Franchise','link'=>'/?page_id=38'],
                ['label'=>'Apply For Franchise','link'=>'franchisee_form.php'],
                ['label'=>'Franchise Verfication','link'=>'franchise_verify.php'],
                ['label'=>'Study Center List','link'=>'list_center.php'],
                ['label'=>'Center Login','link'=>'center_login.php'],
            ),
            'Student Zone' => array(
                ['label'=>'Registration Process','link'=>'/?page_id=39'],
                ['label'=>'Online Admission','link'=>'student_form.php'],
                ['label'=>'Enrollment Verification','link'=>'enrollment_verification.php'],
                ['label'=>'Examination Process','link'=>'/?page_id=40'],
                ['label'=>'Admit Card','link'=>'get_admit_card.php'],
                ['label'=>'Certificate Verification','link'=>'get_certificate.php'],
                ['label'=>'Winner Certificate','link'=>'get_winner_certificate.php'],
            ),
        );

        if(isset($_SESSION['student'])){
            $newStudent = array(
                ['label'=>'Pdf Download','link'=>'student_files.php?_type=pdf'],
                ['label'=>'Video Download','link'=>'student_files.php?_type=video'],
                ['label'=>'Student Notifications','link'=>'student_messages.php'],
                ['label'=>'Logout','link'=>'student_logout.php'],
                ['label'=>'My Exam','link'=>'my-course.php'],
            );
        } else {
            $newStudent = array(
                ['label'=>'Student Login','link'=>'student_login.php'],
            );
        }

        $menuArr['Student Zone'] = array_merge($menuArr['Student Zone'], $newStudent);

        foreach($menuArr as $key => $val){
            echo '<div x-data="{ open: false }" class="ml-0">';
            echo '<button @click="open = !open" class="w-full text-left block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">'.ucwords($key).'</button>';
            echo '<div x-show="open" x-transition x-cloak class="ml-4 mt-1 space-y-1">';
            foreach($val as $data){
                echo '<a href="'.$data['link'].'" class="block text-white bg-blue-900/40 hover:bg-blue-700 px-3 py-2 rounded-lg text-base">'.ucwords($data['label']).'</a>';
            }
            echo '</div></div>';
        }
        ?>

        <!-- STATIC LINKS -->
        <a href="course.php" class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">Courses</a>
        <a href="<?=BASE_URL?>contact_us.php" class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">Contact Query</a>

        <!-- MOBILE SPECIFIC LOGIN BUTTONS -->
        <div class="pt-4 border-t border-blue-600 space-y-2">
            <button class="w-full px-3 py-2 text-base font-medium text-white bg-secondary rounded-lg hover:bg-orange-700">Admin Login</button>
            <button class="w-full px-3 py-2 text-base font-medium text-white bg-primary rounded-lg hover:bg-blue-700">Center Login</button>
            <button class="w-full px-3 py-2 text-base font-medium text-white bg-accent rounded-lg hover:bg-emerald-600">Student Login</button>
        </div>

    </div>
</div>

            </div>
        </div>

    </nav>
    */?>
    <?php
    

    /*
        <!-- Mobile Menu (Hidden by default) -->
        <div class="sm:hidden" id="mobile-menu">
    <div class="px-2 pt-2 pb-3 space-y-1">

        <?php
        // -------------------------------------------
        // 1. TOP-LEVEL PAGES WITHOUT DROPDOWN
        // -------------------------------------------
        $pages = $con->query("SELECT * FROM his_page WHERE status = 1 ORDER BY id ASC");
        while($p = $pages->fetch_assoc())
        {
            if($p['id'] == 13) continue;

            $sub = $con->query("SELECT * FROM set_menu,menu 
                                WHERE set_menu.page_id = '".$p['id']."' 
                                AND menu.id = set_menu.menu_id");

            if(!$sub->num_rows)
            {
                if($p['default_page'] == 1){
                    echo '
                    <a href="/" 
                       class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
                       '.ucwords($p['page_name']).'
                    </a>';
                }else{
                    $link = is_null($p['link']) || $p['link'] == '' 
                            ? BASE_URL.'?page_id='.$p['id'] 
                            : $p['link'];

                    $redirect = $p['redirect'] ? 'target="_blank"' : '';

                    echo '
                    <a '.$redirect.' href="'.$link.'" 
                       class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
                       '.ucwords($p['page_name']).'
                    </a>';
                }
            }
        }


        // -------------------------------------------
        // 2. MENU TABLE DROPDOWNS
        // -------------------------------------------
        $menu = $con->query("SELECT * FROM menu");
        if($menu->num_rows){
            while($m = $menu->fetch_assoc())
            {
                echo '
                <div x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="w-full text-left block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
                        '.ucwords($m['name']).'
                    </button>

                    <div x-show="open" class="ml-4 space-y-1 mt-1">';

                        $l = $con->query("SELECT *,his_page.id as _id 
                                          FROM his_page,set_menu 
                                          WHERE set_menu.menu_id = '".$m['id']."' 
                                          AND his_page.id = set_menu.page_id");

                while($mm = $l->fetch_assoc())
                {
                    $link = is_null($mm['link']) || $mm['link'] == '' 
                            ? BASE_URL.'?page_id='.$mm['_id'] 
                            : $mm['link'];

                    $redirect = $mm['redirect'] ? 'target="_blank"' : '';

                    echo '
                        <a '.$redirect.' href="'.$link.'" 
                           class="block text-white bg-blue-900/40 hover:bg-blue-700 px-3 py-2 rounded-lg text-base">
                           '.ucwords($mm['page_name']).'
                        </a>';
                }

                echo '
                    </div>
                </div>';
            }
        }


        // -------------------------------------------
        // 3. CUSTOM MENUS (FRANCHISE, STUDENT ZONE, ETC)
        // -------------------------------------------
        $menuArr = array(
            'Franchise' => array(
                ['label'=>'Get Franchise','link'=>'/?page_id=38'],
                ['label'=>'Apply For Franchise','link'=>'franchisee_form.php'],
                ['label'=>'Franchise Verfication','link'=>'franchise_verify.php'],
                ['label'=>'Study Center List','link'=>'list_center.php'],
                ['label'=>'Center Login','link'=>'center_login.php'],
            ),

            'Student Zone' => array(
                ['label'=>'Registration Process','link'=>'/?page_id=39'],
                ['label'=>'Online Admission','link'=>'student_form.php'],
                ['label'=>'Enrollment Verification','link'=>'enrollment_verification.php'],
                ['label'=>'Examination Process','link'=>'/?page_id=40'],
                ['label'=>'Admit Card','link'=>'get_admit_card.php'],
                ['label'=>'Certificate Verification','link'=>'get_certificate.php'],
                ['label'=>'Winner Certificate','link'=>'get_winner_certificate.php'],
            ),
        );

        if(isset($_SESSION['student'])){
            $newStudent = array(
                ['label'=>'Pdf Download','link'=>'student_files.php?_type=pdf'],
                ['label'=>'Video Download','link'=>'student_files.php?_type=video'],
                ['label'=>'Student Notifications','link'=>'student_messages.php'],
                ['label'=>'Logout','link'=>'student_logout.php'],
                ['label'=>'My Exam','link'=>'my-course.php'],
            );
        } else {
            $newStudent = array(
                ['label'=>'Student Login','link'=>'student_login.php'],
            );
        }

        $menuArr['Student Zone'] = array_merge($menuArr['Student Zone'], $newStudent);

        foreach($menuArr as $key => $val){
            echo '
            <div x-data="{ open: false }">
                <button @click="open = !open" 
                        class="w-full text-left block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
                    '.ucwords($key).'
                </button>

                <div x-show="open" class="ml-4 mt-1 space-y-1">';

                foreach($val as $data){
                    echo '
                    <a href="'.$data['link'].'" 
                       class="block text-white bg-blue-900/40 hover:bg-blue-700 px-3 py-2 rounded-lg text-base">
                       '.ucwords($data['label']).'
                    </a>';
                }

            echo '
                </div>
            </div>';
        }
        ?>

        <!-- STATIC LINKS -->
        <a href="course.php"
           class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
           Courses
        </a>

        <a href="<?=BASE_URL?>contact_us.php"
           class="block text-white hover:bg-blue-600 px-3 py-2 rounded-lg text-base">
           Contact Query
        </a>


        <!-- MOBILE SPECIFIC LOGIN BUTTONS -->
        <div class="pt-4 border-t border-blue-600 space-y-2">
            <button class="w-full px-3 py-2 text-base font-medium text-white bg-secondary rounded-lg hover:bg-orange-700">
                Admin Login
            </button>
            <button class="w-full px-3 py-2 text-base font-medium text-white bg-primary rounded-lg hover:bg-blue-700">
                Center Login
            </button>
            <button class="w-full px-3 py-2 text-base font-medium text-white bg-accent rounded-lg hover:bg-emerald-600">
                Student Login
            </button>
        </div>

    </div>
</div>
*/?>