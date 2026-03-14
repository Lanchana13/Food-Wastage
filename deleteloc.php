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
-->
      </style>
</head>
   <!-- body -->
   <body class="main-layout contact-page">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"></div>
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
               
            <?php 
	 
//$h="";
	$a=$_GET["Id"];
	//$b=$_POST["d2"];
	//$c=$_POST["pono"];
//echo $c;

	//echo("<p align=center style=color:white;>DELETE FROM LOCATION</p>");


$db = new mysqli("localhost", "root", "", "foodwaste2022");

if ($db->connect_errno) {
echo "Failed to connect to MySQL: (" 
. $db->connect_errno . ") " . $db->connect_error;
}
//echo "<h1 align=center> Order History</h1>";

//$sql="select * from consigner_invoiceentry where ORDERNO like '{$c}' AND ORDERDATE >= '{$a}' AND  ORDERDATE <= '{$b}'"; 
//echo $sql;
// sql to delete a record
$sql = "DELETE FROM location where Id like '{$a}'"; 

if ($db->query($sql) === TRUE) {
  echo("<h1 style=color:white align=center>"."Deleted Successfully" ."<h1>");
} else {
  echo "Error deleting record: " . $db->error;
}

$db->close();


?>
         </div>
      </div>
      <!-- end Contact -->
      <!-- footer -->
            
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