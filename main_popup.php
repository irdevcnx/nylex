
<style>
/* The Modal Background */
.modal {
    position: fixed;
    z-index: 100;
    padding-top: 50px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
}

/* Modal Content */
.modal-content {
    position: relative;
    background-color: #fefefe;
    margin: auto;
    padding: 0;
    border: 1px solid #888;
    width: 52%;
    box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),
                0 6px 20px 0 rgba(0,0,0,0.19);
    animation-name: animatetop;
    animation-duration: 0.4s;
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

/* Close Button */
.close {
    color: white;
    float: right;
    font-size: 28px;
    font-weight: bold;
    opacity: 1;
    cursor: pointer !important;
    background: transparent;
    border: none;
}

.close:hover,
.close:focus {
    color: #fff;
    text-decoration: none;
}

/* Orange Header */
.modal-header {
    padding: 15px 20px;
    background-color: #F7931E;
    color: white;
    cursor: default !important;
    user-select: none !important;
    text-align: center;
}

/* Header Text */
.modal-header h4 {
    margin: 0;
    font-size: 16px;
    font-weight: bold !important;
    text-align: center !important;
    cursor: default !important;
    user-select: none !important;
    pointer-events: none !important;
}

/* Modal Body */
.modal-body {
    padding: 25px 20px;
    text-align: justify !important;
    line-height: 1.6;
    color: #333;
}

/* Disable clicking on all body text */
.modal-body h3,
.modal-body p,
.modal-body ul,
.modal-body li,
.modal-body sup {
    pointer-events: none !important;
    cursor: default !important;
    user-select: text;
}

/* Disable all links except click here */
.modal-body a:not(.click-here-link) {
    pointer-events: none !important;
    cursor: default !important;
    text-decoration: none !important;
    color: inherit !important;
}

/* Superscript */
.modal-body sup {
    font-size: 65% !important;
}

/* Paragraph */
.modal-body p {
    text-align: justify !important;
    text-justify: inter-word;
    line-height: 1.6;
}

/* AGM Heading */
.modal-body h3 {
    color: #F7931E;
    font-size: 18px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}

/* List */
.modal-body ul {
    margin-top: 10px;
    margin-bottom: 15px;
    padding-left: 20px;
}

.modal-body li {
    margin-bottom: 8px;
}

/* Click Here Link - Only clickable link */
.modal-body a.click-here-link {
    color: #F7931E !important;
    text-decoration: underline !important;
    font-weight: bold;
    pointer-events: auto !important;
    cursor: pointer !important;
    position: relative;
    z-index: 2;
}

.modal-body a.click-here-link:hover {
    color: #d27514 !important;
}

/* Responsive */
@media (max-width: 768px) {
    .modal-content {
        width: 90%;
    }
}
</style>


<!-- The Modal -->
<div id="myModal" class="modal">

    <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">

            <button type="button"
                    class="close"
                    aria-hidden="true">
                &times;
            </button>

            <h4>Nylex (Malaysia) Berhad</h4>

        </div>

        <!-- Body -->
        <div class="modal-body">

            <h3>THE 56<sup>TH</sup> ANNUAL GENERAL MEETING</h3>

            <p>
                The Company’s 56<sup>th</sup> Annual General Meeting (“AGM”) will be conducted fully through live streaming from the Broadcast Venue at No 2A, Jalan 13/2, Seksyen 13, 46200 Petaling Jaya, Selangor Darul Ehsan, Malaysia on Wednesday, 25 November 2026 at 10:00 a.m..
            </p>

            <p style="margin-top: 15px;">
                Please
                <a href="agm.php"
                   target="_blank"
                   class="click-here-link">
                    click here
                </a>
                to download the following documents in relation to the AGM:
            </p>

            <ul>
                <li>Annual Report 2026</li>
                <li>Notice of AGM and Proxy Form</li>
                <li>Administrative Guide for Shareholders</li>
            </ul>

        </div>

    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {

    var modal = document.getElementById('myModal');
    var closeBtn = document.querySelector('.modal-header .close');

    /* Show modal */
    if (modal) {
        modal.style.display = "block";
    }

    /*
     * BLOCK ALL CLICKS ON ORANGE HEADER
     * EXCEPT CLOSE BUTTON
     */
    document.addEventListener('click', function(event) {

        var header = event.target.closest('.modal-header');

        if (header) {

            if (event.target.closest('.close')) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();

            return;
        }

    }, true);


    /*
     * BLOCK ALL CLICKS INSIDE MODAL BODY
     * EXCEPT CLICK HERE LINK
     */
    document.addEventListener('click', function(event) {

        var body = event.target.closest('.modal-body');

        if (!body) {
            return;
        }

        if (event.target.closest('a.click-here-link')) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

    }, true);


    /*
     * CLOSE BUTTON
     */
    if (closeBtn) {

        closeBtn.addEventListener('click', function(event) {

            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();

            if (modal) {
                modal.style.display = "none";
            }

        }, true);
    }


    /*
     * CLOSE MODAL WHEN CLICKING OUTSIDE
     */
    window.addEventListener('click', function(event) {

        if (event.target === modal) {
            modal.style.display = "none";
        }

    });

});
</script>
