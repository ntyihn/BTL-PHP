<?php
    include_once("mKetNoi.php");
    class mNguoiDung{
        public function mDN($user, $pass){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn == true){
                $dn = "SELECT * FROM user WHERE username = '$user' AND password = '$pass'";
                $table = $conn->query($dn);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }          
        }
        
        public function mQuanLyNguoiDung(){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM user"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }

        // Kiểm tra
        public function mCheck($name){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "SELECT * FROM user WHERE username='$name'"; 
                $table = $conn->query($laysp);
                $p->DongKetNoi($conn);
                return $table;
            }
            else{
                return false;
            }
        }
        
        // Đăng ký tài khoản
        public function mDK($name, $pass, $fullname, $gender, $avatar){
            $p = new mKetNoi();
            $conn = $p->MoKetNoi();
            if($conn){
                $laysp = "INSERT INTO user(username, password, fullname, gender, avatar, idrole) 
                VALUES('$name', '$pass', '$fullname', '$gender', '$avatar', 1)"; 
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