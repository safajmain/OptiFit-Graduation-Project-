
import './bootstrap';

import Alpine from 'alpinejs';

import { createRobot3D } from './assistant/Robot3D.js';
import { createChatWidget } from './assistant/ChatWidget.js';

import './assistant/robot3d.css';
import './assistant/chat-widget.css';

window.Alpine = Alpine;
Alpine.start();

// Shaker & Nada AI
function mountAssistant() {
    const root = document.getElementById('optifit-robot3d-root');

    if (!root || root.dataset.assistantMounted === 'true') {
        console.error('Shaker & Nada root not found or already mounted');
        return;
    }

    root.dataset.assistantMounted = 'true';

    const initialGender = root.dataset.gender || 'male';

    try {
        const robot = createRobot3D(root, initialGender);

       
const getThemeAccent = () => {
    return getComputedStyle(document.documentElement)
        .getPropertyValue('--apx-a')
        .trim() || '#c6ff45';
};

// Apply the currently selected OptiFit theme.
robot.setTheme(getThemeAccent());

// Watch Theme Studio changes.
const themeObserver = new MutationObserver(() => {
    robot.setTheme(getThemeAccent());
});

themeObserver.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['data-theme']
});


createChatWidget(root);

// Set the correct assistant gender first.
window.dispatchEvent(new CustomEvent('assistant:gender-change', {
    detail: { gender: initialGender }
}));

// Trigger Smart Popup after the widget is ready.
window.dispatchEvent(new CustomEvent('assistant:page-change', {
    detail: {
        page: root.dataset.page || 'dashboard',
        event: 'page_entered',
        context: {}
    }
}));



        window.addEventListener('assistant:chat-state', (event) => {
            robot.setState(event.detail?.state);
        });

        window.addEventListener('assistant:gender-change', (event) => {
            const gender = event.detail?.gender;

            if (gender === 'male' || gender === 'female') {
                robot.setGender(gender);
            }
        });

        console.log('Shaker & Nada mounted successfully');

    } catch (error) {
        root.dataset.assistantMounted = 'false';
        console.error('Assistant mounting failed:', error);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountAssistant);
} else {
    mountAssistant();
}



// OptiFit Web Push - Register Service Worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', async () => {
        try {
            const registration = await navigator.serviceWorker.register('/sw.js');

            console.log('OptiFit Service Worker registered:', registration);

        } catch (error) {
            console.error('Service Worker registration failed:', error);
        }
    });
}