  <!-- Bootstrap core JavaScript-->
  <script src="{{ url('sbadmin/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ url('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

  <!-- Core plugin JavaScript-->
  <script src="{{ url('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

  <!-- Custom scripts for all pages-->
  <script src="{{ url('sbadmin/js/sb-admin-2.min.js') }}"></script>

  <!-- Page level plugins -->
  <script src="{{ url('sbadmin/vendor/chart.js/Chart.min.js') }}"></script>

  <!-- Page level custom scripts -->
  <!-- Skrip chart hanya dimuat di halaman yang memang punya canvas-nya,
       agar tidak memunculkan error di halaman lain. -->
  @if (View::hasSection('chart-area') || View::hasSection('chart-pie'))
      <script src="{{ url('sbadmin/js/demo/chart-area-demo.js') }}"></script>
      <script src="{{ url('sbadmin/js/demo/chart-pie-demo.js') }}"></script>
  @endif

  <!-- Page level plugins -->
  <script src="{{ asset('sbadmin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('sbadmin/js/demo/datatables-demo.js') }}"></script>
