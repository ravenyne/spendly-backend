<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'icon',
        'color',
    ];

    /**
     * Get the default categories.
     */
    public static function getDefaultCategories(): array
    {
        return [
            ['name' => 'Food', 'icon' => 'restaurant', 'color' => '#FF9800'],
            ['name' => 'Transport', 'icon' => 'directions_car', 'color' => '#2196F3'],
            ['name' => 'Shopping', 'icon' => 'shopping_bag', 'color' => '#9C27B0'],
            ['name' => 'Salary', 'icon' => 'payments', 'color' => '#4CAF50'],
            ['name' => 'Entertainment', 'icon' => 'movie', 'color' => '#E91E63'],
            ['name' => 'Health', 'icon' => 'favorite', 'color' => '#F44336'],
            ['name' => 'Education', 'icon' => 'school', 'color' => '#3F51B5'],
            ['name' => 'Bills', 'icon' => 'receipt_long', 'color' => '#795548'],
        ];
    }

    /**
     * Seed default categories for a specific user.
     */
    public static function seedDefaultCategoriesForUser(User $user): void
    {
        foreach (self::getDefaultCategories() as $category) {
            self::firstOrCreate([
                'user_id' => $user->id,
                'name' => $category['name'],
            ], [
                'icon' => $category['icon'],
                'color' => $category['color'],
            ]);
        }
    }

    /**
     * Get the user that owns the category.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transactions for the category.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
