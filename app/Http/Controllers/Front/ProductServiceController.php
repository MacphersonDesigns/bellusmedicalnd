<?php

namespace App\Http\Controllers\Front;


use App\Http\Controllers\Controller;
use App\Models\ProductService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Treatment;
use App\Models\Addon;
use Illuminate\Support\Facades\Validator;
use App\Models\LeadServiceAppointment;
use App\Models\FAQ;

class ProductServiceController extends Controller
{
    public function show($slug)
{
    // service ko slug se fetch karo
    $service = Service::with(['benefits', 'special_packages', 'treatments', 'addons', 'pricing'])
        ->where('slug', $slug)
        ->firstOrFail();

    $sessionTreatmentId = session('treatment_id', null);

    $faqs = FAQ::where('service_id', $service->id)->get();

    return view('front.services', compact('service', 'sessionTreatmentId', 'faqs'));
}

    // public function showService($id)
    // {
    //     dd($id);
    //     $service = Service::with(['treatments', 'addons'])->findOrFail($id);
    //     return view('front.service.detail', compact('service'));
    // }


    public function showService($id, $treatmentId = null)
    {
        // $service = Service::with(['treatments', 'addons'])->findOrFail($id);
        $service = Service::with(['benefits', 'treatments', 'addons','pricing'])->findOrFail($id);
        $faqs = FAQ::where('service_id', $id)->get();

        $selectedTreatment = null;
        if ($treatmentId) {
            $selectedTreatment = $service->treatments->firstWhere('id', $treatmentId);
        }
        return view('front.service.detail', compact('service', 'selectedTreatment','faqs'));
    }


    public function store(Request $request)
    {
        // Validate the request
        // $validated = $request->validate([
        //     'treatments' => 'required|array',
        //     'treatments.*.treatment_id' => 'exists:treatments,id',
        //     'treatments.*.base_price' => 'nullable|numeric',
        //     'treatments.*.additional_price' => 'nullable|numeric',
        //     'addons' => 'nullable|array',
        //     'addons.*' => 'exists:addons,id',
        //     'service_id' => 'nullable|exists:services,id',
        // ]);

        $treatmentPrice = 0;
        $addonPrice = 0;

        foreach ($request->treatments as $treatment) {
            $treatmentPrice += ($treatment['base_price'] ?? 0) + ($treatment['additional_price'] ?? 0);
        }

        if (!empty($request->addons)) {
            $addons = Addon::whereIn('id', $request->addons)->get();
            foreach ($addons as $addon) {
                $addonPrice += $addon->price;
            }
        }

        $totalPrice = $treatmentPrice + $addonPrice;
        session([
            'treatment_id' => array_column($request->treatments, 'treatment_id'),
            'addons_id' => $request->addons,
            'service_id' => $request->service_id,
            'treatment_price' => $treatmentPrice,
            'addon_price' => $addonPrice,
            'total_price' => $totalPrice,
        ]);

        return response()->json([
                'message' => 'Appointment successfully created.',
                'redirect_url' => route('front.appointment'),
            ]);
    }

}
