<?php
    class cUpload{
        
        public function chkType($type){
            if($type == "image/png" || $type == "image/jpg" || $type == "image/jpeg"){
                return true;
            } else{
                return false;
            }
        }

        public function chkSize($size){
            if($size <= 5*1024*1024){
                return true;
            } else{
                return false;
            }
        }

        public function uploadHinh($file, $filename, &$img){
            $size = $file["size"];
            $type = $file["type"];
            $temp = $file["tmp_name"];
            $name = $file["name"];

            if(!$this->chkSize($size)){
                return false;
            }

            if(!$this->chkType($type)){
                return false;
            }

            $folder = "IMG/";
            $dir = pathinfo($name)["dirname"];
            $ext = pathinfo($name)["extension"];
            $img = date("Y-m-d-H-i-s") . $dir .$ext;
            $des = $folder.$img;
            if(move_uploaded_file($temp, $des)){
                return true;
            }
            else{
                return false;
            }
        }
    }
?>