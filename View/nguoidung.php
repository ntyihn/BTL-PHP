<style>
    table {
        width: 80%;
        margin: 40px auto;
        border-collapse: collapse;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #e6f2ff;
    }

    /* Cột thao tác */
    td:last-child {
        color: #007acc;
        font-weight: bold;
        cursor: pointer;
    }

    td:last-child a {
        text-decoration: none;
        margin: 0 5px;
        font-weight: bold;
    }

    td:last-child a:first-child {
        color: green;
    }

    td:last-child a:last-child {
        color: red;
    }

    td:last-child a:hover {
        text-decoration: underline;
    }
</style>

<?php
include_once("Controller/cNguoiDung.php");
$p = new cNguoiDung();
$table = $p->cQuanLyNguoiDung();
if ($table == -2) {
    echo "Đã xảy ra lỗi. Vui lòng thử lại!"; // Lỗi kết nối
} elseif ($table == -1) {
    echo "Không có dữ liệu!";
} else {
    echo "<table>";
    echo "<tr>";
    echo "<th>Mã người dùng</th>";
    echo "<th>Tên người dùng</th>";
    echo "<th>Họ tên</th>";
    echo "<th>Giới tính</th>";
    echo "<th>Thao tác</th>";
    echo "</tr>";
    $dem = 1;
    while ($r = $table->fetch_assoc()) {
        $r["gender"] = $r["gender"] == 1 ? "Nữ" : "Nam"; //Chuyển dạng số 0,1 sang chữ 
        echo "<tr>";
        echo "<td>" . $dem . "</td>";
        echo "<td>" . $r["username"] . "</td>";
        echo "<td>" . $r["fullname"] . "</td>";
        echo "<td>" . $r["gender"] . "</td>";
        echo "<td><a href='?page=suand&id=".$r["ID"]."'>Sửa |</a>
        <a href='?page=xoand&id=".$r["ID"]."' onclick='return confirm(\"Bạn thật sự muốn xóa?\")'>Xóa</a></td>";
        echo "</tr>";
        $dem++;
    }
    echo "</table>";
}
?>