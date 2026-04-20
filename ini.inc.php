<?php 
	if(preg_match("/^.*irchartnexus\.com.*$/",$_SERVER["HTTP_HOST"]))
{	
	$host = explode(".", $_SERVER["HTTP_HOST"]);
	if(count($host) == 3)
	{
		//for DEV & UAT
		include($_SERVER["DOCUMENT_ROOT"]."/../html/s/ircnx.php");
	}
	else
	{
		include($_SERVER["DOCUMENT_ROOT"]."/../../irchart/public_html/s/ircnx.php");
	}
	
	
}
else 
{
	$co_link = "http://www.nylex.com";
	$ir_link = "https://ir2.chartnexus.com";
}

$co_link .= "/";
$ir_link .= "/nylex/";

if($_SERVER["HTTP_HOST"] == "localhost")
{
	$co_link = "/IR/IR_Client_Site_Nylex3/";
	$ir_link = "/IR/ir.chartnexus.com_nylex/";
}

$companyID = 130;
$companyname = "Nylex";
$companyImage = "4944";
$countryListed = "klse";
$marketID = "2";
