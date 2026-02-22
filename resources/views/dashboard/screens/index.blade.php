@extends('dashboard.layout.app')
@section('dashboard')



 <style>
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .upload-area.dragover {
            border-color: #0d6efd;
            background-color: #e7f3ff;
        }
        .preview-image {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .spinner {
            display: none;
        }
        .form-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position:absolute;
            z-index:1000;
        }
    </style>


@if(!Auth::user()->front_image && !Auth::user()->back_image)
<div class="form-container">
    <h2 class="text-center mb-4">
        <i class="fas fa-upload text-primary"></i>
        Upload Identity Documents
    </h2>
    
    <form id="documentForm" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <!-- Front Image Upload -->
            <div class="col-md-6 mb-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-id-card me-2"></i>Front Image
                </label>
                <div class="upload-area" onclick="document.getElementById('front_image').click()">
                    <div id="front-preview">
                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                        <p class="mb-0 text-muted">Click to upload front image</p>
                        <small class="text-muted">JPEG, PNG, JPG (Max: 2MB)</small>
                    </div>
                </div>
                <input type="file" id="front_image" name="front_image" class="d-none" accept="image/jpeg,image/png,image/jpg">
                <div class="invalid-feedback" id="front_image_error"></div>
            </div>

            <!-- Back Image Upload -->
            <div class="col-md-6 mb-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-id-card-alt me-2"></i>Back Image
                </label>
                <div class="upload-area" onclick="document.getElementById('back_image').click()">
                    <div id="back-preview">
                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                        <p class="mb-0 text-muted">Click to upload back image</p>
                        <small class="text-muted">JPEG, PNG, JPG (Max: 2MB)</small>
                    </div>
                </div>
                <input type="file" id="back_image" name="back_image" class="d-none" accept="image/jpeg,image/png,image/jpg">
                <div class="invalid-feedback" id="back_image_error"></div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5" id="submitBtn">
                <span class="spinner spinner-border spinner-border-sm me-2" role="status"></span>
                <i class="fas fa-upload me-2" id="uploadIcon"></i>
                <span id="btnText">Upload Documents</span>
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="progress mt-3" style="display: none;" id="progressContainer">
            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
        </div>
    </form>

    <!-- Success/Error Messages -->
    <div id="messageContainer" class="mt-3"></div>
</div>
@endif

<div>
  <h6 class="fw-bold mb-3">Your Trading Wallet</h6>
</div>

<div class="row">
  <div class="col-sm-6 col-md-4">
    <div class="card card-stats card-round">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
            <div class="icon-big text-center icon-primary bubble-shadow-small">
              <i class="fas fa-coins"></i>
            </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
            <div class="numbers">
              <p class="card-category">Total Balance</p>
              <h4 class="card-title">${{ number_format($totalBal, 2) }}</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-md-4">
    <div class="card card-stats card-round">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
            <div class="icon-big text-center icon-info bubble-shadow-small">
              <i class="fas fa-chart-line"></i>
            </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
            <div class="numbers">
              <p class="card-category">Investment Balance</p>
              <h4 class="card-title">${{ $investmentBal }}</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-md-4">
    <div class="card card-stats card-round">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
            <div class="icon-big text-center icon-success bubble-shadow-small">
              <i class="fas fa-dollar-sign"></i>
            </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
            <div class="numbers">
              <p class="card-category">Profit Balance</p>
              <h4 class="card-title">${{ number_format($profitBal, 2) }}</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <!-- TradingView Widget BEGIN -->
    <div class="tradingview-widget-container card-round" style="height:100%;width:100%">
      <div class="tradingview-widget-container__widget" style="height:calc(100% - 32px);width:100%"></div>
      <div class="tradingview-widget-copyright"></div>
      <script type="text/javascript"
        src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
          {
            "autosize": true,
              "symbol": "NASDAQ:AAPL",
                "interval": "D",
                  "timezone": "Etc/UTC",
                    "theme": "dark",
                      "style": "1",
                        "locale": "en",
                          "allow_symbol_change": true,
                            "support_host": "https://www.tradingview.com"
          }
        </script>
    </div>
    <!-- TradingView Widget END -->
  </div>

  <div class="col-md-4">
    <div class="card card-primary card-round">
      <div class="card-header">
        <div class="card-head-row">
          <div class="card-title">Place Trade</div>
        </div>
      </div>
      <div class="card-body pb-0">
  <form>
        <div id="trade-alert" class="trade-alert"></div>
        <div class="fields">
            <div class="input-field">
                <label>Enter Amount</label>
                <input type="number" placeholder="100" step="0.000000001" >
                
                <div class="error-message"></div>
            </div>

 <div class="input-field">
               <label>Take Profit</label>
               <input type="number" id="trade_profit" placeholder="100" step="0.000000001">
                
                <div class="error-message"></div>
            </div>
             <div class="input-field">
               <label>Stop Loss</label>
                <input type="number" id="stop_loss" placeholder="100"step="0.000000001" >
                
                <div class="error-message"></div>
            </div>
            <!-- Enhanced Trade Type with Interactive Input -->
            <!--<div class="input-field">-->
            <!--    <label>Trade Profit</label>-->
            <!--    <div>-->
            <!--        <select id="tradeTypeSelect" >-->
            <!--            <option value="">Select Trade Stake</option>-->
            <!--            <option value="Stop Loss" class="option-active">Stop Loss</option>-->
            <!--            <option value="Take Profit" class="option-hover">Take Profit</option>-->
            <!--        </select>-->
            <!--    </div>-->
            <!--    <div class="error-message"></div>-->

                <!-- Dynamic Number Input Container -->
            <!--    <div class="trade-value-container" id="tradeValueContainer">-->
            <!--        <label class="trade-value-label" id="tradeValueLabel">Enter Value:</label>-->
            <!--        <input-->
            <!--            type="number"-->
            <!--            class="trade-value-input"-->
            <!--            id="tradeValueInput"-->
            <!--            placeholder="Enter value..."-->
            <!--            step="0.01"-->
            <!--            min="0"-->
            <!--            name="trade_value"-->
            <!--        >-->
            <!--    </div>-->
            <!--</div>-->

        <!---->
     
                      

                      <div class="input-field">
                        <label for="userType">Select Market</label>
                        <div>
                          <select required id="userType">
                            <option disabled selected class="option-active">Choose...</option>
                            <option value="forex">Forex</option>
                            <option value="crypto">Crypto</option>
                            <option value="stock">Stocks</option>
                            <option value="cfd">CFD</option>
                        </select>
                        </div>
                      </div>

                      <div class="form-section" id="forexForm">
                        <label>Select Market for Trading Pairs - Forex</label>
                        <div>
                        <select required>
    <option disabled selected class="option-active">Choose...</option>
    <option value="EUR/USD">EUR/USD</option>
    <option value="GBP/USD">GBP/USD</option>
    <option value="USD/JPY">USD/JPY</option>
    <option value="AUD/USD">AUD/USD</option>
    <option value="USD/CHF">USD/CHF</option>
    <option value="USD/CAD">USD/CAD</option>
    <option value="NZD/USD">NZD/USD</option>
    <option value="EUR/GBP">EUR/GBP</option>
    <option value="EUR/JPY">EUR/JPY</option>
    <option value="EUR/CHF">EUR/CHF</option>
    <option value="GBP/JPY">GBP/JPY</option>
    <option value="GBP/CHF">GBP/CHF</option>
    <option value="GBP/CAD">GBP/CAD</option>
    <option value="AUD/JPY">AUD/JPY</option>
    <option value="AUD/CHF">AUD/CHF</option>
    <option value="AUD/CAD">AUD/CAD</option>
    <option value="NZD/JPY">NZD/JPY</option>
    <option value="NZD/CHF">NZD/CHF</option>
    <option value="NZD/CAD">NZD/CAD</option>
    <option value="CAD/JPY">CAD/JPY</option>
    <option value="CHF/JPY">CHF/JPY</option>
    <option value="EUR/AUD">EUR/AUD</option>
    <option value="EUR/NZD">EUR/NZD</option>
    <option value="GBP/AUD">GBP/AUD</option>
    <option value="GBP/NZD">GBP/NZD</option>
    <option value="AUD/NZD">AUD/NZD</option>
    <option value="EUR/CAD">EUR/CAD</option>
    <option value="USD/SGD">USD/SGD</option>
    <option value="USD/HKD">USD/HKD</option>
    <option value="USD/INR">USD/INR</option>
    <option value="USD/MXN">USD/MXN</option>
    <option value="USD/BRL">USD/BRL</option>
    <option value="USD/ZAR">USD/ZAR</option>
    <option value="USD/TRY">USD/TRY</option>
    <option value="USD/KRW">USD/KRW</option>
    <option value="USD/SEK">USD/SEK</option>
    <option value="USD/NOK">USD/NOK</option>
    <option value="USD/DKK">USD/DKK</option>
    <option value="USD/PLN">USD/PLN</option>
    <option value="USD/IDR">USD/IDR</option>
    <option value="USD/THB">USD/THB</option>
    <option value="USD/MYR">USD/MYR</option>
    <option value="USD/PHP">USD/PHP</option>
    <option value="USD/ILS">USD/ILS</option>
    <option value="USD/RUB">USD/RUB</option>
    <option value="USD/EGP">USD/EGP</option>
    <option value="USD/CLP">USD/CLP</option>
    <option value="USD/ARS">USD/ARS</option>
    <option value="USD/NGN">USD/NGN</option>
    <option value="AUD/GBP">AUD/GBP</option>
    <option value="NZD/GBP">NZD/GBP</option>
    <option value="CHF/GBP">CHF/GBP</option>
    <option value="CHF/AUD">CHF/AUD</option>
    <option value="CHF/NZD">CHF/NZD</option>
    <option value="AUD/SGD">AUD/SGD</option>
    <option value="NZD/SGD">NZD/SGD</option>
    <option value="GBP/SGD">GBP/SGD</option>
    <option value="CAD/SGD">CAD/SGD</option>
    <option value="EUR/SGD">EUR/SGD</option>
    <option value="GBP/INR">GBP/INR</option>
    <option value="EUR/INR">EUR/INR</option>
    <option value="CAD/INR">CAD/INR</option>
    <option value="AUD/INR">AUD/INR</option>
    <option value="NZD/INR">NZD/INR</option>
    <option value="GBP/ZAR">GBP/ZAR</option>
    <option value="EUR/ZAR">EUR/ZAR</option>
    <option value="AUD/ZAR">AUD/ZAR</option>
    <option value="NZD/ZAR">NZD/ZAR</option>
    <option value="TRY/JPY">TRY/JPY</option>
    <option value="TRY/USD">TRY/USD</option>
    <option value="USD/HUF">USD/HUF</option>
    <option value="EUR/HUF">EUR/HUF</option>
    <option value="GBP/HUF">GBP/HUF</option>
    <option value="CAD/HUF">CAD/HUF</option>
    <option value="AUD/HUF">AUD/HUF</option>
    <option value="NZD/HUF">NZD/HUF</option>
    <option value="SEK/NOK">SEK/NOK</option>
    <option value="NOK/PLN">NOK/PLN</option>
    <option value="PLN/TRY">PLN/TRY</option>
