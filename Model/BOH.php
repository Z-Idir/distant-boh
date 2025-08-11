<?php
namespace Model;

require_once __DIR__.'/../vendor/autoload.php';

use Model\BaseModel;

class BOH extends BaseModel{
    
    public function __construct(){
        parent::__construct();
    }
    
    function create($username, $location, $passwordHash) {
    
        $query = "INSERT INTO `boh` (`location`, `username`, `passwordHash`) VALUES (?, ?, ?)";
        return $this->db->query($query, [$location, $username, $passwordHash])
            ->then(
                function () {
                    return true;
                },
                function (\Exception $e) {
                    echo "Error during insert: " . $e->getMessage() . "\n";
                    return false;
                }
            );
    }
    
    function getOne($id) {
        $query = "SELECT * FROM `boh` WHERE `id` = ?";
        return $this->db->query($query, [$id])
            ->then(
                function ($result)use ($id) {
                    if (!empty($result->resultRows)) {
                        echo "Record found: " . json_encode($result->resultRows[0]) . "\n";
                        return $result->resultRows[0]; // Return the first result
                    } else {
                        echo "No record found with ID: $id\n";
                        return null;
                    }
                },
                function (\Exception $e) {
                    echo "Error fetching record: " . $e->getMessage() . "\n";
                    return null; // Handle error gracefully
                }
            );
    }
    function delete($id) {
        $query = "DELETE FROM `boh` WHERE `id` = ?";
        return $this->db->query($query, [$id])
            ->then(
                function ($result) use($id) {
                    if ($result->affectedRows > 0) {
                        echo "Record with ID $id deleted successfully\n";
                        return true; // Return true if a record was deleted
                    } else {
                        echo "No record found with ID: $id\n";
                        return false; // Return false if no record was deleted
                    }
                },
                function (\Exception $e) {
                    echo "Error deleting record: " . $e->getMessage() . "\n";
                    return false; // Handle error gracefully
                }
            );
    }

}
