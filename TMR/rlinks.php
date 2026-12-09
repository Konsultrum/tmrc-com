<?php require_once('Connections/conn.php'); ?>
<?php

mysql_select_db($database_conn, $conn);
$query_rsallservice = "SELECT id, service FROM services ORDER BY id ASC";
$rsallservice = mysql_query($query_rsallservice, $conn) or die(mysql_error());
$row_rsallservice = mysql_fetch_assoc($rsallservice);
$totalRows_rsallservice = mysql_num_rows($rsallservice);
?>
<html>
<head>
<title>Related Links :: TMRC</title>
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
        <td><span class="RedArialBig">S</span><span class="RedArialSmall">ervices</span>
          
          <hr class="redHR">
		 <DIV class="scroll" style=" width:100%; height:400 px"><br>
 <?php 
				  mysql_free_result($rsallservice);
				  $rsallservice = mysql_query($query_rsallservice, $conn) or die(mysql_error());
				  $row_rsallservice = mysql_fetch_assoc($rsallservice);
				  do { ?>
                  <br>
                    
                  <img src="images/bullet.jpg">&nbsp;<a href="services.php?sid=<?php echo $row_rsallservice['id']; ?>">
				  <?php echo $row_rsallservice['service']; ?></a>
                    <?php } while ($row_rsallservice = mysql_fetch_assoc($rsallservice)); ?>
		 </DIV>		</td>
      </tr>
    </table></td>
    <td valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="415" align="left" valign="top"><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td><table width="100%" border="1" cellpadding="10" cellspacing="0" bordercolor="#41647A">
              <tr>
                <td><p class="blueArialSmall"><span class="RedArialBig">R</span><span class="RedArialSmall">elated </span><span class="RedArialBig">L</span><span class="RedArialSmall">inks </span>
                <hr class="redHR">
                  <DIV class="scroll" style=" width:100%; height:330px">
		  <TABLE id="AutoNumber1" borderColor="#111111" height="264" cellSpacing="0" cellPadding="0" width="100%" border="0">
            <TBODY>
              <TR>
                <TD align="middle" width="4%" height="23"><p>1.</p></TD>
                <TD width="96%" height="23"><p><A href="http://www.icmap.com.pk" target="_blank">Institute of Cost &amp; Management Accountants of Pakistan   (ICMAP)</A></p></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="23"><p>2.</p></TD>
                <TD width="96%" height="23"><p><A href="http://www.icap.org.pk" target="_blank">Institute of Chartered Accountants of Pakistan   (ICAP)</A></p></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="23"><p>3.</p></TD>
                <TD width="96%" height="23"><p><A href="http://www.cbr.gov.pk" target="_blank">Central Board of Revenue</A></p></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="23"><p>4.</p></TD>
                <TD width="96%" height="23"><p><A href="http://www.secp.gov.pk" target="_blank">Securities &amp; Exchange Commission of Pakistan   (SECP)</A></p></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="19">5.</TD>
                <TD width="96%" height="19"><A href="http://www.pak.gov.pk/" target="_blank">Government of Pakistan</A></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="19">6.</TD>
                <TD width="96%" height="19"><A href="http://www.accaglobal.com" target="_blank">Association of   Certified Chartered Accountants (ACCA)</A></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="19">7.</TD>
                <TD width="96%" height="19"><A href="http://www.cimaglobal.com" target="_blank">Chartered   Institute of Management Accountants (CIMA)</A></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="19">8.</TD>
                <TD width="96%" height="19"><A href="http://www.aicpa.org" target="_blank">American Institute of   Certified Public Accountants (AICPA)</A></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="20">9</TD>
                <TD width="96%" height="20"><A href="http://www.ifac.org" target="_blank">International Federation   of Accountants (IFAC)</A></TD>
              </TR>
              <TR>
                <TD align="middle" width="4%" height="19">10</TD>
                <TD width="96%" height="19"><A href="http://www.iasb.org" target="_blank">International Accounting   Standard Board/ (IASB)</A></TD>
              </TR>
            </TBODY>
		    </TABLE>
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

mysql_free_result($rsallservice);
?>