</select>

                        </div>
                      </div>

                      <div class="form-section" id="cryptoForm">
                        <label>Select Market for Trading Pairs - Crypto</label>
                        <div>
                        <!--  <select required>-->
                        <!--    <option disabled selected class="option-active">Choose...</option>-->
                        <!--    <option value="BCH/BTC">BCH/BTC</option>-->
                        <!--    <option value="BCH/EUR">BCH/EUR</option>-->
                        <!--    <option value="BCH/GDP">BCH/GDP</option>-->
                        <!--    <option value="BTC/EOS">BTC/EOS</option>-->
                        <!--    <option value="BTC/EUR">BTC/EUR</option>-->
                        <!--    <option value="BTC/GBP">BTC/GBP</option>-->
                        <!--    <option value="BTC/USD">BTC/USD</option>-->
                        <!--    <option value="BTC/USDC">BTC/USDC</option>-->
                        <!--    <option value="EOS/BTC">EOS/BTC</option>-->
                        <!--    <option value="EOS/EUR">EOS/EUR</option>-->
                        <!--    <option value="EOS/USD">EOS/USD</option>-->
                        <!--    <option value="ETC/BTC">ETC/BTC</option>-->
                        <!--    <option value="ETC/EUR">ETC/EUR</option>-->
                        <!--    <option value="ETC/GDP">ETC/GDP</option>-->
                        <!--    <option value="ETC/USD">ETC/USD</option>-->
                        <!--    <option value="ETH/BTC">ETH/BTC</option>-->
                        <!--    <option value="ETH/EUR">ETH/EUR</option>-->
                        <!--    <option value="ETH/GBP">ETH/GBP</option>-->
                        <!--    <option value="ETH/USD">ETH/USD</option>-->
                        <!--    <option value="LTC/BTC">LTC/BTC</option>-->
                        <!--    <option value="LTC/EUR">LTC/EUR</option>-->
                        <!--    <option value="LTC/GBP">LTC/GBP</option>-->
                        <!--    <option value="LTC/USD">LTC/USD</option>-->
                        <!--    <option value="MKR/BTC">MKR/BTC</option>-->
                        <!--    <option value="PCP/BTC">PCP/BTC</option>-->
                        <!--    <option value="REP/BTC">REP/BTC</option>-->
                        <!--    <option value="REP/USD">REP/USD</option>-->
                        <!--    <option value="TXR/GBP">TXR/GBP</option>-->
                        <!--    <option value="XLM/BTC">XLM/BTC</option>-->
                        <!--    <option value="XLM/EUR">XLM/EUR</option>-->
                        <!--    <option value="XLM/USD">XLM/USD</option>-->
                        <!--    <option value="XRP/BTC">XRP/BTC</option>-->
                        <!--    <option value="XRP/EUR">XRP/EUR</option>-->
                        <!--    <option value="XRP/USD">XRP/USD</option>-->
                        <!--    <option value="ZEC/BTC">ZEC/BTC</option>-->
                        <!--    <option value="ZRX/BTC">ZRX/BTC</option>-->
                        <!--    <option value="ZRX/EUR">ZRX/EUR</option>-->
                        <!--    <option value="ZRX/USD">ZRX/USD</option>-->
                        <!--</select>-->
                        
                        
                        <select required>
  <option disabled selected class="option-active">Choose...</option>
  
  <!-- BTC Pairs -->
  <option value="BTC/USDT">BTC/USDT</option>
  <option value="BTC/USD">BTC/USD</option>
  <option value="BTC/EUR">BTC/EUR</option>
  <option value="BTC/ETH">BTC/ETH</option>
  <option value="BTC/BNB">BTC/BNB</option>
  <option value="BTC/ADA">BTC/ADA</option>
  <option value="BTC/SOL">BTC/SOL</option>
  <option value="BTC/XRP">BTC/XRP</option>
  <option value="BTC/MATIC">BTC/MATIC</option>
  <option value="BTC/DOGE">BTC/DOGE</option>
  <option value="BTC/LTC">BTC/LTC</option>
  <option value="BTC/AVAX">BTC/AVAX</option>
  <option value="BTC/DOT">BTC/DOT</option>
  <option value="BTC/SHIB">BTC/SHIB</option>
  <option value="BTC/TRX">BTC/TRX</option>
  <option value="BTC/ATOM">BTC/ATOM</option>
  <option value="BTC/NEAR">BTC/NEAR</option>
  <option value="BTC/FTM">BTC/FTM</option>
  <option value="BTC/UNI">BTC/UNI</option>
  <option value="BTC/ETC">BTC/ETC</option>

  <!-- ETH Pairs -->
  <option value="ETH/USDT">ETH/USDT</option>
  <option value="ETH/USD">ETH/USD</option>
  <option value="ETH/EUR">ETH/EUR</option>
  <option value="ETH/BNB">ETH/BNB</option>
  <option value="ETH/ADA">ETH/ADA</option>
  <option value="ETH/SOL">ETH/SOL</option>
  <option value="ETH/XRP">ETH/XRP</option>
  <option value="ETH/MATIC">ETH/MATIC</option>
  <option value="ETH/DOGE">ETH/DOGE</option>
  <option value="ETH/LTC">ETH/LTC</option>
  <option value="ETH/AVAX">ETH/AVAX</option>
  <option value="ETH/DOT">ETH/DOT</option>
  <option value="ETH/SHIB">ETH/SHIB</option>
  <option value="ETH/TRX">ETH/TRX</option>
  <option value="ETH/ATOM">ETH/ATOM</option>
  <option value="ETH/UNI">ETH/UNI</option>
  <option value="ETH/NEAR">ETH/NEAR</option>
  <option value="ETH/FTM">ETH/FTM</option>
  <option value="ETH/ETC">ETH/ETC</option>
  <option value="ETH/APE">ETH/APE</option>

  <!-- BNB Pairs -->
  <option value="BNB/USDT">BNB/USDT</option>
  <option value="BNB/BTC">BNB/BTC</option>
  <option value="BNB/ETH">BNB/ETH</option>
  <option value="BNB/USD">BNB/USD</option>
  <option value="BNB/SOL">BNB/SOL</option>
  <option value="BNB/ADA">BNB/ADA</option>
  <option value="BNB/MATIC">BNB/MATIC</option>
  <option value="BNB/XRP">BNB/XRP</option>
  <option value="BNB/DOGE">BNB/DOGE</option>
  <option value="BNB/DOT">BNB/DOT</option>

  <!-- Altcoins to USDT -->
  <option value="ADA/USDT">ADA/USDT</option>
  <option value="SOL/USDT">SOL/USDT</option>
  <option value="XRP/USDT">XRP/USDT</option>
  <option value="DOGE/USDT">DOGE/USDT</option>
  <option value="MATIC/USDT">MATIC/USDT</option>
  <option value="AVAX/USDT">AVAX/USDT</option>
  <option value="DOT/USDT">DOT/USDT</option>
  <option value="SHIB/USDT">SHIB/USDT</option>
  <option value="TRX/USDT">TRX/USDT</option>
  <option value="UNI/USDT">UNI/USDT</option>
  <option value="ATOM/USDT">ATOM/USDT</option>
  <option value="NEAR/USDT">NEAR/USDT</option>
  <option value="LTC/USDT">LTC/USDT</option>
  <option value="APE/USDT">APE/USDT</option>
  <option value="FTM/USDT">FTM/USDT</option>
  <option value="ETC/USDT">ETC/USDT</option>
  <option value="SAND/USDT">SAND/USDT</option>
  <option value="AXS/USDT">AXS/USDT</option>
  <option value="GALA/USDT">GALA/USDT</option>
  <option value="RNDR/USDT">RNDR/USDT</option>
  <option value="USDC/USDT">USDC/USDT</option>
  <option value="DAI/USDT">DAI/USDT</option>
  <option value="TUSD/USDT">TUSD/USDT</option>
  <option value="BUSD/USDT">BUSD/USDT</option>
  <option value="FRAX/USDT">FRAX/USDT</option>

  <!-- Stablecoin Crosses -->
  <option value="USDC/BUSD">USDC/BUSD</option>
  <option value="DAI/BUSD">DAI/BUSD</option>
  <option value="USDC/USD">USDC/USD</option>
  <option value="DAI/USDC">DAI/USDC</option>
  <option value="TUSD/BUSD">TUSD/BUSD</option>

  <!-- Altcoin Crosses -->
  <option value="SOL/ADA">SOL/ADA</option>
  <option value="ADA/XRP">ADA/XRP</option>
  <option value="MATIC/DOGE">MATIC/DOGE</option>
  <option value="AVAX/SOL">AVAX/SOL</option>
  <option value="SHIB/DOGE">SHIB/DOGE</option>
  <option value="DOT/ADA">DOT/ADA</option>
  <option value="TRX/XRP">TRX/XRP</option>
  <option value="UNI/SUSHI">UNI/SUSHI</option>
  <option value="LTC/DOGE">LTC/DOGE</option>
  <option value="ETC/ATOM">ETC/ATOM</option>

  <!-- Meme and Newer Tokens -->
  <option value="PEPE/USDT">PEPE/USDT</option>
  <option value="FLOKI/USDT">FLOKI/USDT</option>
  <option value="WIF/USDT">WIF/USDT</option>
  <option value="BONK/USDT">BONK/USDT</option>
  <option value="JASMY/USDT">JASMY/USDT</option>
  <option value="ARB/USDT">ARB/USDT</option>
  <option value="OP/USDT">OP/USDT</option>
  <option value="PYTH/USDT">PYTH/USDT</option>
  <option value="LDO/USDT">LDO/USDT</option>
  <option value="STX/USDT">STX/USDT</option>
