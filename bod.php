<?php include 'header.php'; ?>

<script type="text/javascript" src="source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="source/jquery.fancybox.css?v=2.1.5" media="screen">


<style>
	.content {
		width: 100%;
		margin-top: 15px;
		text-align: center;
	}

	.link-page {
		width: 75%;
		text-transform: uppercase;
		margin-bottom: 40px;
		text-align: left;
		margin-left: auto;
		margin-right: auto;
	}

	.link-page a {
		text-decoration: none;
	}

	.active {
		color: orange;
	}

	.bod-container {
		width: 60%;
		margin-left: auto;
		margin-right: auto;
		text-align: center;
		overflow: hidden;
	}

	.bod-member {
		text-align: left;
		margin-bottom: 35px;
		padding: 20px;
	}

	.member-name {
		text-transform: uppercase;
		font-weight: bold;
		margin-top: 10px;
	}

	.member-title {
		font-size: 12px;
		margin-top: 5px;
		margin-bottom: 10px;
	}

	.popup-text a {
		text-decoration: none;
		color: orange;
	}

	.read-more-text {
		border: 1px solid orange;
		color: orange;
		padding: 5px 10px;
		border-radius: 5px;
	}

	.content-text {
		text-align: justify;
		padding: 10px;
		background: white;
		border-radius: 4px;
	}

	.toggle {
		width: 376px;
	}

	.btn {
		width: 100%;
	}

	.close-btn {
		position: absolute;
		left: 88%;
	}

	.bod-member img {
		width: 100%;
	}

	.bod-member-name {
		width: 100%;
		text-align: center;
	}

	.bod-member-title {
		width: 100%;
		text-align: center;
		font-size: 12px;
		padding-bottom: 10px;
		border-bottom: 1px solid orange;
		margin-bottom: 10px;
	}

	.bod-member-content {
		font-size: 12px;
	}

	@media screen and (max-width: 1024px) {
		.bod-container {
			width: 75%;
		}
	}

	@media screen and (max-width: 768px) {
		.bod-container {
			width: 50%;
		}

		.bod-member {
			width: 100%;
		}

		.close-btn {
			left: 89%;
		}

		.toggle {
			width: 376px;
		}
	}

	@media screen and (max-width: 425px) {
		.bod-container {
			width: 90%;
		}

		.bod-member img {
			width: 100%;
		}

		.toggle {
			width: 100%;
		}

		.close-btn {
			width: 33px !important;
			height: 33px;
			left: 86%;
		}

		.content-text img {
			float: none;
			width: 100%;
			padding: 0;
			margin-bottom: 10px;
		}
	}

	@media screen and (max-width: 320px) {
		.close-btn {
			left: 80%;
		}
	}

	.fancybox-inner::-webkit-scrollbar {
		width: 0px;
		/* remove scrollbar space */
		background: transparent;
		/* optional: just make scrollbar invisible */
	}

	/* optional: show position indicator in red */
	.fancybox-inner::-webkit-scrollbar-thumb {
		background: #FF0000;
	}
</style>

<script>



	$(document).ready(function () {
		$(".fancybox").fancybox();
		$(".forceClose").click(function () {

			$.fancybox.close();
		});

	});


</script>
<div id="container">
	<div>
		<img src="images/head_aboutUs.png" width="100%">
	</div>
</div>
<div id="content">

	<p class="sitemap">
		ABOUT US <img alt="arrow_icon" src="images/icon/arrow1.png" style="padding: 7px;"> </a>
		<font style="color: #F8931F;">BOARD OF
			DIRECTORS</font>
	</p>

