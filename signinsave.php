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


$username=$_POST["lemail"];
$password=$_POST["lpassword"];
$logas=$_POST["radio"];



if($logas=="ADMIN")

 {
$sql="select * from admin where u='{$username}' and  pwd='{$password}'";
//echo $sql;
$found=0;

$result=$con->query($sql);

if($result->num_rows==1)
{	
	$found=1;
	
}
	if($found==1)
	{
		$_SESSION["ADMIN"]=$username;
		header('Location:adminpage.php');
		
	}
	
	else
	{
	echo( "<script>alert('Login Failed');window.location='signin.php';</script>");


	}
}
else if($logas=="RECEIVER")

 {
$sql="select * from  rsignup where Email_Id='{$username}' and  pwd='{$password}'";
//echo $sql;
$found=0;

$result=$con->query($sql);

if($result->num_rows==1)
{	
	$found=1;
	
}
	if($found==1)
	{
		$_SESSION["user"]=$username;
		
		header('Location:receiverpage.php');
		
	}
	
	else
	{
	echo( "<script>alert('Login Failed');window.location='signin.php';</script>");


	}
}
if($logas=="DONAR")

 {
$sql="select * from  dsignup where Email_Id='{$username}' and  pwd='{$password}'";
//echo $sql;
$found=0;

$result=$con->query($sql);

if($result->num_rows==1)
{	
	$found=1;
	
}
	if($found==1)
	{
	
	 setcookie("user",$username);
		//$_SESSION["user"]=$username;
		//$_SESSION["logas"]="donar";
		header('Location:donarpage.php');
		
	}
	
	else
	{
	echo( "<script>alert('Login Failed');window.location='signin.php';</script>");


	}
}





}
?>
</body>
</html>
