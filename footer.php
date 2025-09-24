<footer class="fixed-bottom bg-white py-3 px-md-5 border">
  <span>&copy; 2025 <a href="#">Ta SAKSANA</a>. All rights reserved.</span>
  <div class="float-right d-none d-sm-inline-block">
    <span class="text-danger">Version 1.0.0</span>
  </div>
</footer>

<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>

<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<script>
  $(function() {
    $("#example1").DataTable({
      "responsive": true,
      "lengthChange": false,
      "autoWidth": false,
      "order": [
        [0, "desc"]
      ],
      "buttons": ["excel"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "order": [
        [0, "desc"]
      ],
    });
  });
</script>