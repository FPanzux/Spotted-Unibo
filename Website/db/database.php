<?php
class DatabaseHelper{
    private $db;

    // Costruttore classe DatabaseHelper
    public function __construct($servername, $username, $password, $dbname, $port){
        $this->db = new mysqli($servername, $username, $password, $dbname, $port);
        $this->db->set_charset('utf8mb4'); // forzo l'utilizzo di UTF-8

        if($this->db->connect_error){
            die("Connessione fallita al DB");
        }
    }

    // Metodo per prendere 'n' posts, non ancora soddisfatti, da visualizzare in ordine temporale dal meno recente al più recente  
    public function getPosts($n = -1, $asc = FALSE){
        $query = "SELECT p.idPost, p.titoloPost, CONCAT(LEFT(p.testoPost, 150), '...') AS anteprimaPost, DATE_FORMAT(p.dataPost, '%d/%m/%Y') AS dataPost, a.nome, t.nomeTag, p.tag, COUNT(r.idRisposta) AS numRisposte
                FROM posts p
                JOIN autori a ON p.autore = a.idAutore
                JOIN tags t ON p.tag = t.idTag
                LEFT JOIN risposte r ON p.idPost = r.post
                WHERE soddisfatta IS FALSE
                GROUP BY p.idPost, p.titoloPost, p.testoPost, p.dataPost, a.nome, t.nomeTag, p.tag";

        // $asc serve per dire se voglio i post dal più al meno recente o viceversa
        // $asc = TRUE -> prendo i post dal meno al più recente
        // $asc = FALSE -> prendo i post dal più al meno recente
        if($asc){
            $query .= " ORDER BY dataPost ASC";
        } else {
            $query .= " ORDER BY dataPost DESC";
        }
        if($n > 0){
            $query .= " LIMIT ?";
        }
        $stmt = $this->db->prepare($query);
        if($n > 0){
            $stmt->bind_param("i", $n);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per prendere 'n' tags in ordine di numero di posts con tale tag
    public function getTags($n = -1){
        $query = "SELECT idTag, nomeTag, COUNT(posts.idPost) AS numRichieste
                FROM tags
                LEFT JOIN posts ON tags.idTag = posts.tag";

        if($n > 0){
            $query .= " WHERE posts.soddisfatta IS FALSE
                        GROUP BY idTag, nomeTag
                        ORDER BY numRichieste DESC, nomeTag ASC
                        LIMIT ?";
        } else {
            $query .= " GROUP BY idTag, nomeTag
                        ORDER BY nomeTag ASC";
        }
        $stmt = $this->db->prepare($query);
        if($n > 0){
            $stmt->bind_param("i", $n);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per controllare se username e password corrispondono a un autore registrato
    public function checkLogin($username, $password){
        $query = "SELECT idAutore, username, nome, isAdmin
                FROM autori
                WHERE username = ? AND password = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per recuperare i post dell'utente loggato
    public function getUserPosts($idAutore){
        $query = "SELECT p.idPost, p.titoloPost, CONCAT(LEFT(p.testoPost, 150), '...') AS anteprimaPost, DATE_FORMAT(p.dataPost, '%d/%m/%Y') AS dataPost, p.soddisfatta, a.nome, t.nomeTag, p.tag, COUNT(r.idRisposta) AS numRisposte
                FROM posts p
                JOIN autori a ON p.autore = a.idAutore
                JOIN tags t ON p.tag = t.idTag
                LEFT JOIN risposte r ON p.idPost = r.post
                WHERE p.autore = ?
                GROUP BY p.idPost, p.titoloPost, p.testoPost, p.dataPost, p.soddisfatta, a.nome, t.nomeTag, p.tag";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idAutore);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per recuperare un post intero a partire dal suo id
    public function getPostById($idPost){
        $query = "SELECT p.idPost, p.titoloPost, DATE_FORMAT(p.dataPost, '%d/%m/%Y') AS dataPost, p.testoPost, p.soddisfatta, p.autore, a.nome, t.nomeTag, p.tag
                FROM posts p
                JOIN autori a ON p.autore = a.idAutore
                JOIN tags t ON p.tag = t.idTag
                WHERE p.idPost = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idPost);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Metodo per recuperare le risposte associate a un post a partire dal suo id
    public function getRisposteById($idPost){
        $query = "SELECT r.idRisposta, r.testoRisposta, DATE_FORMAT(r.dataRisposta, '%d/%m/%Y') AS dataRisposta, a.nome
                FROM risposte r
                JOIN autori a ON r.autore = a.idAutore
                WHERE r.post = ?
                ORDER BY r.dataRisposta ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idPost);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per settare un post come soddisfatto
    public function setPostSoddisfatto($idPost){
        $query = "UPDATE posts
                SET soddisfatta = TRUE
                WHERE idPost = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idPost);
        $stmt->execute();
    }

    // Metodo per eliminare un post a partire dal suo id
    public function deletePostById($idPost){
        $query = "DELETE FROM posts
                WHERE idPost = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idPost);
        $stmt->execute();
    }

    // Metodo per inserire un nuovo post
    public function insertPost($titolo, $testo, $tag, $autore){
        $query = "INSERT INTO posts (titoloPost, testoPost, dataPost, autore, tag)
                VALUES (?, ?, CURDATE(), ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssii', $titolo, $testo, $autore, $tag);
        $stmt->execute();
    }

    // Metodo per selezionare un post sapendo il suo tag
    public function getPostsByTag($idTag){
        $query = "SELECT p.idPost, p.titoloPost, CONCAT(LEFT(p.testoPost, 150), '...') AS anteprimaPost, DATE_FORMAT(p.dataPost, '%d/%m/%Y') AS dataPost, a.nome, t.nomeTag, p.tag, COUNT(r.idRisposta) AS numRisposte
                FROM posts p
                JOIN autori a ON p.autore = a.idAutore
                JOIN tags   t ON p.tag    = t.idTag
                LEFT JOIN risposte r ON p.idPost = r.post
                WHERE p.tag = ? AND p.soddisfatta = FALSE
                GROUP BY p.idPost, p.titoloPost, p.testoPost, p.dataPost, a.nome, t.nomeTag, p.tag
                ORDER BY p.dataPost ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $idTag);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per registrazione nuovo utente
    public function registerUser($username, $password, $nome) {
        // Controlla se lo username esiste già
        $query = "SELECT idAutore 
                FROM autori 
                WHERE username = ?";
        $stmt  = $this->db->prepare($query);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0) {
            return false; // username già in uso
        }

        // Inserisce il nuovo utente
        $query = "INSERT INTO autori (username, password, nome) 
                VALUES (?, ?, ?)";
        $stmt  = $this->db->prepare($query);
        $stmt->bind_param('sss', $username, $password, $nome);
        $stmt->execute();
        return true;
    }

    // Metodo per inserire una risposta a un post
    public function insertRisposta($testo, $idPost, $idAutore) {
        $query = "INSERT INTO risposte (testoRisposta, post, autore)
                VALUES (?,?,?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sii', $testo, $idPost, $idAutore);
        $stmt->execute();
    }

    // Metodo per modificare un post esistente
    public function updatePost($idPost, $titolo, $testo, $tag) {
        $query = "UPDATE posts
                SET titoloPost = ?, testoPost = ?, tag = ?
                WHERE idPost = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssii', $titolo, $testo, $tag, $idPost);
        $stmt->execute();
    }

    // Metodo per restituire tutti i post, soddisfatti e non
    public function getAllPosts(){
        $query = "SELECT p.idPost, p.titoloPost, p.soddisfatta, a.nome, t.nomeTag,
                COUNT(r.idRisposta) AS numRisposte
                FROM posts p
                JOIN autori a ON p.autore = a.idAutore
                JOIN tags t ON p.tag = t.idTag
                LEFT JOIN risposte r ON p.idPost = r.post
                GROUP BY p.idPost, p.titoloPost, p.soddisfatta, a.nome, t.nomeTag
                ORDER BY p.soddisfatta ASC, p.dataPost DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per cancellare le risposte
    public function deleteRispostaById($idRisposta){
        $query = "DELETE FROM risposte 
                WHERE idRisposta = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idRisposta);
        $stmt->execute();
    }

    // Metodo per recuperare tutti i tag per il pannello admin
    public function getTagsAdmin(){
        $query = "SELECT idTag, nomeTag, COUNT(posts.idPost) AS numRichieste
                FROM tags
                LEFT JOIN posts ON tags.idTag = posts.tag
                GROUP BY idTag, nomeTag
                ORDER BY numRichieste DESC, nomeTag ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Metodo per aggiungere un nuovo tag
    public function insertTag($nomeTag){
        $query = "INSERT INTO tags (nomeTag)
                VALUES (?)";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $nomeTag);
        try {
            $stmt->execute();
            return $stmt->affected_rows > 0; // restituisce true se inserito, false se duplicato
        } catch (mysqli_sql_exception $e) {
            return false; // tag duplicato
        }
        
    }

    // Metodo per recuperare un tag a partire dal suo id
    public function getTagById($idTag){
        $query = "SELECT idTag, nomeTag, COUNT(posts.idPost) AS numRichieste
                FROM tags
                LEFT JOIN posts ON tags.idTag = posts.tag
                WHERE tags.idTag = ?
                GROUP BY idTag, nomeTag";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idTag);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Metodo per modificare un tag esistente
    public function updateTag($idTag, $nomeTag){
        $query = "UPDATE tags
                SET nomeTag = ?
                WHERE idTag = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('si', $nomeTag, $idTag);
        $stmt->execute();
    }

    // Metodo per eliminare un tag esistente
    public function deleteTag($idTag){
        $query = "DELETE FROM tags
                WHERE idTag = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $idTag);
        $stmt->execute();
    }

}
?>
