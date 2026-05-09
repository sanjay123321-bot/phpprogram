
Conversation opened. 1 read message.

Skip to content
Using Gmail with screen readers
php 

php form validation page
<?php
$firstnameErr=$lastnameErr=$usernameErr=$emailErr=$passwordErr=$confirmpasswordErr=$gnederErr=$QualificationErr="";
$firstname=$lastname=$username=$email=$password=$password1=$gneder=$Qualification="";
if($_SERVER["REQUEST_METHOD"]=="POST")
{
if(empty($_POST['FirstName']))
{
$firstnameErr="Please fill this field"	;
include ("Form7a.php");
		exit;
		}
		else
{
$firstname=$_POST['FirstName'];
}
if(empty($_POST['LastName']))
{
$lastnameErr="Please fill this field"	;
include ("Form7a.php");
		exit;
}
else
{
$lastname=$_POST['LastName'];
}

if(empty($_POST['Username']))
{
$usernameErr="Please fill this field"	;
include ("Form7a.php");
		exit;
}
else
{
$username=$_POST['Username'];
}
if(empty($_POST['Email']))
{
$emailErr="Please fill this field"	;
include ("Form7a.php");
		exit;
}
else
{
$email=$_POST['Email'];
}
if(empty($_POST['Password']))
{
$passwordErr="Please fill this field"	;
include ("Form7a.php");
		exit;
}
else
{
$password=$_POST['Password'];
}
if(empty($_POST['Password1']))
{
$confirmpasswordErr="Please fill this field"	;
include ("Form7a.php");
		exit;
}
else
{
$password1=$_POST['Password1'];
}
if(empty($_POST['gender']))
{
$genderErr="Please fill this field"	;
include ("Form7a.php");
		exit;
}
else
{
$gender=$_POST['gender'];
}
if(empty($_POST['qualification']))
{
$QualificationErr="Please fill this field"	;
include ("Form7a.php");
		exit;
}
else
{
$qualification=$_POST['qualification'];
}
}

?>

<html>
<head><title>Simle Form</title>
 </head>
<body>
    <H4>First Name:</H4>
		<TABLE BORDER="0" CELLSPACING="1" WIDTH="200">
	<?php
	
	/* Using the split() function to extract the segments held in the multi-line address. */
		$firstname = split(",", $_POST['FirstName']);
	/* Using an iteration to display the visitor's address. */
		foreach($firstname as $fld)
		{
	?>
		<TR><TD><?php echo $fld;?></TD></TR>
		</TABLE>
	<?php
	} ?>
	<hr>
	<H4>Last Name:</H4>
		<TABLE BORDER="0" CELLSPACING="1" WIDTH="200">

	<?php
	
	/* Using the split() function to extract the segments held in the multi-line address. */
		$lastname = split(",", $_POST['LastName']);
	/* Using an iteration to display the visitor's address. */
		foreach($lastname as $fld)
		{
	?>

		<TR>
		<TD><?php echo $fld;?></TD>
		</TR>
		</TABLE>
	<?php } ?>
	<HR>
<H4>User Name:</H4>
		<TABLE BORDER="0" CELLSPACING="1" WIDTH="400">

	<?php
	
	/* Using the split() function to extract the segments held in the multi-line address. */
		$username = split(",", $_POST['Username']);
	/* Using an iteration to display the visitor's address. */
		foreach($username as $fld)
		{
	?>

		<TR>
		<TD ALIGN="left" WIDTH="150"><?php echo $fld;?></TD>
		</TR>
		</TABLE>
	<?php } ?>
	<HR>

       
</body>
</html>
Form7avalidation.php
Displaying Form7avalidation.php.