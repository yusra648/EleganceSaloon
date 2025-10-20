<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Elegance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ✅ CSS + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body#dashboard-page {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: transparent;
            position: relative;
        }

        body#dashboard-page::before {
            content: "";
            position: fixed;
            inset: 0;
            background: url('{{ asset('images/pawel-czerwinski-ZkzobNDayXo-unsplash(1).jpg') }}') no-repeat center center fixed;
            background-size: cover;
            z-index: -2;
        }

        body#dashboard-page::after {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(11, 12, 35, 0.75);
            backdrop-filter: blur(14px);
            z-index: -1;
        }

        .dash-container {
            max-width: 1100px;
            margin: auto;
            padding: 3rem 1rem;
            color: #DAD8E9;
        }

        .dash-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 32px rgba(169, 91, 149, 0.35);
            backdrop-filter: blur(14px);
        }

        .dash-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .dash-title {
            font-size: 2rem;
            font-weight: 700;
            color: #C6BFEE;
        }

        .dash-logout {
            background-color: #A95B95;
            color: #fff;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .dash-logout:hover {
            background-color: #8d457f;
        }

        .dash-welcome {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .dash-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .dash-box {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.5rem;
            transition: 0.3s ease;
            text-align: center;
        }

        .dash-box:hover {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 10px rgba(169, 91, 149, 0.35);
        }

        .dash-box i {
            font-size: 2rem;
            margin-bottom: 0.6rem;
            color: #A95B95;
        }

        .dash-box h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 0.5rem;
            color: #C6BFEE;
        }

        .dash-box p {
            font-size: 0.9rem;
            color: #E0D9F3;
        }

        @media (max-width: 576px) {
            .dash-header {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>

<body id="dashboard-page">
    <div class="dash-container">
        <div class="dash-card">

            <!-- Header: Title + Logout -->
            <div class="dash-header">
                <div class="dash-title">Elegance Dashboard</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dash-logout"><i class="fas fa-sign-out-alt me-1"></i>Logout</button>
                </form>
            </div>

            <!-- Welcome Message -->
            <div class="dash-welcome">
                <i class="fas fa-user-circle me-1"></i>Welcome, <strong>{{ Auth::user()->name }}</strong>! You're logged in 🎉
            </div>

            <!-- Grid Options -->
            <div class="dash-grid">

                <div class="dash-box">
                    <i class="fas fa-id-card"></i>
                    <h4>Your Profile</h4>
                    <p>Update your account info</p>
                    <a href="{{ route('profile.edit') }}" class="dash-logout mt-2 d-inline-block">Edit</a>
                </div>

                <div class="dash-box">
                    <i class="fas fa-calendar-check"></i>
                    <h4>Appointments</h4>
                    <p>Book and manage services</p>
                    <a href="#" class="dash-logout mt-2 d-inline-block">Book Now</a>
                </div>

                <div class="dash-box">
                    <i class="fas fa-heart"></i>
                    <h4>Favorites</h4>
                    <p>See your favorite salons</p>
                    <a href="#" class="dash-logout mt-2 d-inline-block">View</a>
                </div>

                <div class="dash-box">
                    <i class="fas fa-headset"></i>
                    <h4>Support</h4>
                    <p>Need help? Reach out</p>
                    <a href="#" class="dash-logout mt-2 d-inline-block">Contact</a>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
