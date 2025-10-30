<?php

namespace App\Models;

//use App\Models\Scopes\RouterIspScope;
use App\Models\RouterTelemetry;
use App\Models\Scopes\RouterIspScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Router extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * These now include all the new fields for detailed router info.
     */
    protected $fillable = [
        'ministry_id', 'manager_id', 'creator_id',
        'mac_address', 'gateway', 'subnet_mask', 'dns_primary', 'dns_secondary',
        'ipv4_address', 'icmp_enabled', 'router_model','acs_product_class',
        'tj_box_quantity', 'tj_box_remarks', 'patch_cord_quantity',
        'patch_cord_remarks', 'other_remarks', 'tr069_status',
        // New fields for static info
        'serial_number', 'software_version', 'hardware_version', 'ssid',
        'tr069_username', 'oui', 'warranty_period_months', 'activation_date','genieacs_id',
 // --- START: ADD NEW FIELDS ---
    'institution_name', 'internet_id', 'connection_code', 'edc_book_sl_no',
    'pop_code', 'has_electricity', 'emis_code', 'head_name', 'head_mobile',
    'assistant_name', 'assistant_mobile', 'division', 'district', 'upazila',
    'union', 'village', 'address_direction', 'latitude', 'longitude', 'comments','is_active',  // --- END: ADD NEW FIELDS ---



    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'icmp_enabled' => 'boolean',
        'activation_date' => 'datetime', // Automatically converts to a Carbon date object
    ];

    // --- RELATIONSHIPS ---


     protected static function booted(): void
    {
        // Apply our global ISP scope
        static::addGlobalScope(new RouterIspScope);


        // Automatically set the normalized mac address when creating or updating.
        static::saving(function ($router) {
            $router->mac_address_normalized = Router::normalizeMacAddress($router->mac_address);
        });
    }

    public static function normalizeMacAddress(?string $mac): ?string
    {
        if (!$mac) return null;
        // Remove colons, hyphens, spaces, and convert to lowercase
        return strtolower(preg_replace('/[^a-fA-F0-9]/', '', $mac));
    }




    public function ministry(): BelongsTo
    {
        return $this->belongsTo(Ministry::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function confirmations(): HasMany
    {
        return $this->hasMany(Confirmation::class);
    }

    public function connectedDevices(): HasMany
    {
        return $this->hasMany(ConnectedDevice::class);
    }

    /**
     * A router has a history of telemetry data.
     */
    public function telemetry(): HasMany
    {
        return $this->hasMany(RouterTelemetry::class);
    }

    /**
     * Get the latest telemetry record for the router overall.
     */
    public function latestTelemetry(): HasOne
    {
        return $this->hasOne(RouterTelemetry::class)->latestOfMany();
    }

    /**
     * Get the first telemetry record for the current day.
     */
    public function firstTelemetryToday(): HasOne
    {
        return $this->hasOne(RouterTelemetry::class)->whereDate('created_at', today())->oldestOfMany();
    }

    /**
     * Get the latest telemetry record for the current day.
     */
    public function latestTelemetryToday(): HasOne
    {
        return $this->hasOne(RouterTelemetry::class)->whereDate('created_at', today())->latestOfMany();
    }
}

