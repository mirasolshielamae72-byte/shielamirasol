<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance Tracker</title>
    <style>
        :root {
            --primary: #3498db;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #f5f5f5;
            --dark: #333;
            --gray: #95a5a6;
            --math-color: #3498db;
            --science-color: #2ecc71;
            --english-color: #9b59b6;
            --history-color: #e74c3c;
            --geography-color: #f39c12;
            --art-color: #e67e22;
            --pe-color: #1abc9c;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%232c3e50"/><path d="M30,30 L70,30 L70,70 L30,70 Z" fill="none" stroke="%233498db" stroke-width="2"/><circle cx="50" cy="50" r="20" fill="none" stroke="%23e74c3c" stroke-width="2"/><line x1="10" y1="10" x2="90" y2="90" stroke="%232ecc71" stroke-width="2"/><line x1="90" y1="10" x2="10" y2="90" stroke="%23f39c12" stroke-width="2"/></svg>');
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background-color: rgba(255, 255, 255, 0.95);
            color: var(--primary);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        h1 {
            font-size: 1.8rem;
            background: linear-gradient(45deg, var(--primary), #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .date-display {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .logout-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .logout-btn:hover {
            background: #2980b9;
        }
        
        .auth-container {
            max-width: 400px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            backdrop-filter: blur(10px);
        }
        
        .auth-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .auth-tab {
            padding: 10px 20px;
            cursor: pointer;
            flex: 1;
            text-align: center;
            transition: all 0.3s;
        }
        
        .auth-tab.active {
            border-bottom: 3px solid var(--primary);
            color: var(--primary);
            font-weight: 500;
        }
        
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
        }
        
        .user-type-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .user-type-btn {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .user-type-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .tabs {
            display: flex;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tab {
            padding: 12px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            flex: 1;
        }
        
        .tab.active {
            background-color: var(--primary);
            color: white;
        }
        
        .tab:hover:not(.active) {
            background-color: var(--light);
        }
        
        .tab-content {
            display: none;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            backdrop-filter: blur(5px);
        }
        
        .tab-content.active {
            display: block;
        }
        
        .student-list {
            margin-top: 20px;
        }
        
        .student-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s;
        }
        
        .student-item:hover {
            background-color: var(--light);
        }
        
        .student-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .student-id {
            font-weight: bold;
            color: var(--gray);
        }
        
        .attendance-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-present {
            background-color: var(--success);
            color: white;
        }
        
        .btn-absent {
            background-color: var(--danger);
            color: white;
        }
        
        .btn-late {
            background-color: var(--warning);
            color: white;
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .attendance-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-present {
            background-color: var(--success);
            color: white;
        }
        
        .status-absent {
            background-color: var(--danger);
            color: white;
        }
        
        .status-late {
            background-color: var(--warning);
            color: white;
        }
        
        .status-not-marked {
            background-color: var(--gray);
            color: white;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-secondary {
            background-color: var(--gray);
            color: white;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-present {
            color: var(--success);
        }
        
        .stat-absent {
            color: var(--danger);
        }
        
        .stat-late {
            color: var(--warning);
        }
        
        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .history-table th, .history-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .history-table th {
            background-color: var(--light);
            font-weight: 600;
        }
        
        .history-table tr:hover {
            background-color: var(--light);
        }
        
        .export-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        
        .student-dashboard {
            text-align: center;
            padding: 30px;
        }
        
        .student-info-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin: 20px auto;
            max-width: 500px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .attendance-marking {
            margin-top: 20px;
        }
        
        .attendance-btn {
            padding: 12px 25px;
            font-size: 1.1rem;
            margin: 0 10px;
        }
        
        .today-status {
            margin-top: 20px;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .time-display {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 5px;
        }
        
        .attendance-settings {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .settings-row {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .settings-group {
            flex: 1;
        }
        
        .subject-tag {
            display: inline-block;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-right: 5px;
            font-weight: bold;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
            border: 1px solid rgba(0,0,0,0.1);
        }
        
        .subject-math {
            background-color: var(--math-color);
        }
        
        .subject-science {
            background-color: var(--science-color);
        }
        
        .subject-english {
            background-color: var(--english-color);
        }
        
        .subject-history {
            background-color: var(--history-color);
        }
        
        .subject-geography {
            background-color: var(--geography-color);
        }
        
        .subject-art {
            background-color: var(--art-color);
        }
        
        .subject-pe {
            background-color: var(--pe-color);
        }
        
        .subject-selector {
            margin-bottom: 20px;
        }
        
        .subject-list {
            margin-top: 20px;
        }
        
        .subject-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s;
        }
        
        .subject-item:hover {
            background-color: var(--light);
        }
        
        /* Add these new styles for edit student functionality */
        .edit-subjects-btn {
            background-color: var(--warning);
            color: white;
            margin-left: 10px;
        }
        
        .edit-subjects-form {
            background: var(--light);
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .subjects-checkbox-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        
        .subject-checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* New styles for attendance history with image */
        .history-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .history-image-container {
            width: 100%;
            height: 200px;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .history-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background: linear-gradient(45deg, #3498db, #2ecc71, #e74c3c, #f39c12);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .history-table-container {
            overflow-x: auto;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: var(--gray);
        }
        
        .no-data-icon {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .search-box {
            margin-bottom: 20px;
        }
        
        .search-box input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
            font-size: 1rem;
        }

        .bulk-assign-section {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        /* NEW: Active subject indicator */
        .active-subject-indicator {
            background: var(--success);
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-weight: bold;
            display: inline-block;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 10px;
            }
            
            .attendance-actions {
                flex-direction: column;
            }
            
            .student-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .settings-row {
                flex-direction: column;
            }
            
            .subjects-checkbox-container {
                grid-template-columns: 1fr;
            }
            
            .history-image-container {
                height: 150px;
            }
            
            .history-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Login/Register Section -->
    <div id="authSection" class="auth-container">
        <div class="auth-tabs">
            <div class="auth-tab active" data-form="login">Login</div>
            <div class="auth-tab" data-form="register">Register</div>
        </div>
        
        <div class="user-type-selector">
            <div class="user-type-btn active" data-type="teacher">Teacher</div>
            <div class="user-type-btn" data-type="student">Student</div>
        </div>
        
        <!-- Teacher Login Form -->
        <form id="teacherLoginForm" class="auth-form active">
            <h2>Teacher Login</h2>
            <div class="form-group">
                <label for="teacherLoginUsername">Username</label>
                <input type="text" id="teacherLoginUsername" required>
            </div>
            <div class="form-group">
                <label for="teacherLoginPassword">Password</label>
                <input type="password" id="teacherLoginPassword" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>
        
        <!-- Student Login Form -->
        <form id="studentLoginForm" class="auth-form">
            <h2>Student Login</h2>
            <div class="form-group">
                <label for="studentLoginId">Student ID</label>
                <input type="text" id="studentLoginId" required>
            </div>
            <div class="form-group">
                <label for="studentLoginPassword">Password</label>
                <input type="password" id="studentLoginPassword" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>
        
        <!-- Teacher Register Form -->
        <form id="teacherRegisterForm" class="auth-form">
            <h2>Teacher Registration</h2>
            <div class="form-group">
                <label for="teacherRegisterName">Your Name</label>
                <input type="text" id="teacherRegisterName" required>
            </div>
            <div class="form-group">
                <label for="teacherRegisterUsername">Username</label>
                <input type="text" id="teacherRegisterUsername" required>
            </div>
            <div class="form-group">
                <label for="teacherRegisterPassword">Password</label>
                <input type="password" id="teacherRegisterPassword" required>
            </div>
            <div class="form-group">
                <label for="teacherConfirmPassword">Confirm Password</label>
                <input type="password" id="teacherConfirmPassword" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </form>
        
        <!-- Student Register Form -->
        <form id="studentRegisterForm" class="auth-form">
            <h2>Student Registration</h2>
            <div class="form-group">
                <label for="studentRegisterName">Your Name</label>
                <input type="text" id="studentRegisterName" required>
            </div>
            <div class="form-group">
                <label for="studentRegisterId">Student ID</label>
                <input type="text" id="studentRegisterId" required>
            </div>
            <div class="form-group">
                <label for="studentRegisterPassword">Password</label>
                <input type="password" id="studentRegisterPassword" required>
            </div>
            <div class="form-group">
                <label for="studentConfirmPassword">Confirm Password</label>
                <input type="password" id="studentConfirmPassword" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </form>
    </div>
    
    <!-- Teacher Application (Initially Hidden) -->
    <div id="teacherAppSection" style="display: none;">
        <header>
            <div class="container">
                <div class="header-content">
                    <h1>Student Attendance Tracker</h1>
                    <div class="user-info">
                        <span class="user-name" id="teacherName">Teacher</span>
                        <button class="logout-btn" id="teacherLogoutBtn">Logout</button>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="container">
            <div class="date-display" id="currentDate">Loading date...</div>
            
            <div class="tabs">
                <div class="tab active" data-tab="attendance">Take Attendance</div>
                <div class="tab" data-tab="students">Manage Students</div>
                <div class="tab" data-tab="subjects">Manage Subjects</div>
                <div class="tab" data-tab="history">Attendance History</div>
                <div class="tab" data-tab="stats">Statistics</div>
                <div class="tab" data-tab="settings">Settings</div>
            </div>
            
            <!-- Attendance Tab -->
            <div class="tab-content active" id="attendance">
                <h2>Today's Attendance</h2>
                <div class="attendance-settings">
                    <h3>Attendance Settings</h3>
                    <div class="settings-row">
                        <div class="settings-group">
                            <label for="attendanceStartTime">Attendance Start Time</label>
                            <input type="time" id="attendanceStartTime" value="08:00">
                        </div>
                        <div class="settings-group">
                            <label for="attendanceEndTime">Attendance End Time</label>
                            <input type="time" id="attendanceEndTime" value="08:30">
                        </div>
                    </div>
                    <div class="settings-row">
                        <div class="settings-group">
                            <label for="lateThreshold">Late After (minutes)</label>
                            <input type="number" id="lateThreshold" value="15" min="1">
                        </div>
                        <div class="settings-group">
                            <label for="attendanceSubject">Select Subject</label>
                            <select id="attendanceSubject">
                                <!-- Subjects will be populated here -->
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-primary" id="saveSettings">Save Settings</button>
                </div>
                
                <div class="student-list" id="attendanceList">
                    <!-- Student list will be populated here -->
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary" id="saveAttendance">Save Attendance</button>
                    <button class="btn btn-secondary" id="markAllPresent">Mark All Present</button>
                </div>
            </div>
            
            <!-- Students Tab -->
            <div class="tab-content" id="students">
                <h2>Manage Students</h2>
                
                <!-- Bulk Subject Assignment Section -->
                <div class="bulk-assign-section">
                    <h3>Bulk Subject Assignment</h3>
                    <div class="form-group">
                        <label>Assign Subjects to All Students</label>
                        <div class="subjects-checkbox-container" id="bulkSubjectsCheckbox">
                            <!-- Subjects checkboxes will be populated here -->
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-primary" id="assignAllSubjects">Assign to All Students</button>
                    </div>
                </div>
                
                <form id="addStudentForm">
                    <div class="form-group">
                        <label for="studentName">Student Name</label>
                        <input type="text" id="studentName" required>
                    </div>
                    <div class="form-group">
                        <label for="studentId">Student ID</label>
                        <input type="text" id="studentId" required>
                    </div>
                    <div class="form-group">
                        <label>Assign Subjects</label>
                        <div class="subjects-checkbox-container" id="studentSubjectsCheckbox">
                            <!-- Subjects checkboxes will be populated here -->
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Student</button>
                    </div>
                </form>
                
                <div class="student-list" id="studentList">
                    <!-- Student list will be populated here -->
                </div>
            </div>
            
            <!-- Subjects Tab -->
            <div class="tab-content" id="subjects">
                <h2>Manage Subjects</h2>
                <form id="addSubjectForm">
                    <div class="form-group">
                        <label for="subjectName">Subject Name</label>
                        <input type="text" id="subjectName" required>
                    </div>
                    <div class="form-group">
                        <label for="subjectCode">Subject Code</label>
                        <input type="text" id="subjectCode" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add Subject</button>
                    </div>
                </form>
                
                <div class="subject-list" id="subjectList">
                    <!-- Subject list will be populated here -->
                </div>
            </div>
            
            <!-- History Tab -->
            <div class="tab-content" id="history">
                <div class="history-container">
                    <div class="history-header">
                        <h2>Attendance History</h2>
                        <div class="form-actions">
                            <button class="btn btn-primary" id="exportHistory">Export as CSV</button>
                        </div>
                    </div>
                    
                    <div class="history-image-container">
                        <div class="history-image">
                            📊 Attendance Records
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="historyDate">Select Date</label>
                        <input type="date" id="historyDate">
                    </div>
                    <div class="form-group">
                        <label for="historySubject">Filter by Subject</label>
                        <select id="historySubject">
                            <option value="">All Subjects</option>
                            <!-- Subjects will be populated here -->
                        </select>
                    </div>
                    
                    <div class="search-box">
                        <input type="text" id="historySearch" placeholder="Search by student name or ID...">
                    </div>
                    
                    <div class="history-table-container">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody id="historyTableBody">
                                <!-- History data will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Statistics Tab -->
            <div class="tab-content" id="stats">
                <h2>Attendance Statistics</h2>
                <div class="stats-container">
                    <div class="stat-card">
                        <h3>Total Students</h3>
                        <div class="stat-value" id="totalStudents">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Present Today</h3>
                        <div class="stat-value stat-present" id="presentToday">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Absent Today</h3>
                        <div class="stat-value stat-absent" id="absentToday">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Late Today</h3>
                        <div class="stat-value stat-late" id="lateToday">0</div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="statsDateRange">Date Range</label>
                    <select id="statsDateRange">
                        <option value="week">Last 7 Days</option>
                        <option value="month">Last 30 Days</option>
                        <option value="all">All Time</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="statsSubject">Filter by Subject</label>
                    <select id="statsSubject">
                        <option value="">All Subjects</option>
                        <!-- Subjects will be populated here -->
                    </select>
                </div>
                <div class="export-actions">
                    <button class="btn btn-primary" id="exportStats">Export Statistics</button>
                </div>
            </div>
            
            <!-- Settings Tab -->
            <div class="tab-content" id="settings">
                <h2>System Settings</h2>
                <div class="attendance-settings">
                    <h3>Attendance Timing</h3>
                    <div class="settings-row">
                        <div class="settings-group">
                            <label for="globalStartTime">Attendance Start Time</label>
                            <input type="time" id="globalStartTime" value="08:00">
                        </div>
                        <div class="settings-group">
                            <label for="globalEndTime">Attendance End Time</label>
                            <input type="time" id="globalEndTime" value="08:30">
                        </div>
                    </div>
                    <div class="settings-row">
                        <div class="settings-group">
                            <label for="globalLateThreshold">Late Threshold (minutes)</label>
                            <input type="number" id="globalLateThreshold" value="15" min="1">
                        </div>
                    </div>
                    <button class="btn btn-primary" id="saveGlobalSettings">Save Settings</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Student Application (Initially Hidden) -->
    <div id="studentAppSection" style="display: none;">
        <header>
            <div class="container">
                <div class="header-content">
                    <h1>Student Attendance Portal</h1>
                    <div class="user-info">
                        <span class="user-name" id="studentName">Student</span>
                        <button class="logout-btn" id="studentLogoutBtn">Logout</button>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="container">
            <div class="date-display" id="studentCurrentDate">Loading date...</div>
            
            <div class="student-dashboard">
                <div class="student-info-card">
                    <h2>Welcome, <span id="displayStudentName">Student</span>!</h2>
                    <p>Student ID: <strong id="displayStudentId">N/A</strong></p>
                    
                    <div class="attendance-marking">
                        <h3>Mark Your Attendance for Today</h3>
                        <p><small>Attendance window: <span id="attendanceWindow">08:00 - 08:30</span></small></p>
                        
                        <!-- NEW: Active subject indicator -->
                        <div id="activeSubjectIndicator" class="active-subject-indicator" style="display: none;">
                            Active Subject: <span id="activeSubjectName">None</span>
                        </div>
                        
                        <div class="form-actions">
                            <button class="btn btn-primary attendance-btn" id="markPresent">Mark Present</button>
                        </div>
                    </div>
                    
                    <div class="today-status" id="todayStatus">
                        <!-- Today's status will be displayed here -->
                    </div>
                </div>
                
                <div class="tab-content active">
                    <div class="history-container">
                        <h2>Your Attendance History</h2>
                        
                        <div class="history-image-container">
                            <div class="history-image">
                                📚 Your Learning Journey
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="studentHistorySubject">Filter by Subject</label>
                            <select id="studentHistorySubject">
                                <option value="">All Subjects</option>
                                <!-- Subjects will be populated here -->
                            </select>
                        </div>
                        
                        <div class="history-table-container">
                            <table class="history-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody id="studentHistoryTableBody">
                                    <!-- Student history will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // User management
        let currentUser = null;
        let currentUserType = null;
        let teachers = JSON.parse(localStorage.getItem('attendanceTeachers')) || [];
        let students = JSON.parse(localStorage.getItem('attendanceStudents')) || [];
        let subjects = JSON.parse(localStorage.getItem('attendanceSubjects')) || [];
        let attendanceRecords = JSON.parse(localStorage.getItem('attendanceRecords')) || {};
        
        // NEW: Track the currently active subject for attendance
        let activeAttendanceSubject = localStorage.getItem('activeAttendanceSubject') || '';
        
        // Initialize with some default subjects if none exist
        if (subjects.length === 0) {
            subjects = [
                { id: '1', name: 'Mathematics', code: 'MATH', color: 'math' },
                { id: '2', name: 'Science', code: 'SCI', color: 'science' },
                { id: '3', name: 'English', code: 'ENG', color: 'english' },
                { id: '4', name: 'History', code: 'HIST', color: 'history' },
                { id: '5', name: 'Geography', code: 'GEO', color: 'geography' },
                { id: '6', name: 'Art', code: 'ART', color: 'art' },
                { id: '7', name: 'Physical Education', code: 'PE', color: 'pe' }
            ];
            localStorage.setItem('attendanceSubjects', JSON.stringify(subjects));
        }
        
        // Attendance settings with defaults
        let attendanceSettings = JSON.parse(localStorage.getItem('attendanceSettings')) || {
            startTime: "08:00",
            endTime: "08:30",
            lateThreshold: 15 // minutes
        };
        
        // Initialize the app
        document.addEventListener('DOMContentLoaded', function() {
            // Check if user is already logged in
            const savedUser = localStorage.getItem('currentUser');
            const savedUserType = localStorage.getItem('currentUserType');
            
            if (savedUser && savedUserType) {
                currentUser = JSON.parse(savedUser);
                currentUserType = savedUserType;
                showApp();
            } else {
                showAuth();
            }
            
            // Set up event listeners
            setupEventListeners();
            loadSettings();
        });
        
        function setupEventListeners() {
            // Auth tab switching
            document.querySelectorAll('.auth-tab').forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs and forms
                    document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
                    
                    // Add active class to clicked tab and corresponding forms
                    this.classList.add('active');
                    const formType = this.getAttribute('data-form');
                    
                    if (currentUserType === 'teacher') {
                        document.getElementById('teacher' + formType.charAt(0).toUpperCase() + formType.slice(1) + 'Form').classList.add('active');
                    } else {
                        document.getElementById('student' + formType.charAt(0).toUpperCase() + formType.slice(1) + 'Form').classList.add('active');
                    }
                });
            });
            
            // User type switching
            document.querySelectorAll('.user-type-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.user-type-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    currentUserType = this.getAttribute('data-type');
                    
                    // Show appropriate forms
                    document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
                    
                    if (currentUserType === 'teacher') {
                        document.getElementById('teacherLoginForm').classList.add('active');
                    } else {
                        document.getElementById('studentLoginForm').classList.add('active');
                    }
                });
            });
            
            // Teacher login form
            document.getElementById('teacherLoginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const username = document.getElementById('teacherLoginUsername').value;
                const password = document.getElementById('teacherLoginPassword').value;
                
                loginTeacher(username, password);
            });
            
            // Student login form
            document.getElementById('studentLoginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const studentId = document.getElementById('studentLoginId').value;
                const password = document.getElementById('studentLoginPassword').value;
                
                loginStudent(studentId, password);
            });
            
            // Teacher register form
            document.getElementById('teacherRegisterForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const name = document.getElementById('teacherRegisterName').value;
                const username = document.getElementById('teacherRegisterUsername').value;
                const password = document.getElementById('teacherRegisterPassword').value;
                const confirmPassword = document.getElementById('teacherConfirmPassword').value;
                
                if (password !== confirmPassword) {
                    alert('Passwords do not match!');
                    return;
                }
                
                registerTeacher(name, username, password);
            });
            
            // Student register form
            document.getElementById('studentRegisterForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const name = document.getElementById('studentRegisterName').value;
                const studentId = document.getElementById('studentRegisterId').value;
                const password = document.getElementById('studentRegisterPassword').value;
                const confirmPassword = document.getElementById('studentConfirmPassword').value;
                
                if (password !== confirmPassword) {
                    alert('Passwords do not match!');
                    return;
                }
                
                registerStudent(name, studentId, password);
            });
        }
        
        function setupTeacherEventListeners() {
            // Logout button
            const teacherLogoutBtn = document.getElementById('teacherLogoutBtn');
            if (teacherLogoutBtn) {
                teacherLogoutBtn.addEventListener('click', logoutUser);
            }
            
            // Main app tab switching (teacher)
            document.querySelectorAll('.tab').forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs and contents
                    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked tab and corresponding content
                    this.classList.add('active');
                    const tabId = this.getAttribute('data-tab');
                    const tabContent = document.getElementById(tabId);
                    if (tabContent) {
                        tabContent.classList.add('active');
                        
                        // Refresh data if needed
                        if (tabId === 'stats') {
                            updateStatistics();
                        } else if (tabId === 'history') {
                            renderHistoryTable();
                        } else if (tabId === 'settings') {
                            loadSettings();
                        } else if (tabId === 'students') {
                            renderStudentList();
                            populateSubjectCheckboxes();
                            populateBulkSubjectCheckboxes();
                        } else if (tabId === 'attendance') {
                            renderAttendanceList();
                        } else if (tabId === 'subjects') {
                            renderSubjectList();
                        }
                    }
                });
            });
            
            // Add student form
            const addStudentForm = document.getElementById('addStudentForm');
            if (addStudentForm) {
                addStudentForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const name = document.getElementById('studentName').value;
                    const id = document.getElementById('studentId').value;
                    
                    // Get selected subjects from checkboxes
                    const selectedSubjects = [];
                    document.querySelectorAll('#studentSubjectsCheckbox input[type="checkbox"]:checked').forEach(checkbox => {
                        selectedSubjects.push(checkbox.value);
                    });
                    
                    // Check if student ID already exists
                    if (students.some(student => student.id === id)) {
                        alert('Student ID already exists!');
                        return;
                    }
                    
                    addStudent(id, name, selectedSubjects);
                    this.reset();
                    
                    // Uncheck all checkboxes
                    document.querySelectorAll('#studentSubjectsCheckbox input[type="checkbox"]').forEach(checkbox => {
                        checkbox.checked = false;
                    });
                });
            }
            
            // Add subject form
            const addSubjectForm = document.getElementById('addSubjectForm');
            if (addSubjectForm) {
                addSubjectForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const name = document.getElementById('subjectName').value;
                    const code = document.getElementById('subjectCode').value;
                    
                    // Check if subject code already exists
                    if (subjects.some(subject => subject.code === code)) {
                        alert('Subject code already exists!');
                        return;
                    }
                    
                    addSubject(name, code);
                    this.reset();
                });
            }
            
            // Bulk assign subjects to all students
            const assignAllSubjectsBtn = document.getElementById('assignAllSubjects');
            if (assignAllSubjectsBtn) {
                assignAllSubjectsBtn.addEventListener('click', assignSubjectsToAllStudents);
            }
            
            // Save attendance
            const saveAttendanceBtn = document.getElementById('saveAttendance');
            if (saveAttendanceBtn) {
                saveAttendanceBtn.addEventListener('click', saveAttendance);
            }
            
            // Mark all present
            const markAllPresentBtn = document.getElementById('markAllPresent');
            if (markAllPresentBtn) {
                markAllPresentBtn.addEventListener('click', markAllPresent);
            }
            
            // History date change
            const historyDateInput = document.getElementById('historyDate');
            if (historyDateInput) {
                historyDateInput.addEventListener('change', renderHistoryTable);
            }
            
            // History subject change
            const historySubjectInput = document.getElementById('historySubject');
            if (historySubjectInput) {
                historySubjectInput.addEventListener('change', renderHistoryTable);
            }
            
            // History search
            const historySearchInput = document.getElementById('historySearch');
            if (historySearchInput) {
                historySearchInput.addEventListener('input', renderHistoryTable);
            }
            
            // Export buttons
            const exportHistoryBtn = document.getElementById('exportHistory');
            if (exportHistoryBtn) {
                exportHistoryBtn.addEventListener('click', exportHistory);
            }
            
            const exportStatsBtn = document.getElementById('exportStats');
            if (exportStatsBtn) {
                exportStatsBtn.addEventListener('click', exportStatistics);
            }
            
            // Settings buttons
            const saveSettingsBtn = document.getElementById('saveSettings');
            if (saveSettingsBtn) {
                saveSettingsBtn.addEventListener('click', saveAttendanceSettings);
            }
            
            const saveGlobalSettingsBtn = document.getElementById('saveGlobalSettings');
            if (saveGlobalSettingsBtn) {
                saveGlobalSettingsBtn.addEventListener('click', saveGlobalSettings);
            }
            
            // NEW: Attendance subject change - set active subject
            const attendanceSubjectInput = document.getElementById('attendanceSubject');
            if (attendanceSubjectInput) {
                attendanceSubjectInput.addEventListener('change', function() {
                    activeAttendanceSubject = this.value;
                    localStorage.setItem('activeAttendanceSubject', activeAttendanceSubject);
                    renderAttendanceList();
                });
            }
            
            // Stats subject change
            const statsSubjectInput = document.getElementById('statsSubject');
            if (statsSubjectInput) {
                statsSubjectInput.addEventListener('change', updateStatistics);
            }
        }
        
        function setupStudentEventListeners() {
            // Logout button
            const studentLogoutBtn = document.getElementById('studentLogoutBtn');
            if (studentLogoutBtn) {
                studentLogoutBtn.addEventListener('click', logoutUser);
            }
            
            // Student attendance buttons
            const markPresentBtn = document.getElementById('markPresent');
            if (markPresentBtn) {
                markPresentBtn.addEventListener('click', markStudentAttendance);
            }
            
            // Student history subject change
            const studentHistorySubjectInput = document.getElementById('studentHistorySubject');
            if (studentHistorySubjectInput) {
                studentHistorySubjectInput.addEventListener('change', renderStudentHistory);
            }
        }
        
        function loadSettings() {
            // Load settings into form fields
            const attendanceStartTime = document.getElementById('attendanceStartTime');
            const attendanceEndTime = document.getElementById('attendanceEndTime');
            const lateThreshold = document.getElementById('lateThreshold');
            const globalStartTime = document.getElementById('globalStartTime');
            const globalEndTime = document.getElementById('globalEndTime');
            const globalLateThreshold = document.getElementById('globalLateThreshold');
            const attendanceWindow = document.getElementById('attendanceWindow');
            
            if (attendanceStartTime) attendanceStartTime.value = attendanceSettings.startTime;
            if (attendanceEndTime) attendanceEndTime.value = attendanceSettings.endTime;
            if (lateThreshold) lateThreshold.value = attendanceSettings.lateThreshold;
            
            if (globalStartTime) globalStartTime.value = attendanceSettings.startTime;
            if (globalEndTime) globalEndTime.value = attendanceSettings.endTime;
            if (globalLateThreshold) globalLateThreshold.value = attendanceSettings.lateThreshold;
            
            // Update student view
            if (attendanceWindow) {
                attendanceWindow.textContent = 
                    `${attendanceSettings.startTime} - ${attendanceSettings.endTime}`;
            }
            
            // Populate subject dropdowns
            populateSubjectDropdowns();
            
            // NEW: Set active subject in dropdown if available
            if (activeAttendanceSubject) {
                const attendanceSubjectInput = document.getElementById('attendanceSubject');
                if (attendanceSubjectInput) {
                    attendanceSubjectInput.value = activeAttendanceSubject;
                }
            }
        }
        
        function populateSubjectDropdowns() {
            // Teacher dropdowns
            const attendanceSubject = document.getElementById('attendanceSubject');
            const historySubject = document.getElementById('historySubject');
            const statsSubject = document.getElementById('statsSubject');
            
            // Student dropdowns
            const studentHistorySubject = document.getElementById('studentHistorySubject');
            
            // Clear existing options
            [attendanceSubject, historySubject, statsSubject, studentHistorySubject].forEach(dropdown => {
                if (dropdown) {
                    dropdown.innerHTML = '';
                    
                    // Add default options
                    if (dropdown === attendanceSubject) {
                        const defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.textContent = 'Select a subject';
                        dropdown.appendChild(defaultOption);
                    } else {
                        const defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.textContent = 'All Subjects';
                        dropdown.appendChild(defaultOption);
                    }
                    
                    // Add subject options
                    subjects.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject.id;
                        option.textContent = `${subject.name} (${subject.code})`;
                        dropdown.appendChild(option);
                    });
                }
            });
        }
        
        function populateSubjectCheckboxes() {
            const studentSubjectsCheckbox = document.getElementById('studentSubjectsCheckbox');
            if (!studentSubjectsCheckbox) return;
            
            studentSubjectsCheckbox.innerHTML = '';
            
            subjects.forEach(subject => {
                const checkboxItem = document.createElement('div');
                checkboxItem.className = 'subject-checkbox-item';
                
                checkboxItem.innerHTML = `
                    <input type="checkbox" id="subject-${subject.id}" value="${subject.id}">
                    <label for="subject-${subject.id}">${subject.name} (${subject.code})</label>
                `;
                
                studentSubjectsCheckbox.appendChild(checkboxItem);
            });
        }
        
        function populateBulkSubjectCheckboxes() {
            const bulkSubjectsCheckbox = document.getElementById('bulkSubjectsCheckbox');
            if (!bulkSubjectsCheckbox) return;
            
            bulkSubjectsCheckbox.innerHTML = '';
            
            subjects.forEach(subject => {
                const checkboxItem = document.createElement('div');
                checkboxItem.className = 'subject-checkbox-item';
                
                checkboxItem.innerHTML = `
                    <input type="checkbox" id="bulk-subject-${subject.id}" value="${subject.id}">
                    <label for="bulk-subject-${subject.id}">${subject.name} (${subject.code})</label>
                `;
                
                bulkSubjectsCheckbox.appendChild(checkboxItem);
            });
        }
        
        function saveAttendanceSettings() {
            const attendanceStartTime = document.getElementById('attendanceStartTime');
            const attendanceEndTime = document.getElementById('attendanceEndTime');
            const lateThreshold = document.getElementById('lateThreshold');
            const attendanceWindow = document.getElementById('attendanceWindow');
            
            if (attendanceStartTime && attendanceEndTime && lateThreshold) {
                attendanceSettings.startTime = attendanceStartTime.value;
                attendanceSettings.endTime = attendanceEndTime.value;
                attendanceSettings.lateThreshold = parseInt(lateThreshold.value);
                
                localStorage.setItem('attendanceSettings', JSON.stringify(attendanceSettings));
                alert('Attendance settings saved!');
                
                // Update student view
                if (attendanceWindow) {
                    attendanceWindow.textContent = 
                        `${attendanceSettings.startTime} - ${attendanceSettings.endTime}`;
                }
            }
        }
        
        function saveGlobalSettings() {
            const globalStartTime = document.getElementById('globalStartTime');
            const globalEndTime = document.getElementById('globalEndTime');
            const globalLateThreshold = document.getElementById('globalLateThreshold');
            
            if (globalStartTime && globalEndTime && globalLateThreshold) {
                attendanceSettings.startTime = globalStartTime.value;
                attendanceSettings.endTime = globalEndTime.value;
                attendanceSettings.lateThreshold = parseInt(globalLateThreshold.value);
                
                localStorage.setItem('attendanceSettings', JSON.stringify(attendanceSettings));
                alert('System settings saved!');
                
                // Update all views
                loadSettings();
            }
        }
        
        function loginTeacher(username, password) {
            const teacher = teachers.find(t => t.username === username && t.password === password);
            
            if (teacher) {
                currentUser = teacher;
                currentUserType = 'teacher';
                localStorage.setItem('currentUser', JSON.stringify(currentUser));
                localStorage.setItem('currentUserType', currentUserType);
                showApp();
            } else {
                alert('Invalid username or password!');
            }
        }
        
        function loginStudent(studentId, password) {
            // FIX: Update student data from localStorage before checking login
            students = JSON.parse(localStorage.getItem('attendanceStudents')) || [];
            const student = students.find(s => s.id === studentId && s.password === password);
            
            if (student) {
                currentUser = student;
                currentUserType = 'student';
                localStorage.setItem('currentUser', JSON.stringify(currentUser));
                localStorage.setItem('currentUserType', currentUserType);
                showApp();
            } else {
                alert('Invalid student ID or password!');
            }
        }
        
        function registerTeacher(name, username, password) {
            // Check if username already exists
            if (teachers.some(t => t.username === username)) {
                alert('Username already exists!');
                return;
            }
            
            const newTeacher = {
                name: name,
                username: username,
                password: password
            };
            
            teachers.push(newTeacher);
            localStorage.setItem('attendanceTeachers', JSON.stringify(teachers));
            
            currentUser = newTeacher;
            currentUserType = 'teacher';
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
            localStorage.setItem('currentUserType', currentUserType);
            showApp();
        }
        
        function registerStudent(name, studentId, password) {
            // Check if student ID already exists
            if (students.some(s => s.id === studentId)) {
                alert('Student ID already exists!');
                return;
            }
            
            // NEW FIX: Students start with NO subjects - only teachers can assign subjects
            const newStudent = {
                name: name,
                id: studentId,
                password: password,
                subjects: [] // Empty array - no subjects assigned by default
            };
            
            students.push(newStudent);
            localStorage.setItem('attendanceStudents', JSON.stringify(students));
            
            currentUser = newStudent;
            currentUserType = 'student';
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
            localStorage.setItem('currentUserType', currentUserType);
            showApp();
            
            alert(`Welcome ${name}! A teacher will assign subjects to you.`);
        }
        
        function logoutUser() {
            currentUser = null;
            currentUserType = null;
            localStorage.removeItem('currentUser');
            localStorage.removeItem('currentUserType');
            showAuth();
        }
        
        function showAuth() {
            document.getElementById('authSection').style.display = 'block';
            document.getElementById('teacherAppSection').style.display = 'none';
            document.getElementById('studentAppSection').style.display = 'none';
        }
        
        function showApp() {
            document.getElementById('authSection').style.display = 'none';
            
            if (currentUserType === 'teacher') {
                document.getElementById('teacherAppSection').style.display = 'block';
                document.getElementById('studentAppSection').style.display = 'none';
                
                // Set current date
                const now = new Date();
                const currentDateElement = document.getElementById('currentDate');
                if (currentDateElement) {
                    currentDateElement.textContent = now.toLocaleDateString('en-US', { 
                        weekday: 'long', 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric' 
                    });
                }
                
                // Set today's date as default for history
                const historyDateInput = document.getElementById('historyDate');
                if (historyDateInput) {
                    historyDateInput.valueAsDate = now;
                }
                
                // Update teacher name
                const teacherNameElement = document.getElementById('teacherName');
                if (teacherNameElement) {
                    teacherNameElement.textContent = currentUser.name;
                }
                
                // Setup teacher event listeners
                setupTeacherEventListeners();
                
                // Initialize UI
                renderStudentList();
                renderSubjectList();
                renderAttendanceList();
                updateStatistics();
                populateSubjectCheckboxes();
                populateBulkSubjectCheckboxes();
            } else {
                document.getElementById('teacherAppSection').style.display = 'none';
                document.getElementById('studentAppSection').style.display = 'block';
                
                // Set current date
                const now = new Date();
                const studentCurrentDateElement = document.getElementById('studentCurrentDate');
                if (studentCurrentDateElement) {
                    studentCurrentDateElement.textContent = now.toLocaleDateString('en-US', { 
                        weekday: 'long', 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric' 
                    });
                }
                
                // Update student info
                const studentNameElement = document.getElementById('studentName');
                const displayStudentNameElement = document.getElementById('displayStudentName');
                const displayStudentIdElement = document.getElementById('displayStudentId');
                
                if (studentNameElement) studentNameElement.textContent = currentUser.name;
                if (displayStudentNameElement) displayStudentNameElement.textContent = currentUser.name;
                if (displayStudentIdElement) displayStudentIdElement.textContent = currentUser.id;
                
                // Setup student event listeners
                setupStudentEventListeners();
                
                // Initialize student UI
                updateStudentStatus();
                renderStudentHistory();
                
                // NEW: Update active subject indicator for students
                updateActiveSubjectIndicator();
            }
        }
        
        function saveUserData() {
            localStorage.setItem('attendanceStudents', JSON.stringify(students));
            localStorage.setItem('attendanceSubjects', JSON.stringify(subjects));
            localStorage.setItem('attendanceRecords', JSON.stringify(attendanceRecords));
        }
        
        function renderStudentList() {
            const studentList = document.getElementById('studentList');
            if (!studentList) return;
            
            studentList.innerHTML = '';
            
            if (students.length === 0) {
                studentList.innerHTML = '<div class="no-data"><div class="no-data-icon">👥</div><p>No students registered yet</p></div>';
                return;
            }
            
            students.forEach(student => {
                const studentItem = document.createElement('div');
                studentItem.className = 'student-item';
                
                // Get subject names for display
                const subjectNames = student.subjects ? student.subjects.map(subjectId => {
                    const subject = subjects.find(s => s.id === subjectId);
                    return subject ? subject.name : 'Unknown';
                }) : [];
                
                const subjectTags = subjectNames.map(name => {
                    const subject = subjects.find(s => s.name === name);
                    const colorClass = subject ? `subject-${subject.color}` : 'subject-default';
                    return `<span class="subject-tag ${colorClass}">${name}</span>`;
                }).join('');
                
                studentItem.innerHTML = `
                    <div class="student-info">
                        <span class="student-id">${student.id}</span>
                        <span class="student-name">${student.name}</span>
                        <div>${subjectTags || '<span style="color: var(--gray);">No subjects assigned</span>'}</div>
                    </div>
                    <div>
                        <button class="btn edit-subjects-btn" data-id="${student.id}">Edit Subjects</button>
                        <button class="btn btn-danger delete-student-btn" data-id="${student.id}">Delete</button>
                    </div>
                `;
                
                // Add event listener to edit subjects button
                const editBtn = studentItem.querySelector('.edit-subjects-btn');
                editBtn.addEventListener('click', function() {
                    editStudentSubjects(this.getAttribute('data-id'));
                });
                
                // Add event listener to delete student button
                const deleteBtn = studentItem.querySelector('.delete-student-btn');
                deleteBtn.addEventListener('click', function() {
                    deleteStudent(this.getAttribute('data-id'));
                });
                
                studentList.appendChild(studentItem);
            });
        }
        
        function renderSubjectList() {
            const subjectList = document.getElementById('subjectList');
            if (!subjectList) return;
            
            subjectList.innerHTML = '';
            
            if (subjects.length === 0) {
                subjectList.innerHTML = '<div class="no-data"><div class="no-data-icon">📚</div><p>No subjects added yet</p></div>';
                return;
            }
            
            subjects.forEach(subject => {
                // Count students enrolled in this subject
                const studentCount = students.filter(student => 
                    student.subjects && student.subjects.includes(subject.id)
                ).length;
                
                const subjectItem = document.createElement('div');
                subjectItem.className = 'subject-item';
                subjectItem.innerHTML = `
                    <div class="student-info">
                        <span class="subject-tag subject-${subject.color}">${subject.name} (${subject.code})</span>
                        <span>Enrolled Students: ${studentCount}</span>
                    </div>
                    <button class="btn btn-danger" data-id="${subject.id}">Remove</button>
                `;
                
                // Add event listener to remove button
                const removeBtn = subjectItem.querySelector('.btn-danger');
                removeBtn.addEventListener('click', function() {
                    removeSubject(this.getAttribute('data-id'));
                });
                
                subjectList.appendChild(subjectItem);
            });
        }
        
        function renderAttendanceList() {
            const attendanceList = document.getElementById('attendanceList');
            if (!attendanceList) return;
            
            attendanceList.innerHTML = '';
            
            const today = getTodayDateString();
            const selectedSubject = document.getElementById('attendanceSubject').value;
            
            // Filter students by selected subject
            let filteredStudents = students;
            if (selectedSubject) {
                filteredStudents = students.filter(student => 
                    student.subjects && student.subjects.includes(selectedSubject)
                );
            }
            
            if (filteredStudents.length === 0) {
                attendanceList.innerHTML = '<div class="no-data"><div class="no-data-icon">👥</div><p>No students found for the selected subject</p></div>';
                return;
            }
            
            filteredStudents.forEach(student => {
                // Get today's status or default to null
                let todayRecord = null;
                if (attendanceRecords[today] && attendanceRecords[today][student.id]) {
                    todayRecord = attendanceRecords[today][student.id];
                }
                
                const studentItem = document.createElement('div');
                studentItem.className = 'student-item';
                
                let statusDisplay = '';
                let timeDisplay = '';
                
                if (todayRecord) {
                    statusDisplay = `<span class="attendance-status status-${todayRecord.status}">${todayRecord.status.toUpperCase()}</span>`;
                    timeDisplay = `<div class="time-display">Time: ${todayRecord.time}</div>`;
                } else {
                    statusDisplay = `<span class="attendance-status status-not-marked">NOT MARKED</span>`;
                }
                
                studentItem.innerHTML = `
                    <div class="student-info">
                        <span class="student-id">${student.id}</span>
                        <span class="student-name">${student.name}</span>
                        ${statusDisplay}
                        ${timeDisplay}
                    </div>
                    <div class="attendance-actions">
                        <button class="btn btn-present" data-id="${student.id}" data-status="present">Present</button>
                        <button class="btn btn-absent" data-id="${student.id}" data-status="absent">Absent</button>
                        <button class="btn btn-late" data-id="${student.id}" data-status="late">Late</button>
                    </div>
                `;
                
                // Add event listeners to attendance buttons
                const presentBtn = studentItem.querySelector('.btn-present');
                const absentBtn = studentItem.querySelector('.btn-absent');
                const lateBtn = studentItem.querySelector('.btn-late');
                
                presentBtn.addEventListener('click', function() {
                    markAttendance(this.getAttribute('data-id'), this.getAttribute('data-status'));
                });
                
                absentBtn.addEventListener('click', function() {
                    markAttendance(this.getAttribute('data-id'), this.getAttribute('data-status'));
                });
                
                lateBtn.addEventListener('click', function() {
                    markAttendance(this.getAttribute('data-id'), this.getAttribute('data-status'));
                });
                
                attendanceList.appendChild(studentItem);
            });
        }
        
        function renderHistoryTable() {
            const historyDate = document.getElementById('historyDate');
            const historySubject = document.getElementById('historySubject');
            const historySearch = document.getElementById('historySearch');
            const tableBody = document.getElementById('historyTableBody');
            if (!historyDate || !tableBody) return;
            
            tableBody.innerHTML = '';
            
            const searchTerm = historySearch ? historySearch.value.toLowerCase() : '';
            const selectedDate = historyDate.value;
            
            if (!selectedDate) {
                tableBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Please select a date to view attendance history</td></tr>';
                return;
            }
            
            // Get all attendance records for the selected date
            const dateRecords = attendanceRecords[selectedDate] || {};
            
            // Collect all records for the selected date
            let allRecords = [];
            
            // FIXED: Get ALL attendance records for the selected date, including those with student+subject keys
            Object.keys(dateRecords).forEach(recordKey => {
                let studentId, subjectId;
                
                // Check if this is a combined key (studentId_subjectId) or just studentId
                if (recordKey.includes('_')) {
                    [studentId, subjectId] = recordKey.split('_');
                } else {
                    studentId = recordKey;
                    subjectId = dateRecords[recordKey].subject;
                }
                
                const student = students.find(s => s.id === studentId);
                if (!student) return;
                
                const record = dateRecords[recordKey];
                
                // Filter by search term if provided
                if (searchTerm && 
                    !student.name.toLowerCase().includes(searchTerm) && 
                    !student.id.toLowerCase().includes(searchTerm)) {
                    return;
                }
                
                // If we have a subject filter, only show records for that subject
                if (historySubject && historySubject.value) {
                    if (record.subject === historySubject.value) {
                        const subject = subjects.find(s => s.id === record.subject);
                        if (!subject) return;
                        
                        allRecords.push({
                            studentId: studentId,
                            studentName: student.name,
                            subjectId: record.subject,
                            subjectName: subject.name,
                            subjectColor: subject.color,
                            status: record.status,
                            time: record.time
                        });
                    }
                } else {
                    // Show all records for all subjects
                    const subject = subjects.find(s => s.id === record.subject);
                    if (!subject) return;
                    
                    allRecords.push({
                        studentId: studentId,
                        studentName: student.name,
                        subjectId: record.subject,
                        subjectName: subject.name,
                        subjectColor: subject.color,
                        status: record.status,
                        time: record.time
                    });
                }
            });
            
            // If no records found and no specific subject filter, show all students with their subjects
            // This part shows students who haven't marked attendance yet
            if (allRecords.length === 0 && (!historySubject || !historySubject.value)) {
                students.forEach(student => {
                    // Filter by search term if provided
                    if (searchTerm && 
                        !student.name.toLowerCase().includes(searchTerm) && 
                        !student.id.toLowerCase().includes(searchTerm)) {
                        return;
                    }
                    
                    // Show all subjects the student is enrolled in
                    if (student.subjects) {
                        student.subjects.forEach(subjectId => {
                            const subject = subjects.find(s => s.id === subjectId);
                            if (!subject) return;
                            
                            allRecords.push({
                                studentId: student.id,
                                studentName: student.name,
                                subjectId: subjectId,
                                subjectName: subject.name,
                                subjectColor: subject.color,
                                status: 'not-marked',
                                time: 'N/A'
                            });
                        });
                    }
                });
            }
            
            if (allRecords.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No attendance records found matching your criteria</td></tr>';
                return;
            }
            
            // Sort records by student name for better organization
            allRecords.sort((a, b) => {
                if (a.studentName < b.studentName) return -1;
                if (a.studentName > b.studentName) return 1;
                return 0;
            });
            
            allRecords.forEach(record => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.studentId}</td>
                    <td>${record.studentName}</td>
                    <td><span class="subject-tag subject-${record.subjectColor}">${record.subjectName}</span></td>
                    <td>
                        ${record.status !== 'not-marked' ? 
                            `<span class="attendance-status status-${record.status}">${record.status.toUpperCase()}</span>` : 
                            `<span class="attendance-status status-not-marked">NOT MARKED</span>`
                        }
                    </td>
                    <td>${record.time}</td>
                `;
                tableBody.appendChild(row);
            });
        }
        
        function markAttendance(studentId, status) {
            const today = getTodayDateString();
            const now = new Date();
            const timeString = now.toTimeString().substring(0, 5); // HH:MM format
            const selectedSubject = document.getElementById('attendanceSubject').value;
            
            if (!selectedSubject) {
                alert('Please select a subject first!');
                return;
            }
            
            // Initialize today's record if it doesn't exist
            if (!attendanceRecords[today]) {
                attendanceRecords[today] = {};
            }
            
            // Update the status and time
            attendanceRecords[today][studentId] = {
                status: status,
                time: timeString,
                subject: selectedSubject
            };
            
            // Update UI
            renderAttendanceList();
            updateStatistics();
            
            // Save to localStorage
            saveUserData();
        }
        
        function markStudentAttendance() {
            const today = getTodayDateString();
            const now = new Date();
            const currentTime = now.toTimeString().substring(0, 5);
            const currentDateTime = now;
            
            // NEW: Use the active subject set by the teacher
            const selectedSubject = activeAttendanceSubject;
            
            if (!selectedSubject) {
                alert('No active subject for attendance today. Please wait for your teacher to select a subject.');
                return;
            }
            
            // Check if student is enrolled in this subject
            if (!currentUser.subjects || !currentUser.subjects.includes(selectedSubject)) {
                alert('You are not enrolled in this subject! Please contact your teacher.');
                return;
            }
            
            // Check if attendance is within allowed time
            const startTime = new Date();
            const [startHours, startMinutes] = attendanceSettings.startTime.split(':');
            startTime.setHours(parseInt(startHours), parseInt(startMinutes), 0, 0);
            
            const endTime = new Date();
            const [endHours, endMinutes] = attendanceSettings.endTime.split(':');
            endTime.setHours(parseInt(endHours), parseInt(endMinutes), 0, 0);
            
            // Check if current time is before start time
            if (currentDateTime < startTime) {
                alert(`Attendance cannot be marked yet. Please wait until ${attendanceSettings.startTime}`);
                return;
            }
            
            // Check if current time is after end time
            if (currentDateTime > endTime) {
                alert(`Attendance period has ended. The attendance window was ${attendanceSettings.startTime} to ${attendanceSettings.endTime}`);
                return;
            }
            
            // Determine status based on time
            let status = 'present';
            const lateTime = new Date(startTime.getTime() + attendanceSettings.lateThreshold * 60000);
            
            if (currentDateTime > lateTime) {
                status = 'late';
            }
            
            // Initialize today's record if it doesn't exist
            if (!attendanceRecords[today]) {
                attendanceRecords[today] = {};
            }
            
            // FIX: Allow multiple attendance records per day for different subjects
            // Create a unique key for student+subject combination
            const recordKey = `${currentUser.id}_${selectedSubject}`;
            
            // Update the status and time
            attendanceRecords[today][recordKey] = {
                status: status,
                time: currentTime,
                subject: selectedSubject,
                studentId: currentUser.id
            };
            
            // Update UI
            updateStudentStatus();
            renderStudentHistory();
            
            // Save to localStorage
            saveUserData();
            
            alert(`Attendance marked as ${status.toUpperCase()} for ${getSubjectName(selectedSubject)} at ${currentTime}!`);
        }
        
        function markAllPresent() {
            const today = getTodayDateString();
            const now = new Date();
            const timeString = now.toTimeString().substring(0, 5);
            const selectedSubject = document.getElementById('attendanceSubject').value;
            
            if (!selectedSubject) {
                alert('Please select a subject first!');
                return;
            }
            
            // Initialize today's record if it doesn't exist
            if (!attendanceRecords[today]) {
                attendanceRecords[today] = {};
            }
            
            // Filter students by selected subject
            const filteredStudents = students.filter(student => 
                student.subjects && student.subjects.includes(selectedSubject)
            );
            
            // Mark all students as present
            filteredStudents.forEach(student => {
                attendanceRecords[today][student.id] = {
                    status: 'present',
                    time: timeString,
                    subject: selectedSubject
                };
            });
            
            // Update UI
            renderAttendanceList();
            updateStatistics();
            
            // Save to localStorage
            saveUserData();
        }
        
        function saveAttendance() {
            // This is already handled by markAttendance, but we can add additional logic if needed
            alert('Attendance saved successfully!');
        }
        
        function addStudent(id, name, subjectIds) {
            // Create student account with default password
            const newStudent = {
                name: name,
                id: id,
                password: 'password123', // Default password
                subjects: subjectIds // Only assigned subjects from teacher
            };
            
            students.push(newStudent);
            renderStudentList();
            renderAttendanceList();
            updateStatistics();
            saveUserData();
            
            alert(`Student ${name} added with ID: ${id}. Default password: password123`);
        }
        
        function addSubject(name, code) {
            // Create a new subject
            const colorOptions = ['math', 'science', 'english', 'history', 'geography', 'art', 'pe'];
            const usedColors = subjects.map(s => s.color);
            const availableColors = colorOptions.filter(color => !usedColors.includes(color));
            const selectedColor = availableColors.length > 0 ? availableColors[0] : 'math';
            
            const newSubject = {
                id: Date.now().toString(), // Simple ID generation
                name: name,
                code: code,
                color: selectedColor
            };
            
            subjects.push(newSubject);
            renderSubjectList();
            populateSubjectDropdowns();
            populateSubjectCheckboxes();
            populateBulkSubjectCheckboxes();
            saveUserData();
            
            alert(`Subject ${name} (${code}) added successfully!`);
        }
        
        // NEW FUNCTION: Delete student
        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
                // Remove student from students array
                students = students.filter(student => student.id !== id);
                
                // Remove student from attendance records
                Object.keys(attendanceRecords).forEach(date => {
                    Object.keys(attendanceRecords[date]).forEach(recordKey => {
                        if (recordKey.startsWith(id + '_') || recordKey === id) {
                            delete attendanceRecords[date][recordKey];
                        }
                    });
                });
                
                // Update UI
                renderStudentList();
                renderAttendanceList();
                updateStatistics();
                
                // Save data
                saveUserData();
                
                alert('Student deleted successfully!');
            }
        }
        
        function removeSubject(id) {
            if (confirm('Are you sure you want to remove this subject?')) {
                // Check if any students are enrolled in this subject
                const studentsInSubject = students.filter(student => 
                    student.subjects && student.subjects.includes(id)
                );
                
                if (studentsInSubject.length > 0) {
                    alert('Cannot remove subject. There are students enrolled in this subject.');
                    return;
                }
                
                subjects = subjects.filter(subject => subject.id !== id);
                renderSubjectList();
                populateSubjectDropdowns();
                populateSubjectCheckboxes();
                populateBulkSubjectCheckboxes();
                saveUserData();
            }
        }
        
        // NEW FUNCTION: Assign subjects to all students
        function assignSubjectsToAllStudents() {
            // Get selected subjects from bulk checkboxes
            const selectedSubjects = [];
            document.querySelectorAll('#bulkSubjectsCheckbox input[type="checkbox"]:checked').forEach(checkbox => {
                selectedSubjects.push(checkbox.value);
            });
            
            if (selectedSubjects.length === 0) {
                alert('Please select at least one subject to assign to all students.');
                return;
            }
            
            // Assign selected subjects to all students
            students.forEach(student => {
                student.subjects = [...new Set([...(student.subjects || []), ...selectedSubjects])];
            });
            
            // Update UI and save data
            renderStudentList();
            renderAttendanceList();
            saveUserData();
            
            alert(`Successfully assigned ${selectedSubjects.length} subject(s) to all ${students.length} students!`);
        }
        
        // NEW FUNCTION: Edit student subjects
        function editStudentSubjects(studentId) {
            const student = students.find(s => s.id === studentId);
            if (!student) return;
            
            // Check if edit form already exists
            let editForm = document.querySelector(`.edit-subjects-form[data-student-id="${studentId}"]`);
            
            if (editForm) {
                // Toggle visibility
                editForm.style.display = editForm.style.display === 'none' ? 'block' : 'none';
                return;
            }
            
            // Create edit form
            editForm = document.createElement('div');
            editForm.className = 'edit-subjects-form';
            editForm.setAttribute('data-student-id', studentId);
            
            // Create subject checkboxes
            let checkboxesHTML = '<div class="subjects-checkbox-container">';
            subjects.forEach(subject => {
                const isChecked = student.subjects && student.subjects.includes(subject.id);
                checkboxesHTML += `
                    <div class="subject-checkbox-item">
                        <input type="checkbox" id="edit-subject-${subject.id}" value="${subject.id}" ${isChecked ? 'checked' : ''}>
                        <label for="edit-subject-${subject.id}">${subject.name} (${subject.code})</label>
                    </div>
                `;
            });
            checkboxesHTML += '</div>';
            
            editForm.innerHTML = `
                <h4>Edit Subjects for ${student.name}</h4>
                ${checkboxesHTML}
                <div class="form-actions">
                    <button class="btn btn-primary save-subjects-btn">Save Changes</button>
                    <button class="btn btn-secondary cancel-edit-btn">Cancel</button>
                </div>
            `;
            
            // Find the student item and append the form
            const studentItem = document.querySelector(`.student-item .btn[data-id="${studentId}"]`).closest('.student-item');
            studentItem.appendChild(editForm);
            
            // Add event listeners
            const saveBtn = editForm.querySelector('.save-subjects-btn');
            saveBtn.addEventListener('click', function() {
                saveStudentSubjects(studentId, editForm);
            });
            
            const cancelBtn = editForm.querySelector('.cancel-edit-btn');
            cancelBtn.addEventListener('click', function() {
                editForm.remove();
            });
        }
        
        // NEW FUNCTION: Save student subjects
        function saveStudentSubjects(studentId, editForm) {
            const student = students.find(s => s.id === studentId);
            if (!student) return;
            
            // Get selected subjects
            const checkboxes = editForm.querySelectorAll('input[type="checkbox"]');
            const selectedSubjects = Array.from(checkboxes)
                .filter(checkbox => checkbox.checked)
                .map(checkbox => checkbox.value);
            
            // Update student subjects
            student.subjects = selectedSubjects;
            
            // Update UI
            renderStudentList();
            renderAttendanceList();
            
            // Save data
            saveUserData();
            
            // Remove edit form
            editForm.remove();
            
            alert(`Subjects updated for ${student.name}`);
        }
        
        function updateStatistics() {
            const today = getTodayDateString();
            const selectedSubject = document.getElementById('statsSubject') ? document.getElementById('statsSubject').value : '';
            let presentCount = 0;
            let absentCount = 0;
            let lateCount = 0;
            let notMarkedCount = 0;
            
            // Filter students by subject if selected
            let filteredStudents = students;
            if (selectedSubject) {
                filteredStudents = students.filter(student => 
                    student.subjects && student.subjects.includes(selectedSubject)
                );
            }
            
            if (attendanceRecords[today]) {
                filteredStudents.forEach(student => {
                    const record = attendanceRecords[today][student.id];
                    if (record) {
                        // Filter by subject if one is selected
                        if (selectedSubject && record.subject !== selectedSubject) {
                            notMarkedCount++;
                            return;
                        }
                        
                        if (record.status === 'present') presentCount++;
                        else if (record.status === 'absent') absentCount++;
                        else if (record.status === 'late') lateCount++;
                    } else {
                        notMarkedCount++;
                    }
                });
            } else {
                notMarkedCount = filteredStudents.length;
            }
            
            const totalStudentsElement = document.getElementById('totalStudents');
            const presentTodayElement = document.getElementById('presentToday');
            const absentTodayElement = document.getElementById('absentToday');
            const lateTodayElement = document.getElementById('lateToday');
            
            if (totalStudentsElement) totalStudentsElement.textContent = filteredStudents.length;
            if (presentTodayElement) presentTodayElement.textContent = presentCount;
            if (absentTodayElement) absentTodayElement.textContent = absentCount;
            if (lateTodayElement) lateTodayElement.textContent = lateCount;
        }
        
        function updateStudentStatus() {
            const today = getTodayDateString();
            const statusElement = document.getElementById('todayStatus');
            if (!statusElement) return;
            
            // Get all attendance records for today for this student
            const todayRecords = [];
            if (attendanceRecords[today]) {
                Object.keys(attendanceRecords[today]).forEach(recordKey => {
                    const record = attendanceRecords[today][recordKey];
                    if (record.studentId === currentUser.id || recordKey.startsWith(currentUser.id + '_')) {
                        todayRecords.push(record);
                    }
                });
            }
            
            if (todayRecords.length > 0) {
                let statusHTML = "Today's Status:<br>";
                todayRecords.forEach(record => {
                    const subjectName = getSubjectName(record.subject);
                    const subject = subjects.find(s => s.id === record.subject);
                    const colorClass = subject ? `subject-${subject.color}` : '';
                    
                    statusHTML += `<span class="subject-tag ${colorClass}">${subjectName}</span>: <span class="attendance-status status-${record.status}">${record.status.toUpperCase()}</span> at ${record.time}<br>`;
                });
                statusElement.innerHTML = statusHTML;
            } else {
                statusElement.innerHTML = "Today's Status: <span class='attendance-status status-not-marked'>NOT MARKED FOR ANY SUBJECT</span>";
            }
        }
        
        // NEW FUNCTION: Update active subject indicator for students
        function updateActiveSubjectIndicator() {
            const indicator = document.getElementById('activeSubjectIndicator');
            const subjectName = document.getElementById('activeSubjectName');
            
            if (activeAttendanceSubject) {
                const subject = subjects.find(s => s.id === activeAttendanceSubject);
                if (subject) {
                    indicator.style.display = 'block';
                    subjectName.textContent = `${subject.name} (${subject.code})`;
                } else {
                    indicator.style.display = 'none';
                }
            } else {
                indicator.style.display = 'none';
            }
        }
        
        function renderStudentHistory() {
            const tableBody = document.getElementById('studentHistoryTableBody');
            const selectedSubject = document.getElementById('studentHistorySubject') ? document.getElementById('studentHistorySubject').value : '';
            if (!tableBody) return;
            
            tableBody.innerHTML = '';
            
            // Get all dates with attendance records for this student
            const studentRecords = [];
            Object.keys(attendanceRecords).forEach(date => {
                Object.keys(attendanceRecords[date]).forEach(recordKey => {
                    const record = attendanceRecords[date][recordKey];
                    // Check if this record belongs to the current student
                    if (record.studentId === currentUser.id || recordKey.startsWith(currentUser.id + '_')) {
                        // Filter by subject if one is selected
                        if (selectedSubject && record.subject !== selectedSubject) {
                            return;
                        }
                        studentRecords.push({
                            date: date,
                            record: record
                        });
                    }
                });
            });
            
            // Sort by date (newest first)
            studentRecords.sort((a, b) => new Date(b.date) - new Date(a.date));
            
            if (studentRecords.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="4" style="text-align: center;">No attendance records found</td></tr>';
                return;
            }
            
            studentRecords.forEach(item => {
                const record = item.record;
                const status = record.status;
                const time = record.time;
                const subjectName = getSubjectName(record.subject);
                const subject = subjects.find(s => s.id === record.subject);
                const colorClass = subject ? `subject-${subject.color}` : '';
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${formatDate(item.date)}</td>
                    <td><span class="subject-tag ${colorClass}">${subjectName}</span></td>
                    <td><span class="attendance-status status-${status}">${status.toUpperCase()}</span></td>
                    <td>${time}</td>
                `;
                tableBody.appendChild(row);
            });
        }
        
        function getSubjectName(subjectId) {
            const subject = subjects.find(s => s.id === subjectId);
            return subject ? subject.name : 'Unknown Subject';
        }
        
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                weekday: 'short', 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        }
        
        function exportHistory() {
            const historyDate = document.getElementById('historyDate');
            const historySubject = document.getElementById('historySubject');
            if (!historyDate) return;
            
            let csvContent = "data:text/csv;charset=utf-8,Student ID,Name,Subject,Status,Time\n";
            
            const selectedDate = historyDate.value;
            const selectedSubject = historySubject ? historySubject.value : '';
            
            if (selectedDate) {
                let recordsFound = false;
                
                // FIXED: Include all records, including those with student+subject keys
                Object.keys(attendanceRecords[selectedDate] || {}).forEach(recordKey => {
                    let studentId, subjectId;
                    
                    // Check if this is a combined key (studentId_subjectId) or just studentId
                    if (recordKey.includes('_')) {
                        [studentId, subjectId] = recordKey.split('_');
                    } else {
                        studentId = recordKey;
                        subjectId = attendanceRecords[selectedDate][recordKey].subject;
                    }
                    
                    const student = students.find(s => s.id === studentId);
                    if (!student) return;
                    
                    const record = attendanceRecords[selectedDate][recordKey];
                    
                    // Check if record matches the selected subject filter
                    if (selectedSubject && record.subject !== selectedSubject) {
                        return;
                    }
                    
                    recordsFound = true;
                    const subjectName = getSubjectName(record.subject);
                    
                    csvContent += `${studentId},${student.name},${subjectName},${record.status},${record.time}\n`;
                });
                
                if (!recordsFound) {
                    csvContent += "No attendance records for this date and subject\n";
                }
            } else {
                csvContent += "Please select a date first\n";
            }
            
            const subjectSuffix = selectedSubject ? `_${getSubjectName(selectedSubject)}` : '';
            const dateSuffix = selectedDate ? `_${selectedDate}` : '';
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `attendance${dateSuffix}${subjectSuffix}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        function exportStatistics() {
            const dateRange = document.getElementById('statsDateRange');
            const selectedSubject = document.getElementById('statsSubject') ? document.getElementById('statsSubject').value : '';
            if (!dateRange) return;
            
            let csvContent = "data:text/csv;charset=utf-8,Student ID,Name,Present Days,Absent Days,Late Days,Attendance Rate\n";
            
            // This is a simplified version - in a real app, you'd calculate based on the date range
            let filteredStudents = students;
            if (selectedSubject) {
                filteredStudents = students.filter(student => 
                    student.subjects && student.subjects.includes(selectedSubject)
                );
            }
            
            filteredStudents.forEach(student => {
                let presentDays = 0;
                let totalDays = 0;
                
                // Count attendance for each student
                Object.keys(attendanceRecords).forEach(date => {
                    // Check both student ID and student+subject keys
                    if (attendanceRecords[date][student.id]) {
                        const record = attendanceRecords[date][student.id];
                        // Filter by subject if one is selected
                        if (selectedSubject && record.subject !== selectedSubject) {
                            return;
                        }
                        
                        totalDays++;
                        if (record.status === 'present' || record.status === 'late') {
                            presentDays++;
                        }
                    }
                    
                    // Also check for student+subject keys
                    const studentSubjectKey = `${student.id}_${selectedSubject || ''}`;
                    if (selectedSubject && attendanceRecords[date][studentSubjectKey]) {
                        const record = attendanceRecords[date][studentSubjectKey];
                        totalDays++;
                        if (record.status === 'present' || record.status === 'late') {
                            presentDays++;
                        }
                    }
                });
                
                const attendanceRate = totalDays > 0 ? (presentDays / totalDays * 100).toFixed(2) : '0.00';
                const absentDays = totalDays - presentDays;
                
                csvContent += `${student.id},${student.name},${presentDays},${absentDays},0,${attendanceRate}%\n`;
            });
            
            const subjectSuffix = selectedSubject ? `_${getSubjectName(selectedSubject)}` : '';
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `attendance_stats_${dateRange.value}${subjectSuffix}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        function getTodayDateString() {
            const today = new Date();
            return today.toISOString().split('T')[0];
        }
    </script>
</body>
</html>