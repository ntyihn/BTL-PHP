<?php
    include_once("Modal/mKetNoi.php");
    class mSanPham{
        public function mLayTatCaSanPham(){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM sanpham S JOIN loaisanpham L ON S.idloai = L.idloai ORDER BY S.idsp"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Lấy loại sản phẩm
        public function mLayLoaiSanPham(){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM loaisanpham";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Lấy theo loại
        public function mLoai($loai){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM sanpham WHERE idloai = '$loai'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Tìm kiếm
        public function mTimKiem($tukhoa){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM sanpham S JOIN loaisanpham L ON S.idloai = L.idloai WHERE tensp LIKE '%$tukhoa%'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Quản lý thương hiệu
        public function mLayThuongHieu(){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM thuonghieu"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Thương hiệu ở form thêm sản phẩm
        public function mThuongHieu(){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM thuonghieu"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Thêm sản phẩm
        public function mThem($tensp, $hinhanh, $giagoc, $giaban, $soluongton, $idloai){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "INSERT INTO sanpham(tensp, hinhanh, giagoc, giaban, soluongton, idloai) 
                VALUES(N'$tensp', '$hinhanh', '$giagoc', '$giaban', '$soluongton', '$idloai')"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Sửa sản phẩm
        public function mLay01SP($idsp){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM sanpham WHERE idsp = '$idsp'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        public function mSua($idsp, $tensp, $hinhanh, $giagoc, $giaban, $soluongton, $idloai){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){ 
                $laysp = "UPDATE sanpham SET tensp = N'$tensp', hinhanh = '$hinhanh', giagoc = '$giagoc', giaban = '$giaban', soluongton = '$soluongton', idloai = '$idloai'
                WHERE idsp = '$idsp'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Xóa sản phẩm
        public function mXoa($idsp){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "DELETE FROM sanpham WHERE idsp = '$idsp'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }


        // Thêm thương hiệu
        public function mThemTH($tenth){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "INSERT INTO thuonghieu(tenth) VALUES(N'$tenth')"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        // Sửa thương hiệu
        public function mLay01TH($idth){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM thuonghieu WHERE idth = '$idth'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        public function mSuaTH($idth, $tenth){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){ 
                $laysp = "UPDATE thuonghieu SET tenth= N'$tenth' WHERE idth = '$idth'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        // Xóa thương hiệu
         public function mXoaTH($idth){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "DELETE FROM thuonghieu WHERE idth = '$idth'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Thêm người dùng
        public function mThemND($username, $password, $fullname, $gender, $avatar, $idrole){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "INSERT INTO user(username, password, fullname, gender, avatar, idrole) 
                VALUES(N'$username', '$password', '$fullname', '$gender', '$avatar', '$idrole')"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        // Lấy vai trò ở form thêm người dùng
        public function mLayVaiTro(){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM vaitro"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        // Sửa người dùng
        public function mLayND($ID){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM user WHERE ID = '$ID'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        public function mSuaND($ID, $username, $password, $fullname, $gender, $avatar, $idrole){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){ 
                $laysp = "UPDATE user SET username= N'$username', password='$password', fullname=N'$fullname', gender='$gender', avatar='$avatar', idrole='$idrole' WHERE ID = '$ID'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        // Xóa người dùng
         public function mXoaND($ID){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "DELETE FROM user WHERE ID = '$ID'";
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }


    }
?>