@push('script')
<script>
function openNav() {
    document.getElementById("sidebar").classList.add("show");
}

function closeNav() {
    document.getElementById("sidebar").classList.remove("show");
}

document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.querySelector('.openNav');
    if (window.innerWidth <= 768 && !sidebar.contains(event.target) && !openBtn.contains(event.target) && sidebar.classList.contains('show')) {
        closeNav();
    }
});
</script>
@endpush
