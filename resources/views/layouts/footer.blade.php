<script src="{{ asset('backend/dark/js/jquery.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/popper.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/moment.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/simplebar.min.js') }}"></script>
<script src='{{ asset('backend/dark/js/daterangepicker.js') }}'></script>
<script src='{{ asset('backend/dark/js/jquery.stickOnScroll.js') }}'></script>
<script src="{{ asset('backend/dark/js/tinycolor-min.js') }}"></script>
<script src="{{ asset('backend/dark/js/config.js') }}"></script>
<script src="{{ asset('backend/dark/js/apps.js') }}"></script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-56159088-1"></script>
<script src="{{ asset('backend/dark/js/d3.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/topojson.min.js') }}"></script>
<script src="{{ asset('bakend/dark/js/datamaps.all.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/datamaps-zoomto.js') }}"></script>
<script src="{{ asset('backend/dark/js/datamaps.custom.js') }}"></script>
<script src="{{ asset('backend/dark/js/Chart.min.js') }}"></script>
<script>
    /* defind global options */
    Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
    Chart.defaults.global.defaultFontColor = colors.mutedColor;
</script>
<script src="{{ asset('backend/dark/js/gauge.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('backend/dark/js/apexcharts.min.js') }}"></script>
<script src="{{ asset('backend/dark/atamaps-zoomto.js') }}"></script>
<script src="{{ asset('backend/dark/js/apexcharts.custom.js') }}"></script>
<script src='{{ asset('backend/dark/js/jquery.dataTables.min.js') }}'></script>
<script src='{{ asset('backend/dark/js/dataTables.bootstrap4.min.js') }}'></script>
<script src="{{ asset('backend/dark/main.js') }}"></script>
<script>
    $('#dataTable-1').DataTable({
        autoWidth: true,
        "lengthMenu": [
            [16, 32, 64, -1],
            [16, 32, 64, "All"]
        ]
    });
</script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'UA-56159088-1');
</script>
<script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

@if (session('success'))
    <script>
        Swal.fire({
            title: "Good job!",
            text: "{{ session('success') }}",
            icon: "success"
        });
    </script>
@endif

@if (session('gagal'))
    <script>
        Swal.fire({
            title: "Gagal!",
            text: "{{ session('gagal') }}",
            icon: "error"
        });
    </script>
@endif