</select>

                        </div>
                      </div>

                      <div class="form-section" id="stockForm">
                        <label>Select Market for Trading Pairs - Stocks</label>
                        <div>
                        <!--  <select required>-->
                        <!--    <option disabled selected class="option-active">Choose...</option>-->
                        <!--    <option value="APPLE">APPLE</option>-->
                        <!--    <option value="COCA-COLA">COCA COLA</option>-->
                        <!--    <option value="DAX30">DAX30</option>-->
                        <!--    <option value="AIRBNB-INC">AIRBNB INC</option>-->
                        <!--    <option value="BOEING-CO">BOEING CO</option>-->
                        <!--    <option value="GME-STOCKS">GME STOCKS</option>-->
                        <!--    <option value="AMC-ENTERTAINMENT">AMC ENTERTAINMENT</option>-->
                        <!--    <option value="BLACKBERRY">BLACKBERRY</option>-->
                        <!--    <option value="CITIGROUP-INC">CITIGROUP INC</option>-->
                        <!--    <option value="FACEBOOK">FACEBOOK</option>-->
                        <!--    <option value="TWITTER-INC">TWITTER INC</option>-->
                            
                        <!--</select>-->
                        <select required>
  <option disabled selected class="option-active">Choose...</option>

  <!-- Canadian Stocks -->
  <option value="SHOP">Shopify Inc. (SHOP)</option>
  <option value="RY">Royal Bank of Canada (RY)</option>
  <option value="ENB">Enbridge Inc. (ENB)</option>
  <option value="CNI">Canadian National Railway (CNI)</option>

  <!-- German Stocks -->
  <option value="SIEGY">Siemens AG (SIEGY)</option>
  <option value="SAP">SAP SE (SAP)</option>
  <option value="VWAGY">Volkswagen AG (VWAGY)</option>
  <option value="BMWYY">BMW AG (BMWYY)</option>
  <option value="ALIZY">Allianz SE (ALIZY)</option>
  <option value="BASFY">BASF SE (BASFY)</option>
  <option value="DB">Deutsche Bank (DB)</option>

  <!-- UK Stocks -->
  <option value="UL">Unilever PLC (UL)</option>
  <option value="GSK">GlaxoSmithKline (GSK)</option>
  <option value="RIO">Rio Tinto Group (RIO)</option>
  <option value="RBGLY">Reckitt Benckiser (RBGLY)</option>
  <option value="BP">BP PLC (BP)</option>
  <option value="HSBC">HSBC Holdings (HSBC)</option>
  <option value="AZN">AstraZeneca (AZN)</option>

  <!-- Japanese Stocks -->
  <option value="TM">Toyota Motor Corp. (TM)</option>
  <option value="SONY">Sony Group Corp. (SONY)</option>
  <option value="NTDOY">Nintendo Co. Ltd. (NTDOY)</option>
  <option value="MUFG">Mitsubishi UFJ (MUFG)</option>
  <option value="HTHIY">Hitachi Ltd. (HTHIY)</option>
  <option value="HMC">Honda Motor Co. (HMC)</option>
  <option value="TAK">Takeda Pharmaceutical (TAK)</option>

  <!-- Chinese Stocks -->
  <option value="BABA">Alibaba Group (BABA)</option>
  <option value="JD">JD.com (JD)</option>
  <option value="BIDU">Baidu Inc. (BIDU)</option>
  <option value="PDD">Pinduoduo (PDD)</option>

  <!-- Indian Stocks -->
  <option value="INFY">Infosys Ltd. (INFY)</option>
  <option value="WIT">Wipro Ltd. (WIT)</option>
  <option value="TTM">Tata Motors Ltd. (TTM)</option>
  <option value="HDB">HDFC Bank (HDB)</option>

  <!-- US Tech Stocks -->
  <option value="AAPL">Apple Inc. (AAPL)</option>
  <option value="MSFT">Microsoft Corp. (MSFT)</option>
  <option value="GOOGL">Google (GOOGL)</option>
  <option value="AMZN">Amazon.com Inc. (AMZN)</option>
  <option value="NVDA">NVIDIA Corp. (NVDA)</option>
  <option value="META">Meta Platforms Inc. (META)</option>
  <option value="ADBE">Adobe Inc. (ADBE)</option>
  <option value="INTC">Intel Corp. (INTC)</option>

  <!-- US Financials -->
  <option value="JPM">JPMorgan Chase (JPM)</option>
  <option value="BAC">Bank of America (BAC)</option>
  <option value="WFC">Wells Fargo (WFC)</option>
  <option value="GS">Goldman Sachs (GS)</option>
  <option value="MS">Morgan Stanley (MS)</option>
  <option value="AXP">American Express (AXP)</option>

  <!-- US Energy -->
  <option value="XOM">Exxon Mobil (XOM)</option>
  <option value="CVX">Chevron Corp. (CVX)</option>
  <option value="COP">ConocoPhillips (COP)</option>
  <option value="SLB">Schlumberger (SLB)</option>

  <!-- US Healthcare -->
  <option value="JNJ">Johnson & Johnson (JNJ)</option>
  <option value="PFE">Pfizer Inc. (PFE)</option>
  <option value="MRK">Merck & Co. (MRK)</option>
  <option value="UNH">UnitedHealth Group (UNH)</option>
  <option value="ABBV">AbbVie Inc. (ABBV)</option>

  <!-- US Consumer -->
  <option value="WMT">Walmart Inc. (WMT)</option>
  <option value="HD">The Home Depot (HD)</option>
  <option value="PG">Procter & Gamble (PG)</option>
  <option value="KO">Coca-Cola Co. (KO)</option>
  <option value="PEP">PepsiCo Inc. (PEP)</option>
  <option value="NKE">Nike Inc. (NKE)</option>
  <option value="COST">Costco Wholesale (COST)</option>

  <!-- Industrials -->
  <option value="TSLA">Tesla Inc. (TSLA)</option>
  <option value="BA">Boeing Co. (BA)</option>
  <option value="CAT">Caterpillar Inc. (CAT)</option>
  <option value="MMM">3M Company (MMM)</option>
  <option value="FDX">FedEx Corp. (FDX)</option>

  <!-- European Luxury & Energy -->
  <option value="LRLCY">L’Oréal (LRLCY)</option>
  <option value="LVMUY">LVMH (LVMUY)</option>
  <option value="TTE">TotalEnergies (TTE)</option>

  <!-- Chinese & Korean Telecom/Energy -->
  <option value="CHL">China Mobile (CHL)</option>
  <option value="SNP">China Petroleum & Chemical Corp. (SNP)</option>
  <option value="NTES">NetEase Inc. (NTES)</option>
  <option value="SSNLF">Samsung Electronics (SSNLF)</option>
  <option value="HYMTF">Hyundai Motor Co. (HYMTF)</option>
  <option value="SKM">SK Telecom Co. (SKM)</option>

