@if(config('chat-widget.enabled', true))
<!-- Floating Chat Widget -->
<div class="floating-chat-widget" id="floatingChatWidget">
    <!-- Main Chat Button -->
    <div class="chat-main-button" id="chatMainButton">
        <i class="fas fa-comments"></i>
        <span class="chat-pulse"></span>
    </div>

    <!-- Chat Menu -->
    <div class="chat-menu" id="chatMenu">
        @if(config('chat-widget.contacts.whatsapp.enabled', true))
        <!-- WhatsApp -->
        <div class="chat-option whatsapp" data-platform="whatsapp">
            <div class="chat-icon">
                <i class="fab fa-whatsapp"></i>
            </div>
            <span class="chat-label">WhatsApp</span>
        </div>
        @endif

        @if(config('chat-widget.contacts.telegram.enabled', true))
        <!-- Telegram -->
        <div class="chat-option telegram" data-platform="telegram">
            <div class="chat-icon">
                <i class="fab fa-telegram-plane"></i>
            </div>
            <span class="chat-label">Telegram</span>
        </div>
        @endif

        @if(config('chat-widget.contacts.messenger.enabled', true))
        <!-- Facebook Messenger -->
        <div class="chat-option messenger" data-platform="messenger">
            <div class="chat-icon">
                <i class="fab fa-facebook-messenger"></i>
            </div>
            <span class="chat-label">Messenger</span>
        </div>
        @endif
    </div>

    <!-- Close Button (appears when menu is open) -->
    <div class="chat-close-button" id="chatCloseButton">
        <i class="fas fa-times"></i>
    </div>
</div>

<style>
/* Floating Chat Widget Styles */
.floating-chat-widget {
    position: fixed;
    bottom: 80px;
    right: 20px;
    z-index: 9999;
    font-family: 'Sora', sans-serif;
}

/* Main Chat Button */
.chat-main-button {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, {{ config('chat-widget.styling.primary_color', '#9144ff') }} 0%, {{ config('chat-widget.styling.secondary_color', '#7c3aed') }} 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(145, 68, 255, 0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.chat-main-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
    border-radius: inherit;
    z-index: -1;
}

.chat-main-button i {
    font-size: 24px;
    color: white;
    transition: all 0.3s ease;
}

.chat-main-button:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 12px 35px rgba(145, 68, 255, 0.4);
}

.chat-main-button:active {
    transform: translateY(0) scale(0.95);
}

/* Pulse Animation */
.chat-pulse {
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    border: 2px solid rgba(145, 68, 255, 0.6);
    border-radius: 50%;
    animation: chatPulse 2s infinite;
    pointer-events: none;
}

@keyframes chatPulse {
    0% {
        transform: scale(1);
        opacity: 1;
    }
    100% {
        transform: scale(1.3);
        opacity: 0;
    }
}

/* Chat Menu */
.chat-menu {
    position: absolute;
    bottom: 75px;
    right: 0;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 15px;
    padding: 15px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px) scale(0.95);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.chat-menu::before {
    content: '';
    position: absolute;
    bottom: -8px;
    right: 20px;
    width: 16px;
    height: 16px;
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-top: none;
    border-left: none;
    transform: rotate(45deg);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}

.chat-menu.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

/* Chat Options */
.chat-option {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 8px;
    position: relative;
    overflow: hidden;
}

.chat-option:last-child {
    margin-bottom: 0;
}

.chat-option::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.5s ease;
}

.chat-option:hover::before {
    left: 100%;
}

.chat-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    transition: all 0.3s ease;
}

