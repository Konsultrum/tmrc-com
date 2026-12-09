<?php require_once('Connections/conn.php'); ?>
<?php
mysql_select_db($database_conn, $conn);
$query_rsassosiate = "SELECT * FROM associate";
$rsassosiate = mysql_query($query_rsassosiate, $conn) or die(mysql_error());
$row_rsassosiate = mysql_fetch_assoc($rsassosiate);
$totalRows_rsassosiate = mysql_num_rows($rsassosiate);
?>
<html>
<head>
<title>Associates :: TMRC</title>
<meta name="author" content="Sarmad Mahmood, sarmad811pk@yahoo.com" >
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css"  media="all"/>
</head>
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">

<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="Table_01">
	<tr>
		<td><?php require('header.php'); ?></td>
	</tr>	
	<tr>
	  <td height="497">
	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="21" height="497"><img src="images/img_10.jpg" alt="||" width="21" height="497"></td>
    <td width="257" height="497" align="center" valign="top" background="images/side8.jpg"><table width="90%" border="0" cellspacing="0" cellpadding="5">
      <tr>
        <td><span class="RedArialBig">A</span><span class="RedArialSmall">bout</span><span class="RedArialBig"> U</span><span class="RedArialSmall">s</span>
  <hr class="redHR">
          <DIV class="scroll" style=" width:100%; height:400 px">
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="aboutus.php">About TMRC </A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="profile.php">Company Profile </A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="clients.php">Key Clients</A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="team.php">Key Team Members</A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="associate.php">Associates</A><BR>
            </DIV>
		</td></tr>
    </table></td>
    <td valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="415" align="left" valign="top"><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td><table width="100%" border="1" cellpadding="10" cellspacing="0" bordercolor="#41647A">
              <tr>
                <td><p class="blueArialSmall"><span class="blueArialBig">A</span>ssociated<span class="blueArialBig"> F</span>irms
				<hr class="blueHR">
                  <DIV class="scroll" style=" width:100%; height:330px">
		   <?php do { ?><table width="100%" border="0" cellspacing="1" cellpadding="2">
            <tr>
             <td width="33%" align="right" valign="top"></td>
              <td width="67%" ><b><?php echo $row_rsassosiate['firm']; ?></b></td>
            </tr>
            <tr>
              <td align="right" valign="top"></td>
              <td ><?php echo $row_rsassosiate['address']; ?></td>
            </tr>
            <tr>
              <td align="right" valign="top">Tel: </td>
              <td ><?php echo $row_rsassosiate['phone']; ?></td>
            </tr>
            <tr>
              <td align="right" valign="top">Fax:</td>
              <td ><?php echo $row_rsassosiate['fax']; ?></td>
            </tr>
            <tr>
              <td align="right" valign="top">Email:</td>
              <td><?php echo $row_rsassosiate['email']; ?></td>
            </tr>
            <tr>
              <td colspan="2" align="right" valign="top" class="textGrayD"><hr style="border:thin #999999"></td>
              </tr>
          </table><?php } while ($row_rsassosiate = mysql_fetch_assoc($rsassosiate)); ?>
        </DIV></td>
              </tr>
            </table></td>
          </tr>
          <tr>
            <td><br /></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="81" background="images/buttom.jpg"><?php require("footer.php");?></td>
      </tr>
    </table></td>
  </tr>
</table>

	  </td>
  </tr>
	<tr>	
		<td colspan="3" background="images/line.jpg"><img src="images/line.jpg" alt="--"></td>
	</tr>
</table>
<!-- End ImageReady Slices -->
</body>
</html>
<?php
mysql_free_result($rsassosiate);
?>
