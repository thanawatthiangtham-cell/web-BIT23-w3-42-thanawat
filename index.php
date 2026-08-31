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
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: "Segoe UI", sans-serif;
}

body{
background:#eef8ff;
color:#333;
}

/* ================= NAVBAR ================= */
nav{
background:#4da6ff;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 50px;
box-shadow:0 3px 10px rgba(0,0,0,.1);
}

nav h2{
font-weight:600;
}

nav .menu a{
color:white;
text-decoration:none;
margin-left:15px;
padding:8px 15px;
border-radius:6px;
transition:.3s;
}

nav .menu a:hover,
nav .menu a.active{
background:white;
color:#4da6ff;
}

/* ================= CONTENT ================= */

.container{
width:90%;
margin:40px auto;
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,.08);
}

h3{
margin-bottom:20px;
color:#3399ff;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#66b3ff;
color:white;
padding:12px;
}

table td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

table tr:hover{
background:#f2f9ff;
}

img{
width:140px;
border-radius:8px;
}

/* ================= BUTTON ================= */

.btn{
display:inline-block;
text-decoration:none;
background:#4da6ff;
color:white;
padding:10px 18px;
border-radius:8px;
margin-bottom:20px;
margin-right:10px;
transition:.3s;
}

.btn:hover{
background:#3399ff;
}

/* ================= FOOTER ================= */

footer{
margin-top:50px;
background:#4da6ff;
color:white;
text-align:center;
padding:18px;
}

</style>
</head>
<body>
    
    <?php
        include "action/connect.php";
        $sql = "SELECT * FROM orders";
        $result = mysqli_query($con, $sql);
    ?>
    <nav>

<h2>🏨 ระบบจองห้องพัก</h2>

<div class="menu">
<a href="index.php" class="active">หน้าหลัก</a>
 <a href="rooms.php" class="btn-link">Go to rooms</a>
<a href="add_order.php">เพิ่มรายการ</a>
<a href="manage_order.php">จัดการรายการ</a>
</div>

</nav>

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
                    <td><?= $order["payment"] ?></td> 
                    <td><?= $order["usage_type"] ?></td>
                    <td><?= $order["room_id"] ?></td>
                    <td>
                        <img src="<?= $order["image"] ?>" alt="Room image">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

   <footer>
&copy; <?php echo date("Y"); ?> © 2026 ระบบจัดการการจองห้องพัก | Hotel Management System
</footer>
     
</body>
</html>


