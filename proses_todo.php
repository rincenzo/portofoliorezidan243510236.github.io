<?php
// =============================================================================
// proses_todo.php - Backend CRUD untuk Todo List (tabel: todos)
// Menggunakan prepared statement (mysqli_prepare) supaya lebih aman dari SQL Injection
// =============================================================================
include 'koneksi.php';

// 1. CREATE - Tambah task baru (dikirim lewat form method="POST")
if (isset($_POST['add_task'])) {
    $task = trim($_POST['task_text']);
    if (!empty($task)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO todos (task_text, completed) VALUES (?, 0)");
        mysqli_stmt_bind_param($stmt, "s", $task);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: pert4.php#todo-app");
    exit();
}

// 2. UPDATE - Ubah status selesai / belum selesai (dikirim lewat link GET)
if (isset($_GET['toggle']) && isset($_GET['status'])) {
    $id         = (int) $_GET['toggle'];   // cast int = aman dari SQL injection
    $status     = (int) $_GET['status'];
    $new_status = ($status == 1) ? 0 : 1;

    $stmt = mysqli_prepare($conn, "UPDATE todos SET completed = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $new_status, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: pert4.php#todo-app");
    exit();
}

// 3. UPDATE - Edit isi task (dikirim lewat form tersembunyi, method POST)
if (isset($_POST['edit_task']) && isset($_POST['task_id'])) {
    $id      = (int) $_POST['task_id'];
    $newText = trim($_POST['task_text']);
    if (!empty($newText)) {
        $stmt = mysqli_prepare($conn, "UPDATE todos SET task_text = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $newText, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: pert4.php#todo-app");
    exit();
}

// 4. DELETE - Hapus task (dikirim lewat link GET)
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];           // cast int = aman dari SQL injection

    $stmt = mysqli_prepare($conn, "DELETE FROM todos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: pert4.php#todo-app");
    exit();
}

// Default redirect kalau diakses tanpa parameter yang dikenali
header("Location: pert4.php");
exit();
?>
