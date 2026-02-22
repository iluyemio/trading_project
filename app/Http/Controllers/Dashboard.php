<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeEmail;
use App\Models\PaymentMethod;
use App\Models\TradeModel;
use App\Models\Transaction;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Dashboard extends Controller
{
    //
public function dashboardPage()
{
    $user = Auth::user();
    $userId = $user->id;

    $transactions = Transaction::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
 $trade = TradeModel::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();

$investmentBal = Deposit::where('user_id', $userId)->where('status', 'Approved')->sum('amount');
    // $investmentBal =  $user->wallet;
$profitBal = TradeModel::where('user_id', $userId)
            ->where('status', 'closed') 
            ->sum('profit');

    $walletBal = $user->wallet;

    $totalBal = $walletBal += $profitBal; // Only wallet + profit

    return view('dashboard.screens.index', compact(
        'transactions',
        'investmentBal',
        'profitBal',
        'walletBal',
        'totalBal',
        'trade'
    ));
}


    public function tradingViewPage () {
$user = Auth::user();

           $transactions = TradeModel::where('user_id', $user->id)->latest()->paginate(5);
        return view('dashboard.screens.trading_view', compact("transactions"));
    }

    public function profilePage () {
        return view('dashboard.screens.profile');
    }
       public function tradePlanPage () {
        return view('dashboard.screens.trade_plan');
    }
        public function depositPage () {
             $user = Auth::user();
    $userId = $user->id;

 
 $trade = TradeModel::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();

    
    $profitBal = TradeModel::where('user_id', $userId)->sum('profit');
    $walletBal = $user->wallet;

    $totalBal = $walletBal + $profitBal; 
        return view('dashboard.screens.deposit', compact('totalBal'));
    }
            public function withdrawPage () {
                             $user = Auth::user();
    $userId = $user->id;

 
 $trade = TradeModel::where('user_id', $userId)->get();

    
    $profitBal = TradeModel::where('user_id', $userId)->sum('profit');
    $walletBal = $user->wallet;

    $totalBal = $walletBal + $profitBal; 
        return view('dashboard.screens.withdraw', compact('totalBal'));
    }



public function AdminDashboardPage()
{
    $user = Auth::user();

    $allUsers = User::where('role', 'user')->count();

    $activeTraders = TradeModel::where('status', 'pending')->count();

    $pendingVerification = User::where('isVerified', false)->where('role', 'user')->count();

    $suspendedAcct = User::where('isBlocked', true)->where('role', 'user')->count();

    return view('dashboard.screens.admin.dashboard', compact('allUsers', 'activeTraders', 'pendingVerification', 'suspendedAcct'));
}


// In your Controller (e.g., TradeController.php)

public function allTrades()
{
    $trades = TradeModel::with('user')
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);

    return view('dashboard.screens.admin.trade', compact('trades'));
}


   public function getTransactionsForAddFundsForAdmin(Request $request)
    {
        try {
            $limit = $request->get('limit', 10);
            
            $transactions = Transaction::with('user:id,first_name,last_name,email')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'user_name' => $transaction->user->first_name . ' ' . $transaction->user->last_name,
                        'email' => $transaction->user->email,
                        'amount' => $transaction->amount,
                        'description' => $transaction->description,
                        'previous_balance' => $transaction->previous_balance,
                        'new_balance' => $transaction->new_balance,
                        'type' => $transaction->type,
                        'created_at' => $transaction->created_at->toISOString()
                    ];
                });

            return response()->json([
                'success' => true,
                'transactions' => $transactions
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching wallet transactions', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load transactions'
            ], 500);
        }
    }





