@extends('user.layouts.app')
@section('post_css')
<style>
  @keyframes fade-in {
    from {
      opacity: 0;
      transform: translateY(20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes fade-in-up {
    from {
      opacity: 0;
      transform: translateY(40px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .animate-fade-in {
    animation: fade-in 0.6s ease-out forwards;
  }

  .animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
  }

  /* Notification styles */
  .notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 500;
    transform: translateX(100%);
    transition: transform 0.3s ease-in-out;
  }

  .notification.show {
    transform: translateX(0);
  }

  .notification.success {
    background-color: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
  }

  .notification.error {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
  }

  .notification.info {
    background-color: #dbeafe;
    color: #1e40af;
    border: 1px solid #93c5fd;
  }
</style>
@endsection
@section('content')
<main class="min-h-screen bg-gradient-to-b from-indigo-50 to-white pt-32 pb-20 md:pl-72 px-4">

  {{-- Hero Section --}}
  <section class="text-center max-w-4xl mx-auto mb-12">
    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 animate-fade-in-up">
      Find Your <span class="text-indigo-600">Dream Jobs</span>
    </h1>
    <p class="text-gray-600 text-lg md:text-xl animate-fade-in">
      Explore curated opportunities and apply directly to the ones that match your passion and skills.
    </p>
  </section>

  {{-- Job Listings --}}
  <div class="max-w-4xl mx-auto space-y-8">
    @if($jobs->count() > 0)
    @foreach($jobs as $index => $job)
    <div class="group bg-white border border-gray-200 mb-7 rounded-2xl p-6 shadow-md hover:shadow-xl transform transition-all duration-300 hover:-translate-y-1 animate-fade-in-up">

      <div class="flex justify-between items-start">
        <div class="flex-1">
          <h3 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition">{{ $job->title }}</h3>
          <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-4">
            <span class="font-medium text-gray-700 flex items-center gap-2">
              <i class="fas fa-building text-indigo-500"></i> {{ $job->company }}
            </span>
            <span class="flex items-center gap-2">
              <i class="fas fa-map-marker-alt text-indigo-500"></i> {{ $job->location }}
            </span>
            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $job->type }}</span>
          </div>

          <h4 class="font-semibold text-gray-800 mb-2 text-sm">Minimum Qualifications</h4>
          <ul class="list-disc list-inside text-gray-700 text-sm space-y-1">
            @php
            $cleanQualification = trim($job->qualifications);
            $maxLength = 50;
            @endphp
            <div>
              <span class="qualification-preview">
                {!! \Illuminate\Support\Str::limit($cleanQualification, $maxLength) !!}
              </span>

              <span class="qualification-full hidden">
                {!! $cleanQualification !!}
              </span>

              @if(strlen($cleanQualification) > $maxLength)
              <a href="javascript:void(0);" class="show-more-link text-blue-500">Show more</a>
              <a href="javascript:void(0);" class="show-less-link text-blue-500 hidden">Show less</a>
              @endif
            </div>
          </ul>
        </div>

        {{-- Right Side Buttons --}}
        <div class="flex flex-col items-end space-y-3 ml-4">
          {{-- Share --}}
          <div x-data="{ open: false, copied: false }" class="relative">
            <button @click="open = !open" class="text-gray-500 hover:text-indigo-600 p-2 rounded-full hover:bg-gray-100">
              <i class="fas fa-share-alt"></i>
            </button>
            <div x-show="open" @click.outside="open = false"
              class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow z-10">
              <button
                @click="navigator.clipboard.writeText('{{ route('careers.show', $job->id) }}'); copied = true; setTimeout(() => copied = false, 1500); open = false"
                class="block w-full px-4 py-2 text-sm text-left hover:bg-indigo-50 text-gray-700">
                Copy Link
              </button>
            </div>
            <div x-show="copied"
              class="absolute -bottom-8 right-0 bg-green-100 text-green-700 px-2 py-1 rounded text-xs shadow">
              Link copied!
            </div>
          </div>

          {{-- Save --}}
          @auth
          @php
          $isSaved = auth()->user()->savedJobs->contains($job->id);
          @endphp
          <button
            title="{{ $isSaved ? 'Remove from saved' : 'Save this job' }}"
            class="save-job-btn text-gray-500 hover:text-purple-600 p-2 rounded-full hover:bg-gray-100 transition-all duration-200"
            data-job-id="{{ $job->id }}"
            data-saved="{{ $isSaved ? 'true' : 'false' }}">
            <i class="fa-bookmark {{ $isSaved ? 'fas text-purple-600' : 'far text-gray-500' }}"></i>
          </button>
          @else
          <a href="{{ route('login') }}"
            title="Login to save jobs"
            class="text-gray-400 hover:text-indigo-600 p-2 rounded-full hover:bg-gray-100 transition-all duration-200">
            <i class="far fa-bookmark"></i>
          </a>
          @endauth
        </div>
      </div>

      {{-- Footer Actions --}}
      <div class="flex justify-between items-center border-t pt-4 mt-4">
        <span class="text-xs text-gray-500">
            Posted
            @if($job->created_at)
                {{ $job->created_at->diffForHumans() }}
            @else
                N/A
            @endif
        </span>

        <div class="flex gap-4">
          <a href="{{ route('careers.show', $job->id) }}"
            class="text-indigo-600 hover:text-purple-600 text-sm font-medium flex items-center gap-1">
            <i class="fas fa-info-circle"></i> View Job
          </a>
          <a href="{{ route('careers.apply', $job->id) }}"
            class="bg-indigo-600 text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-indigo-700 transition-all">
            Apply Now
          </a>
        </div>
      </div>
    </div>
    @endforeach

    {{-- Pagination --}}
    <div class="mt-12 flex justify-center animate-fade-in">
      <div class="bg-white border rounded-lg px-4 py-2 shadow">
        {{ $jobs->links('pagination::tailwind') }}
      </div>
    </div>

    @else
    {{-- No Jobs UI --}}
    <div class="text-center py-16 animate-fade-in">
      <div
        class="w-20 h-20 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-briefcase text-white text-xl"></i>
      </div>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">No Jobs Available</h3>
      <p class="text-sm text-gray-500">Check back later for new opportunities!</p>
    </div>
    @endif
  </div>
</main>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
  $(document).ready(function() {

    $('.show-more-link').click(function() {
      $(this).siblings('.qualification-preview').hide();
      $(this).siblings('.qualification-full').show();
      $(this).hide();
      $(this).siblings('.show-less-link').show();
    });

    $('.show-less-link').click(function() {
      $(this).siblings('.qualification-full').hide();
      $(this).siblings('.qualification-preview').show();
      $(this).hide();
      $(this).siblings('.show-more-link').show();
    });
    // Setup CSRF token for all AJAX requests
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    // Handle save job button clicks
    $('.save-job-btn').on('click', function(e) {
      e.preventDefault();

      const button = $(this);
      const icon = button.find('i');
      const jobId = button.data('job-id');
      const currentlySaved = button.data('saved') === 'true';

      // Disable button during request
      button.prop('disabled', true).addClass('opacity-50');

      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });
      $.ajax({
        url: '{{ route("jobs.toggle-save") }}',
        type: 'POST',
        data: {
          job_id: jobId
        },
        success: function(response) {
          button.prop('disabled', false).removeClass('opacity-50');

          if (response.success) {
            if (response.saved) {
              // Job was saved
              icon.removeClass('far text-gray-500').addClass('fas text-purple-600');
              button.attr('title', 'Remove from saved').data('saved', 'true');
              showNotification(response.message, 'success');
            } else {
              // Job was removed from saved
              icon.removeClass('fas text-purple-600').addClass('far text-gray-500');
              button.attr('title', 'Save this job').data('saved', 'false');
              showNotification(response.message, 'info');
            }
          } else {
            showNotification(response.message || 'An error occurred', 'error');
          }
        },
        error: function(xhr, status, error) {
          button.prop('disabled', false).removeClass('opacity-50');

          if (xhr.status === 401) {
            showNotification('Please login to save jobs', 'error');
            setTimeout(function() {
              window.location.href = '{{ route("login") }}';
            }, 2000);
          } else if (xhr.status === 422) {
            const response = xhr.responseJSON;
            showNotification(response.message || 'Invalid request', 'error');
          } else {
            showNotification('Error saving job. Please try again.', 'error');
          }

          console.error('AJAX Error:', error);
        }
      });
    });

    // Notification function
    function showNotification(message, type = 'info') {
      // Remove any existing notifications
      $('.notification').remove();

      const notification = $(`
            <div class="notification ${type}">
                <div class="flex items-center">
                    <span class="mr-2">
                        ${type === 'success' ? '✓' : type === 'error' ? '✗' : 'ℹ'}
                    </span>
                    <span>${message}</span>
                </div>
            </div>
        `);

      $('body').append(notification);

      // Show notification
      setTimeout(function() {
        notification.addClass('show');
      }, 100);

      // Hide and remove notification
      setTimeout(function() {
        notification.removeClass('show');
        setTimeout(function() {
          notification.remove();
        }, 300);
      }, 3000);
    }
  });
</script>
@endsection 