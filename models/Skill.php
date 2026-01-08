<?php
class Skill
{
    private $db;
    private $skill_id;
    private $skill_name;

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

    // Get skill by ID
    public function getSkillById($skill_id)
    {
        $query = "SELECT * FROM Skills WHERE skill_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $skill_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $skill = $result->fetch_assoc();
            $this->skill_id = $skill['skill_id'];
            $this->skill_name = $skill['skill_name'];
            return true;
        }
        return false;
    }

    // Get all skills
    public function getAllSkills()
    {
        $query = "SELECT * FROM Skills ORDER BY skill_name";
        $result = $this->db->query($query);
        $skills = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $skills[] = $row;
            }
        }

        return $skills;
    }

    // Get user skills
    public function getUserSkills($user_id)
    {
        $query = "SELECT s.*, us.skill_level 
                 FROM Skills s
                 JOIN UserSkills us ON s.skill_id = us.skill_id
                 WHERE us.user_id = ?
                 ORDER BY s.skill_name";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $skills = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $skills[] = $row;
            }
        }

        return $skills;
    }

    // Save skill data
    public function save()
    {
        if (isset($this->skill_id)) {
            return $this->update();
        } else {
            return $this->create();
        }
    }

    // Create new skill
    private function create()
    {
        $query = "INSERT INTO Skills (skill_name) VALUES (?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $this->skill_name);

        if ($stmt->execute()) {
            $this->skill_id = $this->db->insert_id;
            return true;
        }
        return false;
    }

    // Update existing skill
    private function update()
    {
        $query = "UPDATE Skills SET skill_name = ? WHERE skill_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("si", $this->skill_name, $this->skill_id);

        return $stmt->execute();
    }

    // Add skill to user
    public function addUserSkill($user_id, $skill_id, $skill_level)
    {
        $query = "INSERT INTO UserSkills (user_id, skill_id, skill_level) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iis", $user_id, $skill_id, $skill_level);

        return $stmt->execute();
    }

    // Remove skill from user
    public function removeUserSkill($user_id, $skill_id)
    {
        $query = "DELETE FROM UserSkills WHERE user_id = ? AND skill_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $user_id, $skill_id);

        return $stmt->execute();
    }

    // Getters
    public function getSkillId()
    {
        return $this->skill_id;
    }
    public function getSkillName()
    {
        return $this->skill_name;
    }

    // Setters
    public function setSkillName($name)
    {
        $this->skill_name = $name;
    }
}
