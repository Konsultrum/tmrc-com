<?php require_once('../Connections/conn.php'); ?>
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
<?php
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = (!get_magic_quotes_gpc()) ? addslashes($theValue) : $theValue;

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}

if ((isset($_GET['fid'])) && ($_GET['fid'] != "")) {
  $deleteSQL = sprintf("DELETE FROM feedback WHERE id=%s",
                       GetSQLValueString($_GET['fid'], "int"));

  mysql_select_db($database_conn, $conn);
  $Result1 = mysql_query($deleteSQL, $conn) or die(mysql_error());

  $deleteGoTo = "feedback.php";
  header(sprintf("Location: %s", $deleteGoTo));
}

mysql_select_db($database_conn, $conn);
$query_rsfeeback = "SELECT * FROM feedback ORDER BY id DESC";
$rsfeeback = mysql_query($query_rsfeeback, $conn) or die(mysql_error());
$row_rsfeeback = mysql_fetch_assoc($rsfeeback);
$totalRows_rsfeeback = mysql_num_rows($rsfeeback);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Review Feedback</title>
</head>

<body><div align="right"><a href="<?php echo $logoutAction ?>">Logout</a> | <a href="index.php">Go Back to Admin Panel</a></div>
<?php do { ?>
  <table width="80%" border="0">
    <tr>
      <td width="150" align="right" valign="top"><strong>Name:</strong></td>
      <td><strong><?php echo $row_rsfeeback['name']; ?></strong></td>
    </tr>
    <tr>
      <td width="150" align="right" valign="top"><strong>Company Information: </strong></td>
      <td><?php echo $row_rsfeeback['company']; ?>, <?php echo $row_rsfeeback['position']; ?>, </td>
    </tr>
    <tr>
      <td width="150" align="right" valign="top"><strong>Address:</strong></td>
      <td><?php echo $row_rsfeeback['address']; ?>, <?php echo $row_rsfeeback['city']; ?>, <?php echo $row_rsfeeback['state']; ?>, <?php echo $row_rsfeeback['zip']; ?>, <?php echo $row_rsfeeback['country']; ?></td>
    </tr>
    <tr>
      <td width="150" align="right" valign="top"><strong>Email:</strong></td>
      <td><a href="mailto:<?php echo $row_rsfeeback['email']; ?>"><?php echo $row_rsfeeback['email']; ?></a></td>
    </tr>
    <tr>
      <td width="150" align="right" valign="top"><strong>Phone:</strong></td>
      <td><?php echo $row_rsfeeback['phone']; ?> <strong>Fax:</strong> <?php echo $row_rsfeeback['fax']; ?></td>
    </tr>
    <tr>
      <td width="150" align="right" valign="top"><strong>Comments:</strong></td>
      <td><?php echo $row_rsfeeback['comments']; ?></td>
    </tr>
    <tr>
      <td width="150" align="right" valign="top">&nbsp;</td>
      <td><div align="right"><a href="feedback.php?fid=<?php echo $row_rsfeeback['id']; ?>" onclick='return confirm("Are you Sure You Want to Remove Feedback from:\n <?php echo $row_rsfeeback['name']; ?>")'>Remove Comments </a></div></td>
    </tr>
    <tr>
      <td colspan="2"><hr />&nbsp;</td>
    </tr>
  </table>
  <?php } while ($row_rsfeeback = mysql_fetch_assoc($rsfeeback)); ?></body>
</html>
<?php
mysql_free_result($rsfeeback);
?>
