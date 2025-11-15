<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Clamping Dashboard')</title>

    <link rel="stylesheet" href="/../../styles/users.css">
    <link rel="stylesheet" href="/../../styles/payments.css">
    <link rel="stylesheet" href="/../../styles/clamping.css">
    <link rel="stylesheet" href="/../../styles/dashboard.css">
    <link rel="stylesheet" href="/../../styles/style.css">
    <link rel="stylesheet" href="/../../styles/dialog.css">
    <link rel="stylesheet" href="/../../styles/overlay.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    <div class="sidebar">
        @php
            $currentUser = auth()->user();
            $currentUser->load('details');
            $profilePhoto = $currentUser->details && $currentUser->details->photo 
                ? asset('storage/' . $currentUser->details->photo) 
                : asset('images/default-avatar.png');
            $userName = $currentUser->f_name . ' ' . $currentUser->l_name;
        @endphp
        
        <!-- Logo and Heading Section -->
        <div class="logo_content">
            <div class="logo_image_container">
                    <img src="{{ asset('images/VCMSlogo.png') }}" alt="Logo" class="sidebar-logo">
            </div>   
             <div class="logo_title">
                <div class="logo_name">Vehicle Clamping Management System</div>
            </div>
            
        </div>

        <!-- Navigation Menu -->
        <ul class="nav">
            <li>
                <a href="{{ route('dashboard') }}">
                    <i class='bx bx-grid-alt'></i>
                    <span class="link_name">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('clampings') }}">
                    <i class='bx bx-car'></i>
                    <span class="link_name">Clamping</span>
                </a>
            </li>
            <li>
                <a href="{{ route('payments') }}">
                    <i class='bx bx-user'></i>
                    <span class="link_name">Payments</span>
                </a>
            </li>
            <li>
                <a href="{{ route('users') }}">
                    <i class='bx bx-user'></i>
                    <span class="link_name">User Management</span>
                </a>
            </li>
        </ul>

    </div>

    <!-- Main Content -->
    <div class="home_content">
        <!-- Top bar -->
        <div class="topbar">
            <div class="text">Clamping Management Dashboard</div>
            <div class="profile" style="position: relative;">
                @php
                    $currentUser = auth()->user();
                    $currentUser->load('details');
                    $profilePhoto = $currentUser->details && $currentUser->details->photo 
                        ? asset('storage/' . $currentUser->details->photo) 
                        : asset('images/default-avatar.png');
                    $userName = $currentUser->f_name . ' ' . $currentUser->l_name;
                @endphp
                
                <!-- Profile Avatar and Dropdown -->
                <div class="profile-dropdown-container" id="profileDropdownToggle">
                    <div class="profile-info-wrapper">
                        <img src="{{ $profilePhoto }}" alt="Profile" class="profile-avatar">
                        <div class="profile-text-wrapper">
                            <span class="profile-name">{{ $userName }}</span>
                            <span class="profile-role">{{ $currentUser->role->name ?? 'Admin' }}</span>
                        </div>
                    </div>
                    <i class='bx bx-chevron-down' id="dropdownChevron"></i>
                </div>

                <!-- Profile Dropdown Menu -->
                <div id="profileDropdown" class="profile-dropdown" style="display: none;">
                    <div class="dropdown-header">
                        <img src="{{ $profilePhoto }}" alt="Profile" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #007bff;">
                        <div>
                            <div style="font-weight: 600; color: #333; font-size: 14px;">{{ $userName }}</div>
                            <div style="font-size: 12px; color: #666;">{{ $currentUser->email }}</div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="#" id="notificationsDropdownLink" class="dropdown-item">
                        <i class='bx bx-bell'></i>
                        <span>Notifications</span>
                        <span id="notificationBadgeDropdown" class="badge" style="display: none;">0</span>
                    </a>
                    <a href="{{ route('admin.archives') }}" class="dropdown-item">
                        <i class='bx bx-archive'></i>
                        <span>Archives</span>
                    </a>
                    <a href="{{ route('activity-logs') }}" class="dropdown-item">
                        <i class='bx bx-history'></i>
                        <span>Activity Logs</span>
                    </a>
                    <a href="{{ route('admin.profile') }}" class="dropdown-item">
                        <i class='bx bx-cog'></i>
                        <span>Settings</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" id="logoutLinkDropdown" class="dropdown-item logout-item">
                        <i class='bx bx-log-out'></i>
                        <span>Logout</span>
                    </a>
                </div>

                <!-- Notification Dropdown (separate, triggered by notifications link) -->
                <div id="notificationDropdown" class="notification-dropdown" style="position: absolute; top: 50px; right: 0; background: white; border: 1px solid #ddd; border-radius: 8px; width: 350px; max-height: 500px; overflow-y: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: none; z-index: 1001;">
                    <div style="padding: 15px; background: #f9f9f9; border-bottom: 1px solid #eee; font-weight: 600; color: #333; display: flex; justify-content: space-between; align-items: center;">
                        <span>Notifications</span>
                        <button onclick="document.getElementById('notificationDropdown').style.display='none'" style="background: none; border: none; color: #666; cursor: pointer; font-size: 18px;">&times;</button>
                    </div>
                    <div id="notificationList" style="max-height: 400px; overflow-y: auto;">
                        <div style="padding: 20px; text-align: center; color: #999;">
                            No new notifications
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Child container -->
        <div class="child-container">
            @yield('content')
        </div>
    </div>

    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

