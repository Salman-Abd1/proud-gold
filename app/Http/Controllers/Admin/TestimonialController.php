<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $pendingTestimonials = Testimonial::where('is_approved', false)->get();
        $approvedTestimonials = Testimonial::where('is_approved', true)->paginate(10);
        return view('admin.testimonials.index', compact('pendingTestimonials', 'approvedTestimonials'));
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update(['is_approved' => true]);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial disetujui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial dihapus.');
    }
}
