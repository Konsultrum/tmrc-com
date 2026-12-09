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

$colname_rsservicedetail = "-1";
if (isset($_GET['sid'])) {
  $colname_rsservicedetail = (get_magic_quotes_gpc()) ? $_GET['sid'] : addslashes($_GET['sid']);
}
mysql_select_db($database_conn, $conn);
$query_rsservicedetail = sprintf("SELECT * FROM services WHERE id = %s", $colname_rsservicedetail);
$rsservicedetail = mysql_query($query_rsservicedetail, $conn) or die(mysql_error());
$row_rsservicedetail = mysql_fetch_assoc($rsservicedetail);
$totalRows_rsservicedetail = mysql_num_rows($rsservicedetail);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
<title>Tariq Mustafa Ramzan &amp; Co :: Home </title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
body {
	background-color: #CCCCCC;
}
-->
</style>
<link href="styles.css" rel="stylesheet" type="text/css">


<script language="JavaScript">
<!--
function mmLoadMenus() {
  if (window.mm_menu_0123130320_0) return;
              window.mm_menu_0123130320_0 = new Menu("root",245,17,"Verdana, Arial, Helvetica, sans-serif",11,"#FFFFFF","#FFFFFF","#28567C","#000000","left","middle",3,0,500,-5,7,true,false,true,0,true,true);
  			  <?php do { ?>
  mm_menu_0123130320_0.addMenuItem("<?php echo $row_rsallservice['service']; ?>","location='services.php?sid=<?php echo $row_rsallservice['id']; ?>'");
  
  <?php } while ($row_rsallservice = mysql_fetch_assoc($rsallservice)); ?>
  /*mm_menu_0123130320_0.addMenuItem("Management&nbsp;&&nbsp;Consulting","location='#'");
  mm_menu_0123130320_0.addMenuItem("Accounting&nbsp;&&nbsp;Financial&nbsp;Management","location='#'");
  mm_menu_0123130320_0.addMenuItem("Costing&nbsp;&&nbsp;Regulatory&nbsp;Accounting","location='#'");
  mm_menu_0123130320_0.addMenuItem("Audit&nbsp;&&nbsp;Assurance","location='#'");
  mm_menu_0123130320_0.addMenuItem("HRM&nbsp;&&nbsp;Training","location='#'");
  mm_menu_0123130320_0.addMenuItem("Tax&nbsp;&&nbsp;Corporate&nbsp;Management","location='#'");
  mm_menu_0123130320_0.addMenuItem("Information&nbsp;Technology","location='#'");
  mm_menu_0123130320_0.addMenuItem("Investment&nbsp;Consultancy","location='#'");
  mm_menu_0123130320_0.addMenuItem("Others","location='#'");*/
   mm_menu_0123130320_0.hideOnMouseOut=true;
   mm_menu_0123130320_0.bgColor='#555555';
   mm_menu_0123130320_0.menuBorder=1;
   mm_menu_0123130320_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0123130320_0.menuBorderBgColor='#777777';
  window.mm_menu_0123140658_0 = new Menu("root",148,17,"Verdana, Arial, Helvetica, sans-serif",11,"#FFFFFF","#FFFFFF","#28567C","#000000","left","middle",3,0,500,-5,7,true,false,true,0,true,true);
  mm_menu_0123140658_0.addMenuItem("Company&nbsp;Profile","location='#'");
  mm_menu_0123140658_0.addMenuItem("Key&nbsp;Team&nbsp;Members","location='#'");
  mm_menu_0123140658_0.addMenuItem("Key&nbsp;Clients","location='#'");
  mm_menu_0123140658_0.addMenuItem("Feedback&nbsp;Form","location='#'");
  mm_menu_0123140658_0.addMenuItem("Contact&nbsp;Us","location='#'");
  mm_menu_0123140658_0.addMenuItem("About&nbsp;Us","location='#'");
   mm_menu_0123140658_0.hideOnMouseOut=true;
   mm_menu_0123140658_0.bgColor='#555555';
   mm_menu_0123140658_0.menuBorder=0;
   mm_menu_0123140658_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0123140658_0.menuBorderBgColor='#777777';
  window.mm_menu_0123154349_0 = new Menu("root",129,17,"Verdana, Arial, Helvetica, sans-serif",11,"#FFFFFF","#FFFFFF","#28567C","#000000","left","middle",3,0,500,-5,7,true,false,true,0,true,true);
  mm_menu_0123154349_0.addMenuItem("Current&nbsp;Openings","location='#'");
  mm_menu_0123154349_0.addMenuItem("Send&nbsp;Resume","location='#'");
   mm_menu_0123154349_0.hideOnMouseOut=true;
   mm_menu_0123154349_0.bgColor='#555555';
   mm_menu_0123154349_0.menuBorder=0;
   mm_menu_0123154349_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0123154349_0.menuBorderBgColor='#777777';
window.mm_menu_0123154546_0 = new Menu("root",430,17,"Verdana, Arial, Helvetica, sans-serif",11,"#FFFFFF","#28567C","#28567C","#FFFFFF","left","middle",3,0,500,-5,7,true,false,true,0,true,true);
  mm_menu_0123154546_0.addMenuItem("Institute&nbsp;of&nbsp;Cost&nbsp;&&nbsp;Management&nbsp;Accountants&nbsp;of&nbsp;Pakistan&nbsp;(ICMAP)","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("Institute&nbsp;of&nbsp;Chartered&nbsp;Accountants&nbsp;of&nbsp;Pakistan&nbsp;(ICAP)","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("Central&nbsp;Board&nbsp;of&nbsp;Revenue","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("Securities&nbsp;&&nbsp;Exchange&nbsp;Commission&nbsp;of&nbsp;Pakistan&nbsp;(SECP)","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("Government&nbsp;of&nbsp;Pakistan&nbsp;","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("Association&nbsp;of&nbsp;Certified&nbsp;Chartered&nbsp;Accountants&nbsp;(ACCA)&nbsp;","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("Chartered&nbsp;Institute&nbsp;of&nbsp;Management&nbsp;Accountants&nbsp;(CIMA)&nbsp;","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("American&nbsp;Institute&nbsp;of&nbsp;Certified&nbsp;Public&nbsp;Accountants&nbsp;(AICPA)&nbsp;","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("International&nbsp;Federation&nbsp;of&nbsp;Accountants&nbsp;(IFAC)&nbsp;","window.open('#', '_blank');");
  mm_menu_0123154546_0.addMenuItem("International&nbsp;Accounting&nbsp;Standard&nbsp;Board/&nbsp;(IASB)&nbsp;","window.open('#', '_blank');");
   mm_menu_0123154546_0.hideOnMouseOut=true;
   mm_menu_0123154546_0.bgColor='#555555';
   mm_menu_0123154546_0.menuBorder=0;
   mm_menu_0123154546_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0123154546_0.menuBorderBgColor='#777777';

mm_menu_0123154546_0.writeMenus();
} // mmLoadMenus()

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
//-->
</script>
<script language="JavaScript" src="mm_menu.js"></script>
</head>
<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="MM_preloadImages('images/img02.gif','images/img03.gif','images/img04.gif','images/img05.gif','images/img06.gif','images/img07.gif');runSlideShow()">
<script language="JavaScript1.2">mmLoadMenus();</script>
<!-- ImageReady Slices (img.psd) -->
<table width="778" height="560" border="0" align="center" cellpadding="0" cellspacing="0" id="Table_01">
  <tr>
    <td height="92" colspan="2" align="right" valign="top" background="images/img_01.gif"><table width="100%" border="0" cellspacing="0" cellpadding="15">
      <tr>
        <td align="right" valign="top"><form name="form1" method="post" action="">
          <label>Search Web:
            <input type="text" name="textfield">
            <input name="Submit" type="submit" class="button" value="Go!">
            </label>
        </form></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td height="31" colspan="2" bgcolor="#28557C"><table cellpadding="0" cellspacing="0" border="0">
      <tr>
        <td><a href="index.php"><img src="images/img_02.gif" alt="" width="58" height="31" border="0" id="Image1" onMouseOver="MM_swapImage('Image1','','images/img02.gif',1)" onMouseOut="MM_swapImgRestore()"></a></td>
        <td><a href="services.php"><img src="images/img_03.gif" alt="" name="image1" width="83" height="31" border="0" id="image1" onMouseOver="MM_showMenu(window.mm_menu_0123130320_0,0,31,null,'image1');MM_swapImage('image1','','images/img03.gif',1)" onMouseOut="MM_startTimeout();;MM_swapImgRestore()"></a></td>
        <td><a href="aboutus/aboutus.php"><img src="images/img_04.gif" alt="" name="image2" width="90" height="31" border="0" id="image2" onMouseOver="MM_showMenu(window.mm_menu_0123140658_0,0,31,null,'image2');MM_swapImage('image2','','images/img04.gif',1)" onMouseOut="MM_startTimeout();;MM_swapImgRestore()"></a></td>
        <td colspan="2"><a href="careers/careers.php"><img src="images/img_05.gif" alt="" name="image3" width="80" height="31" border="0" id="image3" onMouseOver="MM_showMenu(window.mm_menu_0123154349_0,0,31,null,'image3');MM_swapImage('image3','','images/img05.gif',1)" onMouseOut="MM_startTimeout();;MM_swapImgRestore()"></a></td>
        <td><a href="rlinks.php"><img src="images/img_06.gif" alt="" name="image4" width="115" height="31" border="0" id="image4" onMouseOver="MM_swapImage('image4','','images/img06.gif',1)" onMouseOut="MM_swapImgRestore()"></a></td>
        <td><a href="news.php"><img src="images/img_07.gif" alt="" width="66" height="31" border="0" id="Image2" onMouseOver="MM_swapImage('Image2','','images/img07.gif',1)" onMouseOut="MM_swapImgRestore()"></a></td>
        <td colspan="2"><img src="images/img_08.gif" width="286" height="31" alt=""></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td height="159" colspan="2" background="images/img_09.gif">&nbsp;</td>
  </tr>
  <tr>
    <td width="518" height="403" valign="top" background="images/img_10big.gif">
	<table width="100%" height="403" border="0" cellpadding="15" cellspacing="0">
      <tr>
        <td valign="top" background="images/img_10big.gif"><div class="text5">
		<?php echo $row_rsservicedetail['service']; ?><hr style="border:thin #999999">
		</div>
				<DIV class="scroll" style="width:100%; height:340px">
				  <span class="textGrayN"><?php echo $row_rsservicedetail['servicedetail']; ?><br />
				  <br />
                  </span>
				  </DIV>
		
		
		</td>
      </tr>
    </table></td>
    <td width="260" height="205" valign="top" background="images/img_11big.gif"><table width="100%" height="403" border="0" cellpadding="15" cellspacing="0">
      <tr>
        <td align="left" valign="top"  background="images/img_11big.gif"><div class="text5">Our Major Services Include 
            <hr style="border:thin #999999">
        </div>
              <DIV style=" width:100%; height:340px"><span class="textGrayN"> Here are the List of major services that are offered to our Clients.<br>
<br>
 <?php 
				  mysql_free_result($rsallservice);
				  $rsallservice = mysql_query($query_rsallservice, $conn) or die(mysql_error());
				  $row_rsallservice = mysql_fetch_assoc($rsallservice);
				  do { ?>
                  <br>
                    
                  &nbsp;&nbsp;<img src="images/bulet.bmp" width="10">&nbsp;&nbsp;<a href="services.php?sid=<?php echo $row_rsallservice['id']; ?>">
				  <?php echo $row_rsallservice['service']; ?></a>
                    <?php } while ($row_rsallservice = mysql_fetch_assoc($rsallservice)); ?><br>
              </span>
</DIV></td>
      </tr>
    </table></td>
  </tr>
  
  <tr>
    <td height="50" colspan="2" background="images/img_16.gif">&nbsp;</td>
  </tr>
</table>
<!-- End ImageReady Slices -->
</body>
</html><?php
mysql_free_result($rsnews);

mysql_free_result($rsservicedetail);

mysql_free_result($rsallservice);
?>