<?php
$link=mysql_connect('localhost','root','') or die (mysql_error());
mysql_select_db("colleges") or die (mysql_error());
$query = "SELECT * FROM booklist ";
$result = mysql_query($query,$link)
or die(mysql_error());
?>
<html>
    <head>
        <meta http-equiv="content-type" content="text/html; charset=unicode UTF-8" />
        <title>book list show</title> 
		<link href="insert.css" rel="stylesheet">
		</head>
		
            <body>
	<form>
		<input type="submit" name="display"  value="display book list" />

                      
 <h2><a class="head">View / Edit Book Master Data</a></h2>

 <table border="2">
<tr><th>Book Id</th><th>Title</th><th>Publication</th><th></th></tr>
<?php
if(isset($_POST['display']))
{
while ($row = mysql_fetch_array($result)) {
$book_id = $row['book_id'];
$title = $row['title'];
$publication=$row['publication'];
echo "<tr>";
echo "<td>".$book_id."</td>";
echo "<td >".$title."</td>";
echo "<td>".$publication."</td>";
?>
<td><a href="book_update.php?action=edit&book_id=<?php echo $row['book_id']; ?>">[EDIT]</a> </td>
<?php
echo "</tr>";
}
}
?>
 </table>
        </form>
    </body>
</html>
