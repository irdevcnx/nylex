
<style>


/* The Modal (background) */
.modal {
   
    position: fixed; /* Stay in place */
    z-index: 100; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
    position: relative;
    background-color: #fefefe;
    margin: auto;
    padding: 0;
    border: 1px solid #888;
    width: 80%;
    box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),0 6px 20px 0 rgba(0,0,0,0.19);
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s
}

/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

/* The Close Button */
.close {
    color: #333;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}

.modal-header .close {
/*    margin-top: -13px; */
    color: white;
    margin:0;
    margin-right:10px;
}


.modal-header {
       padding: 15px;
    color: white;
    height: 59px;

}
.modal-body {padding: 22px 16px;text-align: justify;line-height: 1.5;}

.modal-footer {
    padding: 10px 16px;
    color: white;
}
.slideshow {
	
 z-index: -999999;
}

.modal-backdrop {
    position: relative !important;
}

@media (min-width: 768px){
.modal-content {
/*     width: 80%; */
       max-width: 1000px;
    margin:auto;
}
}

.banner{padding-top:0;width:100%;}
.banner .modal-content{width:80%;}
.banner .modal-dialog{width:100%;}
.banner .modal-header {
/*     padding: 5px; */
    color: #000 !important;
    margin-top:0;
    border: 0;
}
.banner .modal-header .close{ 
	color: #000 !important;
    margin:0;}
@media (min-width: 992px){
.mySlides{padding-top:0;padding-bottom:30px;}

}
.mySlides p{text-align:left}

.banner{padding-top:0;width:100%;}
.banner .modal-content{width:80%;}
.banner .modal-dialog{width:100%;}
.banner .modal-header {
    padding: 5px;
    color: #000 !important;
    margin-top:0;
}
.banner .modal-header .close{ 
	color: #000 !important;
    margin:0;}
    
    

/* Control buttons  */
#quote-carousel .carousel-control
{
  display:none;
  background: none;
  color: #222;
  font-size: 2.3em;
  text-shadow: none;
  margin-top: 30px;
}
/* Previous button  */
#quote-carousel .carousel-control.left 
{
  left: -12px;
}
/* Next button  */
#quote-carousel .carousel-control.right 
{
  right: -12px !important;
}
/* Changes the position of the indicators */
#quote-carousel .carousel-indicators 
{
  right: 50%;
  top: auto;
  bottom: 0px;
  margin-right: -19px;
}
/* Changes the color of the indicators */
#quote-carousel .carousel-indicators li 
{
  background: #c0c0c0;
}
#quote-carousel .carousel-indicators .active 
{
  background: #333333;
}
#quote-carousel img
{
  width: 250px;
  height: 100px
}
/* End carousel */

.item blockquote {
    border-left: none; 
    margin: 0;
}

.item blockquote img {
    margin-bottom: 10px;
}

.item blockquote p:before {
    content: "\f10d";
    font-family: 'Fontawesome';
    float: left;
    margin-right: 10px;
}



/**
  MEDIA QUERIES
*/

/* Small devices (tablets, 768px and up) */
@media (min-width: 768px) { 
    #quote-carousel 
    {
      margin-bottom: 0;
/*       padding: 0 40px 30px 40px; */
    }
    
}

/* Small devices (tablets, up to 768px) */
@media (max-width: 768px) { 
    
    /* Make the indicators larger for easier clicking with fingers/thumb on mobile */
    
    #quote-carousel .carousel-indicators {
        bottom: -20px !important;  
    }
    #quote-carousel .carousel-indicators li {
        display: inline-block;
        margin: 0px 5px;
        width: 15px;
        height: 15px;
    }
    #quote-carousel .carousel-indicators li.active {
        margin: 0px 5px;
        width: 20px;
        height: 20px;
    }
}

 @media (min-width: 992px){
.mySlides {
    padding: 30px;
    padding-top: 0;
}

}

.mySlides h2 {
    font-size: 23px;
}
</style>
</head>
<body>

<!-- Trigger/Open The Modal -->


