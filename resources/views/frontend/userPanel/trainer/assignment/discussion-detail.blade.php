@extends('frontend.master')

@section('title')
Assignment Discussion - {{ $assignment->title }}
@endsection

@push('style')
@include('frontend.userPanel.trainer.includes.dashboard-style')
<style>
    /* Discussion Page Specific Styles */
    .discussion-page {
        background: var(--bg-light);
        min-height: 100vh;
    }

    .page-header {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        padding: 24px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(145, 68, 255, 0.02) 0%, rgba(145, 68, 255, 0.01) 100%);
        pointer-events: none;
    }

    .page-header h1 {
        color: var(--text-primary);
        font-weight: 600;
        margin: 0;
        font-size: 1.5rem;
    }

    .page-header p {
        color: var(--text-secondary);
        margin: 0;
        font-size: 0.95rem;
    }

    .discussion-container {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 24px;
        height: calc(100vh - 200px);
        min-height: 650px;
    }

    /* Students Sidebar */
    .students-sidebar {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        padding: 20px;
        overflow-y: auto;
        position: relative;
    }

    .students-sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        border-radius: 16px;
    }

    .students-sidebar h6 {
        color: var(--text-primary);
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 2;
    }

    .students-sidebar .badge {
        background: var(--primary-color);
        color: white;
        font-size: 0.75rem;
        padding: 4px 8px;
        border-radius: 12px;
    }

    .student-item {
        padding: 12px;
        border-radius: 12px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid transparent;
        background: rgba(255, 255, 255, 0.5);
        position: relative;
        z-index: 2;
    }

    .student-item:hover {
        background: rgba(145, 68, 255, 0.05);
        border-color: rgba(145, 68, 255, 0.2);
        transform: translateY(-1px);
    }

    .student-item.active {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 12px;
        border: 2px solid rgba(255, 255, 255, 0.8);
    }

    .student-item.active .student-avatar {
        border-color: rgba(255, 255, 255, 0.9);
    }

    /* New message indicator */
    .student-item.has-new-message {
        animation: newMessagePulse 2s ease-in-out;
        border-left: 3px solid var(--primary-color);
    }

    @keyframes newMessagePulse {
        0%, 100% { background-color: rgba(255, 255, 255, 0.95); }
        50% { background-color: rgba(145, 68, 255, 0.1); }
    }

    /* New message notification */
    .new-message-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-left: 4px solid var(--primary-color);
        border-radius: 8px;
        padding: 12px 16px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: slideInRight 0.3s ease-out;
        max-width: 300px;
    }

    .new-message-notification i {
        color: var(--primary-color);
        font-size: 16px;
    }

    .new-message-notification span {
        color: var(--text-primary);
        font-size: 14px;
        font-weight: 500;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .student-info {
        flex: 1;
    }

    .student-name {
        font-weight: 600;
        margin-bottom: 4px;
        color: inherit;
        font-size: 0.9rem;
    }

    .student-info small {
        opacity: 0.8;
        font-size: 0.8rem;
        color: inherit;
    }

    .unread-indicator {
        background: var(--primary-color);
        color: white;
        padding: 2px 6px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: auto;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(145, 68, 255, 0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: 0.8;
            transform: scale(1.05);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Chat Area */
    .chat-container {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(145, 68, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(145, 68, 255, 0.08);
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .chat-content {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .chat-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(145, 68, 255, 0.01) 0%, rgba(145, 68, 255, 0.02) 100%);
        pointer-events: none;
        border-radius: 16px;
    }

    .chat-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        color: var(--text-primary);
        border-radius: 16px 16px 0 0;
        position: relative;
        z-index: 3;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        border-top: 3px solid var(--primary-color);
    }

    .chat-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 1.2rem;
        color: #333 !important;
    }

    .chat-header small {
        opacity: 1;
        font-size: 0.85rem;
        color: #666 !important;
        font-weight: 400;
    }

    .chat-header .student-avatar {
        width: 40px;
        height: 40px;
        border: 2px solid rgba(145, 68, 255, 0.2);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .chat-messages {
        flex: 1;
        padding: 16px 20px;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
        position: relative;
        z-index: 2;
        scroll-behavior: smooth;
        background: #f8f9fa;
    }

    .chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chat-messages::-webkit-scrollbar-track {
        background: rgba(145, 68, 255, 0.05);
        border-radius: 3px;
    }

    .chat-messages::-webkit-scrollbar-thumb {
        background: rgba(145, 68, 255, 0.3);
        border-radius: 3px;
    }

    .chat-messages::-webkit-scrollbar-thumb:hover {
        background: rgba(145, 68, 255, 0.5);
    }

    .message-item {
        display: flex;
        margin-bottom: 12px;
        align-items: flex-end;
        animation: fadeInUp 0.3s ease;
        width: 100%;
        clear: both;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Student messages - left aligned */
    .message-item.student-message {
        justify-content: flex-start;
    }

    /* Trainer messages - right aligned */
    .message-item.trainer-message {
        justify-content: flex-end;
    }

    .message-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
        margin: 0 8px;
    }

    .message-content {
        display: flex;
        flex-direction: column;
        max-width: 70%;
        min-width: 0;
    }

    /* Student message content - left side */
    .student-message .message-content {
        align-items: flex-start;
    }

    /* Trainer message content - right side */
    .trainer-message .message-content {
        align-items: flex-end;
    }

    .message-bubble {
        padding: 10px 14px;
        border-radius: 18px;
        position: relative;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        line-height: 1.4;
        font-size: 14px;
        max-width: 100%;
        display: inline-block;
    }

    /* Student message bubbles - left side, light background */
    .student-message .message-bubble {
        background: #f1f1f1;
        color: #333;
        border-radius: 18px 18px 18px 4px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    /* Trainer message bubbles - right side, primary color */
    .trainer-message .message-bubble {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border-radius: 18px 18px 4px 18px;
        box-shadow: 0 1px 2px rgba(145, 68, 255, 0.3);
    }

    .message-time {
        font-size: 11px;
        color: #999;
        margin-top: 2px;
        opacity: 0.8;
    }

    .student-message .message-time {
        text-align: left;
        color: #999;
    }

    .trainer-message .message-time {
        text-align: right;
        color: #999;
    }

    .chat-input {
        padding: 20px 24px;
        border-top: 1px solid rgba(145, 68, 255, 0.15);
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        border-radius: 0 0 16px 16px;
        position: relative;
        z-index: 3;
        box-shadow: 0 -2px 8px rgba(145, 68, 255, 0.08);
        flex-shrink: 0;
    }

    .input-group {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .message-input {
        flex: 1;
        padding: 12px 16px;
        border: 1px solid rgba(145, 68, 255, 0.2);
        border-radius: 25px;
        outline: none;
        font-size: 0.875rem;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .message-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(145, 68, 255, 0.1);
    }

    .send-btn {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        box-shadow: 0 2px 8px rgba(145, 68, 255, 0.2);
    }

    .send-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
    }

    .send-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .no-student-selected {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: var(--text-muted);
        text-align: center;
        flex-direction: column;
        gap: 16px;
        position: relative;
        z-index: 2;
    }

    .no-student-selected i {
        font-size: 3rem;
        opacity: 0.5;
        color: var(--primary-color);
    }

    .no-student-selected h5 {
        color: var(--text-secondary);
        font-weight: 500;
    }

    .no-student-selected p {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    /* Back Button */
    .btn-light {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(145, 68, 255, 0.2);
        color: var(--text-primary);
        padding: 8px 16px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .btn-light:hover {
        background: rgba(255, 255, 255, 1);
        border-color: var(--primary-color);
        color: var(--primary-color);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(145, 68, 255, 0.15);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .discussion-container {
            grid-template-columns: 1fr;
            height: calc(100vh - 120px);
            gap: 0;
        }

        .students-sidebar {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            z-index: 1050;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            border-radius: 0;
            padding: 60px 20px 20px;
        }

        .students-sidebar.show {
            display: block;
        }

        .chat-container {
            border-radius: 12px;
            min-height: calc(100vh - 140px);
        }

        .page-header {
            padding: 16px;
            margin-bottom: 16px;
            margin-top: 60px;
        }

        .page-header h1 {
            font-size: 1.25rem;
        }

        .chat-messages {
            max-height: calc(100vh - 280px);
        }
    }

    @media (max-width: 576px) {
        .discussion-container {
            gap: 12px;
        }

        .students-sidebar,
        .chat-container {
            border-radius: 12px;
        }

        .chat-messages {
            padding: 16px;
        }

        .chat-input {
            padding: 16px;
        }

        .message-bubble {
            max-width: 85%;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-dashboard">
    <div class="container-fluid custom-container">
        <div class="row">
            <!-- Left Sidebar -->
            @include('frontend.userPanel.trainer.trainerNavbar')

            <!-- Right Content -->
            <div class="col-md-9 col-lg-10">
                <span class="openNav" onclick="openNav()">
                    <i class="fas fa-bars"></i>
                </span>

                <div class="main-content">
                    <!-- Mobile Students Button -->
                    <span class="openStudents d-md-none" onclick="toggleStudentsSidebar()" style="position: fixed; top: 20px; right: 20px; z-index: 1000; background: var(--primary-color); color: white; padding: 10px; border-radius: 8px; cursor: pointer;">
                        <i class="fas fa-users"></i>
                    </span>

                    <!-- Page Header -->
                    <div class="page-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1>{{ $assignment->title }}</h1>
                                <p>{{ $assignment->course->title ?? 'Course' }} - Discussion Management</p>
                            </div>
                            <a href="{{ route('trainer.assignment.discussions') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i> Back to Discussions
                            </a>
                        </div>
                    </div>

                    <!-- Discussion Container -->
                    <div class="discussion-container">
                        <!-- Students Sidebar -->
                        <div class="students-sidebar">
                            <h6>
                                <i class="fas fa-users"></i> Students
                                <span class="badge">{{ $students->count() }}</span>
                            </h6>

                            @forelse($students as $student)
                                @php
                                    $unreadCount = $student->assignmentFeedbacks
                                        ->where('assignment_id', $assignment->id)
                                        ->where('message_type', 'discussion')
                                        ->where('sender_type', 'student')
                                        ->where('is_read', false)
                                        ->count();
                                @endphp
                                <div class="student-item" data-student-id="{{ $student->id }}" data-student-name="{{ $student->name }}">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $student->avatar ?? asset('frontend/assets/images/default-avatar.png') }}"
                                             alt="{{ $student->name }}" class="student-avatar">
                                        <div class="student-info">
                                            <div class="student-name">{{ $student->name }}</div>
                                            <small>{{ $student->email }}</small>
                                        </div>
                                        @if($unreadCount > 0)
                                            <span class="unread-indicator">{{ $unreadCount }}</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-user-slash fa-2x mb-2"></i>
                                    <p>No students enrolled</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Chat Container -->
                        <div class="chat-container">
                            <div class="no-student-selected" id="noStudentSelected">
                                <i class="fas fa-comments"></i>
                                <h5>Select a student to start chatting</h5>
                                <p>Choose a student from the sidebar to view and manage their discussion messages.</p>
                            </div>

                            <div class="chat-content" id="chatContent" style="display: none;">
                                <!-- Chat Header with Name -->
                                <div class="chat-header">
                                    <div class="d-flex align-items-center">
                                        <img id="selectedStudentAvatar" src="" alt="" class="student-avatar me-3">
                                        <div>
                                            <h5 id="selectedStudentName" class="mb-0"></h5>
                                            <small class="text-white-50">Assignment Discussion</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Messages Area -->
                                <div class="chat-messages" id="chatMessages">
                                    <!-- Messages will be loaded here -->
                                </div>

                                <!-- Typing/Input Section -->
                                <div class="chat-input">
                                    <form id="messageForm">
                                        <div class="input-group">
                                            <input type="text" class="message-input" id="messageInput"
                                                   placeholder="Type your message..." autocomplete="off">
                                            <button type="submit" class="send-btn" id="sendBtn">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('frontend.userPanel.trainer.includes.dashboard-script')

<script>
    const assignmentId = {{ $assignment->id }};
    let selectedStudentId = null;
    let selectedStudentName = '';

    // DOM elements
    const studentsContainer = document.querySelector('.students-sidebar');
    const studentItems = document.querySelectorAll('.student-item');
    const noStudentSelected = document.getElementById('noStudentSelected');
    const chatContent = document.getElementById('chatContent');
    const chatMessages = document.getElementById('chatMessages');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    const selectedStudentName_el = document.getElementById('selectedStudentName');
    const selectedStudentAvatar = document.getElementById('selectedStudentAvatar');

    // Mobile sidebar toggle
    function toggleStudentsSidebar() {
        const sidebar = document.querySelector('.students-sidebar');
        sidebar.classList.toggle('show');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.students-sidebar');
        const openBtn = document.querySelector('.openNav');

        if (window.innerWidth <= 768 &&
            !sidebar.contains(event.target) &&
            !openBtn.contains(event.target) &&
            sidebar.classList.contains('show')) {
            sidebar.classList.remove('show');
        }
    });

    // Student selection function
    function handleStudentClick(studentItem) {
        if (!studentItem) return;

        // Remove active class from all items
        const allStudentItems = document.querySelectorAll('.student-item');
        allStudentItems.forEach(i => i.classList.remove('active'));

        // Add active class to clicked item
        studentItem.classList.add('active');

        // Clear new message indicator
        studentItem.classList.remove('has-new-message');

        // Clear unread count for this student
        clearUnreadCount(selectedStudentId);

        // Get student data
        selectedStudentId = studentItem.dataset.studentId;
        selectedStudentName = studentItem.dataset.studentName;

        // Update UI
        selectedStudentName_el.textContent = selectedStudentName;
        selectedStudentAvatar.src = studentItem.querySelector('.student-avatar').src;
        selectedStudentAvatar.alt = selectedStudentName;

        // Show chat content
        noStudentSelected.style.display = 'none';
        chatContent.style.display = 'flex';

        // Load messages for this student
        loadMessages();

        // Close mobile sidebar after selection
        if (window.innerWidth <= 768) {
            document.querySelector('.students-sidebar').classList.remove('show');
        }
    }

    // Student selection using event delegation
    if (studentsContainer) {
        studentsContainer.addEventListener('click', function(event) {
            const studentItem = event.target.closest('.student-item');
            handleStudentClick(studentItem);
        });
    }

    // Fallback: Direct event listeners for existing students
    function attachStudentListeners() {
        const currentStudentItems = document.querySelectorAll('.student-item');
        currentStudentItems.forEach(item => {
            // Remove any existing listeners to avoid duplicates
            item.removeEventListener('click', handleStudentClick);
            // Add new listener
            item.addEventListener('click', function() {
                handleStudentClick(this);
            });
        });
    }

    // Attach listeners initially
    attachStudentListeners();

    // Load messages for selected student
    async function loadMessages() {
        if (!selectedStudentId) return;

        try {
            const response = await fetch(`/trainer-assignment-discussions/${assignmentId}/get-messages`);
            const data = await response.json();

            if (data.success) {
                displayMessages(data.messages.filter(msg =>
                    msg.sender_type === 'student' && msg.student_id == selectedStudentId ||
                    msg.sender_type === 'trainer' && msg.student_id == selectedStudentId
                ));
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        }
    }

    // Display messages in chat
    function displayMessages(messages) {
        chatMessages.innerHTML = '';

        messages.forEach(message => {
            addMessageToChat(message);
        });

        // Update last message ID for polling
        if (messages.length > 0) {
            lastMessageId = Math.max(...messages.map(m => m.id));
        }

        scrollToBottom();
    }

    // Add single message to chat
    function addMessageToChat(message) {
        const isTrainerMessage = message.sender_type === 'trainer';

        const messageHtml = `
            <div class="message-item ${isTrainerMessage ? 'trainer-message' : 'student-message'}" data-message-id="${message.id}">
                ${!isTrainerMessage ? `<img src="${message.sender_avatar}" class="message-avatar" alt="${message.sender_name}">` : ''}
                <div class="message-content">
                    <div class="message-bubble">
                        ${message.message}
                    </div>
                    <div class="message-time">
                        ${message.formatted_time}
                    </div>
                </div>
                ${isTrainerMessage ? `<img src="${message.sender_avatar}" class="message-avatar" alt="${message.sender_name}">` : ''}
            </div>
        `;

        chatMessages.insertAdjacentHTML('beforeend', messageHtml);

        // If this is a student message, move the student to top of list
        if (!isTrainerMessage) {
            moveStudentToTop(message.student_id);
        }
    }

    // Scroll to bottom of chat
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Move student to top of list when they send a new message
    function moveStudentToTop(studentId) {
        const studentsContainer = document.querySelector('.students-sidebar');
        const studentItem = document.querySelector(`[data-student-id="${studentId}"]`);
        const studentsHeader = studentsContainer.querySelector('h6');

        if (studentItem && studentsContainer && studentsHeader) {
            // Don't move if this student is currently selected
            if (selectedStudentId == studentId) {
                return;
            }

            // Remove from current position
            studentItem.remove();

            // Add to top of list (after the header)
            studentsHeader.insertAdjacentElement('afterend', studentItem);

            // Add visual indicator for new message
            studentItem.classList.add('has-new-message');

            // Update unread count if needed
            updateUnreadCount(studentId);

            // Reattach event listeners after DOM manipulation
            attachStudentListeners();
        }
    }

    // Track unread counts for each student
    let unreadCounts = {};

    // Initialize unread counts from existing badges
    function initializeUnreadCounts() {
        document.querySelectorAll('.student-item').forEach(item => {
            const studentId = item.dataset.studentId;
            const existingBadge = item.querySelector('.unread-indicator');
            if (existingBadge) {
                unreadCounts[studentId] = parseInt(existingBadge.textContent) || 0;
            } else {
                unreadCounts[studentId] = 0;
            }
        });
    }

    // Update unread count for a student
    function updateUnreadCount(studentId, increment = 1) {
        const studentItem = document.querySelector(`[data-student-id="${studentId}"]`);
        if (!studentItem) return;

        // Don't show badge for currently selected student
        if (selectedStudentId == studentId) {
            return;
        }

        // Update count
        unreadCounts[studentId] = (unreadCounts[studentId] || 0) + increment;

        let unreadIndicator = studentItem.querySelector('.unread-indicator');

        if (unreadCounts[studentId] > 0) {
            if (!unreadIndicator) {
                // Create new unread indicator
                unreadIndicator = document.createElement('span');
                unreadIndicator.className = 'unread-indicator';

                // Add to the flex container (after student info)
                const flexContainer = studentItem.querySelector('.d-flex');
                if (flexContainer) {
                    flexContainer.appendChild(unreadIndicator);
                }
            }

            // Update the count display
            unreadIndicator.textContent = unreadCounts[studentId];

            // Add animation to draw attention
            unreadIndicator.style.animation = 'none';
            setTimeout(() => {
                unreadIndicator.style.animation = 'pulse 0.5s ease-in-out';
            }, 10);
        } else if (unreadIndicator) {
            // Remove badge if count is 0
            unreadIndicator.remove();
        }
    }

    // Set exact unread count for a student
    function setUnreadCount(studentId, count) {
        const studentItem = document.querySelector(`[data-student-id="${studentId}"]`);
        if (!studentItem) return;

        // Don't show badge for currently selected student
        if (selectedStudentId == studentId) {
            unreadCounts[studentId] = 0;
            return;
        }

        unreadCounts[studentId] = count;

        let unreadIndicator = studentItem.querySelector('.unread-indicator');

        if (count > 0) {
            if (!unreadIndicator) {
                // Create new unread indicator
                unreadIndicator = document.createElement('span');
                unreadIndicator.className = 'unread-indicator';

                // Add to the flex container (after student info)
                const flexContainer = studentItem.querySelector('.d-flex');
                if (flexContainer) {
                    flexContainer.appendChild(unreadIndicator);
                }
            }

            // Update the count display
            unreadIndicator.textContent = count;
        } else if (unreadIndicator) {
            // Remove badge if count is 0
            unreadIndicator.remove();
        }
    }

    // Clear unread count for a student
    function clearUnreadCount(studentId) {
        const studentItem = document.querySelector(`[data-student-id="${studentId}"]`);
        if (!studentItem) return;

        // Reset count to 0
        unreadCounts[studentId] = 0;

        const unreadIndicator = studentItem.querySelector('.unread-indicator');
        if (unreadIndicator) {
            unreadIndicator.remove();
        }
    }

    // Show subtle notification for new message
    function showNewMessageNotification(senderName) {
        // Only show if page is not focused or student is not selected
        if (document.hidden || !selectedStudentId) {
            const notification = document.createElement('div');
            notification.className = 'new-message-notification';
            notification.innerHTML = `
                <i class="fas fa-comment"></i>
                <span>New message from ${senderName}</span>
            `;

            document.body.appendChild(notification);

            // Auto-remove after 3 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 3000);
        }
    }

    // Fetch accurate unread counts from server
    function fetchUnreadCounts() {
        fetch(`/trainer-assignment-discussions/${assignmentId}/unread-counts`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.unread_counts) {
                    // Update unread counts for all students
                    Object.keys(data.unread_counts).forEach(studentId => {
                        const count = data.unread_counts[studentId];
                        setUnreadCount(studentId, count);
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching unread counts:', error);
            });
    }

    // Send message
    messageForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!selectedStudentId || !messageInput.value.trim()) return;

        const message = messageInput.value.trim();

        // Disable form
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        messageInput.disabled = true;

        try {
            const response = await fetch(`/trainer-assignment-discussions/${assignmentId}/send-message`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    message: message,
                    student_id: selectedStudentId
                })
            });

            const data = await response.json();

            if (data.success) {
                // Clear input
                messageInput.value = '';

                // Add message to chat
                addMessageToChat(data.data);
                scrollToBottom();

                // Update last message ID
                if (data.data.id > lastMessageId) {
                    lastMessageId = data.data.id;
                }

                // Show success notification
                showNotification('Message sent successfully!', 'success');
            } else {
                showNotification(data.message || 'Failed to send message', 'error');
            }
        } catch (error) {
            console.error('Error sending message:', error);
            showNotification('Failed to send message. Please try again.', 'error');
        } finally {
            // Re-enable form
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
            messageInput.disabled = false;
            messageInput.focus();
        }
    });

    // Show notification
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'}`;
        notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i> ${message}`;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Handle Enter key
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            messageForm.dispatchEvent(new Event('submit'));
        }
    });

    // Real-time message polling
    let lastMessageId = 0;
    let pollingInterval;

    function startMessagePolling() {
        if (pollingInterval) {
            clearInterval(pollingInterval);
        }

        // Poll for new messages every 3 seconds
        pollingInterval = setInterval(fetchNewMessages, 3000);

        // Also poll for accurate unread counts every 10 seconds
        setInterval(fetchUnreadCounts, 10000);
    }

    function fetchNewMessages() {
        // Fetch new messages for all students to update the sidebar
        fetch(`/trainer-assignment-discussions/${assignmentId}/get-messages?last_id=${lastMessageId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.messages && data.messages.length > 0) {
                    const newMessages = data.messages.filter(msg => msg.id > lastMessageId);
                    if (newMessages.length > 0) {
                        // Update last message ID
                        lastMessageId = Math.max(...data.messages.map(m => m.id));

                        // Process new messages for sidebar updates
                        newMessages.forEach(message => {
                            if (message.sender_type === 'student') {
                                // Move student to top of list and update badge
                                moveStudentToTop(message.student_id);

                                // Increment unread count for this student
                                updateUnreadCount(message.student_id, 1);

                                // Show subtle notification for new message
                                showNewMessageNotification(message.sender_name);
                            }
                        });

                        // Fetch accurate unread counts from server
                        fetchUnreadCounts();

                        // If we're viewing the student who sent a message, add it to chat
                        if (selectedStudentId) {
                            const messagesForSelectedStudent = newMessages.filter(msg =>
                                (msg.sender_type === 'student' && msg.student_id == selectedStudentId) ||
                                (msg.sender_type === 'trainer' && msg.student_id == selectedStudentId)
                            );

                            if (messagesForSelectedStudent.length > 0) {
                                appendNewMessages(messagesForSelectedStudent);
                            }
                        }
                    }
                }
            })
            .catch(error => {
                console.error('Error fetching new messages:', error);
            });
    }

    function appendNewMessages(messages) {
        const wasAtBottom = chatMessages.scrollTop + chatMessages.clientHeight >= chatMessages.scrollHeight - 10;

        messages.forEach(message => {
            addMessageToChat(message);
        });

        // Auto-scroll to bottom if user was already at bottom
        if (wasAtBottom) {
            scrollToBottom();
        } else {
            // Show new message indicator
            showNewMessageIndicator();
        }
    }

    function showNewMessageIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'new-message-indicator';
        indicator.innerHTML = '<i class="fas fa-arrow-down"></i> New messages';
        indicator.style.cssText = `
            position: absolute;
            bottom: 80px;
            right: 24px;
            background: var(--primary-color);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            z-index: 10;
            animation: fadeInUp 0.3s ease;
            font-size: 0.85rem;
            box-shadow: 0 4px 12px rgba(145, 68, 255, 0.3);
        `;

        indicator.addEventListener('click', function() {
            scrollToBottom();
            this.remove();
        });

        chatMessages.parentElement.appendChild(indicator);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (indicator.parentElement) {
                indicator.remove();
            }
        }, 5000);
    }

    function updateUnreadCount() {
        // This would update unread indicators in the sidebar
        // Implementation depends on your backend logic
    }

    // Start polling when a student is selected
    const originalLoadMessages = loadMessages;
    loadMessages = async function() {
        await originalLoadMessages();

        // Get the last message ID for polling from data attributes
        const messageItems = chatMessages.querySelectorAll('.message-item[data-message-id]');
        if (messageItems.length > 0) {
            const messageIds = Array.from(messageItems).map(item => parseInt(item.dataset.messageId));
            lastMessageId = Math.max(...messageIds);
        }
    };

    // Start polling immediately when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize unread counts from existing badges
        initializeUnreadCounts();

        // Initialize lastMessageId from existing messages
        const allMessageItems = document.querySelectorAll('.message-item[data-message-id]');
        if (allMessageItems.length > 0) {
            const messageIds = Array.from(allMessageItems).map(item => parseInt(item.dataset.messageId));
            lastMessageId = Math.max(...messageIds);
        }

        // Fetch accurate unread counts from server
        fetchUnreadCounts();

        // Start polling for all students
        startMessagePolling();
    });

    // Stop polling when page is hidden/user switches tabs
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            if (pollingInterval) {
                clearInterval(pollingInterval);
            }
        } else if (selectedStudentId) {
            startMessagePolling();
        }
    });

    // Stop polling when user leaves the page
    window.addEventListener('beforeunload', function() {
        if (pollingInterval) {
            clearInterval(pollingInterval);
        }
    });
</script>
@endsection
