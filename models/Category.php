<?php
require_once './common/env.php';
require_once './common/function.php';

class Category
{
    public static function all()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT madm, tendm, mota FROM danhmuc");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($madm)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM danhmuc WHERE madm = ?");
        $stmt->execute([$madm]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public static function create($tendm)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("INSERT INTO danhmuc (tendm) VALUES (?)");
        $stmt->execute([$tendm]);
    }



    public static function update($id, $tendm)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("UPDATE danhmuc SET tendm=? WHERE madm=?");
        return $stmt->execute([$tendm, $id]);
    }

    public static function delete($madm)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("DELETE FROM danhmuc WHERE madm = ?");
        return $stmt->execute([$madm]);
    }
}