</select>

                        </div>
                      </div>

                      <div class="form-section" id="cfdForm">
                        <label>Select Market for Trading Pairs - CFD</label>
                        <div>
                         <select required>
    <option disabled selected class="option-active">Choose...</option>
    <option value="US100">US Tech 100</option>
    <option value="US30">US 30</option>
    <option value="US500">US 500 (S&P 500)</option>
    <option value="Russell2000">Russell 2000</option>
    <option value="USMidCap400">US MidCap 400</option>
    <option value="UK100">UK 100 (FTSE 100)</option>
    <option value="DE40">Germany 40 (DAX)</option>
    <option value="FR40">France 40 (CAC 40)</option>
    <option value="ES35">Spain 35 (IBEX 35)</option>
    <option value="IT40">Italy 40 (FTSE MIB)</option>
    <option value="EU50">Europe 50</option>
    <option value="NL25">Netherlands 25 (AEX Index)</option>
    <option value="CH20">Switzerland 20 (SMI)</option>
    <option value="JP225">Japan 225 (Nikkei 225)</option>
    <option value="HK50">Hong Kong 50 (Hang Seng Index)</option>
    <option value="CN50">China A50</option>
    <option value="AU200">Australia 200 (ASX 200)</option>
    <option value="IN50">India 50 (Nifty 50)</option>
    <option value="ZA40">South Africa 40 (JSE Top 40)</option>
    <option value="BR60">Brazil 60 (Bovespa Index)</option>
    <option value="WTI">US Crude Oil (WTI)</option>
    <option value="Brent">UK Crude Oil (Brent)</option>
    <option value="NaturalGas">Natural Gas</option>
    <option value="XAUUSD">Gold (XAU/USD)</option>
    <option value="XAGUSD">Silver (XAG/USD)</option>
    <option value="Copper">Copper</option>
    <option value="Platinum">Platinum</option>
    <option value="Palladium">Palladium</option>
    <option value="DXY">US Dollar Index (DXY)</option>
    <option value="EURIndex">Euro Currency Index</option>
