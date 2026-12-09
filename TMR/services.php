<?php require_once('Connections/conn.php'); ?>
<?php

mysql_select_db($database_conn, $conn);
$query_rsallservice = "SELECT id, service FROM services ORDER BY id ASC";
$rsallservice = mysql_query($query_rsallservice, $conn) or die(mysql_error());
$row_rsallservice = mysql_fetch_assoc($rsallservice);
$totalRows_rsallservice = mysql_num_rows($rsallservice);

$colname_rsservicedetail = "-1";
if (isset($_GET['sid'])) {
  $colname_rsservicedetail = (get_magic_quotes_gpc()) ? $_GET['sid'] : addslashes($_GET['sid']);
}
mysql_select_db($database_conn, $conn);
$query_rsservicedetail = sprintf("SELECT * FROM services WHERE id = %s", $colname_rsservicedetail);
$rsservicedetail = mysql_query($query_rsservicedetail, $conn) or die(mysql_error());
$row_rsservicedetail = mysql_fetch_assoc($rsservicedetail);
$totalRows_rsservicedetail = mysql_num_rows($rsservicedetail);
?>
<html>
<head>
<title> <?php echo $row_rsservicedetail['service']; ?> :: Services :: TMRC</title>
<meta name="author" content="Sarmad Mahmood, sarmad811pk@yahoo.com" >
<meta name="description" content="Tariq Mustafa Ramzan & Co. (TMRC) is a firm of Cost & Management Accountants, Consultants & Auditors providing quality services in the areas of Cost & Financial Accounting, Audit, Tax & Corporate Compliance, Management Consulting, Business Management, Quality Management, Research & Development and Informational Technology services."/>
<meta name="keywords" content="Accounting, Financial, Management, Costing, Ragulatory, Accounts, Audit, Assurance, HRM, Tranning, Investment, Consultancy Performance, Evaluation, PE, Research, Development , Financial, Institutions, Tariq, Mustafa, Ramzan, Co., TMR, TMRC, firm, Cost, Management, Accountants, Consultant, Consultants, Auditors, quality, service, Financial, Account, Audit, Tax, Corporate, Compliance, Business, Research, Development, Informational, Technology" />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css" />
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
    <td width="257" height="497" align="center" valign="top" background="images/side4.jpg" style="background-repeat:no-repeat; background-position:bottom;">
	<table width="90%" border="0" cellspacing="0" cellpadding="5">
      <tr>
        <td><span class="RedArialBig">S</span><span class="RedArialSmall">ervices</span><hr class="redHR">
		 <DIV class="scroll" style=" width:100%; height:220px">
			 <?php 
				  mysql_free_result($rsallservice);
				  $rsallservice = mysql_query($query_rsallservice, $conn) or die(mysql_error());
				  $row_rsallservice = mysql_fetch_assoc($rsallservice);
				  do { ?>
                  <br>
                    
                  <img src="images/bullet.jpg">&nbsp;<a href="services.php?sid=<?php echo $row_rsallservice['id']; ?>">
				  <?php echo $row_rsallservice['service']; ?></a>
                    <?php } while ($row_rsallservice = mysql_fetch_assoc($rsallservice)); ?>
			 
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
                <td><span class="RedArialBig">S</span><span class="RedArialSmall">ervices</span>&nbsp;&nbsp;-&nbsp;&nbsp; [ <?php echo $row_rsservicedetail['service']; ?> ]
				<hr class="redHR">
                  <DIV class="scroll" style=" width:100%; height:330px">
<?php echo $row_rsservicedetail['servicedetail']; ?>
        <br>
<?php if ($colname_rsservicedetail == "-1") {?>        <p>TMRC  has been recognized as a premier account&shy;ing firm providing top quality  services in the areas of Cost &amp; Financial  Accounting, Audit &amp; Assurance, Tax &amp; Corporate Management, Management  Consulting, Business Consulting, Financial &amp; Costing Systems Design &amp;  Implementation, &nbsp;Informational Technology  Solutions, HR Management &amp; Trainings, Performance Evaluation and many more.<br>
          We  focus on serving growth-oriented organizations and indi&shy;viduals facing  expanding requirements and challenges in this new regulatory era. Whether  public or private, small, medium or larger business enterprise, nonprofit  organization or an individual; our clients desire to work with experienced  professionals who possess the business and technical know&shy;ledge to deliver  quality services.<br>
          Our  skills and experience, combined with a streamlined, accessible organizational  structure translates to a unique value for our clients. Our professionals have  the experience and backgrounds required to provide proactive, constructive  suggestions and recommendations through a philosophy of open, communication.<br>
          However,  our following services are especially designed for new entrants and investors: </p>
        <ul>
          <li>Business Planning &amp; Feasibility Studies</li>
          <li>Incorporation of Companies and setting up of Liaison Office of  the foreign companies</li>
          <li>Dealing with Licenses and NOCs required for running various  businesses</li>
          <li>Design &amp; Implementation of Accounting, Inventory, Payroll  and Fixed Assets Management Systems </li>
          <li>Development of Policies and Procedures Manual</li>
          <li>Mergers &amp; Acquisitions</li>
          <li>Tax and Corporate Management &amp; Compliance</li>
          <li>Audits &amp; Assurance</li>
          <li>Financial and Cost Analysis and Reporting</li>
          <li>Management Consulting</li>
        </ul>
        <p>For  further details about our services, you can click on the relevant section of  our web site. </p>
        <br><?php } ?>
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

mysql_free_result($rsservicedetail);

mysql_free_result($rsallservice);
?>