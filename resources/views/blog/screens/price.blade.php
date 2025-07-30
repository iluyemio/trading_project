@extends('blog.layout.app')
@section('blog')


	<!-- Page info section -->
	<section class="page-info-section">
		<div class="container">
			<h2>Our Pricing</h2>
			<div class="site-beradcamb">
				<a href="/">Home</a>
				<span><i class="fa fa-angle-right"></i> Pricing</span>
			</div>
		</div>
	</section>
	<!-- Page info end -->


	<!-- Process section -->
	<section class="process-section spad gradient-bg">
		<div class="container">
			<div class="section-title text-center">
				<h2 class="text-white">AlphaFolio <span>X</span> Pricing</h2>
				<p class="text-white">Plans for every level of ambition. Explore the packages we offer for you</p>
			</div>

			<div class="row pricing-table">
				<div class="col-lg-4 col-md-6 ptable-item">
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
					  <div class="ptable-footer">
						<a href="/registration" class="site-btn sb-gradients">Get Started <i class="fa fa-angle-right" aria-hidden="true"></i></a>
					  </div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6 ptable-item">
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
					  <div class="ptable-footer">
						<a href="/registration" class="site-btn sb-gradients">Get Started <i class="fa fa-angle-right" aria-hidden="true"></i></a>
					  </div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6 ptable-item featured-item">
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

						<div class="ptable-footer">
							<a href="/registration" class="site-btn sb-gradients">Get Started <i class="fa fa-angle-right" aria-hidden="true"></i></a>
						  </div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6 ptable-item featured-item">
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

						<div class="ptable-footer">
							<a href="/registration" class="site-btn sb-gradients">Get Started <i class="fa fa-angle-right" aria-hidden="true"></i></a>
						  </div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Process section end -->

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


	<!-- Process section -->
	<section class="process-section spad">
		<div class="container">
			<div class="section-title text-center">
				<h2>Get Started Today With AlphaFolio <span>X</span></h2>
				<p class="mb-4">Open account for free and start trading your favorite Cryptocurrency!</p>
				<a href="/registration" class="site-btn sb-gradients">Sign Up Now <i class="fa fa-angle-right" aria-hidden="true"></i></a>
			</div>
		</div>
	</section>
	<!-- Process section end -->


@endsection
