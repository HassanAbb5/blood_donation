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


        $errors = array( 'fname' => '', 'lname' => '', 'username' => '', 'email' => '', 'dob' => '', 'gender' => '', 'blood_type' => '', 'location' => '', 'phone_number' => '', 'password' => '', 'confirm_password' => '' );

        if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['register'])) {

          if (empty($_POST['fname'])) {
            $errors['fname'] = 'Firstname is required';
          } else {
            $firstname = $_POST['fname'];
            // check if firstname only contains letters and whitespace
            if (!preg_match('/^[a-zA-Z ]*$/',$firstname)) {
              $errors['fname'] = 'Only letters and white space allowed';
            }else{
                $firstname = mysqli_real_escape_string($db_conn, $_POST['fname']);
            }

          }



          if (empty($_POST['lname'])) {
            $errors['lname'] = 'Lastname is required';
          } else {
            $lastname = $_POST['lname'];
            // check if lastname only contains letters and whitespace
            if (!preg_match('/^[a-zA-Z ]*$/',$lastname)) {
              $errors['lname'] = 'Only letters and white space allowed';
            }else{
                $lastname = mysqli_real_escape_string($db_conn, $_POST['lname']);
            }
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

          if (empty($_POST['phone_number'])) {
            $errors['phone_number'] = 'Enter phone number';
          } else {
            $phone_number = $_POST['phone_number'];
                                    
          }



          /*if (empty($_POST['dob'])) {
            $errors['dob'] = 'Date of birth is required';
          } else {
            $currentDate = date("Y-m-d"); // Get the current date
            $dofb = $_POST['dob'];
            $dob = date_diff(date_create($dofb), date_create($currentDate))->y; // Calculate age in years

            // Check if user is at least 18 years old
            if ($dob >= 18) {
              //echo "You are eligible. Age: $dob years.";
              $dob = $_POST['dob'];
            } else {
              $errors['dob'] = 'You have to be at least 18 years to register';
              //echo "You must be at least 18 years old. Age: $dob years.";
            }
                                 
          }*/

          if (empty($_POST['dob'])) {
              $errors['dob'] = 'Date of birth is required';
          } else {
              $currentDate = date("Y-m-d"); // Current date
              $dofb = $_POST['dob']; // User's entered DOB
              $dob = date_diff(date_create($dofb), date_create($currentDate))->y; // Calculate the age

              if ($dob >= 18) {
                  $dob = $_POST['dob']; // Accept the DOB as valid
              } else {
                  $errors['dob'] = 'You have to be at least 18 years to register'; // Validation error
              }
          }


          /*if (empty($_POST['location'])) {
            $errors['location'] = 'Select Local Govt Area';
          } else {
            $location = $_POST['location'];
                                    
          }
          */

          if (empty($_POST['blood_type'])) {
            $errors['blood_type'] = 'Select blood type';
          } else {
            $blood_type = $_POST['blood_type'];
                                    
          }

          if (empty($_POST['gender'])) {
            $errors['gender'] = 'Select Gender';
          } else {
            $gender = $_POST['gender'];
                                    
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
              $sql_reg = "INSERT INTO donor(firstname, lastname, username, gender, email, phone_number, dob, blood_type, available, password) VALUES( '$firstname', '$lastname', '$username', '$gender', '$email', '$phone_number', '$dob', '$blood_type', '1', '$password')";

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
                          <label for="fname" class="col-form-label">First Name: </label>
                          <div class="col-">
                            <input type="text" class="form-control" value="" name="fname" id="fname" placeholder="Enter Firstname" required="required">
                            <div class="error"><?php echo $errors['fname']; ?></div>
                          </div>
                        </div>
                        
                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="lname" class="col-form-label">Last Name:</label>
                          <div class="col-">
                            <input type="text" class="form-control" value="" name="lname" id="lname" placeholder="Enter Lastname" required="required">
                            <div class="error"><?php echo $errors['lname']; ?></div>
                          </div>
                        </div>
                      </div>
                      
                      <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">

                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="username" class=" col-form-label">Username:</label>
                          <div class="col-">
                            <input type="username" class="form-control" value="" name="username" id="username" placeholder="Enter Username" required>
                            <div class="error"><?php echo $errors['username']; ?></div>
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

                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="dob" class=" col-form-label">Date of Birth:</label>
                          <div class="col-">
                            <input type="date" class="form-control" name="dob" max="2006-03-31" required>
                            <div class="error"><?php echo $errors['dob']; ?></div>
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
                          <label for="blood_type" class=" col-form-label">Select Blood type:</label>
                          <select class="form-select" name="blood_type" id="blood_type" required>
                            <option value="A+">A+</option>
                            <option value="O+">O+</option>
                            <option value="B+">B+</option>
                            <option value="AB+">AB+</option>
                            <option value="A-">A-</option>
                            <option value="O-">O-</option>
                            <option value="B-">B-</option>
                            <option value="AB-">AB-</option>
                          </select>
                          <div class="error"><?php echo $errors['blood_type']; ?></div>
                        </div>

                        <div class="form-group col-10 col-lg-5 mx-auto">
                          <label for="blood_type" class=" col-form-label">Select Gender:</label>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" value="Male" name="gender" id="Male">
                            <label class="form-check-label" for="Male">
                              Male
                            </label>
                          </div>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" value="Female" name="gender" id="Female">
                            <label class="form-check-label" for="female">
                              Female
                            </label>
                          </div>
                          <div class="error"><?php echo $errors['gender']; ?></div>
                        </div>
                        
                      </div>  

                       <!--
                       <div class="form-row d-flex flex-column justify-content-center justify-content-lg-around flex-lg-row mb-3">

                                                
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
                          <div class="error"><?php //echo $errors['location']; ?></div>
                        </div>

                       
                      </div>  -->
                        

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