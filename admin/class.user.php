<?php

require_once 'dbConfig.php';

//require_once __DIR__ . '/../vendor/autoload.php'; // adjust path to vendor/autoload.php
require_once __DIR__ . '/mailer/PHPMailer.php';



class USER
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $db = $database->dbConnection();
        $this->conn = $db;
    }

    public function runQuery($sql)
    {
        $stmt = $this->conn->prepare($sql);
        return $stmt;
    }

    public function lastID()
    {
        return $this->conn->lastInsertId();
    }

    // General method to update booking status (pending, confirmed, cancelled)
    public function updateBookingStatus($id, $status)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE bookings SET status = :status WHERE id = :id");
            return $stmt->execute([
                ':status' => $status,
                ':id' => $id
            ]);
        } catch (PDOException $e) {
            error_log("Failed to update booking status: " . $e->getMessage());
            return false;
        }
    }

    // Confirm booking and send SMS (and/or email)
    public function confirmBooking($id)
    {
        try {
            // Update booking status to confirmed
            $stmt = $this->conn->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = :id");
            $stmt->execute([':id' => $id]);

            // Fetch user info for SMS
            $stmt = $this->conn->prepare("
                SELECT u.contact, u.user_name, b.package_name
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                WHERE b.id = :id
            ");
            $stmt->execute([':id' => $id]);
            $info = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($info && !empty($info['contact'])) {
                $smsText = "Dear {$info['user_name']}, your booking for {$info['package_name']} has been confirmed!";
                // TODO: Integrate your SMS API here, for example:
                // sendSMS($info['contact'], $smsText);
            }

            // Optionally, send email as well
            // if ($info && !empty($info['user_email'])) {
            //     $message = "Dear {$info['user_name']},<br>Your booking for {$info['package_name']} has been confirmed!";
            //     $this->sendMail($info['user_email'], $message, "Booking Confirmed");
            // }

            return true;
        } catch (PDOException $e) {
            error_log("Failed to confirm booking: " . $e->getMessage());
            return false;
        }
    }

    public function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    // Register a new user
    public function register($uname, $email, $upass, $code)
    {
        try {
            $hashed_pass = password_hash($upass, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("
                INSERT INTO users(user_name, user_email, user_pass, tokenCode) 
                VALUES(:uname, :email, :pass, :code)
            ");
            $stmt->execute([
                ':uname' => $uname,
                ':email' => $email,
                ':pass' => $hashed_pass,
                ':code' => $code
            ]);
            return true;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // Admin login
    public function adminLogin($email, $password)
    {
        try {
            $stmt = $this->conn->prepare("
                SELECT * FROM users 
                WHERE user_email = :email OR user_name = :email 
                LIMIT 1
            ");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                if ($user['status'] !== 'active') {
                    header('location: login.php?blocked');
                    exit;
                }

                if (password_verify($password, $user['user_pass'])) {
                    $_SESSION['user_session'] = $user['id'];
                    $_SESSION['user_type'] = $user['user_type'];

                    if (in_array($user['user_type'], ['manager', 'moderator'])) {
                        $this->setOnline($user['id'], true);
                    }

                    return true;
                }
            }
            return false;
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }

    public function is_logged_in()
    {
        return isset($_SESSION['user_session']);
    }

    public function logout()
    {
        session_destroy();
        $_SESSION['user_session'] = false;
    }

    public function adminlogout()
    {
        if (isset($_SESSION['user_session'])) {
            $this->setOnline($_SESSION['user_session'], false);
        }
        session_unset();
        session_destroy();
        return true;
    }

    private function setOnline($userId, $status)
    {
        $stmt = $this->conn->prepare("UPDATE users SET is_online = :status WHERE id = :id");
        $stmt->execute([
            ':status' => $status ? 1 : 0,
            ':id' => $userId
        ]);
    }

    public function sendMail($email, $message, $subject)
    {
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'admin@gmail.com';
        $mail->Password = ''; // App password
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

    public function toggleBlockUser($userId)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute([':id' => $userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $newStatus = ($user['status'] == 'active') ? 'inactive' : 'active';

                $stmt = $this->conn->prepare("UPDATE users SET status = :status WHERE id = :id");
                $stmt->execute([':status' => $newStatus, ':id' => $userId]);

                $message = "Hello " . $user['user_name'] . ",<br><br>";
                $message .= ($newStatus == 'inactive') 
                    ? "Your account has been <b>blocked</b> by the admin."
                    : "Your account has been <b>restored</b>. You can now log in.";
                $message .= "<br><br>Thank you.";

                $this->sendMail($user['user_email'], $message, "Account Status Changed");
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public function deleteUser($userId)
    {
        try {
            // Delete related bookings if any (optional, to clean up)
            $stmt = $this->conn->prepare("DELETE FROM bookings WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);

            // Delete the user
            $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
            return $stmt->execute([':id' => $userId]);
        } catch (PDOException $e) {
            error_log("Failed to delete user: " . $e->getMessage());
            return false;
        }
    }

    public function getConnection()
    {
        return $this->conn;
    }
}
