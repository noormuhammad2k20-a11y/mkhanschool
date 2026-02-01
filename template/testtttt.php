<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Premier High School - Excellence in Education</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0A1931; /* Deep Navy */
            --secondary-color: #C8A35E; /* Muted Gold */
            --accent-color: #DC3545; /* Crimson Red */
            --light-bg: #F8F9FA;
        }

        body {
            font-family: 'Montserrat', sans-serif;
        }

        /* Customize Bootstrap Navbar */
        .navbar-custom {
            background-color: var(--primary-color) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .navbar-custom .nav-link {
            color: #FFFFFF !important;
            font-weight: 600;
            text-transform: uppercase;
        }

        .navbar-custom .nav-link:hover {
            color: var(--secondary-color) !important;
        }

        .navbar-brand-custom {
            color: #FFFFFF !important;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
        }
        
        .navbar-brand-custom .gold-text {
            color: var(--secondary-color);
        }

        /* Hero Section Styling */
        .hero-section {
            background: linear-gradient(rgba(10, 25, 49, 0.7), rgba(10, 25, 49, 0.7)), url('https://via.placeholder.com/1280x600/0A1931/C8A35E?text=HIGH+SCHOOL+CAMPUS') center center/cover no-repeat;
            height: 500px;
            display: flex;
            align-items: center;
            color: #FFFFFF;
            text-align: center;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        .cta-button {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            font-weight: 700;
            padding: 10px 30px;
            border-radius: 50px;
            transition: background-color 0.3s;
        }
        
        .cta-button:hover {
            background-color: #C12E3D;
            border-color: #C12E3D;
        }

        /* Card and Section Styling */
        .section-heading {
            color: var(--primary-color);
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .info-card {
            border-top: 5px solid var(--secondary-color);
            transition: transform 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Footer Styling */
        .footer-custom {
            background-color: var(--primary-color);
            color: #AAAAAA;
            padding: 40px 0 20px 0;
        }

        .footer-custom a {
            color: #AAAAAA;
        }
        
        .footer-custom a:hover {
            color: var(--secondary-color);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom" href="#">ACADEMY <span class="gold-text">PRIME</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#academics">Academics</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#admissions">Admissions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#news">News & Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="hero" class="hero-section">
        <div class="container">
            <h1 class="hero-title mb-3">Fostering Academic Brilliance</h1>
            <p class="lead mb-4">The premier institution for secondary education, preparing students for tomorrow's challenges.</p>
            <a href="#admissions" class="btn btn-lg cta-button">Apply Today</a>
        </div>
    </section>

    <section id="academics" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="section-heading">Our Academic Pillars</h2>
            <p class="mb-5">We offer a rigorous curriculum with specialized tracks in STEM, Humanities, and Global Studies.</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card p-3 info-card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-start mb-3" style="color: var(--primary-color);">🔬 STEM & Research</h5>
                            <p class="card-text text-start">Access state-of-the-art laboratory facilities and participate in university-level research projects starting in 10th grade.</p>
                            <a href="#" class="btn btn-sm btn-outline-dark float-end">Explore Programs</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card p-3 info-card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-start mb-3" style="color: var(--primary-color);">📚 Humanities & Global Studies</h5>
                            <p class="card-text text-start">Develop critical thinking through advanced literature, history, and our accredited foreign language immersion courses.</p>
                            <a href="#" class="btn btn-sm btn-outline-dark float-end">Course Catalog</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 info-card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-start mb-3" style="color: var(--primary-color);">🎨 Fine Arts & Expression</h5>
                            <p class="card-text text-start">Nurture creativity in our dedicated studios for Visual Arts, Drama, Music, and Digital Media. Annual international trips for cultural exposure.</p>
                            <a href="#" class="btn btn-sm btn-outline-dark float-end">View Galleries</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="admissions" class="py-5">
        <div class="container text-center">
            <h2 class="section-heading">Join Our Community</h2>
            <p class="lead mb-4">The application window for the next school year opens soon. We look forward to reviewing your potential!</p>
            <a href="#" class="btn btn-lg cta-button">Schedule a Campus Tour</a>
        </div>
    </section>

    <section id="news" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-heading text-center">What's Happening</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card info-card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-start" style="color: var(--primary-color);">Varsity Team Wins Regional Title</h5>
                            <p class="card-text text-muted small">October 5, 2025</p>
                            <p class="card-text">Our dedicated athletes brought home the championship trophy in an unforgettable final match. Read the full recap and see photos.</p>
                            <a href="#" class="card-link">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card info-card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-start" style="color: var(--primary-color);">Parent-Teacher Conference Day</h5>
                            <p class="card-text text-muted small">October 15, 2025</p>
                            <p class="card-text">Signups for all fall conferences are now open via the Student Portal. Please book your time slot before the deadline next week.</p>
                            <a href="#" class="card-link">Go to Portal</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact" class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3" style="color: var(--secondary-color);">Contact Information</h5>
                    <p>123 Academy Blvd, School City, ST 90210</p>
                    <p>Phone: (555) 123-4567</p>
                    <p>Email: <a href="mailto:info@academyprime.edu">info@academyprime.edu</a></p>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3" style="color: var(--secondary-color);">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Student Portal</a></li>
                        <li><a href="#">Faculty Directory</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3" style="color: var(--secondary-color);">Stay Connected</h5>
                    <p>Follow us on social media!</p>
                    <a href="#" class="btn btn-sm btn-outline-light me-2">Facebook</a>
                    <a href="#" class="btn btn-sm btn-outline-light">Instagram</a>
                </div>
            </div>
            
            <div class="row border-top pt-3">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; 2025 The Premier High School. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>