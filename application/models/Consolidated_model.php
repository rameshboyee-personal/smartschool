<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Consolidated_model extends MY_Model
{

     public function __construct()
    {
        parent::__construct();
    }

    public function get($id = null)
    {
        $this->db->select()->from('expense_head');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

  

// public function getFeeGroupAmountSummary($start_date = null, $end_date = null)
// {
//     $this->db->select('
//         fg.name AS fee_group_name,
//         sfd.amount_detail
//     ');
//     $this->db->from('student_fees_deposite sfd');
//     $this->db->join(
//         'fee_groups_feetype fgf',
//         'fgf.id = sfd.fee_groups_feetype_id',
//         'left'
//     );
//     $this->db->join(
//         'fee_groups fg',
//         'fg.id = fgf.fee_groups_id',
//         'left'
//     );
//     $this->db->where('sfd.is_active', 'no'); // optional but recommended

//     $query = $this->db->get();

//     $grouped = [];

//     if ($query->num_rows() === 0) {
//         return [];
//     }

//     foreach ($query->result_array() as $row) {

//         $groupName = !empty($row['fee_group_name']) 
//             ? $row['fee_group_name'] 
//             : 'Unknown';

//         if (!isset($grouped[$groupName])) {
//             $grouped[$groupName] = 0;
//         }

//         if (empty($row['amount_detail'])) {
//             continue;
//         }

//         $details = json_decode($row['amount_detail'], true);

//         if (!is_array($details)) {
//             continue;
//         }

//         /*
//          * amount_detail format:
//          * {
//          *   "1": {
//          *     "amount":3000,
//          *     "date":"2026-01-09"
//          *   }
//          * }
//          */
//         foreach ($details as $payment) {

//             if (empty($payment['date'])) {
//                 continue;
//             }

//             $payment_date = $payment['date']; // YYYY-MM-DD

//             // STRICT JSON DATE FILTER
//             if ($start_date && $end_date) {
//                 if ($payment_date < $start_date || $payment_date > $end_date) {
//                     continue;
//                 }
//             }

//             $grouped[$groupName] += (float) ($payment['amount'] ?? 0);
//         }
//     }

//     // Normalize output
//     $final = [];
//     foreach ($grouped as $name => $amount) {
//         $final[] = [
//             'name'   => $name,
//             'amount' => $amount
//         ];
//     }

//     return $final;
// }

// public function getTransportFeeIncomeSummary($start_date, $end_date)
// {
//     $this->db->select('
//         transport_route.route_title AS name,
//         sfd.amount_detail
//     ');
//     $this->db->from('student_fees_deposite sfd');
//     $this->db->join(
//         'student_transport_fees stf',
//         'stf.id = sfd.student_transport_fee_id'
//     );
//     $this->db->join(
//         'route_pickup_point rpp',
//         'rpp.id = stf.route_pickup_point_id'
//     );
//     $this->db->join(
//         'transport_route',
//         'transport_route.id = rpp.transport_route_id'
//     );

//     $query = $this->db->get();

//     $result = [];

//     foreach ($query->result_array() as $row) {

//         $routeName = $row['name'] ?? 'Unknown';

//         if (!isset($result[$routeName])) {
//             $result[$routeName] = 0;
//         }

//         if (empty($row['amount_detail'])) {
//             continue;
//         }

//         $details = json_decode($row['amount_detail'], true);
//         if (!is_array($details)) {
//             continue;
//         }

//         foreach ($details as $detail) {

//             if (
//                 empty($detail['date']) ||
//                 $detail['date'] < $start_date ||
//                 $detail['date'] > $end_date
//             ) {
//                 continue;
//             }

//             $result[$routeName] += (float) ($detail['amount'] ?? 0);
//         }
//     }

//     // Normalize output
//     $final = [];
//     foreach ($result as $name => $amount) {
//         if ($amount > 0) {
//             $final[] = [
//                 'name'   => $name,
//                 'amount' => $amount
//             ];
//         }
//     }

//     return $final;
// }

// public function getFeeGroupAmountSummary($start_date = null, $end_date = null)
// {
//     $this->db->select('fg.name AS fee_group_name, sfd.amount_detail');
//     $this->db->from('student_fees_deposite sfd');
//     $this->db->join('fee_groups_feetype fgf','fgf.id = sfd.fee_groups_feetype_id','left');
//     $this->db->join('fee_groups fg','fg.id = fgf.fee_groups_id','left');
//     $this->db->where('sfd.is_active', 'no');

//     $query = $this->db->get();
//     $grouped = [];

//     foreach ($query->result_array() as $row) {

//         $groupName = !empty($row['fee_group_name'])
//             ? $row['fee_group_name']
//             : 'Unknown';

//         if (!isset($grouped[$groupName])) {
//             $grouped[$groupName] = [
//                 'amount'   => 0,
//                 'discount' => 0
//             ];
//         }

//         if (empty($row['amount_detail'])) {
//             continue;
//         }

//         $details = json_decode($row['amount_detail'], true);
//         if (!is_array($details)) {
//             continue;
//         }

//         foreach ($details as $payment) {

//             if (
//                 empty($payment['date']) ||
//                 $payment['date'] < $start_date ||
//                 $payment['date'] > $end_date
//             ) {
//                 continue;
//             }

//             $grouped[$groupName]['amount']   += (float) ($payment['amount'] ?? 0);
//             $grouped[$groupName]['discount'] += (float) ($payment['amount_discount'] ?? 0);
//         }
//     }

//     // Normalize output
//     $final = [];
//     foreach ($grouped as $name => $values) {
//         $final[] = [
//             'name'     => $name,
//             'amount'   => $values['amount'],
//             'discount' => $values['discount']
//         ];
//     }

//     return $final;
// }

// public function getFeeGroupAmountSummary($start_date = null, $end_date = null)
// {
//     $this->db->select('
//         fg.name AS fee_group_name,
//         fgf.amount AS fee_amount,
//         sfd.amount_detail
//     ');
//     $this->db->from('student_fees_deposite sfd');
//     $this->db->join(
//         'fee_groups_feetype fgf',
//         'fgf.id = sfd.fee_groups_feetype_id',
//         'left'
//     );
//     $this->db->join(
//         'fee_groups fg',
//         'fg.id = fgf.fee_groups_id',
//         'left'
//     );
//     $this->db->where('sfd.is_active', 'no');

//     $query = $this->db->get();
//     $grouped = [];

//     foreach ($query->result_array() as $row) {

//         $groupName = !empty($row['fee_group_name'])
//             ? $row['fee_group_name']
//             : 'Unknown';

//         if (!isset($grouped[$groupName])) {
//             $grouped[$groupName] = [
//                 'fee_amount'      => 0,   // from fee_groups_feetype.amount
//                 'received_amount' => 0,   // from JSON amount
//                 'discount_amount' => 0    // from JSON amount_discount
//             ];
//         }

//         /* ===============================
//            1️⃣ ADD FEE STRUCTURE AMOUNT
//         =============================== */
//         $grouped[$groupName]['fee_amount'] += (float) ($row['fee_amount'] ?? 0);

//         /* ===============================
//            2️⃣ PROCESS JSON PAYMENTS
//         =============================== */
//         if (empty($row['amount_detail'])) {
//             continue;
//         }

//         $details = json_decode($row['amount_detail'], true);
//         if (!is_array($details)) {
//             continue;
//         }

//         foreach ($details as $payment) {

//             if (
//                 empty($payment['date']) ||
//                 $payment['date'] < $start_date ||
//                 $payment['date'] > $end_date
//             ) {
//                 continue;
//             }

//             $grouped[$groupName]['received_amount'] += (float) ($payment['amount'] ?? 0);
//             $grouped[$groupName]['discount_amount'] += (float) ($payment['amount_discount'] ?? 0);
//         }
//     }

//     /* ===============================
//        3️⃣ NORMALIZE OUTPUT
//     =============================== */
//     $final = [];
//     foreach ($grouped as $name => $values) {
//         $final[] = [
//             'name'              => $name,
//             'fee_amount'        => $values['fee_amount'],
//             'received_amount'   => $values['received_amount'],
//             'discount_amount'   => $values['discount_amount']
//         ];
//     }

//     return $final;
// }

public function getFeeGroupAmountSummary($start_date, $end_date)
{
    /* =====================================================
       1️⃣ TOTAL FEE AMOUNT (ALL ASSIGNED STUDENTS) – FIXED
    ===================================================== */

    $this->db->select('
        fg.id   AS fee_group_id,
        fg.name AS fee_group_name,
        SUM(COALESCE(sfa.amount, fgf.amount)) AS total_fee_amount
    ');
    $this->db->from('student_fees_master sfm');

    $this->db->join(
        'fee_session_groups fsg',
        'fsg.id = sfm.fee_session_group_id',
        'inner'
    );

    $this->db->join(
        'fee_groups_feetype fgf',
        'fgf.fee_session_group_id = fsg.id',
        'inner'
    );

    $this->db->join(
        'student_fee_amounts sfa',
        'sfa.student_fees_master_id = sfm.id AND sfa.fee_groups_feetype_id = fgf.id',
        'left'
    );

    $this->db->join(
        'fee_groups fg',
        'fg.id = fgf.fee_groups_id',
        'inner'
    );

    $this->db->group_by(['fg.id', 'fg.name']);
    $this->db->order_by('fg.name');

    $feeAmountResult = $this->db->get()->result_array();


    /* =====================================================
       2️⃣ RECEIVED + DISCOUNT (ONLY PAID RECORDS)
    ===================================================== */

    $this->db->select('
        fg.name AS fee_group_name,
        sfd.amount_detail
    ');
    $this->db->from('student_fees_deposite sfd');
    $this->db->join(
        'fee_groups_feetype fgf',
        'fgf.id = sfd.fee_groups_feetype_id',
        'left'
    );
    $this->db->join(
        'fee_groups fg',
        'fg.id = fgf.fee_groups_id',
        'left'
    );
    $this->db->where('sfd.is_active', 'no');

    $paymentResult = $this->db->get()->result_array();

    /* =====================================================
       3️⃣ MERGE RESULTS
    ===================================================== */

    $final = [];

    foreach ($feeAmountResult as $row) {
        $final[$row['fee_group_name']] = [
            'name'              => $row['fee_group_name'],
            'fee_amount'        => (float)$row['total_fee_amount'],
            'received_amount'   => 0,
            'discount_amount'   => 0
        ];
    }

    foreach ($paymentResult as $row) {

        $group = $row['fee_group_name'] ?? 'Unknown';

        if (!isset($final[$group])) {
            $final[$group] = [
                'name'              => $group,
                'fee_amount'        => 0,
                'received_amount'   => 0,
                'discount_amount'   => 0
            ];
        }

        $details = json_decode($row['amount_detail'], true);
        if (!is_array($details)) continue;

        foreach ($details as $pay) {

            if (
                empty($pay['date']) ||
                $pay['date'] < $start_date ||
                $pay['date'] > $end_date
            ) {
                continue;
            }

            $final[$group]['received_amount'] += (float)($pay['amount'] ?? 0);
            $final[$group]['discount_amount'] += (float)($pay['amount_discount'] ?? 0);
        }
    }

    return array_values($final);
}



public function getTransportFeeIncomeSummary($start_date, $end_date)
{
    $this->db->select('transport_route.route_title AS name, sfd.amount_detail');
    $this->db->from('student_fees_deposite sfd');
    $this->db->join('student_transport_fees stf','stf.id = sfd.student_transport_fee_id');
    $this->db->join('route_pickup_point rpp','rpp.id = stf.route_pickup_point_id');
    $this->db->join('transport_route','transport_route.id = rpp.transport_route_id');

    $query = $this->db->get();
    $grouped = [];

    foreach ($query->result_array() as $row) {

        $routeName = $row['name'] ?? 'Unknown';

        if (!isset($grouped[$routeName])) {
            $grouped[$routeName] = [
                'amount'   => 0,
                'discount' => 0
            ];
        }

        if (empty($row['amount_detail'])) {
            continue;
        }

        $details = json_decode($row['amount_detail'], true);
        if (!is_array($details)) {
            continue;
        }

        foreach ($details as $detail) {

            if (
                empty($detail['date']) ||
                $detail['date'] < $start_date ||
                $detail['date'] > $end_date
            ) {
                continue;
            }

            $grouped[$routeName]['amount']   += (float) ($detail['amount'] ?? 0);
            $grouped[$routeName]['discount'] += (float) ($detail['amount_discount'] ?? 0);
        }
    }

    // Normalize output
    $final = [];
    foreach ($grouped as $name => $values) {
        $final[] = [
            'name'     => $name,
            'amount'   => $values['amount'],
            'discount' => $values['discount']
        ];
    }

    return $final;
}

    public function getIncomeExpenseOpeningBalance($start_date, $ledger_head_id = null)
    {
        $in_params = array($start_date);
        $sql_in    = "SELECT COALESCE(SUM(amount), 0) AS total FROM income WHERE is_deleted = 'no' AND date < ?";
        if (!empty($ledger_head_id)) {
            $sql_in     .= " AND ledger_head_id = ?";
            $in_params[] = $ledger_head_id;
        }
        $in_row = $this->db->query($sql_in, $in_params)->row_array();

        $ex_params = array($start_date);
        $sql_ex    = "SELECT COALESCE(SUM(amount), 0) AS total FROM expenses WHERE is_deleted = 'no' AND date < ?";
        if (!empty($ledger_head_id)) {
            $sql_ex     .= " AND ledger_head_id = ?";
            $ex_params[] = $ledger_head_id;
        }
        $ex_row = $this->db->query($sql_ex, $ex_params)->row_array();

        return (float) ($in_row['total'] ?? 0) - (float) ($ex_row['total'] ?? 0);
    }

    public function getIncomeExpenseLedger($start_date, $end_date, $type = 'all', $ledger_head_id = null)
    {
        $parts  = array();
        $params = array();

        if ($type === 'all' || $type === 'income') {
            $sql_i    = "SELECT i.id, i.date, i.name, COALESCE(lh.head_name, ih.income_category, '') AS head_name, COALESCE(lsh.sub_head_name, '') AS sub_head_name, COALESCE(i.invoice_no, '') AS invoice_no, COALESCE(i.note, '') AS note, i.amount AS credit, 0 AS debit, 'income' AS entry_type FROM income i LEFT JOIN ledger_heads lh ON lh.id = i.ledger_head_id LEFT JOIN ledger_sub_heads lsh ON lsh.id = i.ledger_sub_head_id LEFT JOIN income_head ih ON ih.id = i.income_head_id WHERE i.is_deleted = 'no' AND i.date >= ? AND i.date <= ?";
            $params[] = $start_date;
            $params[] = $end_date;
            if (!empty($ledger_head_id)) {
                $sql_i   .= " AND i.ledger_head_id = ?";
                $params[] = $ledger_head_id;
            }
            $parts[] = $sql_i;
        }

        if ($type === 'all' || $type === 'expense') {
            $sql_e    = "SELECT e.id, e.date, e.name, COALESCE(lh.head_name, eh.exp_category, '') AS head_name, COALESCE(lsh.sub_head_name, '') AS sub_head_name, COALESCE(e.invoice_no, '') AS invoice_no, COALESCE(e.note, '') AS note, 0 AS credit, e.amount AS debit, 'expense' AS entry_type FROM expenses e LEFT JOIN ledger_heads lh ON lh.id = e.ledger_head_id LEFT JOIN ledger_sub_heads lsh ON lsh.id = e.ledger_sub_head_id LEFT JOIN expense_head eh ON eh.id = e.exp_head_id WHERE e.is_deleted = 'no' AND e.date >= ? AND e.date <= ?";
            $params[] = $start_date;
            $params[] = $end_date;
            if (!empty($ledger_head_id)) {
                $sql_e   .= " AND e.ledger_head_id = ?";
                $params[] = $ledger_head_id;
            }
            $parts[] = $sql_e;
        }

        if (empty($parts)) {
            return array();
        }

        $sql = implode(" UNION ALL ", $parts) . " ORDER BY date ASC, id ASC";
        return $this->db->query($sql, $params)->result_array();
    }

    public function getLedgerHeadReport($start_date, $end_date, $ledger_head_id = null)
    {
        $params = array($start_date, $end_date, $start_date, $end_date);
        $sql = "SELECT
                    lh.id,
                    lh.head_name,
                    lh.is_active,
                    COALESCE(inc.total_income, 0) AS total_income,
                    COALESCE(exp.total_expense, 0) AS total_expense
                FROM ledger_heads lh
                LEFT JOIN (
                    SELECT ledger_head_id, SUM(amount) AS total_income
                    FROM income
                    WHERE is_deleted = 'no' AND ledger_head_id IS NOT NULL AND date >= ? AND date <= ?
                    GROUP BY ledger_head_id
                ) inc ON inc.ledger_head_id = lh.id
                LEFT JOIN (
                    SELECT ledger_head_id, SUM(amount) AS total_expense
                    FROM expenses
                    WHERE is_deleted = 'no' AND ledger_head_id IS NOT NULL AND date >= ? AND date <= ?
                    GROUP BY ledger_head_id
                ) exp ON exp.ledger_head_id = lh.id";

        if (!empty($ledger_head_id)) {
            $sql .= " WHERE lh.id = ?";
            $params[] = (int) $ledger_head_id;
        }

        $sql .= " ORDER BY lh.head_name ASC";
        return $this->db->query($sql, $params)->result_array();
    }

}
