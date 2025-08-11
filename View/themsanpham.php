<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .frm-themsp {
        width: 500px;
        margin: 30px auto;
        padding: 25px;
        background-color: #f9f9f9;
        border: 2px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .frm-themsp h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .frm-themsp label {
        display: block;
        margin-top: 10px;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    .frm-themsp input[type="text"],
    .frm-themsp input[type="number"],
    .frm-themsp input[type="file"],
    .frm-themsp select {
        width: 100%;
        padding: 8px 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
        box-sizing: border-box;
    }

    /* Nút THÊM và NHẬP LẠI */
    .frm-themsp input[type="submit"],
    .frm-themsp input[type="reset"] {
        width: 48%;
        padding: 10px;
        margin-top: 15px;
        font-size: 14px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        color: #fff;
    }

    .frm-themsp input[type="submit"] {
        background-color: #28a745;
        /* xanh lá */

    }

    .frm-themsp input[type="submit"]:hover {
        background-color: #218838;
    }

    .frm-themsp input[type="reset"] {
        background-color: #dc3545;
        /* đỏ */
    }

    .frm-themsp input[type="reset"]:hover {
        background-color: #c82333;
    }
</style>

<body>
    <div class="frm-themsp">
        <form action="#" method="POST" enctype="multipart/form-data">
            <h2>THÊM SẢN PHẨM</h2>
            <label for="tensp">Tên sản phẩm: </label>
            <input type="text" name="tensp" required><br>
            <label for="giagoc">Giá gốc: </label>
            <input type="number" name="giagoc" min=1 required><br>
            <label for="giaban">Giá bán</label>
            <input type="number" name="giaban" min=1 required><br>
            <label for="hinhanh">Hình ảnh: </label>
            <input type="file" name="hinhanh" required><br>
            <label for="soluongton">Số lượng tồn</label>
            <input type="number" name="soluongton" min=1 required>


            <label for="idloai">Loại sản phẩm</label>
            <?php
            include_once("Controller/cSanPham.php");
            $p = new cSanPham();
            $kq = $p->cLayLoaiSanPham();
            echo "<select name='idloai'>";
            while ($r = $kq->fetch_assoc()) {
                echo "<option value='" . $r["idloai"] . "'>" . $r["tenloai"] . "</option>";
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
        $kq = $p->cThem($_REQUEST["tensp"], $_FILES["hinhanh"], $_REQUEST["giaban"], $_REQUEST["giagoc"], $_REQUEST["soluongton"], $_REQUEST["idloai"]);
        if ($kq) {
            echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href='admin.php?page=xemsp';</script>";
            //header("refresh: 0; url='admin.php?page=xemsp'");
        } else {
            echo "<script>alert('Thêm sản phẩm thất bại!')</script>";
        }
    }
    ?>

</body>

</html>