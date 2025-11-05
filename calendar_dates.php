<?php 

$UP = array(
		array("date"=>"20 Nov 2019", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: Final Single-Tier  Dividend of 1.0 sen per Ordinary Share.<br/>Record Date: 21 Nov 2019<br/>Payable Date: 05 Dec 2019<br/><br/>The payment of the above-mentioned final single-tier dividend is subject to the shareholders' approval at the forthcoming 49th Annual General Meeting of the Company to be held on 17 October 2019."),
);

$exdates = array(
		array("date"=>"10 May 2019", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Interim Dividend: Single-Tier Interim Dividend of 1.0 sen per Ordinary Share.<br/>Record Date: 13 May 2019<br/>Payable Date: 24 May 2019"),
		array("date"=>"19 Nov 2018", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: Final Single-Tier Dividend of 2.0 Sen per Ordinary Share. <br/>Record Date: 22 Nov 2018<br/>Payable Date: 06 Dec 2018"),
		array("date"=>"20 Nov 2017", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: Final Single-Tier Dividend of 2.0 Sen per Ordinary Share. <br/>Record Date: 22 Nov 2017<br/>Payable Date: 06 Dec 2017"),
		array("date"=>"02 Dec 2016", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: Final Single-Tier Dividend of 2.0 Sen per Ordinary Share. <br/>Record Date: 06 Dec 2016<br/>Payable Date: 16 Dec 2016"),
		array("date"=>"03 Dec 2015", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: Final Single-Tier Dividend of 2.0 Sen Per Share <br/>Record Date: 07 Dec 2015<br/>Payable Date: 18 Dec 2015"),
		array("date"=>"03 Dec 2014", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: Final Single-tier Dividend of 3.0 Sen <br/>Record Date: 05 Dec 2014<br/>Payable Date: 19 Dec 2014"),
		array("date"=>"10 Dec 2013", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: FInal Dividend of 2.0% less 25% income tax  <br/>Record Date: 12 Dec 2013<br/>Payable Date: 24 Dec 2013"),
		array("date"=>"10 Dec 2012", "type"=>"Ex-Dividend", "remarks"=>"Ex-Dividend Final Dividend: FInal Dividend of 2.0% less 25% income tax <br/>Record Date: 12 Dec 2012<br/>Payable Date: 11 Jan 2013"),
		array("date"=>"08 Jul 2011", "type"=>"Ex-Dividend", "remarks"=>"Cash Dividend of 2.85 sen per share, less 25% income tax.<br/>Record Date: 12 Jun 2011<br/>Payable Date:26 Jul 2011 "),
		array("date"=>"23 Dec 2010", "type"=>"Ex-Dividend", "remarks"=>"Final Dividend: Distribution of one (1) treasury share for every thirty-two (32) existing ordinary shares of RM1.00 each held in the Company, fraction of a treasury share to be disregarded. <br/>Record Date: 27 Dec 2010<br/>Payable Date:17 Jan 2011 "),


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
			    <font style="padding: 20px">Upcoming Event </font></td>
			</tr>
			<?foreach($UP as $key=> $val){?>
			<tr >
						<td class="fullclass" width="17%"><?=$val["date"]?></td>
						<td class="fullclass" width="24%"><?=$val["type"]?></td>
						<td class="fullclass"><?=$val["remarks"]?></td>
					</tr>
			<?}?>
	
			<tr >
				<td colspan="4" style="text-align: left;font-weight:bold;" >
			    <font style="padding: 20px">Historical Event </font></td>
			</tr>
		<?foreach($exdates as $key=> $val2){?>
		<tr >
					<td class="fullclass" width="17%"><?=$val2["date"]?></td>
					<td class="fullclass" width="24%"><?=$val2["type"]?></td>
					<td class="fullclass"><?=$val2["remarks"]?></td>
				</tr>
	<?}?>	
				
				</tbody>
</table>
