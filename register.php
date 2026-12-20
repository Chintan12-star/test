
<?php
include "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = password_hash($_POST["pass"], PASSWORD_DEFAULT);
    $phone = $_POST["phone"];
    $dob = $_POST["dob"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $account = $_POST["account"];
    $preferred = $_POST["preferred"];

    $check = $conn->prepare("SELECT id FROM user WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Email already registered.";
    } else {
        $sql = $conn->prepare("INSERT INTO user (fname,email,password,phone,DOB,address,city,acc_type,preferred) VALUES (?,?,?,?,?,?,?,?,?)");
        $sql->bind_param("sssssssss", $name, $email, $pass, $phone, $dob, $address, $city, $account, $preferred);
        if ($sql->execute()) {
            header("Location: login.php");
            exit;
        }
        $error = "Registration failed.";
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h1 class="text-center ">Register With Us</h1>

                <div
                    class="container col-5 rounded shadow p-5 "
                >
                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="" class="form-label">Full Name</label>
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Email</label>
                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                name="pass"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Phone Number</label>
                            <input
                                type="text"
                                class="form-control"
                                name="phone"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Date of Birth</label>
                            <input
                                type="date"
                                class="form-control"
                                name="dob"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Address</label>
                            <input
                                type="text"
                                class="form-control"
                                name="address"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">City</label>
                            <input
                                type="text"
                                class="form-control"
                                name="city"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                        <?php if ($error != "") echo "<div class='alert alert-danger'>$error</div>"; ?>
                        <label for="Account">Account Type </label><br>
                        <select name="account" id="Account" class="form-select" required>
                           <option value="">Choose Account Type</option>
                           <option value="customer">Customer</option>
                           <option value="staff">Staff</option>
                           
                        </select>
                        <br>
                        <br>
                        <label for="Preferred">Preferred Contact</label><br>
                        <select name="preferred" id="Preferred" class="form-select" required>
                           <option value="">Choose Preferred Contact</option>
                           <option value="Email">Email</option>
                           <option value="phone">Phone</option>
                           <option value="SMS">SMS</option>
                        </select>
                        <br>
                        
                        <button
                            type="submit"
                            class="btn btn-primary mt-5"
                            
                        >
                            Submit
                        </button>
                        

                    </form>

                </div>
                
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
