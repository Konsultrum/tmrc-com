<?php require_once('Connections/conn.php'); ?>
<?php

mysql_select_db($database_conn, $conn);
$query_rsnews = "SELECT * FROM news ORDER BY `date` DESC";
$rsnews = mysql_query($query_rsnews, $conn) or die(mysql_error());
$row_rsnews = mysql_fetch_assoc($rsnews);
$totalRows_rsnews = mysql_num_rows($rsnews);

$colname_rsnewsdetail = "1";
if (isset($_GET['newsid'])) {
  $colname_rsnewsdetail = (get_magic_quotes_gpc()) ? $_GET['newsid'] : addslashes($_GET['newsid']);
}
mysql_select_db($database_conn, $conn);
$query_rsnewsdetail = sprintf("SELECT * FROM news WHERE id = %s", $colname_rsnewsdetail);
$rsnewsdetail = mysql_query($query_rsnewsdetail, $conn) or die(mysql_error());
$row_rsnewsdetail = mysql_fetch_assoc($rsnewsdetail);
$totalRows_rsnewsdetail = mysql_num_rows($rsnewsdetail);

?>
<html>
<head>
<title><?php echo $row_rsnews['title']; ?> :: News :: TMRC</title>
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
    <td width="257" height="497" align="center" valign="top" background="images/side14.jpg" style="background-repeat:no-repeat; background-position:bottom;">
	<table width="90%" border="0" cellspacing="0" cellpadding="5">
      <tr>
        <td><span class="RedArialBig">N</span><span class="RedArialSmall">ews & </span><span class="RedArialBig">E</span><span class="RedArialSmall">vents</span><hr class="redHR">
		 <DIV class="scroll" style=" width:100%; height:220px">
			
			  <?php if ($totalRows_rsnews > 0) { // Show if recordset not empty ?>
              <table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
<?php do { ?>
                  <tr>
                    <td align="right" valign="top" width="10"><img src="images/bullet.jpg"></td>
                    <td align="left" valign="top"><a href="news.php?newsid=<?php echo $row_rsnews['id']; ?>"><?php echo $row_rsnews['title']; ?></a>[<?php echo $row_rsnews['date']; ?>]</td>
                  </tr>
                  <?php } while ($row_rsnews = mysql_fetch_assoc($rsnews)); ?>
              </table>
              <?php } // Show if recordset not empty ?>
		</DIV>
		</td>
      </tr>
    </table></td>
    <td valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="415" align="left" valign="top"><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td><table width="100%" border="1" cellpadding="10" cellspacing="0" bordercolor="#41647A">
              <tr>
                <td><span class="RedArialBig">N</span><span class="RedArialSmall">ews & </span><span class="RedArialBig">E</span><span class="RedArialSmall">vents</span>&nbsp;&nbsp;-&nbsp;&nbsp;<?php echo $row_rsnewsdetail['title']; ?> [ <?php echo $row_rsnewsdetail['date']; ?> ]
				<hr class="redHR">
                  <DIV class="scroll" style=" width:100%; height:330px">
<?php echo $row_rsnewsdetail['detail']; ?>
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
mysql_free_result($rsnews);

mysql_free_result($rsnewsdetail);

?>
