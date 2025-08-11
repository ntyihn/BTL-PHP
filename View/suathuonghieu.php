<?php
include_once("Controller/cSanPham.php");
$id = $_REQUEST["id"];
$p = new cSanPham();
$kq = $p->cLay01TH($id);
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
    .frm-suath {
        width: 400px;
        margin: 50px auto;
        padding: 25px 30px;
        background-color: #fefefe;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .frm-suath h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 20px;
    }

    .frm-suath label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #444;
    }

    .frm-suath input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 18px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 15px;
    }

    .frm-suath input[type="submit"],
    .frm-suath input[type="reset"] {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        color: white;
        cursor: pointer;
        font-weight: bold;
        margin-right: 10px;
        font-size: 15px;
        transition: background-color 0.3s ease;
    }

    /* Nút SỬA - màu xanh lá */
    .frm-suath input[type="submit"] {
        background-color: #28a745;
    }

    .frm-suath input[type="submit"]:hover {
        background-color: #218838;
    }

    /* Nút NHẬP LẠI - màu đỏ */
    .frm-suath input[type="reset"] {
        background-color: #dc3545;
    }

    .frm-suath input[type="reset"]:hover {
        background-color: #c82333;
    }
</style>

<body>
    <div class="frm-suath">
        <form action="#" method="POST" enctype="multipart/form-data">
            <h2>SỬA THƯƠNG HIỆU</h2>
            <label for="tenth">Tên thương hiệu: </label>
            <input type="text" name="tenth" value="<?php echo $sp["tenth"] ?>" required><br>

            <input type="submit" name="btnSub" value="SỬA">
            <input type="reset" name="btnRe" value="NHẬP LẠI">
        </form>
    </div>

    <?php
    if (isset($_REQUEST["btnSub"])) {
        include_once("Controller/cSanPham.php");
        $p = new cSanPham();
        $kq = $p->cSuaTH($id, $_REQUEST["tenth"]);
        if ($kq) {
            echo "<script>alert('Sửa thương hiệu thành công!'); window.location.href='admin.php?page=xemth';</script>";
        } else {
            echo "<script>alert('Sửa thương hiệu thất bại!')</script>";
        }
    }
    ?>
</body>

</html>