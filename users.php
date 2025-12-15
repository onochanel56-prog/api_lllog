<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
header("Content-Type: application/json");

require_once 'db.php';
$user = new Database();

$method = $_SERVER['REQUEST_METHOD'];
$id = intval($_GET['id'] ?? 0);

// ================= GET =================
if ($method === "GET") {
    $data = $user->fetch($id);
    echo json_encode($data);
    exit;
}

// ================= POST =================
if ($method === "POST") {
    $name  = $user->test_input($_POST['name']  ?? '');
    $email = $user->test_input($_POST['email'] ?? '');
    $phone = $user->test_input($_POST['phone'] ?? '');

    if ($user->insert($name, $email, $phone)) {
        echo $user->message("User added successfully", false);
    } else {
        echo $user->message("Failed to add user", true);
    }
    exit;
}

// ================= PUT =================
if ($method === 'PUT') {
    parse_str(file_get_contents('php://input'), $put_vars);

    $name  = $user->test_input($put_vars['name']  ?? '');
    $email = $user->test_input($put_vars['email'] ?? '');
    $phone = $user->test_input($put_vars['phone'] ?? '');

    if ($id > 0){
        if ($user->update($name, $email, $phone, $id)){
            echo $user->message("User updated successfully", false);
        } else {
            echo $user->message("Failed to update user", true);
        }
    } else {
        echo $user->message("User not found", true);
    }
    exit;
}
?>
