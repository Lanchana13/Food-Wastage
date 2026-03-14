<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>memorial books</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
      <style type="text/css">
<!--
.style1 {color:#FFFFFF;}
.style2 {color:#FFFFFF;}
.style3 {	font-size: 12px;
	color: #000000;
}
-->
      </style>
</head>
   <!-- body -->
   <body class="main-layout contact-page">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#" /></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <header>
         <!-- header inner -->
         <div class="header">
            <div class="container">
               <div class="row">
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                  <div  style="color:#FFFFFF;"> <a href="index.html" style="color:#FFFFFF; font-size:16px; font-weight:bold;
						   font-family: 'Roboto', sans-serif;>
">FOOD WASTAGE REDUCTION MANAGEMENT</a> 
                        </div>
              </div>
                  <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <div class="menu-area">
                        <div class="limit-box">  <nav class="main-menu">
                              <ul class="menu-area-main">
                                <li > <a href="adminpage.php">Home</a> </li>
                                  <li > <a href="dash/dashboardadmin.php">Dash-Board</a> </li>
                                 <li> <a href="editpwdadmin.php">EDIT PWD</a> </li>
                                 <li><a href="addeditloc.php">ADD /EDIT</br> LOCATION</a></li>
                                 <li><a href="donardet.php">DONAR </br>DONATION </br> DETAILS</a></li>
                                 <li ><a href="receiverdet.php">RECEIVER <br>DETAILS</a></li>
                                  <li><a href="contact.php">Sign Out</a></li>
                              </ul>
                           </nav>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         </div>
         <!-- end header inner -->
      </header>
      <!-- end header -->
      <div class="about-bg">
         <div class="container">
            <div class="row">
               <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                  <div class="abouttitle"></BR>>
                     <h2>Welcome To Admin Page</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Contact -->
      <div class="Contact">
   <div class="container">
     <div class="row">
               <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
               <form  name="contact" method="post" action="">
				  <table width="49%" height="278" border="0" align="center" cellpadding="10" cellspacing="10">
      <tr>
                        <td><span class="style2">Location Id</span></td>
                        <td>&nbsp;</td>
                        <td><input name="textfield" type="text" id="textfield3" class="style3" value="<?php $a=$_GET["area"];echo $a;?>"/></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td width="23%"><span class="style2">City</span></td>
                        <td width="8%">&nbsp;</td>
                        <td width="46%"><label>
                          <input name="a" type="text" class="style3" id="textfield" value="Bangalore" readonly/>
                        </label></td>
                        <td width="6%">&nbsp;</td>
                        <td width="17%">&nbsp;</td>
                    </tr>
                      <tr>
                        <td><span class="style2">Area</span></td>
                        <td>&nbsp;</td>
                        <td><input name="b" type="text" id="textfield2" class="style3" /></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td><input type="submit" name="button" id="button"  value="Submit"  class="send-btn"/></td>
                        <td>&nbsp;</td>
                      </tr>
                 </table>
				</form>
               </div>
            <?php

	 if (isset($_POST['button']))
{
//$u=$_COOKIE['user'];
//$u=$_SESSION['user'];
//	echo $u;
	
$a=$_POST["textfield"];
$b=$_POST["a"];
$c=$_POST["b"];

/////////////////
$mysqli= new mysqli("localhost", "root", "", "foodwaste2022");

if ($mysqli->connect_errno) 
{
	echo "Failed to connect to MySQL: (". $db->connect_errno . ") " . $db->connect_error;
}
	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con,"foodwaste2022");

$query="update location set area='{$c}' where Id='{$a}'";

echo $query;

mysqli_query($con,$query);

	
	
			echo("Password  Updated Successfully" ."<h1>");
			
				
		
			



	
}
?>		<div id="success">		
	
            </div>
         </div>
      </div>
      <!-- end Contact -->
      <!-- footer -->
      <footer>
         <div class="footer">
            <div class="container">
               <div class="row pdn-top-30">
                  <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                     <div class="Follow">
                        <h3>Follow Us</h3>
                     </div>
                     <ul class="location_icon">
                        <li> <a href="#"><img src="icon/facebook.png"></a></li>
                        <li> <a href="#"><img src="icon/Twitter.png"></a></li>
                        <li> <a href="#"><img src="icon/linkedin.png"></a></li>
                        <li> <a href="#"><img src="icon/instagram.png"></a></li>
                     </ul>
                  </div>
                  <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12">
                     <div class="Follow">
                        <h3>Newsletter</h3>
                     </div>
                     <input class="Newsletter" placeholder="Enter your email" type="Enter your email">
                     <button class="Subscribe">Subscribe</button>
                  </div>
               </div>
            </div>
         </div>
         <div class="copyright">
            <div class="container">
               <p>Copyright 2019 All Right Reserved By <a href="https://html.design/">Free html Templates</a></p>
            </div>
         </div>
      </footer>
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <script src="js/plugin.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
   </body>
</html>