<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class TimePicker extends Component
{
    #[Modelable]
    public string $value = '';

    public string $hour = '09';
    public string $minute = '00';
    public string $period = 'AM';

    public function mount(): void
    {
        if (preg_match('/^([01]?\d|2[0-3]):([0-5]\d)$/', $this->value, $matches)) {
            $hour = (int) $matches[1];

            $this->period = $hour >= 12 ? 'PM' : 'AM';

            $this->hour = sprintf(
                '%02d',
                ($hour % 12) ?: 12
            );

            $this->minute = $matches[2];
        }
    }

    public function incrementHour(): void
    {
        $this->hour = sprintf('%02d', ((int) $this->hour % 12) + 1);
        $this->confirmTime();
    }

    public function decrementHour(): void
    {
        $this->hour = sprintf(
            '%02d',
            (((int) $this->hour + 10) % 12) + 1
        );

        $this->confirmTime();
    }

    public function incrementMinute(): void
    {
        $this->minute = sprintf('%02d', ((int) $this->minute + 1) % 60);
        $this->confirmTime();
    }

    public function decrementMinute(): void
    {
        $this->minute = sprintf('%02d', ((int) $this->minute + 59) % 60);
        $this->confirmTime();
    }

    public function updatedPeriod(): void
    {
        $this->confirmTime();
    }

    public function confirmTime(): void
    {
        if (
            !preg_match('/^\d{1,2}$/', $this->hour) ||
            !preg_match('/^\d{1,2}$/', $this->minute) ||
            (int) $this->hour < 1 ||
            (int) $this->hour > 12 ||
            (int) $this->minute > 59
        ) {
            return;
        }

        $hour = (int) $this->hour;

        if ($this->period === 'PM' && $hour !== 12) {
            $hour += 12;
        } elseif ($this->period === 'AM' && $hour === 12) {
            $hour = 0;
        }

        $this->hour = sprintf('%02d', (int) $this->hour);
        $this->minute = sprintf('%02d', (int) $this->minute);

        $this->value = sprintf(
            '%02d:%02d',
            $hour,
            (int) $this->minute
        );
    }

    public function render()
    {
        return view('livewire.components.time-picker');
    }
}
