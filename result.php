<?php 

$semester = $con->query("SELECT * FROM semesters WHERE id = ".$__R['semester_id'])->fetch_assoc();
$semester_name = $semester['semester_name'];
$final_grade = $__R['grade'];
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
        integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Marksheet | [<?= $enroll_no ?>]</title>
    <style>
        body {
            background: rgb(204, 204, 204);
        }

        page {
            background: white;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5cm;
            /*box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);*/
        }

        page[size="A4"] {
            width: 21cm;
            height: 29.7cm;
        }

        page[size="A4"][layout="landscape"] {
            width: 29.7cm;
            height: 21cm;
        }

        page[size="A3"] {
            width: 29.7cm;
            height: 42cm;
        }

        page[size="A3"][layout="landscape"] {
            width: 42cm;
            height: 29.7cm;
        }

        page[size="A5"] {
            width: 14.8cm;
            height: 21cm;
        }

        page[size="A5"][layout="landscape"] {
            width: 21cm;
            height: 14.8cm;
        }

        @media print {
            body,
            page {
                margin: 0;
                box-shadow: 0;
            }
        }
    </style>
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            width: 100%;
            height: auto;
            /*overflow:hidden;*/
            /*background-color:#c4a1a2;*/
            font-family: emoji;
        }

        .content-wrapper {
            text-align: center;
        }

        .content-wrapper img {
            width: 100%;
        }

        .text-wrapper {
            width: 96%;
                position: relative;
               margin-top: 0%;
        }

        .text-wraper h2 {
            text-align: center;
            color: #ffffff;
            font-size: 10vw;
        }

        h4 {
            text-align: left;
        }

        #myPhoto {
                width: 99px;
                height: 137px;
                margin-top: 10%;
                margin-right: -66.4%;
        }

        .content {
            margin-top: -35.5%;
            margin-left: 21%;
            text-align: left;
        }

        #sl {
            text-align: right;
            margin-right: 3%;
        }

        .box {
            margin-top: -1%;
        }

        tr td {
            /*text-align:center;*/
        }

        .content h5 {
            margin-top: -8px;
        }

        #marsk tr td {
            font-size: 1.4rem;
            font-weight: bold;
        }

        #ttl tr td {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .content * {
            color: black;
        }

        .courseName {
            font-size: 11px;
        }

        .mainRow th,
        .mainRow td {
            padding: 3px;
        }
        p{
            position:absolute;
        }
        .text-wrapper>div,.text-wrapper>img,.text-wrapper>h1,.text-wrapper>h2,.text-wrapper>h3,.text-wrapper>h4,.text-wrapper>p{
            position:absolute;
        }
        .photo{
            width: 107.7px !important;
            height: 145px;
            top: -48.5rem;
            left: 30.2rem;
        }
        .serial{
           left: 21rem;
            top: -49.5rem;
        }
        .enroll{
           left: 21rem;
            top: -48.1rem;
        }
        .name{
           left: 21rem;
            top: -46.8rem;
        }
        .dob{
           left: 21rem;
            top: -45.5rem;
        }
        .father{
           left: 21rem;
            top: -44rem;
        }
        .mother{
           left: 21rem;
            top: -42.6rem;
        }
        .sex{
           left: 21rem;
            top: -41.2rem;
        }
        .session{
           left: 21rem;
            top: -40rem;
        }
        .semester{
            top: -32rem;
            left: 30rem;
        }
        .course{
           left: 21rem;
            top: -38rem;
        }
        .duration{
           left: 21rem;
            top: -36.5rem
        }
        .center_name{
               left: 21rem;
    top: -35.2rem;
    width: 16.4rem;
    text-align: left;
        }
        .qr_code{
            height: 5.9rem;
            width: 6rem !important;
            top: -46.8rem;
            right: 3.4rem;
        }
        .percentage{
                left: 42.6rem;
    top: -16.56rem;
        }
        .grade{
            left: 38.4rem;
            top: -14.56rem;
        }
        .issue_date{
                left: 27.6rem;
    top: -16.3rem;
        }
        .marks_table{
            position: absolute;
            top: -28.3rem;
            left: 5.4rem;
            width: 38.8rem;
        }
        .hidden{
            display:none;
        }
        .subject{
            width: 19.5rem;
            text-align: left;
            font-size: 10px;
            height: 1.3rem;
        }
        .theory_max{
            width:2.5rem !important;
        }
        .practical_max{
            width:3.6rem !important;
        }
        .theory_min{
            width:2.7rem !important;
        }
        .practical_min{
            width: 3.7rem !important;
        }
        .theory{
            width:1.9rem !important;
        }
        .practical{
            width:1.8rem !important;
        }
        .obtained_marks{
            width:3rem !important;
        }
        .roll_no{
            top: -51.4rem;
            left: 36rem;
        }
    </style>
