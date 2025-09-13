<?php
// session_start();

class AdminController
{

    public function __construct() {}

    public function insertTestType($data, PDO $conn)
    {
        if (empty($data)) {
            return '-1';
        }

        try {
            $category = $data['TC_NAME'] ?? '';
            $v_lock = 'v';
            $C_ID = $data['C_ID'] ?? '';

            if ($category == '' || $C_ID == '') {
                return '-1';
            }

            $stmt = $conn->prepare("SELECT * FROM tab_testCat  where TC_NAME= :TC_NAME;");
            $stmt->bindParam(':TC_NAME', $category);

            $stmt->execute();

            if ($stmt->rowCount() > 0) {

                return '-2';
            } else {

                $put_date = date('Y-m-d');

                $put_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));

                $put_time = $put_time->format("H:i:s A");
                $des = $_POST['Description'] ?? '';

                $sql = "INSERT INTO tab_testCat (TC_ID,	TC_NAME,	Description,	put_date,	put_time,v_type)
                VALUES($C_ID, '$category','$des',	'$put_date','$put_time', '$v_lock')";

                if ($conn->query($sql)) {
                    return '1';
                } else {
                    return '-4';
                }
            }
        } catch (Exception $e) {
            return '-3';
        }
    }

    public function getCatName($catID, PDO $conn)
    {
        $sql = "SELECT C_NAME FROM tab_category WHERE C_ID = $catID;";

        $query = $conn->prepare($sql);

        $query->execute();

        $res = $query->fetch(PDO::FETCH_ASSOC);

        return $res['C_NAME'];
    }
}
