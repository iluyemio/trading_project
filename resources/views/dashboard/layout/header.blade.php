<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>AlphaFolio X - Buy and Sell Cryptocurrency Easily with Trust</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" href="assets/img/favicon.png" type="image/x-icon" />
<meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Fonts and icons -->
  <script src="{{ asset('dashboard/assets/js/plugin/webfont/webfont.min.js') }}"></script>
  <script>
    WebFont.load({
      google: { families: ["Public Sans:300,400,500,600,700"] },
      custom: {
        families: [
          "Font Awesome 5 Solid",
          "Font Awesome 5 Regular",
          "Font Awesome 5 Brands",
          "simple-line-icons",
        ],
        urls: ["assets/css/fonts.min.css"],
      },
      active: function () {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="{{ asset('dashboard/assets/css/bootstrap.min.css')}}" />
  <link rel="stylesheet" href="{{ asset('dashboard/assets/css/plugins.min.css')}}" />
  <link rel="stylesheet" href="{{ asset('dashboard/assets/css/alphafoliox.min.css')}}" />

  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link rel="stylesheet" href="{{ asset('dashboard/assets/css/demo.css')}}" />
  <link rel="stylesheet" href="{{ asset('dashboard/assets/css/alphafoliox.css')}}">
  <link rel="stylesheet" href="{{ asset('dashboard/assets/css/style.css')}}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
          <a href="/dashboard/index" class="logo">
            <img src="{{ asset('dashboard/assets/img/logo.png') }}" alt="navbar brand" class="navbar-brand" height="20" />
          </a>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="gg-menu-right"></i>
            </button>
            <button class="btn btn-toggle sidenav-toggler">
              <i class="gg-menu-left"></i>
            </button>
          </div>

          <button class="topbar-toggler more">
            <i class="gg-more-vertical-alt"></i>
          </button>
        </div>
        <!-- End Logo Header -->
      </div>
      <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
          <ul class="nav nav-secondary">
            <li class="nav-item active">
              <a href="/dashboard/index">
                <i class="fas fa-home"></i>
                <p>Trade</p>
              </a>
            </li>
            <li class="nav-section">
              <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
              </span>
              <h4 class="text-section">Components</h4>
            </li>
            <li class="nav-item">
              <a href="/dashboard/trading/view">
                <i class="fas fa-recycle"></i>
                <p>Trade Overview</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="/dashboard/profile">
                <i class="fas fa-user"></i>
                <p>My Profile</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="/dashboard/deposit">
                <i class="fas fa-money-bill-wave"></i>
                <p>Deposit</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="/dashboard/withdraw">
                <i class="fas fa-sign-in-alt"></i>
                <p>Withdrawal</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="/dashboard/trade/plan">
                <i class="fas fa-database"></i>
                <p>Trade Plans</p>
              </a>
            </li>



          </ul>
        </div>
      </div>
    </div>
    <!-- End Sidebar -->

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="/dashboard/index" class="logo">
              <img src="{{ asset('dashboard/assets/img/logo.png') }}" alt="navbar brand" class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
          <div class="container-fluid">
            <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
              <div>
                <h3 class="fw-bold mb-3">LIVE - TRADING DASHBOARD</h3>
              </div>
            </nav>

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">


              <li class="nav-item topbar-icon dropdown hidden-caret">
                {{-- <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                  <i class="fas fa-layer-group"></i>
                </a> --}}
                <div class="dropdown-menu quick-actions animated fadeIn">
                  <div class="quick-actions-header">
                    <span class="title mb-1">Quick Actions</span>

                  </div>
                  <div class="quick-actions-scroll scrollbar-outer">
                    <div class="quick-actions-items">
                      <div class="row m-0">
                        <a class="col-6 col-md-6 p-0" href="trade_earning.html">
                          <div class="quick-actions-item">
                            <div class="avatar-item bg-danger rounded-circle">
                              <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <span class="text">Trade Earnings</span>
                          </div>
                        </a>
                        <a class="col-6 col-md- p-0" href="deposit_history.html">
                          <div class="quick-actions-item">
                            <div class="avatar-item bg-warning rounded-circle">
                              <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <span class="text">Deposit History</span>
                          </div>
                        </a>
                        <a class="col-6 col-md-6 p-0" href="withdraw_history.html">
                          <div class="quick-actions-item">
                            <div class="avatar-item bg-info rounded-circle">
                              <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <span class="text">Withdrawal History</span>
                          </div>
                        </a>
                        <a class="col-6 col-md-6 p-0" href="trade_plan.html">
                          <div class="quick-actions-item">
                            <div class="avatar-item bg-success rounded-circle">
                              <i class="fas fa-database"></i>
                            </div>
                            <span class="text">Trading Plans</span>
                          </div>
                        </a>


                      </div>
                    </div>
                  </div>
                </div>
              </li>

              <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                  <div class="avatar-sm">
                    <img src="{{ asset('dashboard/assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle" />
                  </div>
                  <span class="profile-username">
                    <span class="op-7">Hi,</span>
                    <span class="fw-bold">{{ Auth::user()->first_name }}</span>
                  </span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                  <div class="dropdown-user-scroll scrollbar-outer">
                    <li>
                      <div class="user-box">
                        <div class="avatar-lg">
                          <img src="{{ asset('dashboard/assets/img/profile.jpg') }}" alt="image profile" class="avatar-img rounded" />
                        </div>
                        <div class="u-text">
                          <h4>{{ Auth::user()->first_name }}</h4>
                          <p class="text-muted">{{ Auth::user()->email }}</p>
                          <a href="/dashboard/profile" class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                        </div>
                      </div>
                    </li>

                    <li>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="/dashboard/profile">Account Setting</a>
                      <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    Logout
</a>

                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

                  </div>
                </ul>
              </li>
            </ul>
          </div>
        </nav>


        <!-- End Navbar -->
      </div>

      <div class="container">
          <div class="page-inner">
          <div class="row">
            <!-- TradingView Widget BEGIN -->
            <div class="tradingview-widget-container">
              <div class="tradingview-widget-container__widget"></div>
              <div class="tradingview-widget-copyright"><a href="" rel="noopener nofollow"></a></div>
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
