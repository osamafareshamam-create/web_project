<!DOCTYPE html>
<html>
<head>

<title></title>
<meta charset="utf-8">

</head>
<body>
 
<?php
// Step 1 (connection with server)
$db = mysqli_connect("localhost", "root", "osama@2006", "project");

$name=$_POST["namesBook"];
$numb=$_POST["numbersPro"];

$type[0]="history";
$type[1]="others";
$type[2]="sciences";
$type[3]="islam";

$i=0;

for (; $i<count($type);$i++){
$search=mysqli_query($db,"select nameBook from $type[$i]");

while ($a=mysqli_fetch_row($search)){
	foreach($a as $v)
if (strcmp($name,$v)== 0)
{
	$f=$i;
	break;
}}}

$updateNum="update $type[$f] set numberPro='$numb' where nameBook='$name'";
mysqli_query($db,$updateNum);

mysqli_close($db);
?>

</body>
</html>




