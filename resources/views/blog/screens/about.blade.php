@extends('blog.layout.app')
@section('blog')


	<!-- Page info section -->
	<section class="page-info-section">
		<div class="container">
			<h2>About Us</h2>
			<div class="site-beradcamb">
				<a href="/">Home</a>
				<span><i class="fa fa-angle-right"></i> About Us</span>
			</div>
		</div>
	</section>
	<!-- Page info end -->


	<!-- About section -->
	<section class="about-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-6 about-text">
					<h2>About AlphaFolio X</h2>
					<h5>Alphafolio X has been recognized by some of the most respected experts in the financial industry for its innovation and performance. With a growing global presence, it proudly serves over 800,000 clients spanning more than 150 countries, reflecting the trust and confidence investors place in it's platform.</h5>
					<div class="wow fadeInUp">
						<div class="border rounded p-4">
							<nav>
								<div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
									<button class="nav-link fw-semi-bold active" id="nav-buy-tab" data-bs-toggle="tab" data-bs-target="#nav-buy" type="button" role="tab" aria-controls="nav-story" aria-selected="true">About Us</button>
									<button class="nav-link fw-semi-bold" id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission" type="button" role="tab" aria-controls="nav-mission" aria-selected="false">Our Mission</button>
									<button class="nav-link fw-semi-bold" id="nav-vision-tab" data-bs-toggle="tab" data-bs-target="#nav-vision" type="button" role="tab" aria-controls="nav-vision" aria-selected="false">Our Vision</button>

								</div>
							</nav>
							<div class="tab-content" id="nav-tabContent">
								<div class="tab-pane fade show active" id="nav-buy" role="tabpanel" aria-labelledby="nav-buy-tab">
									<p>AlphaFolio X is a platform where individuals can trade and manage cryptocurrencies, and digital assets conveniently. We offer a trusted platform for cryptocurrency transactions.
									</p>
								</div>
								<div class="tab-pane fade" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
									<p class="mb-0">
										Our mission is to leverage use of the blockchain and other frontier technologies to solve problems in society.</p>
								</div>
								<div class="tab-pane fade" id="nav-vision" role="tabpanel" aria-labelledby="nav-vision-tab">
									<p>At AlphaFolio X, we have a vision: to be the infrastructure for blockchain payments across emerging markets.</p>
								</div>
							</div>
						</div>
					</div>
					<a href="/sign-in" class="site-btn sb-gradients sbg-line mt-5">Sign Up Now</a>
				</div>
			</div>
			<div class="about-img">
				<img src="{{ asset('blog/img/about-img.png') }}" alt="">
			</div>
		</div>
	</section>
	<!-- About section end -->


	<!-- Fact section -->
	<section class="fact-section gradient-bg">
		<div class="container">
			<div class="row">

				<div class="col-sm-6 col-md-6 col-lg-4">
					<div class="fact">
						<h2>12K</h2>
						<p>Transactions  <br> per hour</p>
						<i class="ti-panel"></i>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-4">
					<div class="fact">
						<h2>5B</h2>
						<p>Largest <br> Transactions</p>
						<i class="ti-stats-up"></i>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-4">
					<div class="fact">
						<h2>5+</h2>
						<p>Years <br> of Experience</p>
						<i class="ti-user"></i>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Fact section end -->


	<!-- Team section -->
	<section class="team-section">
		<div class="responsive-container-block outer-container">
			<div class="responsive-container-block inner-container">
			  <div class="responsive-cell-block wk-tab-12 wk-mobile-12 wk-desk-4 wk-ipadp-5 content-container">
				<div class="content-box">
				  <h2 class="section-head">
					Meet Our Team
				  </h2>
				  <p class="text-blk section-body">
					Our experts in the field of crypto currency can always help you with any of your questions!
				  </p>
				</div>
			  </div>
			  <div class="responsive-cell-block wk-ipadp-6 wk-tab-12 wk-mobile-12 wk-desk-8 team-cards-outer-container">
				<div class="responsive-container-block team-cards-inner-container">
				  <div class="responsive-cell-block wk-mobile-12 wk-ipadp-10 wk-tab-8 wk-desk-6 card-container">
					<div class="card">
					  <div class="img-box">
						<img class="person-img" src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/person1.png">
					  </div>
					  <div class="card-content-box">
						<p class="text-blk person-name">
							Tom Binegar
						</p>
						<p class="text-blk person-info">
							Business Development
						</p>
					  </div>
					</div>
				  </div>
				  <div class="responsive-cell-block wk-mobile-12 wk-ipadp-10 wk-tab-8 wk-desk-6 card-container">
					<div class="card">
					  <div class="img-box">
						<img class="person-img" src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/person2.png">
					  </div>
					  <div class="card-content-box">
						<p class="text-blk person-name">
							Jackson Nash
						</p>
						<p class="text-blk person-info">
							Marketing Director
						</p>
					  </div>
					</div>
				  </div>
				  <div class="responsive-cell-block wk-mobile-12 wk-ipadp-10 wk-tab-8 wk-desk-6 card-container">
					<div class="card">
					  <div class="img-box">
						<img class="person-img" src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/person3.png">
					  </div>
					  <div class="card-content-box">
						<p class="text-blk person-name">
							Melissa Barth
						</p>
						<p class="text-blk person-info">
							Product Manager
						</p>
					  </div>
					</div>
				  </div>
				  <div class="responsive-cell-block wk-mobile-12 wk-ipadp-10 wk-tab-8 wk-desk-6 card-container">
					<div class="card">
					  <div class="img-box">
						<img class="person-img" src="https://workik-widget-assets.s3.amazonaws.com/widget-assets/images/person4.png">
					  </div>
					  <div class="card-content-box">
						<p class="text-blk person-name">
							Katy Abrams
						</p>
						<p class="text-blk person-info">
							Head of Design
						</p>
					  </div>
					</div>
				  </div>
				</div>
			  </div>
			</div>
		</div>
	</section>
	<!-- Team section -->


	<!-- Features section -->
	<section class="features-section spad gradient-bg">
		<div class="container text-white">
			<div class="section-title text-center">
				<h2>Our Features</h2>
				<p>We offer the simplest ways to exchange money at very low cost.</p>
			</div>
			<div class="row">
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-mobile"></i>
					<div class="feature-content">
						<h4>Innovation</h4>
						<p>We believe that the future of finance is digital, and we are dedicated to providing cutting-edge tools, intuitive platforms, and intelligent trading solutions that empower users at every level. </p>

					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-shield"></i>
					<div class="feature-content">
						<h4>Safe & Secure</h4>
						<p>Our trading platform is built with advanced encryption, multi-layered authentication, and real-time threat monitoring to ensure your assets and data remain protected at all times.</p>

					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-wallet"></i>
					<div class="feature-content">
						<h4>Passion</h4>
						<p>We’re more than just a platform. We’re a movement fueled by a desire to empower individuals through decentralized finance.</p>

					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-headphone-alt"></i>
					<div class="feature-content">
						<h4>Experts Support</h4>
						<p>Having the right support makes all the difference. That’s why our brand is backed by a team of industry experts and dedicated professionals, ready to assist you every step of the way.</p>

					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-reload"></i>
					<div class="feature-content">
						<h4>Instant Exchange</h4>
						<p>With our instant exchange feature, you can swap your favorite cryptocurrencies in seconds—no delays, no complications.</p>

					</div>
				</div>
				<!-- feature -->
				<div class="col-md-6 col-lg-4 feature">
					<i class="ti-panel"></i>
					<div class="feature-content">
						<h4>Recuring Buys</h4>
						<p>Whether daily, weekly, or monthly, you can schedule automatic crypto purchases and build your portfolio over time—hands-free and hassle-free.</p>

					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Features section end -->


	<!-- Review section -->
	<section class="review-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 push-8">
					<img src="{{ asset('blog/img/quote.png') }}" alt="" class="quote mb-5">
					<div class="review-text-slider owl-carousel">
						<div class="review-text">
							<p>"Bitcoin is exciting because it shows how cheap it can be. Bitcoin is better than currency in that you don’t have to be physically in the same place and, of course, for large transactions, currency can get pretty inconvenient.”</p>
						</div>
						<div class="review-text">
							<p>"Bitcoin is exciting because it shows how cheap it can be. Bitcoin is better than currency in that you don’t have to be physically in the same place and, of course, for large transactions, currency can get pretty inconvenient.”</p>
						</div>
						<div class="review-text">
							<p>"Bitcoin is exciting because it shows how cheap it can be. Bitcoin is better than currency in that you don’t have to be physically in the same place and, of course, for large transactions, currency can get pretty inconvenient.”</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 pr-0 pull-3">
					<div class="review-meta-slider owl-carousel pt-5">
						<div class="author-meta">
							<div class="author-avatar set-bg" data-setbg="{{ asset('blog/img/review/1.jpg') }}"></div>
							<div class="author-name">
								<h4>Aaron Ballance</h4>
								<p>Ceo Bitcoin</p>
							</div>
						</div>
						<div class="author-meta">
							<div class="author-avatar set-bg" data-setbg="{{ asset('blog/img/review/2.jpg') }}"></div>
							<div class="author-name">
								<h4>Jackson Nash</h4>
								<p>Head of Design</p>
							</div>
						</div>
						<div class="author-meta">
							<div class="author-avatar set-bg" data-setbg="{{ asset('img/review/3.jpg') }}"></div>
							<div class="author-name">
								<h4>Katy Abrams</h4>
								<p>Product Manager</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Review section end -->



@endsection
