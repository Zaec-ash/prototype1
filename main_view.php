<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAU Management System | Admin Dashboard</title>
    <style>
        :root {
            --bsu-green: #2d6a4f;
            --bsu-dark: #1b4332;
            --bsu-mint: #d8f3dc;
            --text-dark: #1a1c1e;
            --text-muted: #5f6368;
            --border-color: #dadce0;
            --bg-page: #f0f2f5;
            --white: #ffffff;
        }

        /* Consistent Typography and Background */
        body { 
            font-family: 'Inter', -apple-system, sans-serif; 
            background-color: var(--bg-page); 
            color: var(--text-dark); 
            margin: 0; 
            padding: 40px 20px; 
            line-height: 1.5; 
        }

        .container { max-width: 1200px; margin: 60px auto 0; }

        /* Dashboard Stats Styling - Matched to Portal Cards */
        .dashboard {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            flex: 1;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12);
            transition: transform 0.2s;
        }

        .stat-card h4 { 
            margin: 0; 
            font-size: 0.75rem; 
            color: var(--text-muted); 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            font-weight: 700;
        }

        .stat-card p { 
            margin: 8px 0 0; 
            font-size: 1.5rem; 
            font-weight: 800; 
            color: var(--bsu-green); 
        }

        /* Controls Section */
        .controls {
            padding: 10px 0 20px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .universal-search {
            flex-grow: 1;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.9rem;
            background: var(--white);
        }

        .universal-search:focus {
            outline: none;
            border-color: var(--bsu-green);
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.15);
        }

        .btn-save {
            background: var(--bsu-green);
            color: white;
            border: none;
            padding: 0 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.875rem;
            height: 45px;
            transition: background 0.2s;
        }

        .btn-save:hover { background: var(--bsu-dark); }

        /* Table Design - High Precision */
        .table-wrapper {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12);
            overflow-x: auto;
            border: 1px solid var(--border-color);
        }

        table { width: 100%; border-collapse: collapse; min-width: 2500px; }

        th { 
            background: #f8f9fa; 
            padding: 14px 12px; 
            font-size: 0.7rem; 
            text-transform: uppercase;
            font-weight: 700;
            border-bottom: 2px solid var(--bsu-mint);
            text-align: left;
            color: var(--bsu-dark);
            position: sticky; top: 0;
            white-space: nowrap;
        }

        td { border-bottom: 1px solid #f0f0f0; background: var(--white); }
        
        /* Table Input Styling */
        td input {
            width: 100%;
            height: 40px; 
            padding: 0 12px; 
            border: none;
            background: transparent;
            font-size: 0.85rem;
            color: var(--text-dark);
            box-sizing: border-box;
            transition: background 0.2s;
        }

        td input:focus {
            background: #fcfdfc;
            outline: none;
            box-shadow: inset 0 0 0 2px var(--bsu-mint);
        }

        /* Column Specific Widths */
        .col-org { min-width: 200px; }
        .col-title { min-width: 400px; font-weight: 600; }
        .col-remarks { min-width: 300px; }

        /* Status Colors */
        .status-cell input { font-weight: 700; }
    </style>
</head>
<body>

<?php if(file_exists("navbar_admin.php")) include "navbar_admin.php"; ?>

<div class="container">
    <div class="dashboard">
        <div class="stat-card" style="border-left: 5px solid #2d6a4f;">
            <h4>Total Activities</h4>
            <p id="total-act">0</p>
        </div>
        <div class="stat-card" style="border-left: 5px solid #e9c46a;">
            <h4>Pending Submission</h4>
            <p id="total-pending">0</p>
        </div>
        <div class="stat-card" style="border-left: 5px solid #2a9d8f;">
            <h4>Completed</h4>
            <p id="total-completed">0</p>
        </div>
    </div>

    <div class="controls">
        <input type="text" id="tableSearch" class="universal-search" placeholder="Search activities, organizations, or dates..." onkeyup="filterTable()">
        <button class="btn-save" onclick="saveData()">Sync Database</button>
    </div>

    <div class="table-wrapper">
        <table id="soauTable">
            <thead>
                <tr>
                    <th>Permit ID</th>
                    <th class="col-org">Organization</th>
                    <th class="col-title">Activity Title</th>
                    <th>Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Venue</th>
                    <th>Appr. Date</th>
                    <th>Report Due</th>
                    <th>Actual Sub.</th>
                    <th>Rating %</th>
                    <th>AP +/-</th>
                    <th>AR +/-</th>
                    <th class="col-remarks">Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" value="08-0114"></td>
                    <td><input type="text" value="IT SOCIETY"></td>
                    <td><input type="text" value="CodeQuest: Debugging Challenge 2026"></td>
                    <td><input type="text" value="Seminar / Training"></td>
                    <td><input type="text" value="2026-03-20"></td>
                    <td><input type="text" value="2026-03-21"></td>
                    <td><input type="text" value="08:00 AM"></td>
                    <td><input type="text" value="05:00 PM"></td>
                    <td><input type="text" value="ICT Hall"></td>
                    <td><input type="text" value="2026-03-10"></td>
                    <td><input type="text" value="2026-03-28"></td>
                    <td class="status-cell"><input type="text" value="2026-03-25" oninput="updateDashboard()"></td>
                    <td><input type="text" value="95%"></td>
                    <td><input type="text" value="+10"></td>
                    <td><input type="text" value="+5"></td>
                    <td><input type="text" value="High student engagement"></td>
                </tr>
                <tr>
                    <td><input type="text" value="08-0117"></td>
                    <td><input type="text" value="STUDENT COUNCIL"></td>
                    <td><input type="text" value="Leadership Summit: Empowering Voices"></td>
                    <td><input type="text" value="Meeting / Fellowship"></td>
                    <td><input type="text" value="2026-05-12"></td>
                    <td><input type="text" value="2026-05-14"></td>
                    <td><input type="text" value="09:00 AM"></td>
                    <td><input type="text" value="04:00 PM"></td>
                    <td><input type="text" value="Multi-Purpose Hall"></td>
                    <td><input type="text" value="2026-04-15"></td>
                    <td><input type="text" value="2026-05-21"></td>
                    <td class="status-cell"><input type="text" value="Pending" oninput="updateDashboard()"></td>
                    <td><input type="text" value="-"></td>
                    <td><input type="text" value="0"></td>
                    <td><input type="text" value="0"></td>
                    <td><input type="text" value="Venue confirmed"></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    function updateDashboard() {
        const rows = document.querySelectorAll("#soauTable tbody tr");
        let pending = 0;
        let completed = 0;

        rows.forEach(row => {
            const statusInput = row.querySelector(".status-cell input").value.toLowerCase();
            if (statusInput.includes("pending")) {
                pending++;
            } else if (statusInput.trim() !== "" && statusInput !== "-") {
                completed++;
            }
        });

        document.getElementById("total-act").innerText = rows.length;
        document.getElementById("total-pending").innerText = pending;
        document.getElementById("total-completed").innerText = completed;
    }

    function filterTable() {
        const input = document.getElementById("tableSearch");
        const filter = input.value.toLowerCase();
        const tr = document.querySelectorAll("#soauTable tbody tr");
        tr.forEach(row => {
            let text = "";
            row.querySelectorAll("input").forEach(inp => text += inp.value.toLowerCase() + " ");
            row.style.display = text.includes(filter) ? "" : "none";
        });
    }

    function saveData() { alert("Syncing to bsu-info.tech database..."); }

    window.onload = updateDashboard;
</script>

</body>
</html>