<?php
    include_once("Controller/cSanPham.php");
    $p = new cSanPham();
    $kq = $p->cXoa($_REQUEST["id"]); // Bat tren url
    if($kq){
        echo "<script>alert('Xóa sản phẩm thành công!'); window.location.href='admin.php?page=xemsp'</script>";
    }
    else{
        echo "<script>alert('Xóa sản phẩm thất bại!'); window.location.href='admin.php?page=xemsp'</script>";
    }
?>