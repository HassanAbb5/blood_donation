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
        .icon-img{max-width: 20%; height: auto; border-radius: 3px; border:1px solid rgba(0,0,0, 0.5); position: absolute; bottom: 0rem; right: 1%;}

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

     <script type="text/javascript">
        function readImageURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#icon_image')
                        .attr('src', e.target.result)
                         .width(150)
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
        </script> 
   

    <?php 


        $errors = array( 'name' => '', 'email' => '', 'file' => '', 'file2' => '', 'type' => '', 'username' => '', 'location' => '', 'phone_number' => '', 'password' => '', 'confirm_password' => '' );

        if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['register'])) {

          if (empty($_POST['name'])) {
            $errors['name'] = 'Firstname is required';
          } else {
            //$firstname = $_POST['name'];
            
            $name = mysqli_real_escape_string($db_conn, $_POST['name']);
            
          }


        
         if (empty($_POST['email'])) {
            $errors['email'] = 'Email is required';
          } else {
            $demail = $_POST['email'];
            // check if e-mail address is well-formed
            if (!filter_var($demail, FILTER_VALIDATE_EMAIL)) {
              $errors['email'] = 'Invalid email format';
            }else{
                $demail = mysqli_real_escape_string($db_conn, $_POST['email']);
                
                $get_em=mysqli_query($db_conn, "SELECT * FROM donor WHERE email = '$demail'");
                if(mysqli_num_rows($get_em) > 0){
                    $errors['email']= 'Email already Exists';
                }else{
                  $email = mysqli_real_escape_string($db_conn, $demail);
                }
            }
            
          }


         
          if (empty($_POST['phone_number'])) {
            $errors['phone_number'] = 'Enter phone number';
          } else {
            $phone_number = $_POST['phone_number'];
                                    
          }


          if (empty($_POST['type'])) {
            $errors['type'] = 'Select type is please';
          } else {
                        
            $type = mysqli_real_escape_string($db_conn, $_POST['type']);
            
          }




          $file= $_FILES['file'];
          //print_r($file);
          $fileName= $_FILES['file']['name'];//or $fileName=$file['name']; 
          $fileTmpName= $_FILES['file']['tmp_name'];
          $fileSize= $_FILES['file']['size'];
          $fileError= $_FILES['file']['error'];
          $fileType= $_FILES['file']['type'];

          $fileExt = explode('.', $fileName);
          $fileActualExt= strtolower(end($fileExt));

          $allowed = array('jpg', 'jpeg', 'png');

          if (in_array($fileActualExt, $allowed)) {
            if ($fileError === 0) {
              if ($fileSize < 100000000) {
                $fileNameNew = uniqid('', true). ".".$fileActualExt;
                $fileDestination = 'profile_files/'. $fileNameNew;
                move_uploaded_file($fileTmpName, $fileDestination);
                //header('Location: display.php?Uploadsuccess');

              }else{
                $errors['file'] = "Your file is too large";
              }
            }else{
              $errors['file'] = "There was an error uploading your file";
            }
          }else{
            $errors['file'] = "You cannot upload files of this type";
          }



          $file2= $_FILES['file2'];
          //print_r($file);
          $fileName2= $_FILES['file2']['name'];//or $fileName=$file['name']; 
          $fileTmpName2= $_FILES['file2']['tmp_name'];
          $fileSize2= $_FILES['file2']['size'];
          $fileError2= $_FILES['file2']['error'];
          $fileType2= $_FILES['file2']['type'];

          $fileExt2 = explode('.', $fileName2);
          $fileActualExt2= strtolower(end($fileExt2));

          $allowed2 = array('jpg', 'jpeg', 'png');

          if (in_array($fileActualExt2, $allowed2)) {
            if ($fileError2 === 0) {
              if ($fileSize2 < 100000000) {
                $fileNameNew2 = uniqid('', true). ".".$fileActualExt2;
                $fileDestination2 = 'profile_files/'. $fileNameNew2;
                move_uploaded_file($fileTmpName2, $fileDestination2);
                //header('Location: display.php?Uploadsuccess');

              }else{
                $errors['file2'] = "Your file is too large";
              }
            }else{
              $errors['file2'] = "There was an error uploading your file";
            }
          }else{
            $errors['file2'] = "You cannot upload files of this type";
          }



           if (empty($_POST['username'])) {
            $errors['username'] = 'Username is required';
          } else {
            $dusername = $_POST['username'];
            // check if e-mail address is well-formed
            $get_uname=mysqli_query($db_conn, "SELECT * FROM donor WHERE username = '$dusername' ");
            if (mysqli_num_rows($get_uname) > 0) {
              $errors['username'] = 'Username already taken! Try another';
            }else{
                $dusername = mysqli_real_escape_string($db_conn, $_POST['username']);
                
                $get_em=mysqli_query($db_conn, "SELECT * FROM donor WHERE username = '$dusername'");
                if(mysqli_num_rows($get_em) > 0){
                    $errors['username']= 'Username already Exists';
                }else{
                  $username = mysqli_real_escape_string($db_conn, $dusername);
                }
            }
            
          }

         

          if (empty($_POST['location'])) {
            $errors['location'] = 'Select Local Govt Area';
          } else {
            $location = $_POST['location'];
                                    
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



          /*
          //file validation
          $file= $_FILES['file'];
          //print_r($file);
          $fileName= $_FILES['file']['name'];//or $fileName=$file['name']; 
          $fileTmpName= $_FILES['file']['tmp_name'];
          $fileSize= $_FILES['file']['size'];
          $fileError= $_FILES['file']['error'];
          $fileType= $_FILES['file']['type'];

          $fileExt = explode('.', $fileName);
          $fileActualExt= strtolower(end($fileExt));

          $allowed = array('jpg', 'jpeg', 'png');

          if (in_array($fileActualExt, $allowed)) {
            if ($fileError === 0) {
              if ($fileSize < 100000000) {
                $fileNameNew = uniqid('', true). ".".$fileActualExt;
                $fileDestination = 'profile_files/'. $fileNameNew;
                move_uploaded_file($fileTmpName, $fileDestination);
                //header('Location: display.php?Uploadsuccess');

              }else{
                $errors['file'] = "Your file is too large";
              }
            }else{
              $errors['file'] = "There was an error uploading your file";
            }
          }else{
            $errors['file'] = "You cannot upload files of this type";
          }
        */




          if (array_filter($errors)) {
            //echo errors in the form
          }else{

              if($password !== $confirm_password) {
                $errors['confirm_password'] = 'Make sure both passwords are the same';
              }else{   

              //write sql 
              $sql_reg = "INSERT INTO recipient(name, dp, email, phone_number, username, location, type, document, password) VALUES( '$name', '$fileDestination', '$email', '$phone_number', '$username', '$location', '$type', '$fileDestination2', '$password')";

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
                    
                    <h2 class="text-center text-danger fw-bold">Sign Up</h2><br>

                    <form method="POST" name="register" action="" class="cust-reg-form" enctype="multipart/form-data">

                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">

                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="dp" class=" col-form-label">Select Profile Photo:</label>
                            <div class="col- position-relative">
                              
                              <input class="form-control" type="file" name="file" id="pic" required>
                              <img src="../images/icon_pic.png" id="icon_image" class="icon-img" onchange="readImageURL(this)">
                            <div class="error"><?php echo $errors['file']; ?></div>
                          </div>
                        </div>

                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="doc" class=" col-form-label">Select Gov't issued Licence Document(Image):</label>
                            <div class="col- position-relative">
                              <input class="form-control" type="file" name="file2" id="doc" required>
                            <div class="error"><?php echo $errors['file2']; ?></div>
                          </div>
                        </div>
                                       
                      </div>


                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">
                                                
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="name" class="col-form-label">Name:</label>
                          <div class="col-">
                            <input type="text" class="form-control" value="" name="name" id="name" placeholder="Enter Name" required="required">
                            <div class="error"><?php echo $errors['name']; ?></div>
                          </div>
                        </div>

                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="phone_number" class=" col-form-label">Phone number:</label>
                          <div class="col-">
                            <input type="number" class="form-control" name="phone_number" id="phone_number" placeholder="Enter Phone number" required>
                            <div class="error"><?php echo $errors['phone_number']; ?></div>
                          </div>
                        </div>

                      </div>

                      
                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">

                        
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="email" class=" col-form-label">Email:</label>
                          <div class="col-">
                            <input type="email" class="form-control" value="" name="email" id="email" placeholder="Enter Email" required>
                            <div class="error"><?php echo $errors['email']; ?></div>
                          </div>
                        </div>


                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="username" class=" col-form-label">Username:</label>
                          <div class="col-">
                            <input type="username" class="form-control" value="" name="username" id="username" placeholder="Enter Username" required>
                            <div class="error"><?php echo $errors['username']; ?></div>
                          </div>
                        </div>
                        
                      </div>
                  

                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">


                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="type" class=" col-form-label">Select Health Facility type:</label>
                          <select class="form-select" name="type" id="type" required>
                            <option value="Clinic">Clinic</option>
                            <option value="Hospital">Hospital</option>
                            <option value="Blood Bank">Blood Bank</option>
                            <option value="Blood Transfusion Center">Blood Transfusion Center</option>
                            <option value="Medical Research Institution">Medical Research Institution</option>
                            <option value="Emergency Medical Service (EMS)">Emergency Medical Service (EMS)</option>
                            <option value="Surgical Center">Surgical Center</option>
                            <option value="Maternity Home">Maternity Home</option>
                          </select>
                          <div class="error"><?php echo $errors['type']; ?></div>
                        </div>

                                                
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="location" class=" col-form-label">Select Local Govt Area(Kano):</label>
                          <select class="form-select" id="location" name="location" required>
                            <option value="Kano Central">Kano Central</option>
                            <option value="Dala">Dala</option>
                            <option value="Dawakin Kudu">Dawakin Kudu</option>
                            <option value="Fagge">Fagge</option>
                            <option value="Garun Malam">Garun Malam</option>
                            <option value="Gazewa">Gazewa</option>
                            <option value="Gwale">Gwale</option>
                            <option value="Kano Municipil">Kano Municipil</option>
                            <option value="Kumbotso">Kumbotso</option>
                            <option value="Kura">Kura</option>
                            <option value="Madobi">Madobi</option>
                            <option value="Munjibir">Munjibir</option>
                            <option value="Nassarawa">Nassarawa</option>
                            <option value="Tarauni">tarauni</option>
                            <option value="Ungoggo">Ungoggo</option>
                            <option value="Warawa">Warawa</option>
                            <option value="Kano North">Kano North</option>
                            <option value="Bagwai">Bagwai</option>
                            <option value="Bichi">Bichi</option>
                            <option value="Dambatta">Dambatta</option>
                            <option value="Dawakin Tofa">Dawakin Tofa</option>
                            <option value="Gabasawa">Gabasawa</option>
                            <option value="Gwarzo">Gwarzo</option>
                            <option value="Kabo">Kabo</option>
                            <option value="Karaye">Karaye</option>
                            <option value="Kunchi">Kunchi</option>
                            <option value="Makoda">Makoda</option>
                            <option value="Rimin Gado">Rimin Gado</option>
                            <option value="Shanono">Shanono</option>
                            <option value="Tofa">Tofa</option>
                            <option value="Tsanyawa">Tsanyawa</option>
                            <option value="Kano South">Kano South</option>
                            <option value="Ajingi">Ajingi</option>
                            <option value="Albasu">Albasu</option>
                            <option value="Babeji">Babeji</option>
                            <option value="Bunkure">Bunkure</option>
                            <option value="Doguwa">Doguwa</option>
                            <option value="Garko">Garko</option>
                            <option value="Gaya">Gaya</option>
                            <option value="Kibiya">Kibiya</option>
                            <option value="Kiru">Kiru</option>
                            <option value="Rano">Rano</option>
                            <option value="Roggo">Roggo</option>
                            <option value="Sumaila">Sumaila</option>
                            <option value="Takai">Takai</option>
                            <option value="Tudun Wada">Tudun Wada</option>
                            <option value="Wudil">Wudil</option>
                          </select>
                          <div class="error"><?php echo $errors['location']; ?></div>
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

