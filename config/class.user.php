<?php
//error_reporting(0);

require_once 'dbconfig.php';

class USER
{
    private $conn;

   public function __construct()
{
    $database = new Database();
    $this->conn = $database->dbConnection();
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}


    public function runQuery($sql)
    {
        $stmt = $this->conn->prepare($sql);
        return $stmt;
    }

    

     public function is_logged_in()
    {
        return isset($_SESSION['user_session']);
    }

    
    // Return last inserted ID
    public function lastID()
    {
        return $this->conn->lastInsertId();
    }

    // User registration method
    public function register($username, $f_name, $l_name, $contact, $email, $password, $gender)
    {
        try {
            // Check if username is reserved
            if (strtolower($username) === 'admin') {
                return "Username 'admin' is reserved!";
            }

            // Check if username exists
            $stmt = $this->conn->prepare("SELECT id FROM users WHERE user_name = :username");
            $stmt->execute([':username' => $username]);

            if ($stmt->rowCount() > 0) {
                return "Username already exists!";
            }

            // Check if email exists
            $stmt = $this->conn->prepare("SELECT id FROM users WHERE user_email = :email");
            $stmt->execute([':email' => $email]);

            if ($stmt->rowCount() > 0) {
                return "Email already exists!";
            }

            // Hash password securely
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = $this->conn->prepare("
                INSERT INTO users(user_name, f_name, l_name, contact, user_email, user_pass, gender)
                VALUES(:username, :f_name, :l_name, :contact, :email, :password, :gender)
            ");

            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":f_name", $f_name);
            $stmt->bindParam(":l_name", $l_name);
            $stmt->bindParam(":contact", $contact);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":password", $hashed_password);
            $stmt->bindParam(":gender", $gender);

            $stmt->execute();

            return "Account created successfully!";
        } catch (PDOException $e) {
            // Better to log errors instead of returning them directly in production
            return $e->getMessage();
        }
    }

    // Verify user email/token
    public function verifyUser($id, $code)
    {
        try {
            $stmt = $this->runQuery("SELECT * FROM users WHERE id = :uid AND tokenCode = :code LIMIT 1");
            $stmt->execute([
                ':uid' => $id,
                ':code' => $code
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($stmt->rowCount() == 1) {
                if ($user['status'] == 0) {
                    $stmt = $this->runQuery("UPDATE users SET status = 1 WHERE id = :uid");
                    $stmt->execute([':uid' => $id]);
                    return "success";
                } else {
                    return "already_verified";
                }
            } else {
                return "invalid";
            }
        } catch (PDOException $e) {
            // Log error in production
            return "error";
        }
    }

    // Login user
    public function login($username, $password)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE user_name = :uname OR user_email = :uemail LIMIT 1");
            $stmt->execute([
                ':uname' => $username,
                ':uemail' => $username
            ]);

            $userRow = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($stmt->rowCount() > 0) {
                if (!password_verify($password, $userRow['user_pass'])) {
                    return "wrong_password";
                }
                if ($userRow['status'] == 0) {
                    return "inactive";
                }

                $_SESSION['user_session'] = $userRow['id'];
                return true;
            } else {
                return "not_found";
            }
        } catch (PDOException $e) {
            // Log error in production
            return "error";
        }
    }

    // Get logged in user details
    public function getUser()
    {
        if (isset($_SESSION['user_session'])) {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute([':id' => $_SESSION['user_session']]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }

    // Redirect helper
    public function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    // Check username availability
    public function checkUsernameAvailability($username)
    {
        try {
            // Check if username is reserved
            if (strtolower($username) === 'admin') {
                return ['available' => false, 'message' => 'Username \'admin\' is reserved'];
            }

            // Check if username exists
            $stmt = $this->conn->prepare("SELECT id FROM users WHERE user_name = :username");
            $stmt->execute([':username' => $username]);

            if ($stmt->rowCount() > 0) {
                return ['available' => false, 'message' => 'Username already taken'];
            }

            return ['available' => true, 'message' => 'Username available'];
        } catch (PDOException $e) {
            return ['available' => false, 'message' => 'Error checking username'];
        }
    }

    // Send mail function
    public function sendMail($email, $message, $subject)
    {
        require_once 'mailer/PHPMailer.php';
        require_once 'mailer/SMTP.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer();

        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'admin@gmail.com'; // your email
        $mail->Password = '';        // your app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('admin@gmail.com', 'Cogent');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        if (!$mail->send()) {
            $_SESSION['mailError'] = $mail->ErrorInfo;
            return false;
        }

        return true;
    }
}

?>
