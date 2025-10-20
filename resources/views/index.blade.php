@extends('template/layout')

@section('content')

<style>
/* ======= BANNER SECTION STYLES ======= */
#hero-slider-elegance {
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
}

#hero-slider-elegance .slider-info {
    position: relative;
    width: 100%;
    height: 100vh;
    background-size: cover;
    background-position: center center;
    display: flex;
    align-items: center;
}

#hero-slider-elegance .bs-slider-overlay {
    background: ;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
}

#hero-slider-elegance .banner-text {
    z-index: 5;
    color: #ffffff;
    text-align: left;
    max-width: 700px;
}

#hero-slider-elegance h1,
#hero-slider-elegance h2,
#hero-slider-elegance h4,
#hero-slider-elegance h5 {
    color: #ffffff;
    font-weight: 700;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.4);
}

#hero-slider-elegance h5.tag {
    font-size: 1.1rem;
    color: #C6BFEE;
    font-weight: 500;
}

#hero-slider-elegance h1,
#hero-slider-elegance h4 {
    font-size: 2.6rem;
}

#hero-slider-elegance h2 {
    font-size: 3rem;
    color:rgb(177, 108, 159);
}

/* CTA Button */
#hero-slider-elegance .bt {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 50px;
    background-color: #A95B95;
    color: #ffffff;
    font-weight: 500;
    border: none;
    transition: 0.3s ease;
    text-decoration: none;
}

#hero-slider-elegance .bt:hover {
    background-color: #94487F;
    color: #ffffff;
    transform: translateY(-2px);
}

#hero-slider-elegance i.fas {
    margin-left: 6px;
}

/* Responsive Text */
@media (max-width: 768px) {
    #hero-slider-elegance h1,
    #hero-slider-elegance h4,
    #hero-slider-elegance h2 {
        font-size: 1.8rem;
    }

    #hero-slider-elegance h5.tag {
        font-size: 1rem;
    }
}


/* Background image behind everything */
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

/* Swiper styling */
.swiper-container {
    padding: 2rem 0;
}
.swiper-slide {
    background-color: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    text-align: center;
    padding: 1rem;
    color: #DAD8E9;
    width: 250px !important;
    transition: transform 0.3s ease;
}
.swiper-slide:hover {
    transform: scale(1.05);
}
.service-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 8px;
}

.service-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(8px);
    border-radius: 1rem;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
}
.service-card img {
    height: 200px;
    object-fit: cover;
}
.team-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 1rem;
    overflow: hidden;
    transition: all 0.3s ease;
    backdrop-filter: blur(6px);
}
.team-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
    border-color: #A95B95;
}
.team-card img {
    height: 250px;
    object-fit: cover;
    width: 100%;
}
.no-image-placeholder {
    height: 250px;
    background: rgba(255, 255, 255, 0.08);
}
.team-card .card-body {
    padding: 1rem;
}
.team-card .card-title {
    color: #C6BFEE;
}
.team-card .card-text {
    color: #DAD8E9;
}
.team-card i {
    color: #A95B95;
    transition: color 0.3s;
}
.team-card i:hover {
    color: #94487F;
}
#elegance-pricing {
  padding: 4rem 1rem;
  color: #DAD8E9;
  position: relative;
  z-index: 1;
}

#elegance-pricing .pricing-heading {
  text-align: center;
  margin-bottom: 2.5rem;
}

#elegance-pricing .pricing-heading i {
  font-size: 2.5rem;
  color: #A95B95;
  margin-bottom: 0.8rem;
}

#elegance-pricing .pricing-heading h3 {
  color: #C6BFEE;
  font-size: 2.3rem;
  text-transform: uppercase;
}

/* Tabs */
.pricing-tabs {
  list-style: none;
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 1rem;
  padding: 0;
  margin-top: 2rem;
}

.pricing-tabs li {
  background-color: rgba(169, 91, 149, 0.2);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.08);
  padding: 10px 25px;
  border-radius: 30px;
  color: #fff;
  cursor: pointer;
  transition: background 0.3s ease;
  font-weight: 500;
}

.pricing-tabs li:hover,
.pricing-tabs li.active {
  background-color: rgba(169, 91, 149, 0.4);
}

