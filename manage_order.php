<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body>

    <?php
        include "action/connect.php";
        $sql = "SELECT * FROM orders";
        $result = mysqli_query($con, $sql);
    ?>

<a href="add_order.php">เพิ่ม</a>
        <table border=1>
        <thead>
        <th>รหัสรายการ</th>
        <th>ชื่อผู้เข้าพัก</th>
        <th>ชำระเงิน</th>
        <th>ประเภท</th>
        <th>ห้อง</th>
        <th>ภาพ</th>
        <th>จัดการ</th>
        </thead>

<?php

foreach($result as $order){
?>
    <tr>
        <td><?= $order["orders_id"] ?></td>
        <td><?= $order["name"] ?></td>
        <td><?= $order["payment"] ?></td>
        <td><?= $order["usage_type"] ?></td>
        <td><?= $order["room_id"] ?></td>
        <td>
             <img
            src="<?= $order["image"] ?>"
            style="width:200px"
            >
        </td>
        <td>    
            <!-- แก้ไข -->
           <a href="edit_order.php?id=<?=$order["orders_id"]?>">แก้ไข</a>
            <!-- ลบ -->

            <a href="action/delete_order.php?id=<?=$order["orders_id"]?>">ลบ</a>
        </td>
    </tr>
        <?php
    }
?>
</table>

</body>
</html>