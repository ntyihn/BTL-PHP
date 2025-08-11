<?php
    session_start();
    error_reporting(E_ALL & ~E_NOTICE);
    // Vai trò được xem trang này: 1,2
    if(!isset($_SESSION["dangnhap"])){
        echo "<script>alert('Bạn không có quyền truy cập vào trang này.')</script>";
        header("refresh: 0; url=index.php?page=dangnhap");
    } else{
        if($_SESSION["dangnhap"] == 1){ // 1 là khách hàng
            echo "<script>alert('Bạn không có quyền truy cập vào trang này.')</script>";
            header("refresh: 0; url=index.php");
        }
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
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background-color: #f4f7f9;
    }

    nav {
        background-color: #4da6ff;
        color: white;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    nav .timkiem {
        display: inline-block;
    }

    nav .timkiem input[type="text"] {
        padding: 6px 10px;
        border: none;
        border-radius: 5px;
    }

    nav a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    aside {
        float: left;
        width: 20%;
        min-height: 500px;
        background-color: #e6e6e6;
        padding: 20px;
        line-height: 2.5;
        text-align: center;
        box-shadow: inset -1px 0 2px rgba(0, 0, 0, 0.05);
        border-right: 1px solid #ccc;
    }

    aside ul li {
        list-style-type: none;
    }

    section {
        float: left;
        width: 80%;
        min-height: 500px;
        background-color: white;
        padding: 30px;
        line-height: 2.5;
        text-align: left;
        box-shadow: inset 1px 0 2px rgba(0, 0, 0, 0.05);
    }

    footer {
        clear: both;
        background-color: #4da6ff;
        color: white;
        text-align: center;
        line-height: 50px;
        height: 50px;
        margin-top: 20px;
        box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
    }


    .menu-admin {
        width: 250px;
        background-color: #e6f0fa;
        padding: 20px;
        font-family: 'Segoe UI', sans-serif;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .menu-admin ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu-admin li {
        margin-bottom: 25px;
    }

    .menu-admin li span {
        display: block;
        font-weight: bold;
        color: #0a3d62;
        margin-bottom: 10px;
        font-size: 16px;
        border-left: 4px solid #0a3d62;
        padding-left: 8px;
    }

    .menu-admin a {
        display: block;
        text-decoration: none;
        color: #007bff;
        padding: 6px 10px;
        border-radius: 5px;
        font-size: 18px;
        margin-bottom: 5px;
        transition: all 0.2s ease-in-out;
    }

    .menu-admin a:hover {
        background-color: #d0e7ff;
        color: #0056b3;
    }

    /* Active (nếu muốn làm nổi link đang chọn) */
    .menu-admin a.active {
        background-color: #007bff;
        color: #fff;
        font-weight: bold;
    }

    /* Responsive design */
    @media screen and (max-width: 768px) {

        aside,
        section {
            float: none;
            width: 100%;
            min-height: auto;
        }

        nav {
            flex-direction: column;
            align-items: flex-start;
        }

        nav .timkiem {
            margin-top: 10px;
            width: 100%;
        }

        nav .timkiem input[type="text"] {
            width: 100%;
        }
    }
</style>

<body>
    <header>
        <img src="IMG/bannerad.jpg" alt="" width="100%" height="250px">
    </header>
    <nav>
        <?php
        include_once("View/nav.php");
        ?>

        <div class="timkiem">
            <form action="" method="GET">
                <input type="search" name="txtTimKiem">
                <input type="submit" name="btnTimKiem" value="Tìm kiếm">
            </form>
        </div>
    </nav>
    <aside>
        <div class="menu-admin">
            <ul>
                <li>
                    <span>QUẢN LÝ THƯƠNG HIỆU</span>
                    <a href="admin.php?page=xemth">Xem thương hiệu</a>
                    <a href="admin.php?page=themth">Thêm thương hiệu</a>
                </li>
                <li>
                    <span>QUẢN LÝ SẢN PHẨM</span>
                    <a href="admin.php?page=xemsp">Xem sản phẩm</a>
                    <a href="admin.php?page=themsp">Thêm sản phẩm</a>
                </li>
                <li>
                <?php
                // Vai trò xem được trang này là 3
                    if($_SESSION["dangnhap"] == 3){ // Vai trò 3 là admin
                        echo '<span>QUẢN LÝ NGƯỜI DÙNG</span>';
                        echo '<a href="admin.php?page=xemnd">Xem người dùng</a>';
                        echo '<a href="admin.php?page=themnd">Thêm người dùng</a>';
                    }
                ?>     
                </li>
            </ul>
        </div>

    </aside>
    <section>
        <?php
        if (isset($_GET["txtTimKiem"])) {
            include_once("View/qlsanpham.php");
        } else {
            if (isset($_REQUEST["page"])) {
                $page = $_REQUEST["page"];
                switch ($page) {
                    case "xemth":
                        include_once("View/thuonghieu.php");
                        break;
                    case "xemsp":
                        include_once("View/qlsanpham.php");
                        break;
                    case "themsp":
                        include_once("View/themsanpham.php");
                        break;
                    case "suasp":
                        include_once("View/suasanpham.php");
                        break;
                    case "xoasp":
                        include_once("View/xoasanpham.php");
                        break;
                    case "xemnd":
                        include_once("View/nguoidung.php");
                        break;
                    case "themth":
                        include_once("View/themthuonghieu.php");
                        break;
                    case "suath":
                        include_once("View/suathuonghieu.php");
                        break;
                    case "xoath":
                        include_once("View/xoathuonghieu.php");
                        break;
                    case "themnd":
                        include_once("View/themnguoidung.php");
                        break;
                    case "suand":
                        include_once("View/suanguoidung.php");
                        break;
                    case "xoand":
                        include_once("View/xoanguoidung.php");
                        break;
                }
            } else {
                echo "ĐÂY LÀ TRANG ADMIN";
            }
        }
        ?>
    </section>
    <footer>
        22680161 - Nguyen Thi Yen Nhi
    </footer>
</body>

</html>