
<?php  include'include/connectDB.php'; ?>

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
    <link rel="stylesheet" href="./assets/styles/brand.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bokor&family=Moul&display=swap');
        form{
            position: relative;
        }
        #newBrand{
            width: 60px;
            border-radius: 5px;
            position: absolute;
            left: 20px;
        }
        td,th{
            text-transform: capitalize;
        }
        .fa-left-long{
            transform: translateX(5px);
            animation: ani 0.8s linear infinite alternate;
        }
        @keyframes ani {
            0%{
                transform: translateX(-5px);
            }100%{
                transform: translateX(10px);
            }
        }
        #seaech{
          width: 350px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php 
      include'include/header.php'; 
      include'include/nav.php';

      function message($storng,$txt){
        echo '  <div class="alert alert-success alert-dismissible fade show txt-small mt-2">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <strong>'.$storng.'! </strong>' .$txt.'.
                </div>';
      }
    //   add brand name---------
      if(isset($_REQUEST['btnAdd'])){
       $name = $_REQUEST['name'];
       $sqlInsert = "INSERT INTO `tbl_brand`(`name`) VALUES ('$name')";
       if($name){
            if($connectDB->query($sqlInsert)) message('Success','You submited data success');
       }else{
            message('Warning','Submit can not success. Please input brand name!');
       }
        
      }
    // delete brand name------------
      if(isset($_REQUEST['deleteBrand_ID'])){
        $id = $_REQUEST['deleteBrand_ID'];
        $connectDB->query("DELETE FROM `tbl_brand` WHERE id = $id");
        header("Location: brand.php");
      }
    //   update brand name-----------------
      if(isset($_REQUEST['updateBrand_ID'])){
        $id = $_REQUEST['updateBrand_ID'];
        $fieldbrand = $connectDB->query("SELECT * FROM `tbl_brand` WHERE id = $id ")->fetch_assoc();
        if(isset($_REQUEST['btnUpdate'])){
            $name = $_REQUEST['name'];
            if($name){ 
                $connectDB->query("UPDATE `tbl_brand` SET `name`='$name' WHERE id = $id");
                message('Success','You updated data success');
                $fieldbrand['name']='';
            }else  message('Warning','You can not updated data success');
        }
      }else{
            $fieldbrand['name']='';
      }
    ?>
        <div class="bg-success p-4 ">
            <form method="post" class="d-flex container e-center">
                    <div id="input">
                        <input class="form-control text-primary me-2 txt-small ps-4"  name="name" type="text" placeholder="Input Name Brand..." value="<?php echo $fieldbrand['name'] ?>">
                     </div>
                    <div class="">
                    <?php
                            function btn ($name,$value){
                             echo '<input type="submit" class="form-control text-light btn btn-primary txt-small" id="btnADD" value="'.$value.'" name="'.$name.'">';
                            }
                            if(isset($_REQUEST['updateBrand_ID'])){
                                btn('btnUpdate','Update');
                                echo '<a href="brand.php" title="Back to input new brand" class="form-control btn btn-secondary txt-small" id="newBrand"> <i class="fa-solid fa-left-long txt-small"></i> </a>';
                            }
                            else{
                               btn('btnAdd','Submit');
                            }
                    ?>
                        
                     </div>
            </form>
        </div>
        <div class=" bg-success">
            <table class="container table table-dark table-striped">
                <thead class="">
                    <tr class="">
                        <th class="txt-center">No</th>
                        <th class="txt-center">Name</th>
                        <th class="txt-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- btn delete not confirm -->
                    <!-- <a href="brand.php?deleteBrand_ID='.$rowBrand['id'].'" class="btn col-md-4 bg-light txt-small txt-small-info text-danger"><i class="fa-solid fa-trash"></i></a> -->
                        <?php 
                            $sqlSelect = "SELECT * FROM `tbl_brand` ORDER BY `id` DESC";
                            $result = $connectDB->query($sqlSelect);
                            $i = 1;
                            while($rowBrand = $result->fetch_assoc()){
                                echo'
                                     <tr class="">
                                        <td class="txt-center">'.$i++.'</td>
                                        <td class="txt-center">'.$rowBrand['name'].'</td>
                                        <td class="txt-center row e-center icon-action">
                                            <a href="#" data-href="brand.php?deleteBrand_ID='.$rowBrand['id'].'" data-bs-toggle="modal" data-bs-target="#confirmDelete" class="btn col-md-4 bg-light txt-small txt-small-info text-danger"> <i class="fa-solid fa-trash"></i></a>
                                            <a href="brand.php?updateBrand_ID='.$rowBrand['id'].'" class="btn col-md-4 bg-light txt-small btn-info text-success"><i class="fa-solid fa-user-pen"></i></a>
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