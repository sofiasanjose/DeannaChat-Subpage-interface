<?php
/**
 * Template Name: Deanna Chat Interface
 * Description: Multi-platform chat interface landing page for Deanna
 */

get_header(); 
?>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.deanna-chat-page {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    background: linear-gradient(135deg, #0a0a0a 0%, #1a0a1f 50%, #0a1a0f 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    padding: 20px;
}

.deanna-container {
    max-width: 1200px;
    width: 100%;
    text-align: center;
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Header */
.deanna-header {
    margin-bottom: 60px;
}

.deanna-logo-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    animation: slideDown 0.8s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.deanna-logo {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    box-shadow: 0 0 30px rgba(138, 92, 246, 0.4);
    transition: transform 0.3s ease;
}

.deanna-logo:hover {
    transform: scale(1.05);
}

.deanna-brand-name {
    font-size: 3rem;
    font-weight: 600;
    background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 50%, #10b981 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.5px;
}

/* Main Heading */
.deanna-main-heading {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 60px;
    color: #ffffff;
    letter-spacing: -1px;
    animation: fadeIn 1s ease-in-out 0.2s both;
}

/* Platforms Grid */
.deanna-platforms-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 30px;
    max-width: 1000px;
    margin: 0 auto 80px;
    padding: 0 20px;
}

.deanna-platform-card {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    padding: 40px 20px;
    background: rgba(255, 255, 255, 0.03);
    border: 2px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #ffffff;
    backdrop-filter: blur(10px);
}

.deanna-platform-card:hover {
    transform: translateY(-5px);
    border-color: rgba(138, 92, 246, 0.3);
    box-shadow: 0 10px 40px rgba(138, 92, 246, 0.2);
}

.deanna-platform-card.active {
    cursor: pointer;
}

.deanna-platform-card.active:hover {
    border-color: rgba(138, 92, 246, 0.6);
    box-shadow: 0 15px 50px rgba(138, 92, 246, 0.3);
}

.deanna-platform-card.coming-soon {
    opacity: 0.5;
    cursor: not-allowed;
}

.deanna-platform-card.coming-soon:hover {
    transform: none;
    border-color: rgba(255, 255, 255, 0.08);
    box-shadow: none;
}

/* Platform Icons */
.deanna-platform-icon {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.deanna-platform-card.active .deanna-platform-icon {
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.deanna-platform-icon svg {
    width: 48px;
    height: 48px;
    color: #ffffff;
}

.deanna-platform-icon.web-chat {
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
}

.deanna-platform-icon.whatsapp {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    box-shadow: 0 8px 24px rgba(34, 197, 94, 0.3);
}

.deanna-platform-icon.messenger {
    background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
    box-shadow: 0 8px 24px rgba(139, 92, 246, 0.3);
}

.deanna-platform-icon.telegram {
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
}

.deanna-platform-icon.imessage {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    box-shadow: 0 8px 24px rgba(34, 197, 94, 0.3);
}

/* Platform Name */
.deanna-platform-name {
    font-size: 1.25rem;
    font-weight: 600;
    color: #ffffff;
}

/* Coming Soon Badge */
.deanna-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
    color: #ffffff;
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Footer */
.deanna-footer {
    animation: fadeIn 1.2s ease-in-out 0.4s both;
}

.deanna-tagline {
    font-size: 1.125rem;
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 20px;
    line-height: 1.6;
}

.deanna-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    padding: 8px 16px;
    border-radius: 8px;
}

.deanna-back-link:hover {
    color: #a78bfa;
    background: rgba(167, 139, 250, 0.1);
}

/* Responsive Design */
@media (max-width: 768px) {
    .deanna-brand-name {
        font-size: 2rem;
    }

    .deanna-main-heading {
        font-size: 2.5rem;
        margin-bottom: 40px;
    }

    .deanna-platforms-grid {
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 20px;
        margin-bottom: 60px;
    }

    .deanna-platform-card {
        padding: 30px 15px;
    }

    .deanna-platform-icon {
        width: 64px;
        height: 64px;
    }

    .deanna-platform-icon svg {
        width: 36px;
        height: 36px;
    }

    .deanna-platform-name {
        font-size: 1rem;
    }

    .deanna-logo {
        width: 60px;
        height: 60px;
    }

    .deanna-tagline {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .deanna-brand-name {
        font-size: 1.5rem;
    }

    .deanna-main-heading {
        font-size: 2rem;
    }

    .deanna-platforms-grid {
        grid-template-columns: 1fr;
        max-width: 280px;
    }
}
</style>

<div class="deanna-chat-page">
    <div class="deanna-container">
        <!-- Logo and Name -->
        <div class="deanna-header">
            <div class="deanna-logo-container">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/deanna-logo.png" alt="Deanna" class="deanna-logo">
                <h1 class="deanna-brand-name">Deanna</h1>
            </div>
        </div>

        <!-- Main Heading -->
        <h2 class="deanna-main-heading">Start Chatting Anywhere</h2>

        <!-- Chat Platform Icons -->
        <div class="deanna-platforms-grid">
            <!-- Web Chat - Active -->
            <a href="#" class="deanna-platform-card active">
                <div class="deanna-platform-icon web-chat">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2ZM20 16H6L4 18V4H20V16Z" fill="currentColor"/>
                        <circle cx="8" cy="10" r="1.5" fill="currentColor"/>
                        <circle cx="12" cy="10" r="1.5" fill="currentColor"/>
                        <circle cx="16" cy="10" r="1.5" fill="currentColor"/>
                    </svg>
                </div>
                <span class="deanna-platform-name">Web Chat</span>
            </a>

            <!-- WhatsApp - Coming Soon -->
            <div class="deanna-platform-card coming-soon">
                <div class="deanna-platform-icon whatsapp">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.472 14.382C17.015 14.153 14.819 13.078 14.393 12.924C13.967 12.77 13.656 12.693 13.345 13.15C13.034 13.607 12.176 14.615 11.903 14.926C11.63 15.237 11.357 15.275 10.9 15.046C10.443 14.817 8.972 14.348 7.247 12.814C5.894 11.613 4.984 10.117 4.711 9.66C4.438 9.203 4.683 8.95 4.912 8.721C5.119 8.514 5.369 8.186 5.598 7.913C5.827 7.64 5.904 7.444 6.058 7.133C6.212 6.822 6.135 6.549 6.02 6.32C5.904 6.091 4.984 3.895 4.597 2.981C4.217 2.095 3.83 2.211 3.542 2.197C3.269 2.184 2.958 2.181 2.647 2.181C2.336 2.181 1.841 2.296 1.415 2.753C0.989 3.21 -0.162 4.285 -0.162 6.481C-0.162 8.677 1.453 10.796 1.682 11.107C1.911 11.418 4.984 16.192 9.606 18.105C10.67 18.573 11.502 18.863 12.15 19.079C13.212 19.409 14.179 19.362 14.942 19.245C15.789 19.116 17.586 18.181 17.973 17.152C18.36 16.123 18.36 15.247 18.245 15.056C18.13 14.865 17.819 14.75 17.362 14.521L17.472 14.382ZM12.043 21.803H12.039C10.108 21.803 8.219 21.282 6.577 20.3L6.192 20.074L2.682 21.003L3.627 17.569L3.376 17.167C2.303 15.464 1.731 13.495 1.732 11.479C1.734 5.954 6.149 1.539 11.678 1.539C14.358 1.54 16.884 2.589 18.788 4.495C20.692 6.401 21.738 8.929 21.737 11.609C21.735 17.134 17.32 21.549 12.043 21.803Z" fill="currentColor"/>
                    </svg>
                </div>
                <span class="deanna-platform-name">WhatsApp</span>
                <span class="deanna-badge">Coming Soon</span>
            </div>

            <!-- Messenger - Coming Soon -->
            <div class="deanna-platform-card coming-soon">
                <div class="deanna-platform-icon messenger">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.477 2 2 6.145 2 11.243C2 14.123 3.368 16.696 5.546 18.425V22L8.984 20.118C9.957 20.403 10.96 20.486 12 20.486C17.523 20.486 22 16.341 22 11.243C22 6.145 17.523 2 12 2ZM13.246 14.036L10.954 11.624L6.477 14.036L11.369 8.964L13.723 11.376L18.138 8.964L13.246 14.036Z" fill="currentColor"/>
                    </svg>
                </div>
                <span class="deanna-platform-name">Messenger</span>
                <span class="deanna-badge">Coming Soon</span>
            </div>

            <!-- Telegram - Active -->
            <a href="https://t.me/DeannaChat_bot" target="_blank" class="deanna-platform-card active">
                <div class="deanna-platform-icon telegram">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM16.64 8.8C16.49 10.38 15.84 14.22 15.51 15.99C15.37 16.74 15.09 16.99 14.83 17.02C14.25 17.07 13.81 16.64 13.25 16.27C12.37 15.69 11.87 15.33 11.02 14.77C10.03 14.12 10.67 13.76 11.24 13.18C11.39 13.03 13.95 10.7 14 10.49C14.0069 10.4582 14.006 10.4252 13.9973 10.3938C13.9886 10.3624 13.9724 10.3337 13.95 10.31C13.89 10.26 13.81 10.28 13.74 10.29C13.65 10.31 12.25 11.24 9.52 13.08C9.12 13.35 8.76 13.49 8.44 13.48C8.08 13.47 7.4 13.28 6.89 13.11C6.26 12.91 5.77 12.8 5.81 12.45C5.83 12.27 6.08 12.09 6.55 11.9C9.47 10.63 11.41 9.79 12.38 9.39C15.16 8.23 15.73 8.03 16.11 8.03C16.19 8.03 16.38 8.05 16.5 8.15C16.6 8.23 16.63 8.34 16.64 8.42C16.63 8.48 16.65 8.66 16.64 8.8Z" fill="currentColor"/>
                    </svg>
                </div>
                <span class="deanna-platform-name">Telegram</span>
            </a>

            <!-- iMessage - Coming Soon -->
            <div class="deanna-platform-card coming-soon">
                <div class="deanna-platform-icon imessage">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.477 2 2 6.145 2 11.243C2 13.778 3.175 16.056 5.045 17.641C4.838 18.565 4.357 19.89 3.24 21.333C3.105 21.508 3.087 21.748 3.194 21.941C3.301 22.134 3.514 22.245 3.737 22.221C5.876 21.993 7.502 21.218 8.648 20.516C9.718 20.826 10.842 20.986 12 20.986C17.523 20.986 22 16.841 22 11.743C22 6.145 17.523 2 12 2Z" fill="currentColor"/>
                    </svg>
                </div>
                <span class="deanna-platform-name">iMessage</span>
                <span class="deanna-badge">Coming Soon</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="deanna-footer">
            <p class="deanna-tagline">Your AI personal shopper, taste curator, and decision-making partner</p>
            <a href="<?php echo home_url(); ?>" class="deanna-back-link">← Back to deanna.chat</a>
        </div>
    </div>
</div>

<?php
// No footer for full-page experience
// get_footer(); 
?>
