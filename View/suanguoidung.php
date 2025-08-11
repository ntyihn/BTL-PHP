<?php
include_once("Controller/cSanPham.php");
$id = $_REQUEST["id"];
$p = new cSanPham();
$kq = $p->cLayND($id);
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
<body>
    <div class="frm-suasp">
        <form action="#" method="POST" enctype="multipart/form-data">
            <h2>SỬA SẢN PHẨM</h2>
            <label for="username">Tên người dùng: </label>
            <input type="text" name="username" value="<?php echo $sp["username"] ?>" required><br>
            <label for="password">Mật khẩu: </label>
            <input type="text" name="password" value="<?php echo $sp["password"] ?>" required><br>
            <label for="fullname">Họ tên</label>
            <input type="text" name="fullname" value="<?php echo $sp["fullname"] ?>" required><br>

            <label for="hinhcu">Ảnh hiện tại: </label>
            <input type="hidden" name="hinhcu" value="<?php echo basename($sp["avatar"]); ?>"><br>
            <img src="IMG/<?php echo $sp["avatar"] ?>" width="100px">

            <label for="avatar">Đổi hình ảnh: </label>
            <input type="file" name="avatar"><br>

            <label for="idrole">Vai trò</label>
            <?php
            include_once("Controller/cSanPham.php");
            $p = new cSanPham();
            $kq = $p->cLayVaiTro();
            echo "<select name='idrole'>";
            while ($r = $kq->fetch_assoc()) {
                if ($r["idrole"] == $sp["idrole"]) {
                    echo "<option value='" . $r["idrole"] . "' selected>" . $r["tenrole"] . "</option>";
                } else {
                    echo "<option value='" . $r["idrole"] . "'>" . $r["tenrole"] . "</option>";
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
        $kq = $p->cSuaND($id, $_REQUEST["username"], $_FILES["password"], $_REQUEST["fullname"], $_REQUEST["hinhcu"], $_FILES["avatar"], $_REQUEST["idrole"], $_FILES["hinhanh"], $_REQUEST["hinhcu"]);
        if ($kq) {
            echo "<script>alert('Sửa người dùng thành công!'); window.location.href='admin.php?page=xemnd';</script>";
        } else {
            echo "<script>alert('Sửa người dùng thất bại!')</script>";
        }
    }
    ?>
</body>
</html>