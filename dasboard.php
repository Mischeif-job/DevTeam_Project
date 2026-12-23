<?php
require_once('connect.php');

// 1. นับจำนวนผู้สมัครทั้งหมด (ไม่นับแถวว่าง)
$sql_total = "SELECT COUNT(*) AS total FROM student WHERE std_fullname != ''";
$res_total = mysqli_query($conn, $sql_total);
$row_total = mysqli_fetch_assoc($res_total);
$total_count = $row_total['total'] ?? 0;

// 2. นับจำนวนระดับ ปวช.
$sql_vc = "SELECT COUNT(*) AS total_vc FROM student WHERE std_level = 'ปวช.' AND std_fullname != ''";
$res_vc = mysqli_query($conn, $sql_vc);
$row_vc = mysqli_fetch_assoc($res_vc);
$vc_count = $row_vc['total_vc'] ?? 0;

// 3. นับจำนวนระดับ ปวส.
$sql_vs = "SELECT COUNT(*) AS total_vs FROM student WHERE std_level = 'ปวส.' AND std_fullname != ''";
$res_vs = mysqli_query($conn, $sql_vs);
$row_vs = mysqli_fetch_assoc($res_vs);
$vs_count = $row_vs['total_vs'] ?? 0;

// 4. ดึงวันที่สมัครล่าสุด
$sql_date = "SELECT MAX(std_date) AS latest_date FROM student WHERE std_fullname != ''";
$res_date = mysqli_query($conn, $sql_date);
$row_date = mysqli_fetch_assoc($res_date);
$latest_date = $row_date['latest_date'] ? date('d-m-Y H:i น.', strtotime($row_date['latest_date'])) : 'ยังไม่มีข้อมูล';
?>
<!DOCTYPE html>
<html lang="th">
    <link rel="stylesheet" href="style.css">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบสรุปสถิติการสมัครเรียน</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
    <?php include("nabar.php"); ?>

    <div class="page-container">
        <div class="header-section">
            <h2>ระบบสรุปสถิติการสมัครเรียน</h2>
            <span class="date">ข้อมูลอัปเดตล่าสุด: <?php echo $latest_date; ?></span>
        </div>

        <div class="stats">
            <div class="stat-card card-total">
                <h4>จำนวนผู้สมัครทั้งหมด</h4>
                <h1><?php echo $total_count; ?></h1>
                <p>คน</p>
            </div>

            <div class="stat-card card-vc">
                <h4>ระดับ ปวช.</h4>
                <h1><?php echo $vc_count; ?></h1>
                <p>คน</p>
            </div>

            <div class="stat-card card-vs">
                <h4>ระดับ ปวส.</h4>
                <h1><?php echo $vs_count; ?></h1>
                <p>คน</p>
            </div>
        </div>
    </div>

    <a href="member.php" class="list-title">
        <span>รายชื่อผู้สมัคร</span>
        <span style="font-size: 15px; font-weight: 400;">ดูทั้งหมด →</span>
    </a>
</body>
</html>