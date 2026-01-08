// models/User.php
<?php
class User
{
    private $conn;

    // Constructor
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // User registration
    public function register($firstName, $lastName, $email, $password, $userRole)
    {
        // Check if email already exists
        if ($this->emailExists($email)) {
            return [
                'success' => false,
                'message' => 'Email already exists'
            ];
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $stmt = $this->conn->prepare("INSERT INTO Users (firstName, lastName, email, password, user_role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $firstName, $lastName, $email, $hashedPassword, $userRole);

        if ($stmt->execute()) {
            $userId = $stmt->insert_id;

            // If user is a mentee, add to Mentees table
            if ($userRole === 'Mentee') {
                $stmt = $this->conn->prepare("INSERT INTO Mentees (user_id, learning_goal) VALUES (?, '')");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
            }

            // If user is a mentor, add to Mentors table
            if ($userRole === 'Mentor') {
                $stmt = $this->conn->prepare("INSERT INTO Mentors (user_id, years_of_experience, bio) VALUES (?, 0, '')");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
            }

            return [
                'success' => true,
                'user_id' => $userId
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Registration failed'
            ];
        }
    }

    // User login
    public function login($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT user_id, firstName, lastName, email, password, user_role FROM Users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Update last login time
                $updateStmt = $this->conn->prepare("UPDATE Users SET last_login = NOW() WHERE user_id = ?");
                $updateStmt->bind_param("i", $user['user_id']);
                $updateStmt->execute();

                // Return user data without password
                unset($user['password']);
                return [
                    'success' => true,
                    'user' => $user
                ];
            }
        }

        return [
            'success' => false,
            'message' => 'Invalid email or password'
        ];
    }

    // Check if email exists
    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT 1 FROM Users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }
}
?>