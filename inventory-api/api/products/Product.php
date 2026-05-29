<?php
class Product {
    private $conn;
    private $table = "products";

    public $id;
    public $name;
    public $category;
    public $price;
    public $stock;
    public $status;
    public $created_at;

    public function __construct($db) { $this->conn = $db; }

    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1");
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->name     = $row["name"];
            $this->category = $row["category"];
            $this->price    = $row["price"];
            $this->stock    = $row["stock"];
            $this->status   = $row["status"];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (name, category, price, stock, status)
                  VALUES (:name, :category, :price, :stock, :status)";
        $stmt = $this->conn->prepare($query);

        $this->name     = htmlspecialchars(strip_tags($this->name));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->price    = htmlspecialchars(strip_tags($this->price));
        $this->stock    = htmlspecialchars(strip_tags($this->stock));
        $this->status   = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":name",     $this->name);
        $stmt->bindParam(":category", $this->category);
        $stmt->bindParam(":price",    $this->price);
        $stmt->bindParam(":stock",    $this->stock);
        $stmt->bindParam(":status",   $this->status);

        if ($stmt->execute()) { $this->id = $this->conn->lastInsertId(); return true; }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET name=:name, category=:category, price=:price, stock=:stock, status=:status
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->name     = htmlspecialchars(strip_tags($this->name));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->price    = htmlspecialchars(strip_tags($this->price));
        $this->stock    = htmlspecialchars(strip_tags($this->stock));
        $this->status   = htmlspecialchars(strip_tags($this->status));
        $this->id       = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":name",     $this->name);
        $stmt->bindParam(":category", $this->category);
        $stmt->bindParam(":price",    $this->price);
        $stmt->bindParam(":stock",    $this->stock);
        $stmt->bindParam(":status",   $this->status);
        $stmt->bindParam(":id",       $this->id);

        if ($stmt->execute()) return true;
        return false;
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        if ($stmt->execute()) return true;
        return false;
    }
}
?>