/* Tabs Content */
.pricing-tab-content {
  margin-top: 3rem;
}

.tab-panel {
  display: none;
  flex-wrap: wrap;
  gap: 2rem;
  justify-content: center;
}

.tab-panel.active {
  display: flex;
}

/* Glass card */
.service-card {
  flex: 1 1 45%;
  background: rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-radius: 20px;
  padding: 1.5rem;
  border: 1px solid rgba(255, 255, 255, 0.12);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
  transition: transform 0.3s ease, border-color 0.3s ease;
  max-width: 500px;
}

.service-card:hover {
  transform: translateY(-5px);
  border-color: #A95B95;
}

.service-card h4 {
  color: #C6BFEE;
  font-size: 1.3rem;
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.8rem;
}

.service-card .price {
  color: #A95B95;
  font-weight: bold;
  font-size: 1rem;
}

.service-card p {
  font-size: 0.95rem;
  color: #DAD8E9;
}

/* Responsive */
@media (max-width: 768px) {
  .service-card {
    flex: 1 1 100%;
  }

  .pricing-tabs {
    flex-direction: column;
    align-items: center;
  }
}

/* SECTION BACKGROUND (in body or global layout) */
body {
  background-image: url('/images/pawel-czerwinski-ZkzobNDayXo-unsplash-1.jpg');
  background-size: cover;
  background-attachment: fixed;
  background-position: center;
  background-repeat: no-repeat;
  color: #DAD8E9;
}

/* SECTION TITLE */
.section-title {
  color: #C6BFEE;
  font-size: 2.2rem;
  font-weight: bold;
  text-transform: uppercase;
  margin-top: 0.5rem;
}

.text-accent {
  color: #A95B95;
}

/* GLASS EFFECT CARD */
#appointment-glass-card {
  max-width: 700px;
  margin: 0 auto;
  padding: 2rem;
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-radius: 1.5rem;
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
}

/* FORM STYLES */
#appointment-form .form-group {
  margin-bottom: 1.2rem;
}

#appointment-form label {
  display: block;
  margin-bottom: 0.4rem;
  font-weight: 600;
  color: #C6BFEE;
  font-size: 0.95rem;
}

#appointment-form input,
#appointment-form textarea {
  width: 100%;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.1);
  padding: 0.75rem 1rem;
  border-radius: 10px;
  font-size: 0.95rem;
  color: #fff;
  outline: none;
  transition: border 0.3s, background 0.3s;
}

#appointment-form input:focus,
#appointment-form textarea:focus {
  border-color: #A95B95;
  background-color: rgba(255, 255, 255, 0.12);
}

/* SUBMIT BUTTON */
#appointment-submit {
  background-color: #A95B95;
  color: #fff;
  border: none;
  padding: 0.75rem 2rem;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 30px;
  cursor: pointer;
  transition: background 0.3s;
}

#appointment-submit:hover {
  background-color: #94487F;
}



/* SECTION BACKGROUND IS ALREADY IN BODY */

.section-title {
  color: #C6BFEE;
  font-size: 2.2rem;
  font-weight: bold;
  text-transform: uppercase;
}

.text-accent {
  color: #A95B95;
}

/* CONTACT CONTAINER */
#locate-wrapper {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
  justify-content: center;
  align-items: stretch;
}

/* MAP STYLING */
#locate-map-container {
  flex: 1 1 45%;
  min-height: 300px;
  border-radius: 1.5rem;
  overflow: hidden;
  box-shadow: 0 0 25px rgba(0, 0, 0, 0.25);
}

#locate-map {
  width: 100%;
  height: 100%;
  border: none;
}

/* INFO CARD */
#locate-info-card {
  flex: 1 1 45%;
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-radius: 1.5rem;
  border: 1px solid rgba(255, 255, 255, 0.1);
  padding: 2rem;
  color: #DAD8E9;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}

/* TEXT INSIDE CARD */
.locate-heading {
  color: #C6BFEE;
  font-size: 1.2rem;
  font-weight: bold;
  margin-bottom: 0.7rem;
}