public function updateWallet(Request $request)
{
    try {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'amount' => 'required|numeric|not_in:0',
            'description' => 'nullable|string|max:255',
            'reference' => 'required|string',
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email address',
            'email.exists' => 'User with this email does not exist',
            'amount.required' => 'Amount is required',
            'amount.numeric' => 'Amount must be a valid number',
            'amount.not_in' => 'Amount cannot be zero',
            'description.max' => 'Description cannot exceed 255 characters',
            'reference.required' => 'Reference is required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Find the user
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $amount = (float) $request->amount;
        $description = $request->description;
        $reference = $request->reference;

        // Use database transaction to ensure data consistency
        DB::beginTransaction();

        try {
            // Find the deposit record using the reference
            $deposit = Deposit::where('reference', $reference)->first();
            
            if (!$deposit) {
                return response()->json([
                    'success' => false,
                    'message' => 'Deposit record not found with the provided reference'
                ], 404);
            }

            // Check if deposit is already approved
            if ($deposit->status === 'Approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'This deposit has already been approved'
                ], 400);
            }

            // Update user wallet balance
            $previousBalance = $user->wallet;
            $newBalance = $previousBalance + $amount;
            
            // Log before update
            Log::info('Attempting wallet update', [
                'user_id' => $user->id,
                'previous_balance' => $previousBalance,
                'amount' => $amount,
                'new_balance' => $newBalance,
                'deposit_reference' => $reference
            ]);

            // Update user wallet
            $user->wallet += $amount;
            $userSaved = $user->save();
            
            if (!$userSaved) {
                throw new \Exception('Failed to update user wallet balance');
            }

            // Update deposit status to approved
            $deposit->status = 'Approved';
            $depositUpdated = $deposit->save();

            if (!$depositUpdated) {
                throw new \Exception('Failed to update deposit status');
            }

            // Create wallet transaction record
            $transactionData = [
                'reference' => 'TXN' . date('YmdHis') . rand(10, 99),
                'user_id' => $user->id,
                'amount' => $amount,
                'previous_balance' => $previousBalance,
                'new_balance' => $user->wallet,
                'description' => $description ?: 'Deposit approval - Ref: ' . $reference,
                'type' => 'credit',
                'status' => 'completed',
               
            ];

            Log::info('Creating transaction record', $transactionData);

            $transaction = Transaction::create($transactionData);

            if (!$transaction) {
                throw new \Exception('Failed to create transaction record');
            }

            DB::commit();

            // Log the successful transaction
            Log::info('Wallet updated and deposit approved successfully by admin', [
                'admin_id' => auth()->id(),
                'user_id' => $user->id,
                'user_email' => $user->email,
                'amount' => $amount,
                'previous_balance' => $previousBalance,
                'new_balance' => $user->wallet,
                'transaction_id' => $transaction->id,
                'deposit_id' => $deposit->id,
                'deposit_reference' => $reference
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Wallet updated and deposit approved successfully. New balance: $' . number_format($user->wallet, 2),
                'transaction' => [
                    'id' => $transaction->id,
                    'user_name' => $user->first_name . ' ' . $user->last_name,
                    'email' => $user->email,
                    'amount' => $amount,
                    'description' => $description,
                    'previous_balance' => $previousBalance,
                    'new_balance' => $user->wallet,
                   
                    'deposit_status' => 'Approved',
                    'created_at' => $transaction->created_at->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Wallet update and deposit approval transaction failed', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'user_email' => $request->email,
                'amount' => $amount,
                'reference' => $reference,
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update wallet and approve deposit: ' . $e->getMessage()
            ], 500);
        }

    } catch (\Exception $e) {
        Log::error('Wallet update outer error', [
            'error_message' => $e->getMessage(),
            'error_file' => $e->getFile(),
            'error_line' => $e->getLine(),
            'request' => $request->all(),
            'stack_trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred: ' . $e->getMessage()
        ], 500);
    }
}

public function addFunds()
{
    // $trades = TradeModel::with('user')
    //                   ->orderBy('created_at', 'desc')
    //                   ->paginate(10);

    return view('dashboard.screens.admin.add_amount');
}


