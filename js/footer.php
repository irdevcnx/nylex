<?php include 'ini.inc.php';?>


<style>

	.footer-container{
		width:80%;
		text-align: center;
		text-transform: uppercase;
		font-family: "Roboto";
		overflow:hidden;
		background-color: #f7f5f5;
		padding-top: 100px;
		padding-bottom: 100px;
		margin-right:auto;
		margin-left:auto;
	}
	
	.footer-content{
		float: left;
		width:25%;
		text-align: left;
	}

	.footer-title{
		font-size: 17px;
		font-weight: bold;
	}
	
	.footer-title ul{
		list-style-type: none;
	}
	
	.footer-title li a{
		text-decoration: none;
	}
	
	.footer-sub{
		font-size: 13px;
		font-weight: normal;
    	width: 310px;
	}
	
	.footer-sub ul{
		list-style-type: none;

	}
	
	.footer-sub ul li{
		padding-top: 15px;
	}
	
	.footer-sub li a{
		text-decoration: none;
	}
	
	.footer-division1, .footer-division2, .footer-division3{
		border-left: 1px solid;
		height:210px;
	}
	
	.line-division ul{
		list-style-type: none;
	}
	
	.line-division img{
		width:10%;
		height:5px;
	}
	
	.email-case a{
		text-transform: lowercase;
	}
	
	/* MOBILE RESPONSIVE */
	
	@media screen and (max-width: 1024px) {
	
		.footer-content{
			width: 50%;
		}
		
		
		.footer-division1, .footer-division2, .footer-division3{
			height:auto;
		}
		
		.footer-division2{
			border: none;
		}
		
		.footer-division2, .footer-division3{
			margin-top: 90px;
		}
		
	}
	
	@media screen and (max-width: 600px){
		
		.footer-content{
			width:100%;
		}
	
		.footer-division1, .footer-division2, .footer-division3{
			border-top: 1px solid;
			border-left: none;
			margin-top: 20px;
			padding-top: 20px;
		}
	}

</style>

<div id="menubottom" style="width:100%; background:#f7f5f5;" >
	<div class="footer-container"> 
		<div class="footer-content">
			<div class="footer-title">
				<ul>
					<li><a>About Us</a></li>
				</ul>
			</div>
			<div class="line-division">
				<ul>
					<li><img src="images/line_division.png"></li>
				</ul>
			</div>
			<div class="footer-sub">
				<ul>
					<li> <a href="<?=$co_link?>corporate_profile.php">Corporate profile</a> </li>
					<li> <a href="<?=$co_link?>corporate_structure.php">Corporate Structure</a> </li>
					<li> <a href="<?=$co_link?>bod.php">Board of Directors</a> </li>
					<li> <a href="<?=$co_link?>business_division.php">Business Divisions</a> </li>
				</ul>
			</div>
		</div>
		
		<div class="footer-content footer-division1">
			<div class="footer-title">
				<ul>
					<li><a href="<?=$co_link?>corporate_governance.php">Corporate Governence</a></li>
				</ul>
			</div>
			<div class="line-division">
				<ul>
					<li><img src="images/line_division.png"></li>
				</ul>
			</div>
			<div class="footer-sub">
				<ul>
					<li> <a href="<?=$co_link?>board_charter.php">Board Charter</a> </li>
					<li> <a href="<?=$co_link?>term_of_references.php">Terms of References</a> </li>
					<li> <a href="<?=$co_link?>docs/agm/minutes2017.pdf" target="_blank">Minutes of AGM</a> </li>
					<li> <a href="<?=$co_link?>docs/agm/keymatters2017.pdf" target="_blank">Key Matters</a> </li>
				</ul>
			</div>
		</div>
		
		<div class="footer-content footer-division2">
			<div class="footer-title">
				<ul>
					<li><a href="<?=$ir_link?>index.php">Investor Relations</a></li>
				</ul>
			</div>
			<div class="line-division">
				<ul>
					<li><img src="images/line_division.png"></li>
				</ul>
			</div>
			<div class="footer-sub">
				<ul>
					<li> <a href="<?=$ir_link?>interactive.php">Stock Information</a> </li>
					<li> <a href="<?=$ir_link?>announcement.php">Announcements</a> </li>
					<li> <a href="<?=$ir_link?>annual_report.php">Annual Reports</a> </li>
					<li> <a href="<?=$ir_link?>quarterly_report.php">Quarterly Reports</a></li>
				</ul>
			</div>
		</div>
		
		<div class="footer-content footer-division3">
			<div class="footer-title">
				<ul>
					<li><a href="<?=$co_link?>contact_us.php">Contact Us</a></li>
				</ul>
			</div>
			<div class="line-division">
				<ul>
					<li><img src="images/line_division.png"></li>
				</ul>
			</div>
			<div class="footer-sub">
				<ul>
					<li style="padding-top: 10px;">Lot 16, Persiaran Selangor, <br/>Section 15, 40200 Shah Alam,</br>Selangor Darul Ehsan, </br>Malaysia</li>
					<li> tel : (603) 5519 1706 </li>
					<li> fax : (603) 5510 8291 </li>
					<div class="email-case">
						<li> email : <a href="mailto:corp@nylex.com" style="color: blue">corp@nylex.com </a></li>
					</div>
				</ul>
			</div>
		</div>
	</div>
</div>