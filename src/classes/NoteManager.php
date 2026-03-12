<?php
class NoteManager {
    private $con;

    public function __construct($con) {
        $this->con = $con;
    }

    public function addNote($title, $content, $email) {
        // $title = mysqli_real_escape_string($this->con, $title);
        // $content = mysqli_real_escape_string($this->con, $content);
        // $email = mysqli_real_escape_string($this->con, $email);
        // $sql = "INSERT INTO notite (title, content, user_email) VALUES ('$title', '$content', '$email')";
        // return mysqli_query($this->con, $sql);
        ##########################################
        $sql = "INSERT INTO notite (title, content, user_email) VALUES (?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$title, $content, $email]);
    }

    public function getNotes($email){
        // $email = mysqli_real_escape_string($this->con, $email);
        // $sql = "SELECT * FROM notite WHERE user_email = '$email' ORDER BY id DESC";
        // $result = mysqli_query($this->con, $sql);
        // $notes = [];
        // if ($result) {
        //     while($row = mysqli_fetch_assoc($result)){
        //         $notes[] = $row;
        //     }
        // }
        // return $notes;
        ##########################################
        $sql = "SELECT * FROM notite WHERE user_email = ? ORDER BY id DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteNote($id){
        // $id = intval($id);
        // return mysqli_query($this->con,"DELETE FROM notite WHERE id = '$id'");
        ##########################################
        $id = intval($id);
        $stmt = $this->con->prepare("DELETE FROM notite WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateNote($id, $title, $content){
        // $id = intval($id);
        // $title = mysqli_real_escape_string($this->con,$title);
        // $content = mysqli_real_escape_string($this->con,$content);
        // $sql = "UPDATE notite SET title = '$title', content= '$content' WHERE id = '$id'";
        // return mysqli_query($this->con,$sql);
        ##########################################
        $id = intval($id);
        $sql = "UPDATE notite SET title = ?, content = ? WHERE id = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$title, $content, $id]);
    }
}