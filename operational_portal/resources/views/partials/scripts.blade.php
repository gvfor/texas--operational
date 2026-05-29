<!-- Required vendors -->
<script src="{{ asset('admin/vendor/global/global.min.js') }}"></script>
<script src="{{ asset('admin/vendor/bootstrap-select/js/bootstrap-select.min.js') }}"></script>

<!-- Counter -->
<script src="{{ asset('admin/vendor/counter/counter.min.js') }}"></script>
<script src="{{ asset('admin/vendor/counter/waypoint.min.js') }}"></script>

<!-- Charts -->
<script src="{{ asset('admin/vendor/apexchart/apexchart.js') }}"></script>
<script src="{{ asset('admin/vendor/chart-js/chart.bundle.min.js') }}"></script>
<script src="{{ asset('admin/vendor/peity/jquery.peity.min.js') }}"></script>

<!-- Dashboard -->
<script src="{{ asset('admin/js/dashboard/dashboard-1.js') }}"></script>

<!-- Owl Carousel -->
<script src="{{ asset('admin/vendor/owl-carousel/owl.carousel.js') }}"></script>

<!-- Core Scripts -->
<script src="{{ asset('admin/js/custom.min.js') }}"></script>
<script src="{{ asset('admin/js/dlabnav-init.js') }}"></script>
<script src="{{ asset('admin/js/demo.js') }}"></script>
<script src="{{ asset('admin/js/styleSwitcher.js') }}"></script>

@stack('page-scripts')

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Global SweetAlert2 Toast Mixin
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Handle Laravel Flash Messages
        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif

        @if(session('warning'))
            Toast.fire({
                icon: 'warning',
                title: "{{ session('warning') }}"
            });
        @endif

        @if(session('info'))
            Toast.fire({
                icon: 'info',
                title: "{{ session('info') }}"
            });
        @endif
        
        // Handle Validation Errors (Optional: Aggregate them or show generic error)
        @if ($errors->any())
            Toast.fire({
                icon: 'error',
                title: "Please check the form for errors."
            });
        @endif
    });
</script>