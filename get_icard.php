<?php
error_reporting(E_ALL); ini_set("display_errors", -1);
require_once 'admin/includes/config.php';

if(isset($_SESSION['student']['id']) || isset($_GET['id'])){
    $id = empty($_SESSION['student']['id']) ? $_GET['id'] : $_SESSION['student']['id'];
    $login = $con->query("SELECT * FROM students where id = '".$id."'");
    
    if($login->num_rows) {
        $row = $login->fetch_assoc();
        $photo = 'uploads/students/'.$row['photo'];
        $name = strtoupper($row['name']);
        $father = strtoupper($row['father']);
        $dob = date('d-m-Y', strtotime($row['dob']));
        $mobile = $row['mobile'];
        $enrollment_no = $row['enrollment_no'];
        
        // Fetch Course
        $course_name = 'N/A';
        $course_short_name = 'N/A';
        $c = $con->query("SELECT course_name, short_name FROM courses where id = '".$row['course_id']."'");
        if($c->num_rows) {
            $center_row = $c->fetch_assoc();
            $course_name = $center_row['course_name'];
            $course_short_name = $center_row['short_name'];
        }

        // Fetch Center Details
        $institute = $con->query("SELECT * FROM centers where id = '".$row['center_id']."'")->fetch_assoc();
        $center_full_address = $institute['center_full_address'] ?? 'N/A';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>ID-Card | <?=$enrollment_no?></title>
    <style>
        body {
            background: #ccc;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Container for the page */
        .page-container {
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        /* The ID Card Container */
        .id-card {
            width: 54mm;
            height: 86mm;
            background-image: url('format/i_card.jpg'); /* Ensure path is correct */
            background-size: 100% 100%;
            position: relative;
            background-repeat: no-repeat;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            background-color: white;
        }

        /* Positioning the Student Photo */
        .student-photo {
            position: absolute;
            top: 22.4mm;
            left: 52%;
            transform: translateX(-50%);
            width: 22mm;
            height: 25mm;
            border: 1px solid #333;
            object-fit: cover;
        }
        /* Styling for all text labels */
        .info-container {
    position: absolute;
    top: 49mm;
    left: 22mm;
    width: 32mm;
    font-size: 7pt;
    color: #000;
    line-height: 3.3mm;
    font-weight: bold;
    text-align: left;
}

        .info-row {
            margin-bottom: 0.1mm;
            white-space: nowrap;
            overflow: hidden;
        }

        /* Center Address (Needs small font to fit) */
        .center-address {
    position: absolute;
    top: 69.5mm;
    left: 22mm;
    width: 32mm;
    font-size: 5.5pt;
    line-height: 7pt;
    color: #000;
    height: 6mm;
    overflow: hidden;
}

        /* Buttons and Print settings */
        .no-print {
            text-align: center;
            margin-top: 20px;
        }

        @media print {
            body { background: none; }
            .no-print { display: none; }
            .page-container { padding: 0; }
            .id-card { 
                box-shadow: none; 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" style="padding:10px 20px; cursor:pointer;">Print ID Card</button>
</div>

<div class="page-container" id="printableArea">
    <div class="id-card">
        <img src="<?=$photo?>" class="student-photo" alt="Photo">

        <div class="info-container">
            <div class="info-row"><?=$enrollment_no?></div>
            <div class="info-row"><?=$name?></div>
            <div class="info-row"><?=$father?></div>
            <div class="info-row"><?=$dob?></div>
            <div class="info-row"><?=$course_short_name?></div>
            <div class="info-row"><?=$mobile?></div>
        </div>

        <div class="center-address">
            <?=$center_full_address?>
        </div>
    </div>
</div>

</body>
</html>

<?php
    } else {
        echo 'Student details not found.';
    }
}
?>