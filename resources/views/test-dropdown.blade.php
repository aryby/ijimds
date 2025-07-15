<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dropdown Test</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .test-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .auth-dropdown {
            background: #006798 !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15) !important;
            padding: 0.5rem 0 !important;
            min-width: 200px !important;
            margin-top: 0.5rem !important;
            z-index: 1050 !important;
        }
        
        .auth-dropdown .dropdown-item {
            color: #ffffff !important;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
            padding: 0.75rem 1.25rem;
        }
        
        .auth-dropdown .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            transform: translateX(5px);
        }
        
        .auth-toggle {
            color: #ffffff !important;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(0, 103, 152, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
        }
        
        .auth-toggle:hover {
            background: rgba(0, 103, 152, 1);
            color: #ffffff !important;
            transform: translateY(-1px);
        }
        
        /* Force dropdown to show */
        .dropdown-menu.show {
            display: block !important;
        }
        
        .auth-dropdown.show {
            display: block !important;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1 class="mb-4">Dropdown Test Page</h1>
        
        <div class="alert alert-info">
            <h5>Test Instructions:</h5>
            <ol>
                <li>Click the dropdown button below</li>
                <li>The dropdown should open and show menu items</li>
                <li>Click outside to close</li>
                <li>Check browser console for debug messages</li>
            </ol>
        </div>
        
        <div class="text-center">
            <div class="dropdown">
                <button class="auth-toggle dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle me-2"></i>Test User
                </button>
                <ul class="dropdown-menu auth-dropdown" aria-labelledby="userDropdown">
                    <li>
                        <div class="auth-user-info">
                            <div class="user-name">Test User</div>
                            <div class="user-role">Author</div>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-user-cog"></i>Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <button type="button" class="dropdown-item logout-btn w-100 text-start border-0 bg-transparent">
                            <i class="fas fa-sign-out-alt"></i>Logout
                        </button>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="mt-4">
            <h5>Debug Information:</h5>
            <div id="debug-info" class="bg-light p-3 rounded">
                <p>Check browser console (F12) for detailed debug information.</p>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('=== DROPDOWN TEST PAGE LOADED ===');
            
            // Initialize Bootstrap dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
            
            console.log('Dropdowns initialized:', dropdownList.length);
            
            // Additional debugging for auth dropdown
            const userDropdown = document.getElementById('userDropdown');
            if (userDropdown) {
                console.log('✅ User dropdown found:', userDropdown);
                
                // Add click event listener for debugging
                userDropdown.addEventListener('click', function(e) {
                    console.log('🖱️ Dropdown button clicked');
                });
                
                // Check if dropdown menu exists
                const dropdownMenu = userDropdown.nextElementSibling;
                if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                    console.log('✅ Dropdown menu found:', dropdownMenu);
                    
                    // Listen for show/hide events
                    dropdownMenu.addEventListener('show.bs.dropdown', function() {
                        console.log('📤 Dropdown showing');
                        document.getElementById('debug-info').innerHTML += '<p class="text-success">Dropdown showing</p>';
                    });
                    
                    dropdownMenu.addEventListener('shown.bs.dropdown', function() {
                        console.log('✅ Dropdown shown');
                        document.getElementById('debug-info').innerHTML += '<p class="text-success">Dropdown shown</p>';
                    });
                    
                    dropdownMenu.addEventListener('hide.bs.dropdown', function() {
                        console.log('📥 Dropdown hiding');
                        document.getElementById('debug-info').innerHTML += '<p class="text-warning">Dropdown hiding</p>';
                    });
                    
                    dropdownMenu.addEventListener('hidden.bs.dropdown', function() {
                        console.log('✅ Dropdown hidden');
                        document.getElementById('debug-info').innerHTML += '<p class="text-warning">Dropdown hidden</p>';
                    });
                } else {
                    console.log('❌ Dropdown menu not found');
                }
            } else {
                console.log('❌ User dropdown not found');
            }
        });
    </script>
</body>
</html> 