<?php 
   session_start();
   include 'database/db_conn.php'; 
   //$page = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style type="text/css">

        .fa-user-circle{ font-size:3rem; }
        .b-color{ color: var(--brand-color); }

        .the-col{ padding-top: 8rem; }

        input.sign-in-btn{ padding: .5rem 1.8rem; background-color: var(--brand-color); opacity: 0.9; border-radius: 30px; font-size: 100%; font-weight: bold; text-decoration: none; border: 0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.7); }
        input.sign-in-btn:hover{ opacity: 1; }



        /* Small devices (landscape phones, 576px and up)*/
        @media (min-width: 576px) { 


        }

        /* Medium devices (tablets, 768px and up)*/
        @media (min-width: 768px) { 

            .the-col{ padding-top: 5rem; }
            
        }

        /* Large devices (desktops, 992px and up)*/
        @media (min-width: 992px) { 

            .home-row div{ padding-top: 3rem; }
            

         }

        /* Extra large devices (large desktops, 1200px and up)*/
        @media (min-width: 1200px) { ... }
    </style>
    

    <?php 
        include 'conns/css_links5.php'; 
        include 'general_styles.php';
    ?>

</head>
<body>


    <?php 
      /*$errors = array('email' => '', 'password' => '');

       if (isset($_POST['login'])) {
    
        $email = strip_tags($_POST['email']);
        $password = strip_tags($_POST['password']);

        //prevent mysql injection
        $email=stripcslashes($email);
        $password=stripcslashes($password);
        $email=mysqli_real_escape_string($db_conn, $email);
        $password=mysqli_real_escape_string($db_conn, $password);

        //$password=md5($password);

        $sql = "SELECT * FROM admin WHERE admin_email ='$email' ";
        $query= mysqli_query($db_conn, $sql);
        if (mysqli_num_rows($query) > 0) {//check if email exists
          
        $row = mysqli_fetch_array($query);
        $db_id = $row['admin_id'];
        $db_email = $row['admin_email'];
        $db_username = $row['admin_username'];
        $db_password = $row['admin_password'];

 
          if ($password == $db_password) {
            $_SESSION['admin_email'] = $email;
            $_SESSION['admin_username'] = $username
            $_SESSION['admin_id'] = $db_id;
            
            ?>
            <script type="text/javascript">
              location.href="dashboard.php";
            </script>
            <?php
          }else{
            $errors['password']= "Incorrect Login details";
          }


        }else{ $errors['email']= "Incorrect Login details";} //end if row < 0 //email does not exist


      }*/

     ?>


     <?php 
      $errors = array('email' => '', 'password' => '');

       if (isset($_POST['login'])) {
    
        $email = strip_tags($_POST['email']);
        $password = strip_tags($_POST['password']);

        //prevent mysql injection
        $email=stripcslashes($email);
        $password=stripcslashes($password);
        $email=mysqli_real_escape_string($db_conn, $email);
        $password=mysqli_real_escape_string($db_conn, $password);

        //$password=md5($password);

        $sql = "SELECT * FROM donor WHERE email ='$email' AND password = '$password'";
        $query= mysqli_query($db_conn, $sql);
        if (mysqli_num_rows($query) > 0) {//check if email exists
          
        $row = mysqli_fetch_array($query);
        $db_id = $row['donor_id'];
        /*$email = $row['email'];
        $gender = $row['gender'];
        $active = $row['active'];
        $blood_type = $row['blood_type'];
        $phone_number = $row['phone_number'];
        $username = $row['username'];
        $location = $row['location'];
        $dob = $row['dob'];
        $db_password = $row['password'];*/

    

        /*$_SESSION['firstname'] = $row['firstname'];
        $_SESSION['lastname'] = $row['lastname'];
        $_SESSION['email'] = $email;
        $_SESSION['recipient_password'] = $db_password;*/
        $_SESSION['donor_id'] = $db_id;
            
        ?>
        <script type="text/javascript">
          location.href="dashboard.php";
        </script>
        <?php


        }else{ $errors['password']= "Incorrect Login details";} //end if row < 0 //email does not exist


      }

     ?>


    
   
    <div class="container-fluid home-page" >
         


        <div class="row justify-content-center">

            <div class="col-10 col-md-7 col-lg-5 the-col">

                <h5><a href="../index.php"><i class="fa fa-arrow-circle-left"></i>Back</a></h5>
                <div class="shadow rounded the-bag pt-4 px-5 pb-4 mt-5">
                    <h1 class="text-center b-color "><i class="fa fa-user-circle"></i></h1>
                  <h3 class="text-center b-color">Want to donate Blood? <b>Login</b></h3>
                <form method="POST" action="" >
                  <div class="form-group">
                    <label for="email" class="b-color">Email: </label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email">
                  </div>
                  <div class="text-danger error pb-3"><?php echo $errors['email']; ?></div>
                  <div class="form-group">
                    <label for="password" class="b-color">Password: </label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter Password">
                    
                  </div>
                  <div class="text-danger error pb-4"><?php echo $errors['password']; ?></div>
                 
                  
              
                  <div class="text-center">
                      <input type="submit" class="sign-in-btn text-white" name="login" value="Login">
                  </div>
                </form>
               <p class="text-center">Don't have an account? <a href="register.php" style="text-decoration: none;">Sign Up!</a></p>
               </div>
                
            </div>            

        </div>
        <!--end row-->



    </div>
    <!--end main container-->
    


    <?php include 'conns/js_links5.php'; ?>    
</body>
</html>