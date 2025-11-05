<?php include 'header.php';?>
<?php

$AR = array(
	
		array("thumb"=>"images/cg/n1.jpg",
				"file"=>"docs/cg/BOARD CHARTER.pdf",
				"title"=>"Board Charter"),
		array("thumb"=>"images/cg/n2.jpg",
				"file"=>"docs/cg/AUDIT COMMITTEE.pdf",
				"title"=>"Terms of Reference for Audit Committee"),
		array("thumb"=>"images/cg/n3.jpg",
				"file"=>"docs/cg/REMUNERATION_NOMINATION.pdf",
				"title"=>"Terms of Reference for Remuneration &amp; Nomination Committee"),
		//array("thumb"=>"images/cg/n4.jpg",
			//	"file"=>"docs/agm/Nylex_minutes2018.pdf",
			//	"title"=>"Minutes of AGM"),
		//array("thumb"=>"images/cg/n5.jpg",
			//	"file"=>"docs/agm/Nylex_keymatters2018.pdf",
			//	"title"=>"AGM Key Matters"),
		array("thumb"=>"images/cg/n6.jpg",
				"file"=>"docs/cg/corporate_governance_report.pdf",
				"title"=>"Corporate Governance Report")
		
);

foreach($AR as $key => $report){
	$AR[$key]["size"] = round (((filesize($report["file"])/1024)/1024),2);
}

?>

<div id ="container">
		
			<div>
				<img src="images/Policy_Statements.png" width="100%">
			</div>
		
<div id="content">
<p class="sitemap">HOME <img alt="arrow_icon" src="images/icon/arrow1.png" style="padding: 7px;">
 </a><font style="color:#F8931F;">POLICY STATEMENTS</font> </p>

<div class="row" style="width:80%;margin-left:auto !important;margin-right:auto !important;">
<?php 
				foreach($AR as $file){?>
				<div class="col-sm-4" style="text-align: center">
				<p><img src="<?=$file["thumb"]?>" style="width:150px;padding:10px;border:1px solid black;height:215px;"/></p>
				<p class="title" style="color:#F8931F;font-size:18px;font-weight:bold"><?=$file["title"]?><br/>
				<a href="<?=$file["file"]?>" target="_blank" style="text-decoration: none !important;margin-bottom:10px;"><img width="125px" src="images/btn__download_normal.png" style="margin-bottom:10px;"></a></p>
				</div>
		<? }?>  
</div>  
 </div>
</div>
<?php include 'footer.php';?>