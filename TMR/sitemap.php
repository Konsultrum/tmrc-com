<?php require_once('Connections/conn.php'); ?>
<?php
mysql_select_db($database_conn, $conn);
$query_rs = "SELECT id, service FROM services";
$rs = mysql_query($query_rs, $conn) or die(mysql_error());
$row_rs = mysql_fetch_assoc($rs);
$totalRows_rs = mysql_num_rows($rs);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Sitemap :: TMRC</title>
<link href="styles.css" rel="stylesheet" type="text/css" />
</head>

<body class="scroll" >
<script language="JavaScript"><!--
function showlink(url) {
    opener.location.href = url;
}
//--></script>


<span class="RedArialBig">Sitemap For TMRC</span>
<table align="left" cellspacing="0" cellpadding="20"><tr><td>
<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('index.php');" >Home</a><br />
<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('services.php');" >Services</a><br />
<?php do { ?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<img src="images/bullet.jpg" />&nbsp;&nbsp;
<a href="javascript:showlink('services.php?sid=<?php echo $row_rs['id']; ?>');" ><?php echo $row_rs['service']; ?></a><br />
 <?php } while ($row_rs = mysql_fetch_assoc($rs)); ?>
<img src="images/bullet.jpg" />&nbsp;&nbsp;
<a href="javascript:showlink('aboutus.php');" >About Us</a><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.jpg" />
&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('profile.php');" >Company Profile</a><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:showlink('team.php');" >Team Members</a> <br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:showlink('clients.php');" >Key Clients</a><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:showlink('feedback.php');">FeedBack</a><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:showlink('associate.php');" >Associates</a><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:showlink('aboutus.php');" >About Us</a><br />
<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('rnd.php');" >Research & Development</a><br />
<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('contact.php');" >Contact US</a><br />
<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('career.php');"  >Careers</a><br />
<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('rlinks.php');"  >Releated Links</a><br />
<img src="images/bullet.jpg" />&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:showlink('news.php');" >News</a><br />

</td></tr></table>
</body>
</html>
<?php
mysql_free_result($rs);
?>