<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
 protected $fillable =['title','short_description','slug', 'price','description','category_id','main_image','images', 'color','is_feature'];
 public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
  public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }
}
