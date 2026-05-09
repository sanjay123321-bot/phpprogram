
<!DOCTYPE html>
<html>
<head>
<title>PHP updation</title>
<link href="insert.css" rel="stylesheet">
</head>
<body>
<div class="maindiv">
<!--HTML Form -->
<div class="form_div">
<div class="title">
<h2>update Data In Database Using PHP.</h2>
</div>
<form action="book_update.php" method="post">
<!-- Method can be set as POST for hiding values in URL-->
<h2>Form</h2>
<label>book ID:</label>
<input class="input" name="book_id" type="text" value="">
<label>Student title:</label>
<input class="input" name="title" type="text" value="">
<label>publication:</label>
<input class="input" name="publication" type="text" value="">

<input class="submit" name="update" type="submit" value="update">
</form>
</div>
</div>
</body>
</html>
<?php
$connection = mysql_connect("localhost", "root", ""); // Establishing Connection with Server
$db = mysql_select_db("colleges", $connection); // Selecting Database from Server
if(isset($_POST['update'])){ // Fetching variables of the form which travels in URL
$book_id=$_POST['book_id'];
$title = $_POST['title'];
$publication = $_POST['publication'];

if($book_id !=''){
//update Query of SQL
$query = mysql_query("update booklist set  title='$title',publication='$publication' where book_id='$book_id'");
echo "<br/><br/><span>Data update successfully...!!</span>";
}
else{
echo "<p>updation Failed <br/> Some Fields are Blank....!!</p>";
}
}
mysql_close($connection); // Closing Connection with Server
?>
