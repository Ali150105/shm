<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'day_of_week',
        'time',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'time' => 'datetime:H:i'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getDaysOfWeek()
    {
        return [
            'monday' => 'Lunes',
            'tuesday' => 'Martes',
            'wednesday' => 'Miércoles',
            'thursday' => 'Jueves',
            'friday' => 'Viernes',
            'saturday' => 'Sábado',
            'sunday' => 'Domingo'
        ];
    }

    public static function getUserSchedulesByDay($userId, $day)
    {
        return self::where('user_id', $userId)
            ->where('day_of_week', $day)
            ->where('is_active', true)
            ->orderBy('time')
            ->get();
    }
}