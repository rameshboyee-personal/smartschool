<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Transport_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    
    public function getVehicleDetails($vehicle_no = null, $route_list = null, $pickup_point = null)
    {
        $this->datatables
            ->select('
                vehicles.vehicle_no,
                transport_route.route_title,
                pickup_point.name,
                route_pickup_point.fees as transport_fees,
                students.admission_no as id_name,
                students.firstname as id_feemaster,
                students.father_name,
                students.father_phone,
                COALESCE(JSON_UNQUOTE(JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount")), 0) as transport_amount_detail,
                COALESCE(fee_groups_feetype.amount, 0) AS tuition_assigned_amount,
                COALESCE(SUM(JSON_UNQUOTE(JSON_EXTRACT(tuition_deposit.amount_detail, "$.1.amount"))), 0) AS tuition_paid_amount
            ')
            ->from('student_transport_fees')
            ->join('student_session', 'student_session.id = student_transport_fees.student_session_id')
            ->join('students', 'students.id = student_session.student_id')
            ->join('route_pickup_point', 'route_pickup_point.id = student_transport_fees.route_pickup_point_id')
            ->join('pickup_point', 'pickup_point.id = route_pickup_point.pickup_point_id')
            ->join('transport_route', 'transport_route.id = route_pickup_point.transport_route_id')
            ->join('vehicle_routes', 'vehicle_routes.id = student_session.vehroute_id', 'left')
            ->join('vehicles', 'vehicles.id = vehicle_routes.vehicle_id', 'left')
            ->join('student_fees_deposite', 'student_fees_deposite.student_transport_fee_id = student_transport_fees.id', 'left')
            ->join('student_fees_master', 'student_fees_master.student_session_id = student_session.id', 'left')
            ->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id', 'left')
            ->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id', 'left')
            ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id AND feetype.type = "tution"', 'left')
            ->join('student_fees_deposite AS tuition_deposit', 'tuition_deposit.student_fees_master_id = student_fees_master.id AND tuition_deposit.fee_groups_feetype_id = fee_groups_feetype.id', 'left')
            ->where('students.is_active', 'yes');

        if (!empty($vehicle_no)) {
            $this->datatables->where('vehicles.id', (int) $vehicle_no);
        }
        if (!empty($route_list)) {
            $this->datatables->where('transport_route.id', (int) $route_list);
        }
        if (!empty($pickup_point)) {
            $this->datatables->where('pickup_point.id', (int) $pickup_point);
        }

        $this->datatables->group_by('student_transport_fees.id');
        return $this->datatables->generate('json');
    }

    public function getVehicleDetails_legacy($vehicle_no = null, $route_list = null, $pickup_point = null)
    {
        if (empty($vehicle_no)) {
            $this->datatables
    ->select('
        vehicles.vehicle_no,
        transport_route.route_title,
        pickup_point.name,
        route_pickup_point.fees as transport_fees,
        students.admission_no as id_name,
        students.firstname as id_feemaster,
        students.father_name,
        students.father_phone,
        COALESCE(JSON_UNQUOTE(JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount")), 0) as transport_amount_detail,
        fee_groups_feetype.amount AS tuition_assigned_amount,
        COALESCE(SUM(JSON_UNQUOTE(JSON_EXTRACT(tuition_deposit.amount_detail, "$.amount"))), 0) AS tuition_paid_amount
    ')
    ->from('vehicles')
    ->join('vehicle_routes', 'vehicles.id = vehicle_routes.vehicle_id')
    ->join('transport_route', 'vehicle_routes.route_id = transport_route.id')
    ->join('route_pickup_point', 'transport_route.id = route_pickup_point.transport_route_id')
    ->join('pickup_point', 'route_pickup_point.pickup_point_id = pickup_point.id')
    ->join('student_transport_fees', 'student_transport_fees.route_pickup_point_id = route_pickup_point.id')
    ->join('transport_feemaster', 'transport_feemaster.id = student_transport_fees.transport_feemaster_id')
    ->join('student_fees_deposite', 'student_fees_deposite.student_transport_fee_id = student_transport_fees.id', 'left')
    ->join('students', 'students.id = student_transport_fees.student_session_id')
    
    // Tuition-related joins
    ->join('student_session', 'student_session.student_id = students.id')
    ->join('student_fees_master', 'student_fees_master.student_session_id = student_session.id')
    ->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id')
    ->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id')
    ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id AND feetype.type = "tution"')
    ->join('student_fees_deposite AS tuition_deposit', 'tuition_deposit.student_fees_master_id = student_fees_master.id AND tuition_deposit.fee_groups_feetype_id = fee_groups_feetype.id', 'left')

    ->group_by('students.id');

return $this->datatables->generate('json');
       // $this->datatables
       //  ->select('vehicles.vehicle_no,transport_route.route_title,pickup_point.name,route_pickup_point.fees as transport_fees,students.admission_no as id_name,students.firstname as id_feemaster,students.father_name as father_name,students.father_phone as father_phone,JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount") as transport_amount_detail')
       //      ->join("vehicle_routes", "vehicles.id = vehicle_routes.vehicle_id")
       //      ->join("transport_route", "vehicle_routes.route_id = transport_route.id")
       //      ->join("route_pickup_point", "transport_route.id = route_pickup_point.transport_route_id")
       //      ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id")
       //      ->join("student_transport_fees", "student_transport_fees.route_pickup_point_id = route_pickup_point.id")
       //      ->join("transport_feemaster", "transport_feemaster.id = student_transport_fees.transport_feemaster_id")
       //      ->join("student_fees_deposite", "student_fees_deposite.student_transport_fee_id = student_transport_fees.id")
       //      ->join("students", "students.id = student_transport_fees.student_session_id")
       //      ->from('vehicles');
            

       //      return $this->datatables->generate('json');

            // $this->datatables
            // ->select('
            //     vehicles.vehicle_no,
            //     transport_route.route_title,
            //     pickup_point.name,
            //     students.admission_no as id_name,
            //     students.firstname as id_feemaster,
            //     students.father_name,
            //     students.father_phone,
            //     fee_groups_fee_type.amount as transport_fees,
            //     JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount") as transport_amount_detail
            // ')
            // // Join to get vehicle info
            // ->join("vehicle_routes", "vehicles.id = vehicle_routes.vehicle_id")
            // ->join("transport_route", "vehicle_routes.route_id = transport_route.id")
            // ->join("route_pickup_point", "transport_route.id = route_pickup_point.transport_route_id")
            // ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id")
            
            // // Join student_session and student
            // ->join("student_session", "student_session.vehroute_id = vehicle_routes.id")
            // ->join("students", "students.id = student_session.student_id")
            
            // // Join for tuition fee info only (ignore transport_fee_id)
            // ->join("student_fees_master", "student_fees_master.student_session_id = student_session.id")
            // ->join("student_fees_deposite", "student_fees_deposite.student_fees_master_id = student_fees_master.id AND student_fees_deposite.student_transport_fee_id IS NULL")
            // ->join("fee_groups_fee_type", "fee_groups_fee_type.id = student_fees_deposite.fee_groups_fee_type_id")
            // ->join("fee_type", "fee_type.id = fee_groups_fee_type.fee_type_id AND fee_type.type = 'tution'")
            
            // ->from('vehicles');
    
            // return $this->datatables->generate('json');
    // ->select('
    //     vehicles.vehicle_no,
    //     transport_route.route_title,
    //     pickup_point.name,
    //     students.admission_no as id_name,
    //     students.firstname as id_feemaster,
    //     students.father_name,
    //     students.father_phone,
    //     fee_groups_fee_type.amount as tuition_assigned_amount,
    //     JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount") as tuition_paid_amount
    // ')
    // // Join to get vehicle info
    // ->join("vehicle_routes", "vehicles.id = vehicle_routes.vehicle_id")
    // ->join("transport_route", "vehicle_routes.route_id = transport_route.id")
    // ->join("route_pickup_point", "transport_route.id = route_pickup_point.transport_route_id")
    // ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id")
    
    // // Join student_session and student
    // ->join("student_session", "student_session.vehroute_id = vehicle_routes.id")
    // ->join("students", "students.id = student_session.student_id")
    
    // // Join for tuition fee info only (ignore transport_fee_id)
    // ->join("student_fees_master", "student_fees_master.student_session_id = student_session.id")
    // ->join("student_fees_deposite", "student_fees_deposite.student_fees_master_id = student_fees_master.id AND student_fees_deposite.student_transport_fee_id IS NULL")
    // ->join("fee_groups_fee_type", "fee_groups_fee_type.id = student_fees_deposite.fee_groups_fee_type_id")
    // ->join("fee_type", "fee_type.id = fee_groups_fee_type.fee_type_id AND fee_type.type = 'tution'")
    
    // ->from('vehicles');




           //  ->select('vehicles.vehicle_no,transport_route.route_title,pickup_point.name,route_pickup_point.fees as transport_fees,students.admission_no as id_name,students.firstname as id_feemaster,students.father_name as father_name,students.father_phone as father_phone,JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount") as transport_amount_detail,student_fees_master.student_session_id as id_name1')
           //  //fee_groups_fee_type.amount as tuition_assigned_amount
           //  ->join("vehicle_routes", "vehicles.id = vehicle_routes.vehicle_id")
           //  ->join("transport_route", "vehicle_routes.route_id = transport_route.id")
           //  ->join("route_pickup_point", "transport_route.id = route_pickup_point.transport_route_id")
           //  ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id")
           //  ->join("student_transport_fees", "student_transport_fees.route_pickup_point_id = route_pickup_point.id")
           //  ->join("transport_feemaster", "transport_feemaster.id = student_transport_fees.transport_feemaster_id")
           //  ->join("student_fees_deposite", "student_fees_deposite.student_transport_fee_id = student_transport_fees.id")
           //  ->join("students", "students.id = student_transport_fees.student_session_id")
           //  //->join("student_session", "student_session.vehroute_id = vehicles.id")
           //  ->join("student_session", "student_session.vehroute_id = vehicle_routes.id AND student_session.route_pickup_point_id = route_pickup_point.id AND student_session.vehroute_id = vehicles.id")
           // ->join("student_fees_master", "student_fees_master.student_session_id = student_session.id")
           //  ->join("fee_session_groups", "fee_session_groups.id = student_fees_master.fee_session_group_id")
           // // ->join("fee_groups_fee_type", "fee_groups_fee_type.id = student_fees_deposite.fee_groups_fee_type_id")
           //  //->join("fee_type", "fee_type.id = fee_groups_fee_type.fee_type_id AND fee_type.type = 'tution'")
           //  //->join("fee_session_groups", "fee_session_groups.id = student_fees_master.fee_session_group_id")
           //  //->join("feegroups", "feegroups.id = fee_session_groups.fee_groups_id AND feegroups.name = 'tution'")
            
           //  ->from('vehicles');

        
    }
    elseif (empty($route_list) && empty($pickup_point)) {

        // $this->datatables
        //     ->select('vehicles.vehicle_no,transport_route.route_title,pickup_point.name,route_pickup_point.fees as transport_fees,students.admission_no as id_name,students.firstname as id_feemaster,students.father_name as father_name,students.father_phone as father_phone,JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount") as transport_amount_detail')
        //     ->join("vehicle_routes", "vehicles.id = vehicle_routes.vehicle_id")
        //     ->join("transport_route", "vehicle_routes.route_id = transport_route.id")
        //     ->join("route_pickup_point", "transport_route.id = route_pickup_point.transport_route_id")
        //     ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id")
        //     ->join("student_transport_fees", "student_transport_fees.route_pickup_point_id = route_pickup_point.id")
        //     ->join("transport_feemaster", "transport_feemaster.id = student_transport_fees.transport_feemaster_id")
        //     ->join("student_fees_deposite", "student_fees_deposite.student_transport_fee_id = student_transport_fees.id")
        //     ->join("students", "students.id = student_transport_fees.student_session_id")
        //     ->from('vehicles')
        $this->datatables
    ->select('
        vehicles.vehicle_no,
        transport_route.route_title,
        pickup_point.name,
        route_pickup_point.fees as transport_fees,
        students.admission_no as id_name,
        students.firstname as id_feemaster,
        students.father_name,
        students.father_phone,
        COALESCE(JSON_UNQUOTE(JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount")), 0) as transport_amount_detail,
        fee_groups_feetype.amount AS tuition_assigned_amount,
        COALESCE(SUM(JSON_UNQUOTE(JSON_EXTRACT(tuition_deposit.amount_detail, "$.amount"))), 0) AS tuition_paid_amount
    ')
    ->from('vehicles')
    ->join('vehicle_routes', 'vehicles.id = vehicle_routes.vehicle_id')
    ->join('transport_route', 'vehicle_routes.route_id = transport_route.id')
    ->join('route_pickup_point', 'transport_route.id = route_pickup_point.transport_route_id')
    ->join('pickup_point', 'route_pickup_point.pickup_point_id = pickup_point.id')
    ->join('student_transport_fees', 'student_transport_fees.route_pickup_point_id = route_pickup_point.id')
    ->join('transport_feemaster', 'transport_feemaster.id = student_transport_fees.transport_feemaster_id')
    ->join('student_fees_deposite', 'student_fees_deposite.student_transport_fee_id = student_transport_fees.id', 'left')
    ->join('students', 'students.id = student_transport_fees.student_session_id')
    
    // Tuition-related joins
    ->join('student_session', 'student_session.student_id = students.id')
    ->join('student_fees_master', 'student_fees_master.student_session_id = student_session.id')
    ->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id')
    ->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id')
    ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id AND feetype.type = "tution"')
    ->join('student_fees_deposite AS tuition_deposit', 'tuition_deposit.student_fees_master_id = student_fees_master.id AND tuition_deposit.fee_groups_feetype_id = fee_groups_feetype.id', 'left')

    ->group_by('students.id')
            ->where('vehicles.id', $vehicle_no);
            
            // ->where('vehicles.id', $vehicle_no);
    }
    elseif (empty($pickup_point)) {

        // $this->datatables
        //     ->select('vehicles.vehicle_no,transport_route.route_title,pickup_point.name,route_pickup_point.fees as transport_fees,students.admission_no as id_name,students.firstname as id_feemaster,students.father_name as father_name,students.father_phone as father_phone,JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount") as transport_amount_detail')
        //     ->join("vehicle_routes", "vehicles.id = vehicle_routes.vehicle_id")
        //     ->join("transport_route", "vehicle_routes.route_id = transport_route.id")
        //     ->join("route_pickup_point", "transport_route.id = route_pickup_point.transport_route_id")
        //     ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id")
        //     ->join("student_transport_fees", "student_transport_fees.route_pickup_point_id = route_pickup_point.id")
        //     ->join("transport_feemaster", "transport_feemaster.id = student_transport_fees.transport_feemaster_id")
        //     ->join("student_fees_deposite", "student_fees_deposite.student_transport_fee_id = student_transport_fees.id")
        //     ->join("students", "students.id = student_transport_fees.student_session_id")
        //     ->from('vehicles')
            //->where('transport_route.id', $pickup_point)
            // ->where('ransport_route.id', $route_list)
        $this->datatables
    ->select('
        vehicles.vehicle_no,
        transport_route.route_title,
        pickup_point.name,
        route_pickup_point.fees as transport_fees,
        students.admission_no as id_name,
        students.firstname as id_feemaster,
        students.father_name,
        students.father_phone,
        COALESCE(JSON_UNQUOTE(JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount")), 0) as transport_amount_detail,
        fee_groups_feetype.amount AS tuition_assigned_amount,
        COALESCE(SUM(JSON_UNQUOTE(JSON_EXTRACT(tuition_deposit.amount_detail, "$.amount"))), 0) AS tuition_paid_amount
    ')
    ->from('vehicles')
    ->join('vehicle_routes', 'vehicles.id = vehicle_routes.vehicle_id')
    ->join('transport_route', 'vehicle_routes.route_id = transport_route.id')
    ->join('route_pickup_point', 'transport_route.id = route_pickup_point.transport_route_id')
    ->join('pickup_point', 'route_pickup_point.pickup_point_id = pickup_point.id')
    ->join('student_transport_fees', 'student_transport_fees.route_pickup_point_id = route_pickup_point.id')
    ->join('transport_feemaster', 'transport_feemaster.id = student_transport_fees.transport_feemaster_id')
    ->join('student_fees_deposite', 'student_fees_deposite.student_transport_fee_id = student_transport_fees.id', 'left')
    ->join('students', 'students.id = student_transport_fees.student_session_id')
    
    // Tuition-related joins
    ->join('student_session', 'student_session.student_id = students.id')
    ->join('student_fees_master', 'student_fees_master.student_session_id = student_session.id')
    ->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id')
    ->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id')
    ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id AND feetype.type = "tution"')
    ->join('student_fees_deposite AS tuition_deposit', 'tuition_deposit.student_fees_master_id = student_fees_master.id AND tuition_deposit.fee_groups_feetype_id = fee_groups_feetype.id', 'left')

    ->group_by('students.id')
            ->where('vehicle_routes.vehicle_id', $vehicle_no)
            ->where('vehicles.id', $vehicle_no);
            
            // ->where('vehicles.id', $vehicle_no);
    }
    else{

        // $this->datatables
        //     ->select('vehicles.vehicle_no,transport_route.route_title,pickup_point.name,route_pickup_point.fees as transport_fees,students.admission_no as id_name,students.firstname as id_feemaster,students.father_name as father_name,students.father_phone as father_phone,JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount") as transport_amount_detail')
        //     ->join("vehicle_routes", "vehicles.id = vehicle_routes.vehicle_id")
        //     ->join("transport_route", "vehicle_routes.route_id = transport_route.id")
        //     ->join("route_pickup_point", "transport_route.id = route_pickup_point.transport_route_id")
        //     ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id")
        //     ->join("student_transport_fees", "student_transport_fees.route_pickup_point_id = route_pickup_point.id")
        //     ->join("transport_feemaster", "transport_feemaster.id = student_transport_fees.transport_feemaster_id")
        //     ->join("student_fees_deposite", "student_fees_deposite.student_transport_fee_id = student_transport_fees.id")
        //     ->join("students", "students.id = student_transport_fees.student_session_id")
        //     ->from('vehicles')
        $this->datatables
    ->select('
        vehicles.vehicle_no,
        transport_route.route_title,
        pickup_point.name,
        route_pickup_point.fees as transport_fees,
        students.admission_no as id_name,
        students.firstname as id_feemaster,
        students.father_name,
        students.father_phone,
        COALESCE(JSON_UNQUOTE(JSON_EXTRACT(student_fees_deposite.amount_detail, "$.1.amount")), 0) as transport_amount_detail,
        fee_groups_feetype.amount AS tuition_assigned_amount,
        COALESCE(SUM(JSON_UNQUOTE(JSON_EXTRACT(tuition_deposit.amount_detail, "$.amount"))), 0) AS tuition_paid_amount
    ')
    ->from('vehicles')
    ->join('vehicle_routes', 'vehicles.id = vehicle_routes.vehicle_id')
    ->join('transport_route', 'vehicle_routes.route_id = transport_route.id')
    ->join('route_pickup_point', 'transport_route.id = route_pickup_point.transport_route_id')
    ->join('pickup_point', 'route_pickup_point.pickup_point_id = pickup_point.id')
    ->join('student_transport_fees', 'student_transport_fees.route_pickup_point_id = route_pickup_point.id')
    ->join('transport_feemaster', 'transport_feemaster.id = student_transport_fees.transport_feemaster_id')
    ->join('student_fees_deposite', 'student_fees_deposite.student_transport_fee_id = student_transport_fees.id', 'left')
    ->join('students', 'students.id = student_transport_fees.student_session_id')
    
    // Tuition-related joins
    ->join('student_session', 'student_session.student_id = students.id')
    ->join('student_fees_master', 'student_fees_master.student_session_id = student_session.id')
    ->join('fee_session_groups', 'fee_session_groups.id = student_fees_master.fee_session_group_id')
    ->join('fee_groups_feetype', 'fee_groups_feetype.fee_session_group_id = fee_session_groups.id')
    ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id AND feetype.type = "tution"')
    ->join('student_fees_deposite AS tuition_deposit', 'tuition_deposit.student_fees_master_id = student_fees_master.id AND tuition_deposit.fee_groups_feetype_id = fee_groups_feetype.id', 'left')

    ->group_by('students.id')
            ->where('transport_route.id', $pickup_point)
            // ->where('ransport_route.id', $route_list)
            ->where('vehicle_routes.vehicle_id', $vehicle_no)
            ->where('vehicles.id', $vehicle_no);
            
            // ->where('vehicles.id', $vehicle_no);
    }
    return $this->datatables->generate('json');
}
    // public function getDueFeesByStudent($student_session_id)
    // {
    //     $sql = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id,fee_groups_feetype.fine_type,fee_groups_feetype.due_date,fee_groups_feetype.fine_percentage,fee_groups_feetype.fine_amount,IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail`,students.is_active,classes.class,sections.section,feetype.type,feetype.code FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id inner join classes on student_session.class_id=classes.id INNER JOIN sections on sections.id=student_session.section_id  INNER JOIN fee_groups_feetype on student_fees_master.fee_session_group_id=fee_groups_feetype.fee_session_group_id inner join fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  INNER JOIN feetype on feetype.id= fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE feetype.type='tution' and fee_groups.feetype='tution';

    //     $query = $this->db->query($sql);
    //     return $query->result();
    // }

    public function getVehicles()
    {
        $this->datatables
            ->select('vehicles.id, vehicles.vehicle_no')
            ->from('vehicles');

        return $this->datatables->generate('json');
    }

    
    public function getRoutesByVehicle($vehicle_id){
        
        $this->datatables
        ->select('transport_route.id, transport_route.route_title') // Selecting required fields
        ->join("vehicle_routes", "vehicle_routes.vehicle_id = vehicles.id") // Join vehicles with vehicle_routes
        ->join("transport_route", "vehicle_routes.route_id = transport_route.id") // Join vehicle_routes with transport_route
        ->from('vehicles') // Starting with the vehicles table
        ->where('vehicle_routes.vehicle_id', $vehicle_id); // Filter by the selected vehicle ID

    // Return the result as JSON
    return $this->datatables->generate('json');
    }

    public function getPickuppntByVehicle($vehicle_id){
        $this->datatables
        ->select('pickup_point.name AS pickup_point_name, transport_route.id AS route_id, transport_route.route_title AS route_title') // Selecting required fields
        ->join("vehicle_routes", "vehicle_routes.vehicle_id = vehicles.id") // Join vehicles with vehicle_routes
        ->join("transport_route", "vehicle_routes.route_id = transport_route.id") // Join vehicle_routes with transport_route
        ->join("route_pickup_point", "route_pickup_point.transport_route_id = transport_route.id") // Join transport_route with route_pickup_point
        ->join("pickup_point", "route_pickup_point.pickup_point_id = pickup_point.id") // Join route_pickup_point with pickup_point
        ->from('vehicles') // Starting with the vehicles table
        ->where('vehicle_routes.vehicle_id', $vehicle_id); // Filtering by vehicle_id

    // Return the result as JSON
    return $this->datatables->generate('json');
    }


    
    

}
