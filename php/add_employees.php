<?php
// Header สำหรับ CORS และ JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'condb.php';

$action = $_POST['action'] ?? null;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
        switch($action) {
            case 'add':
                $emp_id   = $_POST['emp_id'];
                $fis_name = $_POST['fis_name'];
                $lastname = $_POST['lastname'];
                $address  = $_POST['address'];
                $tel      = $_POST['tel'];

                $filename = null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $targetDir = "uploads/";
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    $filename = time() . '_' . basename($_FILES['image']['name']);
                    $targetFile = $targetDir . $filename;
                    move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
                }

                $sql = "INSERT INTO employee (emp_id, fis_name, lastname, address, tel, image)
                        VALUES (:emp_id, :fis_name, :lastname, :address, :tel, :image)";
                
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':emp_id'   => $emp_id,
                    ':fis_name' => $fis_name,
                    ':lastname' => $lastname,
                    ':address'  => $address,
                    ':tel'      => $tel,
                    ':image'    => $filename
                ]);

                echo json_encode(["success" => true, "message" => "เพิ่มข้อมูลพนักงานสำเร็จ"]);
                break;

            case 'update':
                $emp_id   = $_POST['emp_id'];
                $fis_name = $_POST['fis_name'];
                $lastname = $_POST['lastname'];
                $address  = $_POST['address'];
                $tel      = $_POST['tel'];

                $imageSQL = "";
                $params = [
                    ':fis_name' => $fis_name,
                    ':lastname' => $lastname,
                    ':address'  => $address,
                    ':tel'      => $tel,
                    ':emp_id'   => $emp_id
                ];

                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $targetDir = "uploads/";
                    $filename = time() . '_' . basename($_FILES['image']['name']);
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $filename)) {
                        $imageSQL = ", image = :image";
                        $params[':image'] = $filename;
                    }
                }

                $sql = "UPDATE employee SET 
                            fis_name = :fis_name,
                            lastname = :lastname,
                            address  = :address,
                            tel      = :tel
                            $imageSQL
                        WHERE emp_id = :emp_id";
                
                $stmt = $conn->prepare($sql);
                $stmt->execute($params);
                echo json_encode(["success" => true, "message" => "แก้ไขข้อมูลพนักงานสำเร็จ"]);
                break;

            case 'delete':
                $emp_id = $_POST['emp_id'];
                $stmt = $conn->prepare("DELETE FROM employee WHERE emp_id = :emp_id");
                $stmt->execute([':emp_id' => $emp_id]);
                echo json_encode(["success" => true, "message" => "ลบข้อมูลพนักงานสำเร็จ"]);
                break;

            default:
                echo json_encode(["success" => false, "error" => "Action ไม่ถูกต้อง"]);
                break;
        }
    } else {
        // GET: ดึงข้อมูลพนักงานทั้งหมด
        $stmt = $conn->prepare("SELECT * FROM employees ORDER BY emp_id DESC");
        $stmt->execute();
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $employees]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => "Database Error: " . $e->getMessage()]);
}
?>