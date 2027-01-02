<?php

namespace Tests\Unit;

use App\Services\AttendanceDay;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class AttendanceDayTest extends TestCase
{
    private function calculate(string $in, ?string $out, array $shift): array
    {
        $date = CarbonImmutable::parse('2025-01-02');
        $records = [(object) ['checkIn' => $in, 'checkOut' => $out]];

        return (new AttendanceDay)->calculate($date, (object) $shift, $records);
    }

    public function test_monthly_grid_examples_and_partial_break(): void
    {
        $shift = ['shiftStartTime' => '09:30', 'shiftEndTime' => '19:00', 'totalWorkingHours' => 9.5];
        $day = $this->calculate('09:16', '18:51', $shift);
        $this->assertSame('9h 35m', $day['values'][5]);
        $this->assertSame('0h 09m', $day['values'][2]);
        $this->assertSame('0h 05m', $day['values'][6]);
        $this->assertSame(2, $day['values'][8]);

        $day = $this->calculate('03:01', '14:14', [
            'breakStart' => '14:01', 'breakEnd' => '16:01', 'totalWorkingHours' => 9.22,
        ]);
        $this->assertSame('0h 13m', $day['values'][7]);
        $this->assertSame('11h 00m', $day['values'][5]);
        $this->assertSame('1h 47m', $day['values'][6]);
    }

    public function test_break_and_grace(): void
    {
        $day = $this->calculate('09:05:00', '17:45:00', [
            'shiftStartTime' => '09:00', 'shiftEndTime' => '18:00', 'graceTime' => 5,
            'breakStart' => '13:00', 'breakEnd' => '14:00', 'totalWorkingHours' => 8,
        ]);
        $this->assertFalse($day['late']);
        $this->assertTrue($day['early']);
        $this->assertSame('7h 40m', $day['values'][5]);
    }

    public function test_overnight_and_auto_checkout(): void
    {
        $shift = ['shiftStartTime' => '22:00', 'shiftEndTime' => '06:00', 'breakStart' => '02:00', 'breakEnd' => '02:30', 'totalWorkingHours' => 7.5];
        $day = $this->calculate('22:15', '06:30', $shift);
        $this->assertSame('7h 45m', $day['values'][5]);
        $this->assertSame('0h 15m', $day['values'][6]);
        $this->assertTrue($day['late']);
        $missing = $this->calculate('22:15', '23:59:59', $shift);
        $this->assertSame('Incomplete', $missing['values'][0]);
        $this->assertSame(1, $missing['values'][8]);
        $this->assertSame(0, $missing['seconds']);
    }
}
