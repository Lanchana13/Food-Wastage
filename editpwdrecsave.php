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
$op=$_POST["a"];
$np=$_POST["b"];
$cp=$_POST["c"];

$username=$_SESSION["user"];

 
$sql="select * from rsignup where Email_Id='{$username}' and  pwd='{$op}'";
//echo $sql;
$found=0;

$result=$con->query($sql);

if($result->num_rows==1)
{	
	$found=1;
	
}
	if($found==1 &&	$np==$cp  )
	{

	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con,"foodwaste2022");

$query="update rsignup set pwd='{$np}'  where Email_Id='{$username}'";
//echo $query;
mysqli_query($con,$query);
	echo( "<script>alert('Password Updated successfully ');window.location='receiverpage.php';</script>");

	}
	
	else
	{
	echo( "<script>alert('Some thing went wrong Please Check');window.location='epwd.php';</script>");


	}
	
}
?>
</body>
</html>
