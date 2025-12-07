<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Assistant – HRMS</title>
    <link rel="stylesheet" href="{{ asset('css/assistant.css') }}">
</head>

<body class="assistant-page">

<div class="assistant-container">

    <!-- LEFT: Chat Area -->
    <section class="chat-section">

        <!-- Chat Header -->
        <header class="chat-header">
            <div class="chat-title">
                <h2>HRMS Assistant</h2>
                <p>Your intelligent HR helper</p>
            </div>
        </header>

        <!-- Welcome Section -->
        <div class="assistant-welcome">
            <h3>How can I assist you today?</h3>
            <div class="quick-actions">
                <button onclick="window.location='/admin/dashboard'">Open Dashboard</button>
                <button onclick="window.location='/admin/recruitment'">Recruitment</button>
                <button onclick="window.location='/admin/training'">Training</button>
                <button onclick="window.location='/admin/appraisal'">Appraisal</button>
                <button onclick="window.location='/admin/onboarding'">Onboarding</button>
            </div>
        </div>

        <!-- Chat Window -->
        <div class="chat-window">
            <div class="chat-messages">
                <!-- AI example message -->
                <div class="msg ai-msg">
                    <div class="msg-bubble">
                        Welcome to the HRMS Assistant. Select an action on the right or ask a question.
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Row -->
        <form class="chat-input-row" method="POST">
            @csrf
            <input type="text" name="message" placeholder="Ask something about HR…" required>
            <button type="submit">Send</button>
        </form>

    </section>

    <!-- RIGHT: Sidebar -->
    <aside class="right-sidebar">

        <div class="sidebar-card">
            <h4>Quick Navigation</h4>
            <button onclick="window.location='/admin/dashboard'">Dashboard</button>
            <button onclick="window.location='/admin/profile'">My Profile</button>
            <button onclick="window.location='/admin/recruitment'">Recruitment</button>
            <button onclick="window.location='/admin/training'">Training</button>
            <button onclick="window.location='/admin/appraisal'">Performance</button>
            <button onclick="window.location='/admin/onboarding'">Onboarding</button>
        </div>

        <div class="sidebar-card">
            <h4>HR Knowledge Base</h4>
            <ul>
                <li>Leave Policies</li>
                <li>Onboarding Process</li>
                <li>Performance Evaluation</li>
                <li>Training Requirements</li>
                <li>HR Compliance Rules</li>
            </ul>
        </div>

        <div class="sidebar-card">
            <h4>System Assistant</h4>
            <p>This assistant only provides factual HRMS information and internal policy guidance.</p>
        </div>

    </aside>

</div>

</body>
</html>
