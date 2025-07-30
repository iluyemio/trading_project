@extends('blog.layout.app')
@section('blog')
	<!-- Page info section -->
	<section class="page-info-section">
		<div class="container">
			<h2>News</h2>
			<div class="site-beradcamb">
				<a href="index">Home</a>
				<span><i class="fa fa-angle-right"></i> News</span>
			</div>
		</div>
	</section>
	<!-- Page info end -->



	<!-- Blog section -->
	<section class="blog-page spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="row">
						<!-- blog item -->
						<div class="col-md-12">
							<div class="blog-item bi-feature">
								<figure class="blog-thumb">
									<img src="{{ asset('blog/img/blog/2.jpg') }}" alt="">
								</figure>
								<div class="blog-text">
									<!-- <div class="post-date">22 jan 2018</div> -->
									<h4 class="blog-title"><a href="//single-blog">This Week in Bitcoin: Up, Down and Sideways</a></h4>
									<div class="post-meta">
										<a href=""><span>by</span> Admin</a>
										<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
										<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
									</div>
									<p>Bitcoin is one of the most important inventions in all of human history. For the first time ever, anyone can send or receive any amount of money with anyone else, anywhere on the planet, conveniently and without restriction. It’s the dawn of a better, more free world.</p>
									<a href="/single-blog" class="readmore">Readmore <i class="fa fa-angle-double-right"> </i></a>
								</div>
							</div>
						</div>
						<!-- blog item -->
						<div class="col-md-6">
							<div class="blog-item">
								<figure class="blog-thumb">
									<img src="{{ asset('blog/img/blog/1.jpg') }}" alt="">
								</figure>
								<div class="blog-text">
									<!-- <div class="post-date">22 dec 2018</div> -->
									<h4 class="blog-title"><a href="/single-blog">Blockchain Rolls Out Trading Feature for 22 States in the U.S</a></h4>
									<div class="post-meta">
										<a href=""><span>by</span> Admin</a>
										<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
										<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
									</div>
								</div>
							</div>
						</div>
						<!-- blog item -->
						<div class="col-md-6">
							<div class="blog-item">
								<figure class="blog-thumb">
									<img src="{{ asset('blog/img/blog/3.jpg') }}" alt="">
								</figure>
								<div class="blog-text">
									<!-- <div class="post-date">28 aug 2018</div> -->
									<h4 class="blog-title"><a href="/single-blog">This Week in Bitcoin: Up, Down and Sideways</a></h4>
									<div class="post-meta">
										<a href=""><span>by</span> Admin</a>
										<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
										<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
									</div>
								</div>
							</div>
						</div>
						<!-- blog item -->
						<div class="col-md-6">
							<div class="blog-item">
								<figure class="blog-thumb">
									<img src="{{ asset('blog/img/blog/4.jpg') }}" alt="">
								</figure>
								<div class="blog-text">
									<!-- <div class="post-date">22 jan 2018</div> -->
									<h4 class="blog-title"><a href="/single-blog">Indians Expect Clarity on Bitcoin Taxes within Days</a></h4>
									<div class="post-meta">
										<a href=""><span>by</span> Admin</a>
										<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
										<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
									</div>
								</div>
							</div>
						</div>
						<!-- blog item -->
						<div class="col-md-6">
							<div class="blog-item">
								<figure class="blog-thumb">
									<img src="{{ asset('blog/img/blog/5.jpg') }}" alt="">
								</figure>
								<div class="blog-text">
									<!-- <div class="post-date">22 dec 2018</div> -->
									<h4 class="blog-title"><a href="/single-blog">Thailand Taking Steps to Regulate ICOs</a></h4>
									<div class="post-meta">
										<a href=""><span>by</span> Admin</a>
										<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
										<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
									</div>
								</div>
							</div>
						</div>
						<!-- blog item -->
						<div class="col-md-6">
							<div class="blog-item">
								<figure class="blog-thumb">
									<img src="{{ asset('blog/img/blog/6.jpg') }}" alt="">
								</figure>
								<div class="blog-text">
									<!-- <div class="post-date">22 jan 2018</div> -->
									<h4 class="blog-title"><a href="/single-blog">Discover Card’s 44 Million Customers Denied Crypto</a></h4>
									<div class="post-meta">
										<a href=""><span>by</span> Admin</a>
										<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
										<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
									</div>
								</div>
							</div>
						</div>
						<!-- blog item -->
						<div class="col-md-6">
							<div class="blog-item">
								<figure class="blog-thumb">
									<img src="{{asset('blog/img/blog/7.jpg')}}" alt="">
								</figure>
								<div class="blog-text">
									<!-- <div class="post-date">22 dec 2018</div> -->
									<h4 class="blog-title"><a href="/single-blog">Wall Street Price Manipulation? Go Long</a></h4>
									<div class="post-meta">
										<a href=""><span>by</span> Admin</a>
										<a href=""><i class="fa fa-heart-o"></i> 234 Likes</a>
										<a href=""><i class="fa fa-comments-o"></i> 08 comments</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6 sideber pt-5 pt-lg-0">
					<div class="widget-area">
						<h4 class="widget-title">News Letter</h4>
						<p>Receive our newsletter to stay on top of the latest posts.</p>
						<form class="widget-subscribe-from">
							<input type="text" placeholder="Enter your email">
							<button class="site-btn sb-full-- sb-gradients">Subscribe</button>
						</form>
					</div>
					<div class="widget-area">
						<div class="widget">
							<h4 class="widget-title">Categories</h4>
							<ul>
								<li class="mb-2">Prediction markets</li>
								<li class="mb-2">Storage</li>
								<li class="mb-2">Token exchange</li>
								<li class="mb-2">Computation</li>
								<li class="mb-2">Identity</li>
								<li class="mb-2">ICOs</li>
							</ul>
						</div>
						<div class="widget">
							<h4 class="widget-title">Popular Posts</h4>
							<ul class="popular-posts">
								<li>
									<h5><a href="">Lightning and Mainnet: A Look at the Protocol’s Hype, Trials, and Error</a></h5>
								</li>
								<li>
									<h5><a href="">This Week in Bitcoin: Japan Gets Goxxed and Iota Gets Into a Tangle</a></h5>
								</li>
								<li>
									<h5><a href="">Bitcoin Futures Report Shows Bullish Sentiment Is In the Air</a></h5>
								</li>
								<li>
									<h5><a href="">Why Venezuela’s New National Cryptocurrency El Petro Will Fail</a></h5>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Blog section end -->

@endsection
