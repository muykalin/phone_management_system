


<?php

    include'include/connectDB.php';

    if(isset($_REQUEST['btnSubmit'])){
        $name = $_REQUEST['name'];
        $price = $_REQUEST['price'];
        $brand = $_REQUEST['brand'];
        $color = $_REQUEST['color'];
        $date = $_REQUEST['date'];
        $img =  $_FILES['image']['name'];
        $txtImageTmp = $_FILES['image']['tmp_name'];
        $randomImg = date("Y_m_d_H_i_s_").rand()."_" . $img;
        
        if(empty($img)){
            $sqlInsert = "INSERT INTO `tbl_product`(`id`, `name`, `price`, `brand`, `color`,`date`,`img`) VALUES ('','$name','$price','$brand','$color','$date','no_img.png')";
        }else{
             $sqlInsert = "INSERT INTO `tbl_product`(`id`, `name`, `price`, `brand`, `color`,`date`,`img`) VALUES ('','$name','$price','$brand','$color','$date','$randomImg')";
             move_uploaded_file($txtImageTmp, 'images/'.$randomImg);
        }
// ------------------------
        if($name&&$price&&$date){
            if($connectDB->query($sqlInsert)){
                header('Location: index.php?sms=1');
            }     
        }else{
            header('Location: index.php?sms=2');
        }
    }
    
    if(isset($_REQUEST['btnUpdate'])){
        $id = $_REQUEST['id'];
        // echo $id;
        $name = $_REQUEST['name'];
        $name = $_REQUEST['name'];
        $price = $_REQUEST['price'];
        $brand = $_REQUEST['brand'];
        $color = $_REQUEST['color'];
        $date = $_REQUEST['date'];
        $img =  $_FILES['image']['name'];
        $txtImageTmp = $_FILES['image']['tmp_name'];
        $randomImg = date("Y_m_d_H_i_s_").rand()."_" . $img;
        if(empty($img)){
            $sqlUpdate = "UPDATE `tbl_product` SET `name`='$name',`price`='$price',`brand`='$brand',`color`='$color',`date`='$date',`img`='no_img.png' WHERE id = $id";
        }else{
        //   replace image from folder imgs
            $sql_select = "SELECT * FROM `tbl_product` WHERE id = $id";
            $fieldProduct = $connectDB->query($sql_select)->fetch_assoc();
            if($fieldProduct['img']!='no_img.png') unlink("images/".$fieldProduct['img']);
            $sqlUpdate = "UPDATE `tbl_product` SET `name`='$name',`price`='$price',`brand`='$brand',`color`='$color',`date`='$date',`img`='$randomImg' WHERE id = $id";
            move_uploaded_file($txtImageTmp, 'images/'.$randomImg);
        }
        if($name&&$price&&$date){
            if($connectDB->query($sqlUpdate)) header('Location: index.php?sms=3');
        }else header('Location: index.php?sms=4');
    }
?> 
