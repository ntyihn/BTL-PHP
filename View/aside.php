<style>
    h4 a{
        text-decoration: none;
    }
</style>
<?php
    include_once("Controller/cSanPham.php");
    $p = new cSanPham();
    $table = $p->cLayLoaiSanPham();
    if($table == -2){
        echo "Đã xảy ra lỗi. Vui lòng thử lại.";
    }
    elseif($table == -1){
        echo "Không có dữ liệu.";
    }
    else{
        while($r = $table->fetch_assoc()){
            echo "<h4><a href=index.php?loai=".$r["idloai"].">".$r["tenloai"]."</a></h4>";
        }
    }

?>