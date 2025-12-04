<?php

namespace App\Http\Controllers\Admin;

use App\Models\ChartOfAccount;
use App\Models\CustomField;
use App\Exports\ProductServiceExport;
use App\Imports\ProductServiceImport;
use App\Models\ProductService;
use App\Models\ProductServiceCategory;
use App\Models\ProductServiceUnit;
use App\Models\ServicesPricing;
use App\Models\Tax;
use App\Models\User;
use App\Models\Utility;
use App\Models\Vender;
use App\Models\WarehouseProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Treatment;
use App\Models\Addon;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ServicesImport;
use App\Imports\TreatmentsImport;
use App\Imports\AddonsImport;
use App\Imports\MultiSheetImport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class ProductServiceController extends Controller
{
    public function index(Request $request)
    {

        $pageData = (object)[
            'pageTabTitle' => 'Services',
            'pageName' => 'Services',
            'showTableInfo' => false,
        ];

        $category = ProductServiceCategory::where('created_by', '=', \Auth::user()->creatorId())->where('type', '=', 'product & service')->get()->pluck('name', 'id');
        $category->prepend('Select Category', '');

        // if(!empty($request->category))
        // {

        //     $productServices = ProductService::where('created_by', '=', \Auth::user()->creatorId())->where('category_id', $request->category)->with(['taxes','unit','category'])->get();
        // }
        // else
        // {
        //     $productServices = ProductService::where('created_by', '=', \Auth::user()->creatorId())->with(['taxes','unit','category'])->get();
        // }

        $productServices = Service::with(['treatments', 'addons'])->get();

        return view('admin.productservice.index', compact('productServices', 'category', 'pageData'));
    }


    public function create()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Edit Home Page',
            'pageName' => 'Edit Home Page',
            'showTableInfo' => false,
        ];
        $customFields = CustomField::where('created_by', '=', \Auth::user()->creatorId())->where('module', '=', 'product')->get();
        $category     = ProductServiceCategory::where('created_by', '=', \Auth::user()->creatorId())->where('type', '=', 'product & service')->get()->pluck('name', 'id');
        $unit         = ProductServiceUnit::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $tax          = Tax::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');
        $incomeChartAccounts = ChartOfAccount::select(\DB::raw('CONCAT(chart_of_accounts.code, " - ", chart_of_accounts.name) AS code_name, chart_of_accounts.id as id'))
            ->leftjoin('chart_of_account_types', 'chart_of_account_types.id','chart_of_accounts.type')
            ->where('chart_of_account_types.name' ,'income')
            ->where('parent', '=', 0)
            ->where('chart_of_accounts.created_by', \Auth::user()->creatorId())->get()
            ->pluck('code_name', 'id');
        $incomeChartAccounts->prepend('Select Account', '');

        $incomeSubAccounts = ChartOfAccount::select(\DB::raw('CONCAT(chart_of_accounts.code, " - ", chart_of_accounts.name) AS code_name,chart_of_accounts.id, chart_of_accounts.code, chart_of_account_parents.account'));
        $incomeSubAccounts->leftjoin('chart_of_account_parents', 'chart_of_accounts.parent', 'chart_of_account_parents.id');
        $incomeSubAccounts->leftjoin('chart_of_account_types', 'chart_of_account_types.id','chart_of_accounts.type');
        $incomeSubAccounts->where('chart_of_account_types.name' ,'income');
        $incomeSubAccounts->where('chart_of_accounts.parent', '!=', 0);
        $incomeSubAccounts->where('chart_of_accounts.created_by', \Auth::user()->creatorId());
        $incomeSubAccounts = $incomeSubAccounts->get()->toArray();


        $expenseChartAccounts = ChartOfAccount::select(\DB::raw('CONCAT(chart_of_accounts.code, " - ", chart_of_accounts.name) AS code_name, chart_of_accounts.id as id'))
            ->leftjoin('chart_of_account_types', 'chart_of_account_types.id','chart_of_accounts.type')
            ->whereIn('chart_of_account_types.name' ,['Expenses','Costs of Goods Sold'])
            ->where('chart_of_accounts.created_by', \Auth::user()->creatorId())->get()
            ->pluck('code_name', 'id');
        $expenseChartAccounts->prepend('Select Account', '');

        $expenseSubAccounts = ChartOfAccount::select(\DB::raw('CONCAT(chart_of_accounts.code, " - ", chart_of_accounts.name) AS code_name,chart_of_accounts.id, chart_of_accounts.code, chart_of_account_parents.account'));
        $expenseSubAccounts->leftjoin('chart_of_account_parents', 'chart_of_accounts.parent', 'chart_of_account_parents.id');
        $expenseSubAccounts->leftjoin('chart_of_account_types', 'chart_of_account_types.id','chart_of_accounts.type');
        $expenseSubAccounts->whereIn('chart_of_account_types.name' ,['Expenses','Costs of Goods Sold']);
        $expenseSubAccounts->where('chart_of_accounts.parent', '!=', 0);
        $expenseSubAccounts->where('chart_of_accounts.created_by', \Auth::user()->creatorId());
        $expenseSubAccounts = $expenseSubAccounts->get()->toArray();


        return view('admin.productservice.create', compact('category', 'unit', 'tax', 'customFields','incomeChartAccounts','incomeSubAccounts','expenseChartAccounts' , 'expenseSubAccounts', 'pageData'));
    }


    public function store(Request $request)
    {
        // ✅ Basic Info validation
        $request->validate([
            'service_name' => 'required|string|max:255',
            'description'  => 'nullable|string',
        ]);

        $productService = new Service();
        $productService->name = $request->service_name;
        $productService->slug = Str::slug($request->service_name);
        $productService->description = $request->description;
        $productService->save();

        // ✅ Service Image (optional)
        if ($request->hasFile('service_image')) {
            $productService->addMedia($request->file('service_image'))->toMediaCollection('service_image');
        }

        // ✅ Cover Image (optional)
        if ($request->hasFile('cover_service_image')) {
            $productService->addMedia($request->file('cover_service_image'))->toMediaCollection('cover_service_image');
        }

        // ✅ Special Packages
        if ($request->filled('special_package')) {
            $request->validate([
                'special_package.description.*'  => 'required|string',
                'special_package.package_name.*' => 'required|string|max:255',
            ]);

            DB::transaction(function () use ($productService, $request) {
                $specialPackages = $request->special_package;
                $formIds = array_filter($specialPackages['id'] ?? []);

                if (!empty($formIds)) {
                    $productService->special_packages()->whereNotIn('id', $formIds)->delete();
                }

                foreach ($specialPackages['package_name'] as $index => $pkgName) {
                    $productService->special_packages()->updateOrCreate(
                        ['id' => $specialPackages['id'][$index] ?? null],
                        [
                            'package_name' => $pkgName ?? '',
                            'description'  => $specialPackages['description'][$index] ?? '',
                            'sub_point1'   => 'lorem ipsum',
                            'sub_point2'   => 'lorem ipsum',
                        ]
                    );
                }
            });
        }

        // ✅ Treatments
        if ($request->has('treatments')) {
            $treatments = $request->treatments;

            DB::transaction(function () use ($productService, $treatments) {
                $formIds = array_filter($treatments['id'] ?? []);
                $baseTitles = $treatments['base_title'] ?? [];

                if (empty($baseTitles)) {
                    $productService->treatments()->delete();
                    return;
                }

                foreach ($baseTitles as $index => $title) {
                    if (
                        empty($title) &&
                        empty($treatments['additional_title'][$index] ?? null) &&
                        empty($treatments['description'][$index] ?? null)
                    ) {
                        continue;
                    }

                    $productService->treatments()->updateOrCreate(
                        ['id' => $treatments['id'][$index] ?? null],
                        [
                            'base_title'        => $title,
                            'base_price'        => $treatments['base_price'][$index] ?? null,
                            'comparison_price'  => $treatments['comparison_price'][$index] ?? null,
                            'additional_title'  => $treatments['additional_title'][$index] ?? null,
                            'additional_price'  => $treatments['additional_price'][$index] ?? null,
                            'description'       => $treatments['description'][$index] ?? null,
                        ]
                    );
                }
            });
        }

        // ✅ Benefits
        if ($request->has('benefits')) {
            $benefits = $request->benefits;

            DB::transaction(function () use ($productService, $benefits) {
                $benefitTexts = $benefits['benefit'] ?? [];

                foreach ($benefitTexts as $index => $text) {
                    if (!empty($text)) {
                        $productService->benefits()->updateOrCreate(
                            ['id' => $benefits['id'][$index] ?? null],
                            ['benefit' => $text]
                        );
                    }
                }
            });
        }

        // ✅ Pricing
        if ($request->filled('pricing')) {
            $pricingData = $request->pricing;

            $pricingData['basic_info'] = array_values($pricingData['basic_info'] ?? []);
            $pricingData['additional_pricing'] = array_values($pricingData['additional_pricing'] ?? []);

            ServicesPricing::create([
                'service_id' => $productService->id,
                'section_title' => $pricingData['section_title'] ?? '',
                'pricing' => $pricingData['basic_info'] ?? null,
                'additional_pricing' => $pricingData['additional_pricing'] ?? null,
            ]);
        }

        // ✅ FAQs
        if ($request->has('faqs')) {
            $faqs = $request->faqs;

            DB::transaction(function () use ($productService, $faqs) {
                $questions = $faqs['question'] ?? [];
                $answers = $faqs['answer'] ?? [];

                foreach ($questions as $index => $question) {
                    $answer = $answers[$index] ?? null;

                    if (!empty($question) && !empty($answer)) {
                        $productService->faqs()->updateOrCreate(
                            ['id' => $faqs['id'][$index] ?? null],
                            [
                                'question' => $question,
                                'answer'   => $answer,
                            ]
                        );
                    }
                }
            });
        }

        // ✅ Addons
        if ($request->has('addons')) {
            $addons = $request->addons;

            DB::transaction(function () use ($productService, $addons) {
                foreach ($addons as $addon) {
                    if (!empty($addon['name'])) {
                        $productService->addons()->updateOrCreate(
                            ['id' => $addon['id'] ?? null],
                            [
                                'name'        => $addon['name'] ?? '',
                                'price'       => isset($addon['price']) && $addon['price'] !== '' ? $addon['price'] : null,
                                'description' => $addon['description'] ?? '',
                            ]
                        );
                    }
                }
            });
        }

        return redirect()->route('productservice.index')->with('success', 'Service created successfully!');
    }



    public function show()
    {
        return redirect()->route('admin.productservice.index');
    }


    public function edit($id)
    {
        $productService = Service::with(['treatments', 'addons', 'special_packages'])->find($id);

    //    dd($productService);

        $pageData = (object)[
            'pageTabTitle' => 'Edit Home Page',
            'pageName' => 'Edit Home Page',
            'showTableInfo' => false,
        ];

        if (!$productService) {
            return response()->json(['error' => 'Product Service not found'], 404);
        }

        return view('admin.productservice.edit', compact('productService', 'pageData'));
    }


    public function update(Request $request, $id)
    {
        $productService = Service::findOrFail($id);

        // ✅ Basic Info validation (always required)
        $request->validate([
            'service_name' => 'required|string|max:255',
            'description'  => 'nullable|string',
        ]);

        $productService->name = $request->service_name;
        $productService->description = $request->description;
        $productService->save();

        // ✅ Service Image (optional)
        if ($request->hasFile('service_image')) {
            $productService->addMedia($request->file('service_image'))->toMediaCollection('service_image');
        }

        // ✅ Cover Image (optional)
        if ($request->hasFile('cover_service_image')) {
            $productService->addMedia($request->file('cover_service_image'))->toMediaCollection('cover_service_image');
        }

        // ✅ Special Packages
        if ($request->filled('special_package')) {
            $request->validate([
                'special_package.description.*'  => 'required|string',
                'special_package.package_name.*' => 'required|string|max:255',
            ]);

            DB::transaction(function () use ($productService, $request) {
                $specialPackages = $request->special_package;
                $formIds = array_filter($specialPackages['id'] ?? []);

                if (!empty($formIds)) {
                    $productService->special_packages()->whereNotIn('id', $formIds)->delete();
                } else {
                    $productService->special_packages()->delete();
                }

                foreach ($specialPackages as $package) {
                    $productService->special_packages()->updateOrCreate(
                        ['id' => $package['id'] ?? null],
                        [
                            'package_name' => $package['package_name'] ?? '',
                            'description'  => $package['description'] ?? '',
                            'sub_point1'   => 'lorem ipsum',
                            'sub_point2'   => 'lorem ipsum',
                        ]
                    );
                }
            });
        } else {
            $productService->special_packages()->delete();
        }

        // ✅ Treatments
        if ($request->has('treatments')) {
            $treatments = $request->treatments;

            DB::transaction(function () use ($productService, $treatments) {
                $formIds = array_filter($treatments['id'] ?? []);
                $baseTitles = $treatments['base_title'] ?? [];

                if (empty($baseTitles)) {
                    $productService->treatments()->delete();
                    return;
                }

                $productService->treatments()->whereNotIn('id', $formIds)->delete();

                foreach ($baseTitles as $index => $title) {
                    if (
                        empty($title) &&
                        empty($treatments['additional_title'][$index] ?? null) &&
                        empty($treatments['description'][$index] ?? null)
                    ) {
                        continue;
                    }

                    $productService->treatments()->updateOrCreate(
                        ['id' => $treatments['id'][$index] ?? null],
                        [
                            'base_title'        => $title,
                            'base_price'        => $treatments['base_price'][$index] ?? null,
                            'comparison_price'  => $treatments['comparison_price'][$index] ?? null,
                            'additional_title'  => $treatments['additional_title'][$index] ?? null,
                            'additional_price'  => $treatments['additional_price'][$index] ?? null,
                            'description'       => $treatments['description'][$index] ?? null,
                        ]
                    );
                }
            });
        } else {
            $productService->treatments()->delete();
        }


        if ($request->has('benefits')) {
            $benefits = $request->benefits;

            DB::transaction(function () use ($productService, $benefits) {
                $formIds = array_filter($benefits['id'] ?? []);
                $benefitTexts = $benefits['benefit'] ?? [];

                if (empty($benefitTexts)) {
                    $productService->benefits()->delete();
                    return;
                }

                $productService->benefits()->whereNotIn('id', $formIds)->delete();

                foreach ($benefitTexts as $index => $text) {
                    if (!empty($text)) {
                        $productService->benefits()->updateOrCreate(
                            ['id' => $benefits['id'][$index] ?? null],
                            ['benefit' => $text]
                        );
                    }
                }
            });
        } else {
            $productService->benefits()->delete();
        }


        // ✅ Pricing
        if ($request->filled('pricing')) {
            $pricingData = $request->pricing;
            $pricingId = $pricingData['id'] ?? null;

            $pricingData['basic_info'] = array_values($pricingData['basic_info']);
            $pricingData['additional_pricing'] = array_values($pricingData['additional_pricing']);

            $existingPricing = ServicesPricing::whereServiceId($pricingId)->first();

            if ($existingPricing) {
                $existingPricing->update([
                    'section_title' => $pricingData['section_title'] ?? '',
                    'pricing' => $pricingData['basic_info'] ?? null,
                    'additional_pricing' => $pricingData['additional_pricing'] ?? null,
                ]);

            } else {
                ServicesPricing::create([
                    'service_id' => $id,
                    'section_title' => $pricingData['section_title'] ?? '',
                    'pricing' => $pricingData['basic_info'] ?? null,
                    'additional_pricing' => $pricingData['additional_pricing'] ?? null,
                ]);
            }
        }

        // ✅ FAQs
        if ($request->has('faqs')) {
            $faqs = $request->faqs;

            DB::transaction(function () use ($productService, $faqs) {
                $formIds   = array_filter($faqs['id'] ?? []);
                $questions = $faqs['question'] ?? [];
                $answers   = $faqs['answer'] ?? [];

                $hasValidFaq = false;
                foreach ($questions as $index => $question) {
                    if (!empty($question) || !empty($answers[$index] ?? null)) {
                        $hasValidFaq = true;
                        break;
                    }
                }

                if (!$hasValidFaq) {
                    $productService->faqs()->delete();
                    return;
                }

                $productService->faqs()->whereNotIn('id', $formIds)->delete();

                foreach ($questions as $index => $question) {
                    $answer = $answers[$index] ?? null;

                    // Only save if either question or answer is not empty
                    if (!empty($question) && !empty($answer)) {
                        $productService->faqs()->updateOrCreate(
                            ['id' => $faqs['id'][$index] ?? null],
                            [
                                'question' => $question ?: null,
                                'answer'   => $answer ?: null,
                            ]
                        );
                    }
                }
            });
        } else {
            $productService->faqs()->delete();
        }

        if ($request->has('addons')) {
            $addons = $request->addons;

            DB::transaction(function () use ($productService, $addons) {
                $formIds = array_filter(array_column($addons, 'id'));

                if (empty($addons)) {
                    $productService->addons()->delete();
                    return;
                }

                $productService->addons()->whereNotIn('id', $formIds)->delete();

                foreach ($addons as $addon) {
                    if (!empty($addon['name'])) {
                        $productService->addons()->updateOrCreate(
                            ['id' => $addon['id'] ?? null],
                            [
                                'name'        => $addon['name'] ?? '',
                                'price'       => isset($addon['price']) && $addon['price'] !== '' ? $addon['price'] : null,
                                'description' => $addon['description'] ?? '',
                            ]
                        );
                    }
                }
            });
        } else {
            $productService->addons()->delete();
        }


        return redirect()->back()->with('success', 'Service updated successfully!');
    }


    public function destroy($id)
    {
        try {
            $productService = Service::findOrFail($id);

            $productService->delete();

            return redirect()
                ->route('productservice.index')
                ->with('success', __('Product successfully deleted.'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()
                ->route('productservice.index')
                ->with('error', __('Product not found.'));
        } catch (\Exception $e) {
            return redirect()
                ->route('productservice.index')
                ->with('error', __('Something went wrong while deleting the product. Please try again.'));
        }
    }


    public function export()
    {
        $name = 'product_service_' . date('Y-m-d i:h:s');
        $data = Excel::download(new ProductServiceExport(), $name . '.xlsx');

        return $data;
    }

    public function importFile()
    {
        return view('productservice.import');
    }

    public function import4(Request $request)
    {
        // Validate the uploaded file
        $rules = [
            'file' => 'required|mimes:xlsx,csv,txt',
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            ini_set('memory_limit', '1G'); // Increase memory limit to 1GB

            // Load the XLSX file
            $file = $request->file('file');
            // Process each sheet individually
            // Excel::import(new MultiSheetImport, $file);
            Excel::import(new ServicesImport, $file);

            // Sheet1 - Process Services
            // Excel::import(new ServicesImport, $file);

            // // Sheet2 - Process Treatments
            // Excel::import(new TreatmentsImport, $file);

            // // Sheet3 - Process Addons
            // Excel::import(new AddonsImport, $file);

            // Redirect back with a success message
            return redirect()->back()->with('success', 'Import successfully completed!');

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function import(Request $request)
    {
        // Validate the uploaded file
        $rules = [
            'file' => 'required|mimes:csv,txt,xlsx',
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            ini_set('memory_limit', '1G');

            // Load the CSV file
            $file = $request->file('file');
            $csv = Reader::createFromPath($file->getPathname(), 'r');
            $csv->setHeaderOffset(0);
            // Fetch all records
            $records = iterator_to_array($csv->getRecords());

            $first100Records = array_slice($records, 0, 200);
            foreach ($first100Records as $row) {


                // Service::updateOrCreate(
                //     ['name' => $row['service_name']],
                //     ['description' => $row['description']]
                // );

                // Process data for Treatments (Sheet2)

                // $service = Service::where('name', $row['service_name'])->first();
                // if ($service) {
                //     Treatment::create([
                //         'service_id' => $service->id,
                //         'base_title' => $row['base title'] ?? null,
                //         'base_price' => $row['base price'] ?? null,
                //         'additional_title' => $row['additional title'] ?? null,
                //         'additional_price' => $row['additional price'] ?? null,
                //         'description' => $row['Description'] ?? null,
                //     ]);
                // }
                $service = Service::where('name', $row['Service Name'])->first();
                if ($service) {
                    Addon::create([
                        'service_id' => $service->id,
                        'name' => $row['Addon Name '],
                        'price' => $row['price'],
                        'description' => $row['description'],
                    ]);
                }
            };

            return redirect()->back()->with('success', 'Import successfully completed!');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function warehouseDetail($id)
    {
        $products = WarehouseProduct::with(['warehouse'])->where('product_id', '=', $id)->where('created_by', '=', \Auth::user()->creatorId())->get();
        return view('productservice.detail', compact('products'));
    }

    public function searchProducts(Request $request)
    {

        $lastsegment = $request->session_key;

        if (Auth::user()->can('manage pos') && $request->ajax() && isset($lastsegment) && !empty($lastsegment)) {

            $output = "";
            if($request->war_id == '0'){
                $ids = WarehouseProduct::where('warehouse_id',1)->get()->pluck('product_id')->toArray();

                if ($request->cat_id !== '' && $request->search == '') {
                    if($request->cat_id == '0'){
                        $products = ProductService::getallproducts()->whereIn('product_services.id',$ids)->with(['unit'])->get();

                    }else{
                        $products = ProductService::getallproducts()->where('category_id', $request->cat_id)->whereIn('product_services.id',$ids)->with(['unit'])->get();

                    }

                } else {
                    if($request->cat_id == '0'){
                        $products = ProductService::getallproducts()->where('product_services.'.$request->type, 'LIKE', "%{$request->search}%")->with(['unit'])->get();
                    }else{
                        $products = ProductService::getallproducts()->where('product_services.'.$request->type, 'LIKE', "%{$request->search}%")->orWhere('category_id', $request->cat_id)->with(['unit'])->get();
                    }
                }

            }else{
                $ids = WarehouseProduct::where('warehouse_id',$request->war_id)->get()->pluck('product_id')->toArray();

                if($request->cat_id == '0'){
                    $products = ProductService::getallproducts()->whereIn('product_services.id',$ids)->with(['unit'])->get();

                }else{
                    $products = ProductService::getallproducts()->whereIn('product_services.id',$ids)->where('category_id', $request->cat_id)->with(['unit'])->get();

                }

            }


            if (count($products)>0)
            {
                foreach ($products as $key => $product) {
                    $quantity = $product->warehouseProduct($product->id, $request->war_id != 0 ? $request->war_id : 1);

                    $unit = (!empty($product) && !empty($product->unit)) ? $product->unit->name : '';
                    if (!empty($product->pro_image)) {
                        $image_url = ('uploads/pro_image') . '/' . $product->pro_image;
                    } else {
                        $image_url = ('uploads/pro_image') . '/default.webp';
                    }
                    if ($request->session_key == 'purchases') {
                        $productprice = $product->purchase_price != 0 ? $product->purchase_price : 0;
                    } else if ($request->session_key == 'pos') {
                        $productprice = $product->sale_price != 0 ? $product->sale_price : 0;
                    } else {
                        $productprice = $product->sale_price != 0 ? $product->sale_price : $product->purchase_price;
                    }
                    $output .= '

                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-4 col-12">
                                        <div class="tab-pane fade show active toacart w-100" data-url="' . url('add-to-cart/' . $product->id . '/' . $lastsegment) . '">
                                            <div class="position-relative card">
                                                <img alt="Image placeholder" src="' . asset(Storage::url($image_url)) . '" class="card-image avatar shadow hover-shadow-lg" style=" height: 6rem; width: 100%;">
                                                <div class="p-0 custom-card-body card-body d-flex ">
                                                    <div class="card-body my-2 p-2 text-left card-bottom-content">
                                                        <h6 class="mb-2 text-dark product-title-name">' . $product->name . '</h6>
                                                        <h6 class="mb-2 text-dark product-title-name">' . $product->sku . '</h6>
                                                        <small class="badge badge-primary mb-0">' . Auth::user()->priceFormat($productprice) . '</small>

                                                        <small class="top-badge badge badge-danger mb-0">' . $quantity . ' ' . $unit . '</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                            ';

                }
                return Response($output);


            } else {
                $output='<div class="card card-body col-12 text-center">
                    <h5>'.__("No Product Available").'</h5>
                    </div>';
                return Response($output);
            }
        }
    }

    public function addToCart(Request $request, $id,$session_key)
    {

        if (Auth::user()->can('manage product & service') && $request->ajax()) {
            $product = ProductService::find($id);
            $productquantity = 0;

            if ($product) {
                $productquantity = $product->getTotalProductQuantity();
            }

            if (!$product || ($session_key == 'pos' && $productquantity == 0)) {
                return response()->json(
                    [
                        'code' => 404,
                        'status' => 'Error',
                        'error' => __('This product is out of stock!'),
                    ],
                    404
                );
            }

            $productname = $product->name;

            if ($session_key == 'purchases') {

                $productprice = $product->purchase_price != 0 ? $product->purchase_price : 0;
            } else if ($session_key == 'pos') {

                $productprice = $product->sale_price != 0 ? $product->sale_price : 0;
            } else {

                $productprice = $product->sale_price != 0 ? $product->sale_price : $product->purchase_price;
            }

            $originalquantity = (int)$productquantity;


//            $tax = ProductService::where('product_services.id', $id)->leftJoin(
//                'taxes',
//                function ($join) {
//                    $join->on('taxes.id', '=', 'product_services.tax_id')
//                        ->where('taxes.created_by', '=', Auth::user()->creatorId())
//                        ->orWhereNull('product_services.tax_id');
//                }
//            )->select(DB::Raw('IFNULL( `taxes`.`rate` , 0 ) as rate'))->first();

            $taxes=Utility::tax($product->tax_id);

            $totalTaxRate=Utility::totalTaxRate($product->tax_id);

            $product_tax='';
            $product_tax_id=[];
            foreach($taxes as $tax){
                $product_tax.= !empty($tax)?"<span class='badge badge-primary'>". $tax->name.' ('.$tax->rate.'%)'."</span><br>":'';
                $product_tax_id[]=!empty($tax) ?$tax->id :0;
            }

            if(empty($product_tax)){
                $product_tax="-";
            }
            $producttax = $totalTaxRate;


            $tax = ($productprice * $producttax) / 100;

            $subtotal        = $productprice + $tax;
//
            $cart            = session()->get($session_key);
//            $image_url       = (!empty($product->image) && Storage::exists($product->image)) ? $product->image : 'logo/placeholder.webp';
            $image_url = (!empty($product->pro_image) && Storage::exists($product->pro_image)) ? $product->pro_image : 'uploads/pro_image/'. $product->pro_image;


            $model_delete_id = 'delete-form-' . $id;

            $carthtml = '';

            $carthtml .= '<tr data-product-id="' . $id . '" id="product-id-' . $id . '">
                            <td class="cart-images">
                                <img alt="Image placeholder" src="' . asset(Storage::url($image_url)) . '" class="card-image avatar shadow hover-shadow-lg">
                            </td>

                            <td class="name">' . $productname . '</td>

                            <td class="">
                                   <span class="quantity buttons_added">
                                         <input type="button" value="-" class="minus">
                                         <input type="number" step="1" min="1" max="" name="quantity" title="' . __('Quantity') . '" class="input-number" size="4" data-url="' . url('update-cart/') . '" data-id="' . $id . '">
                                         <input type="button" value="+" class="plus">
                                   </span>
                            </td>


                            <td class="tax">' . $product_tax . '</td>

                            <td class="price">' . Auth::user()->priceFormat($productprice) . '</td>

                            <td class="subtotal">' . Auth::user()->priceFormat($subtotal) . '</td>

                            <td class="">
                                 <a href="#" class="action-btn bg-danger bs-pass-para-pos" data-confirm="' . __("Are You Sure?") . '" data-text="' . __("This action can not be undone. Do you want to continue?") . '" data-confirm-yes=' . $model_delete_id . ' title="' . __('Delete') . '}" data-id="' . $id . '" title="' . __('Delete') . '"   >
                                   <span class=""><i class="ti ti-trash btn btn-sm text-white"></i></span>
                                 </a>
                                 <form method="post" action="' . url('remove-from-cart') . '"  accept-charset="UTF-8" id="' . $model_delete_id . '">
                                      <input name="_method" type="hidden" value="DELETE">
                                      <input name="_token" type="hidden" value="' . csrf_token() . '">
                                      <input type="hidden" name="session_key" value="' . $session_key . '">
                                      <input type="hidden" name="id" value="' . $id . '">
                                 </form>

                            </td>
                        </td>';



            // if cart is empty then this the first product
            if (!$cart) {
                $cart = [
                    $id => [
                        "name" => $productname,
                        "quantity" => 1,
                        "price" => $productprice,
                        "id" => $id,
                        "tax" => $producttax,
                        "subtotal" => $subtotal,
                        "originalquantity" => $originalquantity,
                        "product_tax"=>$product_tax,
                        "product_tax_id"=>!empty($product_tax_id)?implode(',',$product_tax_id):0,
                    ],
                ];


                if ($originalquantity < $cart[$id]['quantity'] && $session_key == 'pos') {
                    return response()->json(
                        [
                            'code' => 404,
                            'status' => 'Error',
                            'error' => __('This product is out of stock!'),
                        ],
                        404
                    );
                }

                session()->put($session_key, $cart);

                return response()->json(
                    [
                        'code' => 200,
                        'status' => 'Success',
                        'success' => $productname . __(' added to cart successfully!'),
                        'product' => $cart[$id],
                        'carthtml' => $carthtml,
                    ]
                );
            }

            // if cart not empty then check if this product exist then increment quantity
            if (isset($cart[$id])) {

                $cart[$id]['quantity']++;
                $cart[$id]['id'] = $id;

                $subtotal = $cart[$id]["price"] * $cart[$id]["quantity"];
                $tax      = ($subtotal * $cart[$id]["tax"]) / 100;

                $cart[$id]["subtotal"]         = $subtotal + $tax;
                $cart[$id]["originalquantity"] = $originalquantity;

                if ($originalquantity < $cart[$id]['quantity'] && $session_key == 'pos') {
                    return response()->json(
                        [
                            'code' => 404,
                            'status' => 'Error',
                            'error' => __('This product is out of stock!'),
                        ],
                        404
                    );
                }

                session()->put($session_key, $cart);

                return response()->json(
                    [
                        'code' => 200,
                        'status' => 'Success',
                        'success' => $productname . __(' added to cart successfully!'),
                        'product' => $cart[$id],
                        'carttotal' => $cart,
                    ]
                );
            }

            // if item not exist in cart then add to cart with quantity = 1
            $cart[$id] = [
                "name" => $productname,
                "quantity" => 1,
                "price" => $productprice,
                "tax" => $producttax,
                "subtotal" => $subtotal,
                "id" => $id,
                "originalquantity" => $originalquantity,
                "product_tax"=>$product_tax,
            ];

            if ($originalquantity < $cart[$id]['quantity'] && $session_key == 'pos') {
                return response()->json(
                    [
                        'code' => 404,
                        'status' => 'Error',
                        'error' => __('This product is out of stock!'),
                    ],
                    404
                );
            }

            session()->put($session_key, $cart);

            return response()->json(
                [
                    'code' => 200,
                    'status' => 'Success',
                    'success' => $productname . __(' added to cart successfully!'),
                    'product' => $cart[$id],
                    'carthtml' => $carthtml,
                    'carttotal' => $cart,
                ]
            );
        } else {
            return response()->json(
                [
                    'code' => 404,
                    'status' => 'Error',
                    'error' => __('This Product is not found!'),
                ],
                404
            );
        }
    }

    public function updateCart(Request $request)
    {


        $id          = $request->id;
        $quantity    = $request->quantity;
        $discount    = $request->discount;
        $session_key = $request->session_key;


        if (Auth::user()->can('manage product & service') && $request->ajax() && isset($id) && !empty($id) && isset($session_key) && !empty($session_key)) {
            $cart = session()->get($session_key);



            if (isset($cart[$id]) && $quantity == 0) {
                unset($cart[$id]);
            }

            if ($quantity) {

                $cart[$id]["quantity"] = $quantity;

                $producttax            = isset($cart[$id]["tax"]) ? $cart[$id]["tax"] :0;
                $productprice          = isset($cart[$id]["price"]) ? $cart[$id]["price"] :0;

                $subtotal = $productprice * $quantity;
                $tax      = ($subtotal * $producttax) / 100;

                $cart[$id]["subtotal"] = $subtotal + $tax;

            }

            if (isset($cart[$id]) && ($cart[$id]["originalquantity"]) < $cart[$id]['quantity'] && $session_key == 'pos') {
                return response()->json(
                    [
                        'code' => 404,
                        'status' => 'Error',
                        'error' => __('This product is out of stock!'),
                    ],
                    404
                );
            }

            $subtotal = array_sum(array_column($cart, 'subtotal'));
            $discount = $request->discount;
            $total = $subtotal - $discount;
            $totalDiscount = Auth::user()->priceFormat($total);
            $discount = $totalDiscount;


            session()->put($session_key, $cart);

            return response()->json(
                [
                    'code' => 200,
                    'success' => __('Cart updated successfully!'),
                    'product' => $cart,
                    'discount' => $discount,
                ]
            );
        } else {
            return response()->json(
                [
                    'code' => 404,
                    'status' => 'Error',
                    'error' => __('This Product is not found!'),
                ],
                404
            );
        }
    }

    public function emptyCart(Request $request)
    {
        $session_key = $request->session_key;

        if (Auth::user()->can('manage product & service') && isset($session_key) && !empty($session_key))
        {
            $cart = session()->get($session_key);
            if (isset($cart) && count($cart) > 0)
            {
                session()->forget($session_key);
            }

            return redirect()->back()->with('error', __('Cart is empty!'));
        }
        else
        {
            return redirect()->back()->with('error', __('Cart cannot be empty!.'));

        }
    }

    public function warehouseemptyCart(Request $request)
    {
        $session_key = $request->session_key;

        $cart = session()->get($session_key);
        if (isset($cart) && count($cart) > 0)
        {
            session()->forget($session_key);
        }

        return response()->json();

    }

    public function removeFromCart(Request $request)
    {
        $id          = $request->id;
        $session_key = $request->session_key;
        if (Auth::user()->can('manage product & service') && isset($id) && !empty($id) && isset($session_key) && !empty($session_key)) {
            $cart = session()->get($session_key);
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put($session_key, $cart);
            }

            return redirect()->back()->with('error', __('Product removed from cart!'));
        } else {
            return redirect()->back()->with('error', __('This Product is not found!'));
        }
    }

}
