<?php require_once('Connections/conn.php'); ?>
<?php

mysql_select_db($database_conn, $conn);
$query_rsservicemenu = "SELECT id, service FROM services ORDER BY id ASC";
$rsservicemenu = mysql_query($query_rsservicemenu, $conn) or die(mysql_error());
$row_rsservicemenu = mysql_fetch_assoc($rsservicemenu);
$totalRows_rsservicemenu = mysql_num_rows($rsservicemenu);

?>

<script language="JavaScript">
<!--
function mmLoadMenus() {
  if (window.mm_menu_0224141651_0) return;
  window.mm_menu_0224141651_0 = new Menu("root",248,18,"Arial, Helvetica, sans-serif",12,"#FFFFFF","#FFFFFF","#DDA552","#880000","left","middle",3,0,700,-5,7,true,true,true,0,true,true);
  			  <?php do { ?>
  mm_menu_0224141651_0.addMenuItem("<?php echo $row_rsservicemenu['service']; ?>","location='services.php?sid=<?php echo $row_rsservicemenu['id']; ?>'");
  
  <?php } while ($row_rsservicemenu = mysql_fetch_assoc($rsservicemenu)); ?>
  
 // mm_menu_0224141651_0.addMenuItem("Managment&nbsp;Consultancy","location='#'");
 // mm_menu_0224141651_0.addMenuItem("Information&nbsp;Technology","location='#'");
 // mm_menu_0224141651_0.addMenuItem("Business&nbsp;Managment&nbsp;Hirring&nbsp;Process","location='#'");
   mm_menu_0224141651_0.hideOnMouseOut=true;
   mm_menu_0224141651_0.bgColor='#FFFFFF';
   mm_menu_0224141651_0.menuBorder=0;
   mm_menu_0224141651_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0224141651_0.menuBorderBgColor='#FFFFFF';

        window.mm_menu_0224144408_0 = new Menu("root",150,18,"Arial, Helvetica, sans-serif",12,"#FFFFFF","#FFFFFF","#DDA552","#880000","left","middle",3,0,700,-5,7,true,true,true,0,true,true);
  mm_menu_0224144408_0.addMenuItem("About&nbsp;TMRC","location='aboutus.php'");
  mm_menu_0224144408_0.addMenuItem("Company&nbsp;Profile","location='profile.php'");
  mm_menu_0224144408_0.addMenuItem("Key&nbsp;Clients","location='clients.php'");
  mm_menu_0224144408_0.addMenuItem("Key&nbsp;Team&nbsp;Members","location='team.php'");
  mm_menu_0224144408_0.addMenuItem("Our&nbsp;Assosiates","location='associate.php'");
 // mm_menu_0224144408_0.addMenuItem("Feedback&nbsp;Form","location='feedback.php'");
   mm_menu_0224144408_0.hideOnMouseOut=true;
   mm_menu_0224144408_0.bgColor='#FFFFFF';
   mm_menu_0224144408_0.menuBorder=0;
   mm_menu_0224144408_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0224144408_0.menuBorderBgColor='#FFFFFF';
window.mm_menu_0224144802_0 = new Menu("root",125,18,"Arial, Helvetica, sans-serif",12,"#FFFFFF","#FFFFFF","#DDA552","#880000","left","middle",3,0,700,-5,7,true,true,true,0,true,true);
  mm_menu_0224144802_0.addMenuItem("Current&nbsp;Opening","location='#'");
  mm_menu_0224144802_0.addMenuItem("Send&nbsp;Resume","location='#'");
   mm_menu_0224144802_0.hideOnMouseOut=true;
   mm_menu_0224144802_0.bgColor='#FFFFFF';
   mm_menu_0224144802_0.menuBorder=0;
   mm_menu_0224144802_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0224144802_0.menuBorderBgColor='#FFFFFF';

        window.mm_menu_0316111718_0 = new Menu("root",127,18,"Arial, Helvetica, sans-serif",12,"#FFFFFF","#FFFFFF","#DDA552","#880000","left","middle",3,0,700,-5,7,true,true,true,0,true,true);
  mm_menu_0316111718_0.addMenuItem("Contact&nbsp;Address","location='contact.php'");
  mm_menu_0316111718_0.addMenuItem("Feedback&nbsp;Form","location='feedback.php'");
   mm_menu_0316111718_0.hideOnMouseOut=true;
   mm_menu_0316111718_0.bgColor='#FFFFFF';
   mm_menu_0316111718_0.menuBorder=0;
   mm_menu_0316111718_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0316111718_0.menuBorderBgColor='#FFFFFF';
mm_menu_0224144408_0.hideOnMouseOut=true;
   mm_menu_0224144408_0.bgColor='#FFFFFF';
   mm_menu_0224144408_0.menuBorder=0;
   mm_menu_0224144408_0.menuLiteBgColor='#FFFFFF';
   mm_menu_0224144408_0.menuBorderBgColor='#FFFFFF';

mm_menu_0316111718_0.writeMenus();
} // mmLoadMenus()
//-->
</script>
<script language="JavaScript" src="mm_menu.js"></script>

