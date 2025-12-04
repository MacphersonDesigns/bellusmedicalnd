<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamMember;


class TeamMemberController extends Controller
{
    public function index()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Team Members',
            'pageName' => 'Team Members',
            'showTableInfo' => false,
        ];

        $teamMembers = TeamMember::all();
        return view('admin.team-members.index', compact('teamMembers', 'pageData'));
    }

    public function create()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Create Team Member',
            'pageName' => 'Create Team Member',
            'showTableInfo' => false,
        ];

        return view('admin.team-members.create', compact('pageData'));
    }

    public function store(Request $request)
    {
        try{
            $request->validate([
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $teamMember = TeamMember::create([
                'name' => $request->name,
                'designation' => $request->designation,
                'description' => $request->description,
            ]);

            if ($request->hasFile('image')) {
                $teamMember->addMediaFromRequest('image')->toMediaCollection('team_member_image');
            }

            return redirect()->route('team-members.index')->with('success', 'Team member created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function edit(TeamMember $teamMember)
    {
        $pageData = (object)[
            'pageTabTitle' => 'Edit Team Member',
            'pageName' => 'Edit Team Member',
            'showTableInfo' => false,
        ];

        return view('admin.team-members.edit', compact('teamMember', 'pageData'));
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        try{
            $request->validate([
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $teamMember->update([
                'name' => $request->name,
                'designation' => $request->designation,
                'description' => $request->description,
            ]);

            if ($request->hasFile('image')) {
                $teamMember->clearMediaCollection('team_member_image');
                $teamMember->addMediaFromRequest('image')->toMediaCollection('team_member_image');
            }

            return redirect()->route('team-members.index')->with('success', 'Team member updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function destroy(TeamMember $teamMember)
    {
        $teamMember->delete();
        return redirect()->route('team-members.index')->with('success', 'Team member deleted successfully.');
    }
}
