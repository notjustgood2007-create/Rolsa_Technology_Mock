// Simple Dark Mode Toggle
let isDarkMode = localStorage.getItem('darkMode') === 'true';

function createToggleButton() {
    // Remove existing button if any
    const existingButton = document.getElementById('darkModeToggle');
    if (existingButton) {
        existingButton.remove();
    }
    
    const toggleButton = document.createElement('button');
    toggleButton.id = 'darkModeToggle';
    toggleButton.className = 'dark-mode-toggle';
    toggleButton.innerHTML = isDarkMode ? '☀️' : '🌙';
    toggleButton.onclick = toggleDarkMode;
    
    document.body.appendChild(toggleButton);
}

function toggleDarkMode() {
    isDarkMode = !isDarkMode;
    localStorage.setItem('darkMode', isDarkMode);
    applyTheme();
    updateButton();
}

function applyTheme() {
    if (isDarkMode) {
        document.body.classList.add('dark-mode');
        document.body.classList.remove('light-mode');
    } else {
        document.body.classList.add('light-mode');
        document.body.classList.remove('dark-mode');
    }
}

function updateButton() {
    const toggleButton = document.getElementById('darkModeToggle');
    if (toggleButton) {
        toggleButton.innerHTML = isDarkMode ? '☀️' : '🌙';
    }
}

// Initialize when page loads
window.addEventListener('load', function() {
    applyTheme();
    createToggleButton();
});