public function updateProfit(Request $request, $id)
{
    try {
        // Add debugging
        \Log::info('Update profit request received', [
            'trade_id' => $id,
            'request_data' => $request->all()
        ]);
        
        $request->validate([
            'profit' => 'required|numeric',
            'status' => 'required|in:pending,completed,closed,cancelled,expired'
        ]);
        
        $trade = TradeModel::findOrFail($id);
        
        // Store original values for comparison
        $originalProfit = $trade->profit;
        $originalStatus = $trade->status;
        
        // Get the user from the trade relationship
        $user = $trade->user;
        
        if (!$user) {
            throw new \Exception('User not found for this trade');
        }
        
        // Calculate balances
        $previousBalance = $user->wallet ?? 0;
        $tradeAmount = $trade->amount ?? 0;
        $profitAmount = $request->profit;
        
        // Calculate new balance based on profit/loss
        if ($profitAmount > 0) {
            // Profit: add trade amount back to wallet
            $user->wallet += $tradeAmount;
            $newBalance = $previousBalance + $tradeAmount;
            $amountToReturn = $tradeAmount;
        } elseif ($profitAmount < 0) {
            // Loss: subtract loss from trade amount, but don't go below 0
            $absLoss = abs($profitAmount);
            
            if ($absLoss >= $tradeAmount) {
                // Loss is greater than or equal to trade amount - return nothing
                $amountToReturn = 0;
                $newBalance = $previousBalance; // No change to wallet
            } else {
                // Loss is less than trade amount - return the remaining amount
                $amountToReturn = $tradeAmount - $absLoss;
                $user->wallet += $amountToReturn;
                $newBalance = $previousBalance + $amountToReturn;
            }
        } else {
            // No profit, no loss: return original trade amount
            $user->wallet += $tradeAmount;
            $newBalance = $previousBalance + $tradeAmount;
            $amountToReturn = $tradeAmount;
        }
        
        $user->save();
        
        // ✅ Only update profit if it's a profit (positive), don't record losses in profit field
        if ($profitAmount > 0) {
            $trade->profit = $profitAmount;
        }
        
            if ($profitAmount < 0) {
            $trade->profit_loss = $profitAmount;
        }
        
        // ✅ Always update status
        $trade->status = $request->status;
        $saved = $trade->save();
        
        // Create transaction for returning trade amount (if any amount to return)
        if ($amountToReturn > 0) {
            $tradeReturnData = [
                'reference' => 'TRAr' . date('YmdHis') . rand(1000, 9999),
                'user_id' => $user->id,
                'amount' => $amountToReturn,
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'description' => "Trade amount returned from trade #{$trade->id}" . 
                                ($profitAmount < 0 ? " (after deducting loss of " . abs($profitAmount) . ")" : ""),
                'type' => 'credit',
                'status' => 'completed'
            ];
            
            \Log::info('Creating trade return transaction', $tradeReturnData);
            $tradeReturnTransaction = Transaction::create($tradeReturnData);
            
            if (!$tradeReturnTransaction) {
                throw new \Exception('Failed to create trade return transaction record');
            }
        }
        
        // Create transaction for profit/loss record
        if ($profitAmount > 0) {
            $profitTransactionData = [
                'reference' => 'TRAp' . date('YmdHis') . rand(1000, 9999),
                'user_id' => $user->id,
                'amount' => $profitAmount,
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'description' => "Profit from trade #{$trade->id}",
                'type' => 'profit',
                'status' => 'completed'
            ];
            
            \Log::info('Creating profit transaction', $profitTransactionData);
            $profitTransaction = Transaction::create($profitTransactionData);
            
            if (!$profitTransaction) {
                throw new \Exception('Failed to create profit transaction record');
            }
        } elseif ($profitAmount < 0) {
            // Create loss transaction
            $lossTransactionData = [
                'reference' => 'TRAl' . date('YmdHis') . rand(1000, 9999),
                'user_id' => $user->id,
                'amount' => abs($profitAmount),
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'description' => "Loss from trade #{$trade->id}",
                'type' => 'loss',
                'status' => 'completed'
            ];
            
            \Log::info('Creating loss transaction', $lossTransactionData);
            $lossTransaction = Transaction::create($lossTransactionData);
            
            if (!$lossTransaction) {
                throw new \Exception('Failed to create loss transaction record');
            }
        }
        
        \Log::info('Trade update result', [
            'saved' => $saved,
            'trade_id' => $trade->id,
            'original_profit' => $originalProfit,
            'new_profit' => $trade->profit,
            'original_status' => $originalStatus,
            'new_status' => $trade->status,
            'previous_balance' => $previousBalance,
            'new_balance' => $newBalance,
            'trade_amount' => $tradeAmount,
            'amount_returned' => $amountToReturn,
            'profit_loss_amount' => $profitAmount
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Trade profit updated successfully!',
            'trade' => $trade->load('user'),
            'wallet_balance' => $newBalance,
            'amount_returned' => $amountToReturn
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Trade not found'
        ], 404);
    } catch (\Exception $e) {
        \Log::error('Update profit error', [
            'trade_id' => $id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'success' => false,
            'message' => 'Error updating trade: ' . $e->getMessage()
        ], 500);
    }
}
public function userManagement()
{
    // Check if user has admin permissions
    if (!Auth::user() || Auth::user()->role !== 'admin') {
        abort(403, 'Unauthorized access');
    }

    // Users pending email verification
    $pendingVerifications = User::where('isVerified', false)
                                ->where('role', 'user')
                                ->orderBy('created_at', 'desc')
                                ->paginate(5);

    // Active users (verified and not blocked) - Fixed pagination count
    $activeUsers = User::where('isVerified', true)
                       ->where('isBlocked', false)
                       ->where('role', 'user')
                       ->orderBy('created_at', 'desc')
                       ->paginate(5);

    // Suspended/Blocked users
    $suspendedAccts = User::where('isBlocked', true)
                         ->where('role', 'user')
                         ->orderBy('updated_at', 'desc')
                         ->paginate(5);

    // Get counts for dashboard stats
    $stats = [
        'total_users' => User::where('role', 'user')->count(),
        'pending_count' => $pendingVerifications->total(),
        'active_count' => $activeUsers->total(),
        'suspended_count' => $suspendedAccts->total(),
    ];

    return view('dashboard.screens.admin.user_management', compact(
        'pendingVerifications',
        'activeUsers',
        'suspendedAccts',
        'stats'
    ));
}

