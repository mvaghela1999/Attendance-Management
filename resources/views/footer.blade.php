<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navLinks = document.querySelectorAll('aside nav ul li a');
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const mainContentArea = document.getElementById('main-content-area');

        let isSidebarOpen = window.innerWidth >= 1024;

        // Function to set active menu item (for visual styling)
        function setActiveMenuItemVisual(selectedMenu) {
            navLinks.forEach(link => {
                const icon = link.querySelector('svg:first-child');
                const chevron = link.querySelector('svg:last-child');

                if (link.dataset.menu === selectedMenu) {
                    link.classList.add('bg-blue-500', 'text-white', 'shadow-md');
                    link.classList.remove('text-gray-700', 'hover:bg-blue-50', 'hover:text-blue-600');
                    if (icon) {
                        icon.classList.remove('text-gray-500');
                        icon.classList.add('text-white');
                    }
                    if (chevron) {
                        chevron.classList.remove('text-gray-400');
                        chevron.classList.add('text-white');
                    }
                } else {
                    link.classList.remove('bg-blue-500', 'text-white', 'shadow-md');
                    link.classList.add('text-gray-700', 'hover:bg-blue-50', 'hover:text-blue-600');
                    if (icon) {
                        icon.classList.remove('text-white');
                        icon.classList.add('text-gray-500');
                    }
                    if (chevron) {
                        chevron.classList.remove('text-white');
                        chevron.classList.add('text-gray-400');
                    }
                }
            });
        }

        // Set initial active state based on current page
        const currentPage = window.location.pathname.split('/').pop();
        if (currentPage === 'index.html' || currentPage === '') {
            setActiveMenuItemVisual('Dashboard');
        } else if (currentPage === 'users.html') {
            setActiveMenuItemVisual('Users');
        } else if (currentPage === 'attendance.html') {
            setActiveMenuItemVisual('Attendance');
        } else if (currentPage === 'reports.html') {
            setActiveMenuItemVisual('Reports');
        }

        // Function to toggle sidebar visibility
        function toggleSidebar() {
            isSidebarOpen = !isSidebarOpen;
            if (isSidebarOpen) {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.remove('opacity-0', 'pointer-events-none');
                sidebarOverlay.classList.add('opacity-50');
                if (window.innerWidth >= 1024) {
                    mainContentArea.classList.add('lg:ml-64');
                }
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.remove('opacity-50');
                sidebarOverlay.classList.add('opacity-0', 'pointer-events-none');
                if (window.innerWidth >= 1024) {
                    mainContentArea.classList.remove('lg:ml-64');
                }
            }
        }

        // Add click event listeners to navigation links (no longer changing content dynamically)
        navLinks.forEach(link => {
            link.addEventListener('click', (event) => {
                // event.preventDefault(); // Do not prevent default, let the browser navigate
                // Close sidebar on mobile after clicking a link
                if (window.innerWidth < 1024 && isSidebarOpen) {
                    toggleSidebar();
                }
            });
        });

        // Toggle sidebar on hamburger menu click
        sidebarToggle.addEventListener('click', toggleSidebar);

        // Close sidebar when overlay is clicked
        sidebarOverlay.addEventListener('click', toggleSidebar);

        // Handle window resize to adjust sidebar behavior
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.remove('opacity-50');
                sidebarOverlay.classList.add('opacity-0', 'pointer-events-none');
                isSidebarOpen = true;
                mainContentArea.classList.add('lg:ml-64');
            } else {
                if (isSidebarOpen) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebarOverlay.classList.add('opacity-50');
                    sidebarOverlay.classList.remove('opacity-0', 'pointer-events-none');
                } else {
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.remove('opacity-50');
                    sidebarOverlay.classList.add('opacity-0', 'pointer-events-none');
                }
                mainContentArea.classList.remove('lg:ml-64');
            }
        });
    });
</script>
<script>
    function showSection(sectionId) {
        // Hide all sections
        document.querySelectorAll('.settings-section').forEach(section => {
            section.classList.remove('active');
        });

        // Show selected section
        document.getElementById(sectionId).classList.add('active');

        // Update tab styling
        document.querySelectorAll('nav button').forEach(button => {
            if (button.textContent.toLowerCase().includes(sectionId)) {
                button.classList.add('border-blue-500', 'text-blue-600');
                button.classList.remove('border-transparent', 'text-gray-500');
            } else {
                button.classList.remove('border-blue-500', 'text-blue-600');
                button.classList.add('border-transparent', 'text-gray-500');
            }
        });
    }

    // Initialize with general settings visible
    document.addEventListener('DOMContentLoaded', function () {
        showSection('general');
    });
</script>