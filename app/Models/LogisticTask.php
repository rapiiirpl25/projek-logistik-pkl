<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogisticTask extends Model
{
    use HasFactory;

    public const MAX_ACTIVE_TASKS = 4;

    protected $fillable = [
        'task_code',
        'title',
        'description',
        'task_date',
        'started_at',
        'completed_at',
        'operator_id',
        'status',
        'operator_report',
        'report_photo',
        'issue_note',
        'issue_photo',
        'admin_feedback',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Hitung jumlah tugas aktif (belum disetujui/selesai) milik operator tertentu.
     */
    public static function countActiveForOperator(int $operatorId): int
    {
        return static::where('operator_id', $operatorId)
            ->where('status', '!=', 'approved')
            ->count();
    }
}