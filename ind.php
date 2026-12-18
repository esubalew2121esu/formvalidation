```php
<?php
$students = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $student_id = trim($_POST["student_id"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if (empty($name)) {
        $errors[] = "Student name is required.";
    }

    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (empty($errors)) {
        $students[] = [
            "name" => htmlspecialchars($name),
            "student_id" => htmlspecialchars($student_id),
            "email" => htmlspecialchars($email)
        ];

        $success = "Student registered successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3 class="text-center mb-0">Student Management System</h3>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-12 col-md-6">

                    <h4>Student Registration</h4>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-1"><?= $error ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($success)): ?>
                        <div class="alert alert-success">
                            <?= $success ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="form-floating mb-3">
                            <input type="text" name="name"
                                   class="form-control"
                                   placeholder="Student Name">
                            <label>Student Name</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" name="student_id"
                                   class="form-control"
                                   placeholder="Student ID">
                            <label>Student ID</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" name="email"
                                   class="form-control"
                                   placeholder="Email">
                            <label>Email Address</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Register Student
                        </button>

                    </form>

                </div>

                <div class="col-12 col-md-6">

                    <h4>Registration Results</h4>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>ID</th>
                                    <th>Email</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?= $student["name"] ?></td>
                                        <td><?= $student["student_id"] ?></td>
                                        <td><?= $student["email"] ?></td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            No student registered yet.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

</body>
</html>
```