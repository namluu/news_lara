<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    use HasFactory;

    protected $table = 'cms_articles';

    protected $fillable = [
        'name',
        'url',
        'enabled',
        'user_id',
        'category_id',
        'content',
        'hot_first',
        'hot_second'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
