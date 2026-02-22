<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TradeModel extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'trade_id',
        'amount',
        //'trade_stake',
        //'trade_value',
        'trade_pair',
        'trade_interval',
        'trade_type',
        'trade_leverage',
        'status',
        'entry_time',
        'expires_at',
        'market_type',
        'trade_profit',
        'stop_loss'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'trade_value' => 'decimal:4',
        'entry_time' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected $dates = [
        'entry_time',
        'expires_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the user that owns the trade
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for active trades
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for completed trades
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for cancelled trades
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Check if trade is active
     */
    public function isActive()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if trade is completed
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Check if trade is cancelled
     */
    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if trade is expired
     */
    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get trade duration in minutes
     */
    public function getDurationAttribute()
    {
        if (!$this->entry_time || !$this->exit_time) {
            return null;
        }

        return $this->entry_time->diffInMinutes($this->exit_time);
    }

    /**
     * Get formatted profit/loss
     */


    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute()
    {
        switch ($this->status) {
            case 'pending':
                return 'badge-warning';
            case 'completed':
                return $this->profit_loss >= 0 ? 'badge-success' : 'badge-danger';
            case 'cancelled':
                return 'badge-secondary';
            default:
                return 'badge-primary';
        }
    }

    /**
     * Get trade type icon
     */
    public function getTradeTypeIconAttribute()
    {
        return $this->trade_type === 'Buy' ? 'fa-arrow-up text-success' : 'fa-arrow-down text-danger';
    }
}
