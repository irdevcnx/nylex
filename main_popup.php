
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
    margin-top: -13px;
    color: white;
}


.modal-header {
    padding: 22px 16px;
    color: white;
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
    width: 80%;
}
}
</style>
</head>
<body>

<!-- Trigger/Open The Modal -->


<!-- The Modal -->
<div id="myModal" class="modal">

  <div class="">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header" style="background-color: #F7931E;color: white;text-align: center;">
         <!-- <button type="button" class="close" data-toggle="modal" data-target="#GSCCModal">&times;</button> -->
           <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;  </button>
        </div>
        <div class="modal-body">
          <img alt="merry" src="images/bannernew.jpg" width="100%">
        </div>
      </div>
      
    </div>

</div>

<style>
.banner{padding-top:0;width:100%;}
.banner .modal-content{width:80%;}
.banner .modal-dialog{width:100%;}
.banner .modal-header {
    padding: 5px;
    color: #000 !important;
    margin-top:0;
    border: 0;
}
.banner .modal-header .close{ 
	color: #000 !important;
    margin:0;}
</style>


<div id="GSCCModal" class="modal fade banner" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;  </button>
      </div>
      <div class="modal-body">
        <img alt="merry" src="images/bannernew1.jpg" width="100%">  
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
</script>

