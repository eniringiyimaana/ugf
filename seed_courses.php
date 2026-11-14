<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
$db = Database::getInstance();

function insertCourse($db, $data) {
    $exists = $db->fetch("SELECT id FROM courses WHERE title = ?", [$data['title']]);
    if ($exists) {
        echo "Course '{$data['title']}' already exists (ID: {$exists['id']})<br>";
        return $exists['id'];
    }
    $course_id = $db->insert('courses', $data);
    echo "Created course: {$data['title']} (ID: $course_id)<br>";
    return $course_id;
}

function insertModule($db, $course_id, $data) {
    $data['course_id'] = $course_id;
    $data['is_published'] = 1;
    $module_id = $db->insert('modules', $data);
    echo "  -> Module: {$data['title']} (ID: $module_id)<br>";
    return $module_id;
}

function insertAssessment($db, $course_id, $data) {
    $data['course_id'] = $course_id;
    $data['is_published'] = 1;
    $assessment_id = $db->insert('assessments', $data);
    echo "  -> Assessment: {$data['title']} (ID: $assessment_id)<br>";
    return $assessment_id;
}

function insertQuestion($db, $assessment_id, $question_text, $type, $options_json, $correct_answer, $points, $sort_order) {
    $db->insert('questions', [
        'assessment_id' => $assessment_id,
        'question_text' => $question_text,
        'question_type' => $type,
        'options' => $options_json,
        'correct_answer' => $correct_answer,
        'points' => $points,
        'sort_order' => $sort_order
    ]);
}

