                <?php include "db.php" ?>
                <?php
			session_start();
if (isset($_POST['button']))
{
$op=$_POST["a"];
$np=$_POST["b"];
$cp=$_POST["c"];

$username=$_SESSION["ADMIN"];

 
$sql="select * from admin where u='{$username}' and  pwd='{$op}'";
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

$query="update admin set pwd='{$np}'  where u='{$username}'";
//echo $query;
mysqli_query($con,$query);
	echo( "<script>alert('Password Updated successfully ');window.location='adminpage.php';</script>");

	}
	
	else
	{
	echo( "<script>alert('Some thing went wrong Please Check');window.location='epwd.php';</script>");


	}
	
}
?>
                        
