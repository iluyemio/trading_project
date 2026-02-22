<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use App\Models\TradeModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\Transaction;



class TradeController extends Controller
{
    /**
     * Display a listing of trades for the authenticated user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();

            // Get trades with pagination
            $trades = TradeModel::where('user_id', $user->id)
                ->with(['user:id,name,email'])
                ->orderBy('created_at', 'desc')
                ->paginate(5);

            // If it's an AJAX request, return JSON
            if ($request->ajax()) {
                return response()->json([
                    'status' => 200,
                    'message' => 'Trades retrieved successfully',
                    'data' => $trades,
                ]);
            }

            // Return view for regular requests
            return view('dashboard.trades.index', compact('trades'));

        } catch (\Exception $e) {
            Log::error('Error fetching trades: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'status' => 500,
                    'message' => 'Error fetching trades',
                    'error' => "Error"
                ], 500);
            }

            return back()->with('error', 'Error fetching trades');
        }
    }

 



    public function store(Request $request)
    {
        try {
            // Enhanced validation with custom messages
            $validator = Validator::make($request->all(), [
                'amount' => 'required|numeric|min:0.01|max:100000',
                'trade_profit' => 'required|string',
                'stop_loss' => 'required|string',
                // 'trade_value' => 'required|numeric|min:0.01',
                'trade_pair' => 'required|string',
                'trade_interval' => 'required|string',
                'trade_type' => 'required|string',
                'trade_leverage' => 'required|string',
                'market_type' => 'required|string'
            ], [
                'amount.required' => 'Trade amount is required',
                'amount.min' => 'Minimum trade amount is $10',
                'amount.max' => 'Maximum trade amount is $100,000',
                'trade_profit' => 'Please enter a value',
                'stop_loss' => 'Please enter a value',
                // 'trade_value.required' => 'Trade value is required',
                // 'trade_value.min' => 'Trade value must be greater than 0',
                'trade_pair.required' => 'Please select a trading pair',
                'trade_interval.required' => 'Please select a trade interval',
                'trade_type.required' => 'Please select Buy or Sell',
                'trade_type.in' => 'Trade type must be either Buy or Sell',
                'trade_leverage.required' => 'Please select a leverage option'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $amount = $request->amount;
$currBal = $this->getUserTotalBalance($user);

// Check if user has sufficient balance
if (!$this->checkUserBalance($user, $amount)) {
    return response()->json([
        'status' => 400,
        'message' => 'Insufficient balance to place this trade. Current balance: $' . number_format($currBal, 2)
    ], 400);
}



            DB::beginTransaction();

            // Create the trade
            $trade = TradeModel::create([
                'user_id' => $user->id,
                'trade_id' => $this->generateTradeId(),
                'amount' => $amount,
                'trade_profit' => $request->trade_profit,
                'stop_loss' => $request->stop_loss,
                // 'trade_value' => $request->trade_value,
                'trade_pair' => $request->trade_pair,
                'trade_interval' => $request->trade_interval,
                'trade_type' => $request->trade_type,
                'trade_leverage' => $request->trade_leverage,
                'market_type' => $request->market_type,
                'status' => 'pending',
                'entry_time' => now(),
                'expires_at' => $this->calculateExpiryTime($request->trade_interval),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Deduct amount from user's balance
$user->wallet -= $request->amount;
$user->save();
            DB::commit();
              $previousBalance = $user->wallet;
            $newBalance = $user->wallet -= $request->amount;
    $transactionData = [
                'reference' => 'TRAq' . date('YmdHis') . rand(10, 99),
                'user_id' => $user->id,
                'amount' => $amount,
                'previous_balance' => $previousBalance,
                'new_balance' =>$newBalance,
                'type' => 'debit',
                'status'=>'completed'
            ];

          

            $transaction = Transaction::create($transactionData);
            // Log successful trade
            Log::info('Trade placed successfully', [
                'user_id' => $user->id,
                'trade_id' => $trade->trade_id,
                'amount' => $amount,
                'leverage' => $request->trade_leverage,
            ]);

            return response()->json([
                'status' => 201,
                'message' => 'Trade placed successfully! Trade ID: ' . $trade->trade_id,
                'data' => [
                    'trade_id' => $trade->trade_id,
                    'amount' => $amount,
                    'trade_pair' => $request->trade_pair,
                    'trade_type' => $request->trade_type,
                    'leverage' => $request->trade_leverage,
                    'status' => 'pending',
                    'expires_at' => $trade->expires_at->format('Y-m-d H:i:s'),
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error placing trade: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'request_data' => $request->all(),
                'stack_trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 500,
                'message' => $e,
            ], 500);
        }
    }




   public function withdraw(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User does not exist'
                ], 404);
            }

            // Validation
            $validator = Validator::make($request->all(), [
                'currency' => 'required',
                'amount' => 'required|numeric|min:5',
                'wallet_address' => 'required_unless:currency,Bank|string|max:255',
                // 'bank_details' => 'required_if:currency,Bank|string|max:500',
                'additional_details' => 'nullable|string|max:1000'
            ], [
                'amount.min' => 'Minimum withdrawal amount is $5',
                'wallet_address.required_unless' => 'Wallet address is required for crypto withdrawals',
                // 'bank_details.required_if' => 'Bank details are required for bank wire transfers'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $amount = $request->amount;
            $networkFee = 1; // $1 network fee
            $totalAmount = $amount + $networkFee;

            // Check if user has sufficient balance
            if ($user->wallet < $totalAmount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient funds. You need $' . number_format($totalAmount, 2) . ' (including $1 network fee)'
                ], 400);
            }

           
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal request submitted successfully! Your request will be processed within 24 hours.',
                // 'withdrawal' => [
                //     'reference' => $withdrawal->withdrawal_reference,
                //     'amount' => $amount,
                //     'currency' => $request->currency,
                //     'network_fee' => $networkFee,
                //     'total_amount' => $totalAmount,
                //     'status' => 'pending'
                // ],
                'new_balance' => number_format($user->amount, 2)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your withdrawal request.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

public function deposit(Request $request)
    {
        try {
            // Validation
            $validated = $request->validate([
                'amount' => [
                    'required',
                    'numeric',
                    'min:10',
                    'max:1000000'
                ],
                'payment_method' => [
                    'required'
                ],
                'transaction_reference' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'description' => [
                    'nullable',
                    'string',
                    'max:1000'
                ],
                // 'terms' => [
                //     'required',
                //     'accepted'
                // ]
            ], [
                'amount.required' => 'Please enter the deposit amount.',
                'amount.numeric' => 'Amount must be a valid number.',
                'amount.min' => 'Minimum deposit amount is $10.00.',
                'amount.max' => 'Maximum deposit amount is $1,000,000.00.',
                'payment_method.required' => 'Please select a payment method.',
                'payment_method.in' => 'Please select a valid payment method.',
                'terms.required' => 'You must agree to the terms and conditions.',
                'terms.accepted' => 'You must agree to the terms and conditions.'
            ]);



            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Deposit request submitted successfully! We will process your deposit within 24 hours.',

            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Deposit submission failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your deposit. Please try again or contact support.'
            ], 500);
        }
    }

    /**
     * Display the specified trade
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $user = Auth::user();

            $trade = TradeModel::where('user_id', $user->id)
                ->where('id', $id)
                ->with(['user:id,name,email'])
                ->first();

            if (!$trade) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Trade not found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Trade retrieved successfully',
                'data' => $trade
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching trade: ' . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'Error fetching trade',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get trade history with filters
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function history(Request $request)
    {
        try {
            $user = Auth::user();
            $query = TradeModel::where('user_id', $user->id);

            // Apply filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('trade_type')) {
                $query->where('trade_type', $request->trade_type);
            }

            if ($request->filled('trade_pair')) {
                $query->where('trade_pair', $request->trade_pair);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            // Get paginated results
            $trades = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'status' => 200,
                'message' => 'Trade history retrieved successfully',
                'data' => $trades,
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching trade history: ' . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'Error fetching trade history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel a pending trade
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancel($id)
    {
        try {
            $user = Auth::user();

            $trade = TradeModel::where('user_id', $user->id)
                ->where('id', $id)
                ->where('status', 'pending')
                ->first();

            if (!$trade) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Trade not found or cannot be cancelled'
                ], 404);
            }

            DB::beginTransaction();

            // Update trade status
            $trade->update([
                'status' => 'cancelled',
                'closed_at' => now()
            ]);

            // Refund the amount to user's balance
            $this->refundUserBalance($user, $trade->amount);

            DB::commit();

            Log::info('Trade cancelled successfully', [
                'user_id' => $user->id,
                'trade_id' => $trade->trade_id
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Trade cancelled successfully',
                'data' => $trade
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error cancelling trade: ' . $e->getMessage());

            return response()->json([
                'status' => 500,
                'message' => 'Error cancelling trade',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    private function generateTradeId()
    {
        return 'TRD' . strtoupper(uniqid()) . rand(100, 999);
    }


private function calculateExpiryTime($interval)
{
    $now = now();
    switch ($interval) {
        // case '1min':
        // return $now->addMinute();
        case '1hour':
        return $now->addHour();
        case '2hour':
        return $now->addHours(2); 
        case '1day':
            return $now->addDay();
        case '3days':
            return $now->addDays(3);
        case '7days':
            return $now->addDays(7);
        case '14days':
            return $now->addDays(14);
        case '21days':
            return $now->addDays(21);
        case '1month':
            // return $now->addMonth();
        default:
            return $now->addDay(); // Default to 1 day instead of 5 minutes
    }
}



private function checkUserBalance($user, $amount)
{
    // Get the base wallet balance
    $walletBalance = $user->wallet ?? 0;
    
    // Method 1: If you have the trades relationship defined
    if (method_exists($user, 'trades')) {
        $totalTradeProfit = $user->trades()
            ->sum('profit'); // or 'prit' if that's your column name
    } else {
        // Method 2: Direct database query without relationship
        $totalTradeProfit = TradeModel::where('user_id', $user->id)
            ->sum('profit'); // or 'prit' if that's your column name
    }
    
    // Calculate total available balance (wallet + trade profits)
    $totalAvailableBalance = $walletBalance + $totalTradeProfit;
    
    // Check if user has sufficient balance
    return $totalAvailableBalance >= $amount;
}




private function getUserTotalBalance($user)
{
    // Get the base wallet balance
    $walletBalance = $user->wallet ?? 0;
    
    // Method 1: If you have the trades relationship defined
    if (method_exists($user, 'trades')) {
        $totalTradeProfit = $user->trades()
            ->sum('profit'); // or 'prit' if that's your column name
    } else {
        // Method 2: Direct database query without relationship
        $totalTradeProfit = TradeModel::where('user_id', $user->id)
            ->sum('profit'); // or 'prit' if that's your column name
    }
    
    // Return total available balance
    return $walletBalance + $totalTradeProfit;
}



    /**
     * Deduct amount from user's balance
     *
     * @param User $user
     * @param float $amount
     * @return void
     */
    private function deductUserBalance($user, $amount)
    {
        $user->decrement('wallet', $amount);
    }

    /**
     * Refund amount to user's balance
     *
     * @param User $user
     * @param float $amount
     * @return void
     */
    private function refundUserBalance($user, $amount)
    {
        $user->increment('balance', $amount);
    }
    
    

public function checkExpiry(){
    $expiredTrades = TradeModel::where('expires_at', '<=', now()->setTimezone('UTC'))
                               ->where('status', '!=', 'closed')
                               ->get();
    
    if($expiredTrades->count() > 0){
        foreach($expiredTrades as $trade){
            // Close the trade
            $trade->status = 'closed';
            $trade->save();
            
            // Get user and store previous balance
            $user = $trade->user;
            $previousBalance = $user->wallet;
            
            // Add the trade amount back to user's wallet
            $user->wallet += $trade->amount;
            $user->save();
            
            // Create wallet transaction record
            $transactionData = [
                'reference' => 'TRAq' . date('YmdHis') . rand(10, 99),
                'user_id' => $user->id,
                'amount' => $trade->amount,
                'previous_balance' => $previousBalance,
                'new_balance' => $user->wallet,
                'description' => "Trade expired - amount refunded",
                'type' => 'credit',
                'status' => 'completed'
            ];
           
            $transaction = Transaction::create($transactionData);
        }
    }
}
}
