<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | BSU SOAU Portal</title>
    <style>
        :root {
            --bsu-green: #2d6a4f;
            --bsu-light: #f4f7f5;
            --accent: #40916c;
        }

        body { 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            margin: 0; 
            background: var(--bsu-light); 
            color: #333;
        }

        /* Hero Section */
        .hero {
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(rgba(45, 106, 79, 0.9), rgba(45, 106, 79, 0.8)), 
                        url('https://images.unsplash.com/photo-1523050335392-9ae574d64b32?auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 0 20px;
        }

        .hero-content h2 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        .hero-content p {
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 30px;
            line-height: 1.6;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.2s;
        }

        .btn-primary { background: white; color: var(--bsu-green); }
        .btn-secondary { border: 2px solid white; color: white; }
        .btn:hover { transform: translateY(-3px); }

        /* Features Section */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 60px 10%;
            background: white;
        }

        .feature-card {
            text-align: center;
            padding: 20px;
        }

        .feature-card h3 { color: var(--bsu-green); margin-bottom: 10px; }
        .feature-card p { font-size: 0.9rem; color: #666; line-height: 1.5; }

        footer {
            text-align: center;
            padding: 30px;
            font-size: 0.8rem;
            color: #888;
        }
    </style>
</head>
<body>

    <?php include "navbar.php"; ?>

    <section class="hero">
        <div class="hero-content">
            <h2>Digitizing BSU Student Life</h2>
            <p>The official Student Organization Activities Unit (SOAU) portal. Streamlining activity registrations, monitoring compliance, and empowering student leaders.</p>
            <div class="cta-buttons">
                <a href="student_viewing.php" class="btn btn-primary">View Activities</a>
                <a href="registration.php" class="btn btn-secondary">Register Org</a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="feature-card">
            <h3>Automated Tracking</h3>
            <p>No more manual logs. Track your activity approvals and report deadlines in real-time.</p>
        </div>
        <div class="feature-card">
            <h3>Centralized Database</h3>
            <p>Access all recognized student organizations and their endorsed events in one secure location.</p>
        </div>
        <div class="feature-card">
            <h3>Digital Transparency</h3>
            <p>View evaluation ratings and remarks directly from the SOAU office to improve your next event.</p>
        </div>
    </section>

    <footer>
        &copy; 2026 Benguet State University - Student Organization Management System (SOMS)
    </footer>

</body>
</html>