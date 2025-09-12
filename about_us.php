<?php 
   session_start();
   include 'database/db_conn.php'; 
   $page = 'about_us';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <style type="text/css">
        
        

         .about-us{ font-size: 2.3rem; color: var(--brand-color); text-align:center; }
         img.club{ width: 8rem; height:auto; float: left; margin: 1.5rem; }
         h4.head{ text-transform: ; font-family: gothamB; font-weight:; margin-top: 1rem; margin-bottom: 0.1rem; color: var(--brand-color); text-align: left; }



        /* Small devices (landscape phones, 576px and up)*/
        @media (min-width: 576px) { 


        }

        /* Medium devices (tablets, 768px and up)*/
        @media (min-width: 768px) { 

            
            
        }

        /* Large devices (desktops, 992px and up)*/
        @media (min-width: 992px) { 

            .about-us{ font-size: 3rem; color: var(--brand-color); text-align:center; }
            img.club{ width: 10rem; height:auto; float: left; margin: 3rem; }
            h4.head{ text-transform: ; font-family: gothamB; font-weight:; margin-top: 1.5rem; margin-bottom: 0.1rem; color: var(--brand-color); }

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
    <?php include 'nav.php'; ?>
    
   
    <div class="container-fluid" >

        <h1 class="gothamB about-us">ABOUT US</h1>

        <div class="row d-flex justify-content-center mb-5">
            <div class="col-10 col-md-9 col-lg-7">
                
                <img src="images/tech_club4.png" class="club d-none">
                <div class="" style="text-align: justify;">
                    <h4 class="head">Our Mission</h4>
                    The Online Blood Donation Management System is dedicated to revolutionizing the way blood donation is managed, making it more efficient, accessible, and user-friendly. Our mission is to bridge the gap between blood donors and recipients by leveraging technology to ensure timely and life-saving donations. We aim to simplify the donation process while enhancing coordination between donors, hospitals, and healthcare organizations.

                    <h4 class="head">Enhancing Blood Donation Through Technology</h4>
                    We believe in harnessing the power of digital innovation to tackle the challenges associated with blood donation. Our platform is designed to streamline donor registration, simplify blood requests, and facilitate real-time donor-recipient matching using location-based technology. With a user-centric interface, we prioritize ease of use, ensuring a seamless experience for donors, hospitals, and blood banks.

                    <h4 class="head"> Efficient Donor-Recipient Matching</h4>
                    One of the core features of our system is its smart donor-matching mechanism, which helps recipients find compatible donors nearby. Unlike traditional systems, our platform integrates real-time tracking, ensuring that urgent blood requests are fulfilled swiftly. This reduces delays and enhances the availability of blood in critical situations.

                    <h4 class="head">Secure and Transparent Donation Management</h4>
                    Trust and transparency are fundamental to our platform. We provide a comprehensive donation history tracking system, allowing donors to keep records of their past contributions and helping hospitals verify donor eligibility. This ensures a more accountable and efficient donation process.

                    <h4 class="head">Collaboration with Healthcare Institutions</h4>
                    We work closely with hospitals, blood banks, and health organizations to create a unified system that promotes voluntary blood donation. By fostering collaboration, we aim to address blood shortages and encourage a culture of regular blood donation, ultimately saving more lives.

                    <h4 class="head">Join Us in Making a Difference</h4>
                    Blood donation is a lifesaving act, and with the right technology, we can make it easier, faster, and more effective. Whether you are a donor, a healthcare provider, or someone in need, our platform is here to connect you with the right resources. Join us in our mission to create a world where no one has to struggle to find a life-saving blood donor.
                </div>

            </div>
        </div>

    </div>

    

    <?php include 'footer.php'; ?>

    <?php include 'conns/js_links5.php'; ?>    
</body>
</html>