.locate-box p {
  margin: 0.3rem 0;
  font-size: 0.95rem;
  line-height: 1.6;
}

.locate-box a {
  color: #A95B95;
  text-decoration: none;
}

.locate-box a:hover {
  text-decoration: underline;
}

/* Section Title */
.section-title {
  color: #C6BFEE;
  font-size: 2.2rem;
  font-weight: bold;
  text-transform: uppercase;
}

/* Accent Color */
.text-accent {
  color: #A95B95;
}

/* Testimonials Layout */
#testimonial-slider-wrapper {
  display: flex;
  gap: 2rem;
  flex-wrap: wrap;
  justify-content: center;
}

/* Single Card */
.testimonial-card {
  flex: 1 1 300px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 1.5rem;
  padding: 2rem;
  backdrop-filter: blur(15px);
  -webkit-backdrop-filter: blur(15px);
  color: #DAD8E9;
  text-align: center;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
  transition: transform 0.3s ease;
}

.testimonial-card:hover {
  transform: translateY(-5px);
}

/* Testimonial Text */
.testimonial-text {
  font-size: 1rem;
  font-style: italic;
  margin-bottom: 1.5rem;
  color: #E0DEF4;
}

/* User Info */
.testimonial-user {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.testimonial-img {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #A95B95;
  margin-bottom: 0.5rem;
}

.testimonial-name {
  font-size: 1rem;
  font-weight: bold;
  color: #C6BFEE;
}
#about-section {
  background: rgba(255, 255, 255, 0.02);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-radius: 20px;
  color: #dad8e9;
}

.heading-title {
  color: #C6BFEE;
  font-size: 2.3rem;
  font-weight: 600;
}

.subheading {
  font-size: 1rem;
  color: #aaa;
}

.glass-card, .glass-box {
  background: rgba(255, 255, 255, 0.04);
  backdrop-filter: blur(20px);
  border-radius: 20px;
  border: 1px solid rgba(255, 255, 255, 0.07);
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
  color: #dad8e9;
}

.btn-glass {
  display: inline-block;
  background-color: #A95B95;
  color: #fff;
  padding: 12px 25px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}
.btn-glass:hover {
  background-color: #94487F;
  color: #fff;
}

.text-accent {
  color: #A95B95;
}

.text-body {
  color: #DAD8E9;
}


</style>
<body>
	
<body id="jani-home">
  
<!-- banner -->
<section class="banner overlay" id="hero-slider-elegance">
    <div class="callbacks_container">
        <ul class="rslides" id="slider3">

            <!-- Slide 1: Welcome -->
            <li>
                <div class="slider-info" style="background-image: url('{{ asset('images/salon.png') }}'); background-size: cover;">
                    <div class="bs-slider-overlay">
                        <div class="banner-text container">
                            <h5 class="tag text-left mb-3 text-uppercase">Welcome to Elegance Salon</h5>
                            <h1 class="movetxt text-left agile-title text-uppercase">Where Beauty Begins</h1>
                            <h2 class="movetxt text-left mb-3 agile-title text-uppercase">Professional Hair & Skin Care</h2>
                            <a class="bt mt-4 text-capitalize scroll" href="#about" role="button">Take a Tour
                                <i class="fas fa-scissors"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Slide 2: Ambience -->
            <li>
                <div class="slider-info" style="background-image: url('{{ asset('images/chair.png') }}'); background-size: cover;">
                    <div class="bs-slider-overlay">
                        <div class="banner-text container">
                            <h5 class="tag text-left mb-3 text-uppercase">Experience the Ambience</h5>
                            <h1 class="movetxt text-left agile-title text-uppercase">Stylish Chairs & Vibes</h1>
                            <h2 class="movetxt text-left mb-3 agile-title text-uppercase">Relax, Refresh, Rejuvenate</h2>
                            <a class="bt mt-4 text-capitalize scroll" href="#services" role="button">Explore Services
                                <i class="fas fa-cut"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Slide 3: Signature Services -->
            <li>
                <div class="slider-info" style="background-image: url('{{ asset('images/work.png') }}'); background-size: cover;">
                    <div class="bs-slider-overlay">
                        <div class="banner-text container">
                            <h5 class="tag text-left mb-3 text-uppercase">Art of Styling</h5>
                            <h1 class="movetxt text-left agile-title text-uppercase">Signature Services</h1>
                            <h2 class="movetxt text-left mb-3 agile-title text-uppercase">Hair | Skin | Grooming</h2>
                            <a class="bt mt-4 text-capitalize scroll" href="#appointment-section" role="button">Book Now
                                <i class="fas fa-calendar-check"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Slide 4: Customer Experience -->
            <li>
                <div class="slider-info" style="background-image: url('{{ asset('images/happy.png') }}'); background-size: cover;">
                    <div class="bs-slider-overlay">
                        <div class="banner-text container">
                            <h5 class="tag text-left mb-3 text-uppercase">Real Clients, Real Results</h5>
                            <h1 class="movetxt text-left agile-title text-uppercase">Customer Experience</h1>
                            <h2 class="movetxt text-left mb-3 agile-title text-uppercase">Trusted by Hundreds</h2>
                            <a class="bt mt-4 text-capitalize scroll" href="#section-testimonials" role="button">Read Reviews
                                <i class="fas fa-user-check"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </li>

        </ul>
    </div>
