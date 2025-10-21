<?php
class Member
{
    public static function all()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT id, tentv, email, matkhau, role FROM thanhvien ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM thanhvien WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("INSERT INTO thanhvien (tentv, email, matkhau, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['tentv'],
            $data['email'],
            password_hash($data['matkhau'], PASSWORD_DEFAULT),
            $data['role'] ?? 'user'
        ]);
    }

    public static function update($id, $data)
    {
        if (!$data || !is_array($data)) return false;

        $conn = connectDB();
        $stmt = $conn->prepare("UPDATE thanhvien SET tentv = ?, email = ?, role = ? WHERE id = ?");
        return $stmt->execute([
            $data['tentv'] ?? '',
            $data['email'] ?? '',
            $data['role'] ?? 'user',
            $id
        ]);
    }

    public static function delete($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("DELETE FROM thanhvien WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function findByEmail($email)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM thanhvien WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function register($tentv, $email, $matkhau, $role = 'user')
    {
        $conn = connectDB();
        $stmt = $conn->prepare("INSERT INTO thanhvien (tentv, email, matkhau, role) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $tentv,
            $email,
            password_hash($matkhau, PASSWORD_DEFAULT),
            $role
        ]);
    }

    public static function login($email, $password)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM thanhvien WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['matkhau'])) {
            return $user;
        }
        return false;
    }
}