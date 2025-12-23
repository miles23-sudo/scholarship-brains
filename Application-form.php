<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['formid'] == 'form_application')
{
   if (isset($_POST['captcha'], $_SESSION['captcha']) && md5($_POST['captcha']) == $_SESSION['captcha'])
   {
      unset($_POST['captcha'], $_SESSION['captcha']);
   }
   else
   {
      $errorcode = file_get_contents('smartlink://page00011');
      $errorcode = str_replace('##error##', 'CAPTCHA verification failed.', $errorcode);
      echo $errorcode;
      exit;
   }
}
?>
<?php
function validateEmail($email)
{
   return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['formid']) && $_POST['formid'] == 'form_application')
{
   $mailto = 'scholarships@brains.com.ph';
   $mailfrom = isset($_POST['email']) ? $_POST['email'] : $mailto;
   $mailcc = 'brainsonlinegroup@gmail.com';
   $subject = 'Application for UPCAT REVIEW SCHOLARSHIP';
   $message = 'Applicant Details';
   $success_url = './Successfull.html';
   $error_url = './Error.html';
   $autoresponder_from = 'scholarships@brains.com.ph';
   $autoresponder_name = 'UPCAT Review Scholarship';
   $autoresponder_to = isset($_POST['email']) ? $_POST['email'] : $mailfrom;
   $autoresponder_subject = 'Application Received – UPCAT Review Scholarship';
   $autoresponder_message = '
Good day!

Thank you for applying for the UPCAT Review Scholarship.

We have successfully received your application.
Our team will review your submission and contact you soon.

Please do not reply to this email.

Best regards,
UPCAT Review Committee';
   $eol = "\r\n";
   $error = '';
   $internalfields = array ("submit", "reset", "send", "filesize", "formid", "captcha", "recaptcha_challenge_field", "recaptcha_response_field", "g-recaptcha-response", "h-captcha-response");
   try
   {
      $boundary = md5(uniqid(time()));
      $header  = 'From: '.$mailfrom.$eol;
      $header .= 'Reply-To: '.$mailfrom.$eol;
      $header .= 'Cc: '.$mailcc.$eol;
      $header .= 'MIME-Version: 1.0'.$eol;
      $header .= 'Content-Type: multipart/mixed; boundary="'.$boundary.'"'.$eol;
      $header .= 'X-Mailer: PHP v'.phpversion().$eol;

      if (!validateEmail($mailfrom))
      {
         $error .= "The specified email address (" . $mailfrom . ") is invalid!\n<br>";
         throw new Exception($error);
      }
      $message .= $eol;
      $message .= "IP Address : ";
      $message .= $_SERVER['REMOTE_ADDR'];
      $message .= $eol;
      foreach ($_POST as $key => $value)
      {
         if (!in_array(strtolower($key), $internalfields))
         {
            if (is_array($value))
            {
               $message .= ucwords(str_replace("_", " ", $key)) . " : " . implode(",", $value) . $eol;
            }
            else
            {
               $message .= ucwords(str_replace("_", " ", $key)) . " : " . $value . $eol;
            }
         }
      }
      $body  = 'This is a multi-part message in MIME format.'.$eol.$eol;
      $body .= '--'.$boundary.$eol;
      $body .= 'Content-Type: text/plain; charset=UTF-8'.$eol;
      $body .= 'Content-Transfer-Encoding: 8bit'.$eol;
      $body .= $eol.stripslashes($message).$eol;
      if (!empty($_FILES))
      {
         foreach ($_FILES as $key => $value)
         {
             if ($_FILES[$key]['error'] == 0)
             {
                $body .= '--'.$boundary.$eol;
                $body .= 'Content-Type: '.$_FILES[$key]['type'].'; name='.$_FILES[$key]['name'].$eol;
                $body .= 'Content-Transfer-Encoding: base64'.$eol;
                $body .= 'Content-Disposition: attachment; filename='.$_FILES[$key]['name'].$eol;
                $body .= $eol.chunk_split(base64_encode(file_get_contents($_FILES[$key]['tmp_name']))).$eol;
             }
         }
      }
      $body .= '--'.$boundary.'--'.$eol;
      if ($mailto != '')
      {
         mail($mailto, $subject, $body, $header);
      }
      $autoresponder_header  = 'From: '.$autoresponder_name.' <'.$autoresponder_from.'>'.$eol;
      $autoresponder_header .= 'Reply-To: '.$autoresponder_from.$eol;
      $autoresponder_header .= 'MIME-Version: 1.0'.$eol;
      $autoresponder_header .= 'Content-Type: text/plain; charset=UTF-8'.$eol;
      $autoresponder_header .= 'Content-Transfer-Encoding: 8bit'.$eol;
      $autoresponder_header .= 'X-Mailer: PHP v'.phpversion().$eol;
      mail($autoresponder_to, $autoresponder_subject, $autoresponder_message, $autoresponder_header);
      header('Location: '.$success_url);
   }
   catch (Exception $e)
   {
      $errorcode = file_get_contents($error_url);
      $replace = "##error##";
      $errorcode = str_replace($replace, $e->getMessage(), $errorcode);
      echo $errorcode;
   }
   exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Application Form</title>
<meta name="generator" content="WYSIWYG Web Builder 20 Trial Version - https://www.wysiwygwebbuilder.com">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="Gemini_Generated_Image_np2bkgnp2bkgnp2b.png" rel="icon" sizes="1024x851" type="image/png">
<link href="https://fonts.googleapis.com/css?family=Bebas+Neue:400&subset=latin&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto:400&subset=latin&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&400&subset=latin&display=swap" rel="stylesheet">
<link href="css/scholarships.css" rel="stylesheet">
<link href="css/Application-form.css" rel="stylesheet">
<script src="jquery-3.7.1.min.js"></script>
<script src="wb.parallax.min.js"></script>
<script>
function submitBackground()
{
   var regexp;
   var name = document.getElementById('name');
   if (!(name.disabled || name.style.display === 'none' || name.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f]*$/;
      if (!regexp.test(name.value))
      {
         alert("Please enter only letter and whitespace characters in the \"Name\" field.");
         name.focus();
         return false;
      }
      if (name.value == "")
      {
         alert("Please enter a value for the \"Name\" field.");
         name.focus();
         return false;
      }
   }
   var School = document.getElementById('School');
   if (!(School.disabled || School.style.display === 'none' || School.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f]*$/;
      if (!regexp.test(School.value))
      {
         alert("Please enter your school name");
         School.focus();
         return false;
      }
      if (School.value == "")
      {
         alert("Please enter your school name");
         School.focus();
         return false;
      }
   }
   var Strang_Graduation_year = document.getElementById('Strang_Graduation_year');
   if (!(Strang_Graduation_year.disabled || Strang_Graduation_year.style.display === 'none' || Strang_Graduation_year.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f0-9-]*$/;
      if (!regexp.test(Strang_Graduation_year.value))
      {
         alert("Please enter your strand and graduation year");
         Strang_Graduation_year.focus();
         return false;
      }
      if (Strang_Graduation_year.value == "")
      {
         alert("Please enter your strand and graduation year");
         Strang_Graduation_year.focus();
         return false;
      }
   }
   var contact = document.getElementById('contact');
   if (!(contact.disabled || contact.style.display === 'none' || contact.style.visibility === 'hidden'))
   {
      regexp = /^[-+]?\d*\.?\d*$/;
      if (!regexp.test(contact.value))
      {
         alert("Please enter your mobile no.");
         contact.focus();
         return false;
      }
      if (contact.value == "")
      {
         alert("Please enter your mobile no.");
         contact.focus();
         return false;
      }
      if (contact.value.length > 11)
      {
         alert("Please enter your mobile no.");
         contact.focus();
         return false;
      }
   }
   var Email = document.getElementById('Email');
   if (!(Email.disabled || Email.style.display === 'none' || Email.style.visibility === 'hidden'))
   {
      regexp = /^([0-9a-z]([-.\w]*[0-9a-z])*@(([0-9a-z])+([-\w]*[0-9a-z])*\.)+[a-z]{2,6})$/i;
      if (!regexp.test(Email.value))
      {
         alert("Please enter your email address");
         Email.focus();
         return false;
      }
      if (Email.value == "")
      {
         alert("Please enter your email address");
         Email.focus();
         return false;
      }
   }
   var Parent_name = document.getElementById('Parent_name');
   if (!(Parent_name.disabled || Parent_name.style.display === 'none' || Parent_name.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f]*$/;
      if (!regexp.test(Parent_name.value))
      {
         alert("Please enter your parent or guardian's name");
         Parent_name.focus();
         return false;
      }
      if (Parent_name.value == "")
      {
         alert("Please enter your parent or guardian's name");
         Parent_name.focus();
         return false;
      }
   }
   var Parent_contact_no = document.getElementById('Parent_contact_no');
   if (!(Parent_contact_no.disabled || Parent_contact_no.style.display === 'none' || Parent_contact_no.style.visibility === 'hidden'))
   {
      regexp = /^[-+]?\d*\.?\d*$/;
      if (!regexp.test(Parent_contact_no.value))
      {
         alert("ex.0991-512-4952");
         Parent_contact_no.focus();
         return false;
      }
      if (Parent_contact_no.value == "")
      {
         alert("ex.0991-512-4952");
         Parent_contact_no.focus();
         return false;
      }
      if (Parent_contact_no.value.length > 11)
      {
         alert("ex.0991-512-4952");
         Parent_contact_no.focus();
         return false;
      }
   }
   var RadioButton4 = document.getElementsByName('Preferred Schedule');
   if (!(RadioButton4[0].disabled ||
         RadioButton4[0].style.display === 'none' ||
         RadioButton4[0].style.visibility === 'hidden'))
   {
      var selected = false;
      for (i=0;i<RadioButton4.length;i++)
      {
         if (RadioButton4[i].checked)
            selected = true;
      }
      if (!selected)
      {
         alert("Please select your preferred schedule");
         return false;
      }
   }
   var FileUpload1 = document.getElementById('FileUpload1-file');
   var FileUpload2 = document.getElementById('FileUpload2-file');
   if (FileUpload2.value == "")
   {
      alert("Please sign the Terms and Conditions first");
      return false;
   }
   var FileUpload3 = document.getElementById('FileUpload3-file');
   var FileUpload4 = document.getElementById('FileUpload4-file');
   var Checkbox1 = document.getElementById('Checkbox1');
   if (!(Checkbox1.disabled ||
         Checkbox1.style.display === 'none' ||
         Checkbox1.style.visibility === 'hidden'))
   {
      if (Checkbox1.checked != true)
      {
         alert("Please read the terms and conditions");
         return false;
      }
   }
   return true;
}
</script>
<script>
function submitApplication_Form()
{
   var regexp;
   var name = document.getElementById('name');
   if (!(name.disabled || name.style.display === 'none' || name.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f]*$/;
      if (!regexp.test(name.value))
      {
         alert("Please enter only letter and whitespace characters in the \"Name\" field.");
         name.focus();
         return false;
      }
      if (name.value == "")
      {
         alert("Please enter a value for the \"Name\" field.");
         name.focus();
         return false;
      }
   }
   var School = document.getElementById('School');
   if (!(School.disabled || School.style.display === 'none' || School.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f]*$/;
      if (!regexp.test(School.value))
      {
         alert("Please enter your school name");
         School.focus();
         return false;
      }
      if (School.value == "")
      {
         alert("Please enter your school name");
         School.focus();
         return false;
      }
   }
   var Strang_Graduation_year = document.getElementById('Strang_Graduation_year');
   if (!(Strang_Graduation_year.disabled || Strang_Graduation_year.style.display === 'none' || Strang_Graduation_year.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f0-9-]*$/;
      if (!regexp.test(Strang_Graduation_year.value))
      {
         alert("Please enter your strand and graduation year");
         Strang_Graduation_year.focus();
         return false;
      }
      if (Strang_Graduation_year.value == "")
      {
         alert("Please enter your strand and graduation year");
         Strang_Graduation_year.focus();
         return false;
      }
   }
   var contact = document.getElementById('contact');
   if (!(contact.disabled || contact.style.display === 'none' || contact.style.visibility === 'hidden'))
   {
      regexp = /^[-+]?\d*\.?\d*$/;
      if (!regexp.test(contact.value))
      {
         alert("Please enter your mobile no.");
         contact.focus();
         return false;
      }
      if (contact.value == "")
      {
         alert("Please enter your mobile no.");
         contact.focus();
         return false;
      }
      if (contact.value.length > 11)
      {
         alert("Please enter your mobile no.");
         contact.focus();
         return false;
      }
   }
   var Email = document.getElementById('Email');
   if (!(Email.disabled || Email.style.display === 'none' || Email.style.visibility === 'hidden'))
   {
      regexp = /^([0-9a-z]([-.\w]*[0-9a-z])*@(([0-9a-z])+([-\w]*[0-9a-z])*\.)+[a-z]{2,6})$/i;
      if (!regexp.test(Email.value))
      {
         alert("Please enter your email address");
         Email.focus();
         return false;
      }
      if (Email.value == "")
      {
         alert("Please enter your email address");
         Email.focus();
         return false;
      }
   }
   var Parent_name = document.getElementById('Parent_name');
   if (!(Parent_name.disabled || Parent_name.style.display === 'none' || Parent_name.style.visibility === 'hidden'))
   {
      regexp = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýþÿ \t\r\n\f]*$/;
      if (!regexp.test(Parent_name.value))
      {
         alert("Please enter your parent or guardian's name");
         Parent_name.focus();
         return false;
      }
      if (Parent_name.value == "")
      {
         alert("Please enter your parent or guardian's name");
         Parent_name.focus();
         return false;
      }
   }
   var Parent_contact_no = document.getElementById('Parent_contact_no');
   if (!(Parent_contact_no.disabled || Parent_contact_no.style.display === 'none' || Parent_contact_no.style.visibility === 'hidden'))
   {
      regexp = /^[-+]?\d*\.?\d*$/;
      if (!regexp.test(Parent_contact_no.value))
      {
         alert("ex.0991-512-4952");
         Parent_contact_no.focus();
         return false;
      }
      if (Parent_contact_no.value == "")
      {
         alert("ex.0991-512-4952");
         Parent_contact_no.focus();
         return false;
      }
      if (Parent_contact_no.value.length > 11)
      {
         alert("ex.0991-512-4952");
         Parent_contact_no.focus();
         return false;
      }
   }
   var RadioButton4 = document.getElementsByName('Preferred Schedule');
   if (!(RadioButton4[0].disabled ||
         RadioButton4[0].style.display === 'none' ||
         RadioButton4[0].style.visibility === 'hidden'))
   {
      var selected = false;
      for (i=0;i<RadioButton4.length;i++)
      {
         if (RadioButton4[i].checked)
            selected = true;
      }
      if (!selected)
      {
         alert("Please select your preferred schedule");
         return false;
      }
   }
   var FileUpload1 = document.getElementById('FileUpload1-file');
   var FileUpload2 = document.getElementById('FileUpload2-file');
   if (FileUpload2.value == "")
   {
      alert("Please sign the Terms and Conditions first");
      return false;
   }
   var FileUpload3 = document.getElementById('FileUpload3-file');
   var FileUpload4 = document.getElementById('FileUpload4-file');
   var Checkbox1 = document.getElementById('Checkbox1');
   if (!(Checkbox1.disabled ||
         Checkbox1.style.display === 'none' ||
         Checkbox1.style.visibility === 'hidden'))
   {
      if (Checkbox1.checked != true)
      {
         alert("Please read the terms and conditions");
         return false;
      }
   }
   return true;
}
</script>
<script>
$(document).ready(function()
{
   $('#wb_Background').parallax();
   $("#FileUpload1 :file").on('change', function()
   {
      var input = $(this).parents('.input-group').find(':text');
      input.val($(this).val());
   });
   $("#FileUpload2 :file").on('change', function()
   {
      var input = $(this).parents('.input-group').find(':text');
      input.val($(this).val());
   });
   $("#FileUpload3 :file").on('change', function()
   {
      var input = $(this).parents('.input-group').find(':text');
      input.val($(this).val());
   });
   $("#FileUpload4 :file").on('change', function()
   {
      var input = $(this).parents('.input-group').find(':text');
      input.val($(this).val());
   });
});
</script>
</head>
<body>
<a href="https://www.wysiwygwebbuilder.com" target="_blank"><img src="images/builtwithwwb20.png" alt="WYSIWYG Web Builder" style="position:absolute;left:143px;top:763px;margin: 0;border-width:0;z-index:250" width="16" height="16"></a>
<div id="wb_Background" style="position:absolute;left:2px;top:40px;width:1525px;height:1651px;z-index:67;">
<form name="Background" method="post" action="" enctype="multipart/form-data" id="Background" onsubmit="return submitBackground()">
<div id="wb_Header" style="position:absolute;left:370px;top:46px;width:898px;height:122px;z-index:31;">
<form name="Header" method="post" action="" enctype="multipart/form-data" id="Header">
<div id="wb_Text1" style="position:absolute;left:310px;top:73px;width:243px;height:18px;text-align:center;z-index:0;">
<span style="color:#FFFFFF;font-family:Arial;font-size:16px;">Application form</span></div>
</form>
</div>
<div id="wb_Heading1" style="position:absolute;left:504px;top:34px;width:630px;height:85px;z-index:32;">
<h1 id="Heading1"><br>BRAINS UPCAT Review Scholarship</h1></div>
<div id="wb_Form_Application" style="position:absolute;left:370px;top:168px;width:898px;height:1440px;z-index:33;">
<form name="Application_Form" method="post" action="<?php echo basename(__FILE__); ?>" enctype="multipart/form-data" id="Form_Application" onsubmit="return submitApplication_Form()">
<input type="hidden" name="formid" value="form_application">
<input type="text" id="name" style="position:absolute;left:40px;top:108px;width:406px;height:18px;z-index:1;" name="Name" value="" spellcheck="false" placeholder="Name">
<input type="text" id="School" style="position:absolute;left:40px;top:164px;width:406px;height:18px;z-index:2;" name="School" value="" spellcheck="false" placeholder="Enter your School name">
<input type="text" id="Strang_Graduation_year" style="position:absolute;left:40px;top:220px;width:406px;height:18px;z-index:3;" name="Strand and graduation year" value="" spellcheck="false" placeholder="Strand and Graduation year">
<input type="tel" id="contact" style="position:absolute;left:40px;top:272px;width:406px;height:18px;z-index:4;" name="Contact.no" value="" maxlength="11" spellcheck="false" placeholder="Contact Phone">
<input type="email" id="Email" style="position:absolute;left:509px;top:108px;width:341px;height:18px;z-index:5;" name="email" value="" spellcheck="false" placeholder="Enter your email address">
<input type="text" id="Parent_name" style="position:absolute;left:509px;top:173px;width:341px;height:18px;z-index:6;" name="Parent or guardian name" value="" spellcheck="false" placeholder="Parent or Guardian&apos;s name">
<input type="tel" id="Parent_contact_no" style="position:absolute;left:509px;top:232px;width:341px;height:18px;z-index:7;" name="Parent or Guardian's contact no." value="" maxlength="11" spellcheck="false" placeholder="Parent or Guardian&apos;s contact no.">
<label for="RadioButton4" id="Label16" style="position:absolute;left:55px;top:428px;width:446px;height:18px;line-height:18px;z-index:8;">Saturdays and Sundays, March 15 - July 19, 2026, 8AM-12NN</label>
<div id="wb_RadioButton4" style="position:absolute;left:25px;top:431px;width:20px;height:20px;z-index:9;">
<input type="radio" id="RadioButton4" name="Preferred Schedule" value="Morning" style="position:absolute;left:0;top:0;"><label for="RadioButton4"></label></div>
<label for="RadioButton5" id="Label17" style="position:absolute;left:55px;top:484px;width:446px;height:18px;line-height:18px;z-index:10;">Saturdays and Sundays, March 15 - July 19, 2026, 1 - 5 PM</label>
<div id="wb_RadioButton5" style="position:absolute;left:25px;top:487px;width:20px;height:20px;z-index:11;">
<input type="radio" id="RadioButton5" name="Preferred Schedule" value="Afternoon" style="position:absolute;left:0;top:0;"><label for="RadioButton5"></label></div>
<hr id="HorizontalLine1" style="position:absolute;left:25px;top:67px;width:848px;z-index:12;">
<div id="wb_Text2" style="position:absolute;left:25px;top:37px;width:372px;height:21px;z-index:13;">
<span style="color:#004A23;font-family:Arial;font-size:19px;"><strong>Personal Information</strong></span></div>
<div id="wb_Text3" style="position:absolute;left:25px;top:368px;width:249px;height:21px;z-index:14;">
<span style="color:#004A23;font-family:Arial;font-size:19px;"><strong>Preferred Schedule</strong></span></div>
<hr id="HorizontalLine2" style="position:absolute;left:25px;top:402px;width:852px;z-index:15;">
<div id="wb_Text4" style="position:absolute;left:25px;top:572px;width:244px;height:21px;z-index:16;">
<span style="color:#004A23;font-family:Arial;font-size:19px;"><strong>Uploads</strong></span></div>
<hr id="HorizontalLine3" style="position:absolute;left:25px;top:603px;width:852px;z-index:17;">
<div id="FileUpload1" class="input-group" style="position:absolute;left:25px;top:648px;width:848px;height:28px;z-index:18;">
<input class="form-control" type="text" readonly="" id="FileUpload1-input" placeholder="Scanned copy of Report Card">
<label class="input-group-btn">
<input type="file" name="Scanned copt of Report Card" id="FileUpload1-file" style="display:none;"><span class="btn">Select file</span>
</label>
</div>
<div id="FileUpload2" class="input-group" style="position:absolute;left:25px;top:705px;width:848px;height:28px;z-index:19;">
<input class="form-control" type="text" readonly="" id="FileUpload2-input" placeholder="Signed Terms and Conditions*">
<label class="input-group-btn">
<input type="file" name="Signed Terms and Conditions" id="FileUpload2-file" style="display:none;"><span class="btn">Select file</span>
</label>
</div>
<div id="FileUpload3" class="input-group" style="position:absolute;left:25px;top:760px;width:848px;height:28px;z-index:20;">
<input class="form-control" type="text" readonly="" id="FileUpload3-input" placeholder="Scan of School ID">
<label class="input-group-btn">
<input type="file" name="Scan of SChool ID" id="FileUpload3-file" style="display:none;"><span class="btn">Select file</span>
</label>
</div>
<div id="FileUpload4" class="input-group" style="position:absolute;left:25px;top:821px;width:848px;height:28px;z-index:21;">
<input class="form-control" type="text" readonly="" id="FileUpload4-input" placeholder="Handwritten Letter of Application">
<label class="input-group-btn">
<input type="file" name="Handwritten Letter of Application" id="FileUpload4-file" style="display:none;"><span class="btn">Select file</span>
</label>
</div>
<label for="TextArea1" id="Label4" style="position:absolute;left:25px;top:879px;width:289px;height:26px;line-height:26px;z-index:22;">Special Request</label>
<textarea name="Special Request" id="TextArea1" style="position:absolute;left:120px;top:921px;width:653px;height:84px;z-index:23;" rows="3" cols="63" spellcheck="false" placeholder="Enter your request here"></textarea>
<div id="wb_Heading2" style="position:absolute;left:223px;top:1044px;width:576px;height:31px;z-index:24;">
<h1 id="Heading2"><a href="https://drive.google.com/file/d/1KDnni2os6YnV-K8r_0HEFBJ-i9SI03fo/view" target="_blank">*Download Terms and Conditions of the Scholarship</a></h1></div>
<div id="wb_Checkbox1" style="position:absolute;left:191px;top:1106px;width:20px;height:20px;z-index:25;">
<input type="checkbox" id="Checkbox1" name="Terms and Conditions" value="accepted" style="position:absolute;left:0;top:0;"><label for="Checkbox1"></label></div>
<div id="wb_Text5" style="position:absolute;left:223px;top:1098px;width:512px;height:36px;text-align:justify;z-index:26;">
<span style="color:#000000;font-family:Arial;font-size:16px;">I have read the Terms and conditions of the scholarship and agree to abide by them as evidenced by the uploaded signed undertaking.</span></div>
<div id="wb_Text6" style="position:absolute;left:322px;top:1162px;width:295px;height:15px;z-index:27;">
<span style="color:#000000;font-family:Arial;font-size:13px;">Copy the letters onto the blank provided:</span></div>
<div id="wb_Captcha1" style="position:absolute;left:255px;top:1202px;width:372px;height:38px;z-index:28;">
<img src="captcha1.php" alt="Click for new image" title="Click for new image" style="cursor:pointer;float:left;width:100px;height:38px;" onclick="this.src='captcha1.php?'+Math.random()">
<span><input type="text" id="Captcha1" style="margin-top:10px;width:calc(100% - 10px);height:28px;" name="captcha" value="" spellcheck="false" placeholder="Captcha"></span></div>
<input type="submit" id="Button1" name="" value="Submit" style="position:absolute;left:237px;top:1288px;width:416px;height:41px;z-index:29;">
<input type="reset" id="Button2" name="Reset" value="Reset" style="position:absolute;left:237px;top:1358px;width:416px;height:41px;z-index:30;">
</form>
</div>
</form>
</div>
<div id="wb_LayoutGrid1">
<div id="LayoutGrid1">
<div class="row">
<div class="col-1">
<div id="wb_ResponsiveMenu1" style="display:inline-block;width:1194px;height:47px;z-index:34;">
<label class="toggle" for="ResponsiveMenu1-submenu" id="ResponsiveMenu1-title">Menu<span id="ResponsiveMenu1-icon"><span>&nbsp;</span><span>&nbsp;</span><span>&nbsp;</span></span></label>
<input type="checkbox" id="ResponsiveMenu1-submenu">
<ul class="ResponsiveMenu1" id="ResponsiveMenu1" role="menu">
<li role="menuitem"><a href="./index.html" class="nav-link">Home</a></li>
<li role="menuitem"><a href="./about.html" class="nav-link">About&nbsp;Us</a></li>
<li role="menuitem"><a href="./VisionandMission.html" class="nav-link">Our&nbsp;Vision&nbsp;and&nbsp;Mission</a></li>
<li role="menuitem"><a href="./whybrains.html" class="nav-link">Why&nbsp;Brains?</a></li>
<li role="menuitem"><a href="./Programdetails.html" class="nav-link">Program&nbsp;Details</a></li>
<li role="menuitem"><a href="./Scholarshipdetails.html" class="nav-link">Scholarship&nbsp;Details</a></li>
<li role="menuitem"><a href="./TermsandConditions.html" class="nav-link">Terms&nbsp;and&nbsp;Conditions</a></li>
<li role="menuitem"><a href="./How-to-Apply.html" class="nav-link">How&nbsp;to&nbsp;Apply</a></li>
<li role="menuitem"><a href="./Contact-Us.html" class="nav-link">Contact&nbsp;Us</a></li>
</ul>

</div>
</div>
</div>
</div>
</div>
</body>
</html>