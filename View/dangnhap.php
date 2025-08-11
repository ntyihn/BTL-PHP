<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .frm-DN {
    width: 400px;
    margin: 50px auto;
    padding: 30px;
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
    }

    .frm-DN h2 {
        text-align: center;
        color: #333;
    }

    .frm-DN form {
        display: flex;
        flex-direction: column;
    }

    .frm-DN input[type="text"],
    .frm-DN input[type="password"],
    .frm-DN input[type="file"] {
        padding: 8px;   
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }

    .frm-DN label {
        font-weight: bold;
    }

    .frm-DN input[type="submit"],
    .frm-DN input[type="reset"] {
        padding: 10px;
        font-size: 15px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 5px;
    }

    .frm-DN input[type="reset"] {
    background-color: #dc3545;
    }

    .frm-DN input[type="submit"]:hover {
        background-color: #218838;
    }

    .frm-DN input[type="reset"]:hover {
        background-color: #c82333;
    }
</style>
<body>
    <div class="frm-DN">
        <h2>ĐĂNG NHẬP</h2>
        <form action="#" method="POST">
            Tên người dùng: <input type="text" name="txtName" required><br>
            Mật khẩu: <input type="password" name="txtPass" required><br>
            <input type="submit" name="btnSub" value="Đăng nhập">
            <input type="reset" name="btnRe" value="Nhập lại">
        </form>
    </div>


    <?php
    if (isset($_REQUEST["btnSub"])) {
        include_once("Controller/cNguoiDung.php");
        $p = new cNguoiDung();
        $table = $p->cDN($_REQUEST["txtName"], $_REQUEST["txtPass"]);
        $_SESSION["gender"] = ($_SESSION["gender"] == 1) ? "chị" : "anh";
        if ($table == true) {
            echo "<script>alert('Chào mừng " . $_SESSION["gender"] . " " . $_SESSION["fullname"] . " đã đăng nhập thành công!'); window.location.href='index.php';</script>";
            //header("refresh: 0; url=index.php");
        } else {
            echo "<script>alert('Đăng nhập thất bại!')</script>";
        }
    }
    ?>
</body>

</html>