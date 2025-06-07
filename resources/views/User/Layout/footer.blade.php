<footer class="ftco-footer ftco-bg-dark ftco-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2"><a href="#" class="logo">Car<span> rental</span></a></h2>
          <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
          <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
            <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
            <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
            <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4 ml-md-5">
          <h2 class="ftco-heading-2">Information</h2>
          <ul class="list-unstyled">
            <li><a href="{{ route('mobil-user') }}" class="py-2 d-block">Mobil</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
         <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Customer Support</h2>
          <ul class="list-unstyled">
            <li><a href="#" class="py-2 d-block">FAQ</a></li>
            <li><a href="#" class="py-2 d-block">Payment Option</a></li>
            <li><a href="#" class="py-2 d-block">Booking Tips</a></li>
            <li><a href="#" class="py-2 d-block">How it works</a></li>
            <li><a href="#" class="py-2 d-block">Contact Us</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Have a Questions?</h2>
          <div class="block-23 mb-3">
            <ul>
              <li><span class="icon icon-map-marker"></span><span class="text">Padang, Sumatera Barat, Indonesia</span></li>
              <li><a href="#"><span class="icon icon-phone"></span><span class="text">+62 822-8540-9077</span></a></li>
              <li><a href="#"><span class="icon icon-envelope"></span><span class="text">msuhairie255@gmail.com</span></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 text-center">
        <p>Copyright &copy;<script>document.write(new Date().getFullYear());</script> M. Suhairie</p>
      </div>
    </div>
  </div>
</footer>

<!-- loader -->
<div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

<script src="{{ asset('assets') }}/vendor/sweetalert2/sweetalert2@11.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery-migrate-3.0.1.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/popper.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/bootstrap.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery.easing.1.3.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery.waypoints.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery.stellar.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/owl.carousel.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery.magnific-popup.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/aos.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery.animateNumber.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/bootstrap-datepicker.js"></script>
<script src="{{ asset('assets/template-user') }}/js/jquery.timepicker.min.js"></script>
<script src="{{ asset('assets/template-user') }}/js/scrollax.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="{{ asset('assets/template-user') }}/js/google-map.js"></script>
<script src="{{ asset('assets/template-user') }}/js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  $(document).ready(function() {
    $('.js-example-basic-single').select2();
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