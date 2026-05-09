
<!DOCTYPE html>
<html>
<head>
<title>PHP deletion</title>
<link href="insert.css" rel="stylesheet">
</head>
<body>
<div class="maindiv">
<!--HTML Form -->
<div class="form_div">
<div class="title">
<h2>delete Data In Database Using PHP.</h2>
</div>
<form action="book_delete.php" method="post">
<!-- Method can be set as POST for hiding values in URL-->
<h2>Form</h2>
<label>Book ID:</label>
<input class="input" name="book_id" type="text" value="">
<!--label>Student Name:</label>
<input class="input" name="name" type="text" value="">
<label>Email:</label>
<input class="input" name="email" type="text" value="">
<label>Contact:</label>
<input class="input" name="contact" type="text" value="">
<label>Address:</label>
<textarea cols="25" name="address" rows="5"></textarea--><br>
<input class="submit" name="delete" type="submit" value="delete">
</form>
</div>
</div>
</body>
</html>
<?php
$connection = mysql_connect("localhost", "root", ""); // Establishing Connection with Server
$db = mysql_select_db("colleges", $connection); // Selecting Database from Server
if(isset($_POST['delete'])){ // Fetching variables of the form which travels in URL
$book_id=$_POST['book_id'];
//$name = $_POST['name'];
//$email = $_POST['email'];
//$contact = $_POST['contact'];
//$address = $_POST['address'];
if($book_id !='')
{
//delete Query of SQL
$query = mysql_query("delete from booklist where book_id='$book_id'");
//or
//$query=mysql_query("DELETE FROM `booklist` WHERE `student_id` = '".$_POST['book_id']."' ");
echo "<br/><br/><span>Data deleted successfully...!!</span>";
}
else
{
echo "<p>deletion Failed <br/> Some Fields are Blank....!!</p>";
}
}
mysql_close($connection); // Closing Connection with Server
?>
