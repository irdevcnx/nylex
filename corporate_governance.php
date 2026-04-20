<?php include 'header.php';?>
<?php

$AR = array(

    array(
        "thumb" => "images/cg/Nylex_Board Charter.png",
        "file" => "docs/cg/Nylex_Board Charter.pdf",
        "title" => "Board Charter"
    ),

    array(
        "thumb" => "images/cg/Nylex_Code of Conduct.png",
        "file" => "docs/cg/Nylex_Code of Conduct.pdf",
        "title" => "Code of Conduct and Ethics"
    ),

    array(
        "thumb" => "images/cg/Nylex_Diversity Policy.png",
        "file" => "docs/cg/Nylex_Diversity Policy.pdf",
        "title" => "Diversity Policy"
    ),

    array(
        "thumb" => "images/cg/Nylex_External Auditors Assessment Policy.png",
        "file" => "docs/cg/Nylex_External Auditors Assessment Policy.pdf",
        "title" => "External Auditors Assessment Policy"
    ),

    array(
        "thumb" => "images/cg/Nylex_Remuneration Policy.png",
        "file" => "docs/cg/Nylex_Remuneration Policy.pdf",
        "title" => "Remuneration Policy"
    ),

    array(
        "thumb" => "images/cg/Nylex_TOR AC.png",
        "file" => "docs/cg/Nylex_TOR AC.pdf",
        "title" => "Terms of Reference for Audit Committee"
    ),

    array(
        "thumb" => "images/cg/Nylex_TOR RNC.png",
        "file" => "docs/cg/Nylex_TOR RNC.pdf",
        "title" => "Terms of Reference for Remuneration &amp; Nomination Committee"
    ),

    array(
        "thumb" => "images/cg/Nylex_Anti-Bribery Anti-Corruption Policy.png",
        "file" => "docs/cg/Nylex_Anti-Bribery Anti-Corruption Policy.pdf",
        "title" => "Anti-Bribery & Anti-Corruption Policy"
    ),

    array(
        "thumb" => "images/cg/Nylex_Directors Fit and Proper Policy.png",
        "file" => "docs/cg/Nylex_Directors Fit and Proper Policy.pdf",
        "title" => "Directors&rsquo; Fit and Proper Policy"
    ),

    array(
        "thumb" => "images/cg/Nylex_Conflict-of-Interest Policy.png",
        "file" => "docs/cg/Nylex_Conflict-of-Interest Policy.pdf",
        "title" => "Conflict-of-Interest Policy"
    ),
    
    array(
        "thumb" => "images/cg/Nylex_Whistle-Blowing Policy.png",
        "file" => "docs/cg/Nylex_Whistle-Blowing Policy.pdf",
        "title" => "Whistle-Blowing Policy"
    )
);

foreach ($AR as $key => $report) {
    $AR[$key]["size"] = round(((filesize($report["file"]) / 1024) / 1024), 2);
}

?>

<style>
.padding-new {
	height: 350px;
}
</style>

<div id="container">

	<div>
		<img src="images/headcor_gov.png" width="100%">
	</div>

	<div id="content">
		<p class="sitemap">
			HOME <img alt="arrow_icon" src="images/icon/arrow1.png"
				style="padding: 7px;"> </a><font style="color: #F8931F;">CORPORATE
				GOVERNANCE</font>
		</p>

		<div class="row">
<?php
foreach ($AR as $file) {
    ?>
				<div class="col-sm-4" style="text-align: center;">
				<div class="padding-new">
					<p>
						<img src="<?=$file["thumb"]?>"
							style="width: 150px; padding: 10px; border: 1px solid black; height: 215px;" />
					</p>
					<p class="title"
						style="color: #F8931F; font-size: 16px; font-weight: bold"><?=$file["title"]?><br />
						<a href="<?=$file["file"]?>" target="_blank"
							style="text-decoration: none !important; margin-bottom: 10px;"><img
							width="125px" src="images/btn__download_normal.png"
							style="margin-bottom: 10px;"></a>
					</p>
				</div>
			</div>
		<? }?>  
</div>
	</div>
</div>
<?php include 'footer.php';?>