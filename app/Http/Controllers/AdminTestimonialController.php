<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('id', 'desc')->get();

        return Inertia::render('Admin/Testimonials', [
            'testimonials' => $testimonials
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'rating' => 'required|numeric|between:1,5',
            'review' => 'required|string',
            'avatar_text' => 'nullable|string|max:4',
            'is_visible' => 'required|boolean',
        ]);

        if (empty($validated['avatar_text'])) {
            $words = explode(' ', $validated['name']);
            $initials = '';
            foreach ($words as $w) {
                $initials .= strtoupper(substr($w, 0, 1));
            }
            $validated['avatar_text'] = substr($initials, 0, 2);
        }

        Testimonial::create($validated);

        return redirect()->back()->with('success', 'Testimoni baru berhasil ditambahkan.');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'rating' => 'required|numeric|between:1,5',
            'review' => 'required|string',
            'avatar_text' => 'nullable|string|max:4',
            'is_visible' => 'required|boolean',
        ]);

        if (empty($validated['avatar_text'])) {
            $words = explode(' ', $validated['name']);
            $initials = '';
            foreach ($words as $w) {
                $initials .= strtoupper(substr($w, 0, 1));
            }
            $validated['avatar_text'] = substr($initials, 0, 2);
        }

        $testimonial->update($validated);

        return redirect()->back()->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
