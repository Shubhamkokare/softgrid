<aside class="hidden sm:block w-80 bg-white fixed left-0 top-20 bottom-0 overflow-y-auto border-r border-gray-200 shadow-md z-40 rounded-t-2xl rounded-b-2xl">

  <div class="p-6 space-y-8">

    <!-- Jobs Count Box -->
    <div class="p-5 rounded-xl bg-gradient-to-br from-indigo-100 to-purple-100 border border-indigo-200 shadow-sm">
      <div class="flex items-center justify-between mb-3">
        <div>
          <div class="text-3xl font-extrabold text-indigo-700">{{ isset($careers) ? $careers->total() : 0 }}
</div>
          <div class="text-xs text-gray-600">Jobs matched</div>
        </div>
        <div class="w-10 h-10 bg-indigo-200/60 rounded-lg flex items-center justify-center shadow-inner">
          <i class="fas fa-chart-line text-indigo-600 text-base"></i>
        </div>
      </div>
      <a href="{{ route('careers.index') }}" class="text-indigo-600 text-xs font-medium hover:underline flex items-center mt-2">
        <i class="fas fa-times mr-1 text-sm"></i>
        Clear all filters
      </a>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('jobfilter.index') }}" class="space-y-8">

      <!-- Search -->
      <div class="relative">
        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="What do you want to do?"
          class="w-full pl-10 pr-4 py-2 text-sm bg-gray-50 border border-gray-300 rounded-full focus:ring-indigo-500 focus:border-indigo-500 transition placeholder-gray-400">
      </div>

      <!-- Filter Groups -->
      @php
        $filters = [
          ['label' => 'Location', 'icon' => 'fa-map-marker-alt', 'data' => $locations ?? [], 'type' => 'checkbox', 'name' => 'locations[]'],
          ['label' => 'Experience Level', 'icon' => 'fa-briefcase', 'data' => $experienceLevels ?? [], 'type' => 'radio', 'name' => 'experience'],
          ['label' => 'Skills', 'icon' => 'fa-code', 'data' => $skills ?? [], 'type' => 'checkbox', 'name' => 'skills[]'],
          ['label' => 'Job Type', 'icon' => 'fa-clock', 'data' => $jobTypes ?? [], 'type' => 'checkbox', 'name' => 'job_types[]'],
        ];
      @endphp

      @foreach($filters as $filter)
        @if(count($filter['data']))
        <div class="space-y-3 border-t pt-4 border-gray-200">
          <h3 class="text-sm font-semibold text-gray-700 flex items-center space-x-2">
            <i class="fas {{ $filter['icon'] }} text-indigo-600 text-sm"></i>
            <span>{{ $filter['label'] }}</span>
          </h3>
          <div class="space-y-2">
            @foreach($filter['data'] as $value)
              <label class="flex items-center space-x-3 text-sm text-gray-700 cursor-pointer hover:text-indigo-700 transition">
                <input
                  type="{{ $filter['type'] }}"
                  name="{{ $filter['name'] }}"
                  value="{{ $value }}"
                  {{ $filter['type'] === 'checkbox' && in_array($value, request(str_replace('[]', '', $filter['name']), [])) ? 'checked' : '' }}
                  {{ $filter['type'] === 'radio' && request($filter['name']) === $value ? 'checked' : '' }}
                  class="text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                >
                <span>{{ $value }}</span>
              </label>
            @endforeach
          </div>
        </div>
        @endif
      @endforeach

      <!-- Submit Button -->
      <div class="pt-2">
        <button type="submit"
          class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-full text-sm font-semibold transition duration-300 shadow hover:shadow-md flex items-center justify-center space-x-2">
          <i class="fas fa-filter text-sm"></i>
          <span>Apply Filters</span>
        </button>
      </div>
    </form>
  </div>
</aside>
 