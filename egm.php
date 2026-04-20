<?php include 'header.php';?>

<?php
$currentYear=2025;
$QR1 = array(
    
    
    
    "2025" => array(
        
        
        array("thumb"=>"images/agm/Nylex-EGM-Circular-2025.png",
            "file"=>"docs/agm/Nylex-EGM-Circular-2025.pdf",
            "title"=>"Circular to Shareholders "),
        
//         array("thumb"=>"images/agm/Nylex-Notice-of-EGM-2021.png",
//             "file"=>"docs/agm/Nylex-Notice-of-EGM-2021.pdf",
//             "title"=>"Notice of EGM 2021"),
        
        
//         array("thumb"=>"images/agm/Nylex-EGM-Proxy-Form-2021.png",
//             "file"=>"docs/agm/Nylex-EGM-Proxy-Form-2021.pdf",
//             "title"=>"Proxy Form 2021"),
        
        array("thumb"=>"images/agm/Nylex-EGM-Administrative-Guide-for-Shareholders-2025.png",
            "file"=>"docs/agm/Nylex-EGM-Administrative-Guide-for-Shareholders-2025.pdf",
            "title"=>"Administrative Guide 2025"),
		array(	"thumb"=>"images/agm/2025-Minutes-of-EGM.png",
            "file"=>"docs/agm/2025-Minutes-of-EGM.pdf",
            "title"=>"Minutes of EGM"),
        
//         array("thumb"=>"images/agm/Nylex-EGM-minutes-2021.png",
//             "file"=>"docs/agm/Nylex-EGM-minutes-2021.pdf",
//             "title"=>"Minutes of EGM 2021"),
        
//         array("thumb"=>"images/agm/Nylex-EGM-keymatters-2021.png",
//             "file"=>"docs/agm/Nylex-EGM-keymatters-2021.pdf",
//             "title"=>"EGM Key Matters 2021"),
        
        
    ),
		
		"2021" => array(
				
				
				array("thumb"=>"images/agm/Nylex-EGM-Circular-2021.png",
						"file"=>"docs/agm/Nylex-EGM-Circular-2021.pdf",
						"title"=>"Circular to Shareholders "),
				
				array("thumb"=>"images/agm/Nylex-Notice-of-EGM-2021.png",
						"file"=>"docs/agm/Nylex-Notice-of-EGM-2021.pdf",
						"title"=>"Notice of EGM 2021"),
				

				array("thumb"=>"images/agm/Nylex-EGM-Proxy-Form-2021.png",
						"file"=>"docs/agm/Nylex-EGM-Proxy-Form-2021.pdf",
						"title"=>"Proxy Form 2021"),
				
				array("thumb"=>"images/agm/Nylex-EGM-Administrative-Guide-for-Shareholders-2021.png",
						"file"=>"docs/agm/Nylex-EGM-Administrative-Guide-for-Shareholders-2021.pdf",
						"title"=>"Administrative Guide 2021"),
				
				array("thumb"=>"images/agm/Nylex-EGM-minutes-2021.png",
						"file"=>"docs/agm/Nylex-EGM-minutes-2021.pdf",
						"title"=>"Minutes of EGM 2021"),
				
						array("thumb"=>"images/agm/Nylex-EGM-keymatters-2021.png",
								"file"=>"docs/agm/Nylex-EGM-keymatters-2021.pdf",
								"title"=>"EGM Key Matters 2021"),
		
		
		),
		
		
		
		
		);
				

?>

<style>

.topmenulist{margin-bottom:30px;}
.agmlist {
    position: relative;
    display: block;
    float: left;
    min-width: 80px;
    text-align: center;
}

.agmlist > a {
    position: relative;
    display: block;
    padding: 10px 15px;
    background: #f9f9f9;
    margin: 1px;
}

.active > a{background: orange;color:white;}
.agmDIv{
margin-top:30px;
}
</style>

		<div id ="container" style="background: white;">
			<div>
				<img src="images/headegm.png" width="100%">
			</div>
		<div id="content" style="min-height: 325px;" >
		 <p class="sitemap"><a href="<?=$ir_link?>index.php">INVESTOR RELATIONS</a><img alt="arrow_icon" src="images/icon/arrow1.png" style="padding: 7px;"><font style="color:#F8931F;">EXTRAORDINARY GENERAL MEETING</font></p>
			
					
		<div class="row">
			<div class="col-md-12">
				<div class="tab-container">
					<div class="tab-navigation text-right">
						<select class="select-qr-box" id="select-box" style="width: 200px;padding: 10px;color: white;background: #F7931E;">
							<?php foreach($QR1 as $year => $data){?>
								<option value="<?=$year?>"><?=$year?></option>
							<?php }?>
						</select>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row agmDIv">
			<?php foreach($QR1 as $year => $data){?>
				
				<div id="tab-<?=$year?>" class="tab-content">
				
					<div class="newsList">
							<?php foreach($data as $key=> $val){?>
								<div class="col-sm-3 cg" style="text-align: center">
									<p><img src="<?=$val["thumb"]?>" style="width:150px;padding:10px;border:1px solid black;height:215px;"/></p>
									<p class="title" style="color:#F8931F;font-size:16px;font-weight:bold"><?=$val["title"]?><br/>
									<a href="<?=$val["file"]?>" target="_blank" style="text-decoration: none !important;margin-bottom:10px;"><img width="125px" src="images/btn__download_normal.png" style="margin-bottom:10px;"></a></p>
								</div>
						<?php }?>	
					</div>
				</div>
			<?php }?>
		</div>
				
			
		
		 </div>
</div>


<?php include 'footer.php';?>	

<script>
//hide all tabs first
$('.tab-content').hide();
//show the first tab content
$('#tab-<?=$currentYear?>').show();

$('#select-box').change(function () {
   dropdown = $('#select-box').val();
  //first hide all tabs again when a new option is selected
  $('.tab-content').hide();
  //then show the tab content of whatever option value was selected
  $('#' + "tab-" + dropdown).show();                                    
});


</script>