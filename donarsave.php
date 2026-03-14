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



$a=$_POST["a"];
$b=$_POST["b"];
$c=$_POST["c"];
$d=$_POST["d"];




$query = "insert into dsignup values('$a','$b','$c','$d')";

//echo $query;
mysqli_query($con,$query);


echo( "<script>alert('Registered Successfully ');window.location='index.php';</script>");

}


?>
</body>
</html>
