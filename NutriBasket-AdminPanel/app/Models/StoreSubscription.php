<?php

namespace App\Models;

use App\Scopes\ZoneScope;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StoreSubscription extends Model
{
    use HasFactory;
    protected $guarded = ['id'];


    protected $casts = [
        // 'expiry_date'=> 'datetime',
        'price'=>'float',
        'validity'=>'integer',
        'chat'=>'integer',
        'review'=>'integer',
        'package_id'=>'integer',
        'status'=>'integer',
        'pos'=>'integer',
        'default'=>'integer',
        'mobile_app'=>'integer',
        'total_package_renewed'=>'integer',
        'self_delivery'=>'integer',
        'store_id'=>'integer',
        'max_order'=>'string',
        'max_product'=>'string',
        'marketing_entitlements'=>'array',
    ];

    public function package()
    {
        return $this->belongsTo(SubscriptionPackage::class,'package_id');
    }
    public function transcations()
    {
        return $this->hasMany(SubscriptionTransaction::class,'store_id');
    }
    public function last_transcations()
    {
        return $this->hasOne(SubscriptionTransaction::class,'store_subscription_id')->latestOfMany();
    }
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    protected static function booted()
    {
        static::addGlobalScope(new ZoneScope);
    }
    public function getExpiryDateParsedAttribute($value){
        return Carbon::parse($this->expiry_date) ;
    }

    /**
     * Marketing benefits are available only while this subscription is active
     * and its expiry date has not passed. A stored entitlement snapshot keeps
     * existing subscribers stable if an administrator later edits a package.
     */
    public function scopeActiveForMarketing($query)
    {
        return $query->where('status', 1)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', now()->toDateString());
    }

    public function isMarketingActive(): bool
    {
        return (int) $this->status === 1
            && !empty($this->expiry_date)
            && Carbon::parse($this->expiry_date)->endOfDay()->isFuture();
    }

    public function hasMarketingEntitlement(string $key): bool
    {
        if (!$this->isMarketingActive()) {
            return false;
        }

        $entitlements = $this->marketing_entitlements ?? [];
        return filter_var(data_get($entitlements, $key, false), FILTER_VALIDATE_BOOLEAN);
    }

    public function getMarketingLimit(string $key, int $default = 0): int
    {
        if (!$this->isMarketingActive()) {
            return 0;
        }

        $value = data_get($this->marketing_entitlements ?? [], $key, $default);
        return is_numeric($value) ? max(0, (int) $value) : $default;
    }
}
