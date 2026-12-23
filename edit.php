<?php
require_once 'connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: applicants.php");
    exit;
}

$message = "";
$msgType = "";

// อัปเดตข้อมูลเมื่อกดบันทึก
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $citizen_id   = preg_replace('/[^0-9]/', '', $_POST['citizen_id'] ?? '');
    $std_title    = trim($_POST['std_title'] ?? '');
    $std_fullname = trim($_POST['std_fullname'] ?? '');
    $std_level    = trim($_POST['std_level'] ?? '');
    $std_major    = trim($_POST['std_major'] ?? '');
    $std_date     = !empty($_POST['std_date'])
        ? date('Y-m-d H:i:s', strtotime($_POST['std_date']))
        : date('Y-m-d H:i:s');

    if (strlen($citizen_id) !== 13) {
        $message = "กรุณากรอกเลขประจำตัวประชาชนให้ครบ 13 หลัก";
        $msgType = "error";
    } elseif (empty($std_title) || empty($std_fullname) || empty($std_level) || empty($std_major)) {
        $message = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        $msgType = "error";
    } else {
        $stmt = $conn->prepare("
            UPDATE student
            SET citizen_id = ?, std_title = ?, std_fullname = ?, std_level = ?, std_major = ?, std_date = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssssssi", $citizen_id, $std_title, $std_fullname, $std_level, $std_major, $std_date, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: applicants.php?status=updated");
            exit;
        } else {
            $message = "เกิดข้อผิดพลาดในการแก้ไขข้อมูล: " . $stmt->error;
            $msgType = "error";
            $stmt->close();
        }
    }
}

// ดึงข้อมูลผู้สมัครเดิมมาแสดงในฟอร์ม
$stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    header("Location: applicants.php");
    exit;
}

// จัดรูปแบบเลขบัตรประชาชนให้แสดงแบบมีขีด
$cid = preg_replace('/[^0-9]/', '', $student['citizen_id']);
$formatted_cid = strlen($cid) === 13
    ? substr($cid, 0, 1) . '-' . substr($cid, 1, 4) . '-' . substr($cid, 5, 5) . '-' . substr($cid, 10, 2) . '-' . substr($cid, 12, 1)
    : $student['citizen_id'];

$formatted_date = !empty($student['std_date'])
    ? date('Y-m-d\TH:i', strtotime($student['std_date']))
    : date('Y-m-d\TH:i');

$titles = ['นาย', 'นางสาว', 'เด็กชาย', 'เด็กหญิง'];
$levels = [
    'ปวช.' => 'ปวช. (ประกาศนียบัตรวิชาชีพ)',
    'ปวส.' => 'ปวส. (ประกาศนียบัตรวิชาชีพชั้นสูง)'
];
$majors = ['เทคโนโลยีสารสนเทศ', 'คอมพิวเตอร์ธุรกิจ', 'เทคโนโลยีธุรกิจดิจิทัล', 'การบัญชี', 'การตลาด'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลผู้สมัคร - ระบบรับสมัครนักเรียนออนไลน์</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <main class="form-container">
        <div class="form-card">
            <h2 class="form-title">
                <i class="fa-solid fa-user-pen"></i> แก้ไขข้อมูลผู้สมัคร
            </h2>
            <p class="form-subtitle">
                ปรับปรุงรายละเอียดของผู้สมัครรหัส #<?php echo (int)$student['id']; ?> แล้วกดบันทึกการเปลี่ยนแปลง
            </p>

            <?php if (!empty($message)): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            <?php endif; ?>

            <form action="edit.php?id=<?php echo (int)$id; ?>" method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="citizen_id">
                        <i class="fa-solid fa-id-card"></i> เลขประจำตัวประชาชน (13 หลัก)
                    </label>
                    <input
                        type="text"
                        id="citizen_id"
                        name="citizen_id"
                        class="form-control"
                        value="<?php echo htmlspecialchars($formatted_cid, ENT_QUOTES, 'UTF-8'); ?>"
                        maxlength="17"
                        inputmode="numeric"
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="std_title">
                            <i class="fa-solid fa-user-tag"></i> คำนำหน้า
                        </label>
                        <select id="std_title" name="std_title" class="form-control" required>
                            <option value="">-- เลือก --</option>
                            <?php foreach ($titles as $t): ?>
                                <option value="<?php echo $t; ?>" <?php echo $student['std_title'] === $t ? 'selected' : ''; ?>>
                                    <?php echo $t; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="std_fullname">
                            <i class="fa-solid fa-user"></i> ชื่อ-นามสกุล
                        </label>
                        <input
                            type="text"
                            id="std_fullname"
                            name="std_fullname"
                            class="form-control"
                            value="<?php echo htmlspecialchars($student['std_fullname'], ENT_QUOTES, 'UTF-8'); ?>"
                            maxlength="100"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="std_level">
                        <i class="fa-solid fa-layer-group"></i> ระดับการศึกษา
                    </label>
                    <select id="std_level" name="std_level" class="form-control" required>
                        <option value="">-- กรุณาเลือกระดับการศึกษา --</option>
                        <?php foreach ($levels as $val => $label): ?>
                            <option value="<?php echo $val; ?>" <?php echo $student['std_level'] === $val ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="std_major">
                        <i class="fa-solid fa-book-open"></i> สาขาวิชาที่สมัคร
                    </label>
                    <select id="std_major" name="std_major" class="form-control" required>
                        <option value="">-- กรุณาเลือกสาขาวิชา --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?php echo $m; ?>" <?php echo $student['std_major'] === $m ? 'selected' : ''; ?>>
                                <?php echo $m; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="std_date">
                        <i class="fa-solid fa-calendar-days"></i> วันที่สมัคร
                    </label>
                    <input
                        type="datetime-local"
                        id="std_date"
                        name="std_date"
                        class="form-control"
                        value="<?php echo $formatted_date; ?>"
                        required
                    >
                </div>

                <div class="form-actions">
                    <a href="applicants.php" class="btn-cancel">
                        <i class="fa-solid fa-arrow-left"></i> ยกเลิก
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> บันทึกการแก้ไข
                    </button>
                </div>
            </form>
        </div>
    </main>

    <footer class="site-footer">
        <p><i class="fa-solid fa-snowflake"></i> © 2026 ระบบรับสมัครนักเรียนออนไลน์ | วิทยาลัยอาชีวศึกษาสิงห์บุรี</p>
    </footer>

    <script>
        const citizenInput = document.getElementById('citizen_id');
        citizenInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '').substring(0, 13);
            let formatted = '';
            if (value.length > 0) formatted += value.substring(0, 1);
            if (value.length > 1) formatted += '-' + value.substring(1, 5);
            if (value.length > 5) formatted += '-' + value.substring(5, 10);
            if (value.length > 10) formatted += '-' + value.substring(10, 12);
            if (value.length > 12) formatted += '-' + value.substring(12, 13);
            e.target.value = formatted;
        });
    </script>

</body>
</html>
<?php $conn->close(); ?>