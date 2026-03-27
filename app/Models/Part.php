<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Part extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'sub_category_id',
        'name',
        'slug',
        'part_number',
        'oem_number',
        'manufacturer',
        'description',
        'notes',
        'price',
        'sale_price',
        'cost_price',
        'stock_quantity',
        'low_stock_threshold',
        'weight',
        'dimensions',
        'is_active',
        'is_featured',
        'is_oem',
        'meta_title',
        'meta_description',
        'views',
    ];

    protected $casts = [
        'price'               => 'decimal:2',
        'sale_price'          => 'decimal:2',
        'cost_price'          => 'decimal:2',
        'weight'              => 'decimal:3',
        'is_active'           => 'boolean',
        'is_featured'         => 'boolean',
        'is_oem'              => 'boolean',
        'stock_quantity'      => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = Str::slug($model->name);
                $slug = $base;
                $i    = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $model->slug = $slug;
            }
        });
    }

    /* ---- Scopes ---- */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                     ->where('stock_quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', 0);
    }

    public function scopeForVehicle($query, int $modelId, int $yearId)
    {
        return $query->whereHas('fitments', function ($q) use ($modelId, $yearId) {
            $q->where('vehicle_model_id', $modelId)
              ->where('vehicle_year_id', $yearId);
        });
    }

    /* ---- Accessors ---- */
    public function getCurrentPriceAttribute(): float
    {
        return $this->sale_price ? (float) $this->sale_price : (float) $this->price;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        if (!$this->is_on_sale) return 0;
        return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images()->where('is_primary', true)->first()
                ?? $this->images()->first();

        return $primary
            ? asset('storage/' . $primary->image_path)
            : asset('images/part-placeholder.png');
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock_quantity <= 0) return 'out_of_stock';
        if ($this->stock_quantity <= $this->low_stock_threshold) return 'low_stock';
        return 'in_stock';
    }

    public function getStockLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => 'Out of Stock',
            'low_stock'    => 'Low Stock',
            default        => 'In Stock',
        };
    }

    public function fitsVehicle(int $modelId, int $yearId): bool
    {
        return $this->fitments()
            ->where('vehicle_model_id', $modelId)
            ->where('vehicle_year_id', $yearId)
            ->exists();
    }

    /* ---- Relationships ---- */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id');
    }

    public function images()
    {
        return $this->hasMany(PartImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(PartImage::class)->where('is_primary', true);
    }

    public function fitments()
    {
        return $this->hasMany(PartVehicleFitment::class);
    }

    public function vehicleModels()
    {
        return $this->belongsToMany(VehicleModel::class, 'part_vehicle_fitments', 'part_id', 'vehicle_model_id')
                    ->withPivot('vehicle_year_id', 'notes');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedByUsers()
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }
}
