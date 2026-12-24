<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Model：负责数据库和 business logic，不处理画面 */
class Supplier extends Model
{
    // 我们的 table 不是 Laravel 默认的命名，所以要写清楚
    protected $table = 'suppliers';
    protected $primaryKey = 'supplierID';
    const CREATED_AT = 'createdAt';
    const UPDATED_AT = null;

    protected $fillable = ['supplierName', 'contactPerson', 'phone', 'email', 'address'];

    /** 一个 supplier 有很多 products（ERD 的 One-to-Many） */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'supplierID', 'supplierID');
    }

    /** 用名字、联络人或 email 搜索 */
    public function scopeSearch(Builder $query, ?string $keyword): void
    {
        if ($keyword) {
            $query->whereAny(['supplierName', 'contactPerson', 'email'], 'like', "%{$keyword}%");
        }
    }

    /** Business rule：还有产品的 supplier 不能删除 */
    public function canBeDeleted(): bool
    {
        return ! $this->products()->exists();
    }
}
