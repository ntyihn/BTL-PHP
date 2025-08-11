<style>
    /* Reset cơ bản */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }

    /* Bảng sản phẩm */
    table {
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        text-align: center;
    }

    td {
        padding: 15px;
        vertical-align: top;
    }

    td img {
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    td img:hover {
        transform: scale(1.1);
    }

    /* Thông tin sản phẩm */
    td {
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 10px;
        width: 18%;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    td:hover {
        background-color: #eef7ff;
    }

    /* Giá sản phẩm */
    td br+br+br {
        font-weight: bold;
        color: #d90000;
    }
</style>

<?php
include_once("Controller/cSanPham.php");
$p = new cSanPham();
if (isset($_REQUEST["loai"])) {
    $table = $p->cLoai($_REQUEST["loai"]);
} elseif (isset($_REQUEST["btnTimKiem"])) {
    $table = $p->cTimKiem($_REQUEST["txtTimKiem"]);
} else {
    $table = $p->cLayTatCaSanPham();
}

if ($table == -2) {
    echo "Đã xảy ra lỗi. Vui lòng thử lại.";
} elseif ($table == -1) {
    echo "Không có dữ liệu.";
} else {
    echo "<table>";
    $dem = 1;
    echo "<tr>";
    while ($r = $table->fetch_assoc()) {
        if ($dem > 5) {
            $dem = 1;
            echo "<tr></tr>";
        }
        echo "<td>";
        echo "<img src='IMG/" . $r["hinhanh"] . "' alt='' width='100px' height='100px'><br>";
        echo $r["tensp"] . "<br>";
        echo number_format($r["giaban"], 0, ",", ".") . "<br>";
        echo "</td>";
        $dem++;
    }
    echo "</tr>";
    echo "</table>";
}
?>