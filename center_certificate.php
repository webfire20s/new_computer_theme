<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificate | <?=$center_number?></title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    /* Reset and Print Settings */
    html, body {
      margin: 0;
      padding: 0;
      background: #eee;
    }

    @page {
      size: 210mm 297mm; /* A4 Portrait */
      margin: 0;
    }

    @media print {
      body { background: none; }
      .no-print { display: none; }
      page {
        margin: 0;
        box-shadow: none;
      }
    }

    page {
      background: white;
      display: block;
      margin: 0 auto;
      width: 210mm;
      height: 297mm;
      position: relative;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .background-img {
      width: 100%;
      height: 100%;
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1;
    }

    /* Text Layer */
    .content-layer {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 2;
      font-family: 'Arial', sans-serif;
    }

    .field {
      position: absolute;
      font-weight: bold;
      color: #000;
      font-size: 16pt;
    }

    /* Mapping to your Certificate Image */
    
    /* M/S Line (Center Name) */
    .ms-name {
    top: 36.5%;
    width: 100%;
    font-style: italic;
    text-align: center;
    font-size:16px;
    font-weight:bold;
    }

    /* Mr./Mrs Line (Student Name) */
    .person-name {
      top: 34rem;
    left: 68%;
    transform: translateX(-10%);
    width: 40%;
    font-weight: 100;
    }

    /* Red Box Section (White text usually looks better here) */
    .auth-box-text {
      right: 14%;
      color: white;
      font-size: 14pt;
      text-transform: uppercase;
    }
    
    .auth-no {
    top: 52.6%;
}
    .branch-code {     top: 56.1%; }
    .valid-upto { top: 59.5%; }

    /* Bottom Section */
    .issue-date {
    top: 76.5%;
    left: 23%;
    font-size: 12pt;
}

    .serial-no {
    top: 89.2%;
    left: 28%;
    font-size: 12pt;
}

    .qr-code {
    position: absolute;
    top: 65.5%;
    left: 15.5%;
    width: 103px;
    height: 106px;
}
.barcode {
    position: absolute;
    top: 93%;
    left: 80.5%;
    transform: translateX(-50%);
    width: 9.5rem;
    height: 2rem;
    z-index: 5;
}
.ms-address{
        top: 27.2rem;
    width: 100%;
    text-align: center;
    font-size: 13px;
}
  </style>
</head>
<?php 
$authorization_no = $a['authorization_no'];
$serial_number = $a['sr_no'];
?>
<body onload="window.print();">

  <page size="A4">
    <img src="<?=$bg?>" class="background-img" alt="Background">

    <div class="content-layer">
      <div class="field ms-name"><?=$center_name?></div>
      <div class="field ms-address"><?=$center_add?></div>
      
      <div class="field person-name"><?=$name?></div>

      <div class="field auth-box-text auth-no"><?=$authorization_no?></div>
      <div class="field auth-box-text branch-code"><?=$center_number?>1</div>
      <div class="field auth-box-text valid-upto"><?=$valid?></div>

      <div class="field issue-date"><?=date('d-m-Y')?></div>
      <div class="field serial-no"><?=$serial_number?>12</div>

      <?php
        if (class_exists('QRcode')) {
            $data = "Auth: $authorization_no | Center: $center_number";
            $qrCodeURL = 'https://qr.sitejeannie.com/?cht=qr&data=' . $data . '&chs=160x160&chld=L|0';
            
            // ob_start();
            // QRcode::png($data, null, QR_ECLEVEL_L, 4);
            // $image_data = ob_get_contents();
            // ob_end_clean();
            echo '<img src="'.$qrCodeURL.'" class="qr-code">';
        }
      ?>
      <?php
// We will use the Authorization No or Center Number for the barcode
// CODE128 is the standard for alphanumeric barcodes
$barcode_data = $center_number; 
$barcode_url = "https://bwipjs-api.metafloor.com/?bcid=code128&text=" . urlencode($barcode_data) . "&scale=3&rotate=N&includetext";
?>

<img src="<?= $barcode_url ?>" alt="Barcode" class="barcode">
    </div>
  </page>

</body>
</html>