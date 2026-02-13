dashboard owner
<form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" id="logout" class="w-100">Logout</button>
        </form>