<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'account_name',
        'bank_name',
        'account_number',
        'wallet_name',
        'wallet_address',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor to get masked account number for security
    public function getMaskedAccountNumberAttribute()
    {
        if ($this->account_number) {
            return $this->account_number;
        }
        return null;
    }

    // Accessor to get masked wallet address
    public function getMaskedWalletAddressAttribute()
    {
        if ($this->wallet_address) {
            return $this->wallet_address;
        }
        return null;
    }

    // Get display details based on type
    // public function getDisplayDetailsAttribute()
    // {
    //     if ($this->type === 'bank') {
    //         return $this->account_name . ' - ' . $this->bank_name . ' (' . $this->masked_account_number . ')';
    //     } else {
    //         return $this->wallet_name . ' - ' . $this->masked_wallet_address;
    //     }
    // }
    // Get display details based on type
public function getDisplayDetailsAttribute()
{
    if ($this->type === 'bank') {
        return [
            'account_name' => $this->account_name,
            'bank_name' => $this->bank_name,
            'account_number' => $this->account_number,
            'display_text' => $this->account_name . ' - ' . $this->bank_name . ' (' . $this->masked_account_number . ')'
        ];
    } else {
        return [
            'wallet_name' => $this->wallet_name,
            'wallet_address' => $this->wallet_address,
            'display_text' => $this->wallet_name . ' - ' . $this->masked_wallet_address
        ];
    }
}
}
