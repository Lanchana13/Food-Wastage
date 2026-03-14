<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
 <?php include "db.php" ?>
                <?php
			session_start();
if (isset($_POST['button']))
{
$a=$_POST["a"];
$b=$_POST["b"];
//$cp=$_POST["c"];



	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con,"foodwaste2022");

$query="update uploadfooddet set Status='{$b}'  where id='{$a}'";
//echo $query;
mysqli_query($con,$query);
	echo( "<script>alert('Status Updated successfully ');window.location='alertforrec.php';</script>");

	}
	
	

?>
      
</body>
</html>
