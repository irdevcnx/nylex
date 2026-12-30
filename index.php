<?php include 'header.php';?>

<style>
/* for img wit center text */
/* Container holding the image and the text */
.textimage {
    position: relative;
    text-align: center;
    color: white;
    font-size:21px;
	font-weight:bold;
}

/* Bottom left text */
.bottom-left {
    position: absolute;
    bottom: 8px;
    left: 16px;
}

/* Top left text */
.top-left {
    position: absolute;
    top: 8px;
    left: 16px;
}

/* Top right text */
.top-right {
    position: absolute;
    top: 8px;
    right: 16px;
}

/* Bottom right text */
.bottom-right {
    position: absolute;
    bottom: 8px;
    right: 16px;
}

/* Centered text */
.centered {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
.top-centered {
    position: absolute;
    bottom: 83%;
    left: 50%;
    transform: translate(-50%, -50%);
}


/* for div of 3 col */
.column {
    float: left;
    width: 33.33%;
    padding: 10px;
}

.row{
/* margin-top: 5%; */
padding-left:2%;
padding-bottom:2%;
padding-right:2%;
padding-top:unset;
}

.jionUs{
	height:312px;
}

/* Clear floats after the columns */
.row:after {
    content: "";
    display: table;
    clear: both;
}

/* Responsive layout - when the screen is less than 600px wide, make the three columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
    .column {
        width: 100%;
    }
}

.dotted{

	border-bottom: 1px dotted grey; 
	padding:10px;
	margin-top:12px;
	

}

/* for mobile view */

@media screen and (max-width: 1024px) {


.top-centered {
    position: absolute;
    bottom:40%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.bottom-left {
    position: absolute;
    bottom: 8px;
    left: 5px;
    font-size:16px;
}

}
</style>

<style>
@media screen and (max-width: 1169px) {

.column{


width:100%;


}


</style>



		<div id ="container">
				<div>
				<img src="images/Nylexbannerr1.png" width="100%">
				</div>
		</div>

<!--  first content start -->
		<div class="row" style="background: #f7f5f5" >
		  <div class="column">
		    <div class="textimage">
					  <img src="images/knowus.png" alt="Norway" width="100%">
					  <div class="centered">Get To Know Us</div>
			</div>
			<div style="min-height:285px;background: white;">
			<table width="100%" style="background: white;height:200px">
		<!-- 	<tr>
				<td style="padding-left:20px;">
				&nbsp;&nbsp;<img src="images/icon/arrow1.png">
				</td>
				<td style="padding-right:100px;">
				<p class="dotted"><a href="<?=$co_link?>corporate_profile.php"> Corporate Profile</a></p>
				</td>
			<tr> -->
				<td style="padding-left:20px;">
				&nbsp;&nbsp;<img src="images/icon/arrow1.png">
				</td>
				<td style="padding-right:100px;">
				<p class="dotted"><a href="<?=$co_link?>corporate_structure.php"> Corporate Structure</a></p>
				</td>
			</tr>
			<tr>
				<td style="padding-left:20px;">
				&nbsp;&nbsp;<img src="images/icon/arrow1.png">
				</td>
				<td style="padding-right:100px;">
				<p class="dotted"><a href="<?=$co_link?>bod.php"> Board Of Directors</a></p>
				</td>
			</tr>
	<!-- 		<tr>
				<td style="padding-left:20px;">
				&nbsp;&nbsp;<img src="images/icon/arrow1.png">
				</td>
				<td style="padding-right:100px;">
				<p class="dotted"><a href="<?=$co_link?>business_division.php"> Business Divisions</a></p>
				</td>
			</tr> -->
			<tr>
				<td>
				<p>&nbsp;</p>
				
				</td>
			</tr>
			
			</table>
			</div>
			
		  </div>
		  <div class="column">
		    <div class="textimage">
				<img src="images/join.png" alt="Norway" width="100%">
					<div class="centered">Corporate Profile</div>
			</div>
				<div style="min-height:285px;background: white;">
				<table width="100%" style="background: white;height:200px">
					<tr>
						<td style="padding-left:10%;padding-right:10%;text-align: justify;">
						<p style="font-size:14px;margin-top:5%">
						Nylex (Malaysia) Berhad ("Nylex") is a public limited liability company, incorporated and domiciled in Malaysia and listed on the Main Market of Bursa Malaysia Securities Berhad in 1990.<br>
						</p>
						<br>
						<p>&nbsp;</p>
						<br>
						</td>
					</tr>
				</table>
				<table width="100%"style="background: white">
				<tr>
				<td><a href="<?=$co_link?>corporate_profile.php" style="text-decoration: none;"><p style="font-size: 15px;color: #F8931F;text-align: right;vertical-align:bottom;padding-right:10px;padding-top: 10px;padding-bottom: 41px;"><img src="images/icon/arrow1.png" style="vertical-align:unset"> Read More</p></a></td>
				</tr>
				</table>
				</div>
				
		  </div>
		  <div class="column">
		    <div class="textimage">
				<img src="images/reach.png" alt="Norway" width="100%">
					<div class="centered">Reach Us</div>
			</div>
				<div style="min-height:285px;background: white;">
				<table width="100%" style="background: white;height:200px" >
						<tr>
							<td style="padding-left:10%;padding-right:10%;text-align: justify;">
							<p style="font-size:14px;margin-top:5%">
							Lot 16, Persiaran Selangor, Section 15 </br> 40200 Shah Alam, </br> Selangor Darul Ehsan,</br>Malaysia
							</p>
							<p>Tel  : (603) 5519 1706</p>
							<p>Fax : (603) 5510 8291</p>
							<p>Email : corp@nylex.com</p>
							<p></p>
							
							</td>
						</tr>
					</table>
					<table width="100%"style="background: white">
				<tr>
				<td><a href="<?=$co_link?>contact_us.php" style="text-decoration: none;"><p style="font-size: 15px;color: #F8931F;text-align: right;vertical-align:bottom;padding-right:10px;padding-top: 10px;padding-bottom: 41px;"><img src="images/icon/arrow1.png" style="vertical-align:unset"> Read More</p></a></td>
				</tr>
				</table>
			</div>
		  </div>
		</div>
<!--  first content start end -->	
			
<!-- business div section start -->
		
<!-- <div id ="container" style="background: white">		
	<p class="bigtitle" style="margin-top:2%">BUSINESS DIVISIONS<p>
			<p><img alt="" src="images/icon/line1.png"><p>
				<div class="row">
				  <div class="column">
				    <div class="textimage">
							  <a href="polymer_division.php"><img src="images/polymer.png" alt="Norway" width="100%"></a>
							  <div class="top-centered">POLYMER</div>
					</div>
					
				  </div>
				  <div class="column">
				    <div class="textimage">
						 <a href="industrial_chemical_division.php"><img src="images/chemical.png" alt="Norway" width="100%"></a>
							<div class="top-centered" style="width:100%;">INDUSTRIAL CHEMICAL</div>
							
					</div>
						
						
						
				  </div>
				  <div class="column">
				    <div class="textimage">
						 <a href="logistic.php"><img src="images/logistics.png" alt="Norway" width="100%"></a>
							<div class="top-centered">LOGISTICS</div>
					</div>
						
				  </div>
				</div>
 

</div>-->

<!-- business div section end -->

<!-- Highlight div section start -->
		
<div id ="container">		
			<p class="bigtitle">HIGHLIGHTS<p>
			<p><img alt="" src="images/icon/line1.png"><p>
				<div class="row">
				  <div class="column">
				    <div class="textimage">
							  <img src="images/img7.png" alt="Norway" width="100%">
							  <div class="bottom-left"></div>
							  <div class="bottom-right"><a href="<?=$ir_link?>annual_report.php" style="text-decoration: none;"><p style="font-size: 15px; color: #FFFF00;text-align: right; vertical-align:bottom"><img src="images/icon/arrow2.png" style="vertical-align:unset"> Read More</p></a></div>
					</div>
					
				  </div>
				  <div class="column">
				    <div class="textimage">
						<img src="images/img8.png" alt="Norway" width="100%">
							<div class="bottom-left"></div>
							<div class="bottom-right"><a href="<?=$ir_link?>announcement.php" style="text-decoration: none;"><p style="font-size: 15px; color: #FFFF00;text-align: right; vertical-align:bottom"><img src="images/icon/arrow2.png" style="vertical-align:unset"> Read More</p></a></div>
					</div>
						
						
						
				  </div>
				  <div class="column">
				    <div class="textimage">
						<img src="images/img9.png" alt="Norway" width="100%">
							<div class="bottom-left"></div>
							<div class="bottom-right"><a href="<?=$ir_link?>index.php" style="text-decoration: none;"><p style="font-size: 15px; color: #FFFF00;text-align: right; vertical-align:bottom"><img src="images/icon/arrow2.png" style="vertical-align:unset"> Read More</p></div>
					</div>
						
				  </div>
				</div>
 

</div>

<!-- Highlight div section end -->

<?php include 'footer.php';?>
<?php // include 'main_popup.php';?>
