<?php 
    require_once 'config.php';
    
    $ma_monan = $_POST['ma'];
    $ten_monan = $_POST['name'];
    $money = $_POST['money'];
    $buoi = $_POST['buoi'];
    $day = $_POST['day'];
    $mota = $_POST['mota'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];
    $hinhanh = $_FILES['hinhanh']['name'];
    $hinhanh_tmp = $_FILES['hinhanh']['tmp_name'];

    if(isset($_POST['add'])){
        $query = 'insert into tbl_monan(ma_monan, ten_monan, gia_tien, 
        buoi, thu, mota, tonkho, tinhtrang, hinhanh)
        values("'.$ma_monan.'", "'.$ten_monan.'", "'.$money.'", 
        "'.$buoi.'", "'.$day.'", "'.$mota.'", "'.$stock.'", 
        "'.$status.'", "'.$hinhanh.'")';

        mysqli_query($mysqli, $query);
        move_uploaded_file($hinhanh_tmp, 'uploads/'. $hinhanh);

        header('Location: products.php');
    }else{
        $id_mon = $_GET['idsp'];
        $sql_xoa = 'Delete from tbl_monan where id_monan = "'.$id_mon.'"';
        mysqli_query($mysqli, $sql_xoa);
        header('Location: products.php');
    }

?>