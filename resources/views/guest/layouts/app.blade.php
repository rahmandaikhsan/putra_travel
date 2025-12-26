<!doctype html>
<html lang="en" class="scroll-smooth">
@include('guest.layouts.head')
@stack('styles')

<body>
    @include('guest.partials.nav')

    @yield('content')

    @include('guest.partials.footer')

    <!-- ====== Back To Top Start -->
    <a href="javascript:void(0)"
        class="fixed left-auto items-center justify-center hidden w-10 h-10 text-white transition duration-300 ease-in-out rounded-md shadow-md back-to-top bottom-8 right-8 z-999 bg-primary hover:bg-dark">
        <span class="mt-[6px] h-3 w-3 rotate-45 border-l border-t border-white"></span>
    </a>
    <!-- ====== Back To Top End -->

    <!-- ====== All Scripts -->

    @stack('scripts')
    @include('guest.layouts.script')
</body>

</html>
