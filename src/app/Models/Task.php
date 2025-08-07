<?php
// 「名前の衝突」を防ぐため
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Task extends Model
{
    // ダミーデータを簡単に量産するための「設計図」
    use HasFactory;

    // ホワイトリスト（保存を許可するカラム）
    protected $fillable = [
        'title',
        'description',
        'status',
        'due_date',
        'user_id',
    ];
}
