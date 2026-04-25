<?php
if (!isset($conn)) {
    die("Database connection missing");
}

/*
 | UNIVERSAL FINANCE FETCHER
 | THIS IS WHAT FIXES EVERYTHING
*/
function financeReport($conn, $finance_type, $term = null) {

    if ($term === null) {
        $sql = "
            SELECT 
                s.id,
                s.full_name,
                c.class_name,
                COALESCE(SUM(f.amount),0) AS paid
            FROM students s
            LEFT JOIN classes c ON c.id = s.class_id
            LEFT JOIN finances f 
                ON f.student_id = s.id
                AND f.finance_type = ?
            GROUP BY s.id
            ORDER BY s.full_name
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $finance_type);
    } else {
        $sql = "
            SELECT 
                s.id,
                s.full_name,
                c.class_name,
                COALESCE(SUM(f.amount),0) AS paid
            FROM students s
            LEFT JOIN classes c ON c.id = s.class_id
            LEFT JOIN finances f 
                ON f.student_id = s.id
                AND f.finance_type = ?
                AND f.term = ?
            GROUP BY s.id
            ORDER BY s.full_name
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $finance_type, $term);
    }

    $stmt->execute();
    return $stmt->get_result();
}
