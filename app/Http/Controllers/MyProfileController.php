<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Resume;
use Illuminate\Support\Facades\Storage;
    

class MyProfileController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $profile = $user->profile ?? new UserProfile();
           $resume = Resume::where('user_id', $user->id)->first();

        return view('user.myprofile', compact('user', 'profile','resume'));
    }


    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'fullName' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:50',
            'degree' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:500',
            'skills' => 'nullable|string|max:2000',
            'projects' => 'nullable|string|max:3000',
            'portfolio' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'website' => 'nullable|url|max:255',
        ]);

        try {
            $profileData = [
                'user_id' => $user->id,
                'full_name' => $request->fullName,
                'professional_title' => $request->title,
                'contact_details' => $request->contact,
                'years_experience' => $request->experience,
                'degree' => $request->degree,
                'languages' => $request->language,
                'skills' => $request->skills,
                'projects' => $request->projects,
                'portfolio_url' => $request->portfolio,
                'linkedin_url' => $request->linkedin,
                'github_url' => $request->github,
                'website_url' => $request->website,
            ];

            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );
             $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $existingResume = Resume::where('user_id', $user->id)->first();
        if ($existingResume) {
            Storage::disk('public')->delete($existingResume->resume_path);
            $existingResume->delete();
        }

        $file = $request->file('resume');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $size = $file->getSize();

        $filename = time() . '_' . $user->id . '_' . str_replace(' ', '_', $originalName);
        $path = $file->storeAs('resumes', $filename, 'public');

        Resume::create([
            'user_id' => $user->id,
            'resume_path' => $path,
            'original_name' => $originalName,
            'file_size' => $size,
            'file_type' => $extension,
        ]);
           
            return redirect()->route('profile.show')->with('success', 'Professional profile updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('profile.show')->with('error', 'Failed to update profile. Please try again.');
        }
    }


    public function show(string $id)
    {

        $user = User::findOrFail($id);
        $profile = $user->profile;
        return view('user.profile-view', compact('user', 'profile'));
    }


    public function edit(string $id) {}


    public function update(Request $request, string $id = null)
    {
        $user = Auth::user();

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        try {
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return redirect()->route('profile.show')->with('success', 'Account settings updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('profile.show')->with('error', 'Failed to update account settings. Please try again.');
        }
    }


    public function destroy(string $id)
    {
        try {
            $profile = UserProfile::where('user_id', Auth::id())->first();
            if ($profile) {
                $profile->delete();
                return redirect()->route('profile.show')->with('success', 'Profile deleted successfully!');
            }
            return redirect()->route('profile.show')->with('error', 'Profile not found.');
        } catch (\Exception $e) {
            return redirect()->route('profile.show')->with('error', 'Failed to delete profile.');
        }
    }
}
