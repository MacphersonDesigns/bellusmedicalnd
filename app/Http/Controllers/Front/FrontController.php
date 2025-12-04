<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\CmsPage;
use App\Models\EmployeeAppointmentAvailability;
use App\Models\ProductService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\WellnessService;
use Illuminate\Support\Facades\Session;

class FrontController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->take(3)->get();
        $cmsPage = CmsPage::where('slug', 'home')->firstOrFail();
        $decodedContent = json_decode($cmsPage->content ?? '{}', true);
        $services = WellnessService::all();
        $teamMembers = TeamMember::all();

        return view('front.index', compact('blogs', 'cmsPage', 'decodedContent', 'services', 'teamMembers'));
    }

    public function about()
    {
        $cmsPage = CmsPage::where('slug', 'about')->firstOrFail();
        $decodedContent = json_decode($cmsPage->content ?? '{}', true);
        $teamMembers = TeamMember::all();

        return view('front.about', compact('teamMembers', 'cmsPage', 'decodedContent'));
    }

    public function contact()
    {
        $cmsPage = CmsPage::where('slug', 'contact')->firstOrFail();
        $decodedContent = json_decode($cmsPage->content ?? '{}', true);

        return view('front.contact', compact('cmsPage', 'decodedContent'));
    }

    //     public function appointment()
    //     {
    //         $services = ProductService::where('type', 'service')->get();
    //         $providers = User::where('type', 'Employee')
    //         // whereIn('id', ProductService::pluck('created_by')) // Get 'created_by' column values from ProductService
    // //        ->whereNotIn('type', ['client', 'company']) // Exclude 'client' and 'company' types

    //         ->get();

    //         return view('front.appointment', compact('services','providers'));
    //     }

    public function appointment(Request $request)
    {

        $serviceId = session('service_id', null);
        if ($request->has('consultant_booking')) {
            Session::put('consultant_booking', $request->consultant_booking);
        }

        if ($request->has('service_pricing_id')) {
            Session::put('service_pricing_id', $request->service_pricing_id);
        }

        // Store service_packages_id if exists
        if ($request->has('service_packages_id')) {
            Session::put('service_packages_id', $request->service_packages_id);
        }

        if ($serviceId) {
            // If a service is selected in the session, fetch only that service
            $selectedService = Service::select('id', 'name')->find($serviceId);
            $services = collect([$selectedService]); // Wrap the selected service in a collection
        } else {
            // Otherwise, fetch all services
            $services = Service::all();
            $selectedService = null; // No preselected service
        }
        // Get providers (employees)
        $providers = User::where('type', 'Employee')->get();

        return view('front.appointment', compact('services', 'providers', 'selectedService'));
    }


    public function monthlySpecial()
    {
        return view('front.monthly-special');
    }

    public function promotion()
    {
        return view('front.promotion');
    }

    public function resources()
    {
        return view('front.resources');
    }

    public function reviews()
    {
        return view('front.reviews');
    }

    public function rewards()
    {
        return view('front.rewards');
    }

    public function shop()
    {
        return view('front.shop');
    }

    public function specialTreatment()
    {
        return view('front.special-treatment');
    }

    public function treatmentService()
    {
        return view('front.treatment-service');
    }

    public function wellnessService()
    {
        return view('front.wellness-service');
    }

    public function bellusFacials()
    {
        return view('front.bellus-facials');
    }
    public function ourServices()
    {
        return view('front.our-services');
    }

    public function detail()
    {
        return view('front.service.detail');
    }

    public function blogs()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        return view('front.blogs', compact('blogs'));
    }

    public function blogDetail($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        return view('front.blog-detail', compact('blog'));
    }

    public function showServiceChilds($id)
    {
        $service = WellnessService::where('id', $id)->firstOrFail();

        return view('front.service.services-inner-page', compact('service'));
    }
}
