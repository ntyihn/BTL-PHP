<?php
include_once("Controller/cSanPham.php");
$id = $_REQUEST["id"];
$p = new cSanPham();
$kq = $p->cLay01SP($id);
if ($kq == -2) {
    echo "Đã xảy ra lỗi. Vui lòng thử lại!"; // Lỗi kết nối
} elseif ($kq == -1) {
    echo "Không có dữ liệu!";
} else {
    $sp = $kq->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .frm-suasp {
        width: 500px;
        margin: 30px auto;
        padding: 25px;
        background-color: #f9f9f9;
        border: 2px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .frm-suasp h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .frm-suasp form label {
        display: block;
        margin-top: 10px;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    .frm-suasp input[type="text"],
    .frm-suasp input[type="number"],
    .frm-suasp input[type="file"],
    .frm-suasp select {
        width: 100%;
        padding: 8px 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
        font-size: 14px;
    }

    .frm-suasp img {
        display: block;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .frm-suasp input[type="submit"],
    .frm-suasp input[type="reset"] {
        width: 48%;
        padding: 10px;
        margin-top: 15px;
        font-weight: bold;
        font-size: 14px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        color: #fff;
    }

    .frm-suasp input[type="submit"] {
        background-color: #28a745;
    }

    .frm-suasp input[type="reset"] {
        background-color: #dc3545;
    }

    .frm-suasp input[type="submit"]:hover {
        background-color: #218838;
    }

    .frm-suasp input[type="reset"]:hover {
        background-color: #c82333;
    }
</style>

<body>
    <div class="frm-suasp">
        <form action="#" method="POST" enctype="multipart/form-data">
            <h2>SỬA SẢN PHẨM</h2>
            <label for="tensp">Tên sản phẩm: </label>
            <input type="text" name="tensp" value="<?php echo $sp["tensp"] ?>" required><br>
            <label for="giagoc">Giá gốc: </label>
            <input type="number" name="giagoc" value="<?php echo $sp["giagoc"] ?>" min=1 required><br>
            <label for="giaban">Giá bán</label>
            <input type="number" name="giaban" min=1 value="<?php echo $sp["giaban"] ?>" required><br>

            <label for="hinhcu">Ảnh hiện tại: </label>
            <input type="hidden" name="hinhcu" value="<?php echo basename($sp["hinhanh"]); ?>"><br>
            <img src="IMG/<?php echo $sp["hinhanh"] ?>" width="100px">

            <label for="hinhanh">Đổi hình ảnh: </label>
            <input type="file" name="hinhanh"><br>

            <label for="soluongton">Số lượng tồn</label>
            <input type="number" name="soluongton" value="<?php echo $sp["soluongton"] ?>" min=1 required>


            <label for="idloai">Loại sản phẩm</label>
            <?php
            include_once("Controller/cSanPham.php");
            $p = new cSanPham();
            $kq = $p->cLayLoaiSanPham();
            echo "<select name='idloai'>";
            while ($r = $kq->fetch_assoc()) {
                if ($r["idloai"] == $sp["idloai"]) {
                    echo "<option value='" . $r["idloai"] . "' selected>" . $r["tenloai"] . "</option>";
                } else {
                    echo "<option value='" . $r["idloai"] . "'>" . $r["tenloai"] . "</option>";
                }
            }
            echo "</select><br>";
            ?>
            <input type="submit" name="btnSub" value="SỬA">
            <input type="reset" name="btnRe" value="NHẬP LẠI">
        </form>
    </div>

    <?php
    if (isset($_REQUEST["btnSub"])) {
        include_once("Controller/cSanPham.php");
        $p = new cSanPham();
        $kq = $p->cSua($id, $_REQUEST["tensp"], $_FILES["hinhanh"], $_REQUEST["giaban"], $_REQUEST["giagoc"], $_REQUEST["soluongton"], $_REQUEST["idloai"], $_FILES["hinhanh"], $_REQUEST["hinhcu"]);
        if ($kq) {
            echo "<script>alert('Sửa sản phẩm thành công!'); window.location.href='admin.php?page=xemsp';</script>";
        } else {
            echo "<script>alert('Sửa sản phẩm thất bại!')</script>";
        }
    }
    ?>

</body>

</html>