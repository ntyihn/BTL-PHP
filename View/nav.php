<div class="menu-header">
    <?php
    echo "<a href='index.php'>TRANG CHỦ | </a>";
    if (isset($_SESSION["dangnhap"]) && $_SESSION["dangnhap"] == true) {
        if($_SESSION["dangnhap"] > 1){ // >1 là vai trò của nhanvien và quanly
            echo "<a href='admin.php'>QUẢN LÝ | </a>";
        }
        echo "<a href='index.php?page=dangxuat'>ĐĂNG XUẤT | </a>";
        echo "<span class='welcome'>Chào mừng " . $_SESSION["gender"] . " " . $_SESSION["fullname"] . "! </span>";
        echo "<img src='IMG/".$_SESSION["avatar"]."' width='30px' height='30px' alt='".$_SESSION["fullname"]."'>";

    } else {
        echo "<a href='index.php?page=dangky'>ĐĂNG KÝ | </a>";
        echo "<a href='index.php?page=dangnhap'>ĐĂNG NHẬP | </a>";
    }
    ?>
</div>