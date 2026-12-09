<html>
<head>
<title>Message Sent</title>
</head>

<body bgcolor="#FFFFFF">
<%
Const cdoSendUsingMethod        = "http://schemas.microsoft.com/cdo/configuration/sendusing"
Const cdoSendUsingPort          = 2
Const cdoSMTPServer             = "http://schemas.microsoft.com/cdo/configuration/smtpserver"
Const cdoSMTPServerPort         = "http://schemas.microsoft.com/cdo/configuration/smtpserverport"
Const cdoSMTPConnectionTimeout  = "http://schemas.microsoft.com/cdo/configuration/smtpconnectiontimeout"
Const cdoSMTPAuthenticate       = "http://schemas.microsoft.com/cdo/configuration/smtpauthenticate"
Const cdoBasic                  = 1
Const cdoSendUserName           = "http://schemas.microsoft.com/cdo/configuration/sendusername"
Const cdoSendPassword           = "http://schemas.microsoft.com/cdo/configuration/sendpassword"
Const cdoSendEmailAddress	    = "http://schemas.microsoft.com/cdo/configuration/sendemailaddress"

Dim objConfig  ' As CDO.Configuration
Dim objMessage ' As CDO.Message
Dim Fields     ' As ADODB.Fields


Dim name, company, position, address, city, state, zip, country, semail, phone, fax, message
name=request.form("name")
company=request.form("company")
position=request.form("position")
address=request.form("address")
city=request.form("city")
state=request.form("state")
zip=request.form("zip")
country=request.form("country")
semail=request.form("email")
phone=request.form("phone")
fax=request.form("fax")
message=request.form("message")

'response.write(name)
'response.write(company)
'response.write(position)
'response.write(address)
'response.write(city)
'response.write(state)
'response.write(zip)
'response.write(country)
'response.write(semail)
'response.write(phone)
'response.write(fax)
'response.write(message)


Set objConfig = Server.CreateObject("CDO.Configuration")
Set Fields = objConfig.Fields

With Fields
	.Item(cdoSendUsingMethod)       = cdoSendUsingPort
	.Item(cdoSMTPServer)            = "smtp.tmrc.com.pk"
	.Item(cdoSMTPServerPort)        = 25
	.Item(cdoSMTPConnectionTimeout) = 10
	.Item(cdoSMTPAuthenticate)      = cdoBasic
	.Item(cdoSendUserName)          = "autoemails"
	.Item(cdoSendPassword)          = "987654321"
	.Update
	
End With

Set objMessage = Server.CreateObject("CDO.Message")

Set objMessage.Configuration = objConfig

on error resume next
With objMessage
	.To       = "feedback@tmrc.com.pk"
	.From     = semail
	.Subject  = "Request Info"
	.HtmlBody = "<b>Name:</b> " & name & _
				"<br><b>Company:</b> " & company & _
				"<br><b>Position:</b> " & position & _
				"<br><b>Address:</b> " & address & _
				"<br><b>City:</b> " & city & _
				"<br><b>State:</b> " & state & _
				"<br><b>Zip/Postal Code:</b> " & zip & _
				"<br><b>Country:</b> " & country & _
				"<br><b>E-mail:</b> " & semail & _
				"<br><b>Phone:</b> " & phone & _
				"<br><b>Fax:</b> " & fax & _
				"<br><b>Request:</b> " & message
	.Send
End With

if err.number <> 0 then 
	Response.Write err.Description 
	Response.End 
end if

Set Fields = Nothing
Set objMessage = Nothing
Set objConfig = Nothing
%>
<table border="0" cellspacing="0" style="border-collapse: collapse" bordercolor="#111111" width="100%" id="AutoNumber1" cellpadding="0" height="100%">
  <tr>
    <td width="100%">
    <div align="center">
      <center>
      <table border="0" cellspacing="0" style="border-collapse: collapse" bordercolor="#111111" width="777" id="AutoNumber2" cellpadding="0">
        <tr>
      <td width="100%">
      <p align="center">
<font face="Verdana, Arial, Helvetica, sans-serif" size="2">Your request has been submitted successfully.<br>
</font><font size="2" face="Verdana"><a href="index.htm">Home</a></font></td>
        </tr>
      </table>
      </center>
    </div>
    </td>
  </tr>
</table>
</body></html>