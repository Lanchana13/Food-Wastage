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
.style2 {color:#000;}
-->
      </style>
</head>
   <!-- body -->
   <body class="main-layout contact-page">
      <!-- loader  -->
     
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
">FOOD WASTAGE REDUCTION MANAGEMENT</a>                        </div>
              </div>
               <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <div class="menu-area">
                        <div class="limit-box">
                           <nav class="main-menu">
                              <ul class="menu-area-main">
                                <li > <a href="donarpage.php">Home</a> </li>
                                 <li> <a href="editpwddonar.php">EDIT PWD</a> </li>
                                 <li><a href="upfooddon.php">UPLOAD FOOD DONATION</a></li>
                                  <li><a href="receiveralert.php">RECEIVER ALERT</a></li>
                                   <li><a href="index.php">Signout</a></li>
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
                  <div class="abouttitle">
                     <h2>Upload Food Details</h2>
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
               <form action="upfooddonsave.php" method="post" name="contact" class="text-left">
				  <table width="1025" height="461" border="0" align="center" cellpadding="0" cellspacing="0">
<tr>
  <td width="149" height="62"> <div align="left"><span class="style1">Food Id </span></div></td>
  <td width="545"><input type="text" name="a1" class="style2" value="<?php 	$mysqli= new mysqli("localhost", "root", "", "foodwaste2022");
if ($mysqli->connect_errno) 
{
	echo "Failed to connect to MySQL: (". $db->connect_errno . ") " . $db->connect_error;
}
$sql="select * from  uploadfooddet";
$result=$mysqli->query($sql);
$cnt=0;
$cnt=$result->num_rows+1 ;
echo $cnt; 
?>" /></td>
  <td width="101"><div align="left"><span class="style1">Upload Picture </span></div></td>
  <td width="218"><input type="file" name="file"   class="style2"/></td>
  <td width="12">&nbsp;</td>
</tr>
<tr>
              <td><div align="left"><span class="style1">Name</span></div></td>
                        <td><input type="text" name="a" id="a"  class="style2" pattern="[A-Za-z]+" title="letters only" required/></td>
                        <td><div align="left"><span class="style1">Qunatity</span></div></td>
                        <td><input type="text" name="f" id="f" class="style2"  required/></td>
                        <td>&nbsp;</td>
</tr>
                 
                      <tr>
                        <td height="56"><div align="left"><span class="style1">Email id</span></div></td>
                        <td><input type="text" name="b" id="b" class="style2" value="<?php //session_start();
$username=$_COOKIE["user"];echo $username  ?>" /></td>
                        <td><div align="left"><span class="style1">Date</span></div></td>
                        <td><input type="text" name="g" id="g" class="style2" value="<?php date_default_timezone_set('Asia/Kolkata');
$date = date('d-m-y');
//$date = date('i');
echo $date; ?>" ></td>
                        <td>&nbsp;</td>
                      </tr>
                           <tr>
                        <td><div align="left"><span class="style1">Food Type</span></div></td>
                        <td><select name="c">
                          <option value="VEG"> VEG</option>
                          <option value="NON-VEG"> NON-VEG</option>
                        </select></td>
                        <td><div align="left"><span class="style1">Time</span></div></td>
                        <td><input type="text" name="h" id="h" class="style2" value="<?php date_default_timezone_set('Asia/Kolkata');
$date = date('h:i:s');
//$date = date('i');
echo $date; ?>"></td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td height="60"><div align="left"><span class="style1">City</span></div></td>
                        <td><select name="d" id="select6" style="width: 190px" class="style2">
                          <?php
		  
$db = new mysqli("localhost", "root", "", "foodwaste2022");
//echo $db;
if ($db->connect_errno) {
echo "Failed to connect to MySQL: (" 
. $db->connect_errno . ") " . $db->connect_error;
}


$sql="select distinct(City) from  location";
echo $sql;
$result_db = $db->query($sql) or die("Error!");
$all_result = $result_db->fetch_all();
$u="";
foreach ($all_result as $row) 
{
$u=$row[0];
    ?>
                          <option value=<?php echo "$u" ?> ><?php echo"$u" ?></option>
                          <?php
}
 ?>
                        </select></td>
                        <td><div align="left"><span class="style1">Expiry Date</span></div></td>
                        <td><input type="date" name="i" id="d" class="style2"  required/></td>
                        <td>&nbsp;</td>
                      </tr>
                       <tr>
                        <td height="43"><div align="left"><span class="style1">Location</span></div></td>
                        <td><span class="style1 style1">
                          <label>
                          <textarea name="e"  class="style2" id="e"></textarea>
                          <a href="selectlocation.php"><img src="location.jpg" alt="" width=70 height="44"/></a></label>
                          <label>
                          <input type="text" name="textfield" id="textfield"  class="style2" value="<?php   $a1=$_COOKIE["long"];echo $a1; ?>">
                          </label>
                          <input type="text" name="textfield2" id="textfield2"  class="style2" value="<?php $a2=$_COOKIE["lat"];echo $a2; ?>">
                        </span></td>
                        <td><span class="style1 style1">
                          <label></label>
                        </span></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                       
                       
                      <tr>
                        <td>&nbsp;</td>
                        <td colspan="4"><div align="center">
                          <input type="submit" name="button" id="button" value="submit"  class="send-btn"  />
                        </div></td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                  </table>
			      <br />
		          <br />
		          <br />    
		          <br />
			      <br />
			  </form>
               </div>
            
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
     
   </body>
</html>