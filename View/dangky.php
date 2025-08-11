<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .frm-DK {
    width: 400px;
    margin: 50px auto;
    padding: 30px;
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
    }

    .frm-DK h2 {
        text-align: center;
        color: #333;
    }

    .frm-DK form {
        display: flex;
        flex-direction: column;
    }

    .frm-DK input[type="text"],
    .frm-DK input[type="password"],
    .frm-DK input[type="file"] {
        padding: 8px;   
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }

    .frm-DK label {
        font-weight: bold;
    }

    .frm-DK input[type="submit"],
    .frm-DK input[type="reset"] {
        padding: 10px;
        font-size: 15px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 5px;
    }

    .frm-DK input[type="reset"] {
    background-color: #dc3545;
    }

    .frm-DK input[type="submit"]:hover {
        background-color: #218838;
    }

    .frm-DK input[type="reset"]:hover {
        background-color: #c82333;
    }

</style>
<body>
    <div class="frm-DK">
        <h2>ĐĂNG KÝ</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <h4>Họ tên:</h4> <input type="text" name="txtFullName" required><br>
            <h4>Tên đăng ký:</h4> <input type="text" name="txtName" required><br>
            <h4>Mật khẩu:</h4> <input type="password" name="txtPass" required><br>
            <h4>Nhập lại mật khẩu:</h4> <input type="password" name="txtRepass" required><br>

            <label>Giới tính: </label>
            <input type="radio" name="gender" value="0" required>Nam
            <input type="radio" name="gender" value="1" required>Nữ
            <br>

            <label>Ảnh đại diện: </label>
            <input type="file" name="avatar"><br>

            <input type="submit" name="btnSub" value="ĐĂNG KÝ" id="btnSub">
            <input type="reset" name="btnRe" value="NHẬP LẠI" id="btnRe">
        </form>
    </div>
    
    <?php
        if(isset($_REQUEST["btnSub"])){
            if($_REQUEST["txtPass"] != $_REQUEST["txtRepass"]){
                echo "<script>alert('Mật khẩu không khớp!'); window.location.href='index.php?page=dangky';</script>";
            }else{
                include_once("Controller/cNguoiDung.php");
                $p = new cNguoiDung();
                $kq = $p->cDK($_REQUEST["txtName"], $_REQUEST["txtPass"], $_REQUEST["txtFullName"], $_REQUEST["gender"], $_FILES["avatar"]);
                switch($kq){
                    case "-3":
                        echo "<script>alert('Chưa up ảnh đại diện!'); window.location.href='index.php?page=dangky';</script>";
                        break;
                    case "-2":
                        echo "<script>alert('Lỗi!'); window.location.href='index.php';</script>";
                        break;
                    case "-1":
                        echo "<script>alert('Tài khoản đã tồn tại!'); window.location.href='index.php?page=dangky';</script>";
                        break;
                    case "1":
                        echo "<script>alert('Đăng ký thành công!'); window.location.href='index.php?page=dangnhap';</script>";
                        break;
                }
            }
        }
    ?>
</body>
</html>