</section>


<!---728x90--->
<section id="about-section" class="py-5">
  <div class="container">
    <!-- Heading -->
    <div class="text-center mb-5">
      <i class="fas fa-cut text-accent" style="font-size: 2.5rem;"></i>
      <h2 class="text-uppercase heading-title">About Elegance Salon</h2>
      <p class="subheading mt-2">Delivering beauty, confidence, and care — since 1998.</p>
    </div>

    <div class="row g-4">
      <!-- Left: Welcome Text -->
      <div class="col-lg-6 d-flex">
        <div class="glass-card p-4 p-md-5 w-100">
          <h3 class="text-light mb-3">Welcome to Elegance Salon</h3>
          <p class="text-body">
            At Elegance Salon, we offer top-tier services that bring out your best. Whether you're preparing for a special day or just pampering yourself, we provide tailored treatments using modern tools and certified staff. 💇‍♀️💅
          </p>
          <p class="text-body mt-3">
            From haircuts, spa & skincare, bridal makeup to beard trims — our stylists are trained to deliver not just results, but experiences. We prioritize hygiene, comfort, and elegance in everything we do.
          </p>
          <a href="#services" class="btn-glass mt-4">Discover Our Services <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
      </div>

      <!-- Right: Feature Highlights -->
      <div class="col-lg-6 d-flex flex-column justify-content-between gap-3">
        <div class="glass-box p-4">
          <h4 class="mb-1"><i class="fas fa-star me-2 text-accent"></i> 25+ Years of Expertise</h4>
          <p class="text-body small">Decades of beauty service excellence across all styles and trends.</p>
        </div>
        <div class="glass-box p-4">
          <h4 class="mb-1"><i class="fas fa-user-check me-2 text-accent"></i> Certified Stylists</h4>
          <p class="text-body small">Only trained, verified experts work on your look and care.</p>
        </div>
        <div class="glass-box p-4">
          <h4 class="mb-1"><i class="fas fa-tools me-2 text-accent"></i> Modern Tools</h4>
          <p class="text-body small">We use industry-leading equipment & premium products.</p>
        </div>
        <div class="glass-box p-4">
          <h4 class="mb-1"><i class="fas fa-shield-alt me-2 text-accent"></i> 100% Hygiene Assured</h4>
          <p class="text-body small">Every tool sanitized, every corner clean — your health is priority.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!---728x90--->
