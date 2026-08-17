<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sathtern | Settings</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>


<body>


<div class="app">


    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">


        <!-- BRAND -->

        <div class="brand">

            <div class="brand-icon">

                <i class="fa-solid fa-graduation-cap"></i>

            </div>


            <div>

                <h2>Sathtern</h2>

                <span>
                    Internship Program
                </span>

            </div>

        </div>



        <!-- NAVIGATION -->

        <nav>


            <p class="menu-title">
                MAIN MENU
            </p>


            <!-- DASHBOARD -->

            <a
                href="index.php"
                class="nav-item"
            >

                <i class="fa-solid fa-chart-pie"></i>

                <span>
                    Dashboard
                </span>

            </a>


            <!-- STUDENTS -->

            <a
                href="index.php#students"
                class="nav-item"
            >

                <i class="fa-solid fa-user-graduate"></i>

                <span>
                    Students
                </span>

            </a>


            <!-- ADD STUDENT -->

            <a
                href="add_student.php"
                class="nav-item"
            >

                <i class="fa-solid fa-user-plus"></i>

                <span>
                    Add Student
                </span>

            </a>



            <!-- SYSTEM -->

            <p class="menu-title second">
                SYSTEM
            </p>


            <!-- SETTINGS -->

            <a
                href="settings.php"
                class="nav-item active"
            >

                <i class="fa-solid fa-gear"></i>

                <span>
                    Settings
                </span>

            </a>


        </nav>



        <!-- ================= SIDEBAR PROFILE ================= -->

        <div class="sidebar-footer">


            <div class="profile-mini">


                <div class="avatar">
                    SI
                </div>


                <div class="profile-info">

                    <strong>
                        Sathtern Intern
                    </strong>

                    <small>
                        Full Stack Development
                    </small>

                </div>


            </div>


        </div>


    </aside>



    <!-- ================= MAIN ================= -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">


            <div>

                <p class="welcome">
                    Welcome to Sathtern Internship Program 👋
                </p>

                <h1>
                    Settings
                </h1>

            </div>



            <div class="top-actions">


                <button class="icon-btn">

                    <i class="fa-regular fa-bell"></i>

                </button>



                <div class="top-profile">


                    <div class="avatar">
                        SI
                    </div>


                    <div>

                        <strong>
                            Sathtern Intern
                        </strong>

                        <small>
                            Full Stack Development
                        </small>

                    </div>


                </div>


            </div>


        </header>



        <!-- ================= SETTINGS CONTENT ================= -->

        <section class="settings-container">



            <!-- PROFILE -->

            <div class="settings-card">


                <div class="settings-card-header">


                    <div class="settings-icon">

                        <i class="fa-solid fa-user"></i>

                    </div>


                    <div>

                        <h2>
                            Profile
                        </h2>

                        <p>
                            Your internship profile information.
                        </p>

                    </div>


                </div>



                <div class="settings-grid">


                    <div class="setting-field">

                        <label>
                            Internship Name
                        </label>

                        <input
                            type="text"
                            value="Sathtern Intern"
                            readonly
                        >

                    </div>



                    <div class="setting-field">

                        <label>
                            Development Domain
                        </label>

                        <input
                            type="text"
                            value="Full Stack Development"
                            readonly
                        >

                    </div>


                </div>


            </div>



            <!-- INTERNSHIP -->

            <div class="settings-card">


                <div class="settings-card-header">


                    <div class="settings-icon">

                        <i class="fa-solid fa-briefcase"></i>

                    </div>


                    <div>

                        <h2>
                            Internship
                        </h2>

                        <p>
                            Information about your current internship.
                        </p>

                    </div>


                </div>



                <div class="info-list">


                    <!-- ORGANIZATION -->

                    <div class="info-row">


                        <div>

                            <span>
                                Organization
                            </span>

                            <strong>
                                Sathtern
                            </strong>

                        </div>


                        <i class="fa-solid fa-building"></i>


                    </div>



                    <!-- DOMAIN -->

                    <div class="info-row">


                        <div>

                            <span>
                                Domain
                            </span>

                            <strong>
                                Full Stack Development
                            </strong>

                        </div>


                        <i class="fa-solid fa-code"></i>


                    </div>



                    <!-- MODE -->

                    <div class="info-row">


                        <div>

                            <span>
                                Mode
                            </span>

                            <strong>
                                Virtual / Remote
                            </strong>

                        </div>


                        <i class="fa-solid fa-laptop"></i>


                    </div>


                </div>


            </div>



            <!-- SYSTEM -->

            <div class="settings-card">


                <div class="settings-card-header">


                    <div class="settings-icon">

                        <i class="fa-solid fa-sliders"></i>

                    </div>


                    <div>

                        <h2>
                            System
                        </h2>

                        <p>
                            Student Management System status.
                        </p>

                    </div>


                </div>



                <div class="system-options">


                    <!-- DATABASE -->

                    <div class="system-option">


                        <div class="option-left">


                            <div class="option-icon">

                                <i class="fa-solid fa-database"></i>

                            </div>


                            <div>

                                <strong>
                                    Database
                                </strong>

                                <small>
                                    MySQL database connection
                                </small>

                            </div>


                        </div>


                        <span class="online-badge">

                            <i class="fa-solid fa-circle"></i>

                            Connected

                        </span>


                    </div>



                    <!-- SERVER -->

                    <div class="system-option">


                        <div class="option-left">


                            <div class="option-icon">

                                <i class="fa-solid fa-server"></i>

                            </div>


                            <div>

                                <strong>
                                    System Status
                                </strong>

                                <small>
                                    Application availability
                                </small>

                            </div>


                        </div>


                        <span class="online-badge">

                            <i class="fa-solid fa-circle"></i>

                            Online

                        </span>


                    </div>



                    <!-- SECURITY -->

                    <div class="system-option">


                        <div class="option-left">


                            <div class="option-icon">

                                <i class="fa-solid fa-shield-halved"></i>

                            </div>


                            <div>

                                <strong>
                                    Security
                                </strong>

                                <small>
                                    Application protection
                                </small>

                            </div>


                        </div>


                        <span class="secure-badge">

                            <i class="fa-solid fa-check"></i>

                            Secure

                        </span>


                    </div>


                </div>


            </div>



            <!-- ABOUT -->

            <div class="settings-card about-card">


                <div class="about-icon">

                    <i class="fa-solid fa-graduation-cap"></i>

                </div>


                <div>


                    <h2>
                        Student Management System
                    </h2>


                    <p>
                        A full-stack student management application
                        developed as part of the Sathtern Internship Program.
                    </p>


                    <span>
                        Full Stack Development • 2026
                    </span>


                </div>


            </div>



        </section>



        <!-- ================= FOOTER ================= -->

        <footer>


            <span>
                © 2026 Sathtern Internship Program
            </span>


            <span>
                Student Management System • Full Stack Development
            </span>


        </footer>


    </main>


</div>


</body>

</html>