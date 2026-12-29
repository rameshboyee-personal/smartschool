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

    public function getIncomeExpenseOpeningBalance($start_date, $ledger_head_id = null, $include_academic = false)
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

        $prior_academic = 0.0;
        if ($include_academic && empty($ledger_head_id)) {
            $deposites = $this->db->select('amount_detail')->from('student_fees_deposite')->get()->result_array();
            foreach ($deposites as $dep) {
                if (empty($dep['amount_detail']) || !isJSON($dep['amount_detail'])) {
                    continue;
                }
                $details = json_decode($dep['amount_detail'], true);
                if (!is_array($details)) {
                    continue;
                }
                foreach ($details as $pay) {
                    if (!empty($pay['date']) && $pay['date'] < $start_date) {
                        $prior_academic += (float) ($pay['amount'] ?? 0);
                    }
                }
            }
            if ($this->db->table_exists('student_misc_items')) {
                $misc_row = $this->db->query(
                    "SELECT COALESCE(SUM(paid_amount), 0) AS total FROM student_misc_items WHERE paid_amount > 0 AND COALESCE(taken_date, DATE(updated_at)) < ?",
                    array($start_date)
                )->row_array();
                $prior_academic += (float) ($misc_row['total'] ?? 0);
            }
        }

        return $prior_academic + (float) ($in_row['total'] ?? 0) - (float) ($ex_row['total'] ?? 0);
    }

    public function getIncomeExpenseLedger($start_date, $end_date, $type = 'all', $ledger_head_id = null, $include_academic = false)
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

        $sql  = implode(" UNION ALL ", $parts) . " ORDER BY date ASC, id ASC";
        $rows = $this->db->query($sql, $params)->result_array();

        if ($include_academic && empty($ledger_head_id) && ($type === 'all' || $type === 'income')) {
            $deposites = $this->db->select(
                'sfd.id, sfd.student_transport_fee_id, sfd.amount_detail,
                 COALESCE(s1.firstname, s2.firstname, "") AS firstname,
                 COALESCE(s1.middlename, s2.middlename, "") AS middlename,
                 COALESCE(s1.lastname, s2.lastname, "") AS lastname'
            )
                ->from('student_fees_deposite sfd')
                ->join('student_fees_master sfm', 'sfm.id = sfd.student_fees_master_id', 'left')
                ->join('student_session ss1', 'ss1.id = sfm.student_session_id', 'left')
                ->join('students s1', 's1.id = ss1.student_id', 'left')
                ->join('student_transport_fees stf', 'stf.id = sfd.student_transport_fee_id', 'left')
                ->join('student_session ss2', 'ss2.id = stf.student_session_id', 'left')
                ->join('students s2', 's2.id = ss2.student_id', 'left')
                ->get()
                ->result_array();

            foreach ($deposites as $dep) {
                if (empty($dep['amount_detail']) || !isJSON($dep['amount_detail'])) {
                    continue;
                }
                $details = json_decode($dep['amount_detail'], true);
                if (!is_array($details)) {
                    continue;
                }
                $student_name = trim(preg_replace('/\s+/', ' ', $dep['firstname'] . ' ' . $dep['middlename'] . ' ' . $dep['lastname']));
                $sub_head     = !empty($dep['student_transport_fee_id']) ? 'Transport Fee' : 'School Fee';

                foreach ($details as $pay_key => $pay) {
                    if (empty($pay['date']) || $pay['date'] < $start_date || $pay['date'] > $end_date) {
                        continue;
                    }
                    $amt = (float) ($pay['amount'] ?? 0);
                    if ($amt <= 0) {
                        continue;
                    }
                    $rows[] = array(
                        'id'            => (int) $dep['id'],
                        'date'          => $pay['date'],
                        'name'          => $student_name !== '' ? $student_name : $sub_head,
                        'head_name'     => 'Academic Income',
                        'sub_head_name' => $sub_head,
                        'invoice_no'    => (string) ($pay['inv_no'] ?? $pay_key),
                        'note'          => (string) ($pay['description'] ?? ''),
                        'credit'        => $amt,
                        'debit'         => 0,
                        'entry_type'    => 'income',
                    );
                }
            }

            if ($this->db->table_exists('student_misc_items')) {
                $misc_rows = $this->db->query(
                    "SELECT smi.id, COALESCE(smi.taken_date, DATE(smi.updated_at)) AS pay_date,
                            smi.paid_amount, mi.name AS item_name,
                            s.firstname, s.middlename, s.lastname
                     FROM student_misc_items smi
                     INNER JOIN misc_items mi ON mi.id = smi.misc_item_id
                     INNER JOIN student_session ss ON ss.id = smi.student_session_id
                     INNER JOIN students s ON s.id = ss.student_id
                     WHERE smi.paid_amount > 0
                       AND COALESCE(smi.taken_date, DATE(smi.updated_at)) >= ?
                       AND COALESCE(smi.taken_date, DATE(smi.updated_at)) <= ?",
                    array($start_date, $end_date)
                )->result_array();

                foreach ($misc_rows as $mr) {
                    $student_name = trim(preg_replace('/\s+/', ' ', $mr['firstname'] . ' ' . $mr['middlename'] . ' ' . $mr['lastname']));
                    $rows[]       = array(
                        'id'            => (int) $mr['id'],
                        'date'          => $mr['pay_date'],
                        'name'          => trim($student_name . ' (' . $mr['item_name'] . ')'),
                        'head_name'     => 'Academic Income',
                        'sub_head_name' => 'Books & Uniform Fee',
                        'invoice_no'    => '',
                        'note'          => '',
                        'credit'        => (float) $mr['paid_amount'],
                        'debit'         => 0,
                        'entry_type'    => 'income',
                    );
                }
            }

            usort($rows, function ($a, $b) {
                $cmp = strcmp($a['date'], $b['date']);
                return ($cmp !== 0) ? $cmp : ((int) $a['id'] <=> (int) $b['id']);
            });
        }

        return $rows;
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

    public function getAllClassesDueFeeSummary()
    {
        $this->load->model('balancefees_model');
        $this->load->model('setting_model');
        $current_session = $this->setting_model->getCurrentSession();

        $students = $this->db->select('student_session.id AS student_session_id')
            ->from('student_session')
            ->join('students', 'students.id = student_session.student_id', 'inner')
            ->where('students.is_active', 'yes')
            ->where('student_session.session_id', $current_session)
            ->get()
            ->result_array();

        $due_total_fee = 0.0;
        $due_discount  = 0.0;
        $due_deposit   = 0.0;

        foreach ($students as $st) {
            $student_total_fees = $this->balancefees_model->getTransStudentFees($st['student_session_id']);
            if (empty($student_total_fees)) {
                continue;
            }

            $totalfee = 0.0;
            $deposit  = 0.0;
            $discount = 0.0;

            foreach ($student_total_fees as $fee_group) {
                if (!empty($fee_group->fees)) {
                    foreach ($fee_group->fees as $each_fee) {
                        $totalfee += (float) ($each_fee->amount ?? 0);
                        if (!empty($each_fee->amount_detail) && isJSON($each_fee->amount_detail)) {
                            $amount_detail = json_decode($each_fee->amount_detail);
                            if (is_object($amount_detail) && !empty($amount_detail)) {
                                foreach ($amount_detail as $detail_val) {
                                    $deposit  += (float) ($detail_val->amount ?? 0);
                                    $discount += (float) ($detail_val->amount_discount ?? 0);
                                }
                            }
                        }
                    }
                }
            }

            $balance = $totalfee - ($deposit + $discount);
            if ($balance > 0) {
                $due_total_fee += $totalfee;
                $due_discount  += $discount;
                $due_deposit   += $deposit;
            }
        }

        return [
            'fee_amount'      => $due_total_fee,
            'discount_amount' => $due_discount,
            'received_amount' => $due_deposit,
        ];
    }

    public function getAllClassesTransportFeeSummary($start_date, $end_date)
    {
        $this->load->model('setting_model');
        $current_session = $this->setting_model->getCurrentSession();

        $rows = $this->db->select('stf.id AS stf_id, rpp.fees AS fee_amount, sfd.amount_detail')
            ->from('student_transport_fees stf')
            ->join('route_pickup_point rpp', 'rpp.id = stf.route_pickup_point_id', 'inner')
            ->join('student_session ss', 'ss.id = stf.student_session_id', 'inner')
            ->join('students s', 's.id = ss.student_id', 'inner')
            ->join('student_fees_deposite sfd', 'sfd.student_transport_fee_id = stf.id', 'left')
            ->where('s.is_active', 'yes')
            ->where('ss.session_id', $current_session)
            ->get()
            ->result_array();

        $transport_fee      = 0.0;
        $transport_received = 0.0;
        $transport_discount = 0.0;
        $counted_stf        = [];

        foreach ($rows as $row) {
            $stf_id = (int) $row['stf_id'];
            if (!isset($counted_stf[$stf_id])) {
                $counted_stf[$stf_id] = true;
                $transport_fee += (float) ($row['fee_amount'] ?? 0);
            }

            if (!empty($row['amount_detail']) && isJSON($row['amount_detail'])) {
                $details = json_decode($row['amount_detail'], true);
                if (is_array($details)) {
                    foreach ($details as $pay) {
                        if (empty($pay['date']) || $pay['date'] < $start_date || $pay['date'] > $end_date) {
                            continue;
                        }
                        $transport_received += (float) ($pay['amount'] ?? 0);
                        $transport_discount += (float) ($pay['amount_discount'] ?? 0);
                    }
                }
            }
        }

        return [
            'fee_amount'      => $transport_fee,
            'discount_amount' => $transport_discount,
            'received_amount' => $transport_received,
        ];
    }

    public function getCashbookSummary($start_date, $end_date)
    {
        $school_fee_income    = 0.0;
        $transport_fee_income = 0.0;
        $prior_fee_income     = 0.0;

        $deposites = $this->db->select('student_fees_master_id, student_transport_fee_id, amount_detail')
            ->from('student_fees_deposite')
            ->get()
            ->result_array();

        foreach ($deposites as $dep) {
            if (empty($dep['amount_detail']) || !isJSON($dep['amount_detail'])) {
                continue;
            }
            $details = json_decode($dep['amount_detail'], true);
            if (!is_array($details)) {
                continue;
            }
            $is_transport = !empty($dep['student_transport_fee_id']);

            foreach ($details as $pay) {
                if (empty($pay['date'])) {
                    continue;
                }
                $amt = (float) ($pay['amount'] ?? 0);
                if ($pay['date'] < $start_date) {
                    $prior_fee_income += $amt;
                } elseif ($pay['date'] <= $end_date) {
                    if ($is_transport) {
                        $transport_fee_income += $amt;
                    } else {
                        $school_fee_income += $amt;
                    }
                }
            }
        }

        $prior_in_row = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) AS total FROM income WHERE is_deleted = 'no' AND date < ?",
            array($start_date)
        )->row_array();

        $prior_ex_row = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) AS total FROM expenses WHERE is_deleted = 'no' AND date < ?",
            array($start_date)
        )->row_array();

        $prior_misc_income    = 0.0;
        $books_uniform_income = 0.0;
        if ($this->db->table_exists('student_misc_items')) {
            $misc_prior_row = $this->db->query(
                "SELECT COALESCE(SUM(paid_amount), 0) AS total FROM student_misc_items WHERE paid_amount > 0 AND COALESCE(taken_date, DATE(updated_at)) < ?",
                array($start_date)
            )->row_array();
            $prior_misc_income = (float) ($misc_prior_row['total'] ?? 0);

            $misc_period_row = $this->db->query(
                "SELECT COALESCE(SUM(paid_amount), 0) AS total FROM student_misc_items WHERE paid_amount > 0 AND COALESCE(taken_date, DATE(updated_at)) >= ? AND COALESCE(taken_date, DATE(updated_at)) <= ?",
                array($start_date, $end_date)
            )->row_array();
            $books_uniform_income = (float) ($misc_period_row['total'] ?? 0);
        }

        $opening_balance = $prior_fee_income + $prior_misc_income + (float) ($prior_in_row['total'] ?? 0) - (float) ($prior_ex_row['total'] ?? 0);

        $ledger_heads         = $this->getLedgerHeadReport($start_date, $end_date);
        $ledger_head_subheads = $this->getLedgerHeadSubHeadReport($start_date, $end_date);

        $other_income = $this->db->query(
            "SELECT COALESCE(ih.income_category, 'Other Income') AS name, SUM(i.amount) AS total_income
             FROM income i
             LEFT JOIN income_head ih ON ih.id = i.income_head_id
             WHERE i.is_deleted = 'no' AND (i.ledger_head_id IS NULL OR i.ledger_head_id = 0) AND i.date >= ? AND i.date <= ?
             GROUP BY i.income_head_id, ih.income_category
             ORDER BY name ASC",
            array($start_date, $end_date)
        )->result_array();

        $other_expense = $this->db->query(
            "SELECT COALESCE(eh.exp_category, 'Other Expense') AS name, SUM(e.amount) AS total_expense
             FROM expenses e
             LEFT JOIN expense_head eh ON eh.id = e.exp_head_id
             WHERE e.is_deleted = 'no' AND (e.ledger_head_id IS NULL OR e.ledger_head_id = 0) AND e.date >= ? AND e.date <= ?
             GROUP BY e.exp_head_id, eh.exp_category
             ORDER BY name ASC",
            array($start_date, $end_date)
        )->result_array();

        return array(
            'opening_balance'      => $opening_balance,
            'school_fee_income'    => $school_fee_income,
            'transport_fee_income' => $transport_fee_income,
            'books_uniform_income' => $books_uniform_income,
            'ledger_heads'         => $ledger_heads,
            'ledger_head_subheads' => $ledger_head_subheads,
            'other_income'         => $other_income,
            'other_expense'        => $other_expense,
        );
    }

    public function getLedgerHeadSubHeadReport($start_date, $end_date)
    {
        $sql = "SELECT
                    agg.ledger_head_id,
                    lh.head_name,
                    agg.ledger_sub_head_id,
                    COALESCE(lsh.sub_head_name, 'General') AS sub_head_name,
                    SUM(agg.total_income) AS total_income,
                    SUM(agg.total_expense) AS total_expense
                FROM (
                    SELECT ledger_head_id, COALESCE(ledger_sub_head_id, 0) AS ledger_sub_head_id, SUM(amount) AS total_income, 0 AS total_expense
                    FROM income
                    WHERE is_deleted = 'no' AND ledger_head_id IS NOT NULL AND ledger_head_id > 0 AND date >= ? AND date <= ?
                    GROUP BY ledger_head_id, COALESCE(ledger_sub_head_id, 0)
                    UNION ALL
                    SELECT ledger_head_id, COALESCE(ledger_sub_head_id, 0) AS ledger_sub_head_id, 0 AS total_income, SUM(amount) AS total_expense
                    FROM expenses
                    WHERE is_deleted = 'no' AND ledger_head_id IS NOT NULL AND ledger_head_id > 0 AND date >= ? AND date <= ?
                    GROUP BY ledger_head_id, COALESCE(ledger_sub_head_id, 0)
                ) agg
                INNER JOIN ledger_heads lh ON lh.id = agg.ledger_head_id
                LEFT JOIN ledger_sub_heads lsh ON lsh.id = agg.ledger_sub_head_id
                GROUP BY agg.ledger_head_id, lh.head_name, agg.ledger_sub_head_id, lsh.sub_head_name
                ORDER BY lh.head_name ASC, (agg.ledger_sub_head_id = 0) ASC, lsh.sub_head_name ASC";

        return $this->db->query($sql, array($start_date, $end_date, $start_date, $end_date))->result_array();
    }

}
