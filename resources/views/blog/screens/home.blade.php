@extends('blog.layout.app')
@section('blog')
<!-- Hero section -->
    <section id="top_section" class="banner_main">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div id="myCarousel" class="hero-section carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                            <li data-target="#myCarousel" data-slide-to="1"></li>
                            <li data-target="#myCarousel" data-slide-to="2"></li>
                        </ol>

                        <div class="carousel-inner">
                            <div class="hero-item carousel-item active">
                                <div class="container-fluid">
                                    <div class="carousel-caption relative">
                                        <div class="row d_flex">
											<div class="col-md-6 hero-text">
												<h2>Enjoy Crypto <br>beyond <span>Trading</span></h2>
												<h4>Alpha folix X is where cutting-edge technology, global markets, and expert insights come together to empower your financial journey with confidence and control.
												</h4>
												<a href="/registration" class="site-btn sb-gradients mt-3">Open Account</a>
											</div>

                                            <div class="col-md-6 wow fadeInUp mb-4">
												<img src="{{ asset('blog/img/laptop.png') }}" alt="" srcset="">
											</div>


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="hero-item carousel-item">
                                <div class="container-fluid">
                                    <div class="carousel-caption relative">
                                        <div class="row d_flex">
											<div class="col-md-6 hero-text">
												<h2>Investing you can trust</h2>
												<h4>Alphafolio x is  is a global electronic broker that serves individual investors, hedge funds, proprietary trading groups, registered investment advisors and introducing brokers.</h4>
												<a href="/registration" class="site-btn sb-gradients mt-3">Open Account</a>
											</div>

                                            <div class="col-md-6 wow fadeInUp mb-4">
												<img src="{{ asset('blog/img/monitor2.png') }}" alt="" srcset="">
											</div>


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="hero-item carousel-item">
                                <div class="container-fluid">
                                    <div class="carousel-caption relative">
                                        <div class="row d_flex">
											<div class="col-md-6 hero-text">
												<h2>Secure and <br>easy way <span>to Trade</span></h2>
												<h4>With our expert trading software, affordable trading fees, and thin margins, you can stay ahead of the curve in futures trading.</h4>
												<a href="/registration" class="site-btn sb-gradients mt-3">Open Account</a>
											</div>

                                            <div class="col-md-6 wow fadeInUp mb-4">
												<img src="{{ asset('blog/img/hero-img.png') }}" alt="" srcset="">
											</div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero section end -->


	<!-- About section -->
	<section class="about-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-6 about-text">
					<h2>About AlphaFolio X</h2>
					<h5>Alphafolio X has been recognized by some of the most respected experts in the financial industry for its innovation and performance. With a growing global presence, it proudly serves over 800,000 clients spanning more than 150 countries, reflecting the trust and confidence investors place in it's platform.</h5>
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
					<a href="/registration" class="site-btn sb-gradients sbg-line mt-5">Sign Up Now</a>
				</div>
			</div>
			<div class="about-img">
				<img src="{{ asset('blog/img/about-img.png') }}" alt="">
			</div>
		</div>
	</section>
	<!-- About section end -->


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


	<!-- Process section -->
	<section class="process-section spad">
		<div class="container">
			<div class="section-title text-center">
				<h2>Get Started With AlphaFolio <span>X</span></h2>
				<p>Using AlphaFolio X is as simple as these 3 steps</p>
			</div>
			<div class="row">
				<div class="col-md-4 process">
					<div class="process-step">
						<figure class="process-icon">
							<img src="{{ asset('blog/img/process-icons/1.png') }}" alt="#">
						</figure>
						<h4>Create an account</h4>
						<p>Sign up for a free account on our website with your correct information.</p>
					</div>
				</div>
				<div class="col-md-4 process">
					<div class="process-step">
						<figure class="process-icon">
							<img src="{{ asset('blog/img/process-icons/2.png') }}" alt="#">
						</figure>
						<h4>Fund your account</h4>
						<p>Link your bank account and add money with your preferred payment method. </p>
					</div>
				</div>
				<div class="col-md-4 process">
					<div class="process-step">
						<figure class="process-icon">
							<img src="{{ asset('blog/img/process-icons/3.png') }}" alt="#">
						</figure>
						<h4>Enjoy</h4>
						<p>Experience limitless banking on our website. </p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Process section end -->

	<section class="gtco-features spad gradient-bg">
		<div class="container-fluid" id="about">
			<div class="container">
				<div class="row">
					<div class="col-lg-4">
						<h2> Explore the Packages
							we Offer for you </h2>
						<p>No matter where you are on your crypto journey, we’ve got a plan that fits you. From beginners taking their first steps to pro traders managing large portfolios, our customizable packages are designed to meet your unique needs.</p>
						<a href="/pricing" class="site-btn sb-solid">Explore More Plans <i class="fa fa-angle-right" aria-hidden="true"></i></a>
					</div>

					<div class="col-lg-8">
						<div class="row pricing-table">
							<div class="col">
								<div class="ptable-item">
									<div class="ptable-single">
									  <div class="ptable-header">
										<div class="ptable-title">
										  <h2>Gold</h2>
										</div>
										<div class="ptable-price">
										  <h2><small>$</small>1,000</h2>
										</div>
									  </div>
									  <div class="ptable-body">
										<div class="ptable-description">
										  <ul>
											<li>Principal returns on maturity</li>
											<li>Professional Charts</li>
											<li>24/7 Support</li>
											<li>Trading Alerts</li>
											<li>$1,000 Minimum Deposit</li>
											<li>$4,999 Maximum Deposit</li>
										  </ul>
										</div>
									  </div>
									</div>
								</div>

								<div class="ptable-item">
									<div class="ptable-single">
									  <div class="ptable-header">
										<div class="ptable-title">
										  <h2>Silver</h2>
										</div>
										<div class="ptable-price">
										  <h2><small>$</small>5,000</h2>
										</div>
									  </div>
									  <div class="ptable-body">
										<div class="ptable-description">
										  <ul>
											<li>Principal returns on maturity</li>
											<li>Professional Charts</li>
											<li>24/7 Support</li>
											<li>Trading Alerts</li>
											<li>$5,000 Minimum Deposit</li>
											<li>$9,999 Maximum Deposit</li>
										  </ul>
										</div>
									  </div>
									</div>
								</div>
							</div>

							<div class="col">
								<div class="ptable-item featured-item">
									<div class="ptable-single">
										<div class="ptable-header">
										  <div class="ptable-title">
											<h2>Platinum</h2>
										  </div>
										  <div class="ptable-price">
											<h2><small>$</small>10,000</h2>
										  </div>
										</div>
										<div class="ptable-body">
										  <div class="ptable-description">
											<ul>
											  <li>Principal returns on maturity</li>
											  <li>Professional Charts</li>
											  <li>24/7 Support</li>
											  <li>Trading Alerts</li>
											  <li>$10,000 Minimum Deposit</li>
											  <li>$49,999 Maximum Deposit</li>
											</ul>
										  </div>
										</div>
									</div>
								</div>

								<div class="ptable-item featured-item">
									<div class="ptable-single">
										<div class="ptable-header">
										  <div class="ptable-title">
											<h2>Ultimate</h2>
										  </div>
										  <div class="ptable-price">
											<h2><small>$</small>50,000</h2>
										  </div>
										</div>
										<div class="ptable-body">
										  <div class="ptable-description">
											<ul>
											  <li>Principal returns on maturity</li>
											  <li>Professional Charts</li>
											  <li>24/7 Support</li>
											  <li>Trading Alerts</li>
											  <li>$50,000 Minimum Deposit</li>
											  <li>Unlimited Maximum Deposit</li>
											</ul>
										  </div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>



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
							<div class="author-avatar set-bg" data-setbg="{{ asset('blog/img/review/3.jpg') }}"></div>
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

	<!-- Blog section -->
	<section class="blog-section spad">
		<div class="container">
			<div class="section-title text-center">
				<h2>Latest News</h2>
				<p>Bitcoin is the simplest way to exchange money at very low cost.</p>
			</div>
			<div class="row">
				<!-- blog item -->
				<div class="col-md-4">
					<div class="blog-item">
						<figure class="blog-thumb">
							<img src="{{ asset('blog/img/blog/1.jpg') }}" alt="">
						</figure>
						<div class="blog-text">
							<h4 class="blog-title"><a href="">Coinbase to Reopen the GDAX Bitcoin Cash-Euro Order Book</a></h4>
							<div class="post-meta">
								<a href="/single-blog" class="site-btn sb-gradients">Read More <i class="fa fa-angle-right" aria-hidden="true"></i></a>
							</div>
						</div>
					</div>
				</div>
				<!-- blog item -->
				<div class="col-md-4">
					<div class="blog-item">
						<figure class="blog-thumb">
							<img src="{{ asset('blog/img/blog/2.jpg') }}" alt="">
						</figure>
						<div class="blog-text">
							<h4 class="blog-title"><a href="">Blockchain Rolls Out Trading Feature for 22 States in the U.S</a></h4>
							<div class="post-meta">
								<a href="/single-blog" class="site-btn sb-gradients">Read More <i class="fa fa-angle-right" aria-hidden="true"></i></a>
							</div>
						</div>
					</div>
				</div>
				<!-- blog item -->
				<div class="col-md-4">
					<div class="blog-item">
						<figure class="blog-thumb">
							<img src="{{ asset('blog/img/blog/3.jpg') }}" alt="">
						</figure>
						<div class="blog-text">
							<h4 class="blog-title"><a href="">This Week in Bitcoin: Up, Down and Sideways</a></h4>
							<div class="post-meta">
								<a href="/single-blog" class="site-btn sb-gradients">Read More <i class="fa fa-angle-right" aria-hidden="true"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Blog section end -->
@endsection
