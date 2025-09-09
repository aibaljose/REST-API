<?php

include 'db.php';

class api
{
    public function getbooks()
    {
        try {
            global $conn;
            $sql = "select * from books where available=1";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $books = array();
                while ($row = $result->fetch_assoc()) {
                    $books[] = $row;
                }
                return ["status" => true, "data" => $books];
            } else {
                return ["status" => false, "message" => "No books found"];
            }
        } catch (Exception $e) {
            return ["status" => false, "error" => "Error: " . $e->getMessage()];
        }
    }

    public function borrowbook($bookid, $userid)
    {
        try {
            global $conn;
            $sql = "select available from books where id=$bookid";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                if ($row['available'] == 1) {
                    $updatesql = "update books set available=0 where id=$bookid";
                    $updatelog = "insert into borrow_log (book_id, user_id) values ($bookid, $userid)";
                    $conn->query($updatelog);
                    if ($conn->query($updatesql) === TRUE) {
                        return ["status" => true, "message" => "Book ID: " . $bookid . " successfully borrowed by User ID: " . $userid];
                    } else {
                        return ["status" => false, "error" => "Error updating record: " . $conn->error];
                    }
                } else {
                    return ["status" => false, "message" => "Book already borrowed"];
                }
            } else {
                return ["status" => false, "message" => "Book not available"];
            }
        } catch (Exception $e) {
            return ["status" => false, "error" => "Error: " . $e->getMessage()];
        }
    }


    public function returnbook($bookid, $userid)
    {
        try {
            global $conn;
            $sql = "SELECT * FROM borrow_log WHERE book_id = $bookid AND user_id = $userid  AND returned_at IS NULL";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $updatesql = "update books set available=1 where id=$bookid";
                $updatelog = "update borrow_log set returned_at=CURRENT_TIMESTAMP where book_id = $bookid AND user_id = $userid AND returned_at IS NULL";
                $conn->query($updatelog);
                if ($conn->query($updatesql) === TRUE) {
                    return ["status" => true, "message" => "Book ID: " . $bookid . " successfully returned by User ID: " . $userid];
                } else {
                    return ["status" => false, "error" => "Error updating record: " . $conn->error];
                }
            } else {
                return ["status" => false, "message" => "No record found for this book and user combination"];
            }
        } catch (Exception $e) {

            return ["status" => false, "error" => "Error: " . $e->getMessage()];
        }
    }



    public function removebook($bookid)
    {
        // return "Book ID: " . $bookid . " removed from the library";

        try {
            global $conn;
            $sql = "UPDATE books SET available = 0 WHERE id = $bookid";
            if ($conn->query($sql) === TRUE) {
                return ["status" => true, "message" => "Book ID: " . $bookid . " removed from the library"];
            } else {
                return ["status"=>false,"message" => "Error deleting record: " . $conn->error];
            }
        } catch (Exception $e) {
            return ["status"=>false,"message" => "Error: " . $e->getMessage()];
        }

    }

    public function getUserBorrowedBooks($userid)
    {
        try {
            global $conn;
            $sql = "SELECT b.* FROM books b
                    JOIN borrow_log bl ON b.id = bl.book_id
                    WHERE bl.user_id = $userid AND bl.returned_at IS NULL";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $books = array();
                while ($row = $result->fetch_assoc()) {
                    $books[] = $row;
                }
                return ["status" => true, "data" => $books];
            } else {
                return ["status" => false, "message" => "No borrowed books found for User ID: " . $userid];
            }
        } catch (Exception $e) {
            return ["status" => false, "error" => "Error: " . $e->getMessage()];
        }
    }   
}
