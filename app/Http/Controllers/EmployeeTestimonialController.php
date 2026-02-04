<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeTestimonial;

class EmployeeTestimonialController extends Controller
{
    public function create() {
        return view('admin.employee_testimonial.create');
    }

    public function table() {
        $testimonials = EmployeeTestimonial::orderBy('sort_order')->get();
        return view('admin.employee_testimonial.table', compact('testimonials'));
    }
    
    public function updateSortOrder(Request $request)
    {
        foreach ($request->order as $item) {
            EmployeeTestimonial::where('id', $item['id'])->update([
                'sort_order' => $item['sort_order']
            ]);
        }
    
        return response()->json(['status' => true, 'message' => 'Order updated']);
    }

    public function store(Request $req) {
        $validated = $req->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'description' => 'required|string',
            'google_link' => 'required|url|max:255',
            'star_rating' => 'required|integer|min:1|max:5',
        ]);

        $testimonial = new EmployeeTestimonial();
        $testimonial->name = $req->name;
        $testimonial->designation = $req->designation;
        $testimonial->description = $req->description;
        $testimonial->google_link = $req->google_link;
        $testimonial->star_rating = $req->star_rating;

        if ($testimonial->save()) {
            return redirect()->route('testimonials.table')->with('success', 'Testimonial added successfully!');
        } else {
            return redirect()->route('testimonials.create')->with('error', 'Something went wrong, please try again!');
        }
    }

    public function edit($id) {
        $testimonial = EmployeeTestimonial::findOrFail($id);
        return view('admin.employee_testimonial.edit', compact('testimonial'));
    }

    public function update(Request $req, $id) {
        $validated = $req->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'description' => 'required|string',
            'google_link' => 'required|url|max:255',
            'star_rating' => 'required|integer|min:1|max:5',
        ]);

        $testimonial = EmployeeTestimonial::findOrFail($id);
        $testimonial->name = $req->name;
        $testimonial->designation = $req->designation;
        $testimonial->description = $req->description;
        $testimonial->google_link = $req->google_link;
        $testimonial->star_rating = $req->star_rating;

        if ($testimonial->save()) {
            return redirect()->route('testimonials.table')->with('success', 'Testimonial updated successfully!');
        } else {
            return redirect()->route('testimonials.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }

    public function delete($id) {
        $testimonial = EmployeeTestimonial::findOrFail($id);
        if ($testimonial->delete()) {
            return redirect()->route('testimonials.table')->with('success', 'Testimonial deleted successfully!');
        } else {
            return redirect()->route('testimonials.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }
}