@extends('user.layouts.profile')

@section('content')
    <main class="mt-20">
        <div class="pt-10">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">


                @if(session('success'))
                    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl">
                        {{ session('error') }}
                    </div>
                @endif


                <div class="mb-10 text-center mt-10">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-white shadow-xl">
                        <h1 class="text-4xl font-bold mb-3">Career Profile</h1>
                        <p class="text-blue-100 text-lg">Manage your professional information and account settings</p>
                    </div>
                </div>


                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-10 overflow-hidden">
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Account Settings</h2>
                                <p class="text-gray-600 mt-1">Secure your account with updated credentials</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('profile.account.update') }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                                <div class="space-y-2">
                                    <label for="email" class="block text-sm font-semibold text-gray-700">Email
                                        Address</label>
                                    <div class="relative">
                                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('email') border-red-500 @enderror"
                                            placeholder="your.email@example.com" required>
                                        @error('email')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>


                                <div class="space-y-2">
                                    <label for="password" class="block text-sm font-semibold text-gray-700">New
                                        Password</label>
                                    <div class="relative">
                                        <input type="password" id="password" name="password"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('password') border-red-500 @enderror"
                                            placeholder="Enter new password (leave blank to keep current)">
                                        @error('password')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>


                                <div class="space-y-2 lg:col-span-2">
                                    <label for="password_confirmation"
                                        class="block text-sm font-semibold text-gray-700">Confirm New Password</label>
                                    <div class="relative">
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white"
                                            placeholder="Confirm new password">
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end space-x-4 pt-4">
                                <button type="reset"
                                    class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                                    Reset
                                </button>
                                <button type="submit"
                                    class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transform hover:scale-105 transition-all duration-200 shadow-lg">
                                    Update Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 px-8 py-6 border-b border-gray-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Professional Information</h2>
                                <p class="text-gray-600 mt-1">Build your comprehensive professional profile</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <form action="{{ route('profile.professional.store') }}" method="POST" class="space-y-8"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                                <div class="space-y-2">
                                    <label for="fullName" class="block text-sm font-semibold text-gray-700">Full
                                        Name</label>
                                    <input type="text" id="fullName" name="fullName"
                                        value="{{ old('fullName', $profile->full_name) }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('fullName') border-red-500 @enderror"
                                        placeholder="John Doe">
                                    @error('fullName')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="space-y-2">
                                    <label for="title" class="block text-sm font-semibold text-gray-700">Professional
                                        Title</label>
                                    <input type="text" id="title" name="title"
                                        value="{{ old('title', $profile->professional_title) }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('title') border-red-500 @enderror"
                                        placeholder="Senior Software Engineer">
                                    @error('title')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="space-y-2">
                                    <label for="contact" class="block text-sm font-semibold text-gray-700">Contact
                                        Details</label>
                                    <input type="text" id="contact" name="contact"
                                        value="{{ old('contact', $profile->contact_details) }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('contact') border-red-500 @enderror"
                                        placeholder="+1 (555) 123-4567">
                                    @error('contact')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="space-y-2">
                                    <label for="experience" class="block text-sm font-semibold text-gray-700">Years of
                                        Experience</label>
                                    <select id="experience" name="experience"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('experience') border-red-500 @enderror">
                                        <option value="">Select experience level</option>
                                        <option value="0-1" {{ old('experience', $profile->years_experience) == '0-1' ? 'selected' : '' }}>0-1 years (Entry Level)</option>
                                        <option value="2-3" {{ old('experience', $profile->years_experience) == '2-3' ? 'selected' : '' }}>2-3 years (Junior)</option>
                                        <option value="4-5" {{ old('experience', $profile->years_experience) == '4-5' ? 'selected' : '' }}>4-5 years (Mid-Level)</option>
                                        <option value="6-10" {{ old('experience', $profile->years_experience) == '6-10' ? 'selected' : '' }}>6-10 years (Senior)</option>
                                        <option value="10+" {{ old('experience', $profile->years_experience) == '10+' ? 'selected' : '' }}>10+ years (Expert)</option>
                                    </select>
                                    @error('experience')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="space-y-2">
                                    <label for="degree" class="block text-sm font-semibold text-gray-700">Highest
                                        Degree</label>
                                    <input type="text" id="degree" name="degree"
                                        value="{{ old('degree', $profile->degree) }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('degree') border-red-500 @enderror"
                                        placeholder="Bachelor's in Computer Science">
                                    @error('degree')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div class="space-y-2">
                                    <label for="language"
                                        class="block text-sm font-semibold text-gray-700">Languages</label>
                                    <input type="text" id="language" name="language"
                                        value="{{ old('language', $profile->languages) }}"
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('language') border-red-500 @enderror"
                                        placeholder="English (Native), Spanish (Fluent), French (Basic)">
                                    @error('language')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>


                            <div class="space-y-2">
                                <label for="skills" class="block text-sm font-semibold text-gray-700">Key Skills &
                                    Technologies</label>
                                <textarea id="skills" name="skills" rows="4"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white resize-none @error('skills') border-red-500 @enderror"
                                    placeholder="JavaScript, React, Node.js, Python, AWS, Docker, MongoDB, PostgreSQL, Git, Agile Methodologies...">{{ old('skills', $profile->skills) }}</textarea>
                                @error('skills')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                            <div class="space-y-2">
                                <label for="projects" class="block text-sm font-semibold text-gray-700">Key Projects &
                                    Achievements</label>
                                <textarea id="projects" name="projects" rows="5"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white resize-none @error('projects') border-red-500 @enderror"
                                    placeholder="Describe your most significant projects, achievements, and their impact. Include technologies used, team size, and measurable results...">{{ old('projects', $profile->projects) }}</textarea>
                                @error('projects')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                            <div class="space-y-4">
                                <label class="block text-sm font-semibold text-gray-700">Professional Links &
                                    Portfolio</label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label for="portfolio"
                                            class="block text-xs font-medium text-gray-600 uppercase tracking-wide">Portfolio
                                            Website</label>
                                        <input type="url" id="portfolio" name="portfolio"
                                            value="{{ old('portfolio', $profile->portfolio_url) }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('portfolio') border-red-500 @enderror"
                                            placeholder="https://yourportfolio.com">
                                        @error('portfolio')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="linkedin"
                                            class="block text-xs font-medium text-gray-600 uppercase tracking-wide">LinkedIn
                                            Profile</label>
                                        <input type="url" id="linkedin" name="linkedin"
                                            value="{{ old('linkedin', $profile->linkedin_url) }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('linkedin') border-red-500 @enderror"
                                            placeholder="https://linkedin.com/in/yourprofile">
                                        @error('linkedin')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="github"
                                            class="block text-xs font-medium text-gray-600 uppercase tracking-wide">GitHub
                                            Profile</label>
                                        <input type="url" id="github" name="github"
                                            value="{{ old('github', $profile->github_url) }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('github') border-red-500 @enderror"
                                            placeholder="https://github.com/yourusername">
                                        @error('github')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="website"
                                            class="block text-xs font-medium text-gray-600 uppercase tracking-wide">Personal
                                            Website</label>
                                        <input type="url" id="website" name="website"
                                            value="{{ old('website', $profile->website_url) }}"
                                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('website') border-red-500 @enderror"
                                            placeholder="https://yourwebsite.com">
                                        @error('website')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                     <div class="space-y-2">
                            <label for="website" class="block text-xs font-medium text-gray-600 uppercase tracking-wide">Resume</label>
                            <input type="file" id="resume-first" name="resume"  accept=".pdf,.doc,.docx"  
                                    value="{{ old('resume', )}}
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('website') border-red-500 @enderror"
                                    placeholder="your Resume" required>
                            @error('resue')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                                </div>
                            </div>


                            <div
                                class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-8 border-t border-gray-200">
                                <!-- <button type="reset" class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                            Reset
                        </button> -->
                                <button type="submit"
                                    class="px-10 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transform hover:scale-105 transition-all duration-200 shadow-lg">
                                    Save Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection