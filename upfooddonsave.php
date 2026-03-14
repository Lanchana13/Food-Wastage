<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
 <?php include "db.php" ?>
                   
                   
<?php 

if (isset($_POST['button']))
{


$a1=$_POST["a1"];
$a=$_POST["a"];
$b=$_POST["b"];
$c=$_POST["c"];
$d=$_POST["d"];
$e=$_POST["e"];
$e1=$_POST["file"];
$f=$_POST["f"];
$g=$_POST["g"];
$h=$_POST["h"];
$i=$_POST["i"];
$j=$_POST["textfield"];
$k=$_POST["textfield2"];



$query = "insert into uploadfooddet values('$a1','$a','$b','$c','$d','$e','$e1','$f','$g','$h','$i','$j','$k','Pending')";

//echo $query;
mysqli_query($con,$query);


echo( "<script>alert('Registered Successfully ');window.location='donarpage.php';</script>");

}


?>
</body>
</html>
