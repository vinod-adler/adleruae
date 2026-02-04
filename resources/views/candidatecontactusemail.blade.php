<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Adler Talent Solutions</title>
</head>

<body>
<table border="0" cellpadding="0" cellspacing="0" width="600" style="font-family:Helvetica,Arial,sans-serif; border-collapse: collapse; color: #444444;" align="center">
    <tr>
        <td width="600" >
            <table cellpadding="0" cellspacing="0" style="border:0;height: 70px;">
                <tr style="background-color:white;">
                    <td align="center">
                        <div class="site-branding col-md-2 col-sm-6 col-xs-12" >
                            <a href="http://adlertalent.com/" title="Adler Talent Solutions Pvt. Ltd." style="font-size: 22px;text-decoration:none">
                                <img width="600" class="site-logo"  src="{{$app_url}}/adler/images/Adler-Header.jpg" alt="Adler Talent Solutions Pvt. Ltd." style="height: 90px;padding-top: 16px; vertical-align: middle;">
                            </a>
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td width="600" >
            <table  cellpadding="0" cellspacing="0" style="border:0; background-color: #ffffff; padding: 50px 54px;">
                <tr>
                    <td>
                        <b><p style="margin-top: 0px; margin-bottom: 14px; font-family: arial;">Hello,</p></b>
                        <p><b>{{$name}} Contact You.<br/>Details are,</b></p>
                        <p><b>Name : </b> {{ $name }}</p>
                        <p><b>Email : </b> {{ $email }}</p>
                        <p><b>Phone : </b> {{ $phone }}</p>
                        <p><b>Location : </b> {{ $location }}</p>
                        <p><b>Functional Area : </b> {{ $functional_area }}</p>
                        <p><b>Message : </b> {{ $msg }}</p>
                    </td>
                </tr>
            </table>

            @if(isset($file) && $file != '')
                <table width="100%" cellpadding="0" cellspacing="0" style="border:0; background-color: #ffffff; padding: 0px 50px 54px;">
                    <tr>
                        <td align="center" style="padding: 0px;">
                            <a style="border: black; background-color:#337ab7;color:white;padding: 15px 50px 15px 50px; border-radius:30px;font-size: 15px;width:30%;" class="btn btn-primary" formtarget="_blank" href="{{ $app_url }}{{ $file}}" title="Resume">Download Resume</a>
                        </td>
                    </tr>
                </table>
            @endif

        </td>
    </tr>
    <tr width="600" style="height: 45px; background-color: #dddddd;">
        <td style="text-align: center; font-size: 11px; color: #888888; font-family: arial;">Copyright Adler Talent <?php echo date('Y'); ?>. All rights reserved</td>
    </tr>
</table>
</body>
</html>