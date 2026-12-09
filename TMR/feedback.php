<?php require_once('Connections/conn.php'); ?>
<?php
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = (!get_magic_quotes_gpc()) ? addslashes($theValue) : $theValue;

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {
  $insertSQL = sprintf("INSERT INTO feedback (name, company, `position`, address, city, `state`, zip, country, email, phone, fax, comments) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['name'], "text"),
                       GetSQLValueString($_POST['company'], "text"),
                       GetSQLValueString($_POST['position'], "text"),
                       GetSQLValueString($_POST['address'], "text"),
                       GetSQLValueString($_POST['city'], "text"),
                       GetSQLValueString($_POST['state'], "text"),
                       GetSQLValueString($_POST['zip'], "text"),
                       GetSQLValueString($_POST['country'], "text"),
                       GetSQLValueString($_POST['email'], "text"),
                       GetSQLValueString($_POST['phone'], "text"),
                       GetSQLValueString($_POST['fax'], "text"),
                       GetSQLValueString($_POST['comments'], "text"));

  mysql_select_db($database_conn, $conn);
  $Result1 = mysql_query($insertSQL, $conn) or die(mysql_error());

  $insertGoTo = "thanks.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

?>
<html>
<head>
<title>Feedback Form :: TMRC</title>
<meta name="author" content="Sarmad Mahmood, sarmad811pk@yahoo.com" >
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css"  media="all"/>
<script type="text/JavaScript">
<!--
function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_validateForm() { //v4.0
  var i,p,q,nm,test,num,min,max,errors='',args=MM_validateForm.arguments;
  for (i=0; i<(args.length-2); i+=3) { test=args[i+2]; val=MM_findObj(args[i]);
    if (val) { nm=val.name; if ((val=val.value)!="") {
      if (test.indexOf('isEmail')!=-1) { p=val.indexOf('@');
        if (p<1 || p==(val.length-1)) errors+='- '+nm+' must contain an e-mail address.\n';
      } else if (test!='R') { num = parseFloat(val);
        if (isNaN(val)) errors+='- '+nm+' must contain a number.\n';
        if (test.indexOf('inRange') != -1) { p=test.indexOf(':');
          min=test.substring(8,p); max=test.substring(p+1);
          if (num<min || max<num) errors+='- '+nm+' must contain a number between '+min+' and '+max+'.\n';
    } } } else if (test.charAt(0) == 'R') errors += '- '+nm+' is required.\n'; }
  } if (errors) alert('The following error(s) occurred:\n'+errors);
  document.MM_returnValue = (errors == '');
}
//-->
</script>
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
    <td width="257" height="497" align="center" valign="top" background="images/side7.jpg" style="background-repeat:no-repeat; background-position:bottom;">
	<table width="90%" border="0" cellspacing="0" cellpadding="5">
      <tr>
        <td><span class="RedArialBig">A</span><span class="RedArialSmall">bout</span><span class="RedArialBig"> U</span><span class="RedArialSmall">s</span> 
          <hr class="redHR">
		 <DIV class="scroll" style=" width:100%; height:220px">		 	 
		 &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="contact.php">Contact Address </A><BR>
		   &nbsp;&nbsp;<IMG src="images/bullet.jpg" alt="r">&nbsp;&nbsp;<A href="feedback.php">Feedback Form</A><BR>
</DIV>		</td>
      </tr>
    </table></td>
    <td valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="415" align="left" valign="top"><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td><table width="100%" border="1" cellpadding="10" cellspacing="0" bordercolor="#41647A">
              <tr>
                <td><span class="RedArialBig">F</span><span class="RedArialSmall">eedback</span>
				<hr class="redHR">
          <!--        <DIV class="scroll" style=" width:100%; height:330px">-->
	 <form method="post" name="form2" action="<?php echo $editFormAction; ?>">
      <table align="center">
        <tr valign="baseline">
          <td nowrap align="right">*Name:</td>
          <td><input name="name" type="text" class="designed_by" value="" size="32"></td>
          <td align="right" valign="middle">Company:</td>
          <td><input name="company" type="text" class="designed_by" value="" size="32"></td>
        </tr>
        
        <tr valign="baseline">
          <td nowrap align="right">Position:</td>
          <td><input name="position" type="text" class="designed_by" value="" size="32"></td>
          <td align="right" valign="middle">Address:</td>
          <td><input name="address" type="text" class="designed_by" value="" size="32"></td>
        </tr>
        
        <tr valign="baseline">
          <td nowrap align="right">*City:</td>
          <td><input name="city" type="text" class="designed_by" value="" size="32"></td>
          <td align="right" valign="middle">State:</td>
          <td><input name="state" type="text" class="designed_by" value="" size="32"></td>
        </tr>
        
        <tr valign="baseline">
          <td nowrap align="right">Zip:</td>
          <td><input name="zip" type="text" class="designed_by" value="" size="32"></td>
          <td align="right" valign="middle">Country</td>
          <td><select name="country" class="designed_by">
<option value="  " selected>(please select a country)
<option value="--">none
<option value="Afghanistan">Afghanistan 
<option value="Albania">Albania 
<option value="Algeria">Algeria 
<option value="American Samoa">American Samoa
<option value="Andorra">Andorra 
<option value="Angola">Angola
<option value="Anguilla">Anguilla
<option value="Antarctica">Antarctica
<option value="Antigua and Barbuda">Antigua and Barbuda 
<option value="Argentina">Argentina 
<option value="Armenia">Armenia 
<option value="Aruba">Aruba 
<option value="Australia">Australia 
<option value="Austria">Austria 
<option value="Azerbaijan">Azerbaijan
<option value="Bahamas">Bahamas 
<option value="Bahrain">Bahrain 
<option value="Bangladesh">Bangladesh
<option value="Barbados">Barbados
<option value="Belarus">Belarus 
<option value="Belgium">Belgium 
<option value="Belize">Belize
<option value="Benin">Benin 
<option value="Bermuda">Bermuda 
<option value="Bhutan">Bhutan
<option value="Bolivia">Bolivia 
<option value="Bosnia and Herzegowina">Bosnia and Herzegowina
<option value="Botswana">Botswana
<option value="Bouvet Island ">Bouvet Island 
<option value="Brazil">Brazil
<option value="British Indian Ocean Territory">British Indian Ocean Territory
<option value="Brunei Darussalam ">Brunei Darussalam 
<option value="Bulgaria">Bulgaria
<option value="Burkina Faso">Burkina Faso
<option value="Burundi">Burundi 
<option value="Cambodia">Cambodia
<option value="Cameroon">Cameroon
<option value="Canada">Canada
<option value="Cape Verde">Cape Verde
<option value="Cayman Islands">Cayman Islands
<option value="Central African Republic">Central African Republic
<option value="Chad">Chad
<option value="Chile">Chile 
<option value="China">China 
<option value="Christmas Island">Christmas Island
<option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands 
<option value="Colombia">Colombia
<option value="Comoros">Comoros 
<option value="Congo">Congo 
<option value="Congo, the Democratic Republic of the ">Congo, the Democratic Republic of the 
<option value="Cook Islands">Cook Islands
<option value="Costa Rica">Costa Rica
<option value="Cote d'Ivoire ">Cote d'Ivoire 
<option value="Croatia (Hrvatska)">Croatia (Hrvatska)
<option value="Cuba">Cuba
<option value="Cyprus">Cyprus
<option value="Czech Republic">Czech Republic
<option value="Denmark">Denmark 
<option value="Djibouti">Djibouti
<option value="Dominica">Dominica
<option value="Dominican Republic">Dominican Republic
<option value="East Timor">East Timor
<option value="Ecuador ">Ecuador 
<option value="Egypt ">Egypt 
<option value="El Salvador">El Salvador 
<option value="Equatorial Guinea">Equatorial Guinea 
<option value="Eritrea">Eritrea 
<option value="Estonia">Estonia 
<option value="ET">Ethiopia
<option value="FK">Falkland Islands (Malvinas) 
<option value="FO">Faroe Islands 
<option value="FJ">Fiji
<option value="FI">Finland 
<option value="FR">France
<option value="FX">France, Metropolitan
<option value="GF">French Guiana 
<option value="PF">French Polynesia
<option value="TF">French Southern Territories 
<option value="GA">Gabon 
<option value="GM">Gambia
<option value="GE">Georgia 
<option value="DE">Germany 
<option value="GH">Ghana 
<option value="GI">Gibraltar 
<option value="GR">Greece
<option value="GL">Greenland 
<option value="GD">Grenada 
<option value="GP">Guadeloupe
<option value="GU">Guam
<option value="GT">Guatemala 
<option value="GN">Guinea
<option value="GW">Guinea-Bissau 
<option value="GY">Guyana
<option value="HT">Haiti 
<option value="HM">Heard and Mc Donald Islands 
<option value="VA">Holy See (Vatican City State) 
<option value="HN">Honduras
<option value="HK">Hong Kong 
<option value="HU">Hungary 
<option value="IS">Iceland 
<option value="IN">India 
<option value="ID">Indonesia 
<option value="IR">Iran (Islamic Republic of)
<option value="IQ">Iraq
<option value="IE">Ireland 
<option value="IL">Israel
<option value="IT">Italy 
<option value="JM">Jamaica 
<option value="JP">Japan 
<option value="JO">Jordan
<option value="KZ">Kazakhstan
<option value="KE">Kenya 
<option value="KI">Kiribati
<option value="KP">Korea, Democratic People's Republic of
<option value="KR">Korea, Republic of
<option value="KW">Kuwait
<option value="KG">Kyrgyzstan
<option value="LA">Lao People's Democratic Republic
<option value="LV">Latvia
<option value="LB">Lebanon 
<option value="LS">Lesotho 
<option value="LR">Liberia 
<option value="LY">Libyan Arab Jamahiriya
<option value="LI">Liechtenstein 
<option value="LT">Lithuania 
<option value="LU">Luxembourg
<option value="MO">Macau 
<option value="MK">Macedonia, The Former Yugoslav Republic of
<option value="MG">Madagascar
<option value="MW">Malawi
<option value="MY">Malaysia
<option value="MV">Maldives
<option value="ML">Mali
<option value="MT">Malta 
<option value="MH">Marshall Islands
<option value="MQ">Martinique
<option value="MR">Mauritania
<option value="MU">Mauritius 
<option value="YT">Mayotte 
<option value="MX">Mexico
<option value="FM">Micronesia, Federated States of 
<option value="MD">Moldova, Republic of
<option value="MC">Monaco
<option value="MN">Mongolia
<option value="MS">Montserrat
<option value="MA">Morocco 
<option value="MZ">Mozambique
<option value="MM">Myanmar 
<option value="NA">Namibia 
<option value="NR">Nauru 
<option value="NP">Nepal 
<option value="NL">Netherlands 
<option value="AN">Netherlands Antilles
<option value="NC">New Caledonia 
<option value="NZ">New Zealand 
<option value="NI">Nicaragua 
<option value="NE">Niger 
<option value="NG">Nigeria 
<option value="NU">Niue
<option value="NF">Norfolk Island
<option value="MP">Northern Mariana Islands
<option value="NO">Norway
<option value="OM">Oman
<option value="PK">Pakistan
<option value="PW">Palau 
<option value="PA">Panama
<option value="PG">Papua New Guinea
<option value="PY">Paraguay
<option value="PE">Peru
<option value="PH">Philippines 
<option value="PN">Pitcairn
<option value="PL">Poland
<option value="PT">Portugal
<option value="PR">Puerto Rico 
<option value="QA">Qatar 
<option value="RE">Reunion 
<option value="RO">Romania 
<option value="RU">Russian Federation
<option value="RW">Rwanda
<option value="KN">Saint Kitts and Nevis 
<option value="LC">Saint LUCIA 
<option value="VC">Saint Vincent and the Grenadines
<option value="WS">Samoa 
<option value="SM">San Marino
<option value="ST">Sao Tome and Principe 
<option value="SA">Saudi Arabia
<option value="SN">Senegal 
<option value="SC">Seychelles
<option value="SL">Sierra Leone
<option value="SG">Singapore 
<option value="SK">Slovakia (Slovak Republic)
<option value="SI">Slovenia
<option value="SB">Solomon Islands 
<option value="SO">Somalia 
<option value="ZA">South Africa
<option value="GS">South Georgia and the South Sandwich Islands
<option value="ES">Spain 
<option value="LK">Sri Lanka 
<option value="SH">St. Helena
<option value="PM">St. Pierre and Miquelon 
<option value="SD">Sudan 
<option value="SR">Suriname
<option value="SJ">Svalbard and Jan Mayen Islands
<option value="SZ">Swaziland 
<option value="SE">Sweden
<option value="CH">Switzerland 
<option value="SY">Syrian Arab Republic
<option value="TW">Taiwan, Province of China 
<option value="TJ">Tajikistan
<option value="TZ">Tanzania, United Republic of
<option value="TH">Thailand
<option value="TG">Togo
<option value="TK">Tokelau 
<option value="TO">Tonga 
<option value="TT">Trinidad and Tobago 
<option value="TN">Tunisia 
<option value="TR">Turkey
<option value="TM">Turkmenistan
<option value="TC">Turks and Caicos Islands
<option value="TV">Tuvalu
<option value="UG">Uganda
<option value="UA">Ukraine 
<option value="AE">United Arab Emirates
<option value="GB">United Kingdom
<option value="US">United States 
<option value="UM">United States Minor Outlying Islands
<option value="UY">Uruguay 
<option value="UZ">Uzbekistan
<option value="VU">Vanuatu 
<option value="VE">Venezuela 
<option value="VN">Viet Nam
<option value="VG">Virgin Islands (British)
<option value="VI">Virgin Islands (U.S.) 
<option value="WF">Wallis and Futuna Islands 
<option value="EH">Western Sahara
<option value="YE">Yemen 
<option value="YU">Yugoslavia
<option value="ZM">Zambia
<option value="ZW">Zimbabwe
</select></td>
        </tr>
        
        <tr valign="baseline">
          <td nowrap align="right">*Email:</td>
          <td><input name="email" type="text" class="designed_by" value="" size="32"></td>
          <td align="right" valign="middle">&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr valign="baseline">
          <td nowrap align="right">*Phone:</td>
          <td><input name="phone" type="text" class="designed_by" value="" size="32"></td>
          <td align="right" valign="middle">Fax:</td>
          <td><input name="fax" type="text" class="designed_by" value="" size="32"></td>
        </tr>
        
        <tr valign="baseline">
          <td nowrap align="right" valign="top">Comments:</td>
          <td colspan="3"><textarea name="comments" cols="50" rows="5" class="designed_by"></textarea>          </td>
          </tr>
        <tr valign="baseline">
          <td nowrap align="right">&nbsp;</td>
          <td><input name="submit" type="submit" class="designed_by" onClick="MM_validateForm('name','','R','city','','R','zip','','NisNum','email','','RisEmail','phone','','RisNum');return document.MM_returnValue" value="Send FeedBack"></td>
          <td align="right" valign="middle">&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
      </table>
      <input type="hidden" name="MM_insert" value="form2">
    </form>
    
        <!--</DIV>--></td>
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