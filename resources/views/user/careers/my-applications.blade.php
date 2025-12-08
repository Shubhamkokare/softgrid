@extends('user.layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12" style="padding-top: 8rem;">
    <div class="max-w-4xl mx-auto px-4">

        <div class="text-center mb-12 animate-fade-in">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 animate-slide-down">
                My Applications
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto animate-slide-up">
                Track your job applications and their current status
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-purple-600 mx-auto mt-6 rounded-full animate-scale-in"></div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 animate-container-in">
            @if($applications->isEmpty())
            <div class="text-center py-16 animate-fade-in">
                <div class="mb-8">
                    <svg class="w-32 h-32 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">No Applications Yet</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-8 leading-relaxed">
                    You haven't applied to any jobs yet. Start exploring opportunities and submit your first application!
                </p>
                <a href="{{ route('careers.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Browse Jobs
                </a>
            </div>
            @else
            <div class="flex items-center justify-between mb-8 animate-slide-in">
                <div class="flex items-center">
                    <div class="bg-indigo-100 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Your Applications</h2>
                        <p class="text-gray-500">{{ $applications->total() }} application{{ $applications->total() > 1 ? 's' : '' }} submitted</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                @foreach($applications as $index => $application)
                <div class="animate-card-in {{ $index * 100 }}ms;">
                    <div class="group bg-gradient-to-r from-white to-gray-50 border border-gray-200 rounded-xl p-6 hover:shadow-lg hover:border-indigo-200 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors duration-300">
                                    {{ $application->job->title ?? 'Job Title not found' }}
                                </h3>

                                <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-4">
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                        </svg>
                                        Applied on {{ $application->created_at->format('d M Y') }}
                                    </div>

                                    @if($application->job && $application->job->location)
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                        </svg>
                                        {{ $application->job->location }}
                                    </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-3">
                                    <!-- <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                        <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2 animate-pulse"></div>
                                        Under Review
                                    </span> -->
                                    <span class="text-sm text-gray-500">
                                        {{ $application->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>

                            <div class="ml-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                @if($application->job)
                                <a href="{{ route('careers.show', $application->job->id) }}"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition-colors duration-300">
                                    <span class="mr-2">View Job</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-300"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                {{ $applications->links() }}
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200 text-center animate-fade-in-up">
                <a href="{{ route('careers.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-lg hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Apply to More Jobs
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes slideIn { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
    @keyframes scaleIn { from { opacity: 0; transform: scaleX(0); } to { opacity: 1; transform: scaleX(1); } }
    @keyframes cardIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes containerIn { from { opacity: 0; transform: translateY(40px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .animate-fade-in { animation: fadeIn 0.8s ease-out; }
    .animate-slide-down { animation: slideDown 0.8s ease-out; }
    .animate-slide-up { animation: slideUp 0.8s ease-out 0.2s both; }
    .animate-slide-in { animation: slideIn 0.8s ease-out 0.4s both; }
    .animate-scale-in { animation: scaleIn 0.6s ease-out 0.4s both; }
    .animate-card-in { animation: cardIn 0.7s ease-out both; }
    .animate-container-in { animation: containerIn 0.8s ease-out 0.6s both; }
    .animate-fade-in-up { animation: fadeInUp 0.8s ease-out 1s both; }
</style>
@endsection
