<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyKPI Track - Create Your Account</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        html {
            font-size: 13px;
        }

        /* Use a modern font like the "vibe" image */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa; /* Light grey background */
        }
        
        /* Left Section (Background Image Part) */
        .left-section {
            width: 40%;
            /* REMOVE: background-color: #2C4F5A; */ 
            background: url('/assets/img/background-clouds.png') no-repeat center center;
            background-size: cover; /* This makes sure your background image covers the entire area */
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-radius: 15px 0 0 15px;
        }

        .left-section h2 {
            color: #fff;
        }

        .left-section p {
            color: #fff;
            opacity: 0.9; /* Makes it slightly softer, looks professional */
        }

        .left-section-content {
            position: relative;
            z-index: 1;
            padding: 28px;
        }
        .left-section .logo img {
            max-width: 190px;
            height: auto;
            filter: brightness(1.1) drop-shadow(0 4px 12px rgba(0, 0, 0, 0.35));
        }
        .left-section .logo h2 {
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.55);
        }
        .left-section p {
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.45);
        }
        .left-section .footer-links {
            font-size: 0.8em;
            opacity: 0.7;
            margin-top: 50px;
        }
        .left-section .footer-links a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
        }

        /* Make Bootstrap use your brand colors and customize shape */
        .btn-primary-teal {
            background-color: #6CA1A8; /* Lighter Teal */
            border-color: #6CA1A8;
            color: #fff;
            font-weight: 500;
            padding: 7px 20px;
            border-radius: 25px; /* More rounded corners */
        }
        .btn-primary-teal:hover {
            background-color: #5b8f95;
            border-color: #5b8f95;
            color: #fff; /* Ensure text color remains white on hover */
        }
        .btn-outline-teal {
            background-color: #fff; /* White background for "Sign In" */
            border: 1px solid #6CA1A8; /* Teal border */
            color: #6CA1A8; /* Teal text */
            font-weight: 500;
            padding: 7px 20px;
            border-radius: 25px; /* More rounded corners */
        }
        .btn-outline-teal:hover {
            background-color: #e6f5f6; /* Very light teal background on hover */
            color: #5b8f95; /* Slightly darker teal text on hover */
            border-color: #5b8f95;
        }
        
        /* Custom link color */
        .terms-link {
            color: #2C4F5A;
            text-decoration: none;
            font-weight: 500;
        }
        
        /* Set min height for the layout */
        .min-vh-100 {
            min-height: 100vh;
        }
        
        /* Make card fill height */
        .h-100 {
            height: 100%;
        }

        .auth-card {
            max-width: 980px;
            margin: 0 auto;
        }
        .auth-card .card-body {
            padding: 1.25rem 1.5rem !important;
        }
        .auth-card h2 {
            font-size: 1.5rem;
        }
        .auth-card .form-label {
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }
        .auth-card .form-control,
        .auth-card .form-select {
            font-size: 0.9rem;
            padding: 0.4rem 0.6rem;
        }
        .auth-card .alert {
            padding: 0.6rem 0.75rem;
            font-size: 0.9rem;
        }

        @media (max-width: 991.98px) {
            .auth-card .card-body {
                padding: 1rem !important;
            }
        }

    </style>
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-3 overflow-hidden auth-card">
                    <div class="row g-0">
                        
                        <div class="col-lg-5 d-none d-lg-flex left-section">
                            <div class="left-section-content">
                                <div class="logo mb-3">
                                    <h2 class="h1 fw-light mb-3">Welcome Back!</h2>
                                    <img src="/assets/img/mykpi-logo.png" alt="MyKPI Track Logo">
                                </div>
                                <p class="opacity-90">
                                    Please sign in to access your personalized dashboard and track your progress.
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-7 d-flex align-items-center">
                            <div class="card-body p-4 p-sm-5">
                                <h2 class="h3 fw-light mb-3">Sign In to Your Account</h2>

                                <?php if (session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger">
                                        <?= session()->getFlashdata('error') ?>
                                    </div>
                                <?php endif; ?>

                                <form action="/login" method="post">
                                    <?= csrf_field() ?>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">E-mail:</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" value="<?= old('email') ?>" required>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label">Password:</label>
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                                        </div>
                                    
                                    <div class="d-flex justify-content-end gap-2 mt-3">
                                        <button type="submit" class="btn btn-primary-teal">Sign In</button> 
                                        <button type="button" class="btn btn-outline-teal" onclick="window.location.href='/register'">Sign Up</button> 
                                    </div>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>