</div>
<div class="content">


	<!-- 		BOARD OF DIRECTORS START HERE  -->
	<div class="container" style="min-height:500px;">
		<div class="row" style="max-width: 800px; margin: auto;">
			<h2>This webpage is temporarily under maintenance.</h2>
		</div>
	</div>


	<div class="container" style="display:none;">
		<div class="row" style="max-width: 800px; margin: auto;">


			<!-- 			MEMBERS -->
			<div class="col-md-6 bod-member">
				<img src="images/bod/DATUK-ANUAR-BIN-AHMAD-.png">
				<div class="member-name">DATUK ANUAR BIN AHMAD</div>
				<div class="member-title">
					<i>Independent Non-Executive Chairman</i>
				</div>
				<div class="popup-text">
					<a href="#bod9" class="fancybox read-more-text"><b>Read More</b></a>
				</div>
			</div>

			<!-- 			MEMBERS -->
			<div class="col-md-6 bod-member">
				<img src="images/bod/DATO-SIEW-KA-WEI-.png">
				<div class="member-name">DATO&rsquo; SIEW KA WEI</div>
				<div class="member-title">
					<i>Group Managing Director</i>
				</div>
				<div class="popup-text">
					<a href="#bod2" class="fancybox read-more-text"><b>Read More</b></a>
				</div>
			</div>

			<!-- 			MEMBERS -->
			<div class="col-md-6 bod-member">
				<img src="images/bod/EDMOND-CHEAH-SWEE-LENG-.png">
				<div class="member-name">EDMOND CHEAH SWEE LENG</div>
				<div class="member-title">
					<i> Non-Independent Non-Executive Director</i>
				</div>
				<div class="popup-text">
					<a href="#bod4" class="fancybox read-more-text"><b>Read More</b></a>
				</div>
			</div>


			<!-- 			MEMBERS -->
			<div class="col-md-6 bod-member">
				<img src="images/bod/KHAMIS-BIN-AWAL-.png">
				<div class="member-name">KHAMIS BIN AWAL</div>
				<div class="member-title">
					<i> Non-Independent Non-Executive Director</i>
				</div>
				<div class="popup-text">
					<a href="#bod6" class="fancybox read-more-text"><b>Read More</b></a>
				</div>
			</div>

			<!-- 			MEMBERS -->
			<div class="col-md-6 bod-member">
				<img src="images/bod/linseeyan.png">
				<div class="member-name">TAN SRI DATO&rsquo; DR LIN SEE YAN</div>
				<div class="member-title">
					<i> Non-Independent Non-Executive Director</i>
				</div>
				<div class="popup-text">
					<a href="#linseeyan" class="fancybox read-more-text"><b>Read More</b></a>
				</div>
			</div>
			<div class="col-md-6 bod-member">
				<img src="images/bod/joanne.png">
				<div class="member-name">DATIN JOANNE MARIE LOPEZ</div>
				<div class="member-title">
					<i> Independent Non-Executive Director</i>
				</div>
				<div class="popup-text">
					<a href="#joanne" class="fancybox read-more-text"><b>Read More</b></a>
				</div>
			</div>





		</div>
	</div>


	<!-- content 9 -->
	<div id="bod9" style="display: none;" class="content-text">


		<br>
		<div class="toggle">
			<img src="images/bod/DATUK-ANUAR-BIN-AHMAD-.png" class="center-block" alt="Image"> <br>
			<div class="bod-member-name">
				<b>DATUK ANUAR BIN AHMAD</b>
			</div>

			<div class="bod-member-title">
				<i>MALAYSIAN / MALE / AGE 70 <br />Independent Non-Executive
					Chairman
				</i>
			</div>

			<div class="bod-member-content">
				<p>Joined the Board as Independent Non-Executive Director on 14 August 2018. He was re-designated as
					Independent Non-Executive Chairman on 16 January 2020. He is currently a member of the Audit
					Committee and a member of the Remuneration and Nomination Committee.</p>

				<p>Datuk Anuar graduated in 1977 with a Bachelor of Science (Econs) from the London School of Economics
					and Political Science, University of London, United Kingdom.</p>

				<p>Datuk Anuar started his career in 1977 with Petroliam Nasional Berhad (&ldquo;PETRONAS&rdquo;).
					During his 36 years of service with the PETRONAS Group, he held various senior managerial and
					leadership positions in marketing, trading, corporate planning and human resource management until
					his retirement in April 2014 where his last position held was the Executive Vice President of Gas
					and Power Business.</p>

				<p>During his stint with PETRONAS Group, Datuk Anuar was appointed as the Managing Director and Chief
					Executive Officer in PETRONAS Dagangan Berhad from 1998 to 2002. He was also a member of PETRONAS
					Management Committee and member of PETRONAS board from 2002 to April 2014. He also sat on the board
					of various companies within PETRONAS Group.</p>

				<p>In 1997, between his years of service with the PETRONAS Group, Datuk Anuar underwent a 3-month
					business management course under the Advanced Management Program at Harvard Business School.</p>

				<p>Presently, Datuk Anuar is an Independent Non-Executive Chairman of Ancom Nylex Berhad,
					Non-Independent Non-Executive Director, Chairman of PETRONAS Dagangan Berhad, and Independent
					Non-Executive Director of Kumpulan FIMA Berhad, all of which are companies listed on Bursa Malaysia
					Securities Berhad, and Chairman of FIMA Bulking Services Berhad. Datuk Anuar also holds
					directorships in a few private companies including Nylex Holdings Sdn. Bhd, a subsidiary of Ancom
					Nylex Berhad.</p>
			</div>


		</div>
		<!-- content 9 end -->

		<!-- content 2 -->
		<div id="bod2" style="display: none;" class="content-text">

			<br>
			<div class="toggle">
				<img src="images/bod/DATO-SIEW-KA-WEI-.png" class="center-block" alt="Image"> <br>
				<div class="bod-member-name">
					<b>DATO&rsquo; SIEW KA WEI</b>
				</div>

				<div class="bod-member-title">
					<i>MALAYSIAN / MALE / AGE 68<br /> Group Managing Director
					</i>
				</div>

				<div class="bod-member-content">
					<p>Joined the Board as Non-Independent Non-Executive Director on 12 October 1999. He became the
						Group Managing Director on 29 January 2002.</p>

					<p>Dato&rsquo; Siew received his secondary and tertiary education in the United Kingdom, first
						studying in Marlborough College and then completed his tertiary education at Imperial College,
						London, United Kingdom. He received his Bachelor of Science (Hons) Degree in Chemical
						Engineering and his Masters of Science (MSc) degree in Operational Research at Imperial College,
						graduated in 1978.</p>

					<p>Dato&rsquo; Siew has extensive working experience in the field of petrochemicals locally and
						internationally for more than 40 years.</p>

					<p>Dato&rsquo; Siew was a very active member of the Young Presidents&rsquo; Organization
						(&ldquo;YPO&rdquo;) from 1993 until 2006. He was Chairman of the Malaysian Chapter of YPO and
						was Co-Chairman of the first Regional Conference in Kuala Lumpur in 1998. He became a member of
						the International Board of YPO in 2000 and served until 2003. During his tenure he was Chairman
						of YPO&rsquo;s Global Leadership Congress in Beijing in 2003. He was also a former President of
						the Imperial College Alumni of Malaysia and a former Governor of the Board of Governors of
						Marlborough College of Malaysia.</p>

					<p>Currently, Dato&rsquo; Siew is also the Executive Vice Chairman of Ancom Nylex Berhad and
						Executive Vice Chairman of Ancom Logistics Berhad, both of which are listed on the Bursa
						Malaysia Securities Berhad.</p>

					<p>Dato&rsquo; Siew is a substantial shareholder of the Company by virtue of his direct and indirect
						interest in Ancom Nylex Berhad, the holding company of the Company, and his direct and indirect
						interest in the Company.</p>
				</div>
				

			</div>
		</div>
		<!-- content 2 end -->



		<!-- content 4 -->
		<div id="bod4" style="display: none;" class="content-text">


			<br>
			<div class="toggle">
				<img src="images/bod/EDMOND-CHEAH-SWEE-LENG-.png" class="center-block" alt="Image"> <br>
				<div class="bod-member-name">
					<b>EDMOND CHEAH SWEE LENG</b>
				</div>

				<div class="bod-member-title">
					<i>MALAYSIAN / MALE / AGE 70<br />Non-Independent Non-Executive
						Director
					</i>
				</div>

				<div class="bod-member-content">
					<p>Joined the Board as Independent Non-Executive Director on 26 August 2005. He was redesignated as
						Non-Independent Non-Executive Director on 28 June 2023. He is currently a member of Audit
						Committee and a member of Remuneration and Nomination Committee.</p>

					<p>Mr Cheah is a Chartered Accountant by profession and a member of the Malaysian Institute of
						Accountants (&ldquo;MIA&rdquo;) and Institute of Chartered Accountants, England & Wales
						(&ldquo;ICAEW&rdquo;). He is also a Certified Financial Planner (&ldquo;CFP&rdquo;).</p>

					<p>Mr Cheah started his career as an Audit Manager with a professional accounting firm in London. He
						was later the Manager in charge of portfolio investment in a merchant bank in Malaysia and
						subsequently in charge of the corporate planning and investment division of a public listed
						company in Malaysia. Mr Cheah was formerly the Chief Executive Officer/Executive Director and a
						member of the Investment Committee of Public Mutual Berhad. He was also a Council Member and the
						Chairman of the Secretariat of the Federation of Investment Managers Malaysia
						(&ldquo;FIMM&rdquo;); a former Task Force Member on Islamic Finance for the Labuan Offshore
						Financial Services Authority (&ldquo;LOFSA&rdquo;); a former member on the Securities Market
						Consultation Panel in Bursa Malaysia Securities Berhad and a founder member and a past President
						of the Financial Planning Association of Malaysia (&ldquo;FPAM&rdquo;) and the Treasurer for the
						Society for the Prevention of Cruelty to Animals (&ldquo;SPCA&rdquo;).</p>

					<p>Mr Cheah is currently the Director of Manulife Investment Management (M) Berhad and Manulife
						Insurance Labuan Limited; the Chairman of Adventa Berhad, a company listed on Bursa Malaysia
						Securities Berhad.</p>
				</div>



			</div>
			<!-- content 4 end -->


			<!-- content 6 -->
			<div id="bod6" style="display: none;" class="content-text">
				<br>
				<div class="toggle">
					<img src="images/bod/KHAMIS-BIN-AWAL-.png" class="center-block" alt="Image"> <br>
					<div class="bod-member-name">
						<b>KHAMIS BIN AWAL</b>
					</div>

					<div class="bod-member-title">
						<i>MALAYSIAN / MALE / AGE 76<br />Non-Independent Non-Executive
							Director
						</i>
					</div>

					<div class="bod-member-content">
						<p>Joined the Board as Independent Non-Executive Director on 9 April 2012. He was redesignated
							as Non-Independent Non-Executive Director on 28 October 2021.</p>

						<p>Encik Khamis graduated with a Bachelor of Science in Agriculture in 1972 from the University
							of Western Australia, Perth.</p>

						<p>Encik Khamis has worked in various capacities after his graduation including working as an
							Area Manager in Associated Tractors Sdn Bhd, a subsidiary of Tractors Malaysia Berhad;
							Divisional Manager in Malaysian International Shipping Corporation Berhad and Executive
							Director in Ancom Berhad (now known as Ancom Nylex Berhad). He started his own business in
							1996 and became the Managing Director of Warisan Tankers Sdn Bhd, a brokerage company until
							he retired in 2010.</p>

						<p>Encik Khamis has no directorships in other public companies and listed issuers.</p>
					</div>


				</div>
				<!-- content 6 end -->



				<!-- content 10 -->
				<div id="linseeyan" style="display: none;" class="content-text">


					<br>
					<div class="toggle">
						<img src="images/bod/linseeyan.png" class="center-block" alt="Image"> <br>
						<div class="bod-member-name">
							<b>TAN SRI DATO&rsquo; DR LIN SEE-YAN</b>
						</div>

						<div class="bod-member-title">
							<i>MALAYSIAN / MALE / AGE 84<br />Non-Independent Non-Executive
								Director
							</i>
						</div>

						<div class="bod-member-content">
							<p>Joined the Board as Independent Non-Executive Director on 2 December 2019. He was
								redesignated as Non-Independent Non-Executive Director on 28 June 2023.</p>

							<p>Tan Sri Dato&rsquo; Dr Lin is an independent strategic and financial consultant; a
								British Chartered Scientist and a UK Chartered Statistician. He received three degrees
								from Harvard University, including a PhD in Economics. He is an Eisenhower Fellow and a
								Fellow of the IMF Institute in Washington DC, Royal Statistical Society, London, Asian
								Institute of Chartered Bankers, Malaysian Insurance Institute (Hon.), Malaysian
								Institute of Management and the Malaysian Economic Association. He is also a
								Distinguished Fellow of the Institute of Strategic and International Studies, and
								Research Professor at Sunway University.</p>

							<p>He has a long and distinguished history of service in the government and private sectors.
								He was Chairman/President and Chief Executive Officer of the Pacific Bank Group and, for
								14 years previously, Deputy Governor of Bank Negara Malaysia, having been a central
								banker for 34 years. Tan Sri Dato&rsquo; Dr Lin continues to serve the public as a
								member of key steering committees at the Ministry of Higher Education; a member of the
								Asian Shadow Financial Regulatory Committee; Governor of the Asian Institute of
								Management, Manila; Chairman Emeritus of the Harvard Graduate School Alumni Council at
								Harvard University in Cambridge, USA; President of the Harvard Club of Malaysia; and
								Economic Advisor to the Associated Chinese Chambers of Commerce and Industry of
								Malaysia.</p>

							<p>Tan Sri Lin is currently a Non-Independent Non-Executive Director of Wasco Berhad, a
								company listed on the Main Market of Bursa Malaysia Securities Berhad.</p>
						</div>



					</div>
					<!-- content 10 end -->

				</div>
				<!-- content 11 -->
				<div id="joanne" style="display: none;" class="content-text">


					<br>
					<div class="toggle">
						<img src="images/bod/joanne.png" class="center-block" alt="Image"> <br>
						<div class="bod-member-name">
							<b>DATIN JOANNE MARIE LOPEZ</b>
						</div>

						<div class="bod-member-title">
							<i>MALAYSIAN / FEMALE / AGE 58<br />Independent Non-Executive
								Director
							</i>
						</div>

						<div class="bod-member-content">
							<p>Joined the Board as Independent Non-Executive Director on 30 March 2023. She is currently
								Chairman of the Audit Committee and Chairman of the Remuneration and Nomination
								Committee.</p>

							<p>Datin Joanne graduated with a Bachelor of Economics (Hons) majoring in Applied Economics
								from University of Malaya.</p>

							<p>Datin Joanne has more than 30 years of experience in the asset management industry. Her
								last position was the Chief Investment Officer of Hong Leong Assurance Berhad
								(&ldquo;HLA&rdquo;) where she was managing more than RM20 billion of funds for both the
								conventional and takaful portfolios for HLA and the Hong Leong group.</p>

							<p>Datin Joanne began her career as an Investment Analyst at a merchant bank in Malaysia in
								1991 where she occupied various senior positions thereafter, the last being the Head of
								Asset Management. She was in institutional broking in BBMB Securities Berhad from 1999
								to 2000 before managing the equity funds of Manulife Insurance Malaysia Berhad from 2000
								to 2006. Her last role was as Chief Investment Officer of HLA from 2006 to 2022.</p>

							<p>Currently, Datin Joanne is an Independent Non-Executive Director of Ancom Logistics
								Berhad, a subsidiary of Ancom Nylex Berhad, both of which are listed on the Bursa
								Malaysia Securities Berhad and an Independent Non-Executive Director of Malaysian
								Reinsurance Berhad.</p>
						</div>




					</div>
					<!-- content 11 end -->

				</div>
			</div>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>