<script language="JavaScript1.2">mmLoadMenus();</script>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td background="images/top1.jpg"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="left" background="images/top1.jpg"><img src="images/img_01.jpg" alt="head" width="419" height="73" /></td>
        <td width="65"><a href="index.php"><img src="images/img_02.jpg" alt="Home" width="65" height="73" border="0"/></a></td>
        <td width="97"><a href="services.php"><img src="images/img_03.jpg" alt="Services" name="image1" width="97" height="73" border="0" id="image1" onMouseOver="MM_showMenu(window.mm_menu_0224141651_0,0,73,null,'image1')" onMouseOut="MM_startTimeout();"  /></a></td>
        <td width="102"><a href="aboutus.php"><img src="images/img_04.jpg" alt="About Us" name="image2" width="102" height="73" border="0" id="image2" onMouseOver="MM_showMenu(window.mm_menu_0224144408_0,0,73,null,'image2')" onMouseOut="MM_startTimeout();" /></a></td>
        <td width="95"><a href="rnd.php"><img src="images/rnd.jpg" alt="research" width="95" height="73" border="0"/></a></td>
      <td width="95"><a href="contact.php"><img src="images/contact.jpg" alt="contacts" name="image3" width="95" height="73" border="0" id="image3" onmouseover="MM_showMenu(window.mm_menu_0316111718_0,0,73,null,'image3')" onmouseout="MM_startTimeout();"/></a></td>
      <td width="95"><a href="news.php"><img src="images/news.jpg" alt="news" width="95" height="73" border="0"/></a></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td width="778" height="82" align="left" valign="top" background="images/top2.jpg"><img src="images/img_06.jpg" alt="head" width="778" height="82" /></td>
  </tr>
  <tr>
    <td background="images/top3.jpg"><table width="778" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="21" height="93" align="left" valign="top"><img src="images/img_07.jpg" alt="||" width="21" height="93" /></td>
        <td width="257" height="93" align="center" valign="middle" background="images/img_08.jpg"><table width="80%" border="0" cellspacing="0" cellpadding="10">
          <tr>			
		  <script language="JavaScript"><!--
function linkpage() {
    msgWindow = window.open('','targetname','height=450, width=300,status=no,toolbar=no,menubar=no,location=no,scrollbars=yes');
    msgWindow.location.href = 'sitemap.php';
    if (msgWindow.opener == null) msgWindow.opener = self;
}
//--></script>

          <FORM name="formSear" action="search.php" method="GET" onSubmit="return qs();">
		  <td align="left" valign="bottom"><span class="designed_by">Site Search:</span><br />
<script>function qs(){var f=document.formSear;var qe=f.searWords.value;if(window.encodeURIComponent)qe=encodeURIComponent(qe);if(f.area)if(f.area.value==2){document.location="http://www.google.com/search?q="+qe;return false;}var pt=document.location.href;var iq=pt.indexOf('?');if(iq!=-1)pt=pt.substring(0, iq);if(f.action)if(f.action!="")pt=f.action;var ue=pt+"?searWords="+qe;if(f.search)ue+="&search="+f.search.value;if(f.match)ue+="&match="+f.match.value;document.location=ue;return false;}</script>
<INPUT name="searWords">&nbsp; <INPUT type="image" src="images/go.bmp" name="Send" value="Search">
<a href="javascript:linkpage()">Sitemap</a> </td>
</FORM>  
     </tr>
        </table></td>
        <td align="left" valign="top"><img src="images/img_09.jpg" alt="Head" width="500" height="93" /></td>
      </tr>
    </table></td>
  </tr>
</table>

<?php
mysql_free_result($rsservicemenu);
?>
