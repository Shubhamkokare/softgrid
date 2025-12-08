<?php 
namespace App\Http\Controllers;
use App\Models\Job;
use App\Models\application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Resume;
use App\Mail\ApplicationReceived;



class CareerController extends Controller

{


    public function index()
    {
         $jobs = job::where('is_active', true)->latest()->paginate(3);

        return view('user.home', compact('jobs'));
    }
    public function show($id)
    {
        $career = job::findOrFail($id);

        return view('user.careers.show', compact('career'));
    }
public function apply($id)
    {
        $career = Job::findOrFail($id);
        $user = Auth::user();
        $resume = $user->resume ?? null;

     //   $alreadyApplied = Application::where('job_id', $id)
       //     ->where('user_id', $user->id)
         //   ->exists();

        //if ($alreadyApplied) {
        //    return redirect()->back()->with('error', 'You have already applied for this job!');
        //}

        return view('user.careers.apply', compact('career', 'resume'));
    }
    public function submitApplication(Request $request, $id)
    {
        $career = job::findOrFail($id);
        $user = Auth::user();

        $alreadyApplied = Application::where('job_id', $id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'You have already applied for this job!');

        }

        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $filename = time().'_'.$user->id.'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('public/resumes', $filename);

            $resumeData = [
                'user_id' => $user->id,
                'resume_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientOriginalExtension(),
            ];

            $resume = $user->resume;
            if ($resume) {

                if (Storage::exists($resume->resume_path)) {
                    Storage::delete($resume->resume_path);
                }
                $resume->update($resumeData);
            } else {
                Resume::create($resumeData);
            }
        }

        $application = Application::create([
            'job_id' => $id,
            'user_id' => $user->id,
        ]);

        // Filament admin link for this application
        $adminLink = route('filament.admin.resources.applications.edit', ['record' => $application->id]);

        // Send email to HR
    //    Mail::to('hr@softgridinfo.in')->send(new ApplicationReceived($application, $adminLink));
       Mail::to('shubhamkokare51@gmail.com')->send(new ApplicationReceived($application, $adminLink));

        // Check if it's an AJAX request
        if ($alreadyApplied) {
         return redirect()->back()->with('error', 'You have already applied for this jobs!');
        }

        return redirect()->route('dashboard')->with('success', 'Application submitted successfully!');
    }

}

?>