<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\SalaryPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);
        $period = $this->period($request);

        $payments = $salon->salaryPayments()->with('employee')->where('period', $period)->get()->sortBy('employee.name');

        $employees = $salon->employees()->orderBy('name')->get();

        $missing = $employees->filter(fn (Employee $e) => $e->is_active
            && (float) $e->monthly_salary > 0
            && ! $payments->contains('employee_id', $e->id)
            && (! $e->joined_on || $e->joined_on->lte(Carbon::createFromFormat('Y-m-d', $period . '-01')->endOfMonth())));

        $history = $salon->salaryPayments()
            ->where('status', 'paid')
            ->selectRaw('period, sum(net_amount) as total, count(*) as n')
            ->groupBy('period')->orderByDesc('period')->limit(6)->get();

        return view('owner.payroll', [
            'salon' => $salon,
            'period' => $period,
            'periodLabel' => Carbon::createFromFormat('Y-m-d', $period . '-01')->format('F Y'),
            'prev' => Carbon::createFromFormat('Y-m-d', $period . '-01')->subMonth()->format('Y-m'),
            'next' => Carbon::createFromFormat('Y-m-d', $period . '-01')->addMonth()->format('Y-m'),
            'payments' => $payments,
            'employees' => $employees,
            'missing' => $missing,
            'history' => $history,
            'methods' => SalaryPayment::METHODS,
            'totals' => [
                'due' => $payments->where('status', 'pending')->sum('net_amount'),
                'paid' => $payments->where('status', 'paid')->sum('net_amount'),
            ],
        ]);
    }

    /** Create a pending salary line for every active employee who has a salary and none yet this month. */
    public function generate(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);
        $period = $this->period($request);
        $end = Carbon::createFromFormat('Y-m-d', $period . '-01')->endOfMonth();
        $created = 0;

        foreach ($salon->employees()->where('is_active', true)->get() as $employee) {
            if ((float) $employee->monthly_salary <= 0) {
                continue;
            }
            if ($employee->joined_on && $employee->joined_on->gt($end)) {
                continue;
            }

            $payment = SalaryPayment::firstOrCreate(
                ['employee_id' => $employee->id, 'period' => $period],
                [
                    'salon_id' => $salon->id,
                    'base_amount' => $employee->monthly_salary,
                    'net_amount' => $employee->monthly_salary,
                ]
            );
            $created += $payment->wasRecentlyCreated ? 1 : 0;
        }

        return redirect()->route('owner.payroll.index', ['month' => $period])
            ->with('success', $created ? "{$created} salary line(s) created." : 'Nothing new to create for this month.');
    }

    public function update(Request $request, SalaryPayment $payment)
    {
        $this->own($request, $payment);
        abort_if($payment->is_paid, 403, 'Paid salaries are locked.');

        $data = $request->validate([
            'bonus' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'deduction' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $bonus = (float) ($data['bonus'] ?? 0);
        $deduction = (float) ($data['deduction'] ?? 0);
        $net = (float) $payment->base_amount + $bonus - $deduction;

        if ($net < 0) {
            return back()->with('error', 'Deductions cannot be larger than the salary plus bonus.');
        }

        $payment->update(['bonus' => $bonus, 'deduction' => $deduction, 'net_amount' => $net, 'note' => $data['note'] ?? null]);

        return back()->with('success', 'Salary line updated.');
    }

    /** Record a disbursement. This logs the payment; it does not move real money. */
    public function pay(Request $request, SalaryPayment $payment)
    {
        $this->own($request, $payment);

        if ($payment->is_paid) {
            return back()->with('error', 'Already marked as paid.');
        }

        $data = $request->validate([
            'method' => ['required', Rule::in(array_keys(SalaryPayment::METHODS))],
            'reference' => ['nullable', 'string', 'max:60'],
        ]);

        $payment->update([
            'status' => 'paid',
            'method' => $data['method'],
            'reference' => $data['reference'] ?: 'PAY-' . strtoupper(str()->random(8)),
            'paid_on' => today(),
        ]);

        return back()->with('success', "Salary paid to {$payment->employee->name}.");
    }

    public function payAll(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);
        $period = $this->period($request);

        $data = $request->validate(['method' => ['required', Rule::in(array_keys(SalaryPayment::METHODS))]]);

        $count = 0;
        foreach ($salon->salaryPayments()->where('period', $period)->where('status', 'pending')->get() as $payment) {
            $payment->update([
                'status' => 'paid',
                'method' => $data['method'],
                'reference' => 'PAY-' . strtoupper(str()->random(8)),
                'paid_on' => today(),
            ]);
            $count++;
        }

        return back()->with('success', $count ? "{$count} salaries marked as paid." : 'No pending salaries.');
    }

    public function destroy(Request $request, SalaryPayment $payment)
    {
        $this->own($request, $payment);
        abort_if($payment->is_paid, 403, 'Paid salaries are locked.');
        $payment->delete();

        return back()->with('success', 'Salary line removed.');
    }

    /** Set or change an employee's monthly salary and active flag. */
    public function salary(Request $request, Employee $employee)
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($employee->salon_id === $salon->id, 403);

        $data = $request->validate([
            'monthly_salary' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'joined_on' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $employee->update([
            'monthly_salary' => $data['monthly_salary'] ?? null,
            'joined_on' => $data['joined_on'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Pay details saved.');
    }

    private function own(Request $request, SalaryPayment $payment): void
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($payment->salon_id === $salon->id, 403);
    }

    private function period(Request $request): string
    {
        $month = (string) $request->input('month', $request->query('month', now()->format('Y-m')));

        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) ? $month : now()->format('Y-m');
    }
}
