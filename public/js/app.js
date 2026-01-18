 // Function to toggle the sidebar visibility
function toggleSidebar() {
    // 1. Get the sidebar element
    const sidebar = document.getElementById('sidebar'); 
    
    // 2. The previous HTML used the 'active' class to show/hide the sidebar.
    // We toggle the 'active' class to show/hide it on small screens.
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
    
    // NOTE: The 'mainContent' manipulation (e.g., pushing the content) 
    // is currently handled by the Tailwind CSS media query using 'margin-left'. 
    // If you add a 'main-content' element and custom CSS for 'pushed', 
    // you would uncomment the following lines:
    /*
    const mainContent = document.querySelector('.content-area'); // Assuming content-area is your main content
    if (mainContent) {
        mainContent.classList.toggle('pushed'); 
    }
    */
}

// Function to check the window width and manage the sidebar state
function checkWidth() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return; // Exit if sidebar element doesn't exist

    // If screen is large (lg: 1024px, the Tailwind default), the custom CSS 
    // already forces the sidebar open via: transform: translateX(0) !important;
    // However, if your media query is based on 768px (md), we can manually manage the 'active' class.

    if (window.innerWidth >= 1024) { 
        // For large screens, ensure the 'active' class is removed/managed by CSS, 
        // as the fixed desktop layout is purely CSS driven (transform: translateX(0) !important).
        // On desktop, we want the menu icon to be hidden and sidebar always fixed.
        // We ensure 'active' is removed so mobile toggle doesn't interfere when resizing down.
        sidebar.classList.remove('active'); 
    } else {
        // On small screens, ensure the sidebar is initially hidden (no 'active' class) 
        // unless explicitly opened via the toggle button.
        sidebar.classList.remove('active'); 
    }
}

// Initial check
checkWidth();

// Add event listener for resizing
window.addEventListener("resize", checkWidth);

// Make the function globally accessible for the onclick event in the HTML
window.toggleSidebar = toggleSidebar;