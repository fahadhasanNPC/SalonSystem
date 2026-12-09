<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Models\SalonImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SalonController extends Controller
{
    public function edit(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);
        $salon->load('images');

        return view('owner.profile', ['salon' => $salon, 'weekdays' => Salon::WEEKDAYS]);
    }

    public function update(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:3000'],
            'location' => ['required', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:30'],
            'opening_time' => ['nullable', 'date_format:H:i'],
            'closing_time' => ['nullable', 'date_format:H:i', 'after:opening_time'],
            'weekly_closing' => ['nullable', Rule::in(Salon::WEEKDAYS)],
            'salon_images' => ['nullable', 'array', 'max:10'],
            'salon_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            // "failed to upload" means PHP itself refused the file (php.ini size limit), before Laravel saw it.
            'salon_images.*.uploaded' => 'A photo was too large for this server (limit ' . ini_get('upload_max_filesize') . ' per file). Try a smaller photo.',
            'salon_images.*.max' => 'Each photo must be 4 MB or smaller.',
            'salon_images.*.image' => 'Only JPG, PNG or WebP photos are allowed.',
        ]);

        $salon->update(collect($data)->except('salon_images')->all());

        foreach ($request->file('salon_images', []) as $file) {
            $salon->images()->create(['path' => $file->store('salons', 'public')]);
        }

        return redirect()->route('owner.dashboard')->with('success', 'Salon details updated.');
    }

    public function destroyImage(Request $request, SalonImage $image)
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($image->salon_id === $salon->id, 403);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Photo removed.');
    }
}
