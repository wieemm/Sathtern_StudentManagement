<?php
include "config.php";

$message = "";
$messageType = "";

/* Check student ID */
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET["id"]);


/* Update student */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $field = trim($_POST["field"]);

    if (
        empty($full_name) ||
        empty($email) ||
        empty($phone) ||
        empty($field)
    ) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } else {

        $sql = "UPDATE students
                SET full_name = ?, email = ?, phone = ?, field = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $full_name,
            $email,
            $phone,
            $field,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: index.php?success=student_updated");
            exit();

        } else {

            $message = "Error updating student: " . mysqli_error($conn);
            $messageType = "error";
        }

        mysqli_stmt_close($stmt);
    }
}


/* Get current student information */
$sql = "SELECT * FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sathtern | Edit Student</title>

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



        <nav>


            <p class="menu-title">
                MAIN MENU
            </p>


            <a
                href="index.php"
                class="nav-item"
            >

                <i class="fa-solid fa-chart-pie"></i>

                <span>
                    Dashboard
                </span>

            </a>


            <a
                href="index.php#students"
                class="nav-item"
            >

                <i class="fa-solid fa-user-graduate"></i>

                <span>
                    Students
                </span>

            </a>


            <a
                href="add_student.php"
                class="nav-item"
            >

                <i class="fa-solid fa-user-plus"></i>

                <span>
                    Add Student
                </span>

            </a>


            <p class="menu-title second">
                SYSTEM
            </p>


            <a
                href="#"
                class="nav-item"
            >

                <i class="fa-solid fa-gear"></i>

                <span>
                    Settings
                </span>

            </a>


        </nav>



        <div class="sidebar-footer">


            <div class="profile-mini">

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


                <i class="fa-solid fa-ellipsis"></i>

            </div>


        </div>


    </aside>



    <!-- ================= MAIN ================= -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">


            <div>

                <p class="welcome">
                    Student Management
                </p>

                <h1>
                    Edit Student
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



        <!-- ================= FORM ================= -->

        <section class="form-page">


            <div class="form-card">


                <!-- FORM HEADER -->

                <div class="form-heading">


                    <div class="large-form-icon">

                        <i class="fa-solid fa-user-pen"></i>

                    </div>


                    <div>

                        <span class="section-label">
                            STUDENT DATABASE
                        </span>

                        <h2>
                            Edit Student Information
                        </h2>

                        <p>
                            Update the student's information below.
                        </p>

                    </div>


                </div>



                <!-- ERROR MESSAGE -->

                <?php if (!empty($message)): ?>

                    <div class="message <?php echo $messageType; ?>">

                        <i class="fa-solid fa-circle-exclamation"></i>

                        <?php echo htmlspecialchars($message); ?>

                    </div>

                <?php endif; ?>



                <!-- FORM -->

                <form
                    method="POST"
                    action="edit_student.php?id=<?php echo $id; ?>"
                >


                    <div class="form-grid">


                        <!-- FULL NAME -->

                        <div class="form-group full">

                            <label>
                                Full Name
                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-user"></i>

                                <input
                                    type="text"
                                    name="full_name"
                                    value="<?php echo htmlspecialchars($student['full_name']); ?>"
                                    placeholder="Enter student's full name"
                                    required
                                >

                            </div>

                        </div>



                        <!-- EMAIL -->

                        <div class="form-group">

                            <label>
                                Email Address
                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-envelope"></i>

                                <input
                                    type="email"
                                    name="email"
                                    value="<?php echo htmlspecialchars($student['email']); ?>"
                                    placeholder="student@example.com"
                                    required
                                >

                            </div>

                        </div>



                        <!-- PHONE -->

                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-phone"></i>

                                <input
                                    type="text"
                                    name="phone"
                                    value="<?php echo htmlspecialchars($student['phone']); ?>"
                                    placeholder="+212 6 XX XX XX XX"
                                    required
                                >

                            </div>

                        </div>



                        <!-- FIELD -->

                        <div class="form-group full">

                            <label>
                                Field of Study
                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-book-open"></i>

                                <input
                                    type="text"
                                    name="field"
                                    value="<?php echo htmlspecialchars($student['field']); ?>"
                                    placeholder="e.g. Computer Science"
                                    required
                                >

                            </div>

                        </div>


                    </div>



                    <!-- BUTTONS -->

                    <div class="form-actions">


                        <a
                            href="index.php"
                            class="cancel-btn"
                        >

                            <i class="fa-solid fa-arrow-left"></i>

                            Cancel

                        </a>


                        <button
                            type="submit"
                            class="save-btn"
                        >

                            <i class="fa-solid fa-floppy-disk"></i>

                            Save Changes

                        </button>


                    </div>


                </form>


            </div>


        </section>



        <!-- FOOTER -->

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