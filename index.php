
<?php

$error = "";
$success = false;

$fullname = "";
$studentid = "";
$email = "";
$phone = "";
$gender = "";
$department = "";
$year = "";

$departments = [
    "Computer Science",
    "Information Technology",
    "Software Engineering",
    "Electrical Engineering",
    "Biotechnology"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $studentid = trim($_POST["studentid"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $department = $_POST["department"] ?? "";
    $year = $_POST["year"] ?? "";

    // 1. Full Name
    if (empty($fullname)) {
        $error = "Full Name is required.";
    }
    elseif (!preg_match("/^[\p{L}\s]+$/u", $fullname)) {
        $error = "Full Name must contain only letters and spaces.";
    }

    // 2. Student ID
    elseif (empty($studentid)) {
        $error = "Student ID is required.";
    }

    // 3. Email
    elseif (empty($email)) {
        $error = "Email Address is required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid Email Address.";
    }

    // 4. Phone
    elseif (empty($phone)) {
        $error = "Phone Number is required.";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone Number must contain exactly 10 digits.";
    }

    // 5. Gender
    elseif (!in_array($gender, ["Male", "Female"], true)) {
        $error = "Please select Gender.";
    }

    // 6. Department
    elseif (!in_array($department, $departments, true)) {
        $error = "Please select a valid Department.";
    }

    // 7. Year
    elseif (!in_array($year, ["1", "2", "3", "4", "5"], true)) {
        $error = "Year of Study must be between 1 and 5.";
    }

    else {
        $success = true;
    }
}

function clean($data) {
    return htmlspecialchars($data, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow">

        <!-- Card Header -->
        <div class="card-header bg-primary text-white text-center">

            <h3>Student Registration Form</h3>

        </div>

        <!-- Card Body -->
        <div class="card-body p-4">

            <!-- Error Message -->
            <?php if (!empty($error)): ?>

                <div class="alert alert-danger">
                    <strong>Error!</strong>
                    <?php echo clean($error); ?>
                </div>

            <?php endif; ?>


            <!-- Registration Form -->
            <form method="POST" action="">

                <div class="row g-3">

                    <!-- First Column -->
                    <div class="col-12 col-md-6">

                        <div class="form-floating mb-3">

                            <input type="text"
                            name="fullname"
                            class="form-control"
                            id="fullname"
                            placeholder="Full Name"
                            value="<?php echo clean($fullname); ?>">

                            <label for="fullname">Full Name</label>

                        </div>

                        <div class="form-floating mb-3">

                            <input type="text"
                            name="studentid"
                            class="form-control"
                            id="studentid"
                            placeholder="Student ID"
                            value="<?php echo clean($studentid); ?>">

                            <label for="studentid">Student ID</label>

                        </div>

                        <div class="form-floating mb-3">

                            <input type="email"
                            name="email"
                            class="form-control"
                            id="email"
                            placeholder="Email Address"
                            value="<?php echo clean($email); ?>">

                            <label for="email">Email Address</label>

                        </div>

                        <div class="form-floating mb-3">

                            <input type="tel"
                            name="phone"
                            class="form-control"
                            id="phone"
                            placeholder="Phone Number"
                            value="<?php echo clean($phone); ?>">

                            <label for="phone">Phone Number</label>

                        </div>

                    </div>


                    <!-- Second Column -->
                    <div class="col-12 col-md-6">

                        <div class="form-floating mb-3">

                            <select name="gender"
                            class="form-select"
                            id="gender">

                                <option value="">Select Gender</option>

                                <option value="Male"
                                <?php if ($gender == "Male") echo "selected"; ?>>
                                    Male
                                </option>

                                <option value="Female"
                                <?php if ($gender == "Female") echo "selected"; ?>>
                                    Female
                                </option>

                            </select>

                            <label for="gender">Gender</label>

                        </div>


                        <div class="form-floating mb-3">

                            <select name="department"
                            class="form-select"
                            id="department">

                                <option value="">Select Department</option>

                                <?php foreach ($departments as $dept): ?>

                                    <option value="<?php echo clean($dept); ?>"
                                    <?php if ($department == $dept) echo "selected"; ?>>

                                        <?php echo clean($dept); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <label for="department">Department</label>

                        </div>


                        <div class="form-floating mb-3">

                            <select name="year"
                            class="form-select"
                            id="year">

                                <option value="">Select Year</option>

                                <?php for ($i = 1; $i <= 5; $i++): ?>

                                    <option value="<?php echo $i; ?>"
                                    <?php if ($year == (string)$i) echo "selected"; ?>>

                                        Year <?php echo $i; ?>

                                    </option>

                                <?php endfor; ?>

                            </select>

                            <label for="year">Year of Study</label>

                        </div>

                    </div>

                </div>


                <!-- Register Button -->
                <div class="d-grid mt-3">

                    <button type="submit"
                    class="btn btn-primary btn-lg">

                        Register Student

                    </button>

                </div>

            </form>


            <!-- Result Table: Below Form -->
            <?php if ($success): ?>

                <div class="alert alert-success text-center mt-4">

                    <h4>Registration Successful!</h4>

                    All information has been validated successfully.

                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover">

                        <thead class="table-primary">

                            <tr>
                                <th colspan="2" class="text-center">
                                    Student Registration Details
                                </th>
                            </tr>

                        </thead>

                        <tbody>

                            <tr>
                                <th>Full Name</th>
                                <td><?php echo clean($fullname); ?></td>
                            </tr>

                            <tr>
                                <th>Student ID</th>
                                <td><?php echo clean($studentid); ?></td>
                            </tr>

                            <tr>
                                <th>Email Address</th>
                                <td><?php echo clean($email); ?></td>
                            </tr>

                            <tr>
                                <th>Phone Number</th>
                                <td><?php echo clean($phone); ?></td>
                            </tr>

                            <tr>
                                <th>Gender</th>
                                <td><?php echo clean($gender); ?></td>
                            </tr>

                            <tr>
                                <th>Department</th>
                                <td><?php echo clean($department); ?></td>
                            </tr>

                            <tr>
                                <th>Year of Study</th>
                                <td><?php echo clean($year); ?></td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

        <!-- Card Footer -->
        <div class="card-footer text-center text-muted">

            Student Registration System

        </div>

    </div>

</div>

</body>
</html>
            <!--student result feature-->
            <!--practicing my first pull request-->