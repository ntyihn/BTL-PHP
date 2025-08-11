<?php
session_start();
error_reporting(E_ALL & ~E_NOTICE);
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

    nav a{
        color: white;
        text-decoration: none;
        font-weight: bold;
    }
    aside {
        float: left;
        width: 20%;
        min-height: 1500px;
        background-color: #e6e6e6;
        padding: 20px;
        line-height: 2.5;
        text-align: center;
        box-shadow: inset -1px 0 2px rgba(0, 0, 0, 0.05);
        border-right: 1px solid #ccc;
    }

    section {
        float: left;
        width: 80%;
        min-height: 1500px;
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
        <img src="IMG/banner.jpg" alt="" width="100%" height="250px">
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
        <?php
        include_once("View/aside.php");
        ?>
    </aside>
    <section>
        <?php
        if (isset($_REQUEST["page"])) {
            $page = $_REQUEST["page"];
            switch ($page) {
                case "dangnhap":
                    include_once("View/dangnhap.php");
                    break;
                case "dangky": 
                    include_once("View/dangky.php"); 
                    break;
                case "dangxuat":
                    include_once("View/dangxuat.php");
                    break;
                default:
                    include_once("View/sanpham.php");
            }
        } else {
            include_once("View/sanpham.php");
        }
        ?>
    </section>
    <footer>
        22680161 - Nguyen Thi Yen Nhi
    </footer>
</body>

</html>