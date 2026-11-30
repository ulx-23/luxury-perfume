<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductVariantModel extends Model
{
    protected $table         = 'product_variants';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'product_id', 'sku', 'variant_name', 'volume_ml', 'price',
        'discount_price', 'stock', 'reserved_stock', 'low_stock_threshold',
        'weight_grams', 'is_default', 'is_active',
    ];

    public function getActiveForProduct(int $productId, float $categoryDiscountPercent = 0): array
    {
        $rows = $this->where('product_id', $productId)
            ->where('is_active', 1)
            ->orderBy('volume_ml', 'ASC')
            ->findAll();

        foreach ($rows as &$v) {
            $base  = (float) $v['price'];
            $disc  = $v['discount_price'] !== null ? (float) $v['discount_price'] : null;
            $final = $base;
            if ($disc !== null && $disc > 0 && $disc < $base) {
                $final = $disc;
            } elseif ($categoryDiscountPercent > 0 && $base > 0) {
                $final = round($base * (1 - ($categoryDiscountPercent / 100)), 0);
            }
            $v['final_price']      = $final;
            $v['has_discount']     = $final < $base && $base > 0;
            $v['discount_percent'] = $v['has_discount'] ? (int) round((($base - $final) / $base) * 100) : 0;
        }
        unset($v);

        return $rows;
    }
}
