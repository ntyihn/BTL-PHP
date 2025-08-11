<?php
    class mKetNoi{
        public function MoKetNoi(){
            $host = "localhost";
            $user = "nhinguyen";
            $pass = "123456";
            $db = "dbhe";
            return mysqli_connect($host, $user, $pass, $db);
        }
        
        public function DongKetNoi($conn){
            $conn->close();
        }
    }
?>