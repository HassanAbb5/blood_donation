<?php 
   session_start();
    if (isset($_SESSION['donor_id']) ) {
   include 'database/db_conn.php'; 
   $page = 'profile';



   $donor_id = $_SESSION['donor_id']; 
   /*$admin_email = $_SESSION['admin_email'];
   $admin_password = $_SESSION['admin_password'];
   $admin_fname = $_SESSION['admin_fname'];
   $admin_lname = $_SESSION['admin_lname'];*/




   $get_donor = mysqli_query($db_conn, "SELECT * FROM donor WHERE donor_id = '$donor_id' ");
   $row = mysqli_fetch_assoc($get_donor);
   /*$admin_id = $rep['admin_id'];
   $admin_email = $rep['admin_email'];
   $admin_password = $rep['admin_password'];
   $admin_fname = $rep['admin_fname'];
   $admin_lname = $rep['admin_lname'];*/

   $firstname = $row['firstname'];
   $lastname = $row['lastname'];
   $email = $row['email'];
        $gender = $row['gender'];
        $available = $row['available'];
        $blood_type = $row['blood_type'];
        $phone_number = $row['phone_number'];
        $username = $row['username'];
        $location = $row['location'];
        $dob = $row['dob'];
        $db_password = $row['password'];

    

        /*$_SESSION['firstname'] = $row['firstname'];
        $_SESSION['lastname'] = $row['lastname'];
        $_SESSION['email'] = $email;
        $_SESSION['recipient_password'] = $db_password;*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <style type="text/css">

        
        .fadeInRight, .fadeInLeft, .fadeInDown{animation-duration: ;}
          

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
        include 'nav_style.php';
    ?>

</head>
<body>
    <?php include 'nav.php'; ?>
    
   
    <div class="row">
        
        <div class="col-0 col-lg-2 d-none d-lg-block ms-0" id="side-nav-id" style="background-color: #202936; ">
            <?php include 'sidenav.php'; ?>
        </div>
        <!--end sidebar col-->

        <div class="col-12 col-md-9 mx-auto">
           <br>
          

           <?php 


            $errors = array( 'email' => '', 'current_password' => '',  'new_password' => '', 'confirm_password' => '', 'both_password' => '');

            if (isset($_POST['edit_profile'])) {

              if (empty($_POST['edit_email'])) {
                $errors['email'] = 'Email is required';
              } else {
                $email = $_POST['edit_email'];
                // check if e-mail address is well-formed
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                  $errors['email'] = 'Invalid email format';
                }
                //$admin_email = mysqli_real_escape_string($db_conn, $_POST['admin_email']);

                $sqlE= "SELECT * FROM donor WHERE email = '$email' ";
                $result_e=mysqli_query($db_conn, $sqlE); 

                //extra validation
                if(mysqli_num_rows($result_e) > 0){
                  $errors['email']= 'Email already Exists';
                }
                
              }
              if (array_filter($errors)) {
                //echo errors in the form
              }else{

                if (mysqli_query($db_conn, "UPDATE donor SET email = '$email' WHERE admin_id = '$admin_id' ")) {
                  ?>
                  <script type="text/javascript">
                    alert("Update Successful!"); 
                    location.href='profile.php';
                  </script>
                  <?php 
                }else{
                  ?>
                  <script type="text/javascript">
                    alert("Unable to Update!"); 
                  </script>
                  <?php
                }//end else

              }//end else


            }//end if isset post









            if (isset($_POST['change_password'])) {
  

            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if (empty($_POST['current_password'])) {
              $errors['current_password'] = 'Password is required';
            } else {
              if (strlen($_POST['current_password']) < 4) {
                $errors['current_password'] = 'Password cannot be less than 4 characters';
              }else{
                $current_password = $_POST['current_password'];
              }
            }

            if (empty($_POST['new_password'])) {
              $errors['new_password'] = 'New Password is required';
            } else {
              if (strlen($_POST['new_password']) < 4) {
                $errors['new_password'] = 'Password cannot be less than 4 characters';
              }else{
                $new_password = $_POST['new_password'];
              }
            }

            if (empty($_POST['confirm_password'])) {
              $errors['confirm_password'] = 'Password Confirmation is required';
            } else {
              if (strlen($_POST['confirm_password']) < 4) {
                $errors['confirm_password'] = 'Password Confirmation cannot be less than 4 characters';
              }else{
                $confirm_password = $_POST['confirm_password'];
              }
            }


            $current_password=stripcslashes($current_password);
            $new_password=stripcslashes($new_password);
            $confirm_password=stripcslashes($confirm_password);

            $current_password=mysqli_real_escape_string($db_conn, $current_password);
            $new_password=mysqli_real_escape_string($db_conn, $new_password);
            $confirm_password=mysqli_real_escape_string($db_conn, $confirm_password);


            if (array_filter($errors)) {
              //echo errors in the form
            }else{

              /*$admin_id=$_SESSION['admin_id'];
              $sql_pass= "SELECT * FROM donor WHERE admin_id='$admin_id' AND admin_password = '$current_password' LIMIT 1";
              //$result_pass=mysqli_query($db_conn, $sql_pass);
              $query_pass= mysqli_query($db_conn, $sql_pass);
              $row_pass = mysqli_fetch_array($query_pass);
              $db_id = $row_pass['admin_id'];
              $db_curr_password = $row_pass['admin_password'];*/

              if ($current_password !== $admin_password) {
                $errors['current_password']= 'Your current password is not correct';
              }elseif($new_password !== $confirm_password){
                $errors['both_password']= 'Make sure both passwords are the same';
              }else{

                $sqll = "UPDATE donor SET admin_password='$new_password' WHERE admin_id='$admin_id'  ";


                 //save to db and check
                if (mysqli_query($db_conn, $sqll)) { 
                  //$_SESSION['password']=$new_password;
                  //success
                 ?>
                  <script type="text/javascript">
                    alert("Password Update Successful"); 
                    location.href="profile.php";
                  </script>
                 
                 <?php 


                }else{
                  //error

                  echo 'Error updating record: ' . mysqli_error($db_conn);
                   ?>
                <script type="text/javascript">
                  alert("Unable to update Password"); 
                  //location.href="profile.php";
                </script>
               
               <?php 
                }  


              }


            }


          }



            ?>




          <div >

            <h5 class="my-1 p-2 text-center">Donor's Profile</h5>
            <div class="card wow fadeIn mx-4 p-4 border-0 rounded shadow-sm" data-wow-duration="">
              <form class="d-flex flex-column flex-md-row justify-content-around row">
                

                <div class="form-group col-md-5 mb-3">
                  <label for="firstname" class="">First Name</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 text-capitalize" id="firstname" value="<?php echo $firstname; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="lastname" class="">Last Name</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 text-capitalize" id="lastname" value="<?php echo $lastname; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="email" class="">Email</label>
                  <input type="email" readonly class="form-control-plaintext border rounded px-3 " id="email" value="<?php echo $email; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="username" class="">Username</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 " id="username" value="<?php echo $username; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="gender" class="">Gender</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 " id="gender" value="<?php echo $gender; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="blood_type" class="">Blood Type</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 " id="blood_type" value="<?php echo $blood_type; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="phone_number" class="">Phone Number</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 " id="phone_number" value="<?php echo $phone_number; ?>">
                </div>
                

                <div class="form-group col-md-5 mb-3">
                  <label for="age" class="">Age</label>
                  <?php 
                    //$dob = $dob;
                    $dob_object = new DateTime($dob);
                    $today = new DateTime();
                    $age_interval = $dob_object->diff($today);
                    $age = $age_interval->y;

                   ?>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 " id="age" value="<?php echo $age; ?> years old">
                </div>


                <div class="form-group col-md-5 mb-3">
                  <label for="location" class="">Location</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 " id="location" value="<?php echo $location; ?>">
                </div>

                
              </form>


            </div>
            <!--end card--> 
            <br>


            
            <h5 class="my-1 p-2 text-center">Edit Profile</h5>  
            
            <div class="card wow fadeIn mx-4 p-4 border-0 rounded shadow-sm" data-wow-duration="">
              <form method="POST" action="" class="d-flex flex-column flex-md-row justify-content-around row">
                

                <div class="form-group col-md-5 mb-3">
                  <label for="firstname" class="">First Name</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 text-capitalize" id="firstname" value="<?php echo $firstname; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="lastname" class="">Last Name</label>
                  <input type="text" readonly class="form-control-plaintext border rounded px-3 text-capitalize" id="lastname" value="<?php echo $lastname; ?>">
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="email" class="">Email</label>
                  <input type="email" class="form-control-plaintext border rounded px-3" name="edit_email" id="email" value="<?php echo $admin_email; ?>" placeholder="">
                  <div class="text-danger"><?php echo $errors['email']; ?></div>
                </div>

               
                <div class="form-group col-12 mb-1">
                  <input type="submit" name="edit_profile" class="btn btn-primary mt-4 d-block mx-auto" value="Send">
                </div>


              </form>


            </div>
            <!--end card-->
            <br>





            <h5 class="my-1 p-2 text-center">Change Password</h5>  
            
            <div class="card wow fadeIn mx-4 p-4 border-0 rounded shadow-sm" data-wow-duration="">
              <form method="POST" action="" class="d-flex flex-column flex-md-row justify-content-around row">
                

                <div class="form-group col-12 col-md-10 mb-3">
                  <label for="current_password" class="">Current Password</label>
                  <input type="password" class="form-control-plaintext border rounded px-3 text-capitalize w-100 w-md-50" name="current_password" id="current_password" placeholder="Enter Current Password">
                  <div class="text-danger"><?php echo $errors['current_password']; ?></div>
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="new_password" class="">New Password</label>
                  <input type="password" class="form-control-plaintext border rounded px-3 text-capitalize" name="new_password" id="new_password" placeholder="Enter New Password">
                  <div class="text-danger"><?php echo $errors['new_password']; ?></div>
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="confirm_password" class="">Confirm Password</label>
                  <input type="password" class="form-control-plaintext border rounded px-3 text-capitalize" name="confirm_password" id="confirm_password" placeholder="Confirm New Password">
                  <div class="text-danger"><?php echo $errors['confirm_password']; ?></div>
                </div>

                <div class="form-group col-12 mb-1">
                  <input type="submit" name="change_password" class="btn btn-primary mt-4 d-block mx-auto" value="Change Password">
                </div>


              </form>


            </div>
            <!--end card-->
            <br>


            

          </div>
          <!--end parent div-->



            


        </div>
        <!--end main col-->


    </div>
    <!--end parent row-->

    


    <?php include 'conns/js_links5.php'; ?>
    <script type="text/javascript">
        let screenWd = window.innerWidth;
        let sidenav = document.getElementById("side-nav-id");
        //let gt_sidenav = sidenav.classList.add('d-none');
        if (screenWd < 769) {
            sidenav.classList.add('d-none');
        }else{
            sidenav.classList.add('d');
        }
    </script>    
</body>
</html>
<?php }else{
  header("Location: index.php");
  exit();
}//end end isset session 
?>