<style>
    /* Sidebar Logo and Heading Styles */
    .sidebar .logo_content {
        padding: 15px 0;
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 15px;
        text-align: center;
    }

    .logo_title {
        margin-bottom: 12px;
    }

    .logo_name {
        font-size: 24px;
        font-weight: 700;
        color: #2b35af;
        line-height: 1.3;
        margin-bottom: 2px;
    }

    .logo_subtitle {
        font-size: 11px;
        color: #666;
        font-weight: 500;
    }

    .logo_image_container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 5px 0;
    }

    .sidebar-logo {
        width: 600px;
        height: auto;
        object-fit: contain;
        max-width: 100%;
    }


    /* Topbar Profile Styles */
    .profile-dropdown-container {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .profile-dropdown-container:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .profile-info-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .profile-text-wrapper {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .profile-name {
        font-size: 14px;
        font-weight: 600;
        color: #ffffff;
        line-height: 1.2;
    }

    .profile-role {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.8);
        margin-top: 2px;
    }

    #dropdownChevron {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.9);
        transition: transform 0.3s;
    }

    /* Profile Dropdown Styles */
    .profile-dropdown {
        position: absolute;
        top: 60px;
        right: 0;
        background: white;
        border: 1px solid #ddd;
        border-radius: 12px;
        width: 280px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        z-index: 1000;
        overflow: hidden;
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        background: #f8f9fa;
        border-bottom: 1px solid #eee;
    }

    .dropdown-divider {
        height: 1px;
        background: #eee;
        margin: 5px 0;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        color: #333;
        text-decoration: none;
        transition: background 0.2s;
        position: relative;
    }

    .dropdown-item:hover {
        background: #f8f9fa;
    }

    .dropdown-item i {
        font-size: 20px;
        color: #666;
        min-width: 24px;
    }

    .dropdown-item span {
        flex: 1;
        font-size: 14px;
    }

    .dropdown-item .badge {
        background: #dc3545;
        color: white;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 11px;
        font-weight: 600;
    }

    .logout-item {
        color: #dc3545;
    }

    .logout-item:hover {
        background: #fee;
    }

    .logout-item i {
        color: #dc3545;
    }

    #dropdownChevron.active {
        transform: rotate(180deg);
    }

    .profile-dropdown-container:hover {
        opacity: 0.9;
    }
</style>

<script src="{{ asset('js/overlay.js') }}"></script>
<script src="{{ asset('js/payment.js') }}"></script>
<script>
    // Profile Dropdown Toggle
    const profileDropdownToggle = document.getElementById('profileDropdownToggle');
    const profileDropdown = document.getElementById('profileDropdown');
    const dropdownChevron = document.getElementById('dropdownChevron');
    const notificationsDropdownLink = document.getElementById('notificationsDropdownLink');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationList = document.getElementById('notificationList');
    const notificationBadgeDropdown = document.getElementById('notificationBadgeDropdown');

    // Toggle profile dropdown
    if (profileDropdownToggle) {
        profileDropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isOpen = profileDropdown.style.display === 'block';
            profileDropdown.style.display = isOpen ? 'none' : 'block';
            dropdownChevron.classList.toggle('active', !isOpen);
        });
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (profileDropdownToggle && !profileDropdownToggle.contains(e.target) && !profileDropdown.contains(e.target)) {
            profileDropdown.style.display = 'none';
            dropdownChevron.classList.remove('active');
        }
        if (notificationDropdown && !notificationsDropdownLink.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.style.display = 'none';
        }
    });

    // Toggle notification dropdown from menu item
    if (notificationsDropdownLink) {
        notificationsDropdownLink.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            // Close profile dropdown
            profileDropdown.style.display = 'none';
            dropdownChevron.classList.remove('active');
            // Toggle notification dropdown
            const isOpen = notificationDropdown.style.display === 'block';
            notificationDropdown.style.display = isOpen ? 'none' : 'block';
        });
    }

    // Fetch notifications every 10 seconds
    function fetchNotifications() {
        fetch('/api/notifications', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            const notifications = data.notifications || [];
            
            if (notifications.length > 0) {
                // Update badge in dropdown menu
                if (notificationBadgeDropdown) {
                    notificationBadgeDropdown.textContent = notifications.length;
                    notificationBadgeDropdown.style.display = 'inline-block';
                }
                
                notificationList.innerHTML = notifications.map(notif => `
                    <div style="padding: 12px 15px; border-bottom: 1px solid #f0f0f0; transition: background 0.2s; cursor: pointer;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                        <div style="font-weight: 600; color: #333; font-size: 13px; margin-bottom: 4px;">
                            ${notif.title}
                        </div>
                        <div style="color: #666; font-size: 12px; margin-bottom: 4px;">
                            ${notif.message}
                        </div>
                        <div style="color: #999; font-size: 11px;">
                            ${notif.time}
                        </div>
                    </div>
                `).join('');
            } else {
                if (notificationBadgeDropdown) {
                    notificationBadgeDropdown.style.display = 'none';
                }
                notificationList.innerHTML = '<div style="padding: 20px; text-align: center; color: #999;">No new notifications</div>';
            }
        })
        .catch(error => console.log('Notification fetch error:', error));
    }

    // Initial fetch and periodic updates
    fetchNotifications();
    setInterval(fetchNotifications, 10000);

    // Attach logout handler for both sidebar and dropdown
    (function () {
        const logoutLink = document.getElementById('logoutLink');
        const logoutLinkDropdown = document.getElementById('logoutLinkDropdown');
        const logoutForm = document.getElementById('logoutForm');
        
        if (logoutLink && logoutForm) {
            logoutLink.addEventListener('click', function (e) {
                e.preventDefault();
                if (confirm('Are you sure you want to log out?')) {
                    logoutForm.submit();
                }
            });
        }
        
        if (logoutLinkDropdown && logoutForm) {
            logoutLinkDropdown.addEventListener('click', function (e) {
                e.preventDefault();
                if (confirm('Are you sure you want to log out?')) {
                    logoutForm.submit();
                }
            });
        }
    })();
</script>

@stack('scripts') 

</body>
</html>
