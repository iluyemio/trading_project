@extends('dashboard.layout.app')
@section('dashboard')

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
                <input type="number" placeholder="100" >
                <div class="error-message"></div>
            </div>

            <!-- Enhanced Trade Type with Interactive Input -->
            <div class="input-field">
                <label>Trade Stake</label>
                <div>
                    <select id="tradeTypeSelect" >
                        <option value="">Select Trade Stake</option>
                        <option value="Stop Loss" class="option-active">Stop Loss</option>
                        <option value="Take Profit" class="option-hover">Take Profit</option>
                    </select>
                </div>
                <div class="error-message"></div>

                <!-- Dynamic Number Input Container -->
                <div class="trade-value-container" id="tradeValueContainer">
                    <label class="trade-value-label" id="tradeValueLabel">Enter Value:</label>
                    <input
                        type="number"
                        class="trade-value-input"
                        id="tradeValueInput"
                        placeholder="Enter value..."
                        step="0.01"
                        min="0"
                        name="trade_value"
                    >
                </div>
            </div>

            <div class="input-field">
                <label>Trade Pair</label>
                <div>
                    <select >
                        <option value="">Select Trade Pair</option>
                        <option value="USD/CAD" selected class="option-active">USD/CAD</option>
                        <option value="USD/CHF" class="option-hover">USD/CHF</option>
                        <option value="USD/JPY">USD/JPY</option>
                        <option value="EUR/USD">EUR/USD</option>
                        <option value="GBP/USD">GBP/USD</option>
                        <option value="NZD/USD">NZD/USD</option>
                        <option value="AUD/CAD">AUD/CAD</option>
                        <option value="AUD/USD">AUD/USD</option>
                        <option value="EUR/GBP">EUR/GBP</option>
                        <option value="GBP/AUD">GBP/AUD</option>
                        <option value="EUR/AUD">EUR/AUD</option>
                        <option value="AUD/CHF">AUD/CHF</option>
                        <option value="GBP/CHF">GBP/CHF</option>
                        <option value="GBP/JPY">GBP/JPY</option>
                        <option value="AUD/JPY">AUD/JPY</option>
                        <option value="EUR/JPY">EUR/JPY</option>
                        <option value="AUD/NZD">AUD/NZD</option>
                        <option value="EUR/CHF">EUR/CHF</option>
                        <option value="NZD/JPY">NZD/JPY</option>
                        <option value="CAD/CHF">CAD/CHF</option>
                        <option value="GBP/NZD">GBP/NZD</option>
                        <option value="CHF/JPY">CHF/JPY</option>
                        <option value="NZD/CAD">NZD/CAD</option>
                        <option value="NZD/CHF">NZD/CHF</option>
                    </select>
                </div>
                <div class="error-message"></div>
            </div>

            <div class="input-field">
                <label>Trade Interval (Time)</label>
                <div>
                    <select >
                        <option value="">Select Interval</option>
                        <option value="1 min" selected class="option-active">1 min</option>
                        <option value="3 min" class="option-hover">3 min</option>
                        <option value="5 min">5 min</option>
                        <option value="15 min">15 min</option>
                        <option value="30 min">30 min</option>
                        <option value="1 hr">1 hr</option>
                        <option value="2 hr">2 hr</option>
                        <option value="1 day">1 day</option>
                    </select>
                </div>
                <div class="error-message"></div>
            </div>

            <div class="input-field">
                <label>Trade Type</label>
                <div>
                    <select >
                        <option value="">Select Type</option>
                        <option value="Buy" selected class="option-active">Buy</option>
                        <option value="Sell" class="option-hover">Sell</option>
                    </select>
                </div>
                <div class="error-message"></div>
            </div>

            <div class="input-field">
                <label>Trade Leverage</label>
                <div>
                    <select >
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
                <th scope="col" class="text-end">Date & Time</th>
                <th scope="col" class="text-end">Amount</th>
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
                  {{ $transaction->trade_id }}
                </th>
                <td class="text-end"> {{ $transaction->created_at }}</td>
                <td class="text-end">${{ number_format($transaction->amount, 2) }}</td>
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
// Debug version of your trading form script
$(document).ready(function() {
    console.log('Trading form handler loaded');

    // CSRF Token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Form elements
    const form = $('form');
    const tradeTypeSelect = $('#tradeTypeSelect');
    const tradeValueContainer = $('#tradeValueContainer');
    const tradeValueInput = $('#tradeValueInput');
    const tradeValueLabel = $('#tradeValueLabel');
    const tradeAlert = $('#trade-alert');
    const submitBtn = $('.nextBtn');
    const btnText = $('.btnText');
    const spinner = $('.trade-spinner');

    // Validation state
    let formValid = false;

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

    // Form validation function
    function validateForm() {
        const amount = parseFloat($('input[type="number"]').first().val());
        const tradeStake = tradeTypeSelect.val();
        const tradeValue = parseFloat(tradeValueInput.val());
        const tradePair = $('select').eq(1).val();
        const tradeInterval = $('select').eq(2).val();
        const tradeType = $('select').eq(3).val();
        const tradeLeverage = $('select').eq(4).val();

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

        // Trade stake validation
        if (!tradeStake) {
            errors.trade_stake = 'Please select a trade stake';
            tradeTypeSelect.parent().parent().addClass('error');
            tradeTypeSelect.parent().parent().find('.error-message').text(errors.trade_stake);
            isValid = false;
        }

        // Trade value validation (only if trade stake is selected)
        if (tradeStake && (!tradeValue || tradeValue <= 0)) {
            errors.trade_value = 'Please enter a valid trade value';
            tradeValueInput.parent().addClass('error');
            isValid = false;
        }

        // Other field validations
        if (!tradePair) {
            errors.trade_pair = 'Please select a trade pair';
            $('select').eq(1).parent().parent().addClass('error');
            $('select').eq(1).parent().parent().find('.error-message').text(errors.trade_pair);
            isValid = false;
        }

        if (!tradeInterval) {
            errors.trade_interval = 'Please select a trade interval';
            $('select').eq(2).parent().parent().addClass('error');
            $('select').eq(2).parent().parent().find('.error-message').text(errors.trade_interval);
            isValid = false;
        }

        if (!tradeType) {
            errors.trade_type = 'Please select a trade type (Buy/Sell)';
            $('select').eq(3).parent().parent().addClass('error');
            $('select').eq(3).parent().parent().find('.error-message').text(errors.trade_type);
            isValid = false;
        }

        if (!tradeLeverage) {
            errors.trade_leverage = 'Please select a leverage';
            $('select').eq(4).parent().parent().addClass('error');
            $('select').eq(4).parent().parent().find('.error-message').text(errors.trade_leverage);
            isValid = false;
        }

        formValid = isValid;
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

    // Form submission handler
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

        // Prepare form data
        const formData = {
            amount: parseFloat($('input[type="number"]').first().val()),
            trade_stake: tradeTypeSelect.val(),
            trade_value: parseFloat(tradeValueInput.val()),
            trade_pair: $('select').eq(1).val(),
            trade_interval: $('select').eq(2).val(),
            trade_type: $('select').eq(3).val(),
            trade_leverage: $('select').eq(4).val()
        };

        console.log('Submitting trade data:', formData);

        // Submit to your Laravel route
        $.ajax({
            url: '/trades', // Adjust this to your actual route
            method: 'POST',
            data: formData,
            success: function(response) {
                console.log('Trade submitted successfully:', response);

                if (response.status === 201) {
                    showAlert(response.message || 'Trade placed successfully!', 'success');

                    // Reset form
                    form[0].reset();
                    tradeValueContainer.removeClass('show');
                    tradeValueInput.removeClass('valid');
                    $('.input-field').removeClass('error');
                    $('.error-message').text('');

                    // You might want to refresh the balance or add the trade to a list
                    // updateBalance();
                    // addTradeToHistory(response.data);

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

                    // Display field-specific errors
                    Object.keys(errors).forEach(field => {
                        const fieldError = errors[field][0];

                        // Map field names to form elements
                        switch(field) {
                            case 'amount':
                                $('input[type="number"]').first().parent().addClass('error');
                                $('input[type="number"]').first().siblings('.error-message').text(fieldError);
                                break;
                            case 'trade_stake':
                                tradeTypeSelect.parent().parent().addClass('error');
                                tradeTypeSelect.parent().parent().find('.error-message').text(fieldError);
                                break;
                            case 'trade_value':
                                tradeValueInput.parent().addClass('error');
                                break;
                            case 'trade_pair':
                                $('select').eq(1).parent().parent().addClass('error');
                                $('select').eq(1).parent().parent().find('.error-message').text(fieldError);
                                break;
                            case 'trade_interval':
                                $('select').eq(2).parent().parent().addClass('error');
                                $('select').eq(2).parent().parent().find('.error-message').text(fieldError);
                                break;
                            case 'trade_type':
                                $('select').eq(3).parent().parent().addClass('error');
                                $('select').eq(3).parent().parent().find('.error-message').text(fieldError);
                                break;
                            case 'trade_leverage':
                                $('select').eq(4).parent().parent().addClass('error');
                                $('select').eq(4).parent().parent().find('.error-message').text(fieldError);
                                break;
                        }
                    });

                    errorMessage = 'Please correct the validation errors';

                } else if (xhr.status === 400) {
                    errorMessage = xhr.responseJSON?.message || 'Bad request - please check your input';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error - please try again later';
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

    // Additional helper functions (optional)

    // Function to update balance display (if you have a balance element)
    function updateBalance() {
        $.get('/user/balance', function(data) {
            if (data.balance !== undefined) {
                $('.card-title').first().text('$' + data.balance.toFixed(2));
            }
        }).fail(function() {
            console.warn('Could not fetch updated balance');
        });
    }

    // Function to add trade to history table (if you want real-time updates)
    function addTradeToHistory(trade) {
        const tableBody = $('tbody');
        const newRow = `
            <tr>
                <td>
                    <button class="btn btn-icon btn-round btn-warning btn-sm me-2">
                        <i class="fa fa-clock"></i>
                    </button>
                    Trade #${trade.trade_id}
                </td>
                <td class="text-end">${new Date().toLocaleString()}</td>
                <td class="text-end">$${trade.amount}</td>
                <td class="text-end">
                    <span class="badge badge-warning">Pending</span>
                </td>
            </tr>
        `;
        tableBody.prepend(newRow);
    }
});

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
@endsection