try {
    echo "=== Seeding Dummy Courses ===<br><br>";

    // ===== COURSE 1: Data Management for NGOs =====
    $course1_id = insertCourse($db, [
        'title' => 'Data Management for NGOs',
        'code' => 'DM-NGO-101',
        'description' => 'Learn best practices for collecting, storing, analyzing and reporting data in a non-profit environment. Covers data protection, GDPR compliance, using spreadsheets effectively, and creating impactful data reports for donors.',
        'short_description' => 'Essential data handling skills for NGO staff',
        'category_id' => 2,
        'instructor_id' => 4,
        'status' => 'published',
        'difficulty' => 'intermediate',
        'duration_hours' => 8,
        'is_featured' => 1,
        'passing_score' => 70,
        'learning_objectives' => "• Understand data protection principles and GDPR\n• Use spreadsheets for NGO data management\n• Create effective data reports\n• Visualize data for stakeholders",
        'retake_allowed' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);

    insertModule($db, $course1_id, [
        'title' => 'Module 1: Introduction to Data Management',
        'description' => 'Why data matters for NGOs',
        'content' => 'Learn why proper data management is critical for NGOs. This module covers the fundamentals of data collection, storage, and the importance of data quality in reporting to donors and stakeholders.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 1,
        'duration_minutes' => 20
    ]);

    insertModule($db, $course1_id, [
        'title' => 'Module 2: Data Protection & GDPR',
        'description' => 'Protecting beneficiary data',
        'content' => 'Learn about GDPR compliance, the importance of informed consent, data minimization, and secure storage of personal data. Includes practical exercises for creating privacy policies.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 2,
        'duration_minutes' => 25
    ]);

    insertModule($db, $course1_id, [
        'title' => 'Module 3: Data Visualization & Reporting',
        'description' => 'Turning data into impact stories',
        'content' => 'Learn how to create compelling data stories using charts, dashboards, and infographics to report impact to donors and stakeholders.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 3,
        'duration_minutes' => 20
    ]);

    $assess1 = insertAssessment($db, $course1_id, [
        'title' => 'Data Management Fundamentals Quiz',
        'description' => 'Test your knowledge on data management principles',
        'type' => 'quiz',
        'time_limit_minutes' => 15,
        'passing_score' => 70,
        'max_attempts' => 3,
        'due_date' => null
    ]);

    insertQuestion($db, $assess1, 'What does GDPR stand for?', 'multiple_choice', '["General Data Protection Regulation", "Global Data Privacy Rules", "General Digital Privacy Regulation", "Governed Data Protection Rights"]', '0', 2, 1);
    insertQuestion($db, $assess1, 'Data minimization means collecting only data that is necessary.', 'true_false', '["True","False"]', '0', 1, 2);
    insertQuestion($db, $assess1, 'Which of the following is a key principle of data quality?', 'multiple_choice', '["Accuracy","Haste","Redundancy","Ambiguity"]', '0', 2, 3);
    insertQuestion($db, $assess1, 'Name three types of data visualization tools commonly used in reporting.', 'short_answer', null, 'Charts, Dashboards, Infographics', 2, 4);

    // ===== COURSE 2: Project Proposal Writing =====
    $course2_id = insertCourse($db, [
        'title' => 'Project Proposal Writing',
        'code' => 'PROP-201',
        'description' => 'Master the art of writing winning grant proposals. This hands-on course covers identifying donor priorities, writing logical frameworks, budgeting, and crafting compelling narratives that secure funding.',
        'short_description' => 'Write proposals that win funding',
        'category_id' => 4,
        'instructor_id' => 4,
        'status' => 'published',
        'difficulty' => 'intermediate',
        'duration_hours' => 10,
        'is_featured' => 1,
        'passing_score' => 70,
        'learning_objectives' => '• Understand donor requirements\n• Write logical frameworks\n• Design realistic project budgets\n• Craft compelling narratives',
        'retake_allowed' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);

    insertModule($db, $course2_id, [
        'title' => 'Module 1: Understanding Donor Requirements',
        'description' => 'What donors look for',
        'content' => 'Learn how to research potential donors, understand their funding priorities, and align your proposal with their strategic goals.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 1,
        'duration_minutes' => 30
    ]);

    insertModule($db, $course2_id, [
        'title' => 'Module 2: Logical Framework Approach',
        'description' => 'Building your project skeleton',
        'content' => 'The logical framework (logframe) is the backbone of any good proposal. Learn the four levels: goal, purpose, outcomes, and activities.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 2,
        'duration_minutes' => 25
    ]);

    insertModule($db, $course2_id, [
        'title' => 'Module 3: Budget Development',
        'description' => 'Budgeting for success',
        'content' => 'Learn how to create a realistic and comprehensive budget that follows grant guidelines within the available budget.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 3,
        'duration_minutes' => 20
    ]);

    $assess2 = insertAssessment($db, $course2_id, [
        'title' => 'Project Proposal Mastery Quiz',
        'description' => 'Test your project proposal writing knowledge',
        'type' => 'quiz',
        'time_limit_minutes' => 20,
        'passing_score' => 70,
        'max_attempts' => 3,
        'due_date' => null
    ]);

    insertQuestion($db, $assess2, 'What is the first step in writing a project proposal?', 'multiple_choice', '["Research the donor","Write the budget","Hire a writer","Submit immediately"]', '0', 1, 1);
    insertQuestion($db, $assess2, 'A logical framework includes goals, purpose, outcomes and activities.', 'true_false', '["True","False"]', '0', 1, 2);
    insertQuestion($db, $assess2, 'What is a SMART objective?', 'short_answer', null, 'Specific, Measurable, Achievable, Relevant, and Time-bound', 2, 3);
    insertQuestion($db, $assess2, 'Which budget line refers to activity implementation costs?', 'multiple_choice', '["Personnel costs","Activity costs","Procurement costs","Administrative costs"]', '1', 1, 4);

    // ===== COURSE 3: NGO Fundraising Essentials =====
    $course3_id = insertCourse($db, [
        'title' => 'NGO Fundraising Essentials',
        'code' => 'FR-301',
        'description' => 'Discover modern fundraising strategies for nonprofits: major donor cultivation, corporate partnerships, crowdfunding, and events. Build a sustainable fundraising mix for your organization.',
        'short_description' => 'Modern fundraising strategies that work',
        'category_id' => 6,
        'instructor_id' => 4,
        'status' => 'published',
        'difficulty' => 'beginner',
        'duration_hours' => 6,
        'is_featured' => 0,
        'passing_score' => 60,
        'learning_objectives' => '• Understand different fundraising channels\n• Build a donor cultivation plan\n• Design effective campaigns\n• Measure fundraising success',
        'retake_allowed' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);

    insertModule($db, $course3_id, [
        'title' => 'Module 1: Fundraising Channels',
        'description' => 'Find the right channels',
        'content' => 'Overview of all fundraising channels: grants, corporate partnerships, individual giving, digital campaigns, and events.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 1,
        'duration_minutes' => 20
    ]);

    insertModule($db, $course3_id, [
        'title' => 'Module 2: Donor Cultivation',
        'description' => 'Building long-term donor relationships',
        'content' => 'Learn about the donor journey: identification, cultivation, solicitation and stewardship. Practical strategies for building lasting relationships.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 2,
        'duration_minutes' => 20
    ]);

    $assess3 = insertAssessment($db, $course3_id, [
        'title' => 'Fundraising Fundamentals Quiz',
        'description' => 'Test your fundraising knowledge',
        'type' => 'quiz',
        'time_limit_minutes' => 10,
        'passing_score' => 60,
        'max_attempts' => 3,
        'due_date' => null
    ]);

    insertQuestion($db, $assess3, 'Which of the following is NOT a common fundraising channel?', 'multiple_choice', '["Corporate partnerships","Government grants","Internal displacement","Individual donations"]', '2', 1, 1);
    insertQuestion($db, $assess3, 'Donor cultivation should stop once a gift is received.', 'true_false', '["True","False"]', '1', 1, 2);
    insertQuestion($db, $assess3, 'What is the most important element of a successful fundraising campaign?', 'short_answer', null, 'Strategy', 1, 3);

    // ===== COURSE 4: Volunteer Management & Leadership =====
    $course4_id = insertCourse($db, [
        'title' => 'Volunteer Management & Leadership',
        'code' => 'VOL-401',
        'description' => 'Develop the skills you need to recruit, train, motivate, and retain volunteers. Covers effective engagement and creating rewarding volunteer experiences.',
        'short_description' => 'Build and lead successful volunteer teams',
        'category_id' => 1,
        'instructor_id' => 4,
        'status' => 'published',
        'difficulty' => 'beginner',
        'duration_hours' => 5,
        'is_featured' => 0,
        'passing_score' => 60,
        'learning_objectives' => '• Recruit and onboard volunteers\n• Create volunteer engagement plans\n• Lead diverse teams\n• Retain volunteers effectively',
        'retake_allowed' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);

    insertModule($db, $course4_id, [
        'title' => 'Module 1: Recruiting & Onboarding Volunteers',
        'description' => 'Smart recruitment strategies',
        'content' => 'Learn how to create effective volunteer role descriptions, reach diverse communities, and the onboarding process with proper training.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 1,
        'duration_minutes' => 15
    ]);

    insertModule($db, $course4_id, [
        'title' => 'Module 2: Leadership & Motivation Techniques',
        'description' => 'Inspire your volunteers',
        'content' => 'Discover leadership styles that work with volunteers - from transformational leadership to servant leadership. Keep your team empowered and motivated.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 2,
        'duration_minutes' => 20
    ]);

    $assess4 = insertAssessment($db, $course4_id, [
        'title' => 'Volunteer Leadership Quiz',
        'description' => 'How well can you lead volunteers?',
        'type' => 'quiz',
        'time_limit_minutes' => 15,
        'passing_score' => 60,
        'max_attempts' => 3,
        'due_date' => null
    ]);

    insertQuestion($db, $assess4, 'What is the first stage of the volunteer lifecycle?', 'multiple_choice', '["Recruitment","Retention","Recognition","Retirement"]', '0', 1, 1);
    insertQuestion($db, $assess4, 'Servant leadership prioritizes the growth of the team members.', 'true_false', '["True","False"]', '0', 1, 2);

    // ===== COURSE 5: First Aid & Safety Essentials =====
    $course5_id = insertCourse($db, [
        'title' => 'First Aid & Safety Essentials',
        'code' => 'SAF-501',
        'description' => 'Practical training for community health awareness. Covers basic first aid, emergency response procedures, injury prevention, and workplace safety for NGO staff.',
        'short_description' => 'Basic emergency preparedness for field work',
        'category_id' => 5,
        'instructor_id' => 4,
        'status' => 'published',
        'difficulty' => 'beginner',
        'duration_hours' => 4,
        'is_featured' => 0,
        'passing_score' => 60,
        'learning_objectives' => '• Handle common injuries\n• Respond to emergencies\n• Ensure workplace safety\n• Implement first aid basics',
        'retake_allowed' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);

    insertModule($db, $course5_id, [
        'title' => 'Module 1: Basic First Aid',
        'description' => 'Essential first aid skills',
        'content' => 'Learn how to respond to common injuries including CPR basics, treating wounds, burns, and recognizing danger signs. Make your workspace and community safer.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 1,
        'duration_minutes' => 20
    ]);

    insertModule($db, $course5_id, [
        'title' => 'Module 2: Emergency Response & Safety',
        'description' => 'Be prepared for emergencies',
        'content' => 'Emergency preparedness, evacuation procedures, safety audits, hazard identification and effective incident reporting for organizations.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 2,
        'duration_minutes' => 15
    ]);

    $assess5 = insertAssessment($db, $course5_id, [
        'title' => 'First Aid & Safety Quiz',
        'description' => 'Test your first aid knowledge',
        'type' => 'quiz',
        'time_limit_minutes' => 10,
        'passing_score' => 60,
        'max_attempts' => 3,
        'due_date' => null
    ]);

    insertQuestion($db, $assess5, 'What does CPR stand for?', 'multiple_choice', '["Cardiopulmonary Resuscitation","Central Pulse Rate","Critical Patient Recovery","Cardiac Patient Restart"]', '0', 1, 1);
    insertQuestion($db, $assess5, 'The first step in an emergency is to stop and check the scene for safety.', 'true_false', '["True","False"]', '0', 1, 2);

    // ===== COURSE 6: Effective Communication in the Workplace =====
    $course6_id = insertCourse($db, [
        'title' => 'Effective Communication in the Workplace',
        'code' => 'COMM-601',
        'description' => 'Improve workplace communication skills for professionals and teams: active listening, non-verbal communication, conflict resolution, and professional writing.',
        'short_description' => 'Better communication, better teams',
        'category_id' => 3,
        'instructor_id' => 4,
        'status' => 'published',
        'difficulty' => 'intermediate',
        'duration_hours' => 7,
        'is_featured' => 0,
        'passing_score' => 70,
        'learning_objectives' => '• Use active listening techniques\n• Give constructive feedback\n• Resolve conflicts effectively\n• Communicate in writing with impact',
        'retake_allowed' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);

    insertModule($db, $course6_id, [
        'title' => 'Module 1: Active Listening & Feedback',
        'description' => 'Listen, understand, respond',
        'content' => 'Learn about active listening, giving feedback, understanding semantics, and techniques to improve professional conversations.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 1,
        'duration_minutes' => 20
    ]);

    insertModule($db, $course6_id, [
        'title' => 'Module 2: Conflict Resolution',
        'description' => 'Turn conflicts into opportunities',
        'content' => 'Identify conflict types, learn the five conflict-handling styles from accommodating to collaborating, and techniques to prevent escalation.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 2,
        'duration_minutes' => 25
    ]);

    insertModule($db, $course6_id, [
        'title' => 'Module 3: Professional Writing & Presentations',
        'description' => 'Communicate and impress',
        'content' => 'Write impactful emails, reports, and proposals. Includes presentation skills like creating powerful slide decks and engaging your audience.',
        'video_url' => '',
        'document_path' => '',
        'sort_order' => 3,
        'duration_minutes' => 15
    ]);

    $assess6 = insertAssessment($db, $course6_id, [
        'title' => 'Communication Skills Assessment',
        'description' => 'Test what you learned about communication',
        'type' => 'quiz',
        'time_limit_minutes' => 15,
        'passing_score' => 70,
        'max_attempts' => 3,
        'due_date' => null
    ]);

    insertQuestion($db, $assess6, 'Which of the following is an active listening skill?', 'multiple_choice', '["Interrupting the speaker","Paraphrasing the message","Checking your phone","Thinking about your reply"]', '1', 1, 1);
    insertQuestion($db, $assess6, 'Feedback should focus on the person, not the behavior.', 'true_false', '["True","False"]', '1', 1, 2);
    insertQuestion($db, $assess6, 'Give an example of a common workplace acronym.', 'short_answer', null, 'CEO, KPI, FYI', 1, 3);
    insertQuestion($db, $assess6, 'Which conflict resolution style is best when the issue is trivial?', 'multiple_choice', '["Competing","Collaborating","Avoiding","Compromising"]', '2', 1, 4);

    // ===== Enroll existing users in the new courses for testing =====
    $users = $db->fetchAll("SELECT id, role FROM users WHERE status = 'active'");
    $all_course_ids = [$course1_id, $course2_id, $course3_id, $course4_id, $course5_id, $course6_id];
    
    echo "\n=== Enrolling users in courses for testing ===\n";
    foreach ($users as $user) {
        $num_to_enroll = 2 + (($user['id'] % 3));
        $courses_to_enroll = array_slice($all_course_ids, 0, $num_to_enroll);
        foreach ($courses_to_enroll as $cid) {
            $exists = $db->fetch("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?", [$user['id'], $cid]);
            if (!$exists) {
                $db->insert('enrollments', [
                    'user_id' => $user['id'],
                    'course_id' => $cid,
                    'status' => 'in_progress',
                    'progress_percent' => 15,
                    'enrolled_at' => date('Y-m-d H:i:s')
                ]);
                echo "  Enrolled user {$user['id']} in course {$cid}\n";
            }
        }
    }

    echo "\n=== All dummy courses created successfully! ===\n";
    echo "Courses: Data Management, Project Proposal Writing, Fundraising, Volunteer Management, First Aid, Communication.\n";
    echo "Visit the platform to browse them.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>