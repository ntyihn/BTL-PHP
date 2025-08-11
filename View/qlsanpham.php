<style>
    table {
        width: 95%;
        margin: 30px auto;
        border-collapse: collapse;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 12px 15px;
        text-align: center;
    }

    th {
        background-color: #4da6ff;
        color: white;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #e0f0ff;
    }

    td img {
        border-radius: 4px;
        transition: transform 0.3s ease;
    }

    td img:hover {
        transform: scale(1.2);
    }

    /* Cột thao tác */
    td:last-child {
        color: #007acc;
        font-weight: bold;
        cursor: pointer;
    }

    td:last-child:hover {
        text-decoration: underline;
    }
</style>

<?php
include_once("Controller/cSanPham.php");
$p = new cSanPham();
if(isset($_REQUEST["btnTimKiem"])){
    $table = $p->cTimKiem($_REQUEST["txtTimKiem"]);
}else{
    $table = $p->cLayTatCaSanPham();
}

if ($table == -2) {
    echo "Đã xảy ra lỗi. Vui lòng thử lại!"; // Lỗi kết nối
} elseif ($table == -1) {
    echo "Không có dữ liệu!";
} else {
    echo "<table>";
    echo "<tr>";
    echo "<th>STT</th>";
    echo "<th>Tên sản phẩm</th>";
    echo "<th>Hình ảnh</th>";
    echo "<th>Giá gốc</th>";
    echo "<th>Giá bán</th>";
    echo "<th>Loại sản phẩm</th>";
    echo "<th>Thao tác</th>";
    echo "</tr>";

    $dem = 1;
    while ($r = $table->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $dem . "</td>";
        echo "<td>" . $r["tensp"] . "</td>";
        echo "<td><img src='IMG/" . $r["hinhanh"] . "' width='50px' height='50px' alt=''></td>";
        echo "<td>" . number_format($r["giagoc"], 0, ",", ".") . "</td>";
        echo "<td>" . number_format($r["giaban"], 0, ",", ".") . "</td>";
        echo "<td>" . $r["tenloai"] . "</td>"; // Muốn lấy được tên loại phải join 2 bảng sanpham và loaisanpham với nhau
        
        echo "<td><a href='?page=suasp&id=".$r["idsp"]."'>Sửa |</a>
        <a href='?page=xoasp&id=".$r["idsp"]."' onclick='return confirm(\"Bạn thật sự muốn xóa?\")'>Xóa</a></td>";
        
        echo "</tr>";
        $dem++;
    }
    echo "</table>";
}
?>