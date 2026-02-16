<?php
if (function_exists('opcache_reset')) {
    opcache_reset();
}
if (function_exists('apcu_clear_cache')) {
    apcu_clear_cache();
}


require_once dirname(dirname(__DIR__)) . '/vendor/autoload.php';
use Dotenv\Dotenv;

// Initialize dotenv
$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();

include 'phpqrcode/qrlib.php';
date_default_timezone_set('Asia/Kolkata');
if(session_status() == PHP_SESSION_NONE){
session_start();
}
// if(defined('THEME_PATH'))
// session_start();

function env($type,$default=''){
    if(isset($_ENV[$type])){
        return $_ENV[$type];
    }else{
        return $default;
    }
}

$config['environment'] = env('ENVIRONMENT','development');
    
switch ($config['environment']) {
    case 'production':
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(0);
        break;
    case 'development':
        ini_set('display_errors', -1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
        break;
}


// define('APPPATH', $_SERVER['DOCUMENT_ROOT']);
// define('BASE_URL', 'https://test.aimitbgf.in/');
// define('THEME_PATH', BASE_URL . 'theme/');
define('ENROLLMENT_NO','ASVI25');

define('APPPATH', env('APPPATH','C:\xampp\htdocs\TASK3'));
define('BASE_URL', env('BASE_URL','https://abhinabh.webfiredegitech.com/'));
define('THEME_PATH', BASE_URL . 'theme/');

$con = mysqli_connect(env('DB_HOST','localhost'), env('DB_USER','webfire'), 
env('DB_PASS',"k6vl4tD10hNxIqN"), env('DB_NAME',"rjdigitall_final"));



// This replaces the old require APPPATH . '/config/config.php';
$mainConfig = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php';
if (file_exists($mainConfig)) {
    require_once $mainConfig;
} else {
    // Fallback if the above fails to find the path
    require_once '../../config/config.php';
}

function wallet($user_id, $type = 'ttl', $user_type = 'center'){
    global $con;
    $cr = $con->query("SELECT SUM(amount) as cr FROM `tbl_wallet` WHERE user_id = '$user_id' and user_type = '$user_type' and type = 'cr'")->fetch_assoc()['cr'];
    $dr = $con->query("SELECT SUM(amount) as dr FROM `tbl_wallet` WHERE user_id = '$user_id' and user_type = '$user_type' and type = 'dr'")->fetch_assoc()['dr'];

    $cr = is_null($cr) ? 0 : $cr;
    $dr = is_null($dr) ? 0 : $dr;

    switch($type){
        case 'ttl':
            return ($cr - $dr);
        break;
        case 'cr':
            return $cr;
        break;
        case 'dr':
            return $dr;
        break;
    }
}
function student_last_id(){
    global $con;
    $data = $con->query("SELECT id FROM students ORDER BY id DESC LIMIT 1");
    return ENROLLMENT_NO.( $data->num_rows ? ($data->fetch_assoc()['id'] + 1) : 1);
    
}
function paymentConfig($key, $center_id = ''){
    global $con;
    $res = 0;

    // individual payment;
    $center_id = $center_id == '' ? $_SESSION['center']['id'] : $center_id;
    $center = $con->query("SELECT * FROM centers WHERE id = '$center_id'");
    if ($center->num_rows) {
        $center = $center->fetch_assoc();
        $res = isset($center[$key]) ? $center[$key] : 0;
        echo "Center Configuration Value: $res (Key: $key, Center ID: $center_id)<br>";
    }

    if (!$res) {
        // default payment 
        $get = $con->query("SELECT * FROM payment_system where id = 1");
        if ($get->num_rows) {
            $row = $get->fetch_assoc();
            $res = isset($row[$key]) ? $row[$key] : 0;
            echo "Default Configuration Value: $res (Key: $key)<br>";
        }
    }
    // end default payment

    return $res;
}

function getCenterAuthorizationNo(){
    global $con;

    $res = $con->query("
        SELECT authorization_no 
        FROM centers 
        ORDER BY id DESC 
        LIMIT 1
    ");

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();

        // Extract last 3 digits
        $lastSeq = (int) substr($row['authorization_no'], -3);
        $newSeq  = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newSeq = '001';
    }

    return 'UP25' . $newSeq;
}
function getCenterSrNo(){
    global $con;

    $res = $con->query("
        SELECT sr_no 
        FROM centers 
        ORDER BY id DESC 
        LIMIT 1
    ");

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();

        // Extract last 3 digits
        $lastSeq = (int) substr($row['sr_no'], -3);
        $newSeq  = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newSeq = '001';
    }

    return '100025' . $newSeq;
}



?>
