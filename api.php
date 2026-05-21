<?php
header('Content-Type: application/json');

try {

//$_SERVER is a PHP superglobal array that contains information about headers, paths, and script locations. 'REQUEST_METHOD' is a key that holds the HTTP method used to access the page (e.g., GET, POST, PUT, DELETE, etc.).
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? $_GET['id'] : null;

    // Connect to database using PDO
    $conn = new PDO("mysql:host=localhost;dbname=testdb", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle different HTTP methods
    switch ($method) {
        case 'GET':
            // Get user data - either specific user by ID or all users
            if ($id) {
                // Fetch single user
                $stmt = $conn->prepare("SELECT id, username, email, bulldog FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                // Return user data or error if not found
                echo json_encode($user ? $user : ['error' => 'User not found']);
            } else {
                // Fetch all users
                $stmt = $conn->prepare("SELECT id, username, email, bulldog FROM users");
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($users);
            }
            break;

case 'POST':
            // Create new user
            // Get data from JSON or form post
            $data = json_decode(file_get_contents('php://input'), true); 
            if (!$data) $data = $_POST;
            // Validate data
            if (!$data || !is_array($data)) {
                echo json_encode(['error' => 'Invalid data']);
                break;
            }
          
$username = $data['username'];
             $email = $data['email'];
             $password = $data['password'];
             $bulldog = isset($data['bulldog']) && $data['bulldog'] == '1' ? 1 : 0;
             if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                 echo json_encode(['error' => 'Invalid email format']);
                 break;
             }
             $hashed = password_hash($password, PASSWORD_DEFAULT);
            // Insert new user into database
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, bulldog) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashed, $bulldog]);
            echo json_encode(['message' => 'User created']);
            break;

case 'PUT':
              $data = json_decode(file_get_contents('php://input'), true);

              if (!$id) {
                  echo json_encode(['error' => 'ID required']);
                  break;
              }

              $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
              $stmt->execute([$id]);
              $user = $stmt->fetch(PDO::FETCH_ASSOC);

              if (!$user) {
                  echo json_encode(['error' => 'User not found']);
                  break;
              }

              $name = trim($data['username'] ?? $user['username']);
              $email = trim($data['email'] ?? $user['email']);
              $phone = $data['phone'] ?? $user['phone'];
              $bulldog = isset($data['bulldog']) && $data['bulldog'] == '1' ? 1 : 0;

              if (empty($name) || empty($email) || empty($phone)) {
                  echo json_encode(['error' => 'All fields are required']);
                  break;
              }

              if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                  echo json_encode(['error' => 'Invalid email format']);
                  break;
              }

              if (ctype_digit($phone) && strlen($phone) != 11) {
                  echo json_encode(['error' => 'Phone number must be exactly 11 digits']);
                  break;
              }

              $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, phone = ?, rolez = ? WHERE id = ?");
              $stmt->execute([$name, $email, $phone, $bulldog, $id]);
              echo json_encode(['message' => 'User updated successfully']);
              break;

        case 'DELETE':
            if ($id) {
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['message' => 'User deleted']);
            } else {
                echo json_encode(['error' => 'ID required']);
            }
            break;

             default:
            // Handle unsupported HTTP methods
            echo json_encode(['error' => 'Method not allowed']);
    }





} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}





?>