<?php include 'header.php';?>
<style>
.WForm{margin-top:20px;}
.WForm h4{margin-top:20px;}
.WForm h5{margin-top:20px;}
.btn-default{
	font-weight: 500;
    font-size: 16px;
    letter-spacing: 1px;
    display: inline-block;
    padding: 10px 40px;
    transition: 0.5s;
    margin-top: 10px;
    margin-bottom: 10px;
    color: #fff;
    background: #908A7F;
    border: 2px solid #908A7F;
    width: 100%;
    margin: 0;
    max-width:300px;
    margin:auto;

}

.form-control {
    height: 26px;
    padding: 22px 10px;
    font-size: 14px;
}

</style>
<script src='https://www.google.com/recaptcha/api.js' async defer></script>


<div id ="container" >
			<div>
				<img src="images/headContactUs.png" width="100%">
			</div>
		
<div id="content" >

<p class="sitemap">HOME <img alt="arrow_icon" src="images/icon/arrow1.png" style="padding: 7px;">
 </a><font style="color:#F8931F;">WHISTLEBLOWER REPORT FORM</font> </p>
<div class="row">
			<div class="col-md-12">
				<p>Please provide the following details for any suspected serious misconduct or any breach or suspected breach of law or regulation that may adversely impact the Group. Please note that you may be called upon to assist in the investigation, if required.</p>
			</div>
			<form class="WForm" name="myform" id="myform" action="whistle_form_process.php"  method="post">
				<div class="form-row">
					<div class="col-md-6">
						<div class="form-group col-md-12">
							<h4>REPORTER&rsquo;S CONTACT INFORMATION</h4>
						</div>
						<div class="form-group col-md-12">
						 	<input type="text" id="Rname" class="form-control" placeholder="NAME *" name="Rname" required>
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="Rdesignation" class="form-control" placeholder="DESIGNATION" name="Rdesignation">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="Rdepartment" class="form-control" placeholder="DEPARTMENT" name="Rdepartment">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="RContactNumber" class="form-control" placeholder="CONTACT NUMBER" name="RContactNumber">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="email" id="Remail" class="form-control" placeholder="EMAIL ADDRESS *" name="Remail" required>
				    	</div>
					
						<div class="form-group col-md-12">
							<h4>SUSPECT&rsquo;S INFORMATION</h4>
						</div>
						<div class="form-group col-md-12">
						 	<input type="text" id="Sname" class="form-control" placeholder="NAME *" name="Sname" required>
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="Sdesignation" class="form-control" placeholder="DESIGNATION" name="Sdesignation">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="Sdepartment" class="form-control" placeholder="DEPARTMENT *" name="Sdepartment" required>
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="SContactNumber" class="form-control" placeholder="CONTACT NUMBER" name="SContactNumber">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="email" id="Semail" class="form-control" placeholder="EMAIL ADDRESS" name="Semail">
				    	</div>
					
						<div class="form-group col-md-12">
							<h4>WITNESSES&rsquo;S INFORMATION (if applicable)</h4>
						</div>
						<div class="form-group col-md-12">
						 	<input type="text" id="Wname" class="form-control" placeholder="NAME" name="Wname">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="Wdesignation" class="form-control" placeholder="DESIGNATION" name="Wdesignation">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="Wdepartment" class="form-control" placeholder="DEPARTMENT" name="Wdepartment">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="text" id="WContactNumber" class="form-control" placeholder="CONTACT NUMBER" name="WContactNumber">
				    	</div>
				    	<div class="form-group col-md-12">
				        	<input type="email" id="Wemail" class="form-control" placeholder="EMAIL ADDRESS" name="Wemail">
				    	</div>
					</div>
				    <div class="col-md-6">
					    <div class="form-group col-md-12">
					    	<h5><strong>COMPLAINT : </strong> Briefly describe the misconduct / improper activity and how you know about it. Specify what, who, when, where and how. If there is more than one allegation, number each allegation and use as many pages as necessary.</h5>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q1" rows="3"  placeholder="WHAT MISCONDUCT / IMPROPER ACTIVITY OCCURRED? * " required></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q2" rows="3"  placeholder="WHO COMMITTED THE MISCONDUCT / IMPROPER ACTIVITY? * " required></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q3" rows="3"  placeholder="WHEN DID IT HAPPEN AND WHEN DID YOU NOTICE IT? *  " required></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q4" rows="3"  placeholder="WHERE DID IT HAPPEN? *" required></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q5" rows="3"  placeholder="IS THERE ANY EVIDENCE THAT YOU COULD PROVIDE US? "></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q6" rows="3"  placeholder="ARE THERE ANY OTHER PARTIES INVOLVED OTHER THAN THE SUSPECT STATED ABOVE?"></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q7" rows="3"  placeholder="DO YOU HAVE ANY OTHER DETAILS OR INFORMATION WHICH WOULD ASSIST US IN THE INVESTIGATION? "></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="q8" rows="3"  placeholder="ANY OTHER COMMENTS?"></textarea>
						</div>
						<div class="form-group col-md-12">
							<textarea class="form-control" name="date" rows="1"  placeholder="DATE:"></textarea>
						</div>
						<div class="text-center col-md-12" style="margin-bottom:10px;">
		               		<div class="g-recaptcha" data-sitekey="6LdRTe8ZAAAAADyyA1bzLRxd3J69xibNHBEe59kh"></div>
		                </div>
					</div>
				</div>
				<div class="col-md-12 text-center">
					<input class="btn-default" type="submit" value="Submit">
				</div>
				
			</form>
		</div>


</div>
	
	
	
<?php include 'footer.php';?>