<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>

<?php 
	 
//$h="";
	$a=$_GET["Id"];
	//$b=$_POST["d2"];
	//$c=$_POST["pono"];
//echo $c;

	echo("<p align=center style=color:white;>DELETE FROM LOCATION</p>");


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
  echo "Record deleted successfully";
} else {
  echo "Error deleting record: " . $db->error;
}

$db->close();


?>
</body>
</html>
