import './bootstrap';

import Alpine from 'alpinejs';

import { createRobot3D } from './assistant/Robot3D.js';
import { createChatWidget } from './assistant/ChatWidget.js';

import './assistant/robot3d.css';
import './assistant/chat-widget.css';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {

    const robotRoot = document.querySelector('#optifit-robot3d-root');

    if (!robotRoot) return;

    // Get gender from Laravel
    let currentGender = robotRoot.dataset.gender === 'female'
        ? 'female'
        : 'male';

    // Get current page from Laravel
    const currentPage = robotRoot.dataset.page || '';

    // Set assistant theme without changing website theme
    document.documentElement.dataset.assistantTheme =
        currentGender === 'female' ? 'nada' : 'shaker';

    // Initialize 3D robot
    let robot = createRobot3D(robotRoot, currentGender);

    // Handle robot animation states
    window.addEventListener('assistant:chat-state', (event) => {

        const state = event.detail?.state;

        if (['idle', 'thinking', 'happy', 'tired'].includes(state)) {
            robot.setState(state);
        }

    });

    // Initialize chat widget
    createChatWidget(robotRoot);

    // Handle assistant gender changes
    window.addEventListener('assistant:gender-change', (event) => {

        const gender = event.detail?.gender;

        if (
            !['male', 'female'].includes(gender) ||
            gender === currentGender
        ) {
            return;
        }

        robot.destroy();

        robot = createRobot3D(robotRoot, gender);

        currentGender = gender;

        document.documentElement.dataset.assistantTheme =
            gender === 'female' ? 'nada' : 'shaker';

    });

    // Trigger AI Smart Popup on page entry
    if (currentPage) {

        setTimeout(() => {

            window.dispatchEvent(
                new CustomEvent('assistant:page-change', {
                    detail: {
                        page: currentPage,
                        event: 'page_entered'
                    }
                })
            );

        }, 1500);

    }

});