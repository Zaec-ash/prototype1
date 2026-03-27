<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | SOAU BSU</title>
    <style>
        :root {
            --bsu-green: #2d6a4f;
            --bsu-dark: #1b4332;
            --bsu-mint: #d8f3dc;
            --text-dark: #1a1c1e;
            --text-muted: #5f6368;
            --border-color: #dadce0;
            --bg-page: #f0f2f5;
            --error-red: #d93025;
        }

        body { font-family: 'Inter', -apple-system, sans-serif; background-color: var(--bg-page); color: var(--text-dark); margin: 0; padding: 40px 20px; line-height: 1.5; }

        .portal-card {
            background: #ffffff; max-width: 550px; margin: 0 auto;
            border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.12);
            overflow: hidden; border: 1px solid var(--border-color);
        }

        .portal-header { background: var(--bsu-dark); padding: 24px 40px; color: white; }
        .portal-header h1 { margin: 0; font-size: 1.25rem; font-weight: 600; }
        
        .section-banner {
            background: #f8f9fa; padding: 12px 40px; border-bottom: 1px solid var(--border-color);
            font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: var(--bsu-green);
        }

        .card-body { padding: 40px; }
        .form-section { margin-bottom: 25px; }

        .section-label {
            display: block; font-size: 0.9rem; font-weight: 700; color: var(--bsu-green);
            margin-bottom: 20px; border-bottom: 2px solid var(--bsu-mint); padding-bottom: 8px;
        }

        .field-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
        label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
        
        input {
            padding: 12px 16px; border: 1px solid var(--border-color);
            border-radius: 8px; font-size: 1rem; background: #fdfdfd;
        }

        input:focus { outline: none; border-color: var(--bsu-green); box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.15); }

        .btn-submit { 
            padding: 14px 32px; border-radius: 8px; font-weight: 700; 
            cursor: pointer; border: none; width: 100%;
            background: var(--bsu-green); color: white;
            transition: background 0.2s, transform 0.1s;
            margin-top: 10px;
        }
        
        .btn-submit:hover { background: var(--bsu-dark); }
        .btn-submit:active { transform: scale(0.98); }

        .helper-text { font-size: 0.75rem; color: var(--text-muted); margin-top: 4px; }
        #error-msg { color: var(--error-red); font-size: 0.85rem; font-weight: 600; margin-top: 10px; display: none; }
        
        .footer-links { text-align: center; margin-top: 20px; }
        .footer-links a { font-size: 0.85rem; color: var(--text-muted); text-decoration: none; }
        .footer-links a:hover { color: var(--bsu-green); text-decoration: underline; }
    </style>
</head>
<body>
<?php if(file_exists("navbar_admin.php")) include "navbar_admin.php"; ?>
<div class="portal-card">
    <header class="portal-header"><h1>Account Settings</h1></header>
    <div class="section-banner">Benguet State University | SOAU</div>

    <div class="card-body">
        <form action="update_account.php" method="POST" id="accountForm">
            
            <div class="form-section">
                <span class="section-label">Identity Details</span>
                <div class="field-group">
                    <label>Email Address</label>
                    <input type="email" name="user_email" value="student@bsu.edu.ph" required>
                    <span class="helper-text">Used for receiving transaction tokens and updates.</span>
                </div>
            </div>

            <div class="form-section">
                <span class="section-label">Change Password</span>
                
                <div class="field-group">
                    <label>Current Password</label>
                    <input type="password" name="old_password" placeholder="Verify current password" required>
                </div>

                <div class="field-group">
                    <label>New Password</label>
                    <input type="password" id="new_pass" name="new_password" placeholder="Enter new password">
                    <span class="helper-text">Leave blank if you don't want to change your password.</span>
                </div>

                <div class="field-group">
                    <label>Confirm New Password</label>
                    <input type="password" id="confirm_pass" name="confirm_password" placeholder="Repeat new password">
                </div>
                
                <p id="error-msg">Error: New passwords do not match!</p>
            </div>

            <button type="submit" class="btn-submit">Save All Changes</button>
        </form>

        <div class="footer-links">
            <a href="main_view.php">← Back to Dashboard</a>
        </div>
    </div>
</div>

<script>
document.getElementById('accountForm').onsubmit = function() {
    const pass = document.getElementById('new_pass').value;
    const confirm = document.getElementById('confirm_pass').value;
    const error = document.getElementById('error-msg');

    // Only validate matching if the user actually typed a new password
    if (pass !== "" || confirm !== "") {
        if (pass !== confirm) {
            error.style.display = 'block';
            return false;
        }
    }
    
    error.style.display = 'none';
    return true;
};
</script>

</body>
</html>