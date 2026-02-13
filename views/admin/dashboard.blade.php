<h1>DASHBOARD Admin</h1>
<a href="{{route('admin.tarif.index')}}">Tarif</a>
<a href="{{route('admin.area.index')}}">Area Parkir</a>
<a href="{{route('admin.kendaraan.index')}}">Kendaraan</a>



<form method="POST" action="{{ route('logout') }}">
    @csrf
        <button type="submit" id="logout" class="w-100">Logout</button>
</form>