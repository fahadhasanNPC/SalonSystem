<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        return view('owner.services', [
            'salon' => $salon,
            'services' => $salon->services()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        $salon->services()->create($this->validated($request));

        return redirect()->route('owner.services.index')->with('success', 'Service added.');
    }

    public function update(Request $request, Service $service)
    {
        $this->authorizeService($request, $service);

        $service->update($this->validated($request));

        return redirect()->route('owner.services.index')->with('success', 'Service updated.');
    }

    public function destroy(Request $request, Service $service)
    {
        $this->authorizeService($request, $service);

        $service->delete(); // soft delete: past appointments keep their service name

        return redirect()->route('owner.services.index')->with('success', 'Service removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'duration' => ['required', 'integer', 'min:5', 'max:720'],
        ]);
    }

    private function authorizeService(Request $request, Service $service): void
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($service->salon_id === $salon->id, 403);
    }
}
