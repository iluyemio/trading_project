<?php
namespace App\Http\Controllers;

use App\Http\Requests\PaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentMethodController extends Controller
{
    public function index()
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
            Log::error('Error fetching payment methods: ' .$paymentMethods);

            return response()->json([
                'success' => true,
                'data' => $paymentMethods
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching payment methods: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch payment methods'. $e->getMessage()
            ], 500);
        }
    }

    public function store(PaymentMethodRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = [
                'type' => $request->payment_type,
            ];

            // Add fields based on payment type
            if ($request->payment_type === 'bank') {
                $data = array_merge($data, [
                    'account_name' => $request->account_name,
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                ]);
            } else {
                $data = array_merge($data, [
                    'wallet_name' => $request->wallet_name,
                    'wallet_address' => $request->wallet_address,
                ]);
            }

            $paymentMethod = PaymentMethod::create($data);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment method created successfully',
                'data' => [
                    'id' => $paymentMethod->id,
                    'type' => $paymentMethod->type,
                    'details' => $paymentMethod->display_details,
                    'created_at' => $paymentMethod->created_at->format('Y-m-d'),
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating payment method: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment method'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $paymentMethod = PaymentMethod::findOrFail($id);

            $data = [
                'id' => $paymentMethod->id,
                'type' => $paymentMethod->type,
                'created_at' => $paymentMethod->created_at->format('Y-m-d'),
            ];

            // Add specific fields based on type
            if ($paymentMethod->type === 'bank') {
                $data = array_merge($data, [
                    'account_name' => $paymentMethod->account_name,
                    'bank_name' => $paymentMethod->bank_name,
                    'account_number' => $paymentMethod->account_number,
                ]);
            } else {
                $data = array_merge($data, [
                    'wallet_name' => $paymentMethod->wallet_name,
                    'wallet_address' => $paymentMethod->wallet_address,
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching payment method: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment method not found'
            ], 404);
        }
    }

    public function update(PaymentMethodRequest $request, $id)
    {
        try {
            DB::beginTransaction();

            $paymentMethod = PaymentMethod::findOrFail($id);

            $data = [
                'type' => $request->payment_type,
            ];

            // Clear opposite type fields and set current type fields
            if ($request->payment_type === 'bank') {
                $data = array_merge($data, [
                    'account_name' => $request->account_name,
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                    'wallet_name' => null,
                    'wallet_address' => null,
                ]);
            } else {
                $data = array_merge($data, [
                    'wallet_name' => $request->wallet_name,
                    'wallet_address' => $request->wallet_address,
                    'account_name' => null,
                    'bank_name' => null,
                    'account_number' => null,
                ]);
            }

            $paymentMethod->update($data);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment method updated successfully',
                'data' => [
                    'id' => $paymentMethod->id,
                    'type' => $paymentMethod->type,
                    'details' => $paymentMethod->display_details,
                    'created_at' => $paymentMethod->created_at->format('Y-m-d'),
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error updating payment method: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment method'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $paymentMethod = PaymentMethod::findOrFail($id);

            $paymentMethod->delete();

            return response()->json([
                'success' => true,
                'message' => 'Payment method deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting payment method: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete payment method'
            ], 500);
        }
    }
}
