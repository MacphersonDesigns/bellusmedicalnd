<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAppointmentAvailability;
use App\Models\Lead;
use App\Models\LeadServiceAppointment;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

class AppointmentController extends Controller
{
    public function appointmentSet(Request $request)
    {
        try {
            $enableLogin = 1;
            $role_r = Role::findByName('Customer');

            // Check if the user already exists
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                // Set default values for user
                $request['password'] = Hash::make(12345678);
                $request['type'] = $role_r->name;
                $request['lang'] = 'en'; // Default language
                $request['created_by'] = 0;
                $request['is_enable_login'] = $enableLogin;

                // Create the user
                $user = User::create($request->all());

                // Assign the role to the user
                $user->assignRole($role_r);

                // Send confirmation email using a custom view
                $data = [
                    'name' => $user->name,
                    'loginLink' => url('https://services83.demowebsitelinks.com/bellus-medical/public/login'),
                    'email' => $user->email,
                    'password' => 12345678,
                ];

                Mail::send('emails.user_confirmation', $data, function ($message) use ($user) {
                    $message->to($user->email, $user->name)
                        ->subject('Account Confirmation')
                        ->from(env('MAIL_FROM_NAME'), env('APP_NAME'));
                });
            }

            $appointmentTimes = explode('-', $request->appointment_time);
            $startTime = trim($appointmentTimes[0]);
            $endTime = trim($appointmentTimes[1]);

            $formattedDate = Carbon::parse($request->date)->format('Y-m-d');

            // Create the Lead record
            $lead = new Lead();
            $lead->name = $request->name;
            $lead->email = $request->email;
            $lead->phone = $request->phone;
            $lead->subject = $request->services;
            $lead->user_id = $user->id; // Use existing or new user ID
            $lead->pipeline_id = 1;
            $lead->stage_id = 1;
            $lead->created_by = $request->provider;
            $lead->date = $formattedDate;
            $lead->start_time = $startTime;
            $lead->end_time = $endTime;
            $lead->save();

            // Get session data
            $sessionData = session()->only([
                'treatment_id',
                'addons_id',
                'service_id',
                'addon_price',
                'total_price',
                'consultant_booking',
                'service_pricing_id',
                'service_packages_id'
            ]);
            //  dd($sessionData);
            
            // Create a Service record associated with the Lead
            $service = new LeadServiceAppointment();
            $service->lead_id = $lead->id;
            
            
            $service->treatment_id = !empty($sessionData['treatment_id']) ? json_encode($sessionData['treatment_id']) : null;
    $service->addons_id = !empty($sessionData['addons_id']) ? json_encode($sessionData['addons_id']) : null;
    
    $service->service_id = $sessionData['service_id'] ?? null;
    $service->consultant_booking = isset($sessionData['consultant_booking']) && $sessionData['consultant_booking'] ? 'yes' : 'no';
    $service->services_pricing_id = $sessionData['service_pricing_id'] ?? null;
    $service->special_packages_id = $sessionData['service_packages_id'] ?? null;
    $service->total_price = $sessionData['total_price'] ?? 0.00;
            $service->save();

            // Clear session data
            session()->forget([
                'treatment_id',
                'addons_id',
                'service_id',
                'treatment_price',
                'addon_price',
                'total_price',
                 'consultant_booking',
                'service_pricing_id',
                'service_packages_id'
            ]);

            return redirect()->route('front.index')->with('success', 'Appointment set successfully.');
        } catch (\Exception $e) {
            \Log::error('Error in appointmentSet: ' . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function fetchProviderAvailability($providerId)
    {
        $availabilities = EmployeeAppointmentAvailability::where('employee_id', $providerId)->get();
        $leads = Lead::where('created_by', $providerId)->get(['start_time', 'end_time']);

        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        $availabilityData = [
            'days' => [],
            'slots' => []
        ];

        foreach ($daysOfWeek as $day) {
            $dayAvailability = $availabilities->where('day', $day)->first();

            if (!$dayAvailability) {
                continue; // Skip if no availability
            }

            $availabilityData['days'][] = $day;

            $startTime = Carbon::parse($dayAvailability->start_time);
            $endTime = Carbon::parse($dayAvailability->end_time);
            $slotDuration = $dayAvailability->slot_duration;
            $slots = [];

            for ($slotStart = $startTime->copy(); $slotStart->lt($endTime); $slotStart->addMinutes($slotDuration)) {
                $slotEnd = $slotStart->copy()->addMinutes($slotDuration);

                // Check if slot overlaps with any lead
                $hasConflict = $leads->contains(function ($lead) use ($slotStart, $slotEnd) {
                    $leadStart = Carbon::parse($lead->start_time);
                    $leadEnd = Carbon::parse($lead->end_time);

                    return ($slotStart->lt($leadEnd) && $slotEnd->gt($leadStart)); // FIXED LOGIC
                });

                if (!$hasConflict) {
                    $slots[] = [
                        'start_time' => $slotStart->format('H:i'),
                        'end_time' => $slotEnd->format('H:i'),
                    ];
                }
            }

            if (!empty($slots)) {
                $availabilityData['slots'][$day] = $slots;
            }
        }

        return response()->json($availabilityData);
    }
    
}
