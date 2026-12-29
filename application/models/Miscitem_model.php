<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Miscitem_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensureTables();
    }

    private function ensureTables()
    {
        static $checked = false;
        if ($checked) {
            return;
        }

        $this->db->query("CREATE TABLE IF NOT EXISTS `misc_items` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(150) NOT NULL,
            `default_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
            `session_id` int(11) NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $this->db->query("CREATE TABLE IF NOT EXISTS `student_misc_items` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `student_session_id` int(11) NOT NULL,
            `misc_item_id` int(11) NOT NULL,
            `is_taken` tinyint(1) NOT NULL DEFAULT '0',
            `actual_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
            `paid_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
            `taken_date` date DEFAULT NULL,
            `remarks` varchar(255) DEFAULT NULL,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `unique_student_misc_item` (`student_session_id`, `misc_item_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $checked = true;
    }

    public function ensureDefaultItems($session_id)
    {
        $count = $this->db->where('session_id', (int) $session_id)->count_all_results('misc_items');
        if ($count == 0) {
            $this->db->insert_batch('misc_items', array(
                array('name' => 'Books', 'default_cost' => 0.00, 'session_id' => (int) $session_id),
                array('name' => 'Uniform', 'default_cost' => 0.00, 'session_id' => (int) $session_id),
            ));
        }
    }

    public function getItems($session_id)
    {
        $this->ensureDefaultItems($session_id);
        return $this->db->where('session_id', (int) $session_id)
            ->order_by('id', 'ASC')
            ->get('misc_items')
            ->result();
    }

    public function getItemById($id)
    {
        return $this->db->where('id', (int) $id)->get('misc_items')->row();
    }

    public function addItem($data)
    {
        return $this->db->insert('misc_items', $data);
    }

    public function deleteItem($id)
    {
        $this->db->where('misc_item_id', (int) $id)->delete('student_misc_items');
        return $this->db->where('id', (int) $id)->delete('misc_items');
    }

    public function getStudentsWithMiscItem($class_id, $section_id, $misc_item_id, $session_id, $keyword = '')
    {
        $sql = "SELECT
                    student_session.id AS student_session_id,
                    students.id AS student_id,
                    students.admission_no,
                    students.firstname,
                    students.middlename,
                    students.lastname,
                    students.father_name,
                    students.mobileno,
                    classes.class,
                    sections.section,
                    IFNULL(student_misc_items.is_taken, 0) AS is_taken,
                    IFNULL(student_misc_items.actual_cost, 0.00) AS actual_cost,
                    IFNULL(student_misc_items.paid_amount, 0.00) AS paid_amount,
                    student_misc_items.taken_date,
                    student_misc_items.remarks
                FROM student_session
                INNER JOIN students ON students.id = student_session.student_id
                INNER JOIN classes ON classes.id = student_session.class_id
                INNER JOIN sections ON sections.id = student_session.section_id
                LEFT JOIN student_misc_items ON student_misc_items.student_session_id = student_session.id
                    AND student_misc_items.misc_item_id = ?
                WHERE student_session.session_id = ?
                    AND students.is_active = 'yes'";

        $params = array((int) $misc_item_id, (int) $session_id);

        if (!empty($class_id)) {
            $sql     .= " AND student_session.class_id = ?";
            $params[] = (int) $class_id;
        }
        if (!empty($section_id)) {
            $sql     .= " AND student_session.section_id = ?";
            $params[] = (int) $section_id;
        }
        if ($keyword !== '') {
            $like     = '%' . $keyword . '%';
            $sql     .= " AND (
                students.admission_no LIKE ?
                OR students.firstname LIKE ?
                OR students.middlename LIKE ?
                OR students.lastname LIKE ?
                OR CONCAT_WS(' ', students.firstname, students.middlename, students.lastname) LIKE ?
                OR students.father_name LIKE ?
                OR students.mobileno LIKE ?
            )";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= " ORDER BY students.firstname ASC, students.id ASC";

        return $this->db->query($sql, $params)->result();
    }

    public function saveStudentMiscItems($records)
    {
        if (empty($records)) {
            return true;
        }
        $sql = "INSERT INTO `student_misc_items`
                    (`student_session_id`, `misc_item_id`, `is_taken`, `actual_cost`, `paid_amount`, `taken_date`, `remarks`)
                VALUES (?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    `is_taken` = VALUES(`is_taken`),
                    `actual_cost` = VALUES(`actual_cost`),
                    `paid_amount` = VALUES(`paid_amount`),
                    `taken_date` = VALUES(`taken_date`),
                    `remarks` = VALUES(`remarks`)";

        foreach ($records as $rec) {
            $this->db->query($sql, array(
                (int) $rec['student_session_id'],
                (int) $rec['misc_item_id'],
                (int) $rec['is_taken'],
                $rec['actual_cost'],
                $rec['paid_amount'],
                $rec['taken_date'],
                $rec['remarks'],
            ));
        }
        return true;
    }

    public function getPaidNotPaidReport($misc_item_id, $session_id, $class_id = null, $section_id = null, $from_date = null, $to_date = null, $status = 'all', $keyword = '')
    {
        $params = array((int) $misc_item_id, (int) $session_id);
        $where  = " WHERE student_session.session_id = ? AND students.is_active = 'yes' ";

        if (!empty($class_id)) {
            $where .= " AND student_session.class_id = ? ";
            $params[] = (int) $class_id;
        }
        if (!empty($section_id)) {
            $where .= " AND student_session.section_id = ? ";
            $params[] = (int) $section_id;
        }
        if (!empty($from_date) && !empty($to_date)) {
            $where .= " AND (student_misc_items.taken_date IS NULL OR (student_misc_items.taken_date >= ? AND student_misc_items.taken_date <= ?)) ";
            $params[] = $from_date;
            $params[] = $to_date;
        }
        if ($status === 'paid') {
            $where .= " AND IFNULL(student_misc_items.is_taken, 0) = 1 AND (IFNULL(student_misc_items.actual_cost, 0) - IFNULL(student_misc_items.paid_amount, 0)) <= 0 ";
        } elseif ($status === 'not_paid') {
            $where .= " AND IFNULL(student_misc_items.is_taken, 0) = 1 AND (IFNULL(student_misc_items.actual_cost, 0) - IFNULL(student_misc_items.paid_amount, 0)) > 0 ";
        } elseif ($status === 'not_taken') {
            $where .= " AND IFNULL(student_misc_items.is_taken, 0) = 0 ";
        }
        $keyword = trim((string) $keyword);
        if ($keyword !== '') {
            $like   = '%' . $keyword . '%';
            $where .= " AND (
                students.admission_no LIKE ?
                OR students.firstname LIKE ?
                OR students.middlename LIKE ?
                OR students.lastname LIKE ?
                OR CONCAT_WS(' ', students.firstname, students.middlename, students.lastname) LIKE ?
                OR students.father_name LIKE ?
                OR students.mobileno LIKE ?
            ) ";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql = "SELECT
                    student_session.id AS student_session_id,
                    students.admission_no,
                    students.firstname,
                    students.middlename,
                    students.lastname,
                    students.father_name,
                    students.mobileno,
                    classes.id AS class_id,
                    classes.class,
                    sections.id AS section_id,
                    sections.section,
                    IFNULL(student_misc_items.is_taken, 0) AS is_taken,
                    IFNULL(student_misc_items.actual_cost, 0.00) AS actual_cost,
                    IFNULL(student_misc_items.paid_amount, 0.00) AS paid_amount,
                    (IFNULL(student_misc_items.actual_cost, 0.00) - IFNULL(student_misc_items.paid_amount, 0.00)) AS due_amount,
                    student_misc_items.taken_date
                FROM student_session
                INNER JOIN students ON students.id = student_session.student_id
                INNER JOIN classes ON classes.id = student_session.class_id
                INNER JOIN sections ON sections.id = student_session.section_id
                LEFT JOIN student_misc_items ON student_misc_items.student_session_id = student_session.id
                    AND student_misc_items.misc_item_id = ?
                " . $where . "
                ORDER BY classes.id ASC, sections.id ASC, students.firstname ASC, students.id ASC";

        return $this->db->query($sql, $params)->result();
    }

    public function getStudentCountReport($misc_item_id, $session_id, $keyword = '')
    {
        $params  = array((int) $misc_item_id, (int) $session_id);
        $where   = " WHERE student_session.session_id = ? AND students.is_active = 'yes' ";
        $keyword = trim((string) $keyword);

        if ($keyword !== '') {
            $like   = '%' . $keyword . '%';
            $where .= " AND (
                classes.class LIKE ?
                OR sections.section LIKE ?
                OR CONCAT(classes.class, '-', sections.section) LIKE ?
                OR students.admission_no LIKE ?
                OR students.firstname LIKE ?
                OR students.middlename LIKE ?
                OR students.lastname LIKE ?
                OR CONCAT_WS(' ', students.firstname, students.middlename, students.lastname) LIKE ?
                OR students.father_name LIKE ?
                OR students.mobileno LIKE ?
            ) ";
            for ($i = 0; $i < 10; $i++) {
                $params[] = $like;
            }
        }

        $sql = "SELECT
                    classes.id AS class_id,
                    classes.class,
                    sections.id AS section_id,
                    sections.section,
                    COUNT(student_session.id) AS total_students,
                    SUM(CASE WHEN IFNULL(student_misc_items.is_taken, 0) = 1 THEN 1 ELSE 0 END) AS taken_count,
                    SUM(CASE WHEN IFNULL(student_misc_items.is_taken, 0) = 0 THEN 1 ELSE 0 END) AS not_taken_count
                FROM student_session
                INNER JOIN students ON students.id = student_session.student_id
                INNER JOIN classes ON classes.id = student_session.class_id
                INNER JOIN sections ON sections.id = student_session.section_id
                LEFT JOIN student_misc_items ON student_misc_items.student_session_id = student_session.id
                    AND student_misc_items.misc_item_id = ?
                " . $where . "
                GROUP BY classes.id, sections.id, classes.class, sections.section
                ORDER BY classes.id ASC, sections.id ASC";

        return $this->db->query($sql, $params)->result();
    }
}
