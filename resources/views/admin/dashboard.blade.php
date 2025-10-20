@extends('template.layout')

@section('content')

<a href="{{ route('admin.dashboard') }}">
    <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
</a>

<x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
    {{ __('Dashboard') }}
</x-nav-link>

    <style>
      body#jani-home::before {
  content: '';
  position: fixed;
  inset: 0;
  background: url('{{ asset('images/pawel-czerwinski-ZkzobNDayXo-unsplash (1).jpg') }}') no-repeat center center fixed;
  background-size: cover;
  z-index: -2;
}

/* Dark overlay with blur */
body#jani-home::after {
  content: '';
  position: fixed;
  inset: 0;
  background: rgba(11, 12, 35, 0.75); /* Same dark overlay */
  backdrop-filter: blur(12px); /* same blur */
  z-index: -1;
}


        .glass-container {
         background: rgba(11, 12, 35, 0.4);
            border-radius: 20px;
            padding: 40px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card {
            background: rgba(11, 12, 35, 0.5) !important;
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
            backdrop-filter: blur(6px);
        }

        .card:hover {
            transform: scale(1.03);
        }

        .card-title {
            color: #A95B95;
        }

        h2, h4 {
            color: #C6BFEE;
        }

        .btn-primary {
            background-color: #A95B95;
            border: none;
        }

        .btn-primary:hover {
            background-color: #94487F;
        }

        .btn-outline-light:hover {
            background-color: #A95B95;
            border-color: #A95B95;
        }

        .table-dark th,
        .table-dark td {
            background: rgba(11, 12, 35, 0.4);
            color: #DAD8E9;
            border-color: rgba(255,255,255,0.1);
            backdrop-filter: blur(6px);
        }

        .badge {
            font-size: 0.9rem;
        }
    </style>
    <body id="jani-home">
        
  

    <div class="container py-5">
        <div class="glass-container">
            <h2 class="mb-4">Admin Dashboard</h2>
            <p class="text-secondary">Manage system settings, users, appointments, and reports from here.</p>

            <!-- Grid Section -->
            <div class="row g-4 mt-4">
                <div class="col-md-3">
                    <div class="card text-white h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="card-text fs-4">25</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white h-100">
                        <div class="card-body">
                            <h5 class="card-title">Appointments</h5>
                            <p class="card-text fs-4">13 Scheduled</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white h-100">
                        <div class="card-body">
                            <h5 class="card-title">Staff Members</h5>
                            <p class="card-text fs-4">5 Active</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white h-100">
                        <div class="card-body">
                            <h5 class="card-title">Monthly Revenue</h5>
                            <p class="card-text fs-4">Rs. 92,000</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="mt-5">
                <h4>Latest Appointments</h4>
                <div class="table-responsive mt-3">
                    <table class="table table-dark table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client Name</th>
                                <th>Service</th>
                                <th>Staff</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Ali Raza</td>
                                <td>Haircut</td>
                                <td>Sameer</td>
                                <td>2025-07-18</td>
                                <td>2:00 PM</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Sana Khan</td>
                                <td>Facial</td>
                                <td>Mehak</td>
                                <td>2025-07-19</td>
                                <td>11:00 AM</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Bilal Ahmed</td>
                                <td>Beard Trim</td>
                                <td>Zaid</td>
                                <td>2025-07-19</td>
                                <td>4:00 PM</td>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="mt-5">
                <h4>Quick Actions</h4>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <a href="{{ route('admin.appointments') }}" class="btn btn-primary w-100">View All Appointments</a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-light w-100">Edit Profile</a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('logout') }}" class="btn btn-danger w-100"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
      </body>
@endsection
