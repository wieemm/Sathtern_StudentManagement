<?php

include "config.php";

/* Check student ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET["id"]);


/* Check if student exists */

$checkSql = "SELECT id FROM students WHERE id = ?";

$checkStmt = mysqli_prepare($conn, $checkSql);

mysqli_stmt_bind_param(
    $checkStmt,
    "i",
    $id
);

mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);


/* Student does not exist */

if (mysqli_num_rows($checkResult) == 0) {

    mysqli_stmt_close($checkStmt);

    header("Location: index.php");
    exit();
}

mysqli_stmt_close($checkStmt);


/* Delete student */

$sql = "DELETE FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);


if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    header("Location: index.php?success=student_deleted");
    exit();

} else {

    echo "Error deleting student: " . mysqli_stmt_error($stmt);

    mysqli_stmt_close($stmt);
}

?>