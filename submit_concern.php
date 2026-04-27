<?php
require_once 'auth_guard.php';

// Ensure user is a student
checkRole('student');

$current_user = getCurrentUser();

$error_message = '';
$success_message = '';
$selected_category = '';
$selected_suboption = '';
$details = '';
$preferred_datetime = '';
$consultation_reason = '';
$consultation_message = '';
$project_title = '';
$original_deadline = '';
$requested_extension_date = '';
$extension_reason = '';

$student_name = '';
$promissory_student_id = $current_user['username'];
$promissory_course = '';
$tuition_balance = '';
$promissory_reason = '';
$payment_date = '';
$contact = '';
$promissory_agree = false;

$categories = [
    'academic' => 'Academic Concern',
    'financial' => 'Financial Concern',
    'welfare' => 'Welfare Concern',
];

$suboptions = [
    'academic' => [
        'consultation' => 'Consultation',
        'extension' => 'Project Extension Request',
    ],
    'financial' => [
        'tuition' => 'Tuition Payment',
        'scholarship' => 'Scholarship or Grant',
        'aid' => 'Financial Aid Request',
        'fees' => 'Fee Dispute',
        'promissory' => 'Promissory Note',
    ],
    'welfare' => [
        'health' => 'Health Services',
        'counseling' => 'Counseling Support',
        'housing' => 'Housing Concern',
        'safety' => 'Safety Issue',
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $selected_suboption = isset($_POST['sub_option']) ? trim($_POST['sub_option']) : '';
    $details = isset($_POST['details']) ? trim($_POST['details']) : '';
    $preferred_datetime = isset($_POST['preferred_datetime']) ? trim($_POST['preferred_datetime']) : '';
    $consultation_reason = isset($_POST['consultation_reason']) ? trim($_POST['consultation_reason']) : '';
    $consultation_message = isset($_POST['consultation_message']) ? trim($_POST['consultation_message']) : '';
    $project_title = isset($_POST['project_title']) ? trim($_POST['project_title']) : '';
    $original_deadline = isset($_POST['original_deadline']) ? trim($_POST['original_deadline']) : '';
    $requested_extension_date = isset($_POST['requested_extension_date']) ? trim($_POST['requested_extension_date']) : '';
    $extension_reason = isset($_POST['extension_reason']) ? trim($_POST['extension_reason']) : '';
    $student_name = isset($_POST['student_name']) ? trim($_POST['student_name']) : '';
    $promissory_student_id = isset($_POST['promissory_student_id']) ? trim($_POST['promissory_student_id']) : $current_user['username'];
    $promissory_course = isset($_POST['promissory_course']) ? trim($_POST['promissory_course']) : '';
    $tuition_balance = isset($_POST['tuition_balance']) ? trim($_POST['tuition_balance']) : '';
    $promissory_reason = isset($_POST['promissory_reason']) ? trim($_POST['promissory_reason']) : '';
    $payment_date = isset($_POST['payment_date']) ? trim($_POST['payment_date']) : '';
    $contact = isset($_POST['contact']) ? trim($_POST['contact']) : '';
    $promissory_agree = isset($_POST['promissory_agree']);

    if (empty($selected_category) || !array_key_exists($selected_category, $categories)) {
        $error_message = 'Please choose a valid concern category.';
    } elseif (empty($selected_suboption) || !isset($suboptions[$selected_category][$selected_suboption])) {
        $error_message = 'Please choose a valid sub-category for your concern.';
    } elseif ($selected_category === 'academic' && $selected_suboption === 'consultation') {
        if (empty($preferred_datetime) || empty($consultation_reason) || empty($consultation_message)) {
            $error_message = 'Please complete all consultation request fields.';
        } else {
            $success_message = 'Your consultation request has been sent to the professor for approval or scheduling.';
        }
    } elseif ($selected_category === 'academic' && $selected_suboption === 'extension') {
        if (empty($project_title) || empty($original_deadline) || empty($requested_extension_date) || empty($extension_reason)) {
            $error_message = 'Please complete all project extension request fields.';
        } else {
            $success_message = 'Your project extension request has been submitted for review.';
        }
    } elseif ($selected_category === 'financial' && $selected_suboption === 'promissory') {
        if (empty($student_name) || empty($promissory_student_id) || empty($promissory_course) || empty($tuition_balance) || empty($promissory_reason) || empty($payment_date) || empty($contact) || !$promissory_agree) {
            $error_message = 'Please complete the promissory note form and agree to the terms before submitting.';
        } else {
            $success_message = 'Your promissory note has been prepared and submitted successfully.';
        }
    } elseif (!in_array($selected_category, ['academic']) && $selected_suboption !== 'promissory' && empty($details)) {
        $error_message = 'Please describe your concern in the details field.';
    } else {
        if (empty($success_message)) {
            $success_message = 'Your concern has been recorded successfully. Our office will review it and get back to you soon.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Concern - ConcernTrack</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>ConcernTrack</h2>
                <p class="user-role">Student Portal</p>
            </div>

            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="student_dashboard.php">
                            <span class="nav-icon">🏠</span>
                            Dashboard
                        </a>
                    </li>
                    <li class="active">
                        <a href="submit_concern.php">
                            <span class="nav-icon">📝</span>
                            Submit Concern
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">📋</span>
                            My Concerns
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">👤</span>
                            Profile
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">📊</span>
                            Reports
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <span class="user-avatar">👤</span>
                    <div class="user-details">
                        <span class="user-name"><?php echo htmlspecialchars($current_user['username']); ?></span>
                        <span class="user-email"><?php echo htmlspecialchars($current_user['email']); ?></span>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <span class="nav-icon">🚪</span>
                    Logout
                </a>
            </div>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Submit a Concern</h1>
                <p class="subtitle">Select a category and choose the sub-type that best describes your concern.</p>
            </header>

            <section class="concern-card">
                <?php if (!empty($error_message)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <div class="success-message">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <form class="concern-form" method="POST" action="submit_concern.php">
                    <div class="form-group">
                        <label for="category">Concern Category</label>
                        <select id="category" name="category" required>
                            <option value="">Choose a category</option>
                            <?php foreach ($categories as $key => $label): ?>
                                <option value="<?php echo htmlspecialchars($key); ?>" <?php echo ($selected_category === $key) ? 'selected' : ''; ?>><?php echo htmlspecialchars($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-text" id="category_error"></span>
                    </div>

                    <div class="form-group sub-options-wrapper">
                        <p class="sub-options-title">Choose a sub-category</p>

                        <?php foreach ($suboptions as $categoryKey => $options): ?>
                            <div class="sub-options-section" data-category="<?php echo htmlspecialchars($categoryKey); ?>" <?php echo ($selected_category !== $categoryKey) ? 'style="display:none"' : ''; ?>>
                                <?php foreach ($options as $optionKey => $optionLabel): ?>
                                    <label class="radio-card">
                                        <input
                                            type="radio"
                                            name="sub_option"
                                            value="<?php echo htmlspecialchars($optionKey); ?>"
                                            <?php echo ($selected_suboption === $optionKey) ? 'checked' : ''; ?>
                                            <?php echo ($selected_category === $categoryKey) ? 'required' : ''; ?>
                                        >
                                        <span class="radio-card-label"><?php echo htmlspecialchars($optionLabel); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                        <span class="error-text" id="sub_option_error"></span>
                    </div>

                    <div class="form-group" id="academic-note" style="display: none;">
                        <p class="subtitle" style="margin-bottom: 0;">Academic consultation and extension requests are reviewed by your professor. Consultation requests will be sent for approval or scheduling.</p>
                    </div>

                    <div class="form-group academic-section" id="consultation-form" style="display: none;">
                        <h3 class="sub-section-heading">Consultation Request</h3>
                        <label for="preferred_datetime">Preferred Date and Time</label>
                        <input type="datetime-local" id="preferred_datetime" name="preferred_datetime" value="<?php echo htmlspecialchars($preferred_datetime); ?>" required>
                        <span class="error-text" id="preferred_datetime_error"></span>

                        <label for="consultation_reason">Reason for Consultation</label>
                        <input type="text" id="consultation_reason" name="consultation_reason" value="<?php echo htmlspecialchars($consultation_reason); ?>" placeholder="Explain the purpose of the meeting" required>
                        <span class="error-text" id="consultation_reason_error"></span>

                        <label for="consultation_message">Message / Details</label>
                        <textarea id="consultation_message" name="consultation_message" rows="4" placeholder="Add any important notes for the professor" required><?php echo htmlspecialchars($consultation_message); ?></textarea>
                        <span class="error-text" id="consultation_message_error"></span>
                    </div>

                    <div class="form-group academic-section" id="extension-form" style="display: none;">
                        <h3 class="sub-section-heading">Project Extension Request</h3>
                        <label for="project_title">Project Title</label>
                        <input type="text" id="project_title" name="project_title" value="<?php echo htmlspecialchars($project_title); ?>" placeholder="Enter the project title" required>
                        <span class="error-text" id="project_title_error"></span>

                        <label for="original_deadline">Original Deadline</label>
                        <input type="date" id="original_deadline" name="original_deadline" value="<?php echo htmlspecialchars($original_deadline); ?>" required>
                        <span class="error-text" id="original_deadline_error"></span>

                        <label for="requested_extension_date">Requested Extension Date</label>
                        <input type="date" id="requested_extension_date" name="requested_extension_date" value="<?php echo htmlspecialchars($requested_extension_date); ?>" required>
                        <span class="error-text" id="requested_extension_date_error"></span>

                        <label for="extension_reason">Reason for Extension</label>
                        <textarea id="extension_reason" name="extension_reason" rows="4" placeholder="Explain why you need more time" required><?php echo htmlspecialchars($extension_reason); ?></textarea>
                        <span class="error-text" id="extension_reason_error"></span>
                    </div>

                    <div class="form-group financial-section" id="promissory-form" style="display: none;">
                        <h3 class="sub-section-heading">Promissory Note</h3>

                        <label for="student_name">Student Name</label>
                        <input type="text" id="student_name" name="student_name" value="<?php echo htmlspecialchars($student_name); ?>" placeholder="John Doe" required>
                        <span class="error-text" id="student_name_error"></span>

                        <label for="promissory_student_id">Student ID</label>
                        <input type="text" id="promissory_student_id" name="promissory_student_id" value="<?php echo htmlspecialchars($promissory_student_id); ?>" placeholder="2024-08-01132" required>
                        <span class="error-text" id="promissory_student_id_error"></span>

                        <label for="promissory_course">Course</label>
                        <input type="text" id="promissory_course" name="promissory_course" value="<?php echo htmlspecialchars($promissory_course); ?>" placeholder="BSIT" required>
                        <span class="error-text" id="promissory_course_error"></span>

                        <label for="tuition_balance">Tuition Balance</label>
                        <input type="text" id="tuition_balance" name="tuition_balance" value="<?php echo htmlspecialchars($tuition_balance); ?>" placeholder="₱ 25,000.00" required>
                        <span class="error-text" id="tuition_balance_error"></span>

                        <label for="promissory_reason">Reason</label>
                        <textarea id="promissory_reason" name="promissory_reason" rows="3" placeholder="Reason for requesting a promissory note" required><?php echo htmlspecialchars($promissory_reason); ?></textarea>
                        <span class="error-text" id="promissory_reason_error"></span>

                        <label for="payment_date">Payment Date</label>
                        <input type="date" id="payment_date" name="payment_date" value="<?php echo htmlspecialchars($payment_date); ?>" required>
                        <span class="error-text" id="payment_date_error"></span>

                        <label for="contact">Contact</label>
                        <input type="text" id="contact" name="contact" value="<?php echo htmlspecialchars($contact); ?>" placeholder="Email or mobile number" required>
                        <span class="error-text" id="contact_error"></span>

                        <div class="promissory-preview" id="promissory-preview">
                            <div class="promissory-note-header">
                                <div>Promissory Note</div>
                                <div><?php echo date('F j, Y'); ?></div>
                            </div>
                            <div class="promissory-document">
                                <p><strong>Student Name:</strong> <span id="preview_student_name">—</span></p>
                                <p><strong>Student ID:</strong> <span id="preview_student_id">—</span></p>
                                <p><strong>Course:</strong> <span id="preview_course">—</span></p>
                                <p><strong>Tuition Balance:</strong> <span id="preview_tuition_balance">—</span></p>
                                <p><strong>Payment Date:</strong> <span id="preview_payment_date">—</span></p>
                                <p><strong>Contact:</strong> <span id="preview_contact">—</span></p>
                                <p><strong>Reason:</strong></p>
                                <p id="preview_reason" class="promissory-reason">—</p>
                            </div>
                        </div>

                        <label class="checkbox-container">
                            <input type="checkbox" id="promissory_agree" name="promissory_agree" <?php echo $promissory_agree ? 'checked' : ''; ?>>
                            <span class="checkmark"></span>
                            I agree to the terms outlined in this promissory note.
                        </label>
                        <span class="error-text" id="promissory_agree_error"></span>
                    </div>

                    <div class="form-group" id="general-details-group" <?php echo ($selected_category === 'academic') ? 'style="display:none"' : ''; ?>>
                        <label for="details">Concern Details</label>
                        <textarea id="details" name="details" rows="5" placeholder="Describe your concern in detail" <?php echo ($selected_category === 'academic') ? '' : 'required'; ?>><?php echo htmlspecialchars($details); ?></textarea>
                        <span class="error-text" id="details_error"></span>
                    </div>

                    <button type="submit" class="login-btn">Submit Concern</button>
                </form>
            </section>
        </main>
    </div>

    <script>
        const categorySelect = document.getElementById('category');
        const subSections = document.querySelectorAll('.sub-options-section');
        const subOptionError = document.getElementById('sub_option_error');
        const academicNote = document.getElementById('academic-note');
        const consultationForm = document.getElementById('consultation-form');
        const extensionForm = document.getElementById('extension-form');
        const promissoryForm = document.getElementById('promissory-form');
        const generalDetailsGroup = document.getElementById('general-details-group');
        const concernForm = document.querySelector('.concern-form');

        const promissoryInputs = [
            'student_name',
            'promissory_student_id',
            'promissory_course',
            'tuition_balance',
            'promissory_reason',
            'payment_date',
            'contact',
        ];

        function formatDateForPreview(value) {
            if (!value) return '—';
            const date = new Date(value);
            return date.toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });
        }

        function updatePromissoryPreview() {
            document.getElementById('preview_student_name').textContent = document.getElementById('student_name').value.trim() || '—';
            document.getElementById('preview_student_id').textContent = document.getElementById('promissory_student_id').value.trim() || '—';
            document.getElementById('preview_course').textContent = document.getElementById('promissory_course').value.trim() || '—';
            document.getElementById('preview_tuition_balance').textContent = document.getElementById('tuition_balance').value.trim() || '—';
            document.getElementById('preview_payment_date').textContent = formatDateForPreview(document.getElementById('payment_date').value);
            document.getElementById('preview_contact').textContent = document.getElementById('contact').value.trim() || '—';
            document.getElementById('preview_reason').textContent = document.getElementById('promissory_reason').value.trim() || '—';
        }

        function updateSubOptions() {
            const selected = categorySelect.value;

            subSections.forEach(section => {
                if (section.dataset.category === selected) {
                    section.style.display = 'grid';
                    section.querySelectorAll('input[type=radio]').forEach(input => {
                        input.required = true;
                    });
                } else {
                    section.style.display = 'none';
                    section.querySelectorAll('input[type=radio]').forEach(input => {
                        input.required = false;
                        input.checked = false;
                    });
                }
            });

            academicNote.style.display = selected === 'academic' ? 'block' : 'none';
            generalDetailsGroup.style.display = selected === 'academic' ? 'none' : 'block';
            updateSectionVisibility();
            subOptionError.textContent = '';
        }

        function setSectionRequired(section, isRequired) {
            if (!section) return;
            section.querySelectorAll('input, textarea').forEach(input => {
                if (isRequired) {
                    input.setAttribute('required', 'required');
                } else {
                    input.removeAttribute('required');
                }
            });
        }

        function updateSectionVisibility() {
            const selectedSub = document.querySelector('.sub-options-section[style*="display: grid"] input[type="radio"]:checked');

            consultationForm.style.display = 'none';
            extensionForm.style.display = 'none';
            promissoryForm.style.display = 'none';
            setSectionRequired(consultationForm, false);
            setSectionRequired(extensionForm, false);
            setSectionRequired(promissoryForm, false);

            if (!selectedSub) {
                return;
            }

            if (selectedSub.value === 'consultation') {
                consultationForm.style.display = 'block';
                setSectionRequired(consultationForm, true);
            } else if (selectedSub.value === 'extension') {
                extensionForm.style.display = 'block';
                setSectionRequired(extensionForm, true);
            } else if (selectedSub.value === 'promissory') {
                promissoryForm.style.display = 'block';
                setSectionRequired(promissoryForm, true);
                generalDetailsGroup.style.display = 'none';
            }
        }

        function validateSectionFields(fields) {
            let valid = true;
            fields.forEach(field => {
                const input = document.getElementById(field.id);
                const error = document.getElementById(field.id + '_error');
                if (!input.value.trim()) {
                    error.textContent = field.message;
                    valid = false;
                } else {
                    error.textContent = '';
                }
            });
            return valid;
        }

        categorySelect.addEventListener('change', updateSubOptions);

        document.querySelectorAll('.sub-options-section input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', updateSectionVisibility);
        });

        promissoryInputs.forEach(id => {
            const field = document.getElementById(id);
            if (!field) return;
            field.addEventListener('input', updatePromissoryPreview);
        });

        updatePromissoryPreview();

        concernForm.addEventListener('submit', function(event) {
            let valid = true;
            document.getElementById('category_error').textContent = '';
            subOptionError.textContent = '';

            if (!categorySelect.value) {
                document.getElementById('category_error').textContent = 'Please choose a category.';
                valid = false;
            }

            const activeSection = document.querySelector('.sub-options-section[style*="display: grid"]');
            if (activeSection) {
                const selectedSub = activeSection.querySelector('input[type="radio"]:checked');
                if (!selectedSub) {
                    subOptionError.textContent = 'Please choose a sub-category.';
                    valid = false;
                } else if (selectedSub.value === 'promissory') {
                    const fields = [
                        { id: 'student_name', message: 'Student name is required.' },
                        { id: 'promissory_student_id', message: 'Student ID is required.' },
                        { id: 'promissory_course', message: 'Course is required.' },
                        { id: 'tuition_balance', message: 'Tuition balance is required.' },
                        { id: 'promissory_reason', message: 'Reason is required.' },
                        { id: 'payment_date', message: 'Payment date is required.' },
                        { id: 'contact', message: 'Contact information is required.' },
                    ];
                    valid = validateSectionFields(fields) && valid;
                    const agreeCheckbox = document.getElementById('promissory_agree');
                    const agreeError = document.getElementById('promissory_agree_error');
                    if (!agreeCheckbox.checked) {
                        agreeError.textContent = 'You must agree before submitting.';
                        valid = false;
                    } else {
                        agreeError.textContent = '';
                    }
                }
            }

            if (categorySelect.value !== 'academic') {
                const selectedSub = document.querySelector('input[name="sub_option"]:checked');
                if (!selectedSub || selectedSub.value !== 'promissory') {
                    const details = document.getElementById('details');
                    if (details && !details.value.trim()) {
                        document.getElementById('details_error').textContent = 'Please describe your concern in detail.';
                        valid = false;
                    } else if (details) {
                        document.getElementById('details_error').textContent = '';
                    }
                }
            }

            if (!valid) {
                event.preventDefault();
            }
        });

        updateSubOptions();
        updateSectionVisibility();
    </script>
</body>
</html>
