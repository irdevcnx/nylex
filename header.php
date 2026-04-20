<?php include_once 'ini.inc.php';?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Nylex</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<link rel="icon" href="<?= $co_link?>images/icon/nylexFAVICON.png" type="image/png"/>
<link href='css/style.css' rel='stylesheet' type='text/css'>
<link href='css/menu.css' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/bootstrap.css">
<link rel="stylesheet" href="css/styleHover.css" type="text/css" media="screen"/>
<link rel="stylesheet" href="css/font-awesome/css/font-awesome.min.css">
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>


		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-113142623-5"></script>
		<script>
		  window.dataLayer = window.dataLayer || [];
		  function gtag(){dataLayer.push(arguments);}
		  gtag('js', new Date());
		
		  gtag('config', 'UA-113142623-5');
		</script>



	
<script>
var sourceSwap = function () {
    var $this = $(this);
    var newSource = $this.data('alt-src');
    $this.data('alt-src', $this.attr('src'));
    $this.attr('src', newSource);
}

$(function() {
    $('img[data-alt-src]').each(function() { 
        new Image().src = $(this).data('alt-src'); 
    }).hover(sourceSwap, sourceSwap); 
});


$(function() {

	$("#menu2").hide();
	$('.logo').hide();
	$(window).on('resize',function(){
		if($(window).width()<='1280'){
			$('.menuHide').show();
			$("#menu2").hide();
			$('#header').css( "height", "90px" );
			
		}else if(!$(window).width()<='1280'){
			$('.menuHide').show();
			$("#menu2").hide();
			$('#header').css( "height", "90px" );
		}

		if ($(window).width()<='1100'){
			$('.menuHide').hide();
			$('.logo').show();
			$('#header').css( "height", "59px" );

		}else if(!$(window).width()<='1100'){
			$('.logo').hide();
		}
		if ($(window).width()>='1510'){
			$('#slider1_container').width('79%');

		}else if($(window).width() < '1510'){
			$('#slider1_container').width('100%');
		}


	});
	$(window).on('load',function(){
		if($(window).width()<='1280'){
			$('.menuHide').show();
			$("#menu2").hide();
			$('#header').css( "height", "90px" );
			
		}else if(!$(window).width()<='1280'){
			$('.menuHide').show();
			$("#menu2").hide();
			$('#header').css( "height", "90px" );
		}

		if ($(window).width()<='1100'){
			$('.menuHide').hide();
			$('.logo').show();
			$('#header').css( "height", "59px" );

		}else if(!$(window).width()<='1100'){
			$('.logo').hide();
		}

		if ($(window).width()>='1510'){
			$('#slider1_container').width('79%');
		}else if($(window).width() < '1510'){
			$('#slider1_container').width('100%');
		}
	});


	$('.menu-link').click(function() {
		$("#menu2").slideToggle();
    });
	$('.has-submenu1').click(function() {
		$(".sub-menu1").slideToggle();
    });
	$('.has-submenu2').click(function() {
		$(".submenu_common").hide();
		$(".sub-menu2").slideToggle();
    });
	$('.has-submenu3').click(function() {
		$(".submenu_common").hide();
		$(".sub-menu3").slideToggle();
    });
	$('.has-submenu4').click(function() {
		$(".submenu_common").hide();
		$(".sub-menu4").slideToggle();
    });
	$('.has-submenu5').click(function() {
		$(".sub-menu5").slideToggle();
    });
	$('.has-submenu6').click(function() {
		$(".sub-menu3").slideToggle();
		$(".sub-menu6").slideToggle();
   });
	$('.has-submenu7').click(function() {
		$(".sub-menu7").slideToggle();
   });
	$('.has-submenu8').click(function() {
		$(".sub-menu8").slideToggle();
    });
	$('.has-submenu9').click(function() {
		$(".sub-menu9").slideToggle();
    });
	$('.has-submenu10').click(function() {
		$(".sub-menu4").slideToggle();
		$(".sub-menu10").slideToggle();
    });
	$('.has-submenu11').click(function() {
		$(".sub-menu4").slideToggle();
		$(".sub-menu11").slideToggle();
    });
	$('.has-submenu12').click(function() {
		$(".sub-menu4").slideToggle();
		$(".sub-menu12").slideToggle();
    });
	$('.has-submenu13').click(function() {
		$(".sub-menu4").slideToggle();
		$(".sub-menu13").slideToggle();
    });
	
});
</script>
<style>

