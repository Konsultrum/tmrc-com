<?php
//initialize the session
if (!isset($_SESSION)) {
  session_start();
}

// ** Logout the current user. **
$logoutAction = $_SERVER['PHP_SELF']."?doLogout=true";
if ((isset($_SERVER['QUERY_STRING'])) && ($_SERVER['QUERY_STRING'] != "")){
  $logoutAction .="&". htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_GET['doLogout'])) &&($_GET['doLogout']=="true")){
			  //to fully log out a visitor we need to clear the session varialbles
			  $_SESSION['MM_Username'] = NULL;
			  $_SESSION['MM_UserGroup'] = NULL;
			  $_SESSION['PrevUrl'] = NULL;
			  unset($_SESSION['MM_Username']);
			  unset($_SESSION['MM_UserGroup']);
			  unset($_SESSION['PrevUrl']);
				
			  $logoutGoTo = "login.php";
			  if ($logoutGoTo) {
				header("Location: $logoutGoTo");
				exit;
  }
}
?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "";
$MM_donotCheckaccess = "true";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && true) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "login.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($QUERY_STRING) && strlen($QUERY_STRING) > 0) 
  $MM_referrer .= "?" . $QUERY_STRING;
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Welcome to Admin Panel :: TMRC</title>
</head>

<body><div align="right"><a href="<?php echo $logoutAction ?>">Logout</a></div>
<h2 align="center">Welcome Administrator! <br />
</h2>
<table width="100%" border="0">
  <tr>
    <td><div align="center"><strong>Associated Firms </strong></div></td>
    <td><div align="center"><strong>Clients</strong></div></td>
    <td><div align="center"><strong>Feedback</strong></div></td>
  </tr>
  <tr>
    <td><div align="center"><a href="associate.php">Add/Remmove/Update</a></div></td>
    <td><div align="center"><a href="clients.php">Add/Remmove/Update</a></div></td>
    <td><p align="center"><a href="feedback.php">Review Feedback</a></p>    </td>
  </tr>
  <tr>
    <td><div align="center"><strong>News</strong></div></td>
    <td><div align="center"><strong>Services</strong></div></td>
    <td><div align="center"><strong>Team members </strong></div></td>
  </tr>
  <tr>
    <td><div align="center"><a href="news.php">Add/Remmove/Update</a></div></td>
    <td><div align="center"><a href="services.php">Add/Remmove/Update</a></div></td>
    <td><div align="center"><a href="team.php">Add/Remmove/Update</a></div></td>
  </tr>
  <tr>
    <td><div align="center"><strong>About Us </strong></div></td>
    <td><div align="center"><strong>Research &amp; Development </strong></div></td>
    <td><div align="center"><strong>Company Profile </strong></div></td>
  </tr>
  <tr>
    <td><div align="center"><a href="aboutus.php">Update About Us </a></div></td>
    <td><div align="center"><a href="rnd.php">Update RnD </a></div></td>
    <td><div align="center"><a href="profile.php">Update Profile</a> </div></td>
  </tr>
  <tr>
    <td><div align="center"><strong>Contacts </strong></div></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><div align="center"><a href="contacts.php">Update Contact Info</a> </div></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>

</body>
</html>
