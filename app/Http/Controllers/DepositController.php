<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Deposit;
use App\Models\PaymentMethod;
use Carbon\Carbon;

class DepositController extends Controller
{
    public function submitDeposit(Request $request)
    {
        try {
            // Validate the request
            $validator = Validator::make($request->all(), [
                'amount' => 'required|numeric|min:10',
                'payment_method' => 'required|exists:payment_methods,id',
                'transaction_reference' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:500',
          
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get the authenticated user
            $user = Auth::user();
            
            // Get the payment method details
            $paymentMethod = PaymentMethod::find($request->payment_method);
            
            if (!$paymentMethod) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment method selected'
                ], 400);
            }

            // Generate unique reference number
            $reference = $this->generateDepositReference();

            // Create the deposit record
            $deposit = new Deposit();
            $deposit->user_id = $user->id;
            $deposit->amount = $request->amount;
            $deposit->payment_method_id = $request->payment_method;
            $deposit->payment_method_type = $paymentMethod->type;
            $deposit->reference = $reference;
            $deposit->transaction_reference = $request->transaction_reference;
            $deposit->description = $request->description;
            $deposit->status = 'pending'; // pending, approved, rejected
            $deposit->created_at = Carbon::now();
            $deposit->updated_at = Carbon::now();
            
            // Save the deposit
            $deposit->save();

            // Log the deposit request
            \Log::info('Deposit request submitted', [
                'user_id' => $user->id,
                'username' => $user->username,
                'amount' => $request->amount,
                'payment_method' => $paymentMethod->name ?? $paymentMethod->type,
                'reference' => $reference,
                'transaction_reference' => $request->transaction_reference
            ]);

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Deposit request submitted successfully! Your request is being processed.',
                'deposit' => [
                    'id' => $deposit->id,
                    'reference' => $deposit->reference,
                    'amount' => $deposit->amount,
                    'payment_method' => $paymentMethod->name ?? $paymentMethod->type,
                    'status' => $deposit->status,
                    'created_at' => $deposit->created_at->format('Y-m-d H:i:s')
                ]
            ], 200);

        } catch (\Exception $e) {
            // Log the error
            \Log::error('Deposit submission failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your deposit request. Please try again.'
            ], 500);
        }
    }
    
    
 public function AdminDeposits()
    {
        try {
            // For web view (returning Blade template)
            $deposits = Deposit::with('user:id,first_name,last_name,email')
                ->orderBy('created_at', 'desc')
                ->get(); // or ->paginate(15) for pagination
            
            return view('dashboard.screens.admin.deposits', compact('deposits'));
            
        } catch (\Exception $e) {
            \Log::error('Error fetching deposits: ' . $e->getMessage());
            return back()->with('error', 'Failed to fetch deposits: ' . $e->getMessage());
        }
    }

  
    /**
     * Generate unique deposit reference number
     */
    private function generateDepositReference()
    {
        do {
            // Generate reference with format: DEP-YYYYMMDD-XXXXXX
            $reference = 'DEP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        } while (Deposit::where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * Get payment methods for the dropdown
     */
    public function getPaymentMethods()
    {
        try {
             $paymentMethods = PaymentMethod::orderBy('created_at', 'desc')
                ->get()
                ->map(function ($method) {
                    return [
                        'id' => $method->id,
                        'type' => $method->type,
                        'name' => $method->bank_name ?? $method->wallet_name,
                        'details' => $method->display_details,
                        'created_at' => $method->created_at->format('Y-m-d'),
                    ];
                });
            

            return response()->json([
                'success' => true,
                'data' => $paymentMethods
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to load payment methods', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load payment methods'
            ], 500);
        }
    }
}
