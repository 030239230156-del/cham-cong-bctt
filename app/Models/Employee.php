<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Bảng employees chỉ có created_at, không có updated_at
    public const UPDATED_AT = null;

    // Chỉ những cột nhân viên được tự sửa.
    // Mã nhân viên, phòng ban, tài khoản ngân hàng do HR quản lý (sửa trong database/admin).
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'avatar',
        'birth_date',
        'id_number',
        'vehicle_type',
        'license_plate',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'start_date' => 'date',
            'id_number' => 'encrypted', // CCCD lưu mã hóa trong database
        ];
    }
}