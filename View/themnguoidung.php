<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .frm-themnd {
        width: 450px;
        margin: 50px auto;
        padding: 30px;
        background-color: #fdfdfd;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .frm-themnd h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 20px;
    }

    .frm-themnd label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #333;
    }

    .frm-themnd input[type="text"],
    .frm-themnd input[type="file"],
    .frm-themnd select {
        width: 100%;
        padding: 10px;
        margin-bottom: 16px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 15px;
    }

    .frm-themnd input[type="radio"] {
        margin-right: 6px;
        margin-left: 10px;
    }

    .frm-themnd input[type="submit"],
    .frm-themnd input[type="reset"] {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        font-size: 15px;
        color: white;
        cursor: pointer;
        margin-right: 10px;
        transition: background-color 0.3s ease;
    }

    /* Nút THÊM - xanh lá */
    .frm-themnd input[type="submit"] {
        background-color: #28a745;
    }

    .frm-themnd input[type="submit"]:hover {
        background-color: #218838;
    }

    /* Nút NHẬP LẠI - đỏ */
    .frm-themnd input[type="reset"] {
        background-color: #dc3545;
    }

    .frm-themnd input[type="reset"]:hover {
        background-color: #c82333;
    }
</style>

<body>
    <div class="frm-themnd">
        <form action="#" method="POST" enctype="multipart/form-data">
            <h2>THÊM NGƯỜI DÙNG</h2>
            <label for="username">Tên người dùng: </label>
            <input type="text" name="username" required><br>
            <label for="password">Mật khẩu: </label>
            <input type="text" name="password" required><br>
            <label for="fullname">Họ tên: </label>
            <input type="text" name="fullname" required><br>
            <label for="gender">Giới tính: </label>
            <input type="radio" name="gender" value="0" required> Nam
            <input type="radio" name="gender" value="1" required> Nữ
            <br><label for="avatar">Ảnh đại diện: </label>
            <input type="file" name="avatar" required><br>
            <label for="idrole">Vai trò: </label>
            <?php
            include_once("Controller/cSanPham.php");
            $p = new cSanPham();
            $kq = $p->cLayVaiTro();
            echo "<select name='idrole'>";
            while ($r = $kq->fetch_assoc()) {
                echo "<option value='" . $r["idrole"] . "'>" . $r["tenrole"] . "</option>";
            }
            echo "</select><br>";
            ?>

            <input type="submit" name="btnSub" value="THÊM">
            <input type="reset" name="btnRe" value="NHẬP LẠI">

        </form>
    </div>

    <?php
    if (isset($_REQUEST["btnSub"])) {
        include_once("Controller/cSanPham.php");
        $p = new cSanPham();
        $kq = $p->cThemND($_REQUEST["username"], $_FILES["password"], $_REQUEST["fullname"], $_REQUEST["gender"], $_REQUEST["avatar"], $_REQUEST["idrole"]);
        if ($kq) {
            echo "<script>alert('Thêm người dùng thành công!'); window.location.href='admin.php?page=xemnd';</script>";
        } else {
            echo "<script>alert('Thêm người dùng thất bại!')</script>";
        }
    }
    ?>
</body>

</html>