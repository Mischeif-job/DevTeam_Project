<?php
require_once 'connect.php';

// 1. จำนวนผู้สมัครทั้งหมด
$res_total   = $conn->query("SELECT COUNT(*) AS total FROM student WHERE std_fullname IS NOT NULL AND TRIM(std_fullname) <> ''");
$total_count = (int)($res_total->fetch_assoc()['total'] ?? 0);

// 2. จำนวนระดับ ปวช.
$res_vc   = $conn->query("SELECT COUNT(*) AS total_vc FROM student WHERE std_level = 'ปวช.' AND TRIM(std_fullname) <> ''");
$vc_count = (int)($res_vc->fetch_assoc()['total_vc'] ?? 0);

// 3. จำนวนระดับ ปวส.
$res_vs   = $conn->query("SELECT COUNT(*) AS total_vs FROM student WHERE std_level = 'ปวส.' AND TRIM(std_fullname) <> ''");
$vs_count = (int)($res_vs->fetch_assoc()['total_vs'] ?? 0);

// 4. วันที่อัปเดตล่าสุด
$res_date    = $conn->query("SELECT MAX(std_date) AS latest_date FROM student WHERE TRIM(std_fullname) <> ''");
$row_date    = $res_date->fetch_assoc();
$latest_date = !empty($row_date['latest_date'])
    ? date('d-m-Y H:i น.', strtotime($row_date['latest_date']))
    : 'ยังไม่มีข้อมูล';

// 5. สรุปจำนวนแยกตามสาขาวิชา
$res_majors = $conn->query("
    SELECT std_major, COUNT(*) AS cnt
    FROM student
    WHERE TRIM(std_fullname) <> '' AND std_major IS NOT NULL AND TRIM(std_major) <> ''
    GROUP BY std_major
    ORDER BY cnt DESC
");
$majors_stats = $res_majors ? $res_majors->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบสรุปสถิติการสมัครเรียน</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <main class="container">
        <div class="header-section">
            <h2><i class="fa-solid fa-chart-column"></i> ระบบสรุปสถิติการสมัครเรียน</h2>
            <span class="date-badge">
                <i class="fa-regular fa-clock"></i> ข้อมูลอัปเดตล่าสุด: <?php echo htmlspecialchars($latest_date, ENT_QUOTES, 'UTF-8'); ?>
            </span>
        </div>

        <div class="stats">
            <div class="stat-card card-total">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <h4>จำนวนผู้สมัครทั้งหมด</h4>
                <h1><?php echo $total_count; ?></h1>
                <p>คน</p>
            </div>

            <div class="stat-card card-vc">
                <div class="stat-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <h4>ระดับ ปวช.</h4>
                <h1><?php echo $vc_count; ?></h1>
                <p>คน</p>
            </div>

            <div class="stat-card card-vs">
                <div class="stat-icon"><i class="fa-solid fa-laptop-code"></i></div>
                <h4>ระดับ ปวส.</h4>
                <h1><?php echo $vs_count; ?></h1>
                <p>คน</p>
            </div>
        </div>

        <?php if (count($majors_stats) > 0): ?>
            <div class="major-summary-card">
                <h3><i class="fa-solid fa-microchip"></i> สถิติผู้สมัครแยกตามสาขาวิชา</h3>
                <div class="major-bars">
                    <?php foreach ($majors_stats as $m):
                        $percent = $total_count > 0 ? round(($m['cnt'] / $total_count) * 100) : 0;
                    ?>
                        <div class="major-bar-item">
                            <div class="major-bar-label">
                                <span><?php echo htmlspecialchars($m['std_major'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <strong><?php echo (int)$m['cnt']; ?> คน (<?php echo $percent; ?>%)</strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: <?php echo $percent; ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <a href="applicants.php" class="list-title">
            <span><i class="fa-solid fa-list-ul"></i> ดูรายชื่อผู้สมัครทั้งหมด</span>
            <span class="arrow">ดูทั้งหมด <i class="fa-solid fa-arrow-right"></i></span>
        </a>
    </main>

    <footer class="site-footer">
        <p><i class="fa-solid fa-snowflake"></i> © 2026 ระบบรับสมัครนักเรียนออนไลน์ | วิทยาลัยอาชีวศึกษาสิงห์บุรี</p>
    </footer>

</body>
</html>
<?php $conn->close(); ?>