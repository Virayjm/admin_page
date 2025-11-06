<?php
// user_details.php
$id = $_GET['id'] ?? '';
if (!$id) {
    echo "<p style='color:red'>User ID not specified.</p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Details</title>
    <style>
        body {
            background: #121212;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .container {
            margin: 40px auto;
            max-width: 700px;
            background: #222;
            border-radius: 10px;
            padding: 32px;
        }

        h2 {
            margin-bottom: 18px;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 24px;
            padding: 16px 24px;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            min-width: 160px;
        }

        .row {
            margin-bottom: 8px;
        }

        .actions {
            display: flex;
            gap: 18px;
            margin-top: 12px;
            margin-bottom: 24px;
        }

        .btn {
            padding: 10px 28px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            cursor: pointer;
        }

        .back-btn {
            background: #444;
            color: #fff;
            margin-right: auto;
        }

        .approve {
            background: #35a945;
            color: #fff;
        }

        .approve:disabled {
            background: #666;
            color: #ccc;
            cursor: not-allowed;
        }

        .reject {
            background: #b8342e;
            color: #fff;
        }

        .success {
            color: #6dc27a;
            font-weight: bold;
        }

        .error {
            color: #e09999;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>User Details Screen</h2>
        <div class="actions" style="margin-bottom:18px;">
            <button class="btn back-btn" onclick="window.location.href='admin_approve_users_page.php'"> &larr; Back </button>
        </div>
        <div id="main-error" class="error"></div>

        <div class="card">
            <div class="row"><span class="label">Student details:</span></div>
            <div id="student-details"></div>
        </div>

        <div class="card">
            <div class="row"><span class="label">Guardian details:</span></div>
            <div id="guardian-details"></div>
        </div>

        <div class="card">
            <div class="row"><span class="label">Request info:</span></div>
            <div id="request-details"></div>
        </div>

        <div class="actions">
            <button id="approveBtn" class="btn approve" onclick="handleAction('approve')">Approve request</button>
            <button id="rejectBtn" class="btn reject" onclick="handleAction('reject')">Reject request</button>
        </div>
        <div id="action-msg" class="success"></div>

    </div>
    <script>
        let userId = <?php echo json_encode($id); ?>;

        // Section flags
        let studentOK = false;
        let guardianOK = false;
        let requestOK = false;

        // Enable Approve only if all details available
        function updateApproveButtons() {
            const approveBtn = document.getElementById('approveBtn');
            approveBtn.disabled = !(studentOK && guardianOK && requestOK);
        }


        function fillSection(sectionId, data, fields, emptyMsg, flagSetter) {
            const div = document.getElementById(sectionId);
            if (!data || typeof data !== 'object' || Object.keys(data).length === 0) {
                div.innerHTML = `<span style="color:#aaa">${emptyMsg}</span>`;
                flagSetter(false);
            } else {
                div.innerHTML = fields.map(row =>
                    `<div class='row'><span class='label'>${row.label}</span> ${data[row.key] || ''}</div>`
                ).join('');
                flagSetter(true);
            }
            updateApproveButtons();
        }

        function fetchDetails(api, sectionId, fields, emptyMsg, flagSetter) {
            fetch(api, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `id=${encodeURIComponent(userId)}`
                })
                .then(response => response.ok ? response.json() : response.text().then(msg => {
                    throw msg;
                }))
                .then(data => fillSection(sectionId, data, fields, emptyMsg, flagSetter))
                .catch(err => fillSection(sectionId, {}, [], emptyMsg + ' (' + err + ')', flagSetter));
        }

        // Student
        fetchDetails('get_student_details.php', 'student-details', [{
                key: 'full_name',
                label: 'Full name:'
            },
            {
                key: 'email',
                label: 'Email:'
            },
            {
                key: 'address',
                label: 'Address:'
            },
            {
                key: 'date_of_birth',
                label: 'Date of Birth:'
            },
            {
                key: 'phone_number',
                label: 'Phone Number:'
            }
        ], 'No student details found.', val => {
            studentOK = val;
        });

        // Guardian
        fetchDetails('get_guardian_details.php', 'guardian-details', [{
                key: 'full_name',
                label: 'Full name:'
            },
            {
                key: 'relationship',
                label: 'Relationship to student:'
            },
            {
                key: 'email',
                label: 'Email:'
            },
            {
                key: 'phone_number',
                label: 'Phone Number:'
            },
            {
                key: 'address',
                label: 'Address:'
            },
            {
                key: 'occupation',
                label: 'Occupation:'
            },
            {
                key: 'employer',
                label: 'Employer:'
            },
            {
                key: 'monthly_income',
                label: 'Monthly Income:'
            }
        ], 'No guardian details found.', val => {
            guardianOK = val;
        });

        // Request
        fetchDetails('get_requests.php', 'request-details', [{
                key: 'student_id',
                label: 'Student ID:'
            },
            {
                key: 'loan_amount',
                label: 'Loan amount requested:'
            },
            {
                key: 'enrollment_status',
                label: 'Enrollment Status:'
            },
            {
                key: 'grade_level',
                label: 'Grade Level:'
            },
            {
                key: 'payment_term',
                label: 'Payment Term:'
            },
            {
                key: 'course',
                label: 'Course:'
            },
            {
                key: 'general_weighted_average',
                label: 'General Weighted Average:'
            },
            {
                key: 'payment_schedule',
                label: 'Payment Schedule:'
            }
        ], 'No request details found.', val => {
            requestOK = val;
        });

        function handleAction(action) {
            if (!userId) return;
            let api = action === 'approve' ?
                'approve_requests.php' : 'reject_requests.php';
            fetch(api, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `id=${encodeURIComponent(userId)}`
                })
                .then(response => response.text())
                .then(msg => {
                    document.getElementById('action-msg').className = action === 'approve' ? 'success' : 'error';
                    document.getElementById('action-msg').textContent = msg;
                    document.getElementById('approveBtn').disabled = true;
                    document.getElementById('rejectBtn').disabled = true;
                })
                .catch(err => {
                    document.getElementById('action-msg').className = 'error';
                    document.getElementById('action-msg').textContent = err;
                });
        }
    </script>
</body>

</html>