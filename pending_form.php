<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOMS Admin | Central Review Portal</title>
    <style>
        :root {
            --bsu-green: #2d6a4f;
            --bsu-dark: #1b4332;
            --bg: #f8f9fa;
            --white: #ffffff;
            --pass: #27ae60;
            --fail: #e74c3c;
        }

        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; display: flex; }
        
        /* Sidebar Navigation */
        .sidebar { 
            width: 280px; background: var(--bsu-dark); height: 100vh; 
            position: fixed; color: white; padding-top: 80px; 
        }
        .sidebar-header { padding: 20px; font-size: 0.8rem; opacity: 0.6; text-transform: uppercase; letter-spacing: 1px; }
        .nav-item { 
            padding: 15px 25px; cursor: pointer; transition: 0.3s; 
            display: flex; align-items: center; font-size: 0.9rem; border-left: 4px solid transparent;
        }
        .nav-item:hover { background: rgba(255,255,255,0.1); }
        .nav-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid #95d5b2; font-weight: bold; }

        /* Main Content Area */
        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 40px; margin-top: 60px; }
        
        .table-card { background: var(--white); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); padding: 25px; }
        .category-title { color: var(--bsu-dark); margin-bottom: 25px; border-bottom: 2px solid #eee; padding-bottom: 10px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; background: #f1f3f5; color: #495057; font-size: 0.75rem; text-transform: uppercase; }
        td { padding: 15px 12px; border-bottom: 1px solid #eee; font-size: 0.85rem; }

        /* Buttons */
        .btn-group { display: flex; gap: 8px; }
        .btn { 
            padding: 6px 12px; border-radius: 4px; border: 1px solid; 
            font-weight: 700; cursor: pointer; font-size: 0.7rem; 
        }
        .btn-pass { color: var(--pass); border-color: var(--pass); background: #eafaf1; }
        .btn-pass:hover { background: var(--pass); color: white; }
        .btn-fail { color: var(--fail); border-color: var(--fail); background: #fdf2f2; }
        .btn-fail:hover { background: var(--fail); color: white; }

        .section { display: none; }
        .section.active { display: block; }
        .org-tag { font-weight: bold; color: var(--bsu-green); }
    </style>
</head>
<body>

<?php if(file_exists("navbar_admin.php")) include "navbar_admin.php"; ?>

<div class="sidebar">
    <div class="sidebar-header">Transaction Categories</div>
    <div class="nav-item active" onclick="switchSection('sec-activity', this)">Activity Permits</div>
    <div class="nav-item" onclick="switchSection('sec-accomplishment', this)">Accomplishment Reports</div>
    <div class="nav-item" onclick="switchSection('sec-inquiry', this)">Inquiries</div>
    <div class="nav-item" onclick="switchSection('sec-requirements', this)">Sub. Requirements</div>
    <div class="nav-item" onclick="switchSection('sec-consent', this)">Informed Consent</div>
    <div class="nav-item" onclick="switchSection('sec-curricular', this)">Curricular Permits</div>
    <div class="nav-item" onclick="switchSection('sec-posting', this)">Posting Approvals</div>
    <div class="nav-item" onclick="switchSection('sec-others', this)">Others</div>
</div>

<div class="main-content">
    <div class="table-card">
        
        <div id="sec-activity" class="section active">
            <h2 class="category-title">Processing of Activity Permits</h2>
            <table>
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Activity Title</th>
                        <th>Schedule</th>
                        <th>Venue</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="org-tag">IT SOCIETY</span></td>
                        <td>Code Connect 2026</td>
                        <td>Mar 15, 2026</td>
                        <td>BSU Gym</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Activity Permit')">PASS</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="sec-accomplishment" class="section">
            <h2 class="category-title">Submission of Accomplishment Reports</h2>
            <table>
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Permit No.</th>
                        <th>Evaluation Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="org-tag">STUDENT COUNCIL</span></td>
                        <td>AP-2026-045</td>
                        <td>4.85 / 5.0</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Accomplishment Report')">PASS</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="sec-inquiry" class="section">
            <h2 class="category-title">Inquiries</h2>
            <table>
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Enquiry Detail</th>
                        <th>Contact No.</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Dela Cruz, Juan</td>
                        <td>Facility Reservation Rules</td>
                        <td>0912-345-6789</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Inquiry')">RESOLVED</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="sec-requirements" class="section">
            <h2 class="category-title">Submission of Requirements</h2>
            <table>
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Requirements List</th>
                        <th>Other Docs</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="org-tag">IT SOCIETY</span></td>
                        <td>Action Plan, Financial Report</td>
                        <td>Project Proposal</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Requirements')">PASS</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="sec-consent" class="section">
            <h2 class="category-title">Request for Informed Consent</h2>
            <table>
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Purpose of Consent</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="org-tag">NURSING SOC</span></td>
                        <td>Community Health Survey</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Consent')">PASS</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="sec-curricular" class="section">
            <h2 class="category-title">Extracurricular/Curricular Permits</h2>
            <table>
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Purpose</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="org-tag">HORTICULTURE</span></td>
                        <td>Off-campus Field Trip</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Curricular Permit')">PASS</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="sec-posting" class="section">
            <h2 class="category-title">Approval for Posting</h2>
            <table>
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Poster Name</th>
                        <th>Until Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="org-tag">IT SOCIETY</span></td>
                        <td>Web Dev Seminar</td>
                        <td>Oct 30, 2026</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Posting')">PASS</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="sec-others" class="section">
            <h2 class="category-title">Other Transactions</h2>
            <table>
                <thead>
                    <tr>
                        <th>Org/Client</th>
                        <th>Nature of Request</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Santos, Maria</td>
                        <td>Request for office keys duplicate</td>
                        <td><div class="btn-group"><button class="btn btn-pass" onclick="approve('Other')">PASS</button><button class="btn btn-fail">FAIL</button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
    function switchSection(id, element) {
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
        
        document.getElementById(id).classList.add('active');
        element.classList.add('active');
    }

    function approve(type) {
        if(confirm("Are you sure you want to PASS this " + type + "?")) {
            window.location.href = "main_view.php?status=success";
        }
    }
</script>

</body>
</html>