<?php
// Vulnerable API endpoints
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // CORS vulnerability
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['request']) ? $_GET['request'] : '';

// No authentication or authorization checks on most endpoints

switch($request) {
    case 'login':
        if ($method == 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $username = $data['username'];
            $password = $data['password'];
            
            // SQL Injection vulnerability - no input sanitization
            $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            $result = $conn->query($query);
            
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                echo json_encode([
                    'success' => true,
                    'user' => $user,
                    'session' => session_id() // Session ID disclosure
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            }
        }
        break;
        
    case 'register':
        if ($method == 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $username = $data['username'];
            $password = $data['password'];
            $email = $data['email'];
            
            // No input validation, SQL injection vulnerability
            $query = "INSERT INTO users (username, password, email) VALUES ('$username', '$password', '$email')";
            
            if ($conn->query($query)) {
                echo json_encode(['success' => true, 'message' => 'User registered']);
            } else {
                echo json_encode(['success' => false, 'message' => $conn->error]);
            }
        }
        break;
        
    case 'posts':
        if ($method == 'GET') {
            $search = isset($_GET['search']) ? $_GET['search'] : '';

            // SQL Injection in search
            if ($search) {
                $query = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE p.title LIKE '%$search%' OR p.content LIKE '%$search%'";
            } else {
                $query = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC";
            }

            $result = $conn->query($query);
            $posts = [];
            while ($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
            echo json_encode($posts);
        } elseif ($method == 'POST') {
            // No CSRF protection
            $data = json_decode(file_get_contents('php://input'), true);
            $title = $data['title'];
            $content = $data['content'];
            $user_id = $_SESSION['user_id'] ?? 1;
            
            // SQL Injection vulnerability
            $query = "INSERT INTO posts (user_id, title, content) VALUES ($user_id, '$title', '$content')";
            
            if ($conn->query($query)) {
                echo json_encode(['success' => true, 'id' => $conn->insert_id]);
            } else {
                echo json_encode(['success' => false, 'message' => $conn->error]);
            }
        }
        break;
        
    case 'post':
        if ($method == 'GET') {
            $id = $_GET['id'];
            // SQL Injection
            $query = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = $id";
            $result = $conn->query($query);
            
            if ($result && $result->num_rows > 0) {
                $post = $result->fetch_assoc();
                
                // Get comments
                $comment_query = "SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = $id";
                $comments_result = $conn->query($comment_query);
                $comments = [];
                while ($row = $comments_result->fetch_assoc()) {
                    $comments[] = $row;
                }
                $post['comments'] = $comments;
                
                echo json_encode($post);
            } else {
                echo json_encode(['error' => 'Post not found']);
            }
        }
        break;
        
    case 'comment':
        if ($method == 'POST') {
            // No CSRF protection, no authentication check
            $data = json_decode(file_get_contents('php://input'), true);
            $post_id = $data['post_id'];
            $comment = $data['comment'];
            $user_id = $_SESSION['user_id'] ?? 1;
            
            // SQL Injection
            $query = "INSERT INTO comments (post_id, user_id, comment) VALUES ($post_id, $user_id, '$comment')";
            
            if ($conn->query($query)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => $conn->error]);
            }
        }
        break;
        
    case 'users':
        // IDOR vulnerability - no authorization check
        $query = "SELECT id, username, email, role FROM users";
        $result = $conn->query($query);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
        break;
        
    case 'user':
        // IDOR vulnerability
        $id = $_GET['id'];
        $query = "SELECT * FROM users WHERE id = $id";
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            echo json_encode($result->fetch_assoc());
        }
        break;
        
    case 'update_user':
        if ($method == 'POST') {
            // Mass assignment vulnerability
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'];
            $username = $data['username'];
            $email = $data['email'];
            $role = $data['role'] ?? 'user'; // Can escalate privileges
            
            // SQL Injection
            $query = "UPDATE users SET username='$username', email='$email', role='$role' WHERE id=$id";
            
            if ($conn->query($query)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => $conn->error]);
            }
        }
        break;
        
    case 'delete_post':
        // No authorization check
        $id = $_GET['id'];
        $query = "DELETE FROM posts WHERE id = $id";
        $conn->query($query);
        echo json_encode(['success' => true]);
        break;
        
    case 'file_read':
        // Path traversal vulnerability
        $file = $_GET['file'];
        $content = file_get_contents($file);
        echo json_encode(['content' => $content]);
        break;
        
    case 'exec':
        // Command injection vulnerability
        $cmd = $_GET['cmd'];
        $output = shell_exec($cmd);
        echo json_encode(['output' => $output]);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid request']);
}
?>
