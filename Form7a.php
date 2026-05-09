<html>
<head><title>Simle Form</title>

 <style>
 .error{ color:#ff0000;}
 </style>
</head>
<body>
<form method="post" action="Form7avalidation.php">
<fieldset class="formarea" >
<legend><h2><b><i>Register</i></b></h2></legend>
<table>
    <tr>
          <td>First Name</td>
          <td><input type="text" name ="FirstName" value="<?php echo $_POST['FirstName'] ?>"/> </td><td><span class="error"><b><?php echo $firstnameErr ; ?></b></span></td>
	 </tr>
	 
    <tr> 
		  <td>Last Name</td>
          <td><input type="text" name ="LastName"  value="<?php echo $_POST['LastName'] ?>"/></td><td><span class="error"><?php echo $lastnameErr ; ?></span></td>
    </tr>
	
    <tr>
	      <td>Username</td>
          <td><input type="text" name ="Username" value="<?php echo $_POST['Username'] ?>"/></td><td><span class="error"><?php echo $usernameErr ; ?></span></td>
	</tr>
	
    <tr>
	       <td>Email</td>
           <td><input type="text" name ="Email" value="<?php echo $_POST['Email'] ?>" /></td><td><span class="error"><?php echo $emailErr ; ?></span></td>
	</tr>
	
    <tr>
	       <td>Password</td>
		   <td><input type="password" name ="Password" value="<?php echo $_POST['Password'] ?>"/></td><td><span class="error"><?php echo $passwordErr ; ?></span></td>
    </tr>
	
    <tr>
	       <td>Confirm Password</td>
		   <td><input type="password" name ="Password1" value="<?php echo $_POST['Password1'] ?>"/></td><td><span class="error"><?php echo $confirmpasswordErr ; ?></span></td>
    </tr>
	
    <tr>
	       <td>Gender</td>
           <td><input type="radio" name ="gender" value="male" >Male</input>
               <input type="radio" name ="gender" value="Female" >Female</input></td><td><span class="error"><?php echo $genderErr ; ?></span></td>
	</tr>
	<tr>
	       <td>Qualification</td>
           <td><input type="checkbox" name ="qualification" value="10th" />10<sup>th</sup>
               <input type="checkbox" name ="qualification" value="12th" />12<sup>th</sup>
			   <input type="checkbox" name ="qualification" value="grad" />Graduaction
               <input type="checkbox" name ="qualification" value="pgrad" />Post graduaction
			   </td><td><span class="error"><?php echo $QualificationErr ; ?></span></td>
	</tr>
    <tr>
	        <td></td> 
			<td><input type="submit" value="Register" />
                <input type="reset" value="Clear" /></td>
    </tr>
	
                </table>
				
          </fieldset>
  </form>

</body>
</html>
