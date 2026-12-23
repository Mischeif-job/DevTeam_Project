
<?php
// เชื่อมต่อฐานข้อมูล
$host = "localhost";
$dbname = "admission_db";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
}

// รับค่าค้นหา
$keyword = $_GET['keyword'] ?? '';
$search_by = $_GET['search_by'] ?? 'std_fullname';

// กำหนดฟิลด์ที่อนุญาตให้ค้นหา
$allowed = [
    'citizen_id',
    'std_fullname',
    'std_level',
    'std_major'
];

if (!in_array($search_by, $allowed)) {
    $search_by = 'std_fullname';
}

// ดึงข้อมูลจากฐานข้อมูล
$sql = "SELECT * FROM student
        WHERE std_fullname IS NOT NULL
        AND TRIM(std_fullname) <> ''";

if ($keyword != '') {
    $sql .= " AND $search_by LIKE :keyword";
}

$sql .= " ORDER BY std_date DESC, id DESC";

$stmt = $conn->prepare($sql);

if ($keyword != '') {
    $stmt->bindValue(':keyword', "%$keyword%");
}

$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ป้องกัน HTML
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>รายชื่อผู้สมัครเรียน | ระบบรับสมัครออนไลน์</title>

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

<header>
    <h2>ระบบรับสมัครนักเรียนออนไลน์</h2>
    <p>วิทยาลัยฮอร์กวอร์ต</p>
</header>

<nav>
    <a href="index.html">หน้าหลัก</a>
    <a href="register.php">สมัครเรียน</a>
    <a href="applicants.php" class="active">รายชื่อผู้สมัคร</a>
    <a href="summary.php">สรุปผล</a>
</nav>

<div class="container">

    <div class="content-box">

        <div class="header">

            <h2>รายชื่อผู้สมัครเรียนล่าสุด</h2>

            <div class="subtitle">
                ตรวจสอบและจัดการข้อมูลผู้สมัครเรียน
            </div>

            <form class="search" method="GET" action="applicants.php">

                <label>ค้นหาด้วย</label>

                <select name="search_by">

                    <option value="std_fullname"
                        <?php if($search_by == 'std_fullname') echo 'selected'; ?>>
                        ชื่อ-นามสกุล
                    </option>

                    <option value="citizen_id"
                        <?php if($search_by == 'citizen_id') echo 'selected'; ?>>
                        เลขประจำตัวประชาชน
                    </option>

                    <option value="std_level"
                        <?php if($search_by == 'std_level') echo 'selected'; ?>>
                        ระดับชั้น
                    </option>

                    <option value="std_major"
                        <?php if($search_by == 'std_major') echo 'selected'; ?>>
                        สาขาวิชา
                    </option>

                </select>

                <input type="text"
                    name="keyword"
                    placeholder="พิมพ์คำค้นหา..."
                    value="<?php echo h($keyword); ?>">

                <button class="btn-search" type="submit">
                    ค้นหา
                </button>

            </form>

            <a href="add.php" class="btn-add">
                + เพิ่มผู้สมัครใหม่
            </a>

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
                        <th>ลบ</th>
                        <th>แก้ไข</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(count($students) > 0): ?>

                    <?php foreach($students as $row): ?>

                    <tr>

                        <td><?php echo h($row['citizen_id']); ?></td>

                        <td><?php echo h($row['std_title']); ?></td>

                        <td><?php echo h($row['std_fullname']); ?></td>

                        <td>
                            <span class="level">
                                <?php echo h($row['std_level']); ?>
                            </span>
                        </td>

                        <td><?php echo h($row['std_major']); ?></td>

                        <td class="date">
                            <?php echo h($row['std_date']); ?>
                        </td>

                        <td>
                            <a href="delete.php?id=<?php echo (int)$row['id']; ?>"
                               onclick="return confirm('ต้องการลบข้อมูลนี้หรือไม่?')">
                                <button class="btn-delete" type="button">ลบ</button>
                            </a>
                        </td>

                        <td>
                            <a href="edit.php?id=<?php echo (int)$row['id']; ?>">
                                <button class="btn-edit" type="button">แก้ไข</button>
                            </a>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" style="text-align:center; padding:30px;">
                            ไม่พบข้อมูลผู้สมัคร
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<footer>
    ระบบรับสมัครนักเรียนออนไลน์ | วิทยาลัยฮอร์กวอร์ต
</footer>

</body>
</html>
