<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<?php if (isset($_POST['Submit']))
{

	$a1=$_POST["t1"];
	$a2=$_POST["t2"];
	
		setcookie("long",$a1);
		setcookie("lat",$a2);
	// session.setAttribute("l1",t1);
//	 session.setAttribute("l2",t2);
	//echo "<h1><a href=upfooddon.php>Fill Food Details</a></h1>";
	echo( "<script>alert('Location Selected ');window.location='upfooddon.php';</script>");
	}

 ?>
</body>
</html>