<!-- The Modal -->
<div id="myModal" class="modal">
	<div class="modal-content">
	    <div class="modal-header" style="background-color: #F7931E;color: white;text-align: center;">
		             <button type="button" class="close" data-dismiss="modal">&times;  </button>
	<!--      <button type="button" class="close" data-dismiss="modal" data-toggle="modal" data-target="#modal2">&times;  </button> -->
	    </div>
	    <div class="modal-body" >
			<!-- <img alt="merry" src="images/bannerAds.jpg" width="100%">   -->
			<div class='row'>
			    <div class='col-md-12'>
			      <div class="carousel slide" data-ride="carousel" id="quote-carousel">
			        <!-- Bottom Carousel Indicators -->
<!-- 			        <ol class="carousel-indicators"> -->
<!-- 			          <li data-target="#quote-carousel" data-slide-to="0" class="active"></li> -->
<!-- 			          <li data-target="#quote-carousel" data-slide-to="1"></li> -->
<!-- 			        </ol> -->
			        <!-- Carousel Slides / Quotes -->
			        <div class="carousel-inner">
			          <!-- Quote 1 -->
			         <!--  <div class="item active">
			           	 <div class="mySlides w3-container w3-red">
					  	    <h2 style="color: black; font-weight:bold;text-align:left;margin-bottom:20px;">THE 54<sup>TH</sup> ANNUAL GENERAL MEETING OF NYLEX (MALAYSIA) BERHAD (&ldquo;COMPANY&rdquo;) </h2>
							<p>The Company&rsquo;s 54<sup>th</sup> Annual General Meeting (&ldquo;AGM&rdquo;) will be conducted fully through live streaming from the Broadcast Venue at No 2A, Jalan 13/2, Seksyen 13, 46200 Petaling Jaya, Selangor Darul Ehsan, Malaysia on Tuesday, 29 October 2024 at 9:30 a.m..  </p>
							<p>Please click <a href="agm.php" style="text-decoration:underline;color:darkblue">here</a> to download the following documents in relation to the AGM: </p>
							<ul>
								<li><p>Annual Report 2024 and Corporate Governance Report; </p></li>
								<li><p>Notice of AGM and Proxy Form; </p></li>
								<li><p>Circular to Shareholders in relation to the Proposed Renewal of Shareholders&rsquo; Mandate for Recurrent Related Party Transactions of a Revenue or Trading Nature and Statement in relation to the Proposed Renewal of Shareholders&rsquo; Mandate on  Share Buy-Back dated 30 September 2024 (&ldquo;Circular/Statement&rdquo;); and </p></li>
								<li><p>Administrative Guides for Shareholders. </p></li>
							</ul>
						</div>
			          </div> -->
			          <!-- Quote 2 -->
			        <div class="item active">
			            <div class="mySlides w3-container w3-red">
						    <h2 style="color: black; font-weight:bold;text-align:left;margin-bottom:20px;">THE 55TH ANNUAL GENERAL MEETING OF NYLEX (MALAYSIA) BERHAD (“COMPANY”)</h2>
						    <p>The Company’s 55<sup>th</sup> Annual General Meeting (“AGM”) will be conducted fully through live streaming from the Broadcast Venue at No 2A, Jalan 13/2, Seksyen 13, 46200 Petaling Jaya, Selangor Darul Ehsan, Malaysia on Monday, 24 November 2025 at 2:30 p.m.</p>
							<p>Please click <a href="agm.php" style="text-decoration:underline;color:red">here</a> to download the following documents in relation to the AGM:
                <ul>
                  <li><p>Annual Report 2025</p></li>
                  <li><p>Notice of AGM and Proxy Form; and</p></li>
                  <li><p>Administrative Guide for Shareholders</p></li>
                </ul>
              </p>
						  </div>
			          </div> 
			        </div>
			        <!-- Carousel Buttons Next/Prev -->
<!-- 			        <a data-slide="prev" href="#quote-carousel" class="left carousel-control"><i class="fa fa-chevron-left"></i></a> -->
<!-- 			        <a data-slide="next" href="#quote-carousel" class="right carousel-control"><i class="fa fa-chevron-right"></i></a> -->
			      </div>                          
			    </div>
	    </div>
	  </div>
	</div>
</div>



<script>
// Get the modal
var modal = document.getElementById('myModal');

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];



// When the user clicks on <span> (x), close the modal
span.onclick = function() {
    modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

$(document).ready(function(){
	document.getElementById('myModal').style.display = "block";
	
});



//When the DOM is ready, run this function
$(document).ready(function() {
  //Set the carousel options
  $('#quote-carousel').carousel({
    pause: true,
    interval: 20000,
  });
});
</script>

