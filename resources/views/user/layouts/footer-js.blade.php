

<script src="{{ url('backend/js/jquery-3.7.1.min.js') }}"></script>
<script>
  // Add interactivity
  document.addEventListener('DOMContentLoaded', function() {
    // Filter toggle functionality
    const filterToggles = document.querySelectorAll('.filter-toggle');
    filterToggles.forEach(toggle => {
      toggle.addEventListener('click', function() {
        const filterSection = this.closest('.filter-section');
        const content = filterSection.querySelector('.filter-content');
        const chevron = this.querySelector('.fa-chevron-down, .fa-chevron-up');

        if (content.classList.contains('hidden')) {
          content.classList.remove('hidden');
          filterSection.classList.add('expanded');
          chevron.classList.remove('fa-chevron-down');
          chevron.classList.add('fa-chevron-up');
        } else {
          content.classList.add('hidden');
          filterSection.classList.remove('expanded');
          chevron.classList.remove('fa-chevron-up');
          chevron.classList.add('fa-chevron-down');
        }
      });
    });
    // Quick filter toggle
    const quickFilters = document.querySelectorAll('aside .flex.flex-wrap button');
    quickFilters.forEach(button => {
      button.addEventListener('click', function() {
        if (this.classList.contains('bg-primary')) {
          this.classList.remove('bg-primary', 'text-white');
          this.classList.add('bg-gray-100', 'text-gray-700');
        } else {
          this.classList.remove('bg-gray-100', 'text-gray-700');
          this.classList.add('bg-primary', 'text-white');
        }
      });
    });
  });
</script>