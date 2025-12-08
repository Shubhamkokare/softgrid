@extends('user.layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12" style="padding-top: 8rem;">
    <div class="max-w-4xl mx-auto px-4">

        <!-- Header Section -->
        <div class="text-center mb-12 animate-fade-in">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 animate-slide-down">
                Apply for Position
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto animate-slide-up">
                Take the next step in your career journey
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-purple-600 mx-auto mt-6 rounded-full animate-scale-in"></div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                <span class="text-green-800">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span class="text-red-800">{{ session('error') }}</span>
            </div>
        </div>
        @endif

        <!-- Application Container -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-container-in">

            <!-- Job Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-8 text-white animate-slide-in">
                <div class="flex items-center">
                    <div class="bg-white/20 p-3 rounded-full mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold mb-2">{{ $career->title }}</h2>
                        <div class="flex flex-wrap items-center gap-4 text-white/80">
                            @if($career->company)
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd" />
                                </svg>
                                {{ $career->company }}
                            </span>
                            @endif
                            @if($career->location)
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                </svg>
                                {{ $career->location }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Form -->
            <div class="p-8">
                @php
                $resume = Auth::user()->resume;
                @endphp

                @if($resume)
                <!-- Existing Resume Section with Update Option -->
                <div class="mb-8 animate-card-in" x-data="{ showUpdateForm: false }">
                    <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center">
                                <div class="bg-green-100 p-3 rounded-full mr-4">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-green-800 mb-1">Resume Ready</h3>
                                    <p class="text-green-600">Your resume is uploaded and ready for submission</p>
                                </div>
                            </div>
                        </div>

                        <!-- Resume Details -->
                        <div class="bg-white rounded-lg p-4 mb-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="mr-3">
                                        @if(strtolower($resume->file_type) === 'pdf')
                                        <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4z" clip-rule="evenodd" />
                                        </svg>
                                        @else
                                        <svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4z" clip-rule="evenodd" />
                                        </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $resume->original_name }}</p>
                                        <div class="flex items-center gap-4 text-sm text-gray-500">
                                            <span>{{ number_format($resume->file_size / 1024 / 1024, 2) }} MB</span>
                                            <span>{{ strtoupper($resume->file_type) }}</span>
                                            <span>Uploaded {{ $resume->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('resume.view') }}" target="_blank"
                                        class="inline-flex items-center px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors duration-300">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        View
                                    </a>
                                    <button @click="showUpdateForm = !showUpdateForm"
                                        class="inline-flex items-center px-3 py-2 bg-orange-50 text-orange-600 rounded-lg hover:bg-orange-100 transition-colors duration-300">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        Update
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Update Resume Form (Hidden by default) -->
                        <div x-show="showUpdateForm" x-transition class="mt-4">
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                                <h4 class="text-lg font-semibold text-orange-800 mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    Update Your Resume
                                </h4>

                                <form method="POST" action="{{ route('resume.update') }}" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <div class="border-2 border-dashed border-orange-300 rounded-lg p-6 text-center">
                                        <label for="resume-update" class="cursor-pointer">
                                            <div class="mb-4">
                                                <svg class="w-12 h-12 text-orange-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                            </div>
                                            <span class="text-orange-700 font-medium block mb-2">Choose New Resume File</span>
                                            <span class="text-orange-600 text-sm">PDF, DOC, DOCX (Max 5MB)</span>
                                            <input type="file" id="resume-update" name="resume" class="hidden" accept=".pdf,.doc,.docx" required>
                                        </label>
                                        @error('resume')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="flex items-center justify-between pt-4">
                                        <button type="button" @click="showUpdateForm = false"
                                            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-300">
                                            Cancel
                                        </button>
                                        <button type="submit"
                                            class="inline-flex items-center px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors duration-300">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            Update Resume
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Application Form -->
                <div class="animate-card-in" style="animation-delay: 300ms;">
                    <form id="application-form" method="POST" action="{{ route('careers.submit', $career->id) }}" class="space-y-6">
                        @csrf

                        <div class="text-center">
                            <button type="submit" id="submit-btn"
                                class="inline-flex items-center px-12 py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold text-lg rounded-xl hover:from-green-700 hover:to-emerald-700 transform hover:scale-105 transition-all duration-300 shadow-xl hover:shadow-2xl">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                Submit Application
                            </button>
                        </div>
                    </form>
                </div>
                @else
                <!-- First Time Upload -->
                <div class="animate-card-in">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        Upload Your Resume
                    </h3>

                    <form method="POST" action="{{ route('resume.upload') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- File Upload Section -->
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-12 text-center hover:border-indigo-400 transition-colors duration-300">
                            <div class="mb-6">
                                <svg class="w-16 h-16 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                            <label for="resume-first" class="cursor-pointer">
                                <span class="text-xl font-medium text-gray-700 mb-3 block">Upload Your Resume</span>
                                <span class="text-gray-500 mb-6 block">Drag and drop your resume here, or click to browse<br>Supported formats: PDF, DOC, DOCX (Max 5MB)</span>
                                <input type="file" id="resume-first" name="resume" class="hidden" accept=".pdf,.doc,.docx" required>
                                <div class="inline-flex items-center px-8 py-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    Choose File
                                </div>
                            </label>
                            @error('resume')
                            <p class="text-red-500 text-sm mt-4 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between pt-6">
                            <a href="{{ route('careers.show', $career->id) }}"
                                class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Back to Job
                            </a>

                            <button type="submit"
                                class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-lg hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Upload Resume
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>



