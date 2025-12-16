<?php  include'include/connectDB.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>system phone management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        #alert{
            font-size: 24px;
            color: white;
            background-color: #04aa6d;
            width: 50%;
            z-index: 2;
            position: absolute;
            left: 25%;
            top: 25%;
        }
        .actbtn{
            border-radius: 20px;
            font-size: 24px;
            padding: 3px 6px;
        }
        .text-end{
            transform: translate(-10px,-45px);
        }
    </style>
    <link rel="stylesheet" href="assets/styles/login.css">
</head>
<body>
    <?php
         function message($storng,$txt){
            echo '  <div id="alert" class="alert alert-success alert-dismissible fade show txt-small mt-2">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <strong>'.$storng.'! </strong>' .$txt.'.
                    </div>';
          }
        if(isset($_REQUEST['btnSubmit'])){
            $uname = $_REQUEST['uname'];
            $email = $_REQUEST['email'];
            $conPass = $_REQUEST['conPass'];
            $pass = $_REQUEST['pass'];
            $sqlInsert = "INSERT INTO `tbl_account`(`name`, `email`, `password`, `confirmedPassword`) VALUES ('$uname','$email','$pass','$conPass')";
            if($uname&&$pass&&$pass===$conPass){
                $connectDB->query($sqlInsert);
                message('Success','You submited data success');
            }else message('Error','You can not create account. Please try again!');
        }
        if (isset($_REQUEST['btnLogin'])) {
            $uname = $_REQUEST['uname'];
            $pass = $_REQUEST['pass'];
            $sqlSelect = "SELECT * FROM `tbl_account` WHERE `name` ='$uname' AND `password`='$pass'";
            $result = $connectDB->query($sqlSelect);
        
            if ($result && $result->num_rows > 0) {
                header("Location: index.php");
                exit();
            } else {
                message('Failed', 'Incorrect username or password');
            }
        }
     ?>
    <!-- --------------------------------------------------------------------------------- -->
    <form action="" method="post" class="bg-light">
        <div class="imgcontainer">
            <img src="images/my logo.png" alt="Avatar" class="avatar" width="50">
        </div>
            
        <div class="container">
             <?php
                if(isset($_REQUEST['btnSingUp'])){
                    echo'<h2 class="text-center text-primary"><strong>Create Account</strong></h2>';
                }else{
                    echo'<h2 class="text-center text-primary"><strong>Login to Phone System</strong></h2>' ;
                }
            ?>
            
            <label for="uname"><b>Username</b></label>
            <input type="text" placeholder="Enter Username" name="uname" id="uname" >

            <?php
                if(isset($_REQUEST['btnSingUp'])){
                    echo'<label for="email"><b>Email</b></label>
                        <input type="text" placeholder="Enter email" name="email" id="email" >';
                }
            ?>
            
            <label for="pass"><b>Password</b></label>
            <div class="password">
                <input type="password" placeholder="Enter Password" name="pass" id="pass">
                <input type="checkbox" id="check-pass"> show password
            </div>
       
            <?php
                if(isset($_REQUEST['btnSingUp'])){
                    echo'<div class="conPassword mt-3">
                             <label for="conPass"><b>Confirmed password</b></label>
                            <input type="password" placeholder="Enter Password" name="conPass" id="conPass">
                             <input type="checkbox" id="check-conPass"> show password
                        </div>';
                }
                if(isset($_REQUEST['btnSingUp'])){
                    echo'<button class="actbtn" type="submit" name="btnSubmit">Submit</button>';
                }else{
                    echo'<button class="actbtn" type="submit" name="btnLogin">Login</button>';
                }
            ?>
            <div class="d-flex justify-content-between">
                <p class="">Don't have an account?</p> 
                <div class="link d-flex gap-3">
                    <button type="submit" name="btnSingIn" id="btnSingIn">Sing in</button>
                    <button type="submit" name="btnSingUp" id="btnSingUp">Sing up</button>
                </div>
            </div>
        </div>
    </form>
    <script>
        const alert = document.getElementById('alert');
        setInterval(()=>{
            alert.style.display = 'none';
        },2000)

        const pass = document.getElementById('pass');
        const conPass = document.getElementById('conPass');
        const checkpass = document.getElementById('check-pass');
        const checkconPass = document.getElementById('check-conPass');

        checkpass.onclick = ()=> pass.type = checkpass.checked ? "text" : "password";
        checkconPass.onclick = ()=>conPass.type = checkconPass.checked ? 'text' : "password";

    </script>
</body>
</html>
