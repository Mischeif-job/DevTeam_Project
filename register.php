
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "admission_db";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}

$message = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $citizen_id = preg_replace('/[^0-9]/', '', $_POST['citizen_id'] ?? '');
    $std_title = trim($_POST['std_title'] ?? '');
    $std_fullname = trim($_POST['std_fullname'] ?? '');
    $std_level = trim($_POST['std_level'] ?? '');
    $std_major = trim($_POST['std_major'] ?? '');

    $std_date = !empty($_POST['std_date'])
        ? date('Y-m-d H:i:s', strtotime($_POST['std_date']))
        : date('Y-m-d H:i:s');

    if (strlen($citizen_id) !== 13) {
        $message = "กรุณากรอกเลขประจำตัวประชาชนให้ครบ 13 หลัก";
        $msgType = "error";

    } elseif (
        empty($std_title) ||
        empty($std_fullname) ||
        empty($std_level) ||
        empty($std_major)
    ) {
        $message = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        $msgType = "error";

    } else {

        $stmt = $conn->prepare("
            INSERT INTO student
            (citizen_id, std_title, std_fullname, std_level, std_major, std_date)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssss",
            $citizen_id,
            $std_title,
            $std_fullname,
            $std_level,
            $std_major,
            $std_date
        );

        if ($stmt->execute()) {
            $message = "บันทึกข้อมูลการสมัครเรียบร้อยแล้ว! ยินดีต้อนรับคุณ {$std_title}{$std_fullname}";
            $msgType = "success";
        } else {
            $message = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $stmt->error;
            $msgType = "error";
        }

        $stmt->close();
    }
}

$default_date = date('Y-m-d\TH:i');
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>สมัครเรียน | ระบบรับสมัครนักเรียนออนไลน์</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Prompt', sans-serif;
    background-color: #f5f5f5;
    color: #444;
}

/* หัวเว็บไซต์ */
header {
    background: linear-gradient(120deg, #ff8fba, #a78bfa);
    color: white;
    text-align: center;
    padding: 25px 10px;
}

header h2 {
    font-size: 23px;
    font-weight: 600;
    margin-bottom: 5px;
}

header p {
    font-size: 13px;
    margin-top: 5px;
}

/* เมนูนำทาง */
nav {
    background: white;
    text-align: center;
    padding: 14px;
    box-shadow: 0 3px 12px rgba(230,150,190,0.12);
}

nav a {
    display: inline-block;
    text-decoration: none;
    color: #8b65b9;
    font-size: 14px;
    font-weight: 500;
    margin: 0 12px;
    padding: 7px 12px;
    border-radius: 20px;
    transition: 0.3s;
}

nav a:hover,
nav a.active {
    background: #ffe1ed;
    color: #e879ad;
}

/* กล่องเนื้อหา */
.container,
.form-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 20px;
}

.content-box,
.form-card {
    background: white;
    padding: 28px;
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(230,150,190,0.12);
}

/* หัวข้อ */
.header h2,
.form-title,
.container h3 {
    color: #8b65b9;
    margin-bottom: 12px;
}

.subtitle,
.form-subtitle {
    color: #888;
    font-size: 14px;
    margin-bottom: 22px;
}

.form-title,
.form-subtitle {
    text-align: center;
}

/* ฟอร์ม */
.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 18px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 8px;
    color: #555;
}

.form-group label i {
    color: #e879ad;
    margin-right: 5px;
}

.form-control,
.search select,
.search input {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid #ead9e8;
    border-radius: 8px;
    font-family: 'Prompt', sans-serif;
    font-size: 14px;
    outline: none;
}

.form-control:focus,
.search select:focus,
.search input:focus {
    border-color: #e879ad;
    box-shadow: 0 0 0 3px rgba(232,121,173,0.12);
}

.hint {
    font-size: 12px;
    color: #999;
    margin-top: 6px;
}

/* แจ้งเตือน */
.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.alert-success {
    background: #eaf8f0;
    color: #27966b;
    border: 1px solid #b9e5cf;
}

