<?php 
   session_start();
   include 'database/db_conn.php'; 
   $page = 'register';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <style type="text/css">
        /*.get-ques:hover .fa-arrow-circle-right{ margin-left: 3px; animation-name: move-r; animation-duration: .2s;}
        @keyframes move-r{ 
            from{ margin-left:0px; } to{ margin-left: 3px; }
         } */

         

        .home-row { padding-top: 3rem; }

        .fa-user-circle{ font-size:3rem; }
        .b-color{ color: white; }
        
        .bg{ display: block; width:100%; height: 100%; position: fixed; z-index: -1; }
        

        .cust-reg-form label{ color:white; }
        input.sign-up-btn{ padding: .5rem 1.8rem; background-color: var(--brand-color); opacity: 0.9; border-radius: 30px; font-size: 100%; font-weight: bold; text-decoration: none; border: 0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.7); color: white;}
        input.sign-up-btn:hover{ opacity: 1; }

        .the-bag{ width: 100%; background-color: rgba(0, 0, 0, 0.7); }
        .error{ color: #e60000; }

        
        


        /* Small devices (landscape phones, 576px and up)*/
        @media (min-width: 576px) { 


        }

        /* Medium devices (tablets, 768px and up)*/
        @media (min-width: 768px) { 
    

            
        }

        /* Large devices (desktops, 992px and up)*/
        @media (min-width: 992px) { 

          

         }

        /* Extra large devices (large desktops, 1200px and up)*/
        @media (min-width: 1200px) { ... }
    </style>
    

    <?php 
        include 'conns/css_links5.php'; 
        include 'general_styles.php';
    ?>

</head>
<body style="">
    <img src="../images/save_life.jpg" class="bg">
   

    <?php 


        $errors = array( 'name' => '', 'email' => '', 'phone_number' => '', 'password' => '', 'confirm_password' => '' );

        if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['register'])) {

          
          
         if (empty($_POST['email'])) {
            $errors['email'] = 'Email is required';
          } else {
            $demail = $_POST['email'];
            // check if e-mail address is well-formed
            if (!filter_var($demail, FILTER_VALIDATE_EMAIL)) {
              $errors['email'] = 'Invalid email format';
            }else{
                $demail = mysqli_real_escape_string($db_conn, $_POST['email']);
                
                $get_em=mysqli_query($db_conn, "SELECT * FROM recip WHERE email = '$demail'");
                if(mysqli_num_rows($get_em) > 0){
                    $errors['email']= 'Email already Exists';
                }else{
                  $email = mysqli_real_escape_string($db_conn, $demail);
                }
            }
            
          }


          if (empty($_POST['name'])) {
            $errors['name'] = 'Name is required';
          } else {
            $dname = $_POST['name'];
            // check if e-mail address is well-formed
                        
          }

          if (empty($_POST['phone_number'])) {
            $errors['phone_number'] = 'Enter phone number';
          } else {
            $phone_number = $_POST['phone_number'];
                                    
          }



          
          if (empty($_POST['password'])) {
            $errors['password'] = 'Password is required';
          } else {
            if (strlen($_POST['password']) < 4) {
              $errors['password'] = 'Password cannot be less than 4 characters';
            }else{
              $password = $_POST['password'];
              $password = mysqli_real_escape_string($db_conn, $_POST['password']);
            }
          }

          if (empty($_POST['confirm_password'])) {
            $errors['confirm_password'] = 'Password Confirmation is required';
          } else {
            if (strlen($_POST['confirm_password']) < 4) {
              $errors['confirm_password'] = 'Password Confirmation cannot be less than 4 characters';
            }else{
              $confirm_password = $_POST['confirm_password'];
              $confirm_password = mysqli_real_escape_string($db_conn, $_POST['confirm_password']);
            }
          }




          if (array_filter($errors)) {
            //echo errors in the form
          }else{

              if($password !== $confirm_password) {
                $errors['confirm_password'] = 'Make sure both passwords are the same';
              }else{   

              //write sql 
              $sql_reg = "INSERT INTO recip(name, email, phone_number, password) VALUES( '$dname', '$email', '$phone_number', '$password')";

              if (mysqli_query($db_conn, $sql_reg)) {
                    //header('Location: login.php?Registration Successful');
                    //header('Location: login.php?Upload Successful' ); 
              ?>
              <script type="text/javascript">
                alert("Registration Successful!"); 
                location.href="index.php";
              </script>

              <?php 
              }else{
                    //echo 'query error: ' . mysqli_error($db_conn);
                ?>
                <script type="text/javascript">
                  alert("Unable to Register"); 
                </script>

                <?php
                  }
              }//end else statement from reg number and email verification
            
            // echo form is valid
          }//end of else from array filter errors


        }//end of POST check


    ?>

    
   
    <div class="container-fluid home-page" >
         


        <div class="row home-row d-flex justify-content-center">

            <div class="col-11 col-lg-7 ">
                
                <div class="shadow rounded the-bag pt-4 px-2 px-lg-5 pb-4 mt-5">
                    
                    <h2 class="text-center text-danger fw-bold">Sign Up</h2>

                    <form method="POST" name="register" action="" class="cust-reg-form">

                      
                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">

                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="name" class=" col-form-label">Fullname/Medical Facility name :</label>
                          <div class="col-">
                            <input type="text" class="form-control" value="" name="name" id="name" placeholder="Enter Fullname or Medical Facility name" required>
                            <div class="error"><?php echo $errors['name']; ?></div>
                          </div>
                        </div>
                        
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="email" class=" col-form-label">Email:</label>
                          <div class="col-">
                            <input type="email" class="form-control" value="" name="email" id="email" placeholder="Enter Email" required>
                            <div class="error"><?php echo $errors['email']; ?></div>
                          </div>
                        </div>
                        
                      </div>


                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">

                        
                        </div>
                        
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="phone_number" class=" col-form-label">Phone number:</label>
                          <div class="col-">
                            <input type="number" class="form-control" name="phone_number" id="phone_number" placeholder="Enter Phone number" required>
                            <div class="error"><?php echo $errors['phone_number']; ?></div>
                          </div>
                        </div>


                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="password" class="col-form-label">Password:</label>
                          <div class="col-">
                            <input type="password" class="form-control" value="" name="password" id="password" placeholder="Enter Password" required>
                            <div class="error"><?php echo $errors['password']; ?></div>
                          </div>
                        </div>
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="confirm_password" class="col-form-label">Confirm Password:</label>
                          <div class="col-">
                            <input type="password" class="form-control" value="" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                            <div class="error" id="confirm_error"><?php echo $errors['confirm_password']; ?></div>
                          </div>
                        </div>
                      </div>                        
                       
                      <div class="text-center">
                        <input type="submit" name="register" value="Sign Up" class="sign-up-btn mx-auto">
                      </div>

                    </form>
                    <h5 class=" mt-1 text-center text-white ">Already have an account? <a href="index.php" class="log-link">Login</a></h5>

                    
                   
                </div>
                <!--end rounded-->

            </div>
            <!--end col-5-->
            

        </div>
        <!--end row-->


        


    </div>

    



    <?php include 'conns/js_links5.php'; ?>    
</body>
</html>