<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Newsletter;
use App\Models\Service;
use App\Models\User;
use App\Models\Booking;
use App\Models\Blog;
use App\Models\Destination;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $now = Carbon::now();
        $periodStart = $now->copy()->subMonths(5)->startOfMonth();
        $stats = [
            'inquiries' => Inquiry::count(),
            'new_inquiries' => Inquiry::where('created_at', '>=', $now->copy()->startOfMonth())->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'bookings' => Booking::count(),
            'active_services' => Service::where('is_active', true)->count(),
            'destinations' => Destination::where('is_active', true)->count(),
            'published_blogs' => Blog::where('is_published', true)->count(),
        ];

        $months = collect(range(0, 5))->map(function ($offset) use ($periodStart) {
            return $periodStart->copy()->addMonths($offset);
        });
        $monthKeys = $months->map(function ($month) {
            return $month->format('Y-m');
        });
        $inquiriesByMonth = Inquiry::where('created_at', '>=', $periodStart)->get(['created_at'])
            ->groupBy(function ($inquiry) {
                return $inquiry->created_at->format('Y-m');
            });
        $bookingsByMonth = Booking::where('created_at', '>=', $periodStart)->get(['created_at'])
            ->groupBy(function ($booking) {
                return $booking->created_at->format('Y-m');
            });

        $dashboardCharts = [
            'months' => $months->map(function ($month) {
                return $month->translatedFormat('M');
            })->values(),
            'inquiries' => $monthKeys->map(function ($key) use ($inquiriesByMonth) {
                return $inquiriesByMonth->get($key, collect())->count();
            })->values(),
            'bookings' => $monthKeys->map(function ($key) use ($bookingsByMonth) {
                return $bookingsByMonth->get($key, collect())->count();
            })->values(),
            'booking_status' => [
                Booking::where('status', 'pending')->count(),
                Booking::where('status', 'confirmed')->count(),
                Booking::where('status', 'cancelled')->count(),
            ],
        ];

        $inquiries = Inquiry::latest()->take(5)->get();
        $pendingBookings = Booking::where('status', 'pending')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'dashboardCharts', 'inquiries', 'pendingBookings'));
    }

    // Services Management
    public function servicesIndex(Request $request)
    {
        $query = Service::query();
        $categories = $this->serviceCategories();
        $serviceStats = [
            'total' => Service::count(),
            'active' => Service::where('is_active', true)->count(),
            'inactive' => Service::where('is_active', false)->count(),
            'featured' => Service::where('is_featured', true)->count(),
        ];

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%')
                  ->orWhere('short_description', 'like', '%' . $search . '%')
                  ->orWhere('full_description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            if (array_key_exists($request->input('category'), $categories)) {
                $query->where('category', $request->input('category'));
            }
        }

        if ($request->filled('is_featured')) {
            $query->where('is_featured', $request->is_featured === 'yes' ? 1 : 0);
        }

        if ($request->filled('status')) {
            if (in_array($request->status, ['active', 'inactive'], true)) {
                $query->where('is_active', $request->status === 'active');
            }
        }

        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'name':
                $query->orderBy('name');
                break;
            case 'category':
                $query->orderBy('category')->orderBy('name');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->latest();
                $sort = 'newest';
        }

        $services = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('admin.services.partials.table', compact('services'))->render();
        }

        return view('admin.services.index', compact('services', 'categories', 'serviceStats', 'sort'));
    }

    public function servicesCreate()
    {
        return view('admin.services.create', ['categories' => $this->serviceCategories()]);
    }

    public function servicesStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::in(array_keys($this->serviceCategories()))],
            'is_active' => 'nullable|boolean',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'icon' => 'required|string|max:50',
            'icon_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'cta_text' => 'required|string|max:255',
            'is_featured' => 'boolean',
            'features' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = $this->uniqueServiceSlug($data['name']);
        $data['features'] = collect(preg_split('/\r\n|\r|\n/', $data['features'] ?? ''))
            ->map(function ($feature) { return trim($feature); })
            ->filter()
            ->values()
            ->all();
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Service::create($data);

        return redirect()->route('admin.services')->with('success', 'Service created successfully.');
    }

    public function servicesShow($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.show', compact('service'));
    }

    public function servicesEdit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', [
            'service' => $service,
            'categories' => $this->serviceCategories(),
        ]);
    }

    private function serviceCategories()
    {
        return [
            'travel' => 'Travel',
            'legal' => 'Legal',
            'research' => 'Research',
            'registration' => 'Registration',
            'ict' => 'ICT',
            'company' => 'Company',
            'TRA' => 'TRA',
            'ngo' => 'NGO',
        ];
    }

    public function servicesUpdate(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::in(array_keys($this->serviceCategories()))],
            'is_active' => 'nullable|boolean',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'icon' => 'required|string|max:50',
            'icon_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'cta_text' => 'required|string|max:255',
            'is_featured' => 'boolean',
            'features' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = $this->uniqueServiceSlug($data['name'], $service->id);
        $data['features'] = collect(preg_split('/\r\n|\r|\n/', $data['features'] ?? ''))
            ->map(function ($feature) { return trim($feature); })
            ->filter()
            ->values()
            ->all();
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $service->update($data);

        return redirect()->route('admin.services')->with('success', 'Service updated successfully.');
    }

    private function uniqueServiceSlug($name, $ignoreId = null)
    {
        $baseSlug = \Illuminate\Support\Str::slug($name);
        $slug = $baseSlug;
        $suffix = 2;

        while (Service::where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) { $query->where('id', '!=', $ignoreId); })
            ->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        return $slug;
    }

    public function servicesDestroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Service deleted successfully.']);
        }

        return redirect()->route('admin.services')->with('success', 'Service deleted successfully.');
    }

    public function servicesToggle($id)
    {
        $service = Service::findOrFail($id);
        $service->is_active = !$service->is_active;
        $service->save();

        if (!request()->expectsJson()) {
            return redirect()->route('admin.services')->with('success', 'Service status updated successfully.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Service ' . ($service->is_active ? 'activated' : 'deactivated') . ' successfully.',
            'is_active' => $service->is_active,
        ]);
    }

    // Inquiries Management
    public function inquiriesIndex(Request $request)
    {
        $query = Inquiry::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhere('service', 'like', '%' . $search . '%')
                  ->orWhere('subject', 'like', '%' . $search . '%')
                  ->orWhere('message', 'like', '%' . $search . '%');
            });
        }

        $inquiries = $query->latest()->paginate(10);

        if ($request->ajax()) {
            return view('admin.inquiries.partials.table', compact('inquiries'))->render();
        }

        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function inquiriesShow($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function inquiriesDestroy($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Inquiry deleted successfully.']);
        }

        return redirect()->route('admin.inquiries')->with('success', 'Inquiry deleted successfully.');
    }

    // Users Management
    public function usersIndex()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function usersCreate()
    {
        return view('admin.users.create');
    }

    public function accountSettings()
    {
        return view('admin.settings', ['user' => auth()->user()]);
    }

    public function accountSettingsUpdate(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        if ($validated['email'] !== $user->email) {
            $validated['email_verified_at'] = null;
        }

        $user->update($validated);

        return redirect()->route('admin.settings')->with('success', 'Profile settings updated successfully.');
    }

    public function accountPasswordUpdate(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', function ($attribute, $value, $fail) use ($request) {
                if (!Hash::check($value, $request->user()->password)) {
                    $fail('The current password is incorrect.');
                }
            }],
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.settings')->with('success', 'Password updated successfully.');
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['user', 'admin'])],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'User account created successfully.');
    }

    public function usersShow($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function usersDestroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Admin accounts cannot be deleted.'], 422);
            }

            return redirect()->route('admin.users')->with('error', 'Cannot delete admin users.');
        }

        $user->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'User deleted successfully.']);
        }

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    // Newsletter Management
    public function newslettersIndex()
    {
        $newsletters = Newsletter::latest()->paginate(10);
        return view('admin.newsletters.index', compact('newsletters'));
    }

    public function newslettersToggle($id)
    {
        $newsletter = Newsletter::findOrFail($id);
        $newsletter->is_active = !$newsletter->is_active;
        $newsletter->save();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Subscriber ' . ($newsletter->is_active ? 'activated' : 'deactivated') . ' successfully.',
                'is_active' => $newsletter->is_active,
            ]);
        }

        return redirect()->route('admin.newsletters')->with('success', 'Subscriber status updated successfully.');
    }

    public function newslettersDestroy($id)
    {
        $newsletter = Newsletter::findOrFail($id);
        $newsletter->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Subscriber deleted successfully.']);
        }

        return redirect()->route('admin.newsletters')->with('success', 'Subscriber deleted successfully.');
    }

    // Bookings Management
    public function bookingsIndex()
    {
        $bookings = Booking::latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function bookingsUpdateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $request->validate([
            'status' => 'required|string|in:pending,confirmed,cancelled',
        ]);
        $booking->status = $request->status;
        $booking->save();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Booking status updated successfully.', 'status' => $booking->status]);
        }

        return redirect()->route('admin.bookings')->with('success', 'Booking status updated successfully.');
    }

    public function bookingsDestroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Booking deleted successfully.']);
        }

        return redirect()->route('admin.bookings')->with('success', 'Booking deleted successfully.');
    }

    // Destinations Management
    public function destinationsIndex()
    {
        $destinations = Destination::orderBy('sort_order')->paginate(10);
        return view('admin.destinations.index', compact('destinations'));
    }

    public function destinationsCreate()
    {
        return view('admin.destinations.create', ['regions' => $this->destinationRegions()]);
    }

    private function destinationRegions()
    {
        return ['Middle East', 'Europe', 'Asia', 'North America', 'Africa'];
    }

    public function destinationsStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'region' => 'required|string|max:100',
            'description' => 'required|string',
            'image_url' => 'nullable|url|max:500',
            'visa_required' => 'boolean',
            'visa_type' => 'nullable|string|max:100',
            'flight_duration' => 'nullable|string|max:100',
            'best_season' => 'nullable|string|max:100',
            'highlights' => 'nullable|array',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $data['visa_required'] = $request->has('visa_required');
        $data['is_popular'] = $request->has('is_popular');
        $data['is_active'] = $request->has('is_active');
        $data['slug'] = $this->uniqueDestinationSlug($data['name']);
        $data['highlights'] = $data['highlights'] ?? [];

        Destination::create($data);

        return redirect()->route('admin.destinations')->with('success', 'Destination created successfully.');
    }

    public function destinationsEdit($id)
    {
        $destination = Destination::findOrFail($id);
        return view('admin.destinations.edit', [
            'destination' => $destination,
            'regions' => $this->destinationRegions(),
        ]);
    }

    public function destinationsUpdate(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'region' => 'required|string|max:100',
            'description' => 'required|string',
            'image_url' => 'nullable|url|max:500',
            'visa_required' => 'boolean',
            'visa_type' => 'nullable|string|max:100',
            'flight_duration' => 'nullable|string|max:100',
            'best_season' => 'nullable|string|max:100',
            'highlights' => 'nullable|array',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $data['visa_required'] = $request->has('visa_required');
        $data['is_popular'] = $request->has('is_popular');
        $data['is_active'] = $request->has('is_active');
        $data['slug'] = $this->uniqueDestinationSlug($data['name'], $destination->id);
        $data['highlights'] = $data['highlights'] ?? [];

        $destination->update($data);

        return redirect()->route('admin.destinations')->with('success', 'Destination updated successfully.');
    }

    public function destinationsDestroy($id)
    {
        $destination = Destination::findOrFail($id);
        $destination->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Destination deleted successfully.']);
        }

        return redirect()->route('admin.destinations')->with('success', 'Destination deleted successfully.');
    }

    private function uniqueDestinationSlug($name, $ignoreId = null)
    {
        $baseSlug = \Illuminate\Support\Str::slug($name);
        $slug = $baseSlug;
        $suffix = 2;

        while (Destination::where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        return $slug;
    }
}
