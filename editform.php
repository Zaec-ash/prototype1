<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction | SOAU BSU</title>
    <style>
        :root {
            /* BSU Official Theme Colors */
            --bsu-green: #2d6a4f;
            --bsu-dark: #1b4332;
            --bsu-mint: #d8f3dc;
            --bsu-gold: #ffb703;
            --text-dark: #1a1c1e;
            --text-muted: #5f6368;
            --border-color: #dadce0;
            --bg-page: #f0f2f5;
        }

        body { font-family: 'Inter', -apple-system, sans-serif; background-color: var(--bg-page); color: var(--text-dark); margin: 0; padding: 40px 20px; line-height: 1.5; }

        .portal-card {
            background: #ffffff; max-width: 800px; margin: 0 auto;
            border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            overflow: hidden; border: 1px solid var(--border-color);
        }

        .portal-header { 
            background: var(--bsu-dark); padding: 24px 40px; color: white; 
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 4px solid var(--bsu-gold);
        }
        .portal-header h1 { margin: 0; font-size: 1.25rem; font-weight: 600; }
        
        .edit-status {
            background: var(--bsu-gold); color: var(--bsu-dark);
            padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 800;
        }

        .progress-bar {
            background: #fff9e6; padding: 12px 40px; border-bottom: 1px solid var(--border-color);
            font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #856404;
        }

        .card-body { padding: 40px; }
        .form-section { margin-bottom: 40px; }

        .section-label {
            display: block; font-size: 0.9rem; font-weight: 700; color: var(--bsu-green);
            margin-bottom: 16px; border-bottom: 2px solid var(--bsu-mint); padding-bottom: 8px;
        }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .full-width { grid-column: span 2; }
        .field-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }

        label { font-size: 0.875rem; font-weight: 600; color: var(--text-dark); }
        
        input, select, textarea {
            padding: 12px 16px; border: 1px solid var(--border-color);
            border-radius: 8px; font-size: 1rem; background: #fff;
        }

        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--bsu-green); box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.15); }

        .options-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .option-card {
            border: 1px solid var(--border-color); border-radius: 8px;
            padding: 14px; display: flex; align-items: center; gap: 12px;
            cursor: pointer; transition: 0.2s; background: #fafafa;
        }
        .option-card:hover { border-color: var(--bsu-green); background: #fdfdfd; }
        .option-card input { accent-color: var(--bsu-green); }

        .sub-form {
            display: none; background: #fcfdfc; border: 1px dashed var(--bsu-green);
            padding: 30px; border-radius: 12px; margin: 20px 0 40px 0;
            animation: slideDown 0.4s ease-out;
        }

        @keyframes slideDown { from { opacity: 0; transform: translateY(-15px); } to { opacity: 1; transform: translateY(0); } }

        .required { color: #d93025; margin-left: 2px; }

        .portal-footer {
            padding: 24px 40px; background: #f8f9fa;
            border-top: 1px solid var(--border-color);
            display: flex; justify-content: space-between;
        }

        .btn { padding: 12px 32px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; border: none; }
        .btn-outline { background: #fff; color: var(--text-muted); border: 1px solid var(--border-color); }
        .btn-primary { background: var(--bsu-green); color: white; box-shadow: 0 4px 12px rgba(45, 106, 79, 0.2); }
        .btn-primary:hover { background: var(--bsu-dark); }
    </style>
</head>
<body>

<div class="portal-card">
    <header class="portal-header">
        <h1>SOAU Transaction Portal</h1>
        <span class="edit-status">EDIT MODE</span>
    </header>
    <div class="progress-bar">Updating Transaction: #<?php echo htmlspecialchars($_GET['token'] ?? 'REF-0000'); ?></div>

    <div class="card-body">
        <form action="student_viewing.php" method="POST">
            
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>">

            <div class="form-section">
                <span class="section-label">Client Identification</span>
                <div class="form-grid">
                    <div class="field-group full-width">
                        <label>Full Name <span class="required">*</span></label>
                        <input type="text" name="client_name" value="Placeholder Name" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <span class="section-label">Nature of Transaction</span>
                <div class="options-grid">
                    <label class="option-card"><input type="radio" name="nature" value="Activity Permit" onclick="checkNature(this)" required><span>Processing of Activity Permit</span></label>
                    <label class="option-card"><input type="radio" name="nature" value="Accomplishment Report" onclick="checkNature(this)"><span>Submission of Accomplishment Report</span></label>
                    <label class="option-card"><input type="radio" name="nature" value="Inquiry" onclick="checkNature(this)"><span>Inquiry</span></label>
                    <label class="option-card"><input type="radio" name="nature" value="Submission of Requirements" onclick="checkNature(this)"><span>Submission of Requirements</span></label>
                    <label class="option-card"><input type="radio" name="nature" value="Informed Consent" onclick="checkNature(this)"><span>Request for Informed Consent</span></label>
                    <label class="option-card"><input type="radio" name="nature" value="Curricular Permit" onclick="checkNature(this)"><span>Request for Extracurricular/Curricular Permit</span></label>
                    <label class="option-card"><input type="radio" name="nature" value="Approval for Posting" onclick="checkNature(this)"><span>Approval for Posting</span></label>
                    <label class="option-card"><input type="radio" name="nature" value="Others" onclick="checkNature(this)"><span>Others</span></label>
                </div>
            </div>

            <div id="form-Activity-Permit" class="sub-form">
                <span class="section-label">Activity Permit Details</span>
                <div class="field-group"><label>Title of Activity <span class="required">*</span></label><input type="text" name="act_title"></div>
                <div class="field-group">
                    <label>Type <span class="required">*</span></label>
                    <select name="act_type">
                        <option value="Academic">Academic</option>
                        <option value="Extracurricular">Extracurricular</option>
                    </select>
                </div>
                <div class="form-grid">
                   <div class="field-group"><label>Start Date</label><input type="date" name="act_start"></div>
                    <div class="field-group"><label>End Date</label><input type="date" name="act_end"></div>
                    <div class="field-group"><label>Start Time</label><input type="time" name="time_start"></div>
                    <div class="field-group"><label>End Time</label><input type="time" name="time_end"></div>
                </div>
                <div class="field-group"><label>Venue</label><input type="text" name="act_venue"></div>
            </div>

            <div id="form-Accomplishment-Report" class="sub-form">
                <span class="section-label">Accomplishment Report Details</span>
                <div class="field-group"><label>Activity Permit Number<span class="required">*</span></label><input type="text" name="permit_no"></div>
                <div class="field-group"><label>Activity Evaluation Rating<span class="required">*</span></label><input type="number" name="permit_rating"></div>
            </div>

            <div id="form-Inquiry" class="sub-form">
                <span class="section-label">Inquiry Details</span>
                <div class="field-group"><label>Details of Enquiry <span class="required">*</span></label><input type="text" name="inq_subject"></div>
                <div class="field-group">
                    <label>Contact Details (Mobile) <span class="required">*</span></label>
                    <input type="tel" name="phone_contact" placeholder="09XX-XXX-XXXX">
                </div>
            </div> <div id="form-Submission-of-Requirements" class="sub-form">
                <span class="section-label">Requirements to Submit <span class="required">*</span></span>
                <div class="options-grid">
                    <label class="option-card"><input type="checkbox" name="req_list[]" value="Accomplishment Report"><span>End of Semester Accomplishment Report</span></label>
                    <label class="option-card"><input type="checkbox" name="req_list[]" value="Financial Report"><span>End of Semester Financial Report</span></label>
                    <label class="option-card"><input type="checkbox" name="req_list[]" value="Action Plan"><span>Action plan</span></label>
                    <label class="option-card"><input type="checkbox" name="req_list[]" value="Daily Financial"><span>Daily Financial Report</span></label>
                    <label class="option-card"><input type="checkbox" name="req_list[]" value="Earnings Report"><span>Report of Earnings</span></label>
                    <label class="option-card">
                        <input type="checkbox" id="check-other" onclick="toggleOther(this)">
                        <span>Other:</span>
                    </label>
                </div>
                <div id="other-input-wrap" style="display: none; margin-top: 15px;">
                    <input type="text" name="other_req_text" placeholder="Please specify requirement" style="width: 100%;">
                </div>
            </div>

            <div id="form-Informed-Consent" class="sub-form">
                <span class="section-label">Informed Consent Details</span>
                <div class="field-group"><label>Purpose of Consent <span class="required">*</span></label><input type="text" name="consent_purpose"></div> </div>

            <div id="form-Curricular-Permit" class="sub-form">
                <span class="section-label">Curricular Permit Details</span>
                <div class="field-group"><label>Purpose of Consent <span class="required">*</span></label><input type="text" name="consent_purpose"></div>
    </div>

            <div id="form-Approval-for-Posting" class="sub-form">
                <span class="section-label">Posting Details</span>
                <div class="field-group"><label>Name Of Poster <span class="required">*</span></label><input type="text" name="post_desc"></div>
                <div class="field-group"><label>Duration of Posting. Kindly write the date until when the poster will be posted. <span class="required">*</span></label><input type="date" name="post_duration"></div>
            </div>

            <div id="form-Others" class="sub-form">
                <span class="section-label">Specify Transaction</span>
                <div class="field-group"><label>Nature of Request <span class="required">*</span></label><textarea name="other_details" rows="3"></textarea></div>
            </div>

            <div class="form-section">
                <span class="section-label">Organization Affiliation</span>
                <div class="field-group">
                    <label for="rso">Recognized Student Organization (RSO) <span class="required">*</span></label>
                    <select id="rso" name="rso_name" required>
                        <option value="IT SOCIETY">IT SOCIETY</option>
                        <option value="STUDENT COUNCIL">UNIVERSITY STUDENT COUNCIL</option>
                    </select>
                </div>
            </div>

            <div class="portal-footer">
                <a href="student_viewing.php" class="btn btn-outline">Cancel Changes</a>
                <button type="submit" class="btn btn-primary">Save Updates</button>
            </div>
        </form>
    </div>
</div>

<script>
// Logic mirrored from your provided script
function checkNature(radio) {
    document.querySelectorAll('.sub-form').forEach(form => {
        form.style.display = 'none';
        form.querySelectorAll('input, select, textarea').forEach(f => f.removeAttribute('required'));
    });

    const targetId = 'form-' + radio.value.replace(/\s+/g, '-');
    const targetForm = document.getElementById(targetId);
    
    if (targetForm) {
        targetForm.style.display = 'block';
        targetForm.querySelectorAll('input:not([type="checkbox"]), select, textarea').forEach(f => f.setAttribute('required', ''));
    }
}
</script>

</body>
</html>