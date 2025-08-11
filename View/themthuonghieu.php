<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .frm-themth {
        width: 400px;
        margin: 50px auto;
        padding: 25px 30px;
        background-color: #f9f9f9;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .frm-themth h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .frm-themth label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #444;
    }

    .frm-themth input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 18px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .frm-themth input[type="submit"],
    .frm-themth input[type="reset"] {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        color: white;
        cursor: pointer;
        font-weight: bold;
        margin-right: 10px;
        transition: background-color 0.3s ease;
    }

    /* Nút "THÊM" - màu xanh lá */
    .frm-themth input[type="submit"] {
        background-color: #28a745;
    }

    .frm-themth input[type="submit"]:hover {
        background-color: #218838;
    }

    /* Nút "NHẬP LẠI" - màu đỏ */
    .frm-themth input[type="reset"] {
        background-color: #dc3545;
    }

    .frm-themth input[type="reset"]:hover {
        background-color: #c82333;
    }
</style>

<body>
    <div class="frm-themth">
        <form action="#" method="POST" enctype="multipart/form-data">
            <h2>THÊM THƯƠNG HIỆU</h2>
            <label for="tenth">Tên thương hiệu: </label>
            <input type="text" name="tenth" required><br>

            <input type="submit" name="btnSub" value="THÊM">
            <input type="reset" name="btnRe" value="NHẬP LẠI">

        </form>
    </div>

    <?php
    if (isset($_REQUEST["btnSub"])) {
        include_once("Controller/cSanPham.php");
        $p = new cSanPham();
        $kq = $p->cThemTH($_REQUEST["tenth"]);
        if ($kq) {
            echo "<script>alert('Thêm thương hiệu thành công!'); window.location.href='admin.php?page=xemth';</script>";
            //header("refresh: 0; url='admin.php?page=xemsp'");
        } else {
            echo "<script>alert('Thêm thương hiệu thất bại!')</script>";
        }
    }
    ?>

</body>

</html>