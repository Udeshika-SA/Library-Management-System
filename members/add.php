<?php 
include '../auth/admin_check.php';
include '../includes/header.php'; 
include '../config/db.php';

$message = "";
$error = "";

/* =========================
   FORM SUBMIT
========================= */
if ($_POST) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    /* =========================
       VALIDATION
    ========================= */

    // Email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    }

    // Phone validation (10–15 digits)
    elseif (!empty($phone) && !preg_match("/^[0-9]{10,15}$/", $phone)) {
        $error = "Invalid phone number! Use 10–15 digits only.";
    }

    else {

        /* =========================
           CHECK DUPLICATE EMAIL
        ========================= */
        $check = $conn->prepare("SELECT COUNT(*) FROM members WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetchColumn() > 0) {
            $error = "Email already exists!";
        } else {

            /* =========================
               INSERT MEMBER
            ========================= */
            $conn->prepare("
                INSERT INTO members(name, email, phone, address, join_date) 
                VALUES(?,?,?,?,CURDATE())
            ")->execute([
                $name,
                $email,
                $phone,
                $address
            ]);

            $message = "Member added successfully!";
        }
    }
}
?>

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-4">

                <h4 class="mb-3">Add Member</h4>

                <!-- SUCCESS -->
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>

                <!-- ERROR -->
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">

                    <input class="form-control mb-3" 
                           name="name" 
                           placeholder="Full Name" 
                           required>

                    <input class="form-control mb-3" 
                           name="email" 
                           type="email"
                           placeholder="Email Address" 
                           required>

                    <input class="form-control mb-3" 
                           name="phone" 
                           type="tel"
                           pattern="[0-9]{10,15}"
                           placeholder="Phone Number (10–15 digits)">

                    <textarea class="form-control mb-3" 
                              name="address" 
                              placeholder="Address"></textarea>

                    <button class="btn btn-success w-100">
                        Save Member
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>

