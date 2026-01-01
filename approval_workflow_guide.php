<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Approval Workflow - Rastanman University SMS</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { border-left: 4px solid #28a745; }
        .info { border-left: 4px solid #17a2b8; }
        .warning { border-left: 4px solid #ffc107; }
        .step { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 20px; border-radius: 10px; margin: 15px 0; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .feature-card { background: #f8f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #007bff; }
        .btn { display: inline-block; padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 5px; color: white; }
        .btn-primary { background: #007bff; }
        .btn-success { background: #28a745; }
        .btn-warning { background: #ffc107; color: #212529; }
    </style>
</head>
<body>
    <h1>📋 Complete Registration Approval Workflow</h1>
    <p><strong>Rastanman University Student Management System</strong></p>

    <div class="box success">
        <h3>🎯 How the Approval System Works</h3>
        <p>The registration approval system ensures that only verified users can access the system. Here's the complete workflow:</p>
    </div>

    <div class="step">
        <h3>Step 1: User Registration</h3>
        <p><strong>What happens:</strong> New users fill out the registration form</p>
        <ul>
            <li>✅ User provides personal information (name, email, phone)</li>
            <li>✅ User creates username and password</li>
            <li>✅ User selects role (Student or Teacher)</li>
            <li>✅ User provides role-specific information (department, year, etc.)</li>
            <li>✅ Account is created with status "pending"</li>
            <li>✅ User receives confirmation message</li>
        </ul>
    </div>

    <div class="step">
        <h3>Step 2: Admin Notification</h3>
        <p><strong>What happens:</strong> Admin is notified of new registration</p>
        <ul>
            <li>🔔 New registration appears in admin dashboard</li>
            <li>📊 Statistics show pending approval count</li>
            <li>📝 Activity log records the registration</li>
            <li>⏰ Admin can see registration date and time</li>
        </ul>
    </div>

    <div class="step">
        <h3>Step 3: Admin Review</h3>
        <p><strong>What happens:</strong> Admin reviews the registration details</p>
        <ul>
            <li>👀 Admin sees all user information</li>
            <li>🔍 Admin can verify email, phone, department</li>
            <li>📋 Admin checks if information is complete and valid</li>
            <li>💬 Admin can send messages to the user if needed</li>
        </ul>
    </div>

    <div class="step">
        <h3>Step 4: Approval Decision</h3>
        <p><strong>Admin has three options:</strong></p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
            <div style="background: rgba(40, 167, 69, 0.2); padding: 15px; border-radius: 8px;">
                <h4 style="color: #28a745; margin: 0 0 10px 0;">✅ APPROVE</h4>
                <p style="margin: 0; font-size: 14px;">User can now log in and access their dashboard</p>
            </div>
            <div style="background: rgba(220, 53, 69, 0.2); padding: 15px; border-radius: 8px;">
                <h4 style="color: #dc3545; margin: 0 0 10px 0;">❌ REJECT</h4>
                <p style="margin: 0; font-size: 14px;">Registration is denied with optional reason</p>
            </div>
            <div style="background: rgba(0, 123, 255, 0.2); padding: 15px; border-radius: 8px;">
                <h4 style="color: #007bff; margin: 0 0 10px 0;">💬 MESSAGE</h4>
                <p style="margin: 0; font-size: 14px;">Send notification to request more information</p>
            </div>
        </div>
    </div>

    <div class="step">
        <h3>Step 5: User Notification</h3>
        <p><strong>What happens:</strong> User is informed of the decision</p>
        <ul>
            <li>✅ <strong>If Approved:</strong> User can log in immediately</li>
            <li>❌ <strong>If Rejected:</strong> User sees rejection message on login</li>
            <li>💬 <strong>If Messaged:</strong> User receives notification in their dashboard</li>
        </ul>
    </div>

    <div class="box info">
        <h3>🔧 Admin Tools & Features</h3>
        <div class="feature-grid">
            <div class="feature-card">
                <h4>📊 Dashboard Statistics</h4>
                <ul>
                    <li>Pending approvals count</li>
                    <li>Active users count</li>
                    <li>Inactive users count</li>
                    <li>Total users count</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <h4>👥 User Management</h4>
                <ul>
                    <li>View all user details</li>
                    <li>Change user status</li>
                    <li>Delete user accounts</li>
                    <li>Send notifications</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <h4>📝 Activity Logging</h4>
                <ul>
                    <li>Track all registrations</li>
                    <li>Log approval/rejection actions</li>
                    <li>Monitor admin activities</li>
                    <li>Audit trail for security</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <h4>🔔 Notification System</h4>
                <ul>
                    <li>Send messages to users</li>
                    <li>Automated status updates</li>
                    <li>Real-time notifications</li>
                    <li>Message history tracking</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="box warning">
        <h3>⚠️ Important Admin Guidelines</h3>
        <ul>
            <li><strong>Verify Information:</strong> Check that email addresses and phone numbers are valid</li>
            <li><strong>Department Matching:</strong> Ensure students/teachers are assigned to correct departments</li>
            <li><strong>Security Check:</strong> Look for suspicious or fake registrations</li>
            <li><strong>Communication:</strong> Use the message feature to request clarification when needed</li>
            <li><strong>Documentation:</strong> Rejection reasons help maintain records</li>
        </ul>
    </div>

    <div class="box success">
        <h3>🚀 How to Use the Approval System</h3>
        <ol>
            <li><strong>Access Admin Panel:</strong> Login as admin and go to User Management</li>
            <li><strong>Check Pending:</strong> Look for users with "Pending" status (highlighted in yellow)</li>
            <li><strong>Review Details:</strong> Check user information, department, role</li>
            <li><strong>Make Decision:</strong> Approve, reject, or send message</li>
            <li><strong>Monitor Activity:</strong> Check recent activity log for audit trail</li>
        </ol>
    </div>

    <div class="box info">
        <h3>🔗 Quick Access Links</h3>
        <div style="text-align: center;">
            <a href="emergency_fix.php" class="btn btn-warning">🔧 Setup Database First</a>
            <a href="admin/user_management.php" class="btn btn-primary">👨‍💼 Admin User Management</a>
            <a href="register.php" class="btn btn-success">📝 Test Registration</a>
            <a href="index.php" class="btn btn-primary">🏠 Login Page</a>
        </div>
    </div>

    <div class="box success">
        <h3>✅ System Benefits</h3>
        <ul>
            <li>🔒 <strong>Security:</strong> Only verified users can access the system</li>
            <li>📊 <strong>Control:</strong> Admin has full oversight of user registrations</li>
            <li>📝 <strong>Audit Trail:</strong> All actions are logged for accountability</li>
            <li>💬 <strong>Communication:</strong> Direct messaging between admin and users</li>
            <li>⚡ <strong>Efficiency:</strong> Streamlined approval process</li>
            <li>📈 <strong>Analytics:</strong> Real-time statistics and reporting</li>
        </ul>
    </div>
</body>
</html>