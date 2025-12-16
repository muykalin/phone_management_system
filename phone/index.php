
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
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bokor&family=Moul&display=swap');
        .btnWrap{
          display: flex;
          justify-content: flex-start;
          column-gap: 10px;
        }
        .txt-medium {
          font-size: 3rem;
        }
        #newPro{
          background-color: palevioletred;
        }
        #lableImg{
          text-transform: uppercase;
          font-weight: bold;
        }
        @keyframes ani {
          from{
            transform: translateX(500px);
          }to{
            transform: translateX(0);
            letter-spacing: 2px;
          }
        }
        #img{
          border-radius: 10px;
          box-shadow: 2px -2px 15px #37caee;
          background-color: white;
          overflow: hidden;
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
      
          if(isset($_REQUEST['updateProduct_ID'])){
            $id = $_REQUEST['updateProduct_ID'];
            $fieldProduct  = $connectDB->query("SELECT * FROM `tbl_product` WHERE id = $id ")->fetch_assoc();
            // echo  $fieldProduct['price']; 
            
          }else{
              $fieldProduct = array('id'=>'','name'=>'','price'=>'','brand'=>'1','color'=>'1','date'=>"2000-2-2",'img'=>'no_img.png');
          }
      ?>
      <div class="bg-success p-4">
      <?php
        if(isset($_REQUEST['sms'])){
          function message($storng,$txt){
            echo '
                <div class="alert alert-success alert-dismissible fade show txt-small">
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  <strong>'.$storng.'!</strong> '.$txt.'<a href="phoneList.php"> view </a>.
                </div>
            ';
          }
          $sms = $_REQUEST['sms'];
          if($sms==1) message('Success','You submited Data success. Please check list item');
          else if($sms==2) message('Warnning','You can not submit Data success. Please input value of each field on form.');            
          else if($sms==3) message('Success','You updated Data success. Please check list item');                  
          else message('Warnning','You can not update Data. Please input value update field.');                  
        }
      ?>
        <form class="container" action="action.php" method="post" enctype="multipart/form-data">
          <div class="row">
            <div class="row col-md-9">
              <div class="col-md-6">
                <label class="mt-4 w txt-medium" for="name">Name</label>
                <input type="hidden" name="id" value="<?php echo $fieldProduct['id'];?>">
                <input type="text" class="form-control text-primary txt-small" id="name" placeholder="Enter Name" name="name" value="<?php echo $fieldProduct['name']; ?>">
              </div>
              <div class="col-md-6 wrap-input-15">
                <label class="mt-4 w txt-medium" for="price">Price</label>
                <input type="number" class="form-control text-primary txt-small" id="price" placeholder="Enter Price" name="price"  value="<?php echo $fieldProduct['price']; ?>">
              </div>
              <div class="col-md-6">
                <label class="mt-4 w txt-medium" for="brand">Brand</label>
                <select name="brand" id="brand" class="form-select txt-medium text-primary">
                  <?php  
                    $sqlSelect = "SELECT * FROM `tbl_brand`";
                    $querySql = $connectDB->query($sqlSelect);
                    while($rowBrand=$querySql->fetch_assoc()){
                      if($rowBrand['id']==$fieldProduct['brand']) $selectedBrand = 'selected';
                      else $selectedBrand = '';
                      echo'
                        <option class="txt-verysmall" value="'.$rowBrand['id'].'"'.$selectedBrand.'> '.$rowBrand['name'].' </option>
                      ';
                    }
                  ?>
                </select>
              </div>
              <div class="col-md-6">
                 <label class="mt-4 w txt-medium" for="color">Color</label>
                 <select name="color" id="brand" class="form-select txt-medium text-primary">
                  <?php  
                    $sqlSelect = "SELECT * FROM `tbl_color`";
                    $querySql = $connectDB->query($sqlSelect);
                    while($rowColor=$querySql->fetch_assoc()){
                      if($rowColor['id']==$fieldProduct['color']) $selectedColor = 'selected';
                      else $selectedColor = '';
                      echo'
                        <option class="txt-verysmall" value="'.$rowColor['id'].'"'.$selectedColor.'> '.$rowColor['name'].' </option>
                      ';
                    }
                  ?>
                </select>
              </div>
              <div class="col-md-6">
              <label class="mt-4 w txt-medium" for="date">Date</label>
                <input type="date" class="form-control text-primary txt-small" id="date" placeholder="Enter Date" name="date"  value="<?php echo $fieldProduct['date']; ?>">
              </div>
              <div class=" col-md-6">
                  <label class="mt-4 w txt-medium" for="imgInput">Choose image</label>
                  <input type="file" name="image" class="form-control text-primary txt-small" id="imgInput" accept="images/*">
              </div> 
              <div class=" col-md-2 mt-4 w btnWrap" >
                    <?php
                            function btn ($name,$value){
                               echo '<input type="submit" class="form-control btn btn-primary txt-small" value="'.$value.'" name="'.$name.'">';
                            }
                            if(isset($_REQUEST['updateProduct_ID'])){
                              btn('btnUpdate','Update');
                              echo '<a href="index.php" title="Back to input new product" class="form-control btn btn-secondary txt-small" id="newPro"> New </a>';
                            }else{
                              btn('btnSubmit','Submit');
                            }
                    ?>
                  <!-- <input type="submit" class="form-control btn btn-primary txt-small" name="btnSubmit"> -->
              </div> 
            </div> 
            <div class="col-md-3 ms-2 e-center" id="img">
              <label id="lableImg" for="imgs" class="mt-4 txt-small text-primary"><?php if(isset($_REQUEST['updateProduct_ID'])) echo $fieldProduct['name']; else echo 'No Image Selected'; ?></label>
              <div>
                 <img src="images/<?php echo $fieldProduct['img']; ?>" id="imgs" width="90%" height="250">
              </div>
            </div>
          </div>
        </form>
      </div>
      <?php include'include/footer.php'; ?>
<script>
            const imgInput = document.getElementById('imgInput');
            const img = document.getElementById('imgs');
            const lableImg = document.getElementById('lableImg');
              imgInput.onchange = () =>{
                const pro =  img.src=URL.createObjectURL(imgInput.files[0]);
                if(pro){
                  lableImg.textContent = document.getElementById('name').value;
                  lableImg.style.animation = "none";      
                  lableImg.offsetHeight;
                  lableImg.style.animation = "ani 0.5s forwards";      
                  // lableImg.classList.add('txt-medium');      
                }else{
                  document.getElementById('lableImg').textContent = "no selected";
                }
              }

</script>
</body>
</html>
