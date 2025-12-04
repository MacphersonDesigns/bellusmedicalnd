<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Profile Settings',
            'pageName' => 'Update Profile',
            'showTableInfo'=> false,
        ];

        return view('admin.profile.index', compact('pageData'));
    }

    public function update(UpdateProfileRequest $request)
    {
        try{
            $user = auth()->user();

            $user->name = $request->first_name;
            $user->email = $request->email;

            if ($request->filled('new_password')) {
                $user->password = bcrypt($request->new_password);
            }

            $user->save();

            return back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

}
