@include("user.layouts.header")
@include("user.layouts.navbar")

@if (
!Request::is('saved-jobs') &&
!Request::is('my-applications') &&
!Request::is('apply*') &&
!Request::is('*/apply') &&
!Request::is('career/apply*') &&
!Request::is('careers/*/apply')&&
 !Request::is('careers/*') 
)
@include('user.layouts.sidebar')
@endif

@yield('content')

@if (Request::is('saved-jobs') || Request::is('my-applications') || Request::is('apply*') || Request::is('*/apply') || Request::is('career/apply*') || Request::is('careers/*/apply'))
@include("user.layouts.footer")
@endif
@include("user.layouts.footer-js")
@yield('scripts')

@stack('modals')

@livewireScripts
</body>

</html>