<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\WellnessService;

class ServiceController extends Controller
{
    public function index()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Services',
            'pageName' => 'Services',
            'showTableInfo' => false,
        ];

        $services = WellnessService::all();
        return view('admin.services.index', compact('services', 'pageData'));
    }

    public function create()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Create Service',
            'pageName' => 'Create Service',
            'showTableInfo' => false,
        ];

        return view('admin.services.create', compact('pageData'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'title' => 'required|string|max:255',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'children' => 'nullable|array',
                'children.*' => 'exists:services,id',
            ]);

            $service = WellnessService::create([
                'title' => $request->title,
            ]);

            if ($request->hasFile('image')) {
                $service->addMediaFromRequest('image')->toMediaCollection('service_image');
            }

            $services = $request->children ?? [];
            foreach ($services as $child) {
                if (is_null($service->id)) {
                    continue;
                }

                $serviceData = Service::find($child);
                $wellness_service_ids = $serviceData->wellness_service_ids;
                $serviceData->wellness_service_ids = array_merge($wellness_service_ids ?? [], [$service->id]);
                $serviceData->save();
            }

            return redirect()->route('services.index')->with('success', 'Service created successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }


    public function edit(WellnessService $service)
    {
        $pageData = (object)[
            'pageTabTitle' => 'Edit Service',
            'pageName' => 'Edit Service',
            'showTableInfo' => false,
        ];

        return view('admin.services.edit', compact('service', 'pageData'));
    }

    public function update(Request $request, WellnessService $service)
    {
        try {

            $request->validate([
                'title' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'children' => 'nullable|array',
                'children.*' => 'exists:services,id',
            ]);

            $service->update([
                'title' => $request->title,
            ]);

            if ($request->hasFile('image')) {
                $service->clearMediaCollection('service_image');
                $service->addMediaFromRequest('image')->toMediaCollection('service_image');
            }

            $allServices = Service::all();
            foreach ($allServices as $srv) {
                $ids = $srv->wellness_service_ids ?? [];
                if (in_array($service->id, $ids)) {
                    $srv->wellness_service_ids = array_values(array_diff($ids, [$service->id]));
                    $srv->save();
                }
            }

            $services = $request->children ?? [];
            foreach ($services as $child) {
                if (is_null($service->id)) {
                    continue;
                }

                $serviceData = Service::find($child);
                $wellness_service_ids = $serviceData->wellness_service_ids;
                $serviceData->wellness_service_ids = array_merge($wellness_service_ids ?? [], [$service->id]);
                $serviceData->save();

            }

            return redirect()->route('services.index')->with('success', 'Service updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function destroy(WellnessService $service)
    {
        try{

        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
