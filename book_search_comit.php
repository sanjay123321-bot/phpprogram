<?php
$link=mysql_connect('localhost','root','') or die (mysql_error());
mysql_select_db("colleges") or die (mysql_error());

?>
<html>
    <head>
        <meta http-equiv="content-type" content="text/html; charset=unicode UTF-8" />
        <title> book search list</title>

            </head>

    <body>
       <h2 class="head2" ><a class="head">View / Edit Book Master Data</a></h2>

 <table class="aatable" bgcolor="pink" border="3">
<tr>
<th>Book Id</th>
<th>Title</th>
<th>Publication</th>

</tr>
<?php

if ($_POST[search_type]=='all'){
$query = "SELECT * FROM booklist WHERE
book_id LIKE '%$_POST[keyword]%' ||
 title LIKE '%$_POST[keyword]%'||
publication LIKE '%$_POST[keyword]%'
    ";
$result = mysql_query($query,$link)
or die(mysql_error());
}

else {
$query = "SELECT * FROM booklist WHERE $_POST[search_type] LIKE '%$_POST[keyword]%'";
$result = mysql_query($query,$link)
or die(mysql_error());
}
  

while ($row = mysql_fetch_array($result)) {

$book_id = $row['book_id'];
$title = $row['title'];
$publication=$row['publication'];

echo "<tr>";
echo "<td>".$book_id."</td>";
echo "<td >".$title."</td>";
echo "<td>".$publication."</td>";
echo "</tr>";
}
?>
 </table>
                          
    </body>
</html>
