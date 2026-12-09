<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        return view('owner.employees', [
            'salon' => $salon,
            'employees' => $salon->employees()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'monthly_salary' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
        ], [
            'image.uploaded' => 'The photo was too large for this server (limit ' . ini_get('upload_max_filesize') . '). Try a smaller photo.',
        ]);

        $data['joined_on'] = today();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('employees', 'public');
        }

        $salon->employees()->create($data);

        return redirect()->route('owner.employees.index')->with('success', 'Team member added.');
    }

    public function destroy(Request $request, Employee $employee)
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($employee->salon_id === $salon->id, 403);

        if ($employee->image) {
            Storage::disk('public')->delete($employee->image);
        }
        $employee->delete();

        return redirect()->route('owner.employees.index')->with('success', 'Team member removed.');
    }
}