<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scaleX(0);
        }

        to {
            opacity: 1;
            transform: scaleX(1);
        }
    }

    @keyframes cardIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes containerIn {
        from {
            opacity: 0;
            transform: translateY(40px) scale(0.95);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.8s ease-out;
    }

    .animate-slide-down {
        animation: slideDown 0.8s ease-out;
    }

    .animate-slide-up {
        animation: slideUp 0.8s ease-out 0.2s both;
    }

    .animate-slide-in {
        animation: slideIn 0.8s ease-out 0.4s both;
    }

    .animate-scale-in {
        animation: scaleIn 0.6s ease-out 0.4s both;
    }

    .animate-card-in {
        animation: cardIn 0.7s ease-out both;
    }

    .animate-container-in {
        animation: containerIn 0.8s ease-out 0.6s both;
    }
</style>


<script>
    $(document).ready(function() {
        // CSRF Token setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Application form submission
        $('#application-form').on('submit', function(e) {
            e.preventDefault();

            const form = $(this);
            const submitBtn = $('#submit-btn');

            // Add loading state
            submitBtn.prop('disabled', true).html(`
            <svg class="w-6 h-6 mr-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Submitting...
        `);

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.success) {
                        showNotification(response.message, 'success');

                        // Redirect after 2 seconds
                        setTimeout(() => {
                            window.location.href = '{{ route("my.applications") }}';
                        }, 2000);
                    } else {
                        showNotification(response.message, 'error');
                        resetSubmitButton();
                    }
                },
                error: function(xhr) {
                    let message = 'Something went wrong. Please try again.';

                    if (xhr.status === 400 && xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    showNotification(message, 'error');
                    resetSubmitButton();
                }
            });
        });

        function resetSubmitButton() {
            $('#submit-btn').prop('disabled', false).html(`
            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
            Submit Application
        `);
        }

        // Notification function
        function showNotification(message, type = 'info') {
            const colors = {
                success: 'bg-green-100 text-green-700 border-green-200',
                error: 'bg-red-100 text-red-700 border-red-200',
                info: 'bg-blue-100 text-blue-700 border-blue-200'
            };

            const notification = $(`
            <div class="fixed top-4 right-4 z-50 p-4 rounded-lg border shadow-lg ${colors[type]} notification-toast max-w-md">
                ${message}
            </div>
        `);

            $('body').append(notification);

            setTimeout(() => {
                notification.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 4000);
        }
    });

    // File input change handlers
    document.addEventListener('DOMContentLoaded', function() {
        // First time upload
        const resumeFirstInput = document.getElementById('resume-first');
        if (resumeFirstInput) {
            resumeFirstInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const label = e.target.closest('label').querySelector('span');
                    if (label) {
                        label.textContent = `Selected: ${file.name}`;
                    }
                }
            });
        }

        // Update resume
        const resumeUpdateInput = document.getElementById('resume-update');
        if (resumeUpdateInput) {
            resumeUpdateInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const label = e.target.closest('label').querySelector('span');
                    if (label) {
                        label.textContent = `Selected: ${file.name}`;
                    }
                }
            });
        }
    });
</script>
@endsection