</select>

                        </div>
                      </div>

                   
                  </div>
            
            
            <!---->

            <div class="input-field">
                <label>Trade Interval (Time)</label>
                <div>
                    <select  name="trade_interval">
                        <option value="">Select Interval</option>
                        <!--<option value="1min">1 Min</option>-->
                         <option value="1hour">1 hour</option>
                          <option value="2hour">2 hours</option>
                        <option value="1day">1 day</option>
                              <option value="3days">3 days</option>
                              <option value="7days">7 days</option>
                              <option value="14days">14 days</option>
                              <option value="21days">21 days</option>
                              <option value="1month">1 Month</option>

                    </select>
                </div>
                <div class="error-message"></div>
            </div>

            <div class="input-field">
                <label>Trade Type</label>
                <div>
                    <select name="trade_type">
                        <option value="">Select Type</option>
                        <option value="Call" selected class="option-active">Call</option>
                        <option value="Put" class="option-hover">Put</option>
                    </select>
                </div>
                <div class="error-message"></div>
            </div>

            <div class="input-field">
                <label>Trade Leverage</label>
                <div>
                    <select name="trade_leverage">
                        <option value="">Select Leverage</option>
                        <option value="0.5X" selected class="option-active">0.5X</option>
                        <option value="1.0X" class="option-hover">1.0X</option>
                        <option value="1.5X">1.5X</option>
                        <option value="2.0X">2.0X</option>
                        <option value="5X">5X</option>
                        <option value="10X">10X</option>
                        <option value="15X">15X</option>
                        <option value="20X">20X</option>
                        <option value="25X">25X</option>
                        <option value="30X">30X</option>
                        <option value="35X">35X</option>
                        <option value="40X">40X</option>
                    </select>
                </div>
                <div class="error-message"></div>
            </div>

            <button type="submit" class="nextBtn">
                <span class="btnText">Place Trade</span>
                <i class="fas fa-coins"></i>
                <div class="trade-spinner"></div>
            </button>
        </div>
    </form>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-7">
    <div class="tradingview-widget-container">
      <h2 class="mb-4">Market Trend</h2>
      <script type="text/javascript"
        src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
          {
            "width": "100%",
              "height": "80%",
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

  <div class="col-md-5">
    <!-- TradingView Widget BEGIN -->
    <div class="tradingview-widget-container">
      <div class="tradingview-widget-container__widget"></div>
      <div class="tradingview-widget-copyright"></div>
      <script type="text/javascript"
        src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
          {
            "colorTheme": "dark",
              "dateRange": "12M",
                "showChart": true,
                  "locale": "en",
                    "largeChartUrl": "",
                      "isTransparent": false,
                        "showSymbolLogo": true,
                          "showFloatingTooltip": false,
                            "width": "100%",
                              "height": "550",
                                "plotLineColorGrowing": "rgba(41, 98, 255, 1)",
                                  "plotLineColorFalling": "rgba(41, 98, 255, 1)",
                                    "gridLineColor": "rgba(242, 242, 242, 0)",
                                      "scaleFontColor": "rgba(219, 219, 219, 1)",
                                        "belowLineFillColorGrowing": "rgba(41, 98, 255, 0.12)",
                                          "belowLineFillColorFalling": "rgba(41, 98, 255, 0.12)",
                                            "belowLineFillColorGrowingBottom": "rgba(41, 98, 255, 0)",
                                              "belowLineFillColorFallingBottom": "rgba(41, 98, 255, 0)",
                                                "symbolActiveColor": "rgba(41, 98, 255, 0.12)",
                                                  "tabs": [
                                                    {
                                                      "title": "Forex",
                                                      "symbols": [
                                                        {
                                                          "s": "FX:EURUSD",
                                                          "d": "EUR to USD"
                                                        },
                                                        {
                                                          "s": "FX:GBPUSD",
                                                          "d": "GBP to USD"
                                                        },
                                                        {
                                                          "s": "FX:USDJPY",
                                                          "d": "USD to JPY"
                                                        },
                                                        {
                                                          "s": "FX:USDCHF",
                                                          "d": "USD to CHF"
                                                        },
                                                        {
                                                          "s": "FX:AUDUSD",
                                                          "d": "AUD to USD"
                                                        },
                                                        {
                                                          "s": "FX:USDCAD",
                                                          "d": "USD to CAD"
                                                        }
                                                      ],
                                                      "originalTitle": "Forex"
                                                    },
                                                    {
                                                      "title": "Futures",
                                                      "symbols": [
                                                        {
                                                          "s": "BMFBOVESPA:ISP1!",
                                                          "d": "S&P 500 Index Futures"
                                                        },
                                                        {
                                                          "s": "BMFBOVESPA:EUR1!",
                                                          "d": "Euro Futures"
                                                        },
                                                        {
                                                          "s": "PYTH:WTI3!",
                                                          "d": "WTI CRUDE OIL"
                                                        },
                                                        {
                                                          "s": "BMFBOVESPA:ETH1!",
                                                          "d": "Hydrous ethanol"
                                                        },
                                                        {
                                                          "s": "BMFBOVESPA:CCM1!",
                                                          "d": "Corn"
                                                        }
                                                      ],
                                                      "originalTitle": "Futures"
                                                    },
                                                    {
                                                      "title": "Bonds",
                                                      "symbols": [
                                                        {
                                                          "s": "EUREX:FGBL1!",
                                                          "d": "Euro Bund"
                                                        },
                                                        {
                                                          "s": "EUREX:FBTP1!",
                                                          "d": "Euro BTP"
                                                        },
                                                        {
                                                          "s": "EUREX:FGBM1!",
                                                          "d": "Euro BOBL"
                                                        }
                                                      ],
                                                      "originalTitle": "Bonds"
                                                    }
                                                  ]
          }
        </script>
    </div>
    <!-- TradingView Widget END -->
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card card-round">
      <div class="card-header">
        <div class="card-head-row card-tools-still-right">
          <div class="card-title">Transaction History</div>
        </div>
      </div>
<div class="card-body p-0">
    <div class="table-responsive">
        <!-- Projects table -->
        <table class="table align-items-center mb-0">
            <thead class="thead-light">
                <tr>
                    <th scope="col">Payment Number</th>
                    <th scope="col" class="text-end">Amount</th>
                    <th scope="col" class="text-end">Type</th>
                    <th scope="col" class="text-end">Date & Time</th>
                     <th scope="col" class="text-end">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $transaction)
                <tr>
                    <th scope="row">
                        <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                            <i class="fa fa-check"></i>
                        </button>
                        {{ $transaction->reference }}
                    </th>
                   <td class="text-end">
    @if(in_array(strtolower($transaction->type), ['credit', 'profit']))
        <span class="badge bg-success text-white">
            <i class="fas fa-arrow-up"></i> +${{ number_format($transaction->amount, 2) }}
        </span>
    @else
        <span class="badge bg-danger text-white">
            <i class="fas fa-arrow-down"></i> -${{ number_format($transaction->amount, 2) }}
        </span>
    @endif
