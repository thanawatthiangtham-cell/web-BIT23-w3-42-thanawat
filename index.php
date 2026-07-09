<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders List</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* สไตล์พื้นฐานของหน้าเว็บ */
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 40px auto;
            max-width: 1000px;
            padding: 0 20px;
        }

        /* ตกแต่งตาราง */
        table {
            width: 100%;
            border-collapse: collapse; /* ยุบเส้นขอบซ้อนกัน */
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden; /* ทำให้มุมตารางมนตาม border-radius */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* ใส่เงาเบาๆ */
            margin-bottom: 25px;
        }

        /* ตกแต่งหัวตาราง */
        th {
            background-color: #4F46E5; /* สีน้ำเงินโมเดิร์น */
            color: #ffffff;
            font-weight: 500;
            padding: 14px 16px;
            text-align: left;
        }

        /* ตกแต่งแถวและข้อมูล */
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        /* สลับสีแถวให้ดูง่ายขึ้น (Zebra Striping) */
        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        /* ไฮไลท์แถวเมื่อเอาเมาส์ไปชี้ */
        tr:hover {
            background-color: #f3f4f6;
        }

        /* จัดการรูปภาพในตาราง */
        table img {
            width: 120px;
            height: 80px;
            object-fit: cover; /* บังคับรูปไม่ให้เบี้ยว */
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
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
            background-color: #4338CA; /* สีจะเข้มขึ้นเล็กน้อยเมื่อชี้ */
        }
    </style>
</head>
<body>
    
    <?php
        include "action/connect.php";
        $sql = "SELECT * FROM orders";
        $result = mysqli_query($con, $sql);
    ?>

    <h2>รายการการจองห้องพัก</h2>

    <table>
        <thead>
            <tr>
                <th>รหัสรายการ</th>
                <th>ชื่อผู้เข้าพัก</th>
                <th>ชำระเงิน</th>
                <th>ประเภท</th>
                <th>ห้อง</th>
                <th>ภาพ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($result as $order): ?>
                <tr>
                    <td><?= $order["orders_id"] ?></td>
                    <td><?= $order["name"] ?></td>
                    <td><?= $order["pamyment"] ?></td> 
                    <td><?= $order["usage_type"] ?></td>
                    <td><?= $order["room_id"] ?></td>
                    <td>
                        <img src="<?= $order["imaeg"] ?>" alt="Room Image">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="rooms.php" class="btn-link">Go to rooms</a>
     
</body>
</html>


