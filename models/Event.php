<?php
class Event
{
    private $db;
    private $event_id;
    private $title;
    private $event_date;
    private $event_description;
    private $location;
    private $category;
    private $image;
    private $max_participants;
    private $created_by;
    private $created_at;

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

    // Get event by ID
    public function getEventById($event_id)
    {
        $query = "SELECT * FROM Events WHERE event_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $event = $result->fetch_assoc();
            $this->setEventData($event);
            return true;
        }
        return false;
    }

    // Set event data from array
    private function setEventData($event)
    {
        $this->event_id = $event['event_id'];
        $this->title = $event['title'];
        $this->event_date = $event['event_date'];
        $this->event_description = $event['event_description'];
        $this->location = $event['location'];
        $this->category = $event['category'];
        $this->image = $event['image'];
        $this->max_participants = $event['max_participants'];
        $this->created_by = $event['created_by'];
        $this->created_at = $event['created_at'];
    }

    // Get all events
    public function getAllEvents()
    {
        $query = "SELECT * FROM Events ORDER BY event_date ASC";
        $result = $this->db->query($query);
        $events = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $events[] = $row;
            }
        }

        return $events;
    }

    // Save event data
    public function save()
    {
        if (isset($this->event_id)) {
            return $this->update();
        } else {
            return $this->create();
        }
    }

    // Create new event
    private function create()
    {
        $query = "INSERT INTO Events (title, event_date, event_description, location, category, image, max_participants, created_by) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "ssssssii",
            $this->title,
            $this->event_date,
            $this->event_description,
            $this->location,
            $this->category,
            $this->image,
            $this->max_participants,
            $this->created_by
        );

        if ($stmt->execute()) {
            $this->event_id = $this->db->insert_id;
            return true;
        }
        return false;
    }

    // Update existing event
    private function update()
    {
        $query = "UPDATE Events SET 
                 title = ?, 
                 event_date = ?, 
                 event_description = ?, 
                 location = ?, 
                 category = ?, 
                 image = ?, 
                 max_participants = ? 
                 WHERE event_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "sssssiii",
            $this->title,
            $this->event_date,
            $this->event_description,
            $this->location,
            $this->category,
            $this->image,
            $this->max_participants,
            $this->event_id
        );

        return $stmt->execute();
    }

    // Getters
    public function getEventId()
    {
        return $this->event_id;
    }
    public function getTitle()
    {
        return $this->title;
    }
    public function getEventDate()
    {
        return $this->event_date;
    }
    public function getDescription()
    {
        return $this->event_description;
    }
    public function getLocation()
    {
        return $this->location;
    }
    public function getCategory()
    {
        return $this->category;
    }
    public function getImage()
    {
        return $this->image;
    }
    public function getMaxParticipants()
    {
        return $this->max_participants;
    }
    public function getCreatedBy()
    {
        return $this->created_by;
    }
    public function getCreatedAt()
    {
        return $this->created_at;
    }

    // Setters
    public function setTitle($title)
    {
        $this->title = $title;
    }
    public function setEventDate($date)
    {
        $this->event_date = $date;
    }
    public function setDescription($desc)
    {
        $this->event_description = $desc;
    }
    public function setLocation($location)
    {
        $this->location = $location;
    }
    public function setCategory($category)
    {
        $this->category = $category;
    }
    public function setImage($image)
    {
        $this->image = $image;
    }
    public function setMaxParticipants($max)
    {
        $this->max_participants = $max;
    }
    public function setCreatedBy($user_id)
    {
        $this->created_by = $user_id;
    }
}
