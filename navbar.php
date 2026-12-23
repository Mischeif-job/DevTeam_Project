<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="site-header">
    <div class="header-inner">
        <div class="brand-badge">
            <i class="fa-solid fa-snowflake"></i> IT ADMISSION SYSTEM
        </div>
        <h1>ระบบรับสมัครนักเรียนออนไลน์</h1>
        <p>วิทยาลัยอาชีวศึกษาสิงห์บุรี • สาขาวิชาเทคโนโลยีสารสนเทศ</p>
        <div class="status-badge">
            <span class="status-dot"></span>
            เปิดรับสมัครนักศึกษาใหม่ ประจำปีการศึกษา 2569
        </div>
    </div>
</header>

<nav class="main-nav">
    <a href="index.html" class="<?php echo $current_page === 'index.html' ? 'active' : ''; ?>">
        <i class="fa-solid fa-house"></i> หน้าหลัก
    </a>
    <a href="register.php" class="<?php echo $current_page === 'register.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-user-plus"></i> สมัครเรียน
    </a>
    <a href="applicants.php" class="<?php echo ($current_page === 'applicants.php' || $current_page === 'edit.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-users"></i> รายชื่อผู้สมัคร
    </a>
    <a href="dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-chart-pie"></i> สรุปผล
    </a>
</nav>