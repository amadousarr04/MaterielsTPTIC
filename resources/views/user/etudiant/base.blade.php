<div class="fixed z-50 text-center top-1/2 left-1/2" id="chargement">
    <div class="relative">
        <div class="w-24 h-24 border-t-8 border-b-8 border-gray-200 rounded-full"></div>
        <div class="absolute top-0 left-0 w-24 h-24 border-t-8 border-b-8 border-blue-500 rounded-full animate-spin">
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("chargement").style.display = "none";
    });
</script>

@include('user.etudiant.navbar')

@yield('content')

@include('user.etudiant.footer')