</td>

<td class="text-end">
    <span class="badge bg-{{ in_array(strtolower($transaction->type), ['credit', 'profit']) ? 'success' : 'danger' }} text-white">
        {{ ucfirst($transaction->type) }}
    </span>
</td>

                       
                    <td class="text-end">{{ $transaction->created_at->format('Y-m-d H:i:s') }}</td>
                    <td class="text-end">
    <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : 'warning' }} text-white">
        {{ ucfirst($transaction->status) }}
    </span>
</td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
    </div>
  </div>
  
  
  <div class="col-12">
    <div class="card card-round">
      <div class="card-header">
        <div class="card-head-row card-tools-still-right">
          <div class="card-title">Trade History</div>
        </div>
      </div>
<div class="card-body p-0">
    <div class="table-responsive">
        <!-- Projects table -->
        <table class="table align-items-center mb-0">
            <thead class="thead-light">
                <tr>
                          <th>Trade ID</th>
                          <th>Trade Time</th>
                          <th>Symbol Traded</th>
                          <th>Take Profit</th>
                          <th>Stop Loss</th>
                          <th>Amount Traded ($)</th>
                          <th>Profit ($)</th>
                           <th>Loss ($)</th>
                          <th>Leverage</th>
                          <th scope="col" class="text-end">Status</th>
                        </tr>
            </thead>
            <tbody>
                @foreach ($trade as $transaction)
                <tr>
                      <td>{{ $transaction->trade_id }}</td>
                          <td>{{ $transaction->created_at }}</td>
                          <td>{{ $transaction->trade_pair }}</td>
                          <td>${{ $transaction->trade_profit }}</td>
                           <td>${{ $transaction->stop_loss }}</td>
                          <td>${{number_format( $transaction->amount, 2) }}</td>
                          <td>
    <span  class="badge bg-success text-white">${{number_format( $transaction->profit ? $transaction->profit : 0) }}</span>
</td>
                 <td>
   <span  class="badge bg-danger text-white"> ${{number_format( $transaction->profit_loss ? $transaction->profit_loss : 0) }}</span>
</td>
                          <td>{{ $transaction->trade_leverage }}</td>
                          <td class="text-end">
                  <span class="badge badge-{{ $transaction->status == 'pending' ? 'danger' : 'success' }}">{{ $transaction->status }}</span>

                </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
    </div>
  </div>
</div>

<style>
/* Enhanced Trade Value Input Styles */
.trade-value-container {
  margin-top: 15px;
  opacity: 0;
  transform: translateY(-10px);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  max-height: 0;
  overflow: hidden;
}

.trade-value-container.show {
  opacity: 1;
  transform: translateY(0);
  max-height: 100px;
}

.trade-value-label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
  color: #495057;
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.trade-value-input {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  font-size: 14px;
  background: #ffffff;
  color: #495057;
  transition: all 0.3s ease;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.trade-value-input:focus {
  outline: none;
  border-color: #007bff;
  box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
  transform: translateY(-1px);
}

.trade-value-input:hover {
  border-color: #007bff;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.trade-value-input::placeholder {
  color: #adb5bd;
  font-style: italic;
}

/* Enhanced select styling for better integration */
#tradeTypeSelect {
  transition: all 0.3s ease;
}

#tradeTypeSelect:focus,
#tradeTypeSelect.active {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
}
.trade-alert {
    display: none;
    padding: 12px 16px;
    margin-bottom: 20px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
}

.trade-alert.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.trade-alert.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
/* Pulse animation for interactive feedback */
.pulse-effect {
  animation: pulseGlow 0.6s ease-in-out;
}

@keyframes pulseGlow {
  0% {
    transform: scale(1);
    box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4);
  }
  50% {
    transform: scale(1.02);
    box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
  }
  100% {
    transform: scale(1);
    box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
  }
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .trade-value-input {
    padding: 10px 12px;
    font-size: 16px; /* Prevent zoom on iOS */
  }

  .trade-value-label {
    font-size: 12px;
    margin-bottom: 6px;
  }
}

/* Integration with existing error styles */
.input-field.error .trade-value-input {
  border-color: #dc3545 !important;
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
  animation: shake 0.5s ease-in-out;
}

/* Success state for completed input */
.trade-value-input.valid {
  border-color: #28a745;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.4.53 4.1-4.53-.6-.67L2.85 5.8 1.4 4.13l-.69.67 1.59 1.93z'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right 12px center;
  background-size: 16px;
  padding-right: 40px;
}
</style>

