<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Home Page</title>

	<style type="text/css">
		/*@font-face{ font-family: poppinsR; src: url(fonts/poppins-font/Poppins-Regular.ttf);}*/
		:root{ --light: #fefefe; --mainCol: #000099; --dark: #000000; }

		*{
			margin: 0; padding: 0; list-style: none; text-decoration: none; font-family: "poppinsR", sans-serif; box-sizing: border-box; 
		}
		body{background: var(--light); }
		header{width: 100%; height: 70px; background: var(--mainCol); display: flex; align-items: center; justify-content: space-between; padding: 0 150px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.3); border-radius:0; }
		.logo{font-size: 2rem; font-weight: 900; color: var(--light);}
		.logo img{width: 2.5rem; height: auto; }
		.hamburger-icon{display: none;}
		.nav-bar ul{display: flex;}
		.nav-bar ul li a{display: block; color: var(--light); font-size: 0.9rem; padding: 10px 25px; border-radius: 50px; transition: 0.2s; margin: 0 5px; }
		.nav-bar ul li a:hover{ color:var(--mainCol); background:var(--light);  }
		.nav-bar ul li a.active{ color: var(--mainCol); background: var(--light);  }





		@media only screen and (max-width: 1300px) {

			header{padding: 0 70px;}

		}
		@media only screen and (max-width: 1100px) {

			header{padding: 0 50px;}

		}
		@media only screen and (max-width: 900px) {

			header{padding: 0 40px; position: sticky; top:0;}
			.hamburger-icon{ display:block; cursor: pointer; border: 1px solid #d9d9d9; border-radius: 5px; padding:5px 10px; }
			.hamburger-icon .line{ width:30px; height: 3px; background: #d9d9d9; margin: 6px 0; }
			.hamburger-icon:hover{ border-color: var(--light); }
			.hamburger-icon:hover .line{ background: var(--light); }
			.nav-bar{ position:absolute; overflow: hidden; height: 0; top:50px; right:0; left:0; width:100%;  background: var(--mainCol); transition: 0.2s; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.3); margin-top: ; padding-top: 50px;}
			.nav-bar.active{ height: 300px; }
			.nav-bar ul{ display: flex; justify-content: center; align-items: center; flex-direction: column; /*display:block; width: fit-content; margin: 50px auto 0 auto; opacity: 0;*/ }
			.nav-bar.active ul{ opacity: 1; }
			.nav-bar ul li a{ margin-top: 5px; margin-bottom:5px; text-align: center; transition: 0.5s; color:;  }


		}

		



	</style>
</head>
<body>
	
	<header>
		
		<div class="logo"> <img src="images/dept_logo.png">FOC Past Q</div>
		<div class="hamburger-icon">
			<div class="line"></div>
			<div class="line"></div>
			<div class="line"></div>
		</div>

		<nav class="nav-bar">
			<ul>
				<li>
					<a href="#" class="<?php if($page == 'home'){ echo 'active';} ?>">Home</a>
				</li>
				</li>
				<li>
					<a href="#" class="<?php if($page == 'about_us'){ echo 'active';} ?>">About Us</a>
				</li>
				
			</ul>
		</nav>

	</header>


	


	

</body>
	<script type="text/javascript">
		hamburger = document.querySelector(".hamburger-icon");
		hamburger.onclick = function(){
			navBar = document.querySelector(".nav-bar");
			navBar.classList.toggle("active");
		}
	</script>
</html>