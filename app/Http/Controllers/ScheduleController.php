<?php
namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Http\Requests\ScheduleRequest;
use Illuminate\Http\Request;
use App\Services\ScheduleService;

class ScheduleController extends Controller
{
    protected $scheduleService;

    public function __construct(ScheduleService $scheduleService)
    {
        $this->middleware('auth');
        $this->scheduleService = $scheduleService;
    }

    public function index()
    {
        $schedules = Schedule::where('user_id', auth()->id())
            ->orderBy('day_of_week')
            ->orderBy('time')
            ->get()
            ->groupBy('day_of_week');

        $daysOfWeek = Schedule::getDaysOfWeek();

        return view('schedules.index', compact('schedules', 'daysOfWeek'));
    }

    public function create()
    {
        $daysOfWeek = Schedule::getDaysOfWeek();
        return view('schedules.create', compact('daysOfWeek'));
    }

    public function store(ScheduleRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        
        Schedule::create($validated);
        
        return redirect()->route('schedules.index')
            ->with('success', 'Horario creado exitosamente.');
    }

    public function edit(Schedule $schedule)
    {
        if ($schedule->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }
        
        $daysOfWeek = Schedule::getDaysOfWeek();
        return view('schedules.edit', compact('schedule', 'daysOfWeek'));
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        if ($schedule->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }
        
        $schedule->update($request->validated());
        
        return redirect()->route('schedules.index')
            ->with('success', 'Horario actualizado exitosamente.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }
        
        $schedule->delete();
        
        return redirect()->route('schedules.index')
            ->with('success', 'Horario eliminado exitosamente.');
    }

    public function getSchedulesJson()
    {
        $schedules = $this->scheduleService->getUserSchedulesGrouped(auth()->id());
        return response()->json($schedules);
    }
}