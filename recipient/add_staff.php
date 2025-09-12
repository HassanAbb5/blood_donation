<?php 
   session_start();
   if (isset($_SESSION['recipient_id']) ) {
   include 'database/db_conn.php'; 
   $page = 'blood_requests';


   $recipient_id = $_SESSION['recipient_id']; 
 
   $get_recipient = mysqli_query($db_conn, "SELECT * FROM recipient WHERE recipient_id = '$recipient_id' ");
   $row = mysqli_fetch_assoc($get_recipient);


    $firstname = $row['firstname'];
   $lastname = $row['lastname'];
   $email = $row['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Requests</title>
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
           
  


        <div >
            <?php include 'add_staff_code.php'; ?>

            
            <h5 class="my-1 p-2 text-center">Add Blood specialist</h5>  
            
            <div class="card wow fadeIn mx-4 p-4 border-0 rounded shadow-sm" data-wow-duration="">
              <form method="POST" action="" class="d-flex flex-column flex-md-row justify-content-around row">
                

                <div class="form-group col-md-5 mb-3">
                  <label for="firstname" class="">First Name</label>
                  <input type="text" class="form-control-plaintext border rounded px-3 text-capitalize" name="firstname" id="firstname" placeholder="Enter Firstname">
                  <div class="text-danger"><?php echo $errors['firstname']; ?></div>
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="lastname" class="">Last Name</label>
                  <input type="text" class="form-control-plaintext border rounded px-3 text-capitalize" name="lastname" id="lastname" placeholder="Enter Lastname">
                  <div class="text-danger"><?php echo $errors['lastname']; ?></div>
                </div>

                <div class="form-group col-md-8 mb-3">
                  <label for="email" class="">Email</label>
                  <input type="email" class="form-control-plaintext border rounded px-3" name="email" id="email" placeholder="Enter Email">
                  <div class="text-danger"><?php echo $errors['email']; ?></div>
                </div>

                
                <div class="form-group col-md-5 mb-3">
                  <label for="new_password" class="">Password</label>
                  <input type="password" class="form-control-plaintext border rounded px-3 text-capitalize" name="password" id="new_password" placeholder="Enter Password">
                  <div class="text-danger"><?php echo $errors['password']; ?></div>
                </div>

                <div class="form-group col-md-5 mb-3">
                  <label for="confirm_password" class="">Confirm Password</label>
                  <input type="password" class="form-control-plaintext border rounded px-3 text-capitalize" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
                  <div class="text-danger"><?php echo $errors['confirm_password']; ?></div>
                  <div class="text-danger"><?php echo $errors['both_password']; ?></div>
                </div>

                <div class="form-group col-12 mb-1">
                  <input type="submit" name="add_staff" class="btn btn-primary mt-4 d-block mx-auto" value="Add">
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