@media only screen and (max-width: 1024px) {

#menubottom{display:none;}

}

.changeinmobile{

	margin-top: -15px;

}

@media screen and (max-width: 1100px) {

.changeinmobile{

	margin-top: 0px;
    width: 246px;
    padding-left:10px;

}


}
</style>

<style>
@media screen and (max-width: 600px) {
  .menuHide{display:none;}
  
  
  
 @media  (max-width: 1230px){
 .huhuhuhuhu{
	width:100% !important; 
 }
 
 }
 @media  (min-width: 1400px){
 #helllo{
 margin-left:55% !important;
 }
}

a:hover, a:focus {
    color: white;
    text-decoration: underline;
}


@media print {
  a[href]:after {
    content: none !important;
  }
}
</style>






</head>
<body>
<div id="header" style="border-bottom: 4px solid #f15a24;">

<!-- menu web view -->
<table style="width:100%;" class="normalMenu" >
	<tr>
		<td style="width:1%;">
		  
		</td>
		<td style="width:50%;" class="huhuhuhuhu">
		
		<div style="width:100%; text-align: right; ">
			<p class="menuHide" style=" padding-top:6px; font-size :11px !important; padding-right: 12px;">&nbsp;</p>
		</div>	
			<div style="width: 20%"><a href="<?=$co_link?>index.php"><img src="images/nylex-new-logo.png" class="changeinmobile" style="max-width:330px;"></a></div>
			<div style="width: 80%; margin-top: -50px;float: right; text-align: right; ">
			<nav id="menu" class="menu">
				<ul>
				
			
		        	<li class="has-submenu"><a href="<?=$co_link?>index.php" class="menucolor">HOME</a></li>
		        	<li class="has-submenu"><a href="#" class="menucolor">ABOUT US</a>
		        				<ul class="sub-menu" style="z-index: 99999;">
			        			 	<li><a href="<?=$co_link?>corporate_profile.php">Corporate Profile</a></li>
			        			 	<li><a href="<?=$co_link?>corporate_structure.php">Corporate Structure</a></li>
			        			 	<li><a href="<?=$co_link?>bod.php">Board of Directors</a></li>
									<!-- <li class="has-submenu"><a href="<?=$co_link?>business_division.php">Business Divisions</a>
										<ul class="flyout">
										<li><a href="<?=$co_link?>polymer_division.php">Polymer Division</a></li>
										<li><a href="<?=$co_link?>industrial_chemical_division.php">Industrial Chemical Division</a></li>
										<li><a href="<?=$co_link?>logistic.php">Logistics Division</a></li>
										</ul>
									</li> -->
		        			 	</ul></li>
		        			
		        	<li class="has-submenu"><a href="<?=$co_link?>corporate_governance.php" class="menucolor">CORPORATE GOVERNANCE</a>
		        				<!-- <ul class="sub-menu" style="z-index: 99999;">
		        					<li><a href="<?=$co_link?>board_charter.php">Board Charter</a></li>
			        			 	<li><a href="<?=$co_link?>term_of_references.php">Terms Of References</a></li>
			        			 	<li class="has-submenu"><a href="#">AGM</a>
			        			 	<ul class="sub-menu" style="z-index: 99999;">
				        			 	<li><a href="<?=$co_link?>docs/agm/minutes2017.pdf" target="_blank">Minutes of AGM</a></li>
				        			 	<li><a href="<?=$co_link?>docs/agm/keymatters2017.pdf" target="_blank"> AGM Key Matters</a></li>
				        			 </ul></li>
		        			 	</ul> -->
		        			 	</li>
	 				<li class="has-submenu"><a href="<?=$ir_link?>index.php" class="menucolor">INVESTOR RELATIONS</a>
		        			 	<ul class="sub-menu" style="z-index: 99999;">
		        			 <!-- 	<li><a href="<?=$ir_link?>index.php">IR Home</a></li> -->
		        			 	<li class="has-submenu"><a href="#" style="disabled:link">Financial Information</a>
		        			 	<ul class="sub-menu" style="z-index: 99999;">
				        			 	<li><a href="<?=$ir_link?>financial_highlight.php">Financial Highlights</a></li>
				        			 	<li><a href="<?=$ir_link?>quarterly_financial.php"> Latest Quarterly Financials</a></li>
				        			 	<li><a href="<?=$ir_link?>annual_financial.php"> Latest Annual Financials</a></li>
				        		</ul>
		        			 	</li>
		        			 	<li class="has-submenu"><a href="#" style="disabled:link">Financial Report</a>
		        			 	<ul class="sub-menu" style="z-index: 99999;">
				        			 	<li><a href="<?=$ir_link?>quarterly_report.php"> Quarterly Reports</a></li>
				        			 	<li><a href="<?=$ir_link?>annual_report.php"> Annual Reports</a></li>
				        		</ul>
		        			 	</li>
		        			 	<li><a href="<?=$ir_link?>ir_calendar.php">Financial Calendar</a></li>
		        			 	<li class="sub-menu"><a href="#"> Stock Information</a>
		        			 	<ul class="sub-menu" style="z-index: 99999;">
				        			 	<li><a href="<?=$ir_link?>interactive.php" >Interactive Chart</a></li>
				        			 	<li><a href="<?=$ir_link?>historical_price.php" >Historical Prices</a></li>
				        			 	<!--<li><a href="<?=$ir_link?>calculator.php" > Investment calculator</a></li>-->
				        		</ul>
		        			 	
		        			 	</li>
		        			 	<li><a href="<?=$ir_link?>announcement.php">Announcements</a></li>
		        			 	<li class="sub-menu"><a href="#"> General Meeting</a>
		        			 	<ul class="sub-menu" style="z-index: 99999;">
				        			 	<li><a href="<?=$co_link?>agm.php">Annual General Meeting</a></li>
				        			 	<li><a href="<?=$co_link?>egm.php"> Extraordinary General Meeting</a></li>
				        		</ul>
		        			 	</li>
		        			 	</ul>
		        	</li>
		        	<li class="has-submenu"><a href="#" class="menucolor">CONTACT US</a>
		        				<ul class="sub-menu" style="z-index: 99999;">
			        			 	<li><a href="<?=$co_link?>contact_us.php">Contact Us</a></li>
			        			 	<li><a href="<?=$co_link?>whistle_form.php">Whistleblower Report Form</a></li>
		        			 	</ul></li>
		        	
		        		        			
		        </ul>
			</nav>
			</div>
		
		</td>
		<td style="width:5%;">
			<a class="menu-link" href="#"><i class="fa fa-align-justify"></i></a>
		</td>
	</tr>
