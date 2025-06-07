<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabelLogout">Ohh No!</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body">
      <p>Are you sure you want to logout?</p>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancel</button>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Logout</button>
      </form>
    </div>
  </div>
</div>
</div>
</div>
</div>     
</div>
</div>
<!-- Scroll to top -->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>
  <script src="{{ asset('assets') }}/vendor/sweetalert2/sweetalert2@11.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/jquery/jquery.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/js/ruang-admin.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/chart.js/Chart.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/js/demo/chart-area-demo.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/jquery-easing/jquery.easing.min.js"></script>
  <!-- Page level plugins -->
  <script src="{{ asset('assets/template-admin') }}/vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/datatables/dataTables.bootstrap4.min.js"></script>
  <!-- Select2 -->
  <script src="{{ asset('assets/template-admin') }}/vendor/select2/dist/js/select2.min.js"></script>

  <script>
    $(document).ready(function () {
      $('#dataTable').DataTable(); // ID From dataTable 
      $('#dataTableHover').DataTable(); // ID From dataTable with Hover

      $('.select2-single').select2();

      // Select2 Single  with Placeholder
      $('.select2-single-placeholder').select2({
        placeholder: "Select a Province",
        allowClear: true
      });      

      // Select2 Multiple
      $('.select2-multiple').select2();
    });

    document.addEventListener("DOMContentLoaded", function() {
    Sweetalert2
      Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
              toast.addEventListener('mouseenter', Swal.stopTimer)
              toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
      })

      @if (session('success'))
          Toast.fire({
            icon: 'success',
            title: '{{ session('success') }}'
        })
      @endif

      @if (session('error'))
            Toast.fire({
              icon: 'error',
              title: '{{ session('error') }}'
          })
      @endif

    });
  </script>
  
</body>
</html>