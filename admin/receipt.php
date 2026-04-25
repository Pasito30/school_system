<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if (!isset($_GET['id'])) {
    die("Invalid receipt request.");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
SELECT 
    fs.receipt_no,
    fs.amount,
    fs.payment_for,
    fs.payment_date,
    s.full_name,
    s.parent_name,
    s.parent_phone,
    c.class_name
FROM finance_students fs
JOIN students s ON s.id = fs.student_id
LEFT JOIN classes c ON c.id = s.class_id
WHERE fs.id = ?
");

$stmt->bind_param("i",$id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>

<style>

/* GLOBAL */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#eee;
}

/* A7 RECEIPT */
.receipt{
    width:74mm;
    height:105mm;
    margin:10px auto;
    background:#fff;
    padding:8px;
    border:2px solid #d4af37;
    position:relative;
    overflow:hidden;
}

/* WATERMARK */
.receipt::before{
    content:"";
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:80%;
    height:80%;
    background:url('../uploads/logo/logo.png') no-repeat center;
    background-size:contain;
    opacity:0.05;
}

/* HEADER */
.header{
    text-align:center;
    border-bottom:2px solid #d4af37;
    padding-bottom:5px;
}

.logo{
    height:30px;
}

.school{
    font-size:11px;
    font-weight:bold;
}

.motto{
    font-size:9px;
    color:#777;
}

/* TITLE */
.title{
    text-align:center;
    font-size:11px;
    font-weight:bold;
    margin:5px 0;
    letter-spacing:1px;
}

/* INFO */
.info{
    font-size:10px;
}

.row{
    display:flex;
    justify-content:space-between;
    border-bottom:1px dashed #ccc;
    padding:2px 0;
}

.label{
    font-weight:600;
}

/* AMOUNT */
.amount{
    margin-top:5px;
    background:#d4af37;
    color:#000;
    text-align:center;
    font-weight:bold;
    padding:5px;
    border-radius:4px;
    font-size:12px;
}

/* SIGNATURE SECTION */
.signature-section{
    margin-top:50px;
    display:flex;
    justify-content:space-between;
    font-size:9px;
}

.sign-box{
    width:45%;
    text-align:center;
}

.sign-line{
    margin-top:15px;
    border-top:1px solid #000;
    padding-top:2px;
}

/* FOOTER */
.footer{
    text-align:center;
    font-size:8px;
    margin-top:5px;
    color:#555;
}

/* PRINT */
@media print{

    @page{
        size:A7;
        margin:5mm;
    }

    body{
        background:#fff;
    }

    .print-btn{
        display:none;
    }

    .receipt{
        margin:0;
        border:1px solid #000;
    }
}

/* BUTTON */
.print-btn{
    text-align:center;
    margin:15px;
}

.print-btn button{
    padding:10px 20px;
    background:#28a745;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

</style>
</head>

<body>

<div class="print-btn">
<button onclick="window.print()">🖨️ Print Receipt</button>
</div>

<div class="receipt">

<!-- HEADER -->
<div class="header">
    <img src="../uploads/logo/logo.png" class="logo">
    <div class="school">LIGHT OF RUBAVU</div>
    <div class="motto">Excellence & Discipline</div>
</div>

<div class="title">OFFICIAL RECEIPT</div>

<!-- INFO -->
<div class="info">

<div class="row">
    <span class="label">No:</span>
    <span><?= $r['receipt_no'] ?></span>
</div>

<div class="row">
    <span class="label">Date:</span>
    <span><?= $r['payment_date'] ?></span>
</div>

<div class="row">
    <span class="label">Student:</span>
    <span><?= $r['full_name'] ?></span>
</div>

<div class="row">
    <span class="label">Class:</span>
    <span><?= $r['class_name'] ?></span>
</div>

<div class="row">
    <span class="label">Parent:</span>
    <span><?= $r['parent_name'] ?></span>
</div>

<div class="row">
    <span class="label">For:</span>
    <span><?= $r['payment_for'] ?></span>
</div>

</div>

<!-- AMOUNT -->
<div class="amount">
FRW <?= number_format($r['amount']) ?>
</div>

<!-- SIGNATURES -->
<div class="signature-section">

    <div class="sign-box">
        <div class="sign-line">Bursar Signature</div>
    </div>

    <div class="sign-box">
        <div class="sign-line">Parent Signature</div>
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
Thank you for your payment<br>
</div>

</div>

</body>
</html>