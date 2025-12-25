<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ฟอร์มลงทะเบียนอบรม</title>

    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            background-color: #f4f6f8;
        }

        .container {
            width: 700px;
            margin: 30px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2, h3 {
            text-align: center;
            color: #2c3e50;
        }

        label {
            font-weight: bold;
        }

        input[type=text],
        input[type=email],
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type=checkbox],
        input[type=radio] {
            margin-right: 5px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #2980b9;
        }

        .result {
            background: #ecf9f1;
            border-left: 5px solid #2ecc71;
            padding: 15px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #3498db;
            color: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>
<body>

<div class="container">

<h2>ฟอร์มลงทะเบียนอบรม</h2>

<form method="post">
    <label>ชื่อ - นามสกุล</label>
    <input type="text" name="fullname" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>หัวข้ออบรม</label>
    <select name="course">
        <option value="AI สำหรับงานสำนักงาน">AI สำหรับงานสำนักงาน</option>
        <option value="Excel สำหรับการทำงาน">Excel สำหรับการทำงาน</option>
        <option value="การเขียนเว็บด้วย PHP">การเขียนเว็บด้วย PHP</option>
    </select>

    <label>อาหารที่ต้องการ</label><br>
    <input type="checkbox" name="food[]" value="ปกติ"> ปกติ
    <input type="checkbox" name="food[]" value="มังสวิรัติ"> มังสวิรัติ
    <input type="checkbox" name="food[]" value="ฮาลาล"> ฮาลาล
    <br><br>

    <label>รูปแบบการเข้าร่วม</label><br>
    <input type="radio" name="type" value="Onsite" required> Onsite
    <input type="radio" name="type" value="Online"> Online
    <br><br>

    <button type="submit" name="submit" class="btn">ลงทะเบียน</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $type = $_POST['type'];

    if (isset($_POST['food'])) {
        $food = implode(",", $_POST['food']);
    } else {
        $food = "ไม่ระบุ";
    }

    $price = ($type == "Onsite") ? 1500 : 800;

    $data = "$fullname|$email|$course|$food|$type|$price\n";
    file_put_contents("register.txt", $data, FILE_APPEND);

    echo "<div class='result'>
            <h3>ลงทะเบียนสำเร็จ</h3>
            ชื่อ: $fullname <br>
            Email: $email <br>
            หัวข้ออบรม: $course <br>
            อาหาร: $food <br>
            รูปแบบ: $type <br>
            ค่าลงทะเบียน: " . number_format($price,2) . " บาท
          </div>";
}
?>

<h3>รายชื่อผู้ลงทะเบียนทั้งหมด</h3>

<?php
if (file_exists("register.txt")) {
    $lines = file("register.txt");

    echo "<table>
            <tr>
                <th>ชื่อ</th>
                <th>Email</th>
                <th>หัวข้อ</th>
                <th>อาหาร</th>
                <th>รูปแบบ</th>
                <th>ค่าลงทะเบียน</th>
            </tr>";

    foreach ($lines as $line) {
        list($n,$e,$c,$f,$t,$p) = explode("|", trim($line));
        echo "<tr>
                <td>$n</td>
                <td>$e</td>
                <td>$c</td>
                <td>$f</td>
                <td>$t</td>
                <td>" . number_format($p,2) . "</td>
              </tr>";
    }

    echo "</table>";
}
?>

</div>

</body>
</html>
