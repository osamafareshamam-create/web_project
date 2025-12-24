<!DOCTYPE html>
<html>
<head>

<title></title>

    <style>
	header {
        display: flex;
        justify-content: space-between; 
        align-items: center;
        padding: 15px 20px;
        background: #ffffff;
        margin-bottom: 20px;
    }
    
    .logo-container {
        display: flex;
        align-items: center;
    }
    
    .logo {
        width: 50px;
        height: 50px;
    }
    
    .logo-text {
        font-size: 22px;
        font-weight: bold;
        color: #2563eb;
    }
    
    .add-book-btn {
        padding: 5px 8px;
        background: #2563eb; 
        color: #fff;
        border-radius: 6px;
        text-decoration: none; 
        font-size: 12px;
    }
    
    .add-book-btn:hover {
        background-color: #1e4fd0;
    }
    
    /* Keep your book list styles */
    body {
        font-family: sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
        direction: rtl;
    }
    
    .book-list {
        max-width: 700px;
        margin: auto;
        padding: 20px;
    }
    
    .book {
        background: white;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 10px;
        display: flex;
        gap: 15px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    
    .book img {
        width: 120px;
        height: 170px;
        object-fit: cover;
        border-radius: 6px;
    }
    
    .book-info h3 {
        margin: 0;
        font-size: 20px;
        color: #222;
    }
    
    .book-info p {
        margin: 6px 0;
        color: #444;
    }
	
	.borrow-btn, .return-btn {
		padding: 8px 15px;
		border: none;
		border-radius: 6px;
		cursor: pointer;
		margin-left: 7px;
		font-size: 15px;
		font-weight: 600;
		color: white;
	}
	
	.borrow-btn:hover {    <!--this is for what??????*/-->
		background: #118037;
	}
	
	.borrow-btn {
		background: #16a34a; /* أخضر */
		text-decoration: none;
    
	}
	
    </style>
</head>
<body>
<?php
$db = mysqli_connect("localhost", "root", "osama@2006", "project");

$name=$_POST["namesBook"];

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
	
print("<h1> $type[$f] </h1>");


$result = mysqli_query($db, "SELECT * FROM $type[$f]");

// Check if query was successful
if($result && mysqli_num_rows($result) > 0) {
    echo '<div class="book-list">';
    
    // Fetch all books
    while($row = mysqli_fetch_assoc($result)) {
        echo '<div class="book">';
        echo '<img src="' . $row['imgBook'] . '" alt="' . $row['nameBook'] . '">';
        echo '<div class="book-info">';
        echo '<h3>' . $row['nameBook'] . '</h3>';
        echo '<p>' . $row['nameAuthor'] . ' :اسم المؤلف</p>';
        echo '<p>📘 التصنيف: ' . $category_names[$type] . '</p>';
        echo '<p>🔢 عدد النسخ: ' . $row['numberPro'] . '</p>';
        echo '</div>';
		echo '<div class="book-buttons">';
        echo '<a href="changeNumOf_bookHTML.html" class="borrow-btn">تعديل عدد النسخ</a>';
        echo '</div>';
		echo '</div>';
    }
    
    echo '</div>';
}else {
    echo '<p style="text-align:center; color:red;">هذا الكتاب غير متوفر</p>';
}

?>

</body>
<html>