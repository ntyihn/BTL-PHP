<?php
    include_once("Modal/mNguoiDung.php");
    class cNguoiDung{

        // Đăng nhập
        public function cDN($user, $pass){
            $p = new mNguoiDung();
            $pass = md5($pass);
            $table = $p->mDN($user, $pass);
            if($table->num_rows>0){
                $_SESSION["dangnhap"] = true;
                while($r = $table->fetch_assoc()){
                    $_SESSION["dangnhap"] = $r["idrole"];
                    $_SESSION["gender"] = $r["gender"];
                    $_SESSION["fullname"] = $r["fullname"];
                    $_SESSION["avatar"] = $r["avatar"];
                }
                return true;
            }
            else{
                return false;
            }
        }

        // Hiển thị bảng người dùng
        public function cQuanLyNguoiDung(){
            $p = new mNguoiDung();
            $table = $p->mQuanLyNguoiDung();
            if($table == false){
                return -2; // Lỗi kết nối
            }
            else{
                if($table->num_rows>0){
                    return $table;
                }
                else{
                    return -1; // Không có dữ liệu
                }
            }
        }

        // Đăng ký
        public function cDK($name, $pass, $fullname, $gender, $avatar){
            $p = new mNguoiDung();
            $pass = md5($pass);
            $check = $p->mCheck($name);
            if($check == false){
                return -2; // Lỗi kết nối
            } else{
                if($check->num_rows> 0){
                    return -1; // Tài khoản không tồn tại
                } else{
                    $img = "";
                    if($avatar["tmp_name"] != ""){
                        $pu = new cUpload();
                        $kq = $pu->uploadHinh($avatar, $name, $img);
                        if(!$kq){
                            return -3; // Chưa up ảnh
                        }
                    }
                    $dk = $p->mDK($name, $pass, $fullname, $gender, $img);
                    return 1;
                }
            }
        }
    }
?>