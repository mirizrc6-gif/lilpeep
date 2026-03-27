<?php

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE id_user = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE email = :email");
        $stmt->execute([':email' => $email]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        return $usuario ?: false;
    }

    public function createUser($data)
    {
        $sql = "INSERT INTO user (first_name, last_name, email, password, creation_date, status)
                VALUES (:first_name, :last_name, :email, :password, now(), 1)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':first_name' => strtoupper($data['first_name']),
            ':last_name'  => strtoupper($data['last_name']),
            ':email'      => $data['email'],
            ':password'   => $data['password']
        ]);
    }

    public function updateProfile($id, $data)
    {
        $sql = "UPDATE user
                SET first_name = :first_name, 
                    last_name = :last_name";

        if (!empty($data['password'])) {
            $sql .= ", password = :password";
        }

        if (!empty($data['profile_photo'])) {
            $sql .= ", profile_photo = :profile_photo";
        }

        $sql .= " WHERE id_user = :id";

        $stmt = $this->db->prepare($sql);

        $params = [
            ':first_name' => strtoupper($data['first_name']),
            ':last_name'  => strtoupper($data['last_name']),
            ':id'         => $id
        ];

        if (!empty($data['password'])) {
            $params[':password'] = $data['password'];
        }

        if (!empty($data['profile_photo'])) {
            $params[':profile_photo'] = $data['profile_photo'];
        }

        return $stmt->execute($params);
    }
}