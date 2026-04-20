<?php 

$agm = array(
				array("date"=>"19 Oct 2017", "type"=>"AGM", "remarks"=>"09:30 AM Selangor 1 Ballroom, Dorsett Grand Subang, Jalan SS12/1, 47500 Subang Jaya, Selangor Darul Ehsan."),
				array("date"=>"19 Oct 2016", "type"=>"AGM", "remarks"=>"09:30 AM Selangor 1 Ballroom, Dorsett Grand Subang, Jalan SS12/1, 47500 Subang Jaya, Selangor Darul Ehsan."),
				array("date"=>"19 Nov 2015", "type"=>"AGM", "remarks"=>"09:30 AM Selangor I Ballroom, Dorsett Grand Subang, Jalan SS12/1, 47500 Subang Jaya, Selangor Darul Ehsan."),
				array("date"=>"20 Nov 2014", "type"=>"AGM", "remarks"=>"09:30 AM Kristal Ballroom 1, 1st Floor, West Wing, Hilton Petaling Jaya, No. 2 Jalan Barat, 46200 Petaling Jaya, Selangor Darul Ehsan."),
				array("date"=>"20 Nov 2013", "type"=>"AGM", "remarks"=>"09:30 AM Kristal Ballroom 1, 1st Floor, West Wing, Hilton Petaling Jaya, No. 2 Jalan Barat, 46200 Petaling Jaya, Selangor Darul Ehsan."),
				array("date"=>"21 Nov 2012", "type"=>"AGM", "remarks"=>"12:00 PM Hilton Petaling Jaya, Kristal Ballroom, 1st Floor, West Wing, Petaling Jaya, No. 2 Jalan Barat, 46200 Petaling Jaya, Selangor Darul Ehsan."),


);


?>



<table width="100%" cellspacing="1" cellpadding="3" class="ir_table ir_tableBorder si_marginTop">
	<tbody class="fin_body">
	<tr class="ir_tableTopRow">
		<td id="Date" width="17%" class="title">Date</th>
		<td id="Type" width="24%" class="title">Type</th>
		<td id="Remarks" class="title">Remarks</th>
	</tr>
			<tr >
				<td colspan="4" style="text-align: left;font-weight:bold;" >
			    Historical Event </td>
			</tr>
		<?foreach($agm as $key=> $val){?>
		<tr >
					<td class="fullclass"><?=$val["date"]?></td>
					<td class="fullclass"><?=$val["type"]?></td>
					<td class="fullclass"><?=$val["remarks"]?></td>
				</tr>
	<?}?>	
				
				</tbody>
</table>