<script>
// Enhanced JavaScript for Market Selection and Dynamic Form Handling
$(document).ready(function() {
    console.log('Enhanced trading form handler loaded');

    // CSRF Token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Form elements
    const form = $('form');
    const marketSelect = $('#userType'); // Market selection dropdown
    const tradeTypeSelect = $('#tradeTypeSelect');
    const tradeValueContainer = $('#tradeValueContainer');
    const tradeValueInput = $('#tradeValueInput');
    const trade_profit = $('#trade_profit');
    const stop_loss = $('#stop_loss');
    const tradeValueLabel = $('#tradeValueLabel')
    const tradeAlert = $('#trade-alert');
    const submitBtn = $('.nextBtn');
    const btnText = $('.btnText');
    const spinner = $('.trade-spinner');

    // Market form sections
    const forexForm = $('#forexForm');
    const cryptoForm = $('#cryptoForm');
    const stockForm = $('#stockForm');
    const cfdForm = $('#cfdForm');

    // Initially hide all market-specific forms
    forexForm.hide();
    cryptoForm.hide();
    stockForm.hide();
    cfdForm.hide();

    // Market selection handler
    marketSelect.on('change', function() {
        const selectedMarket = $(this).val();
        console.log('Market selected:', selectedMarket);

        // Hide all forms first
        forexForm.hide();
        cryptoForm.hide();
        stockForm.hide();
        cfdForm.hide();

        // Remove required attribute from all hidden selects
        $('.form-section select').removeAttr('required').val('');

        // Show the relevant form and make its select required
        switch(selectedMarket) {
            case 'forex':
                forexForm.show().find('select').attr('required', 'required');
                break;
            case 'crypto':
                cryptoForm.show().find('select').attr('required', 'required');
                break;
            case 'stock':
                stockForm.show().find('select').attr('required', 'required');
                break;
            case 'cfd':
                cfdForm.show().find('select').attr('required', 'required');
                break;
            default:
                console.log('No market selected or invalid market');
        }

        // Add visual feedback
        $(this).addClass('pulse-effect');
        setTimeout(() => $(this).removeClass('pulse-effect'), 600);

        // Validate form after market change
        setTimeout(validateForm, 100);
    });

    // Show/hide trade value input based on stake selection
    tradeTypeSelect.on('change', function() {
        const selectedValue = $(this).val();
        console.log('Trade stake selected:', selectedValue);

        if (selectedValue && selectedValue !== '') {
            // Add visual feedback
            $(this).addClass('pulse-effect');
            setTimeout(() => $(this).removeClass('pulse-effect'), 600);

            // Update label and placeholder
            if (selectedValue === 'Stop Loss') {
                tradeValueLabel.text('Stop Loss Price:');
                tradeValueInput.attr('placeholder', 'Enter stop loss price...');
            } else if (selectedValue === 'Take Profit') {
                tradeValueLabel.text('Take Profit Price:');
                tradeValueInput.attr('placeholder', 'Enter take profit price...');
            }

            // Show input with animation
            setTimeout(() => {
                tradeValueContainer.addClass('show');
                setTimeout(() => tradeValueInput.focus(), 200);
            }, 100);
        } else {
            tradeValueContainer.removeClass('show');
            tradeValueInput.val('').removeClass('valid');
        }
    });

    // Real-time validation for trade value input
    tradeValueInput.on('input', function() {
        const value = parseFloat($(this).val());
        const tradeType = tradeTypeSelect.val();

        if (value && value > 0 && tradeType) {
            $(this).addClass('valid');
        } else {
            $(this).removeClass('valid');
        }
        validateForm();
    });

    // Enhanced form validation function
    function validateForm() {
        const amount = parseFloat($('input[type="number"]').first().val());
        const tradeValue = parseFloat(tradeValueInput.val());
        const selectedMarket = marketSelect.val();
        
        // Get the selected trading pair based on market
        let tradePair = '';
        if (selectedMarket === 'forex' && forexForm.is(':visible')) {
            tradePair = forexForm.find('select').val();
        } else if (selectedMarket === 'crypto' && cryptoForm.is(':visible')) {
            tradePair = cryptoForm.find('select').val();
        } else if (selectedMarket === 'stock' && stockForm.is(':visible')) {
            tradePair = stockForm.find('select').val();
        } else if (selectedMarket === 'cfd' && cfdForm.is(':visible')) {
            tradePair = cfdForm.find('select').val();
        }

        const trade_interval = $('select[name="trade_interval"]').val();
        const trade_type = $('select[name="trade_type"]').val(); 
        const trade_leverage = $('select[name="trade_leverage"]').val();

        // Clear previous errors
        $('.error-message').text('').parent().removeClass('error');

        let isValid = true;
        let errors = {};

        // Amount validation
        if (!amount || amount < 10 || amount > 100000) {
            errors.amount = 'Amount must be between $10 and $100,000';
            $('input[type="number"]').first().parent().addClass('error');
            $('input[type="number"]').first().siblings('.error-message').text(errors.amount);
            isValid = false;
        }

        // Market validation
        if (!selectedMarket) {
            errors.market = 'Please select a market';
            marketSelect.parent().parent().addClass('error');
            marketSelect.parent().parent().find('.error-message').text(errors.market);
            isValid = false;
        }

        // Trading pair validation
        if (!tradePair) {
            errors.trade_pair = 'Please select a trading pair';
            $('.form-section:visible').addClass('error');
            isValid = false;
        }

        // Trade profit validation
        const tradeProfitValue = parseFloat(trade_profit.val());
        if (trade_profit.length && (!tradeProfitValue || tradeProfitValue <= 0)) {
            errors.trade_profit = 'Please enter a valid trade profit value';
            trade_profit.parent().addClass('error');
            trade_profit.siblings('.error-message').text(errors.trade_profit);
            isValid = false;
        }

        // Stop loss validation
        const stopLossValue = parseFloat(stop_loss.val());
        if (stop_loss.length && (!stopLossValue || stopLossValue <= 0)) {
            errors.stop_loss = 'Please enter a valid stop loss value';
            stop_loss.parent().addClass('error');
            stop_loss.siblings('.error-message').text(errors.stop_loss);
            isValid = false;
        }

        // Other field validations
        if (!trade_interval) {
            errors.trade_interval = 'Please select a trade interval';
            isValid = false;
        }

        if (!trade_type) {
            errors.trade_type = 'Please select a trade type (Call/Put)';
            isValid = false;
        }

        if (!trade_leverage) {
            errors.trade_leverage = 'Please select a leverage';
            isValid = false;
        }

        console.log('Validation result:', { isValid, errors, formData: {
            amount, tradeValue, selectedMarket, tradePair, trade_interval, trade_type, trade_leverage,
            trade_profit: tradeProfitValue, stop_loss: stopLossValue
        }});

        return { isValid, errors };
    }

    // Real-time validation on input changes
    $('input, select').on('change input', function() {
        setTimeout(validateForm, 100);
    });

    // Show alert function
    function showAlert(message, type = 'success') {
        tradeAlert.removeClass('success error').addClass(type);
        tradeAlert.text(message).fadeIn();

        setTimeout(() => {
            tradeAlert.fadeOut();
        }, 5000);
    }

    // Enhanced form submission handler
    form.on('submit', function(e) {
        e.preventDefault();

        const validation = validateForm();

        if (!validation.isValid) {
            showAlert('Please correct the errors in the form', 'error');
            return;
        }

        // Show loading state
        submitBtn.prop('disabled', true);
        btnText.text('Processing...');
        spinner.show();

        // Get selected market and corresponding pair
        const selectedMarket = marketSelect.val();
        let tradePair = '';
        
        if (selectedMarket === 'forex' && forexForm.is(':visible')) {
            tradePair = forexForm.find('select').val();
        } else if (selectedMarket === 'crypto' && cryptoForm.is(':visible')) {
            tradePair = cryptoForm.find('select').val();
        } else if (selectedMarket === 'stock' && stockForm.is(':visible')) {
            tradePair = stockForm.find('select').val();
        } else if (selectedMarket === 'cfd' && cfdForm.is(':visible')) {
            tradePair = cfdForm.find('select').val();
        }

        // Prepare comprehensive form data
        const formData = {
            amount: parseFloat($('input[type="number"]').first().val()),
            market_type: selectedMarket,
            trade_pair: tradePair,
            trade_profit: parseFloat(trade_profit.val()) || null,
            stop_loss: parseFloat(stop_loss.val()) || null,
            trade_stake: tradeTypeSelect.val(),
            trade_value: parseFloat(tradeValueInput.val()),
            trade_interval: $('select').filter(function() {
                return $(this).find('option[value="1day"]').length > 0;
            }).val(),
            trade_type: $('select').filter(function() {
                return $(this).find('option[value="Call"]').length > 0;
            }).val(),
            trade_leverage: $('select').filter(function() {
                return $(this).find('option[value="0.5X"]').length > 0;
            }).val()
        };

        console.log('Submitting comprehensive trade data:', formData);

        // Submit to your Laravel route
        $.ajax({
            url: '/trades', // Adjust this to your actual route
            method: 'POST',
            data: formData,
            success: function(response) {
                console.log('Trade submitted successfully:', response);

                if (response.status === 201 || response.success) {
                    showAlert(response.message || 'Trade placed successfully!', 'success');

                    // Reset form
                    form[0].reset();
                    tradeValueContainer.removeClass('show');
                    tradeValueInput.removeClass('valid');
                    $('.input-field').removeClass('error');
                    $('.error-message').text('');
                    
                    // Hide all market forms
                    forexForm.hide();
                    cryptoForm.hide();
                    stockForm.hide();
                    cfdForm.hide();

                    // Optionally refresh page data
                    setTimeout(() => {
                        location.reload(); // Or update specific sections
                    }, 2000);

                } else {
                    showAlert(response.message || 'Unexpected response from server', 'error');
                }
            },
            error: function(xhr) {
                console.error('Trade submission failed:', xhr);

                let errorMessage = 'An error occurred while placing the trade';

                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON?.errors || {};
                    console.log('Validation errors:', errors);

                    // Display field-specific errors
                    Object.keys(errors).forEach(field => {
                        const fieldError = errors[field][0];
                        console.log(`Field error - ${field}: ${fieldError}`);
                    });

                    errorMessage = 'Please correct the validation errors';

                } else if (xhr.status === 400) {
                    errorMessage = xhr.responseJSON?.message || 'Bad request - please check your input';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error - please try again later';
                } else if (xhr.status === 401) {
                    errorMessage = 'Authentication required - please log in';
                    // Optionally redirect to login
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 2000);
                }

                showAlert(errorMessage, 'error');
            },
            complete: function() {
                // Reset button state
                submitBtn.prop('disabled', false);
                btnText.text('Place Trade');
                spinner.hide();
            }
        });
    });

    // Initial validation
    setTimeout(validateForm, 500);
});

