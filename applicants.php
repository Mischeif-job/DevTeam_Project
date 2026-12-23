
<style>
/* ตั้งค่าพื้นฐาน */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, Tahoma, sans-serif;
    background: #f4f7fb;
    color: #333;
}

/* ส่วนหัวเว็บไซต์ */
header {
    background: #1769aa;
    color: white;
    text-align: center;
    padding: 25px 15px;
}

header h2 {
    margin: 0 0 8px;
    font-size: 24px;
}

header p {
    margin: 0;
    font-size: 15px;
}

/* เมนูนำทาง */
nav {
    background: #ffffff;
    text-align: center;
    padding: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}

nav a {
    color: #1769aa;
    text-decoration: none;
    margin: 0 15px;
    font-weight: bold;
    font-size: 14px;
}

nav a:hover {
    color: #0d4778;
}

/* กล่องเนื้อหา */
.container {
    max-width: 1150px;
    margin: 35px auto;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

/* หัวข้อและช่องค้นหา */
.header {
    margin-bottom: 25px;
}

.header h2 {
    color: #1769aa;
    margin-top: 0;
    margin-bottom: 20px;
}

.search {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}

.search label {
    font-weight: bold;
}

.search select,
.search input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

.search input {
    min-width: 200px;
}

/* ปุ่ม */
button,
.btn-add {
    border: none;
    border-radius: 5px;
    padding: 10px 16px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
}

.btn-search {
    background: #1769aa;
    color: white;
}

.btn-add {
    display: inline-block;
    background: #28a36a;
    color: white;
}

.btn-delete {
    background: #dc3545;
    color: white;
    padding: 7px 13px;
}

.btn-edit {
    background: #f0ad4e;
    color: white;
    padding: 7px 13px;
}

button:hover,
.btn-add:hover {
    opacity: 0.8;
}

/* ตารางรายชื่อ */
.table-box {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

thead {
    background: #1769aa;
    color: white;
}

th,
td {
    padding: 13px 10px;
    border-bottom: 1px solid #e5e5e5;
    text-align: center;
    font-size: 14px;
}

tbody tr:hover {
    background: #f0f7ff;
}

/* ป้ายระดับชั้น */
.level {
    display: inline-block;
    background: #e3f2fd;
    color: #1769aa;
    padding: 5px 10px;
    border-radius: 5px;
}

.date {
    white-space: nowrap;
}

/* รองรับมือถือ */
@media (max-width: 600px) {
    .container {
        margin: 15px;
        padding: 15px;
    }

    nav a {
        display: inline-block;
        margin: 7px;
    }

    .search {
        align-items: stretch;
        flex-direction: column;
    }

    .search input,
    .search select {
        width: 100%;
    }
}
</style>
