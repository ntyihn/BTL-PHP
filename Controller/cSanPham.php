<?php
include_once("Modal/mSanPham.php");
include_once("cUpload.php");
class cSanPham
{
    public function cLayTatCaSanPham()
    {
        $p = new mSanPham();
        $table = $p->mLayTatCaSanPham();
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }

    // Lấy loại sản phẩm
    public function cLayLoaiSanPham()
    {
        $p = new mSanPham();
        $table = $p->mLayLoaiSanPham();
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }

    public function cLoai($loai)
    {
        $p = new mSanPham();
        $table = $p->mLoai($loai);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }

    public function cTimKiem($tukhoa)
    {
        $p = new mSanPham();
        $table = $p->mTimKiem($tukhoa);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }

    public function cLayThuongHieu()
    {
        $p = new mSanPham();
        $table = $p->mLayThuongHieu();
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }

    // Lấy thương hiệu ở form thêm sản phẩm
    public function cThuongHieu()
    {
        $p = new mSanPham();
        $table = $p->mThuongHieu();
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }

    // Thêm sản phẩm
    public function cThem($tensp, $hinhanh, $giaban, $giagoc, $soluongton, $idloai)
    {
        $img = "";
        if ($hinhanh["tmp_name"] != "") {
            $pu = new cUpload();
            $kq = $pu->uploadHinh($hinhanh, $tensp, $img);
            if (!$kq) {
                return false;
            }
        }

        $p = new mSanPham();
        $table = $p->mThem($tensp, $img, $giaban, $giagoc, $soluongton, $idloai); // Chỉ thay đổi thằng $img
        if ($table == false) {
            return -2;
        } else {
            return $table;
        }
    }

    // Sửa sản phẩm
    public function cLay01SP($idsp)
    {
        $p = new mSanPham();
        $table = $p->mLay01SP($idsp);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }

    public function cSua($idsp, $tensp, $hinhanh, $giaban, $giagoc, $soluongton, $idloai, $file, $hinhcu)
    {
        $img = "";
        if ($hinhanh["tmp_name"] != "") {
            $pu = new cUpload();
            $kq = $pu->uploadHinh($hinhanh, $tensp, $img);
            if (!$kq) {
                return false;
            }
        } else {
            $img = $hinhcu;
        }

        $p = new mSanPham();
        $table = $p->mSua($idsp, $tensp, $img, $giaban, $giagoc, $soluongton, $idloai); // Chỉ thay đổi thằng $img
        return $table;
    }

    // Xóa sản phẩm
    public function cXoa($idsp)
    {
        $p = new mSanPham();
        $table = $p->mXoa($idsp);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            return $table;
        }
    }

    // Thêm thương hiệu
    public function cThemTH($tenth)
    {
        $p = new mSanPham();
        return $p->mThemTH($tenth); 
    }
    // Sửa thương hiệu
    public function cLay01TH($idth)
    {
        $p = new mSanPham();
        $table = $p->mLay01TH($idth);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }
    public function cSuaTH($idsp, $tensp)
    {
        $p = new mSanPham();
        $table = $p->mSuaTH($idsp, $tensp);
        return $table;
    }
    // Xóa thương hiệu
    public function cXoaTH($idth)
    {
        $p = new mSanPham();
        $table = $p->mXoaTH($idth);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            return $table;
        }
    }

    // Thêm người dùng
     public function cThemND($username, $password, $fullname, $gender, $avatar, $idrole) {
        $img = "";
        if ($avatar["tmp_name"] != "") {
            $pu = new cUpload();
            $kq = $pu->uploadHinh($avatar, $username, $img);
            if (!$kq) {
                return false;
            }
        }

        $p = new mSanPham();
        $table = $p->mThemND($username, $password, $fullname, $gender, $img, $idrole);
        if ($table == false) {
            return -2;
        } else {
            return $table;
        }
    }
    // Lấy vai trò ở form thêm người dùng
    public function cLayVaiTro()
    {
        $p = new mSanPham();
        $table = $p->mLayVaiTro();
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }
    // Sửa người dùng
     public function cLayND($ID)
    {
        $p = new mSanPham();
        $table = $p->mLayND($ID);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            if ($table->num_rows > 0) {
                return $table;
            } else {
                return -1; // Không có dữ liệu
            }
        }
    }
    public function cSuaND($ID, $username, $password, $fullname, $gender, $avatar, $idrole, $file, $hinhcu)
    {
        $img = "";
        if ($avatar["tmp_name"] != "") {
            $pu = new cUpload();
            $kq = $pu->uploadHinh($avatar, $username, $img);
            if (!$kq) {
                return false;
            }
        } else {
            $img = $hinhcu;
        }

        $p = new mSanPham();
        $table = $p->mSuaND($ID, $username, $password, $fullname, $gender, $img, $idrole); // Chỉ thay đổi thằng $img
        return $table;
    }
    // Xóa người dùng
    public function cXoaND($ID)
    {
        $p = new mSanPham();
        $table = $p->mXoaND($ID);
        if ($table == false) {
            return -2; // Lỗi kết nối
        } else {
            return $table;
        }
    }
}
?>