.chat-label {
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

/* WhatsApp Styling */
.chat-option.whatsapp {
    background: rgba(37, 211, 102, 0.1);
    border: 1px solid rgba(37, 211, 102, 0.2);
}

.chat-option.whatsapp:hover {
    background: rgba(37, 211, 102, 0.2);
    transform: translateX(5px);
}

.chat-option.whatsapp .chat-icon {
    background: #25d366;
    color: white;
}

.chat-option.whatsapp .chat-label {
    color: #25d366;
}

/* Telegram Styling */
.chat-option.telegram {
    background: rgba(0, 136, 204, 0.1);
    border: 1px solid rgba(0, 136, 204, 0.2);
}

.chat-option.telegram:hover {
    background: rgba(0, 136, 204, 0.2);
    transform: translateX(5px);
}

.chat-option.telegram .chat-icon {
    background: #0088cc;
    color: white;
}

.chat-option.telegram .chat-label {
    color: #0088cc;
}

/* Messenger Styling */
.chat-option.messenger {
    background: rgba(0, 132, 255, 0.1);
    border: 1px solid rgba(0, 132, 255, 0.2);
}

.chat-option.messenger:hover {
    background: rgba(0, 132, 255, 0.2);
    transform: translateX(5px);
}

.chat-option.messenger .chat-icon {
    background: #0084ff;
    color: white;
}

.chat-option.messenger .chat-label {
    color: #0084ff;
}

/* Close Button */
.chat-close-button {
    position: absolute;
    top: 0;
    right: 0;
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    opacity: 0;
    visibility: hidden;
    transform: scale(0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.chat-close-button.active {
    opacity: 1;
    visibility: visible;
    transform: scale(1);
}

.chat-close-button i {
    font-size: 20px;
    color: #666;
    transition: all 0.3s ease;
}

.chat-close-button:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
}

.chat-close-button:hover i {
    color: #ff4757;
}

/* Responsive Design */
@media (max-width: 768px) {
    .floating-chat-widget {
        bottom: 70px;
        right: 15px;
    }
    
    .chat-main-button {
        width: 55px;
        height: 55px;
    }
    
    .chat-main-button i {
        font-size: 22px;
    }
    
    .chat-menu {
        min-width: 180px;
        padding: 12px;
    }
    
    .chat-option {
        padding: 10px 12px;
    }
    
    .chat-icon {
        width: 35px;
        height: 35px;
        margin-right: 10px;
    }
    
    .chat-label {
        font-size: 13px;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .chat-menu {
        background: rgba(30, 41, 59, 0.95);
        border-color: rgba(145, 68, 255, 0.2);
    }
    
    .chat-menu::before {
        background: rgba(30, 41, 59, 0.95);
        border-color: rgba(145, 68, 255, 0.2);
    }
    
    .chat-close-button {
        background: rgba(30, 41, 59, 0.95);
        border-color: rgba(145, 68, 255, 0.2);
    }
    
    .chat-close-button i {
        color: #cbd5e1;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatWidget = document.getElementById('floatingChatWidget');
    const mainButton = document.getElementById('chatMainButton');
    const chatMenu = document.getElementById('chatMenu');
    const closeButton = document.getElementById('chatCloseButton');
    const chatOptions = document.querySelectorAll('.chat-option');
    
    let isMenuOpen = false;
    
    // Configuration from Laravel config
    const contactConfig = {
        whatsapp: {
            phone: '{{ config("chat-widget.contacts.whatsapp.phone", "+8801234567890") }}',
            message: '{{ config("chat-widget.contacts.whatsapp.message", "Hello! I need help with your courses.") }}'
        },
        telegram: {
            username: '{{ config("chat-widget.contacts.telegram.username", "your_telegram_username") }}',
            channel: '{{ config("chat-widget.contacts.telegram.channel") }}'
        },
        messenger: {
            pageId: '{{ config("chat-widget.contacts.messenger.page_id", "your_facebook_page_id") }}'
        }
    };
    
    // Toggle menu
    function toggleMenu() {
        isMenuOpen = !isMenuOpen;
        
        if (isMenuOpen) {
            chatMenu.classList.add('active');
            closeButton.classList.add('active');
            mainButton.style.opacity = '0';
            mainButton.style.visibility = 'hidden';
        } else {
            chatMenu.classList.remove('active');
            closeButton.classList.remove('active');
            mainButton.style.opacity = '1';
            mainButton.style.visibility = 'visible';
        }
    }
    
    // Event listeners
    mainButton.addEventListener('click', toggleMenu);
    closeButton.addEventListener('click', toggleMenu);
    
    // Handle chat option clicks
    chatOptions.forEach(option => {
        option.addEventListener('click', function() {
            const platform = this.dataset.platform;
            openChatPlatform(platform);
        });
    });
    
    // Open specific chat platform
    function openChatPlatform(platform) {
        let url = '';
        
        switch(platform) {
            case 'whatsapp':
                const message = encodeURIComponent(contactConfig.whatsapp.message);
                url = `https://wa.me/${contactConfig.whatsapp.phone.replace(/[^0-9]/g, '')}?text=${message}`;
                break;
                
            case 'telegram':
                if (contactConfig.telegram.username) {
                    url = `https://t.me/${contactConfig.telegram.username}`;
                } else if (contactConfig.telegram.channel) {
                    url = `https://t.me/${contactConfig.telegram.channel}`;
                }
                break;
                
            case 'messenger':
                url = `https://m.me/${contactConfig.messenger.pageId}`;
                break;
        }
        
        if (url) {
            // Try to open in app first, fallback to web
            const link = document.createElement('a');
            link.href = url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            
            // Add error handling
            link.onclick = function(e) {
                try {
                    // For mobile devices, try to open the app
                    if (/Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                        // Let the browser handle the app opening
                        return true;
                    }
                } catch (error) {
                    console.warn(`Could not open ${platform} app:`, error);
                    // Fallback to web version will happen automatically
                }
            };
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Close menu after opening
            toggleMenu();
        } else {
            console.error(`No configuration found for ${platform}`);
            alert(`Please configure ${platform} contact details.`);
        }
    }
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (isMenuOpen && !chatWidget.contains(e.target)) {
            toggleMenu();
        }
    });
    
    // Keyboard accessibility
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isMenuOpen) {
            toggleMenu();
        }
    });
    
    // Add ARIA attributes for accessibility
    mainButton.setAttribute('aria-label', 'Open chat options');
    closeButton.setAttribute('aria-label', 'Close chat options');
    chatMenu.setAttribute('role', 'menu');
    
    chatOptions.forEach((option, index) => {
        option.setAttribute('role', 'menuitem');
        option.setAttribute('tabindex', '0');
        
        // Add keyboard support for options
        option.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });
});
</script>
@endif
