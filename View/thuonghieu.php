<style>
    table {
        width: 60%;
        margin: 40px auto;
        border-collapse: collapse;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    th,
    td {
        padding: 14px 20px;
        border: 1px solid #ddd;
        text-align: center;
    }

    th {
        background-color: #4da6ff;
        color: white;
        font-size: 16px;
    }

    tr:nth-child(even) {
        background-color: #f4f7fb;
    }

    tr:hover {
        background-color: #e0f0ff;
    }

    /* Cột thao tác */
    td:last-child {
        font-weight: bold;
        color: #007acc;
        cursor: pointer;
    }

    td:last-child:hover {
        text-decoration: underline;
    }
</style>
<?php
include_once("Controller/cSanPham.php");
$p = new cSanPham();
$table = $p->cLayThuongHieu();
if ($table == -2) {
    echo "Đã xảy ra lỗi. Vui lòng thử lại!"; // Lỗi kết nối
} elseif ($table == -1) {
    echo "Không có dữ liệu!";
} else {
    echo "<table>";
    echo "<tr>";
    echo "<th>Mã thương hiệu</th>";
    echo "<th>Tên thương hiệu</th>";
    echo "<th>Thao tác</th>";
    echo "</tr>";
    $dem = 1;
    while ($r = $table->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $dem . "</td>";
        echo "<td>" . $r["tenth"] . "</td>";
         echo "<td><a href='?page=suath&id=".$r["idth"]."'>Sửa |</a>
        <a href='?page=xoath&id=".$r["idth"]."' onclick='return confirm(\"Bạn thật sự muốn xóa?\")'>Xóa</a></td>";
        echo "</tr>";
        $dem++;
    }
    echo "</table>";
}
?>