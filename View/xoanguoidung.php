<?php
    include_once("Controller/cSanPham.php");
    $p = new cSanPham();
    $kq = $p->cXoaND($_REQUEST["id"]); // Bat tren url
    if($kq){
        echo "<script>alert('Xóa người dùng thành công!'); window.location.href='admin.php?page=xemnd'</script>";
    }
    else{
        echo "<script>alert('Xóa người dùng thất bại!'); window.location.href='admin.php?page=xemnd'</script>";
    }
?>