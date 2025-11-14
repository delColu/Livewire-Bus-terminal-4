<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Schedule;
use App\Models\Route;
use App\Models\Driver;
use App\Models\Bus;
use App\Models\Fare;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Carbon\Carbon;

class AdminBusSchedule extends Component
{
    use WithPagination;

    public $editingId = null;
    public $isEditMode = false;

    // Form fields
    #[Rule('required|exists:buses,bus_id')]
    public $bus_id = '';

    #[Rule('required|exists:drivers,driver_id')]
    public $driver_id = '';

    #[Rule('required|exists:routes,route_id')]
    public $route_id = '';


    #[Rule('required|date_format:H:i')]
    public $departure_time = '';

    #[Rule('nullable|date_format:H:i')]
    public $arrival_time = '';

    public function resetForm()
    {
        $this->reset([
            'bus_id',
            'driver_id',
            'route_id',
            'departure_time',
            'arrival_time',
            'editingId',
            'isEditMode'
        ]);
    }

        public function saveSchedule()
        {
            $this->validate();

            $data = [
                'bus_id' => $this->bus_id,
                'driver_id' => $this->driver_id,
                'route_id' => $this->route_id,
                'departure_time' => $this->departure_time,
                'arrival_time' => optional($this->arrival_time)->value(), // return null if not set
                'updated_by_admin_id' => auth()->user()->admin_id ?? 1, // default 1
            ];


            // Check if editing or creating a new schedule
            if ($this->isEditMode && $this->editingId) {
                // Update the existing schedule
                $schedule = Schedule::findOrFail($this->editingId);
                $schedule->update($data);
                session()->flash('message', '🔄 Schedule updated successfully.');
            } else {
                // Create a new schedule
                Schedule::create($data);
                session()->flash('message', '✅ Schedule created successfully.');
            }

            // Reset the form after saving
            $this->resetForm();
            $this->dispatch('scheduleUpdated');
        }


    public function editSchedule($id)
        {
            $schedule = Schedule::with('route')->findOrFail($id);

            // Set the editing ID and edit mode flag
            $this->editingId = $schedule->schedule_id;
            $this->isEditMode = true;

            // Populate the form with the existing schedule data
            $this->bus_id = $schedule->bus_id;
            $this->driver_id = $schedule->driver_id;
            $this->fare_id = optional($schedule->route)->fare_id;
            $this->departure_time = Carbon::parse($schedule->departure_time)->format('H:i');
            $this->arrival_time = $schedule->arrival_time ? Carbon::parse($schedule->arrival_time)->format('H:i') : '';

            // Scroll to the form
            $this->dispatch('scrollToForm');
        }


    public function deleteSchedule($id)
    {
        Schedule::destroy($id);
        session()->flash('message', '🗑️ Schedule removed successfully.');
        $this->dispatch('scheduleUpdated');
    }

    public function render()
    {
        return view('livewire.admin-bus-schedule', [
            'buses' => Bus::all(),
            'drivers' => Driver::all(),
            'routes' => Route::all(),
            'fares' => Fare::all(),
            'schedules' => Schedule::with(['bus', 'driver', 'route.fare'])
                ->latest('schedule_id')
                ->paginate(10),
        ]);
    }
}

