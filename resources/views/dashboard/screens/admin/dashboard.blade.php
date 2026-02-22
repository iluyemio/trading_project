@extends('dashboard.layout.admin.dashboard.app')
@section('admin_dash')
 <div class="row">
            <!-- TradingView Widget BEGIN -->
            <div class="tradingview-widget-container">
              <div class="tradingview-widget-container__widget"></div>
              <div class="tradingview-widget-copyright"><a href="" rel="noopener nofollow" target="_blank"></a></div>
              <script type="text/javascript"
                src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
                  {
                    "symbols": [
                      {
                        "proName": "FOREXCOM:SPXUSD",
                        "title": "S&P 500 Index"
                      },
                      {
                        "proName": "FOREXCOM:NSXUSD",
                        "title": "US 100 Cash CFD"
                      },
                      {
                        "proName": "FX_IDC:EURUSD",
                        "title": "EUR to USD"
                      },
                      {
                        "proName": "BITSTAMP:BTCUSD",
                        "title": "Bitcoin"
                      },
                      {
                        "proName": "BITSTAMP:ETHUSD",
                        "title": "Ethereum"
                      }
                    ],
                      "showSymbolLogo": true,
                        "isTransparent": false,
                          "displayMode": "adaptive",
                            "colorTheme": "dark",
                              "locale": "en"
                  }
                </script>
            </div>
            <!-- TradingView Widget END -->
          </div>
          <!-- Platform Overview Start-->
          <div class="row">

            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-primary shadow-sm">
                  <i class="bi bi-people-fill"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text fw-bold">Total Users</span>
                  <span class="info-box-number">{{ $allUsers }}</span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-success shadow-sm">
                  <i class="bi bi-activity"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text fw-bold">Active Traders</span>
                  <span class="info-box-number">{{ $activeTraders }}</span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-warning shadow-sm">
                  <i class="bi bi-hourglass-top"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text fw-bold">Pending Verifications</span>
                  <span class="info-box-number">{{ $pendingVerification }}</span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-danger shadow-sm">
                  <i class="bi bi-stop-circle-fill"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text fw-bold">Suspended Accounts</span>
                  <span class="info-box-number">{{ $suspendedAcct }}</span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
          </div>
          <!-- Platform Overview End-->

          <!--begin::Live Market Trend-->
          <div class="row">
            <div class="col-md-12">
              <div class="card mb-4">
                <div class="card-header">
                  <h5 class="card-title fw-bold">Live Market Trend</h5>
                </div>
                <!-- /.card-header -->
                <div class="card-body mb-4">
                  <!--begin::Trend-->
                  <div class="row">
                    <div class="col-md-12" style="min-height: 400px;">
                      <div class="tradingview-widget-container">
                        <script type="text/javascript"
                          src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
                            {
                              "width": "100%",
                                "height": "100%",
                                  "currencies": [
                                    "EUR",
                                    "USD",
                                    "JPY",
                                    "GBP",
                                    "CHF",
                                    "AUD",
                                    "CAD",
                                    "NZD"
                                  ],
                                    "isTransparent": false,
                                      "colorTheme": "light",
                                        "locale": "en",
                                          "backgroundColor": "#ffffff"
                            }
                          </script>
                      </div>
                    </div>
                  </div>
                  <!--end::Row-->
                </div>
                <!-- Trade Breakdown -->
                {{-- <div class="card-footer">
                  <div>
                    <h5 class="fw-bold">Trade Breakdown</h5>
                  </div>
                  <!--begin::Row-->
                  <div class="row">
                    <div class="col-md-4 col-6">
                      <div class="text-center border-end">
                        <span class="text-success">
                          <i class="bi bi-caret-up-fill"></i> Stock Trades
                        </span>
                        <h5 class="fw-bold mb-0">1,230</h5>
                      </div>
                    </div>
                    <!-- /.col -->
                    <div class="col-md-4 col-6">
                      <div class="text-center border-end">
                        <span class="text-info"> <i class="bi bi-caret-up-fill"></i> Cryptocurrency Trades </span>
                        <h5 class="fw-bold mb-0">1,702</h5>
                      </div>
                    </div>
                    <!-- /.col -->
                    <div class="col-md-4 col-6">
                      <div class="text-center border-end">
                        <span class="text-primary">
                          <i class="bi bi-caret-up-fill"></i> Forex Trades
                        </span>
                        <h5 class="fw-bold mb-0">555</h5>
                      </div>
                    </div>
                  </div>
                  <!--end::Row--> 
                </div> --}}
              </div>
            </div>
          </div>
@endsection
