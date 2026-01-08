<?php
class Mentor
{
    private $db;
    private $user_id;
    private $years_of_experience;
    private $bio;

    // Constructor
    public function __construct($db = null)
    {
        if ($db) {
            $this->db = $db;
        } else {
            require_once __DIR__ . '/../config/database.php';
            $this->db = getDBConnection();
        }
    }
    // Get mentor by user ID
    public function getMentorByUserId($user_id)
    {
        $query = "SELECT * FROM Mentors WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $mentor = $result->fetch_assoc();
            $this->user_id = $mentor['user_id'];
            $this->years_of_experience = $mentor['years_of_experience'];
            $this->bio = $mentor['bio'];
            return true;
        }
        return false;
    }

    // Get all mentors with basic user info
    public function getAllMentors()
    {
        $query = "SELECT m.*, u.firstName, u.lastName, u.email, u.profile_picture 
                 FROM Mentors m
                 JOIN Users u ON m.user_id = u.user_id
                 ORDER BY u.firstName, u.lastName";
        $result = $this->db->query($query);
        $mentors = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $mentors[] = $row;
            }
        }

        return $mentors;
    }

    // Save mentor data
    public function save()
    {
        if ($this->isMentor($this->user_id)) {
            return $this->update();
        } else {
            return $this->create();
        }
    }

    // Create new mentor
    private function create()
    {
        $query = "INSERT INTO Mentors (user_id, years_of_experience, bio) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iis", $this->user_id, $this->years_of_experience, $this->bio);

        return $stmt->execute();
    }

    // Update existing mentor
    private function update()
    {
        $query = "UPDATE Mentors SET years_of_experience = ?, bio = ? WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isi", $this->years_of_experience, $this->bio, $this->user_id);

        return $stmt->execute();
    }

    // Check if user is a mentor
    public function isMentor($user_id)
    {
        $query = "SELECT COUNT(*) as count FROM Mentors WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            $row = $result->fetch_assoc();
            return $row['count'] > 0;
        }

        return false;
    }

    // Getters
    public function getUserId()
    {
        return $this->user_id;
    }
    public function getYearsOfExperience()
    {
        return $this->years_of_experience;
    }
    public function getBio()
    {
        return $this->bio;
    }

    // Setters
    public function setUserId($id)
    {
        $this->user_id = $id;
    }
    public function setYearsOfExperience($years)
    {
        $this->years_of_experience = $years;
    }
    public function setBio($bio)
    {
        $this->bio = $bio;
    }
}