public function suspendUser(User $user)
{
    if (!Auth::user() || Auth::user()->role !== 'admin') {
        abort(403, 'Unauthorized access');
    }

    if ($user->role === 'admin') {
        return response()->json(['error' => 'Cannot suspend admin users'], 403);
    }

    $user->update(['isBlocked' => true]);

    return response()->json(['success' => 'User suspended successfully']);
}
public function restoreUser(User $user)
{
    if (!Auth::user() || Auth::user()->role !== 'admin') {
        abort(403, 'Unauthorized access');
    }

    if ($user->role === 'admin') {
        return response()->json(['error' => 'Cannot suspend admin users'], 403);
    }

    $user->update(['isBlocked' => false]);

    return response()->json(['success' => 'User Restored successfully']);
}
public function activate(User $user) {
    try {
        // Check authentication
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => "You don't have the right to perform this action"
            ], 401);
        }

        // Debug: Log current user status
        Log::info("Attempting to activate user {$user->id}. Current status - isVerified: " .
                 ($user->isVerified ? 'true' : 'false') .
                 ", email_verified_at: " . $user->email_verified_at);

        // Check if user is already verified
        // Make sure to check both conditions properly
        if ($user->isVerified == true || $user->isVerified === 1) {
            return response()->json([
                'success' => false,
                'message' => 'User is already verified and active',
                'debug' => [
                    'isVerified' => $user->isVerified,
                    'email_verified_at' => $user->email_verified_at
                ]
            ], 400);
        }

        // Update user verification status
        $updated = $user->update([
            'isVerified' => true,
            'email_verified_at' => now(),
        ]);

        if (!$updated) {
            throw new \Exception('Failed to update user verification status');
        }

        // Refresh the model to get updated data
        $user->refresh();

        // Send welcome email (using queue for better performance)
        Mail::to($user->email)->send(new WelcomeEmail($user));

        Log::info("User {$user->id} activated by admin " . Auth::id() . " and welcome email queued");

        return response()->json([
            'success' => true,
            'message' => 'User approved successfully and welcome email sent'
        ]);

    } catch (\Exception $e) {
        Log::error("Error activating user {$user->id}: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Failed to approve user. Please try again.',
            'debug' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}

public function deleteUser(User $user)
{
    if (!Auth::user() || Auth::user()->role !== 'admin') {
        return response()->json(['error' => 'Unauthorized access'], 403);
    }

    if ($user->role === 'admin') {
        return response()->json(['error' => 'Cannot delete admin users'], 403);
    }

    try {
        // Consider using soft deletes instead of hard delete
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);

    } catch (\Exception $e) {
        \Log::error('Delete user error:', [
            'error' => $e->getMessage(),
            'user_id' => $user->id
        ]);

        return response()->json([
            'error' => 'Failed to delete user'
        ], 500);
    }
}

public function adminPaymentPage()
{
     $paymentMethods = PaymentMethod::orderBy('created_at', 'desc')->get();
    return view('dashboard.screens.admin.payment', compact('paymentMethods'));
}
}
