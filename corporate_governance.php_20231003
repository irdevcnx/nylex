<?php include 'header.php';?>
<?php

$AR = array(
		array("thumb"=>"images/agm/Nylex-CG-Report-2021.png",
				"file"=>"docs/agm/Nylex-corporate-governance-report.pdf",
				"title"=>"Corporate Governance Report"),
		
		array("thumb"=>"images/cg/Nylex - Board Charter_page-0001.jpg",
				"file"=>"docs/cg/Nylex - Board Charter.pdf",
				"title"=>"Board Charter"),
		
		array("thumb"=>"images/cg/Nylex - Code of Conduct and Ethics -Director_page-0001.jpg",
				"file"=>"docs/cg/Nylex - Code of Conduct and Ethics -Director.pdf",
				"title"=>"Code of Conduct and Ethics"),
		
		array("thumb"=>"images/cg/Nylex - Diversity Policy_page-0001.jpg",
				"file"=>"docs/cg/Nylex - Diversity Policy.pdf",
				"title"=>"Diversity Policy"),
		
		array("thumb"=>"images/cg/Nylex - External Auditors Assessment Policy_page-0001.jpg",
				"file"=>"docs/cg/Nylex - External Auditors Assessment Policy.pdf",
				"title"=>"External Auditors Assessment Policy"),
		
		array("thumb"=>"images/cg/Nylex - Remuneration Policy -Directors_page-0001.jpg",
				"file"=>"docs/cg/Nylex - Remuneration Policy -Directors.pdf",
				"title"=>"Remuneration Policy"),
		
		array("thumb"=>"images/cg/Nylex - TOR AC_page-0001.jpg",
				"file"=>"docs/cg/Nylex - TOR AC.pdf",
				"title"=>"Terms of Reference for Audit Committee"),
		
		array("thumb"=>"images/cg/Nylex - TOR RNC_page-0001.jpg",
				"file"=>"docs/cg/Nylex - TOR RNC.pdf",
				"title"=>"Terms of Reference for Remuneration &amp; Nomination Committee"),
		
		array("thumb"=>"images/cg/Nylex - Anti-Bribery & Anti-Corruption Policy_page-0001.jpg",
				"file"=>"docs/cg/Nylex - Anti-Bribery & Anti-Corruption Policy.pdf",
				"title"=>"Anti-Bribery & Anti-Corruption Policy"),
		
		array("thumb"=>"images/cg/Nylex - Whistle-Blowing Policy_page-0001.jpg",
				"file"=>"docs/cg/Nylex - Whistle-Blowing Policy.pdf",
				"title"=>"Whistle-Blowing Policy"),
    
        array("thumb"=>"images/cg/Nylex-Directors-Fit-and-Proper-Policy.png",
            "file"=>"docs/cg/Nylex-Directors-Fit-and-Proper-Policy.pdf",
            "title"=>"Directors&rsquo; Fit and Proper Policy"),
		 
		
);

foreach($AR as $key => $report){
	$AR[$key]["size"] = round (((filesize($report["file"])/1024)/1024),2);
}

?>

<style>

.padding-new{

	height: 350px;

}

</style>

<div id ="container">
		
			<div>
				<img src="images/headcor_gov.png" width="100%">
			</div>
		
<div id="content">
<p class="sitemap">HOME <img alt="arrow_icon" src="images/icon/arrow1.png" style="padding: 7px;">
 </a><font style="color:#F8931F;">CORPORATE GOVERNANCE</font> </p>

<div class="row" >
<?php 
				foreach($AR as $file){?>
				<div class="col-sm-4" style="text-align: center;">
					<div class="padding-new">
						<p><img src="<?=$file["thumb"]?>" style="width:150px;padding:10px;border:1px solid black;height:215px;"/></p>
						<p class="title" style="color:#F8931F;font-size:16px;font-weight:bold"><?=$file["title"]?><br/>
						<a href="<?=$file["file"]?>" target="_blank" style="text-decoration: none !important;margin-bottom:10px;"><img width="125px" src="images/btn__download_normal.png" style="margin-bottom:10px;"></a></p>
					</div>
				</div>
		<? }?>  
</div>  
 </div>
</div>
<?php include 'footer.php';?>