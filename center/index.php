<?
require_once 'includes/header.php';
// print_r($_SESSION['center']['id']);
$get = $con->query("SELECT * FROM centers where id = '".$_SESSION['center']['id']."'")->fetch_assoc();
$s = $con->query("SELECT * FROM states where id = '".$get['state_id']."'")->fetch_assoc();
$c = $con->query("SELECT * FROM city where id = '".$get['city_id']."'")->fetch_assoc();
$t = $con->query("SELECT * FROM franchisee_transections where id = '".$get['transection_id']."'")->fetch_assoc();

$result = $con->query("SELECT count(*) as total_students FROM students WHERE center_id = '".$_SESSION['center']['id']."'");
$row = $result->fetch_assoc();
$totalStudents = $row['total_students'];

if(($_POST['status'] ?? '') == 'addFund'){
    
    $data =[
        'type' => 'Add Fund (Center)',
        'name' => $get['institute_name'],
        'phone' => $get['contact_number'],
        'email' =>$get['email_id'],
        'custom_id' => $get['id'],
        'amount' => $_POST['amount'],
    ];
    $link = BASE_URL.'instamojo/pay.php?'.http_build_query($data);
    echo "<script>window.location.href='$link'</script>";
}
?>

<style>
    .notification-container {
    width: 100%;
    overflow: hidden;
    /*border: 1px solid black;*/
    height: 45px;
    font-size: 2em;
    background-color: #fffcfa;
    color: #8f2c2c;
    box-shadow:5px solid black;
    margin-bottom:30px;
}
a:hover {
  color: red;
}

.notification-container : hover{
    color:red;
}

.notification {
    display: inline-block;
    white-space: nowrap;
    margin-right: 20px; /* Adjust the spacing between notifications */
    animation: scrollLeft 30s linear infinite;
    width:100%;
    height:auto;/* Adjust the animation duration as needed */
}
 
@keyframes scrollLeft {
    0% {
        transform: translateX(100%); /* Start offscreen to the right */
    }
    100% {
        transform: translateX(-100%); /* Scroll to the left */
    }
}

</style>

<div class="row">
    <div class="col-12">
        <?php 
            error_reporting(E_ALL); ini_set('display_errors', 1);
            $center = new Center($con);
            $loggedInCenter = $center->getLoggedInCenter();

            if ($loggedInCenter):
                $centerDetails = $loggedInCenter->data;
                $cityName = $loggedInCenter->getCityName();
                $stateName = $loggedInCenter->getStateName();
        ?>
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">Center Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-7">
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">Name:</div>
                            <div class="col-sm-8 text-muted"><?= htmlspecialchars($centerDetails['name']) ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">Institute Name:</div>
                            <div class="col-sm-8 text-muted"><?= htmlspecialchars($centerDetails['institute_name']) ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">Date of Birth:</div>
                            <div class="col-sm-8 text-muted"><?= htmlspecialchars($centerDetails['dob']) ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">Contact Number:</div>
                            <div class="col-sm-8 text-muted"><?= htmlspecialchars($centerDetails['contact_number']) ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">Email:</div>
                            <div class="col-sm-8 text-muted"><?= htmlspecialchars($centerDetails['email_id']) ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">Address:</div>
                            <div class="col-sm-8 text-muted">
                                <?= htmlspecialchars($centerDetails['center_full_address']) ?>, <?= htmlspecialchars($centerDetails['pincode']) ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">City:</div>
                            <div class="col-sm-8 text-muted"><?= htmlspecialchars($cityName) ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark">State:</div>
                            <div class="col-sm-8 text-muted"><?= htmlspecialchars($stateName) ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-5 text-center">
                        <div class="img-thumbnail-wrapper border rounded p-2">
                            <img src="/uploads/centers/<?php echo $centerDetails['image']; ?>" 
                                 class="img-fluid rounded shadow-sm" 
                                 style="max-height: 300px; width: 100%; object-fit: cover;" 
                                 alt="Center Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-soft-warning border-warning" role="alert">
                <div class="d-flex">
                    <i class="feather-alert-triangle me-3"></i>
                    <div>Center details not found.</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>


<?php
include 'includes/footer.php';
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        let isHovered = false;
        const notificationContainer = $(".notification-container");
        const notifications = $(".notification");

        notificationContainer.mouseenter(function() {
            isHovered = true;
            pauseAnimation();
        });

        notificationContainer.mouseleave(function() {
            isHovered = false;
            resumeAnimation();
        });

        function pauseAnimation() {
            if (!isHovered) return;
            notifications.each(function() {
                $(this).css("animation-play-state", "paused");
            });
        }

        function resumeAnimation() {
            if (isHovered) return;
            notifications.each(function() {
                $(this).css("animation-play-state", "running");
            });
        }
    });
</script>