</head>
<!--<body onload="window.print();">-->
<body style="font-family:math;font-size:small;">
    <page size="A4" id="printableArea">
        <div class="content-wrapper">
            <img src="<?= $bg ?>">
            <div class="text-wrapper">
                <!--<p style="margin-left: 42rem;text-align: left;margin-top: 6px;font-weight: bold;">< ?= $result_id ?></p>-->
                <p class="roll_no"><?php echo $roll_no; ?></p>
                <img src="<?= $photo ?>" class="photo">
                 <p class="serial"><?=$serial_no?></p>
                 <p class="enroll"><?=$enroll_no?></p>
                 <p class="name"><?=$name?></p>
                 <p class="dob"><?=$dob?></p>
                 <p class="father"><?=$father?></p>
                 <p class="mother"><?=$mother?></p>
                 <p class="sex"><?=$sex?></p>
                 <p class="session"><?=$session?></p>
                 <p class="semester"><?=$semester_name?></p>
                 <p class="course"><?=$course_name?></p>
                 <p class="duration"><?=$duration?></p>
                 <p class="center_name"><?=$center_name?></p>

                        
                       
                        
                        <?php
$subjectMarks = []; // Create an array to store subject-wise marks
$totalObtainMarks = 0;
$totalMaxMarks = 0;
$totalPracticalMaxMarks = 0;
$totalTheoryMaxMarks = 0;
$totalPracticalMinMarks = 0;
$totalTheoryMinMarks = 0;
$theoryObtained = 0;
$practicalObtained=0;
$marks = $con->query("SELECT * FROM marks_table WHERE result_id = '".$__R['id']."'");

if ($marks->num_rows > 0) {
    while ($m = $marks->fetch_assoc()) {
        $sub = $con->query("SELECT * FROM subjects WHERE id = '".$m['subject_id']."'")->fetch_assoc();
        $marksCol = $m['marks'];
        $marksArr = array_map('trim', explode(',', $marksCol));

$theory    = isset($marksArr[0]) ? (int)$marksArr[0] : 0;
$practical = isset($marksArr[1]) ? (int)$marksArr[1] : 0;
$grade     = isset($marksArr[2]) ? $marksArr[2] : '';

$total = $theory + $practical;



        // Check if the subject already exists in the array
        if (!isset($subjectMarks[$sub['subject_name']])) {
            $subjectMarks[$sub['subject_name']] = [
                'theory_max' => $sub['theory_max'],
                'practical_max' => $sub['practical_max'],
                'max_marks' => $sub['max_marks'],
                'practical_min' => $sub['practical_min'],
                'theory_min' => $sub['theory_min'],
                'min_marks' => $sub['min_marks'],
                'obtain_marks' => $total, // Initialize obtain marks for the subject
            ];
        }
        
        
        // Add the marks obtained to the total for that subject
        $subjectMarks[$sub['subject_name']]['obtain_marks'] += $total;
        $subjectMarks[$sub['subject_name']]['theory'] += $theory;
        $subjectMarks[$sub['subject_name']]['practical'] += $practical;

        // Update total obtain marks and total max marks
        $theoryObtained += $theory;
        $practicalObtained += $practical;
        $totalObtainMarks += $total;
        $totalMaxMarks += $sub['max_marks'];
        $totalTheoryMaxMarks += $sub['theory_max'];
        $totalPracticalMaxMarks += $sub['practical_max'];
        $totalTheoryMinMarks += $sub['theory_min'];
        $totalPracticalMinMarks += $sub['practical_min'];
    }
    

    // Display the aggregated subject-wise marks
    // <thead>
    //             <tr>
    //                 <th>Subject Name</th>
    //                 <th>Max Marks</th>
    //                 <th>Min Marks</th>
    //                 <th>Obtain Marks</th>
    //             </tr>
    //         </thead>
    echo '<table class="marks_table" >
            
            <tbody>';
    $i=1;
    foreach ($subjectMarks as $subject => $marks) {
        $i++;
        $hidden = $i > 6 ? 'hidden' : '';
        echo '
            <tr class="'.$hidden.'">
                <th class="subject">'.ucwords($subject).'</th>
                <th class="theory_max">'.$marks['theory_max'].'</th>
                <th class="practical_max">'.$marks['practical_max'].'</th>
                <th class="theory_min">'.$marks['theory_min'].'</th>
                <th class="practical_min">'.$marks['practical_min'].'</th>
                <th class="theory">'.$marks['theory'].'</th>
                <th class="practical">'.$marks['practical'].'</th>
                <th class="obtained_marks">'.$marks['obtain_marks'].'</th>
            </tr>
        ';
    }

    // Display total marks and percentage
    echo '
            <tr>
                <th></th>
                <th>'.$totalTheoryMaxMarks.'</th>
                <th>'.$totalPracticalMaxMarks.'</th>
                <th>'.$totalTheoryMinMarks.'</th>
                <th>'.$totalPracticalMinMarks.'</th>
                <th>'.$theoryObtained.'</th>
                <th>'.$practicalObtained.'</th>
                <th>'.$totalObtainMarks.'</th>
            </tr>
            
        </tbody>
    </table>';
}
$percentage = $totalObtainMarks / $totalMaxMarks * 100;
?>

