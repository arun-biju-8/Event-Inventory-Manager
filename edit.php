<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

if (!isset($conn) || !$conn) {
    die("<p style='color:red'>Database connection not found. Check config.php</p>");
}

// get id from query string
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$errors = [];

// fetch existing record
$sql = "SELECT * FROM equipment WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
if ($stmt === false) {
    die("DB error: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$equipment = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$equipment) {
    // not found
    header("Location: index.php");
    exit;
}

// initialize variables (sticky)
$name = $equipment['name'];
$category = $equipment['category'];
$subcategory = $equipment['subcategory'];
$details = $equipment['details'];
$quantity = (int) $equipment['quantity'];
$unit = $equipment['unit'] ?? 'pcs';
$item_condition = $equipment['item_condition'] ?? 'Good';
$remarks = $equipment['remarks'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $subcategory = trim($_POST['subcategory'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;
    $unit = trim($_POST['unit'] ?? 'pcs');
    $item_condition = trim($_POST['item_condition'] ?? 'Good');
    $remarks = trim($_POST['remarks'] ?? '');

    // validation
    if ($name === '')
        $errors[] = "Name is required.";
    if ($category === '')
        $errors[] = "Category is required.";
    if ($quantity < 0)
        $errors[] = "Quantity cannot be negative.";

    $allowed_conditions = ['New', 'Good', 'Fair', 'Need Service'];
    if (!in_array($item_condition, $allowed_conditions, true))
        $item_condition = 'Good';

    if (empty($errors)) {
        $update_sql = "UPDATE equipment
                       SET name = ?, category = ?, subcategory = ?, details = ?, quantity = ?, unit = ?, item_condition = ?, remarks = ?
                       WHERE id = ?";
        $u_stmt = mysqli_prepare($conn, $update_sql);
        if ($u_stmt === false) {
            $errors[] = "Prepare failed: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($u_stmt, "sssisissi", $name, $category, $subcategory, $details, $quantity, $unit, $item_condition, $remarks, $id);
            if (mysqli_stmt_execute($u_stmt)) {
                mysqli_stmt_close($u_stmt);
                mysqli_close($conn);
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Execute failed: " . mysqli_stmt_error($u_stmt);
                mysqli_stmt_close($u_stmt);
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Edit Equipment - StageKit</title>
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
                <a href="add.php">Add Equipment</a>
                <a class="active">Edit Equipment</a>

            </div>
            <div class="right-links">
        <a href="about.php">About</a>
      </div>
        </div>

        <div class="hero enhanced-hero">
            <h1>Edit Equipment — <?php echo $name; ?></h1>
            <p class="lead">Change fields and click Save to update.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="message error">
                <?php foreach ($errors as $e)
                    echo htmlspecialchars($e) . "<br>"; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="form-area" style="margin-top:18px;">
            <table class="form-table">
                <tr>
                    <th><label for="name">Name *</label></th>
                    <td><input type="text" id="name" name="name" required
                            value="<?php echo htmlspecialchars($name); ?>"></td>
                </tr>

                <tr>
                    <th><label for="category">Category *</label></th>
                    <td>
                        <select id="category" name="category" required>
                            <option value="">-- Select --</option>
                            <option value="Sound" <?php if ($category === 'Sound')
                                echo 'selected'; ?>>Sound</option>
                            <option value="Light" <?php if ($category === 'Light')
                                echo 'selected'; ?>>Light</option>
                            <option value="Others" <?php if ($category === 'Others')
                                echo 'selected'; ?>>Others</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th><label for="subcategory">Subcategory</label></th>
                    <td><input type="text" id="subcategory" name="subcategory"
                            value="<?php echo htmlspecialchars($subcategory); ?>"
                            placeholder="e.g., Mic, Speaker, Mixer"></td>
                </tr>

                <tr>
                    <th><label for="details">Details</label></th>
                    <td><textarea id="details" name="details"
                            rows="4"><?php echo htmlspecialchars($details); ?></textarea></td>
                </tr>

                <tr>
                    <th><label for="quantity">Quantity *</label></th>
                    <td><input type="number" id="quantity" name="quantity" min="0" required
                            value="<?php echo (int) $quantity; ?>"></td>
                </tr>

                <tr>
                    <th><label for="unit">Unit</label></th>
                    <td><input type="text" id="unit" name="unit" value="<?php echo htmlspecialchars($unit); ?>"
                            placeholder="pcs, set, box"></td>
                </tr>

                <tr>
                    <th><label for="item_condition">Condition</label></th>
                    <td>
                        <select id="item_condition" name="item_condition">
                            <option value="New" <?php if ($item_condition === 'New')
                                echo 'selected'; ?>>New</option>
                            <option value="Good" <?php if ($item_condition === 'Good')
                                echo 'selected'; ?>>Good</option>
                            <option value="Fair" <?php if ($item_condition === 'Fair')
                                echo 'selected'; ?>>Fair</option>
                            <option value="Need Service" <?php if ($item_condition === 'Need Service')
                                echo 'selected'; ?>>
                                Need Service</option>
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
                        <button class="button btn-submit" type="submit">Save Changes</button>
                        <a class="button secondary" href="index.php"
                            style="text-decoration:none;padding:10px 14px;margin-left:8px;">Cancel</a>
                    </td>
                </tr>
            </table>
        </form>

        <div style="margin-top:18px;" class="footer-note">Fields marked * are required.</div>
    </div>
</body>

</html>