<!-- services -->
<section class="py-5" id="services">
    <div class="container">
        <div class="heading text-center">
            <i class="fas fa-cut"></i>
            <h3 class="heading mb-sm-5 mb-3 text-uppercase">What We Do</h3>
        </div>
        <div class="row">
            @foreach ([
                ['title' => 'Classic Haircut', 'image' => 'H.C.jpg'],
                ['title' => 'Beard Styling', 'image' => 'B.S.jpg'],
                ['title' => 'Hair Coloring', 'image' => 'H.CC.jpg'],
                ['title' => 'Facial Cleanup', 'image' => 'f.jpg'],
                ['title' => 'Massage Therapy', 'image' => 'm.jpg'],
                ['title' => 'Shaving & Grooming', 'image' => 's.jpg']
            ] as $service)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card service-card h-100 border-0 shadow-sm">
                    <img src="{{ asset('images/' . $service['image']) }}" class="card-img-top" alt="{{ $service['title'] }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $service['title'] }}</h5>
                        <p class="card-text text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse vel.</p>
                        <a href="#" class="btn btn-sm btn-outline-light mt-2">Read More <i class="fas fa-cut ml-1"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- //services -->
<!---728x90--->
<!-- Team -->
   <section class="team-section py-5" id="team">
  <div class="container">
    <div class="heading text-center mb-5">
      <i class="fas fa-cut fa-2x mb-2 text-[#A95B95]"></i>
      <h3 class="heading text-uppercase text-[#C6BFEE]">Our Team</h3>
    </div>

    @php
    $team = [
      ['name' => 'David Alison', 'role' => 'Senior Barber', 'gender' => 'male'],
      ['name' => 'Ahmed Khan', 'role' => 'Hair Stylist', 'gender' => 'male'],
      ['name' => 'Sarah Malik', 'role' => 'Makeup Artist', 'gender' => 'female'],
      ['name' => 'John Carter', 'role' => 'Shaving Expert', 'gender' => 'male'],
      ['name' => 'Nida Aslam', 'role' => 'Beauty Expert', 'gender' => 'female'],
      ['name' => 'Ali Raza', 'role' => 'Beard Stylist', 'gender' => 'male'],
      ['name' => 'Fatima Noor', 'role' => 'Spa Therapist', 'gender' => 'female'],
      ['name' => 'Usman Javed', 'role' => 'Color Specialist', 'gender' => 'male'],
      ['name' => 'Ayesha Khan', 'role' => 'Facial Expert', 'gender' => 'female'],
      ['name' => 'Zain Shah', 'role' => 'Junior Barber', 'gender' => 'male'],
      ['name' => 'Tariq Mehmood', 'role' => 'Massage Expert', 'gender' => 'male'],
      ['name' => 'Hira Yousuf', 'role' => 'Nail Artist', 'gender' => 'female'],
    ];

    $imageMap = [
      'David Alison' => 'm-1.jpg',
      'Ahmed Khan' => 'm-7.jpg',
      'Sarah Malik' => 'w-1.jpg',
      'John Carter' => 'm-5.jpg',
      'Nida Aslam' => 'w-2.jpg',
      'Ali Raza' => 'm-4.jpg',
      'Fatima Noor' => 'w-9.jpg',
      'Usman Javed' => 'm-3.jpg',
      'Ayesha Khan' => 'w-4.jpg',
      'Zain Shah' => 'm-6.jpg',
      'Tariq Mehmood' => 'm-2.jpg',
      'Hira Yousuf' => 'w-3.jpg',
    ];
    @endphp

    <div class="row">
      @foreach($team as $member)
        @php
          $imgFile = isset($imageMap[$member['name']]) ? $imageMap[$member['name']] : null;
        @endphp
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <div class="card team-card text-center glass-section5 border-0 h-100 shadow-lg">
            @if($imgFile)
              <img src="{{ asset('images/' . $imgFile) }}" class="card-img-top rounded-top" alt="{{ $member['name'] }}" style="height: 270px; object-fit: cover;">
            @else
              <div class="d-flex align-items-center justify-content-center" style="height: 270px; background-color: #13142b;">
                <i class="fas fa-user{{ $member['gender'] === 'female' ? '-female' : '' }} fa-3x text-muted"></i>
              </div>
            @endif
            <div class="card-body">
              <h5 class="card-title text-[#C6BFEE] mb-1">{{ $member['name'] }}</h5>
              <p class="card-text text-muted small">{{ $member['role'] }}</p>
              <div class="d-flex justify-content-center gap-2 mt-2">
                <a href="#"><i class="fab fa-facebook-f text-[#A95B95]"></i></a>
                <a href="#"><i class="fab fa-twitter text-[#A95B95]"></i></a>
                <a href="#"><i class="fab fa-linkedin-in text-[#A95B95]"></i></a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- //Team -->

