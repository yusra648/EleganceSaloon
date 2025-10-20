<nav class="bg-dark text-white p-3">
  <div class="container">
    <h4>User Navbar</h4>
    <a href="{{ route('user.flow}" class="text-white me-3">Dashboard</a>
    <a href="{{ route('profile.edit') }}" class="text-white me-3">Profile</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
       class="text-danger">
      Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
      @csrf
    </form>
  </div>
</nav>
