<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAU | Transaction Portal</title>
    <style>
        :root {
            --bsu-green: #2d6a4f;
            --bsu-dark: #1b4332;
            --bg-gray: #f0f2f5;
            --accent: #2a9d8f;
            --error: #d93025;
        }

        body { 
            font-family: 'Inter', -apple-system, sans-serif; 
            background: var(--bg-gray); 
            margin: 0; 
            padding: 40px 20px; 
        }

        .auth-card {
            background: white;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }

        .card-header {
            background: var(--bsu-dark);
            padding: 35px 20px;
            color: white;
            text-align: center;
        }

        .card-header h1 { margin: 0; font-size: 1.5rem; font-weight: 600; }
        .card-header p { margin: 8px 0 0; opacity: 0.9; font-size: 0.95rem; }

        .card-body { padding: 40px; }

        .input-group { margin-bottom: 25px; }
        
        label { 
            font-weight: 700; 
            display: block; 
            margin-bottom: 10px; 
            font-size: 0.9rem; 
            color: var(--bsu-dark);
        }

        input[type="email"] {
            width: 100%;
            padding: 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
            box-sizing: border-box; /* Fix for padding overflow */
        }

        input[type="email"]:focus {
            outline: none;
            border-color: var(--bsu-green);
        }

        .legal-frame {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            padding: 20px;
            border-radius: 8px;
            font-size: 0.85rem;
            height: 180px;
            overflow-y: auto;
            margin-bottom: 15px;
            line-height: 1.6;
            color: #444;
        }

        .checkbox-container {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 20px 0 30px 0;
            cursor: pointer;
        }

        .checkbox-container input {
            margin-top: 3px;
            transform: scale(1.2);
            accent-color: var(--bsu-green);
        }

        .btn-submit {
            background: var(--bsu-green);
            color: white;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: var(--bsu-dark);
            transform: translateY(-1px);
        }

        .required-star { color: var(--error); }
    </style>
</head>
<body>

<?php 
    // Logic to check if navbar exists, otherwise simple spacing
    if(file_exists("navbar.php")) { 
        include "navbar.php"; 
    }
?>

<div class="auth-card">
    <div class="card-header">
        <h1>SOAU Online Portal</h1>
        <p>Student Organizations and Activities Unit</p>
    </div>
    
    <div class="card-body">
        <form action="step2.php" method="POST">
            
            <div class="input-group">
                <label for="email">BSU Official Email Address <span class="required-star">*</span></label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    placeholder="2023-12345@gmail.com" 
                    title="Please use your official email address"
                    required
                >
            </div>

            <label>Data Privacy Agreement</label>
            <div class="legal-frame">
                <strong>1. Data Collection Notice</strong>
                <p>In compliance with the Data Privacy Act of 2012 (RA 10173), Benguet State University collects personal data to facilitate student organization requests, activity permits, and accomplishment monitoring.</p>
                
                <strong>2. Scope of Processing</strong>
                <p>By using this portal, you authorize the Student Organizations and Activities Unit (SOAU) to collect and store: Name, Student Number, Organization Affiliation, and Activity Details.</p>
                
                <strong>3. Storage and Protection</strong>
                <p>Data is stored in the centralized database and is only accessible to authorized SOAU personnel. Records are kept for the duration of the current academic year plus a retention period as defined by university policy.</p>
            </div>

            <div class="checkbox-container">
                <input type="checkbox" name="consent" id="consent" required>
                <label for="consent" style="font-weight: 400; margin-bottom: 0;">
                    I hereby certify that I am an authorized representative of my organization and agree to the Data Privacy Notice above.
                </label>
            </div>

            <button type="submit" class="btn-submit">Proceed to Transaction Sheet</button>
        </form>
    </div>
</div>

</body>
</html>