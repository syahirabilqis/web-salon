<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Gallery;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\Booking;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services   = Service::latest()->take(6)->get();
        $galleries  = Gallery::latest()->take(9)->get();
        $promotions = Promotion::active()->latest()->take(3)->get();
        $settings   = $this->getSettings();

        return view('frontend.home', compact('services', 'galleries', 'promotions', 'settings'));
    }

    public function services()
    {
        $services = Service::latest()->get();
        $settings = $this->getSettings();
        return view('frontend.services', compact('services', 'settings'));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();
        $categories = Gallery::distinct()->pluck('category');
        $settings   = $this->getSettings();
        return view('frontend.gallery', compact('galleries', 'categories', 'settings'));
    }

    public function promotions()
    {
        $promotions = Promotion::active()->latest()->get();
        $settings   = $this->getSettings();
        return view('frontend.promotions', compact('promotions', 'settings'));
    }

    public function booking()
    {
        $services = Service::latest()->get();
        $settings = $this->getSettings();
        return view('frontend.booking', compact('services', 'settings'));
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'customer_name'  => 'required|string|max:255',
            'whatsapp'       => 'required|string|max:20',
            'service_id'     => 'required|exists:services,id',
            'booking_date'   => 'required|date|after_or_equal:today',
            'booking_time'   => 'required',
            'notes'          => 'nullable|string|max:1000',
            'reference_image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        if ($request->hasFile('reference_image')) {
            $validated['reference_image'] = $request->file('reference_image')
                ->store('bookings', 'public');
        }

        $validated['status'] = 'pending';
        $booking = Booking::create($validated);

        return response()->json([
            'success' => true,
            'booking' => $booking->load('service'),
            'whatsapp' => Setting::get('whatsapp', '+62 895-6269-50607'),
        ]);
    }

    public function contact()
    {
        $settings = $this->getSettings();
        return view('frontend.contact', compact('settings'));
    }

    private function getSettings()
    {
        return [
            'salon_name'    => Setting::get('salon_name', 'Salon'),
            'address'       => Setting::get('address', ''),
            'whatsapp'      => Setting::get('whatsapp', '+62 895-6269-50607'),
            'email'         => Setting::get('email', ''),
            'opening_hours' => Setting::get('opening_hours', ''),
            'google_maps'   => Setting::get('google_maps', ''),
        ];
    }
}
