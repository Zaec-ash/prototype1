<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOMS | Sign In</title>
    <style>
        :root {
            --bsu-green: #2d6a4f;
            --bsu-dark: #1b4332;
            --bsu-mint: #d8f3dc;
            --text-dark: #1a1c1e;
            --text-muted: #5f6368;
            --bg-page: #f0f2f5;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            margin: 0;
            display: flex;
            height: 100vh;
            background-color: var(--bg-page);
        }

        /* Left Side: Branding/Visual */
        .login-side-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--bsu-dark) 0%, var(--bsu-green) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 40px;
            text-align: center;
        }

        .login-side-panel h1 { font-size: 2.5rem; margin-bottom: 10px; font-weight: 800; letter-spacing: -1px; }
        .login-side-panel p { font-size: 1rem; opacity: 0.8; max-width: 300px; line-height: 1.6; }

        /* Right Side: Form */
        .login-form-container {
            width: 450px;
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 60px;
            box-shadow: -5px 0 25px rgba(0,0,0,0.05);
        }

        .form-header { margin-bottom: 32px; }
        .form-header h2 { margin: 0; color: var(--text-dark); font-size: 1.8rem; font-weight: 700; }
        .form-header p { margin: 8px 0 0; color: var(--text-muted); font-size: 0.9rem; }

        .input-group { margin-bottom: 20px; }
        .input-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            color: var(--text-dark); 
        }

        .input-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color, #dadce0);
            border-radius: 8px;
            font-size: 0.95rem;
            box-sizing: border-box;
            transition: all 0.2s;
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--bsu-green);
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.1);
        }

        .btn-login {
            width: 100%;
            background: var(--bsu-green);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
        }

        .btn-login:hover { background: var(--bsu-dark); }

        .footer-links {
            margin-top: 24px;
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .footer-links a { color: var(--bsu-green); text-decoration: none; font-weight: 600; }
        .footer-links a:hover { text-decoration: underline; }

        /* Mobile Responsive */
        @media (max-width: 850px) {
            .login-side-panel { display: none; }
            .login-form-container { width: 100%; padding: 0 30px; }
        }
    </style>
</head>
<body>

    <div class="login-side-panel">
        <h1>BSU ORG-TRACK</h1>
        <p>Student Organization Management System for Benguet State University.</p>
    </div>

    <div class="login-form-container">
        <div class="form-header">
            <h2>Sign In</h2>
            <p>Enter your credentials to access your portal.</p>
        </div>

        <form action="main_view.php" method="POST">
            <div class="input-group">
                <label for="username">Institutional Email or Username</label>
                <input type="text" id="username" name="username" placeholder="e.g. z.ramirez@bsu.edu.ph" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">Sign In to Dashboard</button>
        </form>

        <div class="footer-links">
            <p>Forgot your password? <a href="#">Contact Admin</a></p>
            <p>Student? <a href="student_viewing.php">View Public List</a></p>
        </div>
    </div>

</body>
</html>