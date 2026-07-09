<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms List</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* สไตล์พื้นฐาน (ใช้ธีมเดียวกับหน้า Orders) */
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 40px auto;
            max-width: 1000px;
            padding: 0 20px;
        }

        h2 {
            color: #1f2937;
            margin-bottom: 20px;
        }

        /* ตกแต่งตาราง */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        /* หัวตาราง (ใช้สี Indigo เหมือนกันเพื่อความต่อเนื่อง) */
        th {
            background-color: #4F46E5; 
            color: #ffffff;
            font-weight: 500;
            padding: 14px 16px;
            text-align: left;
        }

        /* ข้อมูลในตาราง */
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        /* สลับสีแถว */
        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        /* ไฮไลท์เมื่อเมาส์ชี้ */
        tr:hover {
            background-color: #f3f4f6;
        }

        /* ตกแต่งปุ่มลิงก์ด้านล่าง */
        .btn-link {
            display: inline-block;
            background-color: #4F46E5;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }

        .btn-link:hover {
            background-color: #4338CA;
        }

        /* แถม: สไตล์สำหรับจัดตัวอักษรให้อยู่ตรงกลาง (ถ้าต้องการ) */
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    
    <?php
        include "action/connect.php";
        // ดึงข้อมูลจากตาราง rooms
        $sql = "SELECT * FROM rooms";
        $result = mysqli_query($con, $sql);
    ?>

    <h2>รายการห้องพักทั้งหมด</h2>

    <table>
        <thead>
            <tr>
                <th>รหัสห้อง (Room ID)</th>
                <th>สูบบุหรี่ (Smoke)</th>
                <th>อ่างอาบน้ำ (Bathtub)</th>
                <th>ราคา (Price)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($result as $room): ?>
                <tr>
                    <td><?= $room["room_id"] ?></td>
                    <td><?= $room["smoke"] ?></td>
                    <td><?= $room["bathtub"] ?></td>
                    <td><?= number_format($room["price"]) ?> บาท</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn-link"> กลับหน้าหลัก </a>
     
</body>
</html>