<p class="percentage"><?=$percentage?>%</p>
<p class="grade"><?=$final_grade?></p>
<p class="issue_date"><?=$__R['issue_date'];?></p>



							
								<!--< ?-->
								<!--	$marks = $con->query("SELECT * FROM marks_table where result_id = '".$__R['id']."'");-->
								<!--	$rows = $marks->num_rows+1;-->
								<!--	$i=1;-->
								<!--	$ttl=0;-->
								<!--	while($mm = $marks->fetch_assoc())-->
								<!--	{-->
								<!--		$sub = $con->query("SELECT * FROM subjects where id = '".$mm['subject_id']."'")->fetch_assoc();-->
								<!--		echo '-->
								<!--				<tr style="width:100% !important" class="mainRow">-->
								<!--					<th>'.ucwords($sub['subject_name']).'</th>-->
								<!--					<th>'.$sub['max_marks'].'</th>-->
								<!--					<td>'.$sub['min_marks'].'</td>-->
								<!--					<td>'.$mm['marks'].'</td>';-->
								<!--					if($i==1){-->
								<!--						echo '<td rowspan="'.$rows.'"><b>'.ucwords($__R['result']).'</b></td>-->
								<!--						<td rowspan="'.$rows.'"><b>'.ucwords($__R['grade']).'</b></td>';-->
													    
								<!--					}-->
								<!--				echo '</tr>-->
								<!--		';-->
								<!--		$ttl+=$mm['marks'];-->
								<!--		$i++;-->
								<!--	}-->
								<!--	echo '<tr><th>Total</th><td></td><td></td><td><b>'.$ttl.'</b></td></tr>';-->
								<!--?>-->
						
                        
                        <!--<table class="table table-bordered"-->
                        <!--    style="margin-left: -7.2rem;margin-top:4.5rem;width: 43.6rem;border-color: #735f5f;">-->
                        <!--    < ?php-->
                        <!--    $marks = $con->query("SELECT * FROM marks_table where result_id = '".$__R['id']."'");-->
                        <!--    $rows = $marks->num_rows + 1;-->
                        <!--    $i = 1;-->
                        <!--    $ttl = 0;-->
                        <!--    while ($mm = $marks->fetch_assoc()) {-->
                        <!--        $sub = $con->query("SELECT * FROM subjects where id = '".$mm['subject_id']."'")->fetch_assoc();-->
                        <!--         $ms = explode(',', $mm['marks']);-->
                        <!--        $ms = [$sub['max_marks'],$sub['min_marks']];-->
                        <!--        echo '-->
                        <!--            <tr style="width:100% !important" class="mainRow">-->
                        <!--                <th style="width: 45px;">' . $i . '</th>-->
                        <!--                <td style="width: 20.6rem;" class="courseName">' . ucwords($sub['subject_name']) . '</td>-->
                        <!--                <th style="width: 3.6rem;">60</th>-->
                        <!--                <td style="width: 3rem;">' . $ms[0] . '</td>-->
                        <!--                <th style="width: 3.5rem" >40</th>-->
                        <!--                <td style="width: 3rem;">' . $ms[1] . '</td>-->
                        <!--                <td style="width: 4rem;">' . ($ms[0] + $ms[1]) . '</td>-->
                        <!--                <td>' . (isset($ms[2]) ? $ms[2] : '') . '</td>-->
                        <!--            </tr>-->
                        <!--        ';-->
                        <!--        $ttl += $ms[0] + $ms[1];-->
                        <!--        $i++;-->
                        <!--    }-->
                        <!--    echo '<tr><th colspan="6">Total</th><td colspan="2"><b>' . $ttl . '</b></td></tr>';-->
                        <!--    ?>-->
                        <!--</table>-->
                        
                        
                    <!--</div>-->
                    <?php
                        $qrData = urlencode("Enrollment No: " . $enroll_no ."\nName: " . $name . "\nFather's Name: " . $father . "\nMother's Name: " . $mother . "\nDate of Birth: " . $dob);
                        
                        $qrCodeURL = 'https://qr.sitejeannie.com/?cht=qr&data=' . $qrData . '&chs=160x160&chld=L|0';
                        
                        echo '<img src="' . $qrCodeURL . '"  class="qr_code img-thumbnail img-responsive" />';
                    ?>
                <!--</div>-->
            </div>
        </div>
    </page>

    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>
</body>

</html>
