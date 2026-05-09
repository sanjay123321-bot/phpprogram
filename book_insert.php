
<!DOCTYPE html>
<html>
<head>
<title>PHP insertion</title>
<link href="insert.css" rel="stylesheet">
</head>
<body>
<div class="maindiv">
<!--HTML Form -->
<div class="form_div">
<div class="title">
<h2>Insert Data In Database Using PHP.</h2>
</div>
<form action="book_insert.php" method="post">
<!-- Method can be set as POST for hiding values in URL-->
<h2>Form</h2>
<table>
<tr><td><label>Book ID:</label></td><td><input class="input" name="book_id" type="text" value="" /></td></tr>
<tr><td><label>Book Name:</label></td><td><input class="input" name="title" type="text" value="" /></td></tr>
<tr><td><label>Publication:</label></td><td><input class="input" name="publication" type="text" value=""/></td></tr>
<tr><td></td><td><input class="submit" name="submit" type="submit" value="Insert"/></td></tr>
<tr><td></td><td><input class="submit" name="clear" type="Reset" value="Clear"/></td></tr>
</form>
</div>
</div>
</body>
</html>
<?php
$connection = mysql_connect("localhost", "root", ""); // Establishing Connection with Server
$db = mysql_select_db("colleges", $connection); // Selecting Database from Server
if(isset($_POST['submit'])){ // Fetching variables of the form which travels in URL
$book_id=$_POST['book_id'];
$title = $_POST['title'];
$publication = $_POST['publication'];
if($title !=''||$publication !=''){
//Insert Query of SQL
$query = mysql_query("insert into booklist(book_id,title,publication) values ('$book_id','$title', '$publication')");
echo "<br/><br/><span>Data Inserted successfully...!!</span>";
}
else{
echo "<p>Insertion Failed <br/> Some Fields are Blank....!!</p>";
}
}
mysql_close($connection); // Closing Connection with Server
?>
