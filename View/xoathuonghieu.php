<?php
    include_once("Controller/cSanPham.php");
    $p = new cSanPham();
    $kq = $p->cXoaTH($_REQUEST["id"]); 
    if($kq){
        echo "<script>alert('Xóa thương hiệu thành công!'); window.location.href='admin.php?page=xemth'</script>";
    }
    else{
        echo "<script>alert('Xóa thương hiệu thất bại!'); window.location.href='admin.php?page=xemth'</script>";
    }
?>