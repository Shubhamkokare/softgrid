@extends('user.layouts.app')

@section('content')
<main class="min-h-screen bg-white flex items-center" style="padding: 80px 0;">
  <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 bg-white">
    
    {{-- Company Header --}}
    <div class="border-b border-gray-200 pb-8 mb-8">
      <div class="flex items-start gap-6">
        <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center flex-shrink-0">
          <span class="text-white text-xl font-semibold">{{ strtoupper(substr($career->company, 0, 1)) }}</span>
        </div>
        <div class="flex-1">
          <h1 class="text-2xl font-semibold text-gray-900 mb-1">{{ $career->title ?? 'Job Title' }}</h1>
          <h2 class="text-lg text-gray-700 mb-2">{{ $career->company }}</h2>
          <div class="flex items-center text-gray-600 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>{{ $career->location }}</span>
          </div>
          <div class="flex items-center gap-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
              {{ ucfirst($career->type) }}
            </span>
            <span class="text-sm text-gray-500">Posted {{ $career->created_at->diffForHumans() }}</span>
          </div>
        </div>
        
        {{-- Action Buttons --}}
        <div class="flex items-center gap-3">
          @auth
          @php
          $isSaved = auth()->user()->savedJobs->contains($career->id);
          @endphp
          <button id="save-job-btn" data-career-id="{{ $career->id }}"
            class="save-job-btn p-2 rounded-lg hover:bg-gray-100 transition"
            title="{{ $isSaved ? 'Remove from saved' : 'Save this job' }}">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="w-5 h-5 {{ $isSaved ? 'text-blue-600' : 'text-gray-400' }}"
              fill="{{ $isSaved ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
          </button>
          @endauth

          <div x-data="{ open: false, copied: false }" class="relative">
            <button @click="open = !open" class="p-2 rounded-lg hover:bg-gray-100 transition">
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
              </svg>
            </button>
            
            <div x-show="open" @click.outside="open = false" x-transition
              class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
              <button @click="
        navigator.clipboard.writeText('{{ url()->current() }}');
        copied = true;
        setTimeout(() => copied = false, 2000);
        open = false;"
                class="block w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-50 transition">
                Copy link
              </button>
            </div>

            <div x-show="copied" x-transition
              class="absolute -bottom-8 right-0 bg-gray-900 text-white px-3 py-1 rounded text-xs">
              Copied!
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Apply Button --}}
    <div class="mb-8">
      <a href="{{ route('careers.apply', $career->id) }}"
        class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
        Apply now
      </a>
    </div>

    {{-- Minimum Qualifications - Clean HTML stripped version --}}
    @if($career->qualifications)
    <div class="mb-8">
      <h3 class="text-base font-medium text-gray-900 mb-3">Minimum Qualifications:</h3>
      <div class="text-gray-700 space-y-1">
        @php
          // Clean HTML and extract list items
          $cleanQualifications = strip_tags($career->qualifications);
          $cleanQualifications = str_replace(['&nbsp;', '&amp;'], [' ', '&'], $cleanQualifications);
          $cleanQualifications = preg_replace('/\s+/', ' ', $cleanQualifications);
          
          // Split by common separators and clean
          $qualifications = preg_split('/[.]\s*(?=[A-Z]|$)/', $cleanQualifications);
          $qualifications = array_filter(array_map('trim', $qualifications));
        @endphp
        
        @foreach($qualifications as $qualification)
          @if(!empty($qualification) && strlen($qualification) > 3)
          <div class="text-sm leading-relaxed">{{ $qualification }}@if(!str_ends_with($qualification, '.'))@endif</div>
          @endif
        @endforeach
      </div>
    </div>
    @endif

    {{-- Job Description - Clean version --}}
    @if($career->description)
    <div class="mb-8">
      <h3 class="text-base font-medium text-gray-900 mb-3">Job Description:</h3>
      <div class="text-gray-700 text-sm leading-relaxed">
        @php
          $cleanDescription = strip_tags($career->description);
          $cleanDescription = str_replace(['&nbsp;', '&amp;'], [' ', '&'], $cleanDescription);
          $cleanDescription = preg_replace('/\s+/', ' ', $cleanDescription);
          $cleanDescription = trim($cleanDescription);
        @endphp
        {{ $cleanDescription }}
      </div>
    </div>
    @endif

    {{-- Responsibilities - Clean version --}}
    @if($career->responsibilities)
    <div class="mb-8">
      <h3 class="text-base font-medium text-gray-900 mb-3">Key Responsibilities:</h3>
      <div class="text-gray-700 space-y-1">
        @php
          // Clean HTML and extract responsibilities
          $cleanResponsibilities = strip_tags($career->responsibilities);
          $cleanResponsibilities = str_replace(['&nbsp;', '&amp;'], [' ', '&'], $cleanResponsibilities);
          $cleanResponsibilities = preg_replace('/\s+/', ' ', $cleanResponsibilities);
          
          // Split by common separators
          $responsibilities = preg_split('/[.]\s*(?=[A-Z]|$)/', $cleanResponsibilities);
          $responsibilities = array_filter(array_map('trim', $responsibilities));
        @endphp
        
        @foreach($responsibilities as $responsibility)
          @if(!empty($responsibility) && strlen($responsibility) > 3)
          <div class="text-sm leading-relaxed">{{ $responsibility }}@if(!str_ends_with($responsibility, '.'))@endif</div>
          @endif
        @endforeach
      </div>
    </div>
    @endif

    {{-- Company Info --}}
    <div class="border-t border-gray-200 pt-8">
      <h3 class="text-base font-medium text-gray-900 mb-4">About {{ $career->company }}</h3>
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center flex-shrink-0">
          <span class="text-white text-sm font-semibold">{{ strtoupper(substr($career->company, 0, 1)) }}</span>
        </div>
        <div>
          <h4 class="font-medium text-gray-900 text-sm">{{ $career->company }}</h4>
          <p class="text-gray-600 text-sm">{{ $career->location }}</p>
        </div>
      </div>
    </div>

    {{-- Bottom Apply Button --}}
    <div class="border-t border-gray-200 pt-8 mt-8">
      <div class="flex items-center justify-between">
        <div class="text-sm text-gray-500">
          Posted {{ $career->created_at->diffForHumans() }}
        </div>
        <a href="{{ route('careers.apply', $career->id) }}"
          class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
          Apply now
        </a>
      </div>
    </div>

  </div>
