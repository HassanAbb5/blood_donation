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

        <div class="col-12 col-md-9 mx-auto mb-5 pb-5">
           
          <h4 class="my-1 p-2 border border-start-0 border-end-0 text-center">Recipient</h4>

          <?php 
          
            if (isset($_GET['recipient_id']) ) {
              
              //$session_id = $_GET['session'];
              $recipient_id = $_GET['recipient_id'];

              /*$get_ses = mysqli_query($db_conn, "SELECT * FROM session WHERE session_id = '$session_id' ");
              if (mysqli_num_rows($get_ses) > 0){
                $the_sess = mysqli_fetch_assoc($get_ses);
                $start_end_sess = $the_sess['start_end'];              
              ?>

              <h5 class="text-center mb-4">Level <?php echo $level ?> | <?php echo $semester; if($semester == 1){echo 'st';}else{echo 'nd';} ?> Semester</h5>
              */
             ?>
              <h5><a href="recipients.php" class="btn btn-primary"><i class="fa fa-chevron-left"></i>Back</a></h5>
              <br>
              
              <?php
                //}//end if mysqli session
              
              $get_recpnt = mysqli_query($db_conn, "SELECT * FROM recipient WHERE recipient_id = '$recipient_id' ");
                            
              $rcpnts = mysqli_fetch_assoc($get_recpnt);

              $recipient_id = $rcpnts['recipient_id'];
              $name = $rcpnts['name'];
              $location = $rcpnts['location'];
              $email = $rcpnts['email'];
              $verified = $rcpnts['verified'];
              $document = $rcpnts['document'];
          ?>


          <?php 

            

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


          <div class="card p-5 col-6 mx-auto">
            <img src="../recipient/<?php echo $document; ?>" class="document mb-3"><br>
            <h5 class="text-center"><?php echo $name; ?></h5>

            <div class="d-flex justify-content-around">
              <?php 
                          if($verified == '0') {
                         ?>
                         <td>
                          <form method="POST" action="">
                            <input type="hidden" name="recipient_id" value="<?php echo $recipient_id; ?>">
                            <input class="ml-auto btn btn-success" type="submit" name="verify" value="Verify">
                          </form>
                        </td>

                        <td>
                          <form method="POST" action="">
                            <input type="hidden" name="recipient_id" value="<?php echo $recipient_id; ?>">
                            <input class="ml-auto btn btn-success" type="submit" name="verify_internal" value="Verify as Staff">
                          </form>
                        </td>
                         <?php 
                          }else{
                         ?>
                        <td>
                          <form method="POST" action="">
                            <input type="hidden" name="recipient_id" value="<?php echo $recipient_id; ?>">
                            <input class="ml-auto btn btn-success disabled" type="submit" name="verified" value="Verified">
                          </form>
                        </td>
                         <?php 
                          }

              ?>
            </div>
          </div>



          <?php

            }else{//else if isset $_GET
              ?>
              <script type="text/javascript">
                location.href='recipients.php';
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