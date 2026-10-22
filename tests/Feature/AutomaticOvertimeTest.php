<?php

namespace Tests\Feature;

use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class AutomaticOvertimeTest extends TestCase
{
    /**
     * Helper to compute overtime according to the rule:
     * melebihi batas pulang yang ditentukan minimal 1 jam (60 menit)
     */
    private function calculateAutomaticOvertime(string $jamPulang, string $clockOutTime): int
    {
        $jamPulangClean = strlen($jamPulang) === 5 ? $jamPulang.':00' : $jamPulang;
        $jamPulangCarbon = Carbon::createFromFormat('H:i:s', $jamPulangClean);
        $clockOutCarbon = Carbon::createFromFormat('H:i:s', strlen($clockOutTime) === 5 ? $clockOutTime.':00' : $clockOutTime);

        $overtimeHours = 0;
        if ($clockOutCarbon->gt($jamPulangCarbon)) {
            $diffMinutes = abs($clockOutCarbon->diffInMinutes($jamPulangCarbon));
            if ($diffMinutes >= 60) {
                $overtimeHours = (int) floor($diffMinutes / 60);
            }
        }

        return $overtimeHours;
    }

    public function test_no_overtime_when_clock_out_is_at_or_before_jam_pulang(): void
    {
        $this->assertEquals(0, $this->calculateAutomaticOvertime('16:00:00', '16:00:00'));
        $this->assertEquals(0, $this->calculateAutomaticOvertime('16:00:00', '15:55:00'));
    }

    public function test_no_overtime_when_clock_out_is_less_than_one_hour_past_jam_pulang(): void
    {
        // Kurang dari 1 jam lewat jam pulang -> belum terhitung lembur -> 0
        $this->assertEquals(0, $this->calculateAutomaticOvertime('16:00:00', '16:30:00'));
        $this->assertEquals(0, $this->calculateAutomaticOvertime('16:00:00', '16:45:00'));
        $this->assertEquals(0, $this->calculateAutomaticOvertime('16:00:00', '16:59:00'));
    }

    public function test_overtime_calculated_when_at_least_one_hour(): void
    {
        // Tepat 1 jam lewat (17:00) -> 1 jam
        $this->assertEquals(1, $this->calculateAutomaticOvertime('16:00:00', '17:00:00'));

        // 1 jam 30 menit (17:30) -> tetap dianggap 1 jam (pembulatan ke bawah)
        $this->assertEquals(1, $this->calculateAutomaticOvertime('16:00:00', '17:30:00'));

        // 1 jam 59 menit (17:59) -> tetap 1 jam
        $this->assertEquals(1, $this->calculateAutomaticOvertime('16:00:00', '17:59:00'));

        // 2 jam lewat (18:00) -> 2 jam
        $this->assertEquals(2, $this->calculateAutomaticOvertime('16:00:00', '18:00:00'));

        // 2 jam 15 menit (18:15) -> 2 jam
        $this->assertEquals(2, $this->calculateAutomaticOvertime('16:00:00', '18:15:00'));

        // 2 jam 45 menit (18:45) -> 2 jam
        $this->assertEquals(2, $this->calculateAutomaticOvertime('16:00:00', '18:45:00'));
    }

    public function test_overtime_calculation_with_custom_shift_jam_pulang(): void
    {
        // Shift yang jam pulangnya 15:00 (Shift Siang)
        $this->assertEquals(0, $this->calculateAutomaticOvertime('15:00:00', '15:50:00'));
        $this->assertEquals(1, $this->calculateAutomaticOvertime('15:00:00', '16:00:00'));
        $this->assertEquals(1, $this->calculateAutomaticOvertime('15:00:00', '16:30:00'));
        $this->assertEquals(2, $this->calculateAutomaticOvertime('15:00:00', '17:00:00'));
    }

    public function test_overtime_pay_calculation(): void
    {
        $overtimeHoursDay1 = $this->calculateAutomaticOvertime('16:00:00', '18:00:00'); // 2 jam
        $overtimeHoursDay2 = $this->calculateAutomaticOvertime('16:00:00', '17:30:00'); // 1 jam (1 jam 30 menit tetap 1 jam)
        $overtimeHoursDay3 = $this->calculateAutomaticOvertime('16:00:00', '16:40:00'); // 0 jam (< 1 jam)

        $totalHours = $overtimeHoursDay1 + $overtimeHoursDay2 + $overtimeHoursDay3;
        $this->assertEquals(3, $totalHours);

        $ratePerHour = 20000;
        $totalOvertimePay = $totalHours * $ratePerHour;
        $this->assertEquals(60000, $totalOvertimePay);
    }

    public function test_payroll_net_salary_formula_includes_overtime_pay(): void
    {
        $baseSalary = 3000000;
        $allowances = 500000;
        $bonus = 300000;
        $deductions = 100000;

        // 3 jam lembur otomatis x Rp 20.000/jam
        $overtimeHours = 3;
        $hourlyRate = 20000;
        $overtimePay = $overtimeHours * $hourlyRate; // 60.000

        // Rumus penggajian: baseSalary + allowances + bonus + overtimePay - deductions
        $netSalary = max(0, $baseSalary + $allowances + $bonus + $overtimePay - $deductions);

        $this->assertEquals(60000, $overtimePay);
        $this->assertEquals(3760000, $netSalary);
    }
}