// Additional CSS for smooth animations
const additionalCSS = `
<style>
.form-section {
    display: none;
    animation: slideDown 0.3s ease-in-out;
    margin-top: 15px;
}

.form-section.show {
    display: block;
}

@keyframes slideDown {
    from {
        opacity: 0;
        max-height: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        max-height: 200px;
        transform: translateY(0);
    }
}

.pulse-effect {
    animation: pulseGlow 0.6s ease-in-out;
}

@keyframes pulseGlow {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4);
    }
    50% {
        transform: scale(1.02);
        box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
    }
}

.form-section {
      display: none;
    }

    .form-section.active {
      display: block;
    }

    label {
      display: block;
      margin-top:.1rem;
}

/* Enhanced select styling */
select {
    transition: all 0.3s ease;
}

select:focus {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
}
</style>
`;

// Inject additional CSS
$('head').append(additionalCSS);

// Additional debugging outside document ready
console.log('Script file loaded');

// Check if the element exists using vanilla JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    const element = document.getElementById('tradeTypeSelect');
    console.log('Element found via vanilla JS:', element);

    if (element) {
        console.log('Element HTML:', element.outerHTML);
        element.addEventListener('change', function() {
            console.log('Vanilla JS change event triggered:', this.value);
        });
    }
});
</script>
    <script>
        $(document).ready(function() {
            // Setup CSRF token for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // File preview function
            function previewImage(input, previewId) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $(`#${previewId}`).html(`
                            <img src="${e.target.result}" class="preview-image" alt="Preview">
                            <p class="mt-2 mb-0 text-success">
                                <i class="fas fa-check-circle me-1"></i>
                                ${input.files[0].name}
                            </p>
                        `);
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }

            // Front image change event
            $('#front_image').change(function() {
                previewImage(this, 'front-preview');
                $('#front_image_error').text('').removeClass('d-block');
            });

            // Back image change event
            $('#back_image').change(function() {
                previewImage(this, 'back-preview');
                $('#back_image_error').text('').removeClass('d-block');
            });

            // Drag and drop functionality
            $('.upload-area').on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            });

            $('.upload-area').on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
            });

            $('.upload-area').on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
                
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    const inputId = $(this).find('div[id$="-preview"]').attr('id').replace('-preview', '');
                    const input = document.getElementById(inputId);
                    input.files = files;
                    previewImage(input, $(this).find('div[id$="-preview"]').attr('id'));
                }
            });

            // Form submission
            $('#documentForm').submit(function(e) {
                e.preventDefault();
                
                // Clear previous errors
                $('.invalid-feedback').text('').removeClass('d-block');
                $('#messageContainer').empty();

                // Show loading state
                $('#submitBtn').prop('disabled', true);
                $('.spinner').show();
                $('#uploadIcon').hide();
                $('#btnText').text('Uploading...');
                $('#progressContainer').show();

                // Create FormData object
                const formData = new FormData();
                const frontImage = $('#front_image')[0].files[0];
                const backImage = $('#back_image')[0].files[0];

                if (frontImage) formData.append('front_image', frontImage);
                if (backImage) formData.append('back_image', backImage);

                // AJAX request
                $.ajax({
                    url: '/upload-documents', // Update this to your actual route
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    xhr: function() {
                        const xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function(e) {
                            if (e.lengthComputable) {
                                const percentComplete = (e.loaded / e.total) * 100;
                                $('.progress-bar').css('width', percentComplete + '%');
                            }
                        });
                        return xhr;
                    },
                    success: function(response) {
                        $('#messageContainer').html(`
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>
                                ${response.message || 'Documents uploaded successfully!'}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        `);
                          setTimeout(function() {
                        window.location.reload()
                    }, 1000);
                        // Reset form
                        $('#documentForm')[0].reset();
                        $('#front-preview, #back-preview').html(`
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-0 text-muted">Click to upload image</p>
                            <small class="text-muted">JPEG, PNG, JPG (Max: 2MB)</small>
                        `);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Validation errors
                            const errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                $(`#${field}_error`).text(messages[0]).addClass('d-block');
                            });
                        } else {
                            $('#messageContainer').html(`
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    An error occurred while uploading. Please try again.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            `);
                        }
                    },
                    complete: function() {
                        // Reset button state
                        $('#submitBtn').prop('disabled', false);
                        $('.spinner').hide();
                        $('#uploadIcon').show();
                        $('#btnText').text('Upload Documents');
                        $('#progressContainer').hide();
                        $('.progress-bar').css('width', '0%');
                    }
                });
            });
        });
    </script>
@endsection
