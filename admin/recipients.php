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

        <div class="col-12 col-md-9 mx-auto">
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Specialists</h4>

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
              
              $get_recpnts = mysqli_query($db_conn, "SELECT * FROM recipient ");
              if (mysqli_num_rows($get_recpnts) > 0):                             

          ?>


          <?php 

            if (isset($_POST['delete_course'])) {
                $course_id = $_POST['course_id'];

                if (mysqli_query($db_conn, "DELETE FROM course WHERE course_id = '$course_id' AND level = '$level' AND semester = '$semester' ")) {
                  ?>
                  <script type="text/javascript">
                    alert("Course Deleted"); 
                    //location.href="regd_courses.php";
                  </script>
                  <?php
                }else{
                  ?>
                  <script type="text/javascript">
                    alert("Unable to delete course"); 
                    
                  </script>
                  <?php
                }

              }//end if add/register a course to dept




              if (isset($_POST['verify'])) {
                $recipient_id = $_POST['recipient_id'];

                if (mysqli_query($db_conn, "UPDATE recipient SET verified = '1' WHERE recipient_id = '$recipient_id' ")) {
                  ?>
                  <script type="text/javascript">
                    alert("Verified Successfully"); 
                  </script>
                  <?php
                }else{
                  ?>
                  <script type="text/javascript">
                    alert("Unable to verify"); 
                  </script>
                  <?php
                }

              }//end if add/register 


              if (isset($_POST['verify_internal'])) {
                $recipient_id = $_POST['recipient_id'];

                if (mysqli_query($db_conn, "UPDATE recipient SET verified = '3' WHERE recipient_id = '$recipient_id' ")) {
                  ?>
                  <script type="text/javascript">
                    alert("Verified Successfully"); 
                  </script>
                  <?php
                }else{
                  ?>
                  <script type="text/javascript">
                    alert("Unable to verify"); 
                  </script>
                  <?php
                }

              }//end if add/register 

          ?>





          <div class="table-responsive" id="">
            
            <table class="table align-middle">
                    <thead style="">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">First Name</th>
                        <th scope="col">Last Name</th>
                        <th scope="col">Email</th>
                        
                        <th scope="col"></th>
                        
                      </tr>
                    </thead>
                    <tbody>

                      <?php 
                        $count = 0;
                        while($count < mysqli_num_rows($get_recpnts)){
                        while($rcpnts = mysqli_fetch_assoc($get_recpnts)){
                          $count++;
                          $recipient_id = $rcpnts['recipient_id'];
                          $firstname = $rcpnts['firstname'];
                          $lastname = $rcpnts['lastname'];
                          $email = $rcpnts['email'];
                         
                      ?>
                      
                      <tr>
                        <th scope="row"><?php echo $count; ?></th>
                        <td><?php echo $firstname; ?></td>
                        <td><?php echo $lastname; ?></td>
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