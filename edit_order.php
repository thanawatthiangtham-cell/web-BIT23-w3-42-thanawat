<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แก้ไขข้อมูลการจอง | Hotel Management System</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            color: #334155;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            padding: 22px 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        }

        header h1 {
            font-size: 24px;
            font-weight: 600;
        }

        header p {
            margin-top: 5px;
            font-size: 14px;
            opacity: 0.85;
        }

        /* Container */
        .container {
            width: 90%;
            max-width: 750px;
            margin: 45px auto;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 18px;
            padding: 35px 40px;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.1);
        }

        .card-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .card-title h2 {
            color: #1e3a8a;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .card-title p {
            color: #64748b;
            font-size: 14px;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }

        input,
        select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            color: #334155;
            background-color: #f8fafc;
            outline: none;
            transition: 0.25s;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* Hidden ID */
        input[type="hidden"] {
            display: none;
        }

        /* Buttons */
        .button-area {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        button {
            flex: 1;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
        }

        .save-btn {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
        }

        .cancel-btn {
            background: #e2e8f0;
            color: #475569;
        }

        .cancel-btn:hover {
            background: #cbd5e1;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            .container {
                width: 94%;
                margin: 25px auto;
            }

            .card {
                padding: 25px 20px;
            }

            .card-title h2 {
                font-size: 22px;
            }

            .button-area {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<?php

$id = $_GET["id"];

include "action/connect.php";

$sql = "SELECT * FROM orders WHERE orders_id = '$id'";

$result = mysqli_query($con, $sql);

$order = mysqli_fetch_assoc($result);

?>

<header>
    <h1>🏨 Hotel Management System</h1>
    <p>ระบบจัดการการจองห้องพัก</p>
</header>


<div class="container">

    <div class="card">

        <div class="card-title">
            <h2>✏️ แก้ไขข้อมูลการจอง</h2>
            <p>แก้ไขข้อมูลผู้เข้าพักและห้องพัก</p>
        </div>


        <form action="action/update_order.php" method="post">

            <div class="form-group">
                <label>👤 ชื่อผู้เข้าพัก</label>

                <input
                    type="text"
                    name="name"
                    value="<?= htmlspecialchars($order["name"]) ?>"
                    placeholder="กรอกชื่อผู้เข้าพัก"
                    required
                >
            </div>


            <div class="form-group">
                <label>💳 การจ่ายเงิน</label>

                <input
                    type="text"
                    name="payment"
                    value="<?= htmlspecialchars($order["payment"]) ?>"
                    placeholder="เช่น เงินสด, โอนเงิน, บัตรเครดิต"
                    required
                >
            </div>


            <div class="form-group">
                <label>📋 ประเภทการใช้งาน</label>

                <input
                    type="text"
                    name="usage_type"
                    value="<?= htmlspecialchars($order["usage_type"]) ?>"
                    placeholder="เช่น รายวัน, รายเดือน"
                    required
                >
            </div>


            <div class="form-group">
                <label>🖼️ ภาพผู้เข้าพัก</label>

                <input
                    type="text"
                    name="image"
                    value="<?= htmlspecialchars($order["image"]) ?>"
                    placeholder="ชื่อไฟล์รูปภาพ"
                >
            </div>


            <?php

            $sql = "SELECT * FROM rooms";

            $result = mysqli_query($con, $sql);

            ?>


            <div class="form-group">

                <label>🛏️ เลือกห้องพัก</label>

                <select name="room_id" required>

                    <?php foreach ($result as $room) { ?>

                        <option
                            value="<?= $room["room_id"] ?>"
                            <?= $order["room_id"] == $room["room_id"] ? "selected" : "" ?>
                        >
                            ห้อง <?= $room["room_id"] ?>
                            - <?= $room["price"] ?> บาท
                        </option>

                    <?php } ?>

                </select>

            </div>


            <input
                type="hidden"
                name="order_id"
                value="<?= $order["orders_id"] ?>"
            >


            <div class="button-area">

                <button
                    type="button"
                    class="cancel-btn"
                    onclick="history.back()"
                >
                    ← ยกเลิก
                </button>

                <button
                    type="submit"
                    class="save-btn"
                >
                    💾 บันทึกข้อมูล
                </button>

            </div>

        </form>

    </div>

</div>


<footer>
    &copy; <?= date("Y") ?> ระบบจัดการการจองห้องพัก | Hotel Management System
</footer>

</body>
</html>
