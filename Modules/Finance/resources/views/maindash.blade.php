<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexora Finance and Accounting</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
    background:#091d42;
    color:#fff;
}

.container{
    display:flex;
    height:calc(100vh - 128px);
}
    /*==========================
            HEADER
    ===========================*/
        .header {
            height: 128px;
            background: #0B1E3D;
            display: flex;
            align-items: center;
            justify-content: space-between; 
            z-index: 100;
            width: 100%;
            border-bottom: 2px solid #1B3A6B;
        }
        
        /* LEFT LOGO */
        .nexora-logo {
            display: block;
            margin: 16px 0 16px 16px; 

            height: 96px; 
            transition: .3s ease;
        }

        .nexora-logo:hover {
            transform: scale(1.02);
        }

        .nexora-logo img {
            height: 100%;
            object-fit: contain;
            transition: .3s ease;
        }

        .nexora-logo:hover img {
            filter: drop-shadow(0 8px 20px rgba(0,0,0,.25));
        }
                /* Dropdown */
        .dropdown-menu{
            position:absolute;
            top:60px;
            right:0;
            width:180px;
            background:#132C55;
            border:1px solid rgba(255,255,255,.08);
            border-radius:12px;
            overflow:hidden;
            display:none;
            box-shadow:0 15px 35px rgba(0,0,0,.35);
            z-index:999;
        }

        .dropdown-menu a,
        .dropdown-menu button{
            width:100%;
            display:block;
            padding:14px 18px;
            color:white;
            text-decoration:none;
            background:none;
            border:none;
            text-align:left;
            font-size:20px; 
            font-family:'Inter', sans-serif;
            cursor:pointer;
            transition:.2s;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover{
            background:#4A9EE8;
        }

        .dropdown-menu hr{
            border:none;
            border-top:1px solid rgba(255,255,255,.1);
        }

        /* Show menu */
        .user-menu.open .dropdown-menu{
            display:block;
        }
        


/*==========================
            SPLASH SCREEN
        ===========================*/
        #splash {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            z-index: 99999;
            transition: opacity .6s ease;
        }

        .circle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #0B1E3D;
            border-radius: 50%;
            animation: spread .5s ease-out forwards;
        }

        @keyframes spread {
            0% { transform: scale(0); }
            100% { transform: scale(350); }
        }

        .brand {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }

        .logo {
            width: 132px;
            height: 132px;
            opacity: 0;
            transform: scale(0) rotate(0deg);
            animation: logoIntro 0.5s ease forwards 0.8s, logoMove .8s ease forwards 2s;
        }

        @keyframes logoIntro {
            0% { opacity: 0; transform: scale(0) rotate(0deg); }
            100% { opacity: 1; transform: scale(1) rotate(360deg); }
        }

        @keyframes logoMove {
            from { transform: translateX(0); }
            to { transform: translateX(-170px); }
        }

        .banner {
            position: absolute;
            margin-left: 175px;
            width: 0;
            opacity: 0;
            transform: translateX(-80px);
            animation: bannerReveal .8s ease forwards 2.25s;
        }

        @keyframes bannerReveal {
            0% { width: 0; opacity: 0; transform: translateX(-150px); }
            100% { width: 420px; opacity: 1; transform: translateX(10px); }
        }

        /*==========================
            SIDEBAR
        ===========================*/
        .sidebar{
        width:355px;
        background:#0d2147;
        padding-LEFT:41px;
        padding-right:41px;
        border-right:1px solid rgba(255,255,255,.08);
        }
        .menu{
        list-style:none;
        margin-top:35px;
        }

        .menu li{
        display:flex;
        align-items:center;
        gap:10px;
        width:278px;
        height:61px;
        padding:10px 12px;
        border-radius:10px;
        cursor:pointer;
        color:#8A94A6;
        font-size:20px;
        font-family:'Inter', sans-serif;
        transition:.2s;
        }

        /* Hover */
        .menu li:hover{
            background:#4A9EE8;
            color:#fff;
        }

        /* Selected */
        .menu li.active{
            background:#4A9EE8;
            color:#fff;
        }

        .menu li.active .dash-icon,
        .menu li:hover .dash-icon{
            color:#fff;
        }
        .menu hr{
            margin:18px 0;
            border:.5px solid rgba(255,255,255,.08);
        }
        .main{
            flex:1;
            overflow:hidden;
            height:100%;
        }

        #contentFrame{
            width:100%;
            height:100%;
            border:none;
        }

        .dash-icon{
            width: 30px !important;
            height: 30px !important;  
            color: #1659A0;
            transition: 0.1s ease;  
        }
        
        /* USER MENU */
        .user-menu{
            position: relative;
            margin-right: 40px;
            cursor: pointer;
        }

        .user-icon{
            width:48px !important;
            height:48px !important;
            color:white;
            margin-right: 50px;
            transition:.2s;
        }

        .user-icon:hover{
            transform:scale(1.05);
        }

     /*==========================
        MAIN PAGE LAYOUT
     ===========================*/
        .main-wrapper {
            opacity: 0;
            animation: showPage .8s ease forwards 4.1s;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        @keyframes showPage {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }


        /* Profile dropdown styles */
.profile-dropdown {
  position: absolute;
  top: 78px;
  right: 20px;
  width: 320px;
  background: #e8f0fe;
  border-radius: 18px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.35);
  padding: 20px;
  z-index: 100;
  color: #1f2937;
  opacity: 0;
  transform: translateY(-8px);
  pointer-events: none;
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.profile-dropdown.open {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
}

.profile-dropdown-close {
  position: absolute;
  top: 10px;
  right: 16px;
  background: none;
  border: none;
  font-size: 22px;
  color: #5f6368;
  cursor: pointer;
  line-height: 1;
}

.profile-dropdown-email {
  text-align: center;
  font-size: 14px;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 2px;
}

.profile-dropdown-role {
  text-align: center;
  font-size: 12px;
  color: #5f6368;
  margin-bottom: 14px;
}

.profile-dropdown-avatar-wrap {
  position: relative;
  width: 72px;
  height: 72px;
  margin: 0 auto 10px;
}

.profile-dropdown-avatar {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background: #0b1e3d;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  font-weight: 600;
  overflow: hidden;
}

.profile-dropdown-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.profile-dropdown-edit {
  position: absolute;
  bottom: 0;
  right: 0;
  width: 24px;
  height: 24px;
  background: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 1px 4px rgba(0,0,0,0.2);
}

.profile-dropdown-edit svg {
  width: 14px;
  height: 14px;
  color: #5f6368;
}

.profile-dropdown-greeting {
  text-align: center;
  font-size: 18px;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 14px;
}

.profile-dropdown-manage {
  display: block;
  width: 100%;
  text-align: center;
  padding: 10px 16px;
  border: 1px solid #dadce0;
  border-radius: 999px;
  background: #fff;
  color: #1a73e8;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  margin-bottom: 18px;
  transition: background 0.15s ease;
}

.profile-dropdown-manage:hover {
  background: #f8f9fa;
}

.profile-dropdown-menu {
  list-style: none;
  padding: 0;
  margin: 0;
}

.profile-dropdown-menu li.logout form {
  margin: 0;
  padding: 0;
}

.profile-dropdown-menu li.logout button {
  all: unset;
  box-sizing: border-box;
  cursor: pointer;
}

.profile-dropdown-menu li a,
.profile-dropdown-menu li.logout button {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 10px;
  border-radius: 10px;
  color: #1f2937;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.15s ease;
  width: 100%;
  box-sizing: border-box;
}

.profile-dropdown-menu li a:hover,
.profile-dropdown-menu li.logout button:hover {
  background: rgba(26, 115, 232, 0.08);
}

.profile-dropdown-menu li a svg,
.profile-dropdown-menu li.logout button svg {
  width: 18px;
  height: 18px;
  color: #5f6368;
  flex-shrink: 0;
}

.profile-dropdown-menu li.logout a svg,
.profile-dropdown-menu li.logout button svg {
  color: #d93025;
}

.profile-dropdown-menu li.logout a,
.profile-dropdown-menu li.logout button {
  color: #d93025;
}

/* Mobile */
@media screen and (max-width: 768px) {
  .profile-dropdown {
    right: 12px;
    width: calc(100vw - 24px);
    max-width: 360px;
  }
}


    </style>
</head>

<body>

    <!-- Splash Screen -->
    <div id="splash">
        <div class="circle"></div>
        <div class="brand">
            <img src="{{asset('images/Nexora_Logo_Transparent.png')}}" class="logo" alt="Logo">
            <img src="{{asset('images/Banner Name White.png')}}" class="banner" alt="Banner">
        </div>
    </div>

        <!-- Top Navigation -->
        <header class="header">
            <a href="" class="nexora-logo" id="headerLogoBtn">
                <img src="{{asset('images/Banner Transparent.png')}}" alt="Nexora Logo">
            </a>
           
        <!-- TOP RIGHT MENU USER -->
                    
           <button
                type="button"
                onclick="toggleProfileDropdown()"
                id="profileTrigger"
                style="width:34px;height:34px;border-radius:50%;background:rgba(74,158,232,.15);overflow:hidden;display:flex;align-items:center;justify-content:center;flex-shrink:0;cursor:pointer;border:none;margin-right:40px;">
                <img src="{{ asset('images/icon.png') }}"
                    alt="User avatar"
                    style="width:100%;height:100%;object-fit:cover;display:block;">
            </button>
                
                <!-- Profile Dropdown -->
                <div id="profileDropdown" class="profile-dropdown">
                    <button type="button" class="profile-dropdown-close" onclick="toggleProfileDropdown()">&times;</button>
                    <div class="profile-dropdown-email">{{ session('employee_email', '') }}</div>
                    <div class="profile-dropdown-avatar-wrap">
                        <div class="profile-dropdown-avatar">
                            <img src="{{ asset('images/icon.png') }}" alt="User avatar">
                        </div>
                    </div>
                    <div class="profile-dropdown-greeting">Hi, {{ session('employee_name', 'User') }}!</div>
                    <ul class="profile-dropdown-menu">
                        <li>
                            <a href="#">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Settings
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Help
                            </a>
                        </li>
                        <li class="logout">
                            <form method="POST" action="{{ route('finance.logout') }}" style="margin:0;padding:0;">
                                @csrf
                                <button type="submit">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
    
</header>
        

<script>
    const SPLASH_DURATION = 4300;
    const splash = document.getElementById("splash");

    // 1. Hide splash screen after initial load
    setTimeout(() => {
        splash.style.opacity = "0";
        splash.style.pointerEvents = "none";
    }, SPLASH_DURATION);

    // 2. Smooth, fast fade-out for exiting the page
    function smoothExit(e, url) {
        e.preventDefault(); 
        
        // Create a quick white fade overlay
        const fader = document.createElement('div');
        fader.style.position = 'fixed';
        fader.style.inset = '0';
        fader.style.background = 'white';
        fader.style.opacity = '0';
        fader.style.transition = 'opacity 0.4s ease';
        fader.style.zIndex = '999999';
        document.body.appendChild(fader);

        // Trigger browser reflow to ensure the transition plays
        void fader.offsetWidth;
        fader.style.opacity = '1';

        // Redirect quickly after the screen goes white
        setTimeout(() => {
            window.location.href = url;
        }, 400); 
    }

    // Attach the new smooth exit to your links
    // (Note: This checks if the buttons exist first, so it works safely on both pages)
    
    const userMenu = document.querySelector(".user-menu");

if (userMenu) {
    userMenu.addEventListener("click", function (e) {
        e.stopPropagation();
        userMenu.classList.toggle("open");
    });

    document.addEventListener("click", function () {
        userMenu.classList.remove("open");
    });
}
//this part loads the content on the pain
function loadPage(page){
    document.getElementById("contentFrame").src = page;
}
function changePage(element, page) {

    // Remove active from every menu item
    document.querySelectorAll(".menu li").forEach(item => {
        item.classList.remove("active");
    });

    // Highlight the clicked one
    element.classList.add("active");

    // Load page into iframe (if using one)
    document.getElementById("contentFrame").src = page;
}

function toggleProfileDropdown() {
    document.getElementById('profileDropdown').classList.toggle('open');
}

document.addEventListener('click', function(e) {
    const profDrop = document.getElementById('profileDropdown');
    if (profDrop && !e.target.closest('[onclick*="Profile"]') && !e.target.closest('#profileDropdown')) {
        profDrop.classList.remove('open');
    }
});
</script>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <ul class="menu">
            <li id="dashboardBtn" class="active" onclick="changePage(this, '{{ route('finance.dashboard') }}')"><x-heroicon-s-squares-2x2 class="dash-icon" /><span>Dashboard</span></li>
            <li  onclick="changePage(this, '{{ route('finance.invoicedash') }}')"><x-heroicon-s-chart-bar class="dash-icon" /><span>Invoice</span></li>
            <li  onclick="changePage(this, '{{ route('finance.expensesdash') }}')"><x-heroicon-s-credit-card class="dash-icon" /><span>Expenses</span></li>
            <li  onclick="changePage(this, '{{ route('finance.salesdash') }}')"><x-heroicon-s-shopping-cart class="dash-icon" /><span>Sales</span></li>
            <li  onclick="changePage(this, '{{ route('finance.cashflowdash') }}')"><x-heroicon-s-banknotes class="dash-icon" /><span>Cash Flow</span></li>
            <li  onclick="changePage(this, '{{ route('finance.accountsdash') }}')"><x-heroicon-s-scale class="dash-icon" /><span>Accounts</span></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main">
        

    <iframe
        id="contentFrame"
        name="contentFrame"
        src="{{ route('finance.dashboard') }}" > 
    </iframe>
 


    </main>

</div>



</body>
</html>