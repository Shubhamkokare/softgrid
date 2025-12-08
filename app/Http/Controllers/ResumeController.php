<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Resume;
use Illuminate\Http\Response;

class ResumeController extends Controller
{
    public function form()
    {
        $user = Auth::user();
        $resume = Resume::where('user_id', $user->id)->first();

        return view('resumes.form', compact('resume'));
    }

    public function upload(Request $request)
    {
        $user = Auth::user();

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

        return redirect()->back()->with('success', 'Resume uploaded successfully.');
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $existingResume = Resume::where('user_id', $user->id)->first();

        if (!$existingResume) {
            return redirect()->back()->with('error', 'No existing resume found to update.');
        }


        Storage::disk('public')->delete($existingResume->resume_path);

        $file = $request->file('resume');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $size = $file->getSize();

        $filename = time() . '_' . $user->id . '_' . str_replace(' ', '_', $originalName);
        $path = $file->storeAs('resumes', $filename, 'public');


        $existingResume->update([
            'resume_path' => $path,
            'original_name' => $originalName,
            'file_size' => $size,
            'file_type' => $extension,
        ]);

        return redirect()->back()->with('success', 'Resume updated successfully.');
    }

    // public function download()
    // {
    //     $user = Auth::user();
    //     $resume = Resume::where('user_id', $user->id)->first();

    //     if (!$resume) {
    //         return redirect()->back()->with('error', 'No resume found.');
    //     }

    //     $filePath = storage_path('app/public/' . $resume->resume_path);

    //     if (!file_exists($filePath)) {
    //         return redirect()->back()->with('error', 'Resume file not found.');
    //     }

    //     return response()->download($filePath, $resume->original_name);
    // }


    public function view($userId = null)
    {
        if ($userId) {
            $resume = Resume::where('user_id', $userId)->first();
        } else {
            $user = Auth::user();
            $resume = Resume::where('user_id', $user->id)->first();
        }

        if (!$resume) {
            return redirect()->back()->with('error', 'No resume found.');
        }

        $filePath = storage_path('app/public/' . $resume->resume_path);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Resume file not found.');
        }

        $fileContent = file_get_contents($filePath);
        $mimeType = mime_content_type($filePath);

        return response($fileContent)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . $resume->original_name . '"');
    }

    public function viewUser($userId)
    {
        $resume = Resume::where('user_id', $userId)->first();
        if (!$resume) {
            return redirect()->back()->with('error', 'No resume found.');
        }

        $filePath = storage_path('app/public/' . $resume->resume_path);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Resume file not found.');
        }

        $fileContent = file_get_contents($filePath);
        $mimeType = mime_content_type($filePath);

        return response($fileContent)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . $resume->original_name . '"');
    }


    public function delete()
    {
        $user = Auth::user();
        $resume = Resume::where('user_id', $user->id)->first();

        if (!$resume) {
            return redirect()->back()->with('error', 'No resume found.');
        }

        $filePath = storage_path('app/public/' . $resume->resume_path);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $resume->delete();

        return redirect()->back()->with('success', 'Resume deleted successfully.');
    }

    public function getResumeInfo()
    {
        $user = Auth::user();
        $resume = Resume::where('user_id', $user->id)->first();

        if (!$resume) {
            return response()->json(['exists' => false]);
        }

        return response()->json([
            'exists' => true,
            'original_name' => $resume->original_name,
            'file_size' => $this->formatFileSize($resume->file_size),
            'file_type' => strtoupper($resume->file_type),
            'uploaded_at' => $resume->created_at->format('M d, Y'),
            'uploaded_at_human' => $resume->created_at->diffForHumans(),
        ]);
    }


    public function hasResume()
    {
        $user = Auth::user();
        $resume = Resume::where('user_id', $user->id)->first();

        return response()->json([
            'has_resume' => $resume ? true : false,
            'resume' => $resume ? [
                'original_name' => $resume->original_name,
                'file_size' => $this->formatFileSize($resume->file_size),
                'file_type' => strtoupper($resume->file_type),
                'uploaded_at_human' => $resume->created_at->diffForHumans(),
            ] : null
        ]);
    }

    private function formatFileSize($bytes)
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
