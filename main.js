// Update Date
const dateEl = document.getElementById('current-date');
if (dateEl) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    dateEl.innerText = new Date().toLocaleDateString(undefined, options);
}

// View Switching Logic
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        // Update Sidebar
        document.querySelector('.nav-link.active').classList.remove('active');
        link.classList.add('active');

        // Update Content
        const viewId = link.getAttribute('data-view');
        const activeView = document.querySelector('.view-section.active');
        if (activeView) activeView.classList.remove('active');
        
        const targetView = document.getElementById(viewId);
        if (targetView) targetView.classList.add('active');
    });
});

// Interactions
document.addEventListener('click', (e) => {
    if (e.target.closest('.btn-primary')) {
        alert('Action Initiated: This module is currently in Simulation Mode.');
    }
});