</main>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(() => {
    // Setup CSRF token for all AJAX requests
    $.ajaxSetup({
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
      },
    })

    // Handle save job button clicks
    $(document).on("click", ".save-job-btn", function(e) {
      e.preventDefault()

      const button = $(this)
      const icon = button.find("svg")
      const careerId = button.data("career-id")

      // Disable button during request
      button.addClass("opacity-50 pointer-events-none")

      $.ajax({
        url: "{{ route('jobs.toggle-save') }}",
        type: "POST",
        data: {
          career_id: careerId,
          _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: (response) => {
          button.removeClass("opacity-50 pointer-events-none")

          if (response.success) {
            if (response.saved) {
              // Job was saved
              icon.removeClass("text-gray-400").addClass("text-purple-600").attr("fill", "currentColor")
              button.attr("title", "Remove from saved")
              showNotification(response.message, "success")
            } else {
              // Job was removed from saved
              icon.removeClass("text-purple-600").addClass("text-gray-400").attr("fill", "none")
              button.attr("title", "Save this job")
              showNotification(response.message, "info")
            }
          } else {
            showNotification(response.message || "An error occurred", "error")
          }
        },
        error: (xhr, status, error) => {
          button.removeClass("opacity-50 pointer-events-none")

          if (xhr.status === 401) {
            // User not authenticated
            showNotification("Please login to save jobs", "error")
            setTimeout(() => {
              window.location.href = "/login"
            }, 2000)
          } else if (xhr.status === 422) {
            // Validation error
            const response = xhr.responseJSON
            showNotification(response.message || "Invalid request", "error")
          } else {
            // Other errors
            showNotification("Error saving job. Please try again.", "error")
          }

          console.error("AJAX Error:", error)
        },
      })
    })

    // Notification function
    function showNotification(message, type = "info") {
      const colors = {
        success: "bg-green-100 text-green-700 border-green-300",
        error: "bg-red-100 text-red-700 border-red-300",
        info: "bg-blue-100 text-blue-700 border-blue-300",
      }

      const icons = {
        success: "✓",
        error: "✗",
        info: "ℹ",
      }

      const toast = $(`
        <div class="fixed top-4 right-4 z-50 px-4 py-3 rounded-lg border shadow-lg ${colors[type]} transform transition-all duration-300 translate-x-full">
            <div class="flex items-center">
                <span class="mr-2 font-bold">${icons[type]}</span>
                <span>${message}</span>
            </div>
        </div>
    `)

      $("body").append(toast)

      // Animate in
      setTimeout(() => {
        toast.removeClass("translate-x-full")
      }, 100)

      // Animate out and remove
      setTimeout(() => {
        toast.addClass("translate-x-full")
        setTimeout(() => toast.remove(), 300)
      }, 3000)
    }
  })
</script>
@endpush