<section class="section-testimonials py-5" id="section-testimonials">
  <div class="container py-lg-3">
    <div class="text-center mb-5">
      <i class="fas fa-cut text-accent" style="font-size: 2.5rem;"></i>
      <h2 class="section-title">Customers Words</h2>
    </div>

    <div id="testimonial-slider-wrapper">
      <div class="testimonial-card">
        <p class="testimonial-text">"Donec laoreet eu purus eu viverra. Vestibulum sed convallis massa, eu aliquet massa. Suspendisse lacinia rutrum tincidunt."</p>
        <div class="testimonial-user">
          <img src="images/t1.jpg" alt="Mark Henry" class="testimonial-img">
          <h5 class="testimonial-name">Mark Henry</h5>
        </div>
      </div>

      <div class="testimonial-card">
        <p class="testimonial-text">"Lorem laoreet eu purus eu viverra. Vestibulum sed convallis massa, eu aliquet massa. Integer id erat porta, convallis tortor."</p>
        <div class="testimonial-user">
          <img src="images/t2.jpg" alt="Linda Carl" class="testimonial-img">
          <h5 class="testimonial-name">Linda Carl</h5>
        </div>
      </div>

      <div class="testimonial-card">
        <p class="testimonial-text">"Donec laoreet eu purus eu viverra. Vestibulum sed convallis massa, eu aliquet massa. Suspendisse lacinia rutrum tincidunt."</p>
        <div class="testimonial-user">
          <img src="images/t3.jpg" alt="Michael Paul" class="testimonial-img">
          <h5 class="testimonial-name">Michael Paul</h5>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ✅ Elegance Pricing Section -->
<section id="elegance-pricing" class="py-5">
  <div class="container">
    <div class="pricing-heading text-center">
      <i class="fas fa-cut"></i>
      <h3 class="mb-4 text-uppercase">Our Pricing</h3>
    </div>

    <ul class="pricing-tabs">
      <li data-tab="tab-haircut" class="active">Hair Cut</li>
      <li data-tab="tab-makeup">Make Up</li>
      <li data-tab="tab-waxing">Waxing</li>
      <li data-tab="tab-beard">Beard Style</li>
    </ul>

    <div class="pricing-tab-content">
      <!-- Hair Cut -->
      <div class="tab-panel active" id="tab-haircut">
        <div class="service-card">
          <h4>Classic Hair Cut <span class="price">$12</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
        <div class="service-card">
          <h4>Hair Trimming <span class="price">$6</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
      </div>

      <!-- Make Up -->
      <div class="tab-panel" id="tab-makeup">
        <div class="service-card">
          <h4>Facial & Clean-ups <span class="price">$25</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
        <div class="service-card">
          <h4>Hair Straightening <span class="price">$21</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
      </div>

      <!-- Waxing -->
      <div class="tab-panel" id="tab-waxing">
        <div class="service-card">
          <h4>Manicure <span class="price">$17</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
        <div class="service-card">
          <h4>Body Polish <span class="price">$22</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
      </div>

      <!-- Beard Style -->
      <div class="tab-panel" id="tab-beard">
        <div class="service-card">
          <h4>Beard Trimming <span class="price">$21</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
        <div class="service-card">
          <h4>Razor Shave <span class="price">$11</span></h4>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  const tabs = document.querySelectorAll(".pricing-tabs li");
  const panels = document.querySelectorAll(".tab-panel");

  tabs.forEach(tab => {
    tab.addEventListener("click", () => {
      tabs.forEach(t => t.classList.remove("active"));
      tab.classList.add("active");

      panels.forEach(panel => {
        panel.classList.remove("active");
      });

      const target = tab.getAttribute("data-tab");
      document.getElementById(target).classList.add("active");
    });
  });
</script>

