<?php
        $captcha;
        if(isset($_POST['g-recaptcha-response'])){
          $captcha=$_POST['g-recaptcha-response'];
        }
        if(!$captcha){
          echo "<script type='text/javascript'>alert('Please check the the captcha form.');window.history.go(-1);</script>";
          exit;
        }
        $secretKey = "6LdRTe8ZAAAAANHbOoAGL_G1_IR6HxkASaDu0IdG";
        $ip = $_SERVER['REMOTE_ADDR'];
        // post request to server
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
        $response = file_get_contents($url);
        $responseKeys = json_decode($response,true);
        // should return JSON with success as true
        if($responseKeys["success"]) {
        	echo '<script type="text/javascript">alert("Your particulars have been sent successfully! Thank you");window.location = "whistle_form.php"</script>';
        } else {
        	echo "<script type='text/javascript'>alert('You are spammer !');window.history.go(-1);</script>";
        }
?>

<?
// 	Reporter information column
	$Rname = $_POST['Rname'];
	$Rdesignation = $_POST['Rdesignation'];
	$Rdepartment = $_POST['Rdepartment'];
	$RContactNumber = $_POST['RContactNumber'];
	$Remail = $_POST['Remail'];
	
	// 	Suspect information column
	$Sname = $_POST['Sname'];
	$Sdesignation = $_POST['Sdesignation'];
	$Sdepartment = $_POST['Sdepartment'];
	$SContactNumber = $_POST['SContactNumber'];
	$Semail = $_POST['Semail'];
	
	// 	Witness information column
	$Wname = $_POST['Wname'];
	$Wdesignation = $_POST['Wdesignation'];
	$Wdepartment = $_POST['Wdepartment'];
	$WContactNumber = $_POST['WContactNumber'];
	$Wemail = $_POST['Wemail'];
	
// 	complaint information column
	$q1 = $_POST['q1'];
	$q2 = $_POST['q2'];
	$q3 = $_POST['q3'];
	$q4 = $_POST['q4'];
	$q5 = $_POST['q5'];
	$q6 = $_POST['q6'];
	$q7 = $_POST['q7'];
	$q8 = $_POST['q8'];
	$date = $_POST['date'];
	
	
	
	
	$headers .= "Reply-To: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Return-Path: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "From: IRCNX <sender@ir.chartnexus.com>\r\n";
// 	$headers .= "Bcc:IRCNX <ahmad.kamelia@chartnexus.com>\r\n";
	
		
		$subject="NYLEX (MALAYSIA) BERHAD WHISTLE-BLOWER REPORT FORM";
		
		
		$emailBody="NYLEX (MALAYSIA) BERHAD WHISTLE-BLOWER REPORT FORM"."\n"."\n";
		// 		reporter details
		$emailBody.="REPORTER'S CONTACT INFORMATION"."\n"."\n";
		$emailBody.="NAME : ".$Rname ."\n"."\n";
		$emailBody.="DESIGNATION : ".$Rdesignation."\n"."\n";
		$emailBody.="DEPARTMENT/AGENCY : ".$Rdepartment."\n"."\n";
		$emailBody.="CONTACT NUMBER : ".$RContactNumber."\n"."\n";
		$emailBody.="EMAIL ADDRESS: ".$Remail."\n"."\n";
		$emailBody.="\n"."\n";
		
		
		// 		suspect details
		$emailBody.="SUSPECT'S CONTACT INFORMATION"."\n"."\n";
		$emailBody.="NAME : ".$Sname ."\n"."\n";
		$emailBody.="DESIGNATION : ".$Sdesignation."\n"."\n";
		$emailBody.="DEPARTMENT/AGENCY : ".$Sdepartment."\n"."\n";
		$emailBody.="CONTACT NUMBER : ".$SContactNumber."\n"."\n";
		$emailBody.="EMAIL ADDRESS : ".$Semail."\n"."\n";
		$emailBody.="\n"."\n";
		
		
		// 		Witness details
		$emailBody.="WITNESS'S CONTACT INFORMATION"."\n"."\n";
		$emailBody.="NAME : ".$Wname ."\n"."\n";
		$emailBody.="DESIGNATION : ".$Wdesignation."\n"."\n";
		$emailBody.="DEPARTMENT/AGENCY : ".$Wdepartment."\n"."\n";
		$emailBody.="CONTACT NUMBER : ".$WContactNumber."\n"."\n";
		$emailBody.="EMAIL ADDRESS : ".$Wemail."\n"."\n";
		$emailBody.="\n"."\n";
		
		
		
		// 		Complaint details
		$emailBody.="COMPLAINT INFORMATION"."\n"."\n";
		$emailBody.="What misconduct / improper activity occurred? : ".$q1 ."\n"."\n";
		$emailBody.="Who committed the misconduct / improper activity? : ".$q2."\n"."\n";
		$emailBody.="When did it happen and when did you notice it? : ".$q3."\n"."\n";
		$emailBody.="Where did it happen? : ".$q4."\n"."\n";
		$emailBody.="Is there any evidence that you could provide us? : ".$q5."\n"."\n";
		$emailBody.="Are there any other parties involved other than the suspect stated above? : ".$q6."\n"."\n";
		$emailBody.="Do you have any other details or information which would assist us in the investigation? : ".$q7."\n"."\n";
		$emailBody.="Any other comments? : ".$q8."\n"."\n";
		$emailBody.="Date : ".$date."\n"."\n";
		$emailBody.="\n"."\n";
// 		$to="mizakamelia@gmail.com,ahmad.kamelia@chartnexus.com,";
// 		$to="mizakamelia@gmail.com,ahmad.kamelia@chartnexus.com,ho.weixun@chartnexus.com,weixun0520@gmail.com,choo.se.eng@gmail.com";
		$to="cio.integrity@nylex.com,edmondcheah@gmail.com,choo-se-eng@ancom.com.my";
		$sent = cnxsendmail($to, $subject, $emailBody, $headers);
		
		
		function cnxsendmail($receiverMail, $subject, $content, $isHtmlMail){
		    
		    $url = "http://cnmail.chartnexus.com:9192/util/emailv2.php?apikey=12345678abc&to=".urlencode($receiverMail)."&subject=".urlencode($subject)."&message=".urlencode($content)."&html_email=".urlencode($isHtmlMail);
		    $contents = file_get_contents($url);
		    return $contents;
		    
		}
?>