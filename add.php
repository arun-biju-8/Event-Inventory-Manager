<?php
require_once 'config.php';

$errors = [];

$name = '';
$category = '';
$subcategory = '';
$details = '';
$quantity = 0;
$unit = 'pcs';
$item_condition = 'Good';
$remarks = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $subcategory = trim($_POST['subcategory'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;
    $unit = trim($_POST['unit'] ?? 'pcs');
    $item_condition = trim($_POST['item_condition'] ?? 'Good');
    $remarks = trim($_POST['remarks'] ?? '');

    // simple validation
    if ($name === '') {
        $errors[] = "Name is required.";
    }
    if ($category === '') {
        $errors[] = "Category is required.";
    }
    if ($quantity < 0) {
        $errors[] = "Quantity cannot be negative.";
    }

    $allowed_conditions = ['New', 'Good', 'Fair', 'Need Service'];
    if (!in_array($item_condition, $allowed_conditions, true)) {
        $item_condition = 'Good';
    }

    if (empty($errors)) {
        // insert into DB using prepared statement
        $sql = "INSERT INTO equipment (name, category, subcategory, details, quantity, unit, item_condition, remarks)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssisiss", $name, $category, $subcategory, $details, $quantity, $unit, $item_condition, $remarks);
            $exec = mysqli_stmt_execute($stmt);
            if ($exec) {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                // redirect to index after success
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Database error: " . mysqli_error($conn);
                mysqli_stmt_close($stmt);
            }
        } else {
            $errors[] = "Database prepare error: " . mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Add Equipment - StageKit</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <div class="topbar">
            <div class="left-links">
                <img class="navb-img" src="logoo.png">
                <a href="about.php" class="brand">StageKit</a>
                <a href="index.php">Equipment</a>

                <a class="active" href="add.php">Add Equipment</a>
            </div>
            <div class="right-links">
                <a href="about.php">About</a>
            </div>
        </div>

        <div class="hero enhanced-hero">
            <h1>Add Equipment</h1>
            <p class="lead">Fill basic details and save. Minimal inventory entry form.</p>
        </div>


        <?php if (!empty($errors)): ?>
            <div class="message error">
                <?php foreach ($errors as $e) {
                    echo htmlspecialchars($e) . "<br>";
                } ?>
            </div>
        <?php endif; ?>

        <form method="post" class="form-area" style="margin-top:18px;">
            <table class="form-table">
                <tr>
                    <th><label for="name">Name </label></th>
                    <td><input type="text" id="name" name="name" required placeholder="required"
                            value="<?php echo htmlspecialchars($name); ?>"></td>
                </tr>

                <tr>
                    <th><label for="category">Category </label></th>
                    <td>
                        <select id="category" name="category" required>
                            <option value="">-- Select --</option>
                            <option value="Sound" <?php if ($category === 'Sound')
                                echo 'selected'; ?>>Sound</option>
                            <option value="Light" <?php if ($category === 'Light')
                                echo 'selected'; ?>>Light</option>
                            <option value="Others" <?php if ($category === 'Others')
                                echo 'selected'; ?>>Others
                            </option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th><label for="subcategory">Subcategory</label></th>
                    <td><input type="text" id="subcategory" name="subcategory" placeholder="required"
                            value="<?php echo htmlspecialchars($subcategory); ?>"
                            placeholder="e.g., Mic, Speaker, Mixer"></td>
                </tr>

                <tr>
                    <th><label for="details">Details</label></th>
                    <td><textarea id="details" name="details"
                            rows="2"><?php echo htmlspecialchars($details); ?></textarea></td>
                </tr>

                <tr>
                    <th><label for="quantity">Quantity</label></th>
                    <td><input type="number" id="quantity" name="quantity" required placeholder="required"></td>
                </tr>

                <tr>
                    <th><label for="unit">Unit</label></th>
                    <td><input type="text" id="unit" name="unit" placeholder="pcs, set, box"></td>
                </tr>

                <tr>
                    <th><label for="item_condition">Condition</label></th>
                    <td>
                        <select id="item_condition" name="item_condition">
                            <option value="New" <?php if ($item_condition === 'New')
                                echo 'selected'; ?>>New</option>
                            <option value="Good" <?php if ($item_condition === 'Good')
                                echo 'selected'; ?>>Good
                            </option>
                            <option value="Fair" <?php if ($item_condition === 'Fair')
                                echo 'selected'; ?>>Fair
                            </option>
                            <option value="Need Service" <?php if ($item_condition === 'Need Service')
                                echo 'selected'; ?>>Need Service</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th><label for="remarks">Remarks</label></th>
                    <td><textarea id="remarks" name="remarks"
                            rows="3"><?php echo htmlspecialchars($remarks); ?></textarea></td>
                </tr>

                <tr>
                    <th></th>
                    <td>
                        <button class="button btn-submit" type="submit">Save Equipment</button>
                        <a class="button secondary" href="index.php"
                            style="text-decoration:none;padding:10px 14px;margin-left:8px;">Cancel</a>
                    </td>
                </tr>
            </table>
        </form>

    </div>
</body>

</html>