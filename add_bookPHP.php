<!DOCTYPE html>
<html>
<head>

<title></title>
<meta charset="utf-8">

</head>
<body>
 
<?php

$db = mysqli_connect("localhost", "root", "osama@2006", "project");

// Step 3 : Query( insert, select, update, delete)
$name=$_POST["title"];
$author=$_POST["author"];
$numb=$_POST["isbn"];
$image=$_POST["bookImage"];

if(isset($_POST['category'])) {
    $type = $_POST['category'];
} else {
    $type = 'history'; // Default category
}


$category_names = [
    'history' => 'التاريخ',
    'islam' => 'الشريعة',
    'sciences' => 'العلوم',
    'others' => 'أخرى'
];


$insertBook="insert into $type(nameBook,nameAuthor,numberPro,imgBook)values('$name','$author','$numb','$image')";
mysqli_query($db,$insertBook);
echo "تمت اضافة الكتاب";
mysqli_close($db);
?>
</body>
</html>










