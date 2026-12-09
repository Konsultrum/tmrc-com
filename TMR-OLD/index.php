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
?><html>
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

<script>
// (C) 2000 www.CodeLifter.com
// http://www.codelifter.com
// Free for all users, but leave in this  header
// NS4-6,IE4-6
// Fade effect only in IE; degrades gracefully

// =======================================
// set the following variables
// =======================================

// Set slideShowSpeed (milliseconds)
var slideShowSpeed = 5000

// Duration of crossfade (seconds)
var crossFadeDuration = 3

// Specify the image files
var Pic = new Array() // don't touch this
// to add more images, just continue
// the pattern, adding to the array below

Pic[0] = 'images/slide/1.jpg'
Pic[1] = 'images/slide/2.jpg'
Pic[2] = 'images/slide/3.jpg'
Pic[3] = 'images/slide/4.jpg'
Pic[4] = 'images/slide/5.jpg'
Pic[5] = 'images/slide/6.jpg'
// =======================================
// do not edit anything below this line
// =======================================

var t
var j = 0
var p = Pic.length

var preLoad = new Array()
for (i = 0; i < p; i++){
   preLoad[i] = new Image()
   preLoad[i].src = Pic[i]
}

function runSlideShow(){
   if (document.all){
      document.images.SlideShow.style.filter="blendTrans(duration=2)"
      document.images.SlideShow.style.filter="blendTrans(duration=crossFadeDuration)"
      document.images.SlideShow.filters.blendTrans.Apply()      
   }
   document.images.SlideShow.src = preLoad[j].src
   if (document.all){
      document.images.SlideShow.filters.blendTrans.Play()
   }
   j = j + 1
   if (j > (p-1)) j=0
   t = setTimeout('runSlideShow()', slideShowSpeed)
}
</script>
<script language="JavaScript">
<!--
function mmLoadMenus() {
  if (window.mm_menu_0123130320_0) return;
              window.mm_menu_0123130320_0 = new Menu("root",245,17,"Verdana, Arial, Helvetica, sans-serif",11,"#FFFFFF","#FFFFFF","#28567C","#000000","left","middle",3,0,500,-5,7,true,false,true,0,true,true);
			  <?php do { ?>
  mm_menu_0123130320_0.addMenuItem("<?php echo $row_rsallservice['service']; ?>","location='services.php?sid=<?php echo $row_rsallservice['id']; ?>'");
  
  <?php } while ($row_rsallservice = mysql_fetch_assoc($rsallservice)); ?>
  /*
  mm_menu_0123130320_0.addMenuItem("Accounting&nbsp;&&nbsp;Financial&nbsp;Management","location='#'");
  mm_menu_0123130320_0.addMenuItem("Costing&nbsp;&&nbsp;Regulatory&nbsp;Accounting","location='#'");
  mm_menu_0123130320_0.addMenuItem("Audit&nbsp;&&nbsp;Assurance","location='#'");
  mm_menu_0123130320_0.addMenuItem("HRM&nbsp;&&nbsp;Training","location='#'");
  mm_menu_0123130320_0.addMenuItem("Tax&nbsp;&&nbsp;Corporate&nbsp;Management","location='#'");
  mm_menu_0123130320_0.addMenuItem("Information&nbsp;Technology","location='#'");
  mm_menu_0123130320_0.addMenuItem("Investment&nbsp;Consultancy","location='#'");
  mm_menu_0123130320_0.addMenuItem("Others","location='#'");
   */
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
<table width="778" height="800" border="0" align="center" cellpadding="0" cellspacing="0" id="Table_01">
  <tr>
    <td height="92" colspan="3" align="right" valign="top" background="images/img_01.gif"><table width="100%" border="0" cellspacing="0" cellpadding="15">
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
    <td height="31" colspan="3" bgcolor="#28557C"><table cellpadding="0" cellspacing="0" border="0">
      <tr>
        <td><a href="index.php"><img src="images/img_02.gif" alt="" name="Image1" width="58" height="31" border="0" id="Image1" onMouseOver="MM_swapImage('Image1','','images/img02.gif',1)" onMouseOut="MM_swapImgRestore()"></a></td>
        <td><a href="services.php"><img src="images/img_03.gif" alt="" name="image1" width="83" height="31" border="0" id="image1" onMouseOver="MM_showMenu(window.mm_menu_0123130320_0,0,31,null,'image1');MM_swapImage('image1','','images/img03.gif',1)" onMouseOut="MM_startTimeout();;MM_swapImgRestore()"></a></td>
        <td><a href="aboutus.php"><img src="images/img_04.gif" alt="" name="image2" width="90" height="31" border="0" id="image2" onMouseOver="MM_showMenu(window.mm_menu_0123140658_0,0,31,null,'image2');MM_swapImage('image2','','images/img04.gif',1)" onMouseOut="MM_startTimeout();;MM_swapImgRestore()"></a></td>
        <td colspan="2"><a href="careers.php"><img src="images/img_05.gif" alt="" name="image3" width="80" height="31" border="0" id="image3" onMouseOver="MM_showMenu(window.mm_menu_0123154349_0,0,31,null,'image3');MM_swapImage('image3','','images/img05.gif',1)" onMouseOut="MM_startTimeout();;MM_swapImgRestore()"></a></td>
        <td><a href="rlinks.php"><img src="images/img_06.gif" alt="" name="image4" width="115" height="31" border="0" id="image4" onMouseOver="MM_swapImage('image4','','images/img06.gif',1)" onMouseOut="MM_swapImgRestore()"></a></td>
        <td><a href="news.php"><img src="images/img_07.gif" alt="" name="Image2" width="66" height="31" border="0" id="Image2" onMouseOver="MM_swapImage('Image2','','images/img07.gif',1)" onMouseOut="MM_swapImgRestore()"></a></td>
        <td colspan="2"><img src="images/img_08.gif" width="286" height="31" alt=""></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td height="159" colspan="3" background="images/img_09.gif">&nbsp;</td>
  </tr>
  <tr>
    <td height="205" colspan="2" align="center" valign="top" background="images/img_10.gif"><table width="100%" height="205" border="0" align="center" cellpadding="15" cellspacing="0">
      <tr>
        <td valign="top" background="images/img_10.gif">
		<div class="text5">What is Tariq Mustafa Ramzan & Co? 
            <hr style="border:thin #999999">
        </div>
		<DIV class="scroll" style=" width:100%; height:140 px">
		<span class="textGrayN">
Tariq Mustafa Ramzan & Co. (TMRC) is a firm of Cost & Management Accountants, Consultants & Auditors providing quality services in the areas of Cost & Financial Accounting, Audit, Tax & Corporate Compliance, Management Consulting, Business Management, Quality Management, Research & Development and Informational Technology services. <br>
<br>
TMR Consulting (Pvt.) Limited is an associated company of Tariq Mustafa Ramzan & Co. </span> <br>
<br>
<div align="right" class="textGrayN">See Complete List of <a href="#">Our Assosiates</a></div>
        </DIV></td>
      </tr>
    </table></td>
    <td height="205" align="center" valign="top" background="images/img_05.gif"><table width="100%" height="205" border="0" align="center" cellpadding="15" cellspacing="0">
      <tr>
        <td valign="top"  background="images/img_11.gif">
		<div class="text5">About TMR Consulting Pvt. Limited 
            <hr style="border:thin #999999">
        </div>
		<DIV class="scroll" style=" width:100%; height:150 px">
		<span class="textGrayN">
TMR Consulting (Pvt.) Limited is an associated company of Tariq Mustafa Ramzan & Co.  <br>

<br>
Its Services Includes:<br>
<?php 
				  mysql_free_result($rstmrservices);
				  $rstmrservices = mysql_query($query_rstmrservices, $conn) or die(mysql_error());
				  $row_rstmrservices = mysql_fetch_assoc($rstmrservices);
				  do { ?>
                  <br>
                    
                  &nbsp;&nbsp;<img src="images/bulet.bmp" width="10">&nbsp;&nbsp;<a href="services.php?sid=<?php echo $row_rstmrservices['id']; ?>">
				  <?php echo $row_rstmrservices['service']; ?></a>
                    <?php } while ($row_rstmrservices = mysql_fetch_assoc($rstmrservices)); ?>

		</span>
		</DIV></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td width="261" height="240" align="center" valign="top" background="images/img_12.gif"><table width="100%" height="240" border="0" align="center" cellpadding="15" cellspacing="0" background="images/img_12.gif">
      <tr>
        <td valign="top"><div class="text5">Our Major Services Include 
            <hr style="border:thin #999999">
        </div>
              <DIV class="scroll" style=" width:100%; height:180 px"><span class="textGrayN"> Here are the List of major services that are offered to our Clients.<br>
                  <?php 
				  mysql_free_result($rsallservice);
				  $rsallservice = mysql_query($query_rsallservice, $conn) or die(mysql_error());
				  $row_rsallservice = mysql_fetch_assoc($rsallservice);
				  do { ?>
                  <br>
                    
                  &nbsp;&nbsp;<img src="images/bulet.bmp" width="10">&nbsp;&nbsp;<a href="services.php?sid=<?php echo $row_rsallservice['id']; ?>">
				  <?php echo $row_rsallservice['service']; ?></a>
                    <?php } while ($row_rsallservice = mysql_fetch_assoc($rsallservice)); ?><br>
              </span></DIV></td>
      </tr>
    </table></td>
    <td width="257" height="240" align="center" valign="top" background="images/img_13.gif"><table width="100%" height="240" border="0" align="center" cellpadding="15" cellspacing="0" background="images/img_13.gif">
      <tr>
        <td valign="top"><div class="text5">Introductory SlideShow
          <hr style="border:thin #999999">
        </div>
              <DIV class="scroll" style=" width:100%; height:180 px; overflow:hidden"><table border="0" cellpadding="0" cellspacing="0">
<tr>
<td id="VU" height=150 width=150>
<img src="images/slide/1.jpg" name='SlideShow' width=226 height=226></td>
</tr>
</table>
            </DIV></td>
      </tr>
    </table></td>
    <td width="260" height="240" align="center" valign="top" background="images/img_14.gif"><table width="100%" height="240" border="0" align="center" cellpadding="15" cellspacing="0" background="images/img_13.gif">
      <td valign="top"><div class="text5">News & Updates
        <hr style="border:thin #999999">
      </div>
            <DIV class="scroll" style=" width:100%; height:180 px">
			
			
			  <?php if ($totalRows_rsnews > 0) { // Show if recordset not empty ?>
              <table width="100%" border="0" align="center" cellpadding="5" cellspacing="0" class="textGrayN">
<?php do { ?>
                  <tr>
                    <td align="right" valign="top" width="10"><img src="images/bulet.bmp" width="10"></td>
                    <td align="left" valign="top"><a href="#" class="textGrayN"><?php echo $row_rsnews['title']; ?></a>[<?php echo $row_rsnews['date']; ?>]</td>
                  </tr>
                  <?php } while ($row_rsnews = mysql_fetch_assoc($rsnews)); ?>
              </table>
              <?php } // Show if recordset not empty ?></DIV></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td height="23" colspan="3" background="images/img_15.gif">&nbsp;</td>
  </tr>
  <tr>
    <td height="50" colspan="3" background="images/img_16.gif">&nbsp;</td>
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