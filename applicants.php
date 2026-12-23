<?php
require_once 'connect.php';

$keyword   = trim($_GET['keyword'] ?? '');
$search_by = $_GET['search_by'] ?? 'std_fullname';
$status    = $_GET['status'] ?? '';

$allowed = ['citizen_id', 'std_fullname', 'std_level', 'std_major'];
if (!in_array($search_by, $allowed, true)) {
    $search_by = 'std_fullname';
}

$sql = "SELECT * FROM student WHERE std_fullname IS NOT NULL AND TRIM(std_fullname) <> ''";

if ($keyword !== '') {
    $sql .= " AND $search_by LIKE ? ORDER BY std_date DESC, id DESC";
    $stmt = $conn->prepare($sql);
    $like = "%{$keyword}%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $students = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $sql .= " ORDER BY std_date DESC, id DESC";
    $result = $conn->query($sql);
    $students = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อผู้สมัครเรียนล่าสุด</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <main class="container">
        <?php if ($status === 'updated'): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>อัปเดตข้อมูลผู้สมัครเรียบร้อยแล้ว</span>
            </div>
        <?php elseif ($status === 'deleted'): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-trash-can"></i>
                <span>ลบข้อมูลผู้สมัครเรียบร้อยแล้ว</span>
            </div>
        <?php endif; ?>

        <div class="toolbar-card">
            <div class="toolbar-title">
                <h2><i class="fa-solid fa-address-book"></i> รายชื่อผู้สมัครเรียนล่าสุด</h2>
                <span class="badge-count">ทั้งหมด <?php echo count($students); ?> รายการ</span>
            </div>

            <div class="toolbar-actions">
                <form class="search-form" method="GET" action="applicants.php">
                    <label for="search_by">ค้นหาด้วย</label>
                    <select id="search_by" name="search_by" class="form-control">
                        <option value="std_fullname" <?php echo $search_by === 'std_fullname' ? 'selected' : ''; ?>>ชื่อ-นามสกุล</option>
                        <option value="citizen_id" <?php echo $search_by === 'citizen_id' ? 'selected' : ''; ?>>เลขประจำตัวประชาชน</option>
                        <option value="std_level" <?php echo $search_by === 'std_level' ? 'selected' : ''; ?>>ระดับชั้น</option>
                        <option value="std_major" <?php echo $search_by === 'std_major' ? 'selected' : ''; ?>>สาขาวิชา</option>
                    </select>

                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="พิมพ์คำค้นหา..."
                        value="<?php echo h($keyword); ?>"
                    >

                    <button class="btn-search" type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
                    </button>

                    <?php if ($keyword !== ''): ?>
                        <a href="applicants.php" class="btn-reset">ล้างค่า</a>
                    <?php endif; ?>
                </form>

                <a href="register.php" class="btn-add">
                    <i class="fa-solid fa-plus"></i> เพิ่มผู้สมัครใหม่
                </a>
            </div>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>เลขประจำตัวประชาชน</th>
                        <th>คำนำหน้า</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>ระดับชั้น</th>
                        <th>สาขาวิชา</th>
                        <th>วันที่สมัคร</th>
                        <th style="text-align:center;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $row): ?>
                            <tr>
                                <td class="mono"><?php echo h($row['citizen_id']); ?></td>
                                <td><?php echo h($row['std_title']); ?></td>
                                <td class="fw-500"><?php echo h($row['std_fullname']); ?></td>
                                <td>
                                    <span class="level-badge <?php echo $row['std_level'] === 'ปวส.' ? 'level-vs' : 'level-vc'; ?>">
                                        <?php echo h($row['std_level']); ?>
                                    </span>
                                </td>
                                <td><?php echo h($row['std_major']); ?></td>
                                <td class="date-cell"><?php echo h($row['std_date']); ?></td>
                                <td class="action-cell">
                                    <a href="edit.php?id=<?php echo (int)$row['id']; ?>" class="btn-edit">
                                        <i class="fa-solid fa-pen-to-square"></i> แก้ไข
                                    </a>
                                    <a href="delete.php?id=<?php echo (int)$row['id']; ?>"
                                       class="btn-delete"
                                       onclick="return confirm('ยืนยันการลบข้อมูลของ <?php echo h($row['std_fullname']); ?> หรือไม่?')">
                                        <i class="fa-solid fa-trash"></i> ลบ
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-row">
                                <i class="fa-regular fa-folder-open"></i> ไม่พบข้อมูลผู้สมัคร
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="site-footer">
        <p><i class="fa-solid fa-snowflake"></i> © 2026 ระบบรับสมัครนักเรียนออนไลน์ | วิทยาลัยอาชีวศึกษาสิงห์บุรี</p>
    </footer>

</body>
</html>
<?php $conn->close(); ?>