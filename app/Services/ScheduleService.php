<?php
namespace App\Services;

use App\Models\Schedule;

class ScheduleService
{
    public function getUserSchedulesGrouped($userId)
    {
        $schedules = Schedule::where('user_id', $userId)
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('time')
            ->get()
            ->groupBy('day_of_week');

        $result = [];
        $days = Schedule::getDaysOfWeek();
        
        foreach ($days as $key => $name) {
            $result[$key] = isset($schedules[$key]) ? $schedules[$key]->pluck('time')->map(function ($time) {
                return $time->format('H:i');
            })->toArray() : [];
        }

        return $result;
    }

    public function isPublishingTime($userId)
    {
        $now = now();
        $dayOfWeek = strtolower($now->format('l'));
        $currentTime = $now->format('H:i');
        
        $schedules = Schedule::where('user_id', $userId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->orderBy('time')
            ->get();

        foreach ($schedules as $schedule) {
            if ($schedule->time->format('H:i') === $currentTime) {
                return true;
            }
        }

        return false;
    }

    public function getNextPublishingTimes($userId, $limit = 5)
    {
        $schedules = Schedule::where('user_id', $userId)
            ->where('is_active', true)
            ->orderByRaw("FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
            ->orderBy('time')
            ->get();

        $nextTimes = [];
        $now = now();
        $currentDayIndex = array_search(strtolower($now->format('l')), 
            ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);

        foreach ($schedules as $schedule) {
            $dayIndex = array_search($schedule->day_of_week, 
                ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
            
            $daysToAdd = $dayIndex - $currentDayIndex;
            if ($daysToAdd < 0) $daysToAdd += 7;
            
            $time = $now->copy()->addDays($daysToAdd)->setTime(
                $schedule->time->format('H'),
                $schedule->time->format('i')
            );
            
            if ($time->gt($now)) {
                $nextTimes[] = $time;
                if (count($nextTimes) >= $limit) break;
            }
        }

        return $nextTimes;
    }
}