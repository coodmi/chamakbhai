<!-- Jquery -->
<script src="{{ asset('frontend/assets/js/jquery-3-7-1.js') }}"></script>
<script src="{{ asset('frontend/assets/js/bootstrap-5-0-2.js') }}"></script>
<script src="{{ asset('frontend/assets/js/select2.js') }}"></script>
<!-- owl carosal js -->
<script src="{{ asset('frontend/assets/plugins/owl-carousel/owl.carousel.min.js') }}"></script>
<!-- Wow js -->
<script src="{{ asset('frontend/assets/js/wow.min.js') }}"></script>

<script type="text/javascript">
    new WOW().init();
</script>
<script>
    $(document).ready(function() {
        $('#skills').select2();
    });
</script>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const backToTopButton = document.getElementById("backToTop");

    // Show or hide the button
    window.addEventListener("scroll", () => {
      if (window.scrollY > 300) {
        backToTopButton.classList.add("show");
      } else {
        backToTopButton.classList.remove("show");
      }
    });

    // Scroll to the top
    backToTopButton.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    });
  });
</script>
