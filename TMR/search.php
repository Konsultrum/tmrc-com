<?php require_once('Connections/conn.php'); ?>
<?php
mysql_select_db($database_conn, $conn);
$query_rsnews = "SELECT * FROM news ORDER BY `date` DESC";
$rsnews = mysql_query($query_rsnews, $conn) or die(mysql_error());
$row_rsnews = mysql_fetch_assoc($rsnews);
$totalRows_rsnews = mysql_num_rows($rsnews);

mysql_select_db($database_conn, $conn);
$query_rsallservice = "SELECT id, service FROM services ORDER BY id ASC";
$rsallservice = mysql_query($query_rsallservice, $conn) or die(mysql_error());
$row_rsallservice = mysql_fetch_assoc($rsallservice);
$totalRows_rsallservice = mysql_num_rows($rsallservice);

mysql_select_db($database_conn, $conn);
$query_rstmrservices = "SELECT id, service FROM services WHERE tmrc = 1";
$rstmrservices = mysql_query($query_rstmrservices, $conn) or die(mysql_error());
$row_rstmrservices = mysql_fetch_assoc($rstmrservices);
$totalRows_rstmrservices = mysql_num_rows($rstmrservices);
?>
<html>
<head>
<title>Search Results :: TMRC</title>
<meta name="author" content="Sarmad Mahmood, sarmad811pk@yahoo.com" >
<meta name="description" content="Tariq Mustafa Ramzan & Co. (TMRC) is a firm of Cost & Management Accountants, Consultants & Auditors providing quality services in the areas of Cost & Financial Accounting, Audit, Tax & Corporate Compliance, Management Consulting, Business Management, Quality Management, Research & Development and Informational Technology services."/>
<meta name="keywords" content="Tariq, Mustafa, Ramzan, Co., TMR, TMRC, firm, Cost, Management, Accountants, Consultant, Consultants, Auditors, quality, service, Financial, Account, Audit, Tax, Corporate, Compliance, Business, Research, Development, Informational, Technology" />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css"  media="all"/>
<style type="text/css">
<!--
.style1 {font-weight: bold}
-->
</style>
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
    <td width="257" height="497" align="center" valign="top" background="images/side1.jpg"><table width="90%" border="0" cellspacing="0" cellpadding="5">
      <tr>
        <td><span class="RedArialBig">N</span><span class="RedArialSmall">ews</span> <span class="RedArialSmall">&amp;</span><span class="RedArialBig"> E</span><span class="RedArialSmall">vents</span><hr class="redHR">
		 <DIV class="scroll" style=" width:100%; height:200 px">
			
			
			  <?php if ($totalRows_rsnews > 0) { // Show if recordset not empty ?>
              <table width="100%" border="0" align="center" cellpadding="5" cellspacing="0" class="textGrayN">
<?php 
$count=0;
do { 

?>
                  <tr>
                    <td align="right" valign="top" width="10"><img src="images/bullet.jpg"></td>
                    <td align="left" valign="top"><a href="news.php?newsid=<?php echo $row_rsnews['id']; ?>" class="textGrayN"><?php echo $row_rsnews['title']; ?></a>[<?php echo $row_rsnews['date']; ?>]</td>
                  </tr>
                  <?php 
				  $count=$count+1;
				  if($count>=3)
				  {
				  	break;
				  }
				  } while ($row_rsnews = mysql_fetch_assoc($rsnews)); ?>
              </table>
              <?php } // Show if recordset not empty ?><br>
>> <a href="news.php">Read All</a></DIV>		</td>
      </tr>
    </table></td>
    <td valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="415" align="left" valign="top">
		
		
		<table width="100%" border="0" cellspacing="0" cellpadding="15">
  <tr>
    <td><span class="RedArialBig">S</span><span class="RedArialSmall">EARCH </span><span class="RedArialBig">R</span><span class="RedArialSmall">ESULT </span>
				<hr class="redHR">
                  <DIV class="scroll" style=" width:100%; height:330px">
	
<script type="text/javascript" language="JavaScript" src="webdata.js"> </script>
<script type="text/javascript" language="JavaScript" src="searchfunc.js"> </script>
        </DIV></td>
  </tr>
</table>
</td>
      </tr>
      <tr>
        <td height="81" background="images/buttom.jpg"><?php require("footer.php");?></td>
      </tr>
    </table></td>
  </tr>
</table>	  </td>
  </tr>
	<tr>	
		<td colspan="3" background="images/line.jpg"><img src="images/line.jpg" alt="--" class="style1"></td>
	</tr>
</table>
<!-- End ImageReady Slices -->
</body>
</html>
<?php
mysql_free_result($rsnews);

mysql_free_result($rsallservice);

mysql_free_result($rstmrservices);
?>