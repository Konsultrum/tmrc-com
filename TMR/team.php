<?php require_once('Connections/conn.php'); ?>
<?php
mysql_select_db($database_conn, $conn);
$query_rsteam = "SELECT * FROM team";
$rsteam = mysql_query($query_rsteam, $conn) or die(mysql_error());
$row_rsteam = mysql_fetch_assoc($rsteam);
$totalRows_rsteam = mysql_num_rows($rsteam);
?>
<html>
<head>
<title>Key Team Members :: TMRC</title>
<meta name="author" content="Sarmad Mahmood, sarmad811pk@yahoo.com" >
<meta name="description" content="Here You Can find About the Team Members Running TMRC "/>
<meta name="keywords" content="TMRC">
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
    <td width="257" height="497" align="center" valign="top" background="images/side13.jpg" style="background-repeat:no-repeat; background-position:bottom;">
	<table width="90%" border="0" cellspacing="0" cellpadding="5">
      <tr>
        <td><span class="RedArialBig">A</span><span class="RedArialSmall">bout</span><span class="RedArialBig"> U</span><span class="RedArialSmall">s</span> 
          <hr class="redHR">
		 <DIV class="scroll" style=" width:100%; height:220px">		 &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="aboutus.php">About TMRC </A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="profile.php">Company Profile </A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="clients.php">Key Clients</A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="team.php">Key Team Members</A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="associate.php">Associates</A><BR>
</DIV>		</td>
      </tr>
    </table></td>
    <td valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="415" align="left" valign="top"><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td><table width="100%" border="1" cellpadding="10" cellspacing="0" bordercolor="#41647A">
              <tr>
                <td><span class="RedArialBig">K</span><span class="RedArialSmall">ey </span><span class="RedArialBig">T</span><span class="RedArialSmall">eam </span><span class="RedArialBig">M</span><span class="RedArialSmall">embers </span>
				  <hr class="redHR">
                  <DIV class="scroll" style=" width:100%; height:330px">   
				  <br>

<br>

				     
				            <?php do { ?>
            <table width="100%" border="0" cellpadding="2" cellspacing="1" class="textGrayN">
                <tr>
                    <td width="80" rowspan="2" align="center" valign="top"><img src="images/team/<?php echo $row_rsteam['photo']; ?>" width="80" height="80"></td>
                  <td align="left" valign="top" class="textGrayD"><?php echo $row_rsteam['name']; ?></td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="textGrayN"><?php echo $row_rsteam['detail']; ?></td>
                </tr>
                      </table>
            <hr>
            <?php } while ($row_rsteam = mysql_fetch_assoc($rsteam)); ?>
				  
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
</html><?php

mysql_free_result($rsteam);


?>