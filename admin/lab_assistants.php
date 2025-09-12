<?php 
   session_start();
  if (isset($_SESSION['admin_fname']) && isset($_SESSION['admin_lname']) && isset( $_SESSION['admin_email']) && isset($_SESSION['admin_id']) ) {
   include 'database/db_conn.php'; 
   $page = 'courses';


   $admin_id = $_SESSION['admin_id'];
   $admin_email = $_SESSION['admin_email'];
   //$admin_username = $_SESSION['admin_username'];
   $admin_fname = $_SESSION['admin_fname'];
   $admin_lname = $_SESSION['admin_lname'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipients</title>
    <style type="text/css">

        
        .fadeInRight, .fadeInLeft, .fadeInDown{animation-duration: ;}
          .dash.bi-people,.dash.bi-building,.dash.bi-people-fill{font-size: 2.4rem;}
          .dash.bi-question-square, .dash.bi-lightbulb-fill, .dash.bi-calendar3{ font-size: 2.2rem; }
          /*i.bi.responded{font-size: 2.8rem;}*/
          a.card-options{text-decoration: none;}
          .card:hover{transform: translateY(3px); transition: 0.2s;}
          .option div h1,h6{font-size: 2rem;}
          .brand-color-blue{color: #0000e6;}
          .text-black{color: black;}
          .text-brown{color: #b35900;}
          td.message{max-width: 15rem; text-overflow: ellipsis; white-space: nowrap; overflow: hidden;}
          td.message::first-letter,.subject::first-letter{text-transform: capitalize;}
          .session-drop{ text-decoration: none; }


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



        <?php 
          $errors = array( 'fullname' => '', 'email' => '');

            if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['add_assistant'])) {


              //if($verified == 1){

              if (empty($_POST['fullname'])) {
                $errors['firstname'] = 'Enter fullname';
              } else {
                $fullname = $_POST['fullname'];
                                        
              }

              
              if (empty($_POST['email'])) {
                $errors['email'] = "Enter email";
              } else {
                $email = $_POST['email'];
                                        
              }


              if (array_filter($errors)) {
                //echo errors in the form
              }else{

                if (mysqli_query($db_conn, "INSERT INTO lab_assistant (fullname, email) VALUES('$fullname', '$email')")) {

                  
                    ?>
                  <script type="text/javascript">
                    alert("Lab assistant added"); 
                  </script>
                  <?php 

                   
                  
                }else{//end if
                  ?>
                    <script type="text/javascript">
                      alert("Not even able to record donation"); 
                    </script>
                    <?php
                }//end else

              }//end if array filter

            //}


            }//end isset check

           ?>
            








        <div class="col-12 col-md-9 mx-auto">
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Lab Assistants</h4>


            <div class="d-flex justify-content-end">
                  
            <a class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#add_lab_assistant" aria-expanded="false" aria-controls="add_lab_assistant">
              <i class="fa fa-plus"></i> Add lab assistant
            </a>
          </div>


          <div class=" collapse col-11 col-md-9 col-lg-7 mx-auto border rounded p-3" id="add_lab_assistant">
            <div class="card card-body px-3 mb-5">
            <h4 class="text-center">Add Lab Assistant</h4>

            <form method="POST" action="" class="d-flex flex-column flex-md-row justify-content-around row">
                              
                
                <div class="form-group col-md-5 mb-3">
                  <label for="fullname" class="">Full name </label>
                  <input type="text" class="form-control-plaintext border rounded px-3 text-capitalize" name="fullname" id="fullname" placeholder="Enter fullname " required>
                  <div class="text-danger"><?php echo $errors['fullname']; ?></div>
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="email" class="">Email</label>
                  <input type="email" class="form-control-plaintext border rounded px-3" name="email" id="email" placeholder="Enter email " required>
                  <div class="text-danger"><?php echo $errors['email']; ?></div>
                </div>
                
                               

                <div class="form-group col-12 mb-1">
                  <input type="submit" name="add_assistant" class="btn btn-primary mt-4 d-block mx-auto" value="Add lab assistant">
                </div>


              </form>                



          </div>
        </div>






          <?php 
          /*
            if (isset($_GET['level']) && isset($_GET['semester'])) {
              
              //$session_id = $_GET['session'];
              $level = $_GET['level'];
              $semester = $_GET['semester'];

              /*$get_ses = mysqli_query($db_conn, "SELECT * FROM session WHERE session_id = '$session_id' ");
              if (mysqli_num_rows($get_ses) > 0){
                $the_sess = mysqli_fetch_assoc($get_ses);
                $start_end_sess = $the_sess['start_end'];              
              ?>

              <h5 class="text-center mb-4">Level <?php echo $level ?> | <?php echo $semester; if($semester == 1){echo 'st';}else{echo 'nd';} ?> Semester</h5>

             
              <h5><a href="get_fac_courses.php" class="btn btn-primary"><i class="fa fa-chevron-left"></i>Back</a></h5>
              <br>
              
              <?php
                //}//end if mysqli session*/
              
              $get_asstnts = mysqli_query($db_conn, "SELECT * FROM lab_assistant ");
              if (mysqli_num_rows($get_asstnts) > 0):                             

          ?>


          




          <div class="table-responsive" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Full Name</th>
                        
                        <th scope="col">Email</th>
                        
                        
                      </tr>
                    </thead>
                    <tbody>

                      <?php 
                        $count = 0;
                        while($count < mysqli_num_rows($get_asstnts)){
                        while($asstnt = mysqli_fetch_assoc($get_asstnts)){
                          $count++;
                          $assistant_id = $asstnt['assistant_id'];
                          $fullname = $asstnt['fullname'];
                          
                          $email = $asstnt['email'];
                          
                      ?>
                      
                      <tr>
                        <th scope="row"><?php echo $count; ?></th>
                        <td><?php echo $fullname; ?></td>
                        <td><?php echo $email; ?></td>
                        
                        
                      </tr>

                    

          <?php         


                      }//end while mysqli fetch assoc
                    }//end while count

            ?>

                    </tbody>
                  </table>

          </div>

          <?php

          else:
            ?>
            <h2 class="text-center p-5 fw-bold">There are none yet!</h2>
            <?php
          endif;









            /*}else{//else if isset $_GET
              ?>
              <script type="text/javascript">
                location.href='courses.php';
              </script>
              <?php
            }//else isset $_GET*/
           ?>

          
          <!--end child div-->

            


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