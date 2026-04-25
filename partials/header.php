<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- HEADER MODERN -->
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>
    .header {
        width: 100%;
        height: 70px;
        background: #ffffff;
        padding: 0 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f1f1f1;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
    }

    .header .logo {
        font-size: 22px;
        font-weight: 700;
        color: #ff2f71;
    }

    .header .user-info {
        display: flex;
        align-items: center;
        gap: 15px;

    }

    .header .user-info img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 3px solid #ff2f71;
        padding: 2px;
        object-fit: cover;
    }

    /* USER AREA */
    .user-area {
        position: relative;
        margin-right: 30px;
    }

    /* FOTO PROFIL + USERNAME */
    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 12px;
        transition: background 0.3s ease;
    }

    .user-info:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .user-info img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 3px solid #ff2f71;
        object-fit: cover;
    }

    .user-info i {
        font-size: 14px;
    }

    /* DROPDOWN */
    .profile-dropdown {
        position: absolute;
        top: 65px;
        right: 0;
        width: 170px;
        background: #ffffff;
        border-radius: 14px;
        padding: 10px 0;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        display: none;
        flex-direction: column;
        animation: fadeIn 0.25s ease;
        z-index: 999;
    }

    .profile-dropdown.show {
        display: flex;
    }

    .profile-dropdown a {
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #333;
        font-size: 14px;
        text-decoration: none;
        transition: background 0.25s ease, padding-left 0.25s ease;
    }

    .profile-dropdown a:hover {
        background: #f7f7f7;
        padding-left: 25px;
    }

    /* ANIMASI */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="header">
    <div class="logo">SPK Beasiswa</div>

    <div class="user-area">
        <div class="user-info" onclick="toggleDropdown()">
            <span><?php echo $_SESSION['user'] ?? 'Admin'; ?></span>
            <img src="https://i.pravatar.cc/100" alt="User">
        </div>
    </div>

    <!-- DROPDOWN MENU -->
    <div class="profile-dropdown" id="profileDropdown">
        <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
        <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>
<script>
    function toggleDropdown() {
        document.getElementById("profileDropdown").classList.toggle("show");
    }

    // menutup dropdown jika klik di luar
    document.addEventListener("click", function(e) {
        const dropdown = document.getElementById("profileDropdown");
        const userArea = document.querySelector(".user-area");

        if (!userArea.contains(e.target)) {
            dropdown.classList.remove("show");
        }
    });
</script>