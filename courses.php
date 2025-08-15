<?php
class Course {
    private $conn;
    private $table_name = "courses";

    public $course_id;
    public $title;
    public $description;
    public $instructor_id;
    public $price;
    public $discount_price;
    public $duration_weeks;
    public $hours_per_week;
    public $level;
    public $image_url;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    function read() {
        $query = "SELECT c.course_id, c.title, c.description, c.price, c.discount_price, 
                  c.duration_weeks, c.hours_per_week, c.level, c.image_url,
                  u.user_id as instructor_id, CONCAT(u.first_name, ' ', u.last_name) as instructor_name
                  FROM " . $this->table_name . " c
                  LEFT JOIN users u ON c.instructor_id = u.user_id
                  ORDER BY c.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }


    function readOne() {
        $query = "SELECT c.course_id, c.title, c.description, c.price, c.discount_price, 
                  c.duration_weeks, c.hours_per_week, c.level, c.image_url,
                  u.user_id as instructor_id, CONCAT(u.first_name, ' ', u.last_name) as instructor_name
                  FROM " . $this->table_name . " c
                  LEFT JOIN users u ON c.instructor_id = u.user_id
                  WHERE c.course_id = ?
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->course_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->title = $row['title'];
        $this->description = $row['description'];
        $this->price = $row['price'];
        $this->discount_price = $row['discount_price'];
        $this->duration_weeks = $row['duration_weeks'];
        $this->hours_per_week = $row['hours_per_week'];
    }
}