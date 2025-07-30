<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeEmail;
use App\Models\PaymentMethod;
use App\Models\TradeModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Dashboard extends Controller
{
    //
public function dashboardPage()
{
    $user = Auth::user();
    $userId = $user->id;

    $transactions = TradeModel::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();

    $investmentBal = TradeModel::where('user_id', $userId)->sum('amount');
    $profitBal = TradeModel::where('user_id', $userId)->sum('profit');
    $walletBal = $user->wallet;

    $totalBal = $walletBal + $profitBal; // Only wallet + profit

    return view('dashboard.screens.index', compact(
        'transactions',
        'investmentBal',
        'profitBal',
        'walletBal',
        'totalBal'
    ));
}


    public function tradingViewPage () {
$user = Auth::user();

           $transactions = TradeModel::latest()->paginate(5);
        return view('dashboard.screens.trading_view', compact("transactions"));
    }

    public function profilePage () {
        return view('dashboard.screens.profile');
    }
       public function tradePlanPage () {
        return view('dashboard.screens.trade_plan');
    }
        public function depositPage () {
        return view('dashboard.screens.deposit');
    }
            public function withdrawPage () {
        return view('dashboard.screens.withdraw');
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
            'status' => 'required|in:pending,completed,cancelled,expired'
        ]);

        $trade = TradeModel::findOrFail($id);
        $trade->profit = $request->profit;
        $trade->status = $request->status;
        $saved = $trade->save();

        \Log::info('Trade update result', [
            'saved' => $saved,
            'trade_id' => $trade->id,
            'new_profit' => $trade->profit,
            'new_status' => $trade->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Trade profit updated successfully!',
            'trade' => $trade->load('user')
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        \Log::error('Update profit error', [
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
