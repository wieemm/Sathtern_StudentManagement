<?php
include "config.php";

$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$totalStudents = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sathtern | Student Management System</title>

    <link rel="stylesheet" href="css/style.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >
</head>

<body>

<div class="app">

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div>
                <h2>Sathtern</h2>
                <span>Internship Program</span>
            </div>

        </div>


        <nav>

            <p class="menu-title">MAIN MENU</p>

            <a href="index.php" class="nav-item active">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="index.php#students" class="nav-item">
    <i class="fa-solid fa-user-graduate"></i>
    <span>Students</span>
</a>

            <a href="add_student.php" class="nav-item">
                <i class="fa-solid fa-user-plus"></i>
                <span>Add Student</span>
            </a>


            <p class="menu-title second">SYSTEM</p>

           <a href="settings.php" class="nav-item">
    <i class="fa-solid fa-gear"></i>
    <span>Settings</span>
</a>

        </nav>


        <div class="sidebar-footer">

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
        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <p class="welcome">
                    Welcome to Sathtern Internship Program 👋
                </p>

                <h1>
                    Dashboard
                </h1>

            </div>


            <div class="top-actions">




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



        <!-- ================= STATISTICS ================= -->

        <section class="stats">


            <!-- TOTAL STUDENTS -->

            <div class="stat-card students-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-user-graduate"></i>

                </div>


                <div class="stat-info">

                    <span>
                        Total Students
                    </span>

                    <h2>
                        <?php echo $totalStudents; ?>
                    </h2>

                    <small>

                        <i class="fa-solid fa-users"></i>

                        Student records

                    </small>

                </div>

            </div>



            <!-- ACTIVE STUDENTS -->

            <div class="stat-card active-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-user-check"></i>

                </div>


                <div class="stat-info">

                    <span>
                        Active Students
                    </span>

                    <h2>
                        <?php echo $totalStudents; ?>
                    </h2>

                    <small>

                        <i class="fa-solid fa-circle-check"></i>

                        Currently enrolled

                    </small>

                </div>

            </div>



            <!-- DATABASE -->

            <div class="stat-card courses-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-database"></i>

                </div>


                <div class="stat-info">

                    <span>
                        Database
                    </span>

                    <h2>
                        MySQL
                    </h2>

                    <small>

                        <i class="fa-solid fa-circle-check"></i>

                        Connected

                    </small>

                </div>

            </div>



            <!-- SYSTEM -->

            <div class="stat-card system-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-server"></i>

                </div>


                <div class="stat-info">

                    <span>
                        System Status
                    </span>

                    <h2>
                        Online
                    </h2>

                    <small>

                        <i class="fa-solid fa-circle"></i>

                        All systems operational

                    </small>

                </div>

            </div>


        </section>



        <!-- ================= STUDENTS SECTION ================= -->

        <section
            class="content-card"
            id="students"
        >


            <!-- HEADER -->

            <div class="content-header">

                <div>

                    <span class="section-label">
                        STUDENT DATABASE
                    </span>

                    <h2>
                        Student Records
                    </h2>

                    <p>
                        Manage and organize all student information.
                    </p>

                </div>


                <a
                    href="add_student.php"
                    class="add-btn"
                >

                    <i class="fa-solid fa-plus"></i>

                    Add Student

                </a>

            </div>



            <!-- SEARCH TOOLBAR -->

            <div class="toolbar">


                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search by name, email, field..."
                        onkeyup="searchStudents()"
                    >

                </div>


               
            </div>



            <!-- ================= TABLE ================= -->

            <div class="table-wrapper">

                <table id="studentsTable">


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                STUDENT
                            </th>

                            <th>
                                EMAIL
                            </th>

                            <th>
                                PHONE
                            </th>

                            <th>
                                FIELD
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTIONS
                            </th>

                        </tr>

                    </thead>



                    <tbody>


                    <?php if ($totalStudents > 0): ?>


                        <?php while ($student = mysqli_fetch_assoc($result)): ?>


                            <tr>


                                <!-- ID -->

                                <td>

                                    <span class="student-id">

                                        #<?php
                                        echo $student['id'];
                                        ?>

                                    </span>

                                </td>



                                <!-- STUDENT -->

                                <td>

                                    <div class="student-info">


                                        <div class="student-avatar">

                                            <?php

                                            echo strtoupper(
                                                substr(
                                                    $student['full_name'],
                                                    0,
                                                    1
                                                )
                                            );

                                            ?>

                                        </div>


                                        <div>

                                            <strong>

                                                <?php

                                                echo htmlspecialchars(
                                                    $student['full_name']
                                                );

                                                ?>

                                            </strong>


                                            <small>
                                                Student
                                            </small>

                                        </div>


                                    </div>

                                </td>



                                <!-- EMAIL -->

                                <td>

                                    <span class="email">

                                        <?php

                                        echo htmlspecialchars(
                                            $student['email']
                                        );

                                        ?>

                                    </span>

                                </td>



                                <!-- PHONE -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $student['phone']
                                    );

                                    ?>

                                </td>



                                <!-- FIELD -->

                                <td>

                                    <span class="field-badge">

                                        <?php

                                        echo htmlspecialchars(
                                            $student['field']
                                        );

                                        ?>

                                    </span>

                                </td>



                                <!-- STATUS -->

                                <td>

                                    <span class="status">

                                        <span></span>

                                        Active

                                    </span>

                                </td>



                                <!-- ACTIONS -->

                                <td>

                                    <div class="actions">


                                        <!-- EDIT -->

                                        <a
                                            href="edit_student.php?id=<?php echo $student['id']; ?>"
                                            class="action edit"
                                            title="Edit student"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                        </a>



                                        <!-- DELETE -->

                                        <a
                                            href="delete_student.php?id=<?php echo $student['id']; ?>"
                                            class="action delete"
                                            title="Delete student"
                                            onclick="return confirm('Are you sure you want to delete this student?');"
                                        >

                                            <i class="fa-solid fa-trash"></i>

                                        </a>


                                    </div>

                                </td>


                            </tr>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <!-- EMPTY DATABASE -->

                        <tr>

                            <td colspan="7">


                                <div class="empty-state">


                                    <div>

                                        <i class="fa-solid fa-user-graduate"></i>

                                    </div>


                                    <h3>
                                        No students yet
                                    </h3>


                                    <p>
                                        Start by adding your first student.
                                    </p>


                                    <a href="add_student.php">

                                        + Add Student

                                    </a>


                                </div>


                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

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


<!-- JAVASCRIPT -->

<script src="js/script.js"></script>


</body>

</html>