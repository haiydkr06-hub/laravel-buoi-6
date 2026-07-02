<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 1. Nạp trait SoftDeletes của Laravel vào

class Post extends Model
{
    // 2. Khai báo sử dụng HasFactory và SoftDeletes bên trong class
    use HasFactory, SoftDeletes; 

    // Khai báo tên bảng liên kết trong database
    protected $table = 'posts';

    // Khai báo các cột được phép nạp/ghi dữ liệu hàng loạt
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'content',
        'thumbnail',
        'status',
        'published_at',
        'views_count'
    ];

    // Ép kiểu dữ liệu cho các trường đặc biệt
    protected $casts = [
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];
}