.alert-error {
    background: #fff0f0;
    color: #dc5555;
    border: 1px solid #f1c4c4;
}

/* ปุ่ม */
button,
.btn-add,
.btn-submit {
    border: none;
    padding: 11px 17px;
    border-radius: 8px;
    font-family: 'Prompt', sans-serif;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-submit,
.btn-search {
    background: #e879ad;
    color: white;
}

.btn-submit {
    width: 100%;
    margin-top: 10px;
    padding: 13px;
    font-size: 15px;
}

.btn-add {
    display: inline-block;
    background: #a78bfa;
    color: white;
    text-decoration: none;
}

.btn-edit {
    background: #e9a23b;
    color: white;
    padding: 7px 13px;
}

.btn-delete {
    background: #dc5555;
    color: white;
    padding: 7px 13px;
}

button:hover,
.btn-add:hover {
    opacity: 0.8;
}

/* ช่องค้นหา */
.search {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}

.search label {
    font-size: 14px;
    font-weight: bold;
}

.search input {
    flex: 1;
    min-width: 180px;
}

/* ตาราง */
.table-box {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #f0dce9;
    border-radius: 8px;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

thead {
    background: linear-gradient(120deg, #ff8fba, #a78bfa);
    color: white;
}

th {
    padding: 15px 10px;
    font-size: 14px;
    white-space: nowrap;
}

td {
    padding: 13px 10px;
    text-align: center;
    font-size: 13px;
    border-bottom: 1px solid #f3e8ef;
}

tbody tr:nth-child(even) {
    background: #fff8fb;
}

tbody tr:hover {
    background: #ffeaf3;
}

.level {
    display: inline-block;
    padding: 5px 12px;
    color: #a45b91;
    background: #ffe1ed;
    border-radius: 15px;
    font-size: 12px;
}

.date {
    white-space: nowrap;
    color: #666;
}

/* ส่วนท้าย */
footer {
    text-align: center;
    padding: 20px;
    color: #888;
    font-size: 13px;
}

/* มือถือ */
@media (max-width: 600px) {
    header h2 {
        font-size: 19px;
    }

    nav a {
        margin: 5px 8px;
        font-size: 13px;
    }

    .container,
    .form-container {
        margin: 20px auto;
        padding: 12px;
    }

    .content-box,
    .form-card {
        padding: 18px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .search {
        flex-direction: column;
        align-items: stretch;
    }

    .search select,
    .search input,
    .search button,
    .btn-add {
        width: 100%;
    }

    .btn-add {
        text-align: center;
    }
}
</style>

</head>

<body>

<!-- ส่วนหัว -->
<header>
    <h2>ระบบรับสมัครนักเรียนออนไลน์</h2>
    <p>วิทยาลัยฮอร์กวอร์ต</p>

    <div class="status-badge">
        <span class="status-dot"></span>
        เปิดรับสมัครนักเรียน
    </div>
</header>

<!-- เมนู -->
<nav>
    <a href="index.html">หน้าหลัก</a>
    <a href="register.php" class="active">สมัครเรียน</a>
    <a href="applicants.php">รายชื่อผู้สมัคร</a>
    <a href="summary.php">สรุปผล</a>
</nav>

<!-- ฟอร์มสมัครเรียน -->
<main class="form-container">

    <div class="form-card">

        <h2 class="form-title">ฟอร์มสมัครเข้าเรียน</h2>

        <p class="form-subtitle">
            กรุณากรอกข้อมูลให้ครบถ้วนและตรวจสอบความถูกต้องก่อนกดบันทึก
        </p>

        <?php if (!empty($message)): ?>

            <div class="alert <?php echo $msgType === 'success' ? 'alert-success' : 'alert-error'; ?>">

                <i class="fa-solid <?php echo $msgType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>

                <span><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></span>

            </div>

        <?php endif; ?>

        <form action="" method="POST" autocomplete="off">

            <div class="form-group">

                <label for="citizen_id">
                    <i class="fa-solid fa-id-card"></i>
                    เลขประจำตัวประชาชน (13 หลัก)
                </label>

                <input
                    type="text"
                    id="citizen_id"
                    name="citizen_id"
                    class="form-control"
                    placeholder="X-XXXX-XXXXX-XX-X"
                    maxlength="17"
                    inputmode="numeric"
                    required
                >

                <div class="hint">
                    กรอกเฉพาะตัวเลข ระบบจะใส่ขีดให้อัตโนมัติ
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">

                    <label for="std_title">
                        <i class="fa-solid fa-user-tag"></i>
                        คำนำหน้า
                    </label>

                    <select id="std_title" name="std_title" class="form-control" required>
                        <option value="">-- เลือก --</option>
                        <option value="นาย">นาย</option>
                        <option value="นางสาว">นางสาว</option>
                        <option value="เด็กชาย">เด็กชาย</option>
                        <option value="เด็กหญิง">เด็กหญิง</option>
                    </select>

                </div>

                <div class="form-group">

                    <label for="std_fullname">
                        <i class="fa-solid fa-user"></i>
                        ชื่อ-นามสกุล
                    </label>

                    <input
                        type="text"
                        id="std_fullname"
                        name="std_fullname"
                        class="form-control"
                        placeholder="กรุณาระบุชื่อ-สกุล"
                        maxlength="50"
                        required
                    >

                </div>

            </div>

            <div class="form-group">

                <label for="std_level">
                    <i class="fa-solid fa-layer-group"></i>
                    ระดับการศึกษาที่ต้องการสมัคร
                </label>

                <select id="std_level" name="std_level" class="form-control" required>
                    <option value="">-- กรุณาเลือกระดับการศึกษา --</option>
                    <option value="ปวช.">ปวช. (ประกาศนียบัตรวิชาชีพ)</option>
                    <option value="ปวส.">ปวส. (ประกาศนียบัตรวิชาชีพชั้นสูง)</option>
                </select>

            </div>

            <div class="form-group">

                <label for="std_major">
                    <i class="fa-solid fa-book-open"></i>
                    สาขาวิชาที่สมัคร
                </label>

                <select id="std_major" name="std_major" class="form-control" required>
                    <option value="">-- กรุณาเลือกสาขาวิชา --</option>
                    <option value="เทคโนโลยีสารสนเทศ">เทคโนโลยีสารสนเทศ</option>
                    <option value="คอมพิวเตอร์ธุรกิจ">คอมพิวเตอร์ธุรกิจ</option>
                    <option value="เทคโนโลยีธุรกิจดิจิทัล">เทคโนโลยีธุรกิจดิจิทัล</option>
                    <option value="การบัญชี">การบัญชี</option>
                    <option value="การตลาด">การตลาด</option>
                </select>

            </div>

            <div class="form-group">

                <label for="std_date">
                    <i class="fa-solid fa-calendar-days"></i>
                    วันที่สมัคร
                </label>

                <input
                    type="datetime-local"
                    id="std_date"
                    name="std_date"
                    class="form-control"
                    value="<?php echo $default_date; ?>"
                    required
                >

            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-paper-plane"></i>
                บันทึกข้อมูลการสมัคร
            </button>

        </form>

    </div>

</main>

<!-- Footer -->
<footer>
    ระบบรับสมัครนักเรียนออนไลน์ | วิทยาลัยฮอร์กวอร์ต
</footer>

<!-- จัดรูปแบบเลขบัตรประชาชน -->
<script>
const citizenInput = document.getElementById('citizen_id');

citizenInput.addEventListener('input', function(e) {

    let value = e.target.value.replace(/\D/g, '').substring(0, 13);

    let formatted = '';

    if (value.length > 0)
        formatted += value.substring(0, 1);

    if (value.length > 1)
        formatted += '-' + value.substring(1, 5);

    if (value.length > 5)
        formatted += '-' + value.substring(5, 10);

    if (value.length > 10)
        formatted += '-' + value.substring(10, 12);

    if (value.length > 12)
        formatted += '-' + value.substring(12, 13);

    e.target.value = formatted;
});
</script>

</body>
</html>

<?php
$conn->close();
?>
