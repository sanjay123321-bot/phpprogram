<?php
$link=mysql_connect('localhost','root','') or die (mysql_error());
mysql_select_db("colleges") or die (mysql_error());
$query = "SELECT * FROM students order by student_id";
$result = mysql_query($query,$link)
or die(mysql_error());
$num_supp_name = mysql_num_rows($result);?>
<html>
    <head>
        <meta http-equiv="content-type" content="text/html; charset=ISO-8859-1" />
        <title>student list</title>

        <!--link href="insert.css" rel="stylesheet" type="text/css" -->
    </head>

    <body>
	<form action="studentlist.php" method="post">
	<input name="display" type="submit" value="display student list">
</form>
        
<//?php include_once $_SERVER['DOCUMENT_ROOT'] .'/library/includes/header.php'; ?>
                
 <h2>View / Edit Equipment Master Data</a></h2>
<table  border ="2">
<tr>
<th >student id</th>
<th>Name</th>fg
<th>email</th>
<th>contact</th>
<th>Address</th>
<th>edit</th>
</tr>
 
<?php
if(isset($_POST['display']))
{
while ($row = mysql_fetch_array($result))
 {

$studentid = $row['student_id'];
$name = $row['student_name'];
$email = $row['student_email'];
$contact=$row['student_contact'];
$address=$row['student_address'];

echo "<tr>";
echo "<td>".$studentid."</td>";
echo "<td >".$name."</td>";
echo "<td>".$email."</td>";
echo "<td>".$contact."</td>";
echo "<td>".$address."</td>";
?>
<!--td><a href="stu_update.php<?php echo $row['student_id']; ?>">[EDIT]</a> </td>-->

<td><a href="stu_update.php">[EDIT]</a> </td>
<?php
echo "</tr>";
}
}

?>

 </table>
                          <!--body ends-->
 <//?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
        </div>
        <!-- end div#wrapper -->
    </body>
</html>
