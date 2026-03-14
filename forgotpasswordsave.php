<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>

<?php 
$user=$_POST['radio'];
$txt=$_POST['user'];
$pass=rp(strlen($txt));



///////////////////

$mysqli= new mysqli("localhost", "root", "", "foodwaste2022");

if ($mysqli->connect_errno) 
{
	echo "Failed to connect to MySQL: (". $db->connect_errno . ") " . $db->connect_error;
}
if($user=="DONAR")
{
$sql="select * from  dsignup where Email_Id ='{$txt}' ";
}
else if($user=="RECEIVER")
{
$sql="select * from  rsignup where Email_Id ='{$txt}'";
}

$found=0;
$result=$mysqli->query($sql);


if($result ->num_rows == 1)
{	
	$found=1;
}




////////////////////
if( $found==1)
{


	$con = mysqli_connect("localhost", "root", "");
	mysqli_select_db($con,"foodwaste2022");

if($user=="DONAR")
{
$query="update dsignup set pwd='{$pass}'  where Email_Id='{$txt}'";
}
else if($user=="RECEIVER")
{
$query="update rsignup set pwd='{$pass}'  where Email_Id='{$txt}'";
}

//echo $query;

mysqli_query($con,$query);

	
	

			echo "<h3 align=center>Your new Password generated successuflly ..".$pass."</h3>";
			
			
			echo("<h4 align=center><a href=signin.php><br>Home Page</a></h4>");
			



	
}

else
{
	echo "<h1 align=center> Some thing Wrong Please try again </h1>";
	//echo("<h4 align=center><a href=index.php><br>Home Page</a></h4>");
}









?>
<?php 


function rp($len)
{

$chars="abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:.?";
$pass=substr( str_shuffle($chars),0,$len);
return $pass;
}


?>
</body>
</html>
