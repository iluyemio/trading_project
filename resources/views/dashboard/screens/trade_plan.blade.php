@extends('dashboard.layout.app')
@section('dashboard')
    <div class="page-header">
        <h3 class="fw-bold mb-3">Welcome back, <span>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
        </h3>
    </div>

 <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">AlphaFolio <span>X</span> Pricing</div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="process-section spad gradient-bg">
                      <div class="container">
                        <div class="text-center">
                          <p class="">Plans for every level of ambition. Explore the packages we offer for you</p>
                        </div>

                        <div class="pricing-table">
                          <div class="col-lg-6 col-md-6 ptable-item">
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

                          <div class="col-lg-6 col-md-6 ptable-item">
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

                          <div class="col-lg-6 col-md-6 ptable-item featured-item">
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

                          <div class="col-lg-6 col-md-6 ptable-item featured-item">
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
            </div>
          </div>
@endsection