<section class="section-appointment py-5" id="appointment-section">
  <div class="container">
    <div class="text-center mb-5">
      <i class="fas fa-cut text-accent" style="font-size: 2.5rem;"></i>
      <h2 class="section-title text-uppercase">Make an Appointment</h2>
    </div>

    {{-- ✅ Success Message --}}
    @if(session('success'))
      <div class="alert alert-success text-center mb-4">
          {{ session('success') }}
      </div>
    @endif

    {{-- ✅ Appointment Form --}}
    <div id="appointment-glass-card">
      <form id="appointment-form" action="{{ route('book.appointment') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="appointment-name">Your Name</label>
          <input type="text" id="appointment-name" name="name" required placeholder="Enter your name">
        </div>

        <div class="form-group">
          <label for="appointment-email">Your Email</label>
          <input type="email" id="appointment-email" name="email" required placeholder="Enter your email">
        </div>

        <div class="form-group">
          <label for="appointment-phone">Phone Number</label>
          <input type="text" id="appointment-phone" name="phone" required placeholder="e.g. 0300-1234567">
        </div>

        {{-- ✅ New Field: Service --}}
        <div class="form-group">
          <label for="appointment-service">Select Service</label>
          <select name="service" id="appointment-service" required>
              <option value="">Select Service</option>
              <option value="Haircut">Haircut</option>
              <option value="Facial">Facial</option>
              <option value="Makeup">Makeup</option>
              <option value="Beard Trim">Beard Trim</option>
          </select>
        </div>

        <div class="form-group">
          <label for="appointment-date">Date of Appointment</label>
          <input type="date" id="appointment-date" name="date" required>
        </div>

        {{-- ✅ New Field: Time --}}
        <div class="form-group">
          <label for="appointment-time">Time</label>
          <input type="time" id="appointment-time" name="time" required>
        </div>

        <div class="form-group">
          <label for="appointment-message">Your Message</label>
          <textarea id="appointment-message" name="message" rows="4" placeholder="Write your message here..."></textarea>
        </div>

        <div class="form-group text-center">
          <button type="submit" id="appointment-submit" class="btn btn-primary-nav">
            📌 Make Appointment
          </button>
        </div>
      </form>
    </div>
  </div>
</section>




<<section class="section-locate-us py-5" id="section-locate-us">
  <div class="container">
    <div class="text-center mb-5">
      <i class="fas fa-cut text-accent" style="font-size: 2.5rem;"></i>
      <h2 class="section-title">Locate Us</h2>
    </div>

    <div id="locate-wrapper">
      <!-- Map -->
      <div id="locate-map-container">
        <iframe id="locate-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d83998.94722638946!2d2.277020320550042!3d48.85883773941345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e1f06e2b70f%3A0x40b82c3688c9460!2sParis%2C+France!5e0!3m2!1sen!2sin!4v1524720355592" 
          allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

      <!-- Contact Info -->
      <div id="locate-info-card">
        <div class="locate-box">
          <h4 class="locate-heading">Address</h4>
          <p><i class="fas fa-map text-accent"></i> 123 Street W, Seattle WA 99999</p>
          <p>Paris, France</p>
          <p><i class="fas fa-phone text-accent"></i> +12 345 567 7890</p>
          <p><i class="fas fa-envelope text-accent"></i> <a href="#">contact@elegance.com</a></p>
        </div>

        <div class="locate-box mt-4">
          <h4 class="locate-heading">Opening Hours</h4>
          <p><i class="fas fa-clock text-accent"></i> Monday – Friday : 9am - 6pm</p>
          <p><i class="fas fa-clock text-accent"></i> Saturday and Sunday : 10am - 4pm</p>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  document.querySelectorAll('.scroll').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        window.scrollTo({ top: target.offsetTop - 60, behavior: 'smooth' });
      }
    });
  });
</script>


<script>
  const tabs = document.querySelectorAll(".pricing-tabs li");
  const panels = document.querySelectorAll(".tab-panel");

  tabs.forEach((tab, index) => {
    tab.addEventListener("click", () => {
      tabs.forEach(t => t.classList.remove("active"));
      tab.classList.add("active");

      panels.forEach(p => p.classList.remove("active"));
      panels[index].classList.add("active");
    });
  });

  // default first tab active
  if (tabs.length > 0) {
    tabs[0].classList.add("active");
    panels[0].classList.add("active");
  }
</script>


  
</body>

@endsection
