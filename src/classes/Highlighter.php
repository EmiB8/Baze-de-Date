<?php

class Highlighter {
    private $con;

    // public function __construct(mysqli $con) {
    public function __construct(PDO $con) {
        $this->con = $con;
    }

    public function toggleImportant($noteId) {
        // $stmt = $this->con->prepare("UPDATE notite SET important = NOT important WHERE id = ?");
        // $stmt->bind_param("i", $noteId);
        // return $stmt->execute();
        ##########################################
        $stmt = $this->con->prepare("UPDATE notite SET important = NOT important WHERE id = ?");
        return $stmt->execute([$noteId]);
    }

    public function isImportant($noteId) {
        // $stmt = $this->con->prepare("SELECT important FROM notite WHERE id = ?");
        // $stmt->bind_param("i", $noteId);
        // $stmt->execute();
        // $stmt->bind_result($important);
        // $stmt->fetch();
        // return $important == 1;
        ##########################################
        $stmt = $this->con->prepare("SELECT important FROM notite WHERE id = ?");
        $stmt->execute([$noteId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['important'] == 1;
    }
}