<?php include'include/connectDB.php';  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>system phone management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/dist/css/main.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bokor&family=Moul&display=swap');
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        tr{
            overflow: hidden;
        }
        td,th{
            text-transform: capitalize;
        }
        #icon{
            padding: 0;
            margin: 0;
            gap: 1rem;
            height: 70px;
        }
        #seaech{
          width: 350px;
        }
    </style>
</head>
<body>
    <?php
      include'include/header.php'; 
      include'include/nav.php';

      if(isset($_REQUEST['deleteProduct_ID'])){
        $id = $_REQUEST['deleteProduct_ID'];
        $sqlDelete ="DELETE FROM `tbl_product` WHERE id = $id";
        //   delete image from folder imgs
        $sql_select = "SELECT * FROM `tbl_product` WHERE id = $id";
        $rowProduct = $connectDB->query($sql_select)->fetch_assoc();
        if($rowProduct['img']!='no_img.png') unlink("images/".$rowProduct['img']);
        $connectDB->query($sqlDelete);
        header("Location: phonelist.php");
    }
    ?>
       <div class=" bg-success">
            <table class="table table-dark table-striped">
                <thead class="">
                    <tr class="">
                        <th class="txt-center">No</th>
                        <th class="txt-center">Name</th>
                        <th class="txt-center">Price</th>
                        <th class="txt-center">Brand</th>
                        <th class="txt-center">Color</th>
                        <th class="txt-center">Date</th>
                        <th class="txt-center">image</th>
                        <th class="txt-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                        <?php 
                            $sqlSelect = "SELECT * FROM `tbl_product` ORDER BY `id` DESC";
                            // filter product with name-------------
                            if(isset($_REQUEST['btnSearch'])){
                                $search = $_REQUEST['search'];
                                if($search)  $connectDB->real_escape_string($_REQUEST['search']);
                                else "";
                                $sqlSelect = "SELECT * FROM `tbl_product` WHERE `name` LIKE '%$search%' OR `date` LIKE '%$search%' ORDER BY `id` DESC";
                            }
                            // end ----------------------------------
                            $result = $connectDB->query($sqlSelect);
                            $i = 1;
                            while($rowProduct = $result->fetch_assoc()){
                            $rowbrand = $connectDB->query("SELECT * FROM `tbl_brand` WHERE id =".$rowProduct['brand'])->fetch_assoc();
                            $rowcolor = $connectDB->query("SELECT * FROM `tbl_color` WHERE id=".$rowProduct['color'])->fetch_assoc();
                                echo'
                                     <tr class="">
                                        <td class="txt-center">'.$i++.'</td>
                                        <td class="txt-center">'.$rowProduct['name'].'</td>
                                        <td class="txt-center">'.$rowProduct['price'].' $</td>
                                        <td class="txt-center">'.$rowbrand['name'].'</td>
                                        <td class="txt-center">'.$rowcolor['name'].'</td>
                                        <td class="txt-center">'.$rowProduct['date'].'</td>
                                        <td class="txt-center txt-verysmall"><img src="images/'.$rowProduct['img'].'"width="50" height="50"></td>
                                        <td class="txt-center row e-center" id="icon">
                                            <a href="#" data-href="phoneList.php?deleteProduct_ID='.$rowProduct['id'].'" data-bs-toggle="modal" data-bs-target="#confirmDelete" class="btn col-md-4 bg-light txt-small txt-small-info text-danger"><i class="fa-solid fa-trash"></i></a>
                                            <a href="index.php?updateProduct_ID='.$rowProduct['id'].'" class="btn col-md-4 bg-light txt-small btn-info text-success"><i class="fa-solid fa-user-pen"></i></a>
                                        </td>                     
                                    </tr>
                                ';
                            }
                        ?>
                </tbody>
            </table>
        </div>
        <?php 
             include'include/footer.php'; 
        ?>
                 <!-- modal alert when click delte brand name------------------------------------ -->
                <div class="modal" id="confirmDelete">
                    <div class="modal-dialog">
                        <div class="modal-content bg-info">
                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title txt-medium w">Warning</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <!-- Modal body -->
                            <div class="modal-body txt-small w">
                                Are you sure you want to delete this data.
                            </div>
                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn  txt-small btn-danger w" data-bs-dismiss="modal">No</button>
                                <a class="btn btn-primary btn-ok  txt-small w">Yes</a>
                            </div>
                        </div>
                    </div>
                </div>
<!-- --------------------script---------------------------------------------------- -->
<script src="assets/dist/js/bootstrap.bundle.min.js"></script>
<script src="node_modules/jquery/dist/jquery.min.js"></script>
<script>
    $(document).ready(function () {
    $('#confirmDelete').on('show.bs.modal', function (e) {
        $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
    });
    //   $('#alert-success').fadeTo(1000, 500).slideUp(500, function () {
    //     $('#alert-success').slideUp(500);
    //     window.location = 'phone_list.php';
    //   });
    });
</script>
</body>
</html>