</table>	
</div>
<!-- menu web view end-->

<!-- menu mobile view -->
<div id="menu2" >
	<nav id="primary_nav" role="full-horizontal" >
				<ul id="ulll">
				
		        	<li class="has-submenu1"><a href="<?=$co_link?>index.php">HOME</a></li>
		        	
		        	<li class="has-submenu2"><a href="#" >ABOUT US</a>
		        		<ul class="sub-menu2 submenu_common" style="display: none;">
		        			<li  class="has-submenu9"><a href="<?=$co_link?>corporate_profile.php"><font style="padding-left: 20px">CORPORATE PROFILE</font></a></li>
		        			<li  class="has-submenu9"><a href="<?=$co_link?>corporate_structure.php"><font style="padding-left: 20px">CORPORATE STRUCTURE</font></a></li>
		        			<li  class="has-submenu9"><a href="<?=$co_link?>bod.php"><font style="padding-left: 20px">BOARD OF DIRECTORS</font></a></li>
		        			<li  class="has-submenu9"><a href="<?=$co_link?>business_division.php"><font style="padding-left: 20px">BUSINESS DIVISIONS</font></a></li>
		        			</ul>
		        	</li>
		        
		        	<li class="has-submenu3"><a href="<?=$co_link?>corporate_governance.php" class="menucolor">CORPORATE GOVERNANCE</a>
		        	   	<!-- 	<ul class="sub-menu3 submenu_common" style="display: none;">
		        			<li  class="has-submenu5"> <a href="<?=$co_link?>board_charter.php"><font style="padding-left: 20px">BOARD CHARTER</font></a></li>
		        			<li  class="has-submenu5"> <a href="<?=$co_link?>term_of_references.php"><font style="padding-left: 20px">TERMS OF REFERENCES</font></a></li>
		        			 <li class="has-submenu6"><a href="#"><font style="padding-left: 20px">AGM</font></a>
		        			 	 <ul class="sub-menu6" style="display: none;">
		        			 	<li><a href="<?=$co_link?>/docs/agm/minutes2017.pdf" target="_blank"><font style="padding-left: 40px">  MINUTES OF AGM</font></a></li>
		        			 	<li><a href="<?=$co_link?>/docs/agm/keymatters2017.pdf" target="_blank"><font style="padding-left: 40px">  AGM KEY MATTERS</font></a></li>
		        			 	</ul> 
		        			 </li>
		        			
		        			 
		        			 
		        		</ul> -->
		     
		        	</li>
		        	
		        	<li class="has-submenu4"><a href="#" class="menucolor">INVESTOR RELATIONS</a>
		        		<ul class="sub-menu4 submenu_common" style="display: none;">
		        			 <li><a href="<?=$ir_link?>index.php"> <font style="padding-left: 20px">IR HOME</font></a></li>
		        			<li class="has-submenu10"><a style="cursor: pointer"> <font style="padding-left: 20px">FINANCIAL INFORMATION</font></a>
		        			<ul class="sub-menu10" style="display: none;">
		        			 	<li><a href="<?=$ir_link?>financial_highlight.php"> <font style="padding-left: 40px" >FINANCIAL HIGHLIGHTS</font></a></li>
		        			 	<li><a href="<?=$ir_link?>quarterly_financial.php"> <font style="padding-left: 40px" >LATEST QUARTERLY FINANCIALS</font></a></li>
		        			 	<li><a href="<?=$ir_link?>annual_financial.php"> <font style="padding-left: 40px" >LATEST ANNUAL FINANCIALS</font></a></</li>
		        			 	</ul> 
		        			</li>
		        			 <li class="has-submenu11"><a style="cursor: pointer"> <font style="padding-left: 20px">FINANCIAL REPORT</font></a>
		        			  <ul class="sub-menu11" style="display: none;">
		        			 	<li><a href="<?=$ir_link?>quarterly_report.php"> <font style="padding-left: 40px" >QUARTERLY REPORTS</font></a></li>
		        			 	<li><a href="<?=$ir_link?>annual_report.php"> <font style="padding-left: 40px" >ANNUAL REPORTS</font></a></li>
		        			 	</ul> 
		        			 </li>
		        			 <li><a href="<?=$ir_link?>ir_calendar.php"> <font style="padding-left: 20px">FINANCIAL CALENDAR</font></a></li>
		        			 <li class="has-submenu12"><a style="cursor: pointer"> <font style="padding-left: 20px">STOCK INFORMATION</font></a>
		        			 <ul class="sub-menu12" style="display: none;">
		        			 	<li><a href="<?=$ir_link?>interactive.php"> <font style="padding-left: 40px" >INTERACTIVE CHART</font></a></li>
		        			 	<li><a href="<?=$ir_link?>historical_price.php"> <font style="padding-left: 40px" >HISTORICAL PRICES</font></a></li>
		        			 	
		        			 	</ul> 
		        			 </li>
		        			 <li><a href="<?=$ir_link?>announcement.php"><font style="padding-left: 20px">ANNOUNCEMENTS</font></a></li>
		        			 <li><a href="<?=$co_link?>agm.php"><font style="padding-left: 20px">ANNUAL GENERAL MEETING</font></a></li>
		        			<!-- <li><a href="<?=$co_link?>docs/agm/Nylex_minutes2018.pdf" target="_blank"><font style="padding-left: 20px">  MINUTES OF AGM</font></a></li>
		        			 <li><a href="<?=$co_link?>docs/agm/Nylex_keymatters2018.pdf" target="_blank"><font style="padding-left: 20px">  AGM KEY MATTERS</font></a></li>
		        			  <li class="has-submenu13"><a> INFORMATION REQUEST</a>
		        				<ul class="sub-menu13" style="display: none;">
		        			 	<li><a href="<?=$ir_link?>email.php">  Email alerts</a></li>
		        			 	<li><a href="<?=$ir_link?>ir_contact.php">  Investor Relations officer contact</a></li>
		        			 	</ul> 
		        			 	</li> -->
		        		</ul>
		
		        	</li>
		        	<li class="has-submenu2"><a href="#" >CONTACT US</a>
		        		<ul class="sub-menu2 submenu_common" style="display: none;">
		        			<li  class="has-submenu9"><a href="<?=$co_link?>contact_us.php"><font style="padding-left: 20px">CONTACT US</font></a></li>
		        			<li  class="has-submenu9"><a href="<?=$co_link?>whistle_form.php"><font style="padding-left: 20px">WHISTLEBLOWER REPORT FORM</font></a></li>
		        			</ul>
		        	</li>
		        </ul>
			</nav>
			
		</div>
		
<!-- menu mobile view -->