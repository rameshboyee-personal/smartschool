<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Financereports extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->time               = strtotime(date('d-m-Y H:i:s'));
        $this->payment_mode       = $this->customlib->payment_mode();
        $this->search_type        = $this->customlib->get_searchtype();
        $this->sch_setting_detail = $this->setting_model->getSetting();
        $this->load->library('media_storage');
        $this->load->model("module_model");
    }

    public function finance()
    {
        $this->session->set_userdata('top_menu', 'Financereports');
        $this->session->set_userdata('sub_menu', 'Financereports/finance');
        $this->session->set_userdata('subsub_menu', '');
        $this->load->view('layout/header');
        $this->load->view('financereports/finance');
        $this->load->view('layout/footer');
    }

    public function reportduefees()
    {
        if (!$this->rbac->hasPrivilege('balance_fees_statement', 'can_view')) {
            access_denied();
        }
        $userdata = $this->customlib->getUserData();
if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    $class_section_array = $this->customlib->get_myClassSection();
    if (empty($class_section_array)) {
        access_denied();
    }
}
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/reportduefees');
        $data                = array();
        $data['title']       = 'student fees';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $date               = date('Y-m-d');
            $class_id           = $this->input->post('class_id');
            $section_id         = $this->input->post('section_id');
            $data['class_id']   = $class_id;
            $data['section_id'] = $section_id;
            $fees_dues          = $this->studentfeemaster_model->getStudentDueFeeTypesByDate($date, $class_id, $section_id);
            $students_list      = array();

            if (!empty($fees_dues)) {
                foreach ($fees_dues as $fee_due_key => $fee_due_value) {
                    $amount_paid = 0;

                    if (isJSON($fee_due_value->amount_detail)) {
                        $student_fees_array = json_decode($fee_due_value->amount_detail);
                        foreach ($student_fees_array as $fee_paid_key => $fee_paid_value) {
                            $amount_paid += ($fee_paid_value->amount + $fee_paid_value->amount_discount);
                        }
                    }
                    if ($amount_paid < $fee_due_value->fee_amount || ($amount_paid < $fee_due_value->amount && $fee_due_value->is_system)) {

                        $students_list[$fee_due_value->student_session_id]['admission_no']             = $fee_due_value->admission_no;
                        $students_list[$fee_due_value->student_session_id]['class_id']             = $fee_due_value->class_id;
                        $students_list[$fee_due_value->student_session_id]['section_id']             = $fee_due_value->section_id;
                        $students_list[$fee_due_value->student_session_id]['student_id']             = $fee_due_value->student_id;
                        $students_list[$fee_due_value->student_session_id]['roll_no']                  = $fee_due_value->roll_no;
                        $students_list[$fee_due_value->student_session_id]['admission_date']           = $fee_due_value->admission_date;
                        $students_list[$fee_due_value->student_session_id]['firstname']                = $fee_due_value->firstname;
                        $students_list[$fee_due_value->student_session_id]['middlename']               = $fee_due_value->middlename;
                        $students_list[$fee_due_value->student_session_id]['lastname']                 = $fee_due_value->lastname;
                        $students_list[$fee_due_value->student_session_id]['father_name']              = $fee_due_value->father_name;
                        $students_list[$fee_due_value->student_session_id]['image']                    = $fee_due_value->image;
                        $students_list[$fee_due_value->student_session_id]['mobileno']                 = $fee_due_value->mobileno;
                        $students_list[$fee_due_value->student_session_id]['email']                    = $fee_due_value->email;
                        $students_list[$fee_due_value->student_session_id]['state']                    = $fee_due_value->state;
                        $students_list[$fee_due_value->student_session_id]['city']                     = $fee_due_value->city;
                        $students_list[$fee_due_value->student_session_id]['pincode']                  = $fee_due_value->pincode;
                        $students_list[$fee_due_value->student_session_id]['class']                    = $fee_due_value->class;
                        $students_list[$fee_due_value->student_session_id]['section']                  = $fee_due_value->section;
                        $students_list[$fee_due_value->student_session_id]['fee_groups_feetype_ids'][] = $fee_due_value->fee_groups_feetype_id;
                    }
                }
            }

            if (!empty($students_list)) {
                foreach ($students_list as $student_key => $student_value) {
                    $students_list[$student_key]['fees_list'] = $this->studentfeemaster_model->studentDepositByFeeGroupFeeTypeArray($student_key, $student_value['fee_groups_feetype_ids']);
                    $students_list[$student_key]['transport_fees']       = array();
                    $student               = $this->student_model->get($student_value['student_id']);

                    if(!empty($student)){
                        $route_pickup_point_id = $student['route_pickup_point_id'];                    
                        $student_session_id    = $student['student_session_id'];
                    }else{
                        $route_pickup_point_id = '';                    
                        $student_session_id    = '';   
                    }
                    
                    $transport_fees = [];
                    $module = $this->module_model->getPermissionByModulename('transport');

                    if ($module['is_active']) {
                        $transport_fees        = $this->studentfeemaster_model->getStudentTransportFees($student_session_id, $route_pickup_point_id);
                    }
                    $students_list[$student_key]['transport_fees']       = $transport_fees;
                }
            }

            $data['student_due_fee'] = $students_list;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/reportduefees', $data);
        $this->load->view('layout/footer', $data);
    }

    public function printreportduefees()
    {
        $data                = array();
        $data['title']       = 'student fees';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        $date                = date('Y-m-d');
        $class_id            = $this->input->post('class_id');
        $section_id          = $this->input->post('section_id');
        $data['class_id']    = $class_id;
        $data['section_id']  = $section_id;
        $fees_dues           = $this->studentfeemaster_model->getStudentDueFeeTypesByDate($date, $class_id, $section_id);
        $students_list       = array();

        if (!empty($fees_dues)) {
            foreach ($fees_dues as $fee_due_key => $fee_due_value) {
                $amount_paid = 0;

                if (isJSON($fee_due_value->amount_detail)) {
                    $student_fees_array = json_decode($fee_due_value->amount_detail);
                    foreach ($student_fees_array as $fee_paid_key => $fee_paid_value) {
                        $amount_paid += ($fee_paid_value->amount + $fee_paid_value->amount_discount);
                    }
                }
               
                if ($amount_paid < $fee_due_value->fee_amount || ($amount_paid < $fee_due_value->amount && $fee_due_value->is_system)) {
                    $students_list[$fee_due_value->student_session_id]['admission_no']             = $fee_due_value->admission_no;
                    $students_list[$fee_due_value->student_session_id]['class_id']             = $fee_due_value->class_id;
                    $students_list[$fee_due_value->student_session_id]['section_id']             = $fee_due_value->section_id;
                    $students_list[$fee_due_value->student_session_id]['student_id']             = $fee_due_value->student_id;
                    $students_list[$fee_due_value->student_session_id]['roll_no']                  = $fee_due_value->roll_no;
                    $students_list[$fee_due_value->student_session_id]['admission_date']           = $fee_due_value->admission_date;
                    $students_list[$fee_due_value->student_session_id]['firstname']                = $fee_due_value->firstname;
                    $students_list[$fee_due_value->student_session_id]['middlename']               = $fee_due_value->middlename;
                    $students_list[$fee_due_value->student_session_id]['lastname']                 = $fee_due_value->lastname;
                    $students_list[$fee_due_value->student_session_id]['father_name']              = $fee_due_value->father_name;
                    $students_list[$fee_due_value->student_session_id]['image']                    = $fee_due_value->image;
                    $students_list[$fee_due_value->student_session_id]['mobileno']                 = $fee_due_value->mobileno;
                    $students_list[$fee_due_value->student_session_id]['email']                    = $fee_due_value->email;
                    $students_list[$fee_due_value->student_session_id]['state']                    = $fee_due_value->state;
                    $students_list[$fee_due_value->student_session_id]['city']                     = $fee_due_value->city;
                    $students_list[$fee_due_value->student_session_id]['pincode']                  = $fee_due_value->pincode;
                    $students_list[$fee_due_value->student_session_id]['class']                    = $fee_due_value->class;
                    $students_list[$fee_due_value->student_session_id]['section']                  = $fee_due_value->section;
                    $students_list[$fee_due_value->student_session_id]['fee_groups_feetype_ids'][] = $fee_due_value->fee_groups_feetype_id;
                }
            }
        }

        if (!empty($students_list)) {
            foreach ($students_list as $student_key => $student_value) {
                $students_list[$student_key]['fees_list'] = $this->studentfeemaster_model->studentDepositByFeeGroupFeeTypeArray($student_key, $student_value['fee_groups_feetype_ids']);
                $students_list[$student_key]['transport_fees']       = array();
                $student               = $this->student_model->getByStudentSession($student_value['student_id']);

                $route_pickup_point_id = $student['route_pickup_point_id'];
                $student_session_id    = $student['student_session_id'];
                $transport_fees = [];
                $module = $this->module_model->getPermissionByModulename('transport');

                if ($module['is_active']) {

                    $transport_fees        = $this->studentfeemaster_model->getStudentTransportFees($student_session_id, $route_pickup_point_id);
                }
                $students_list[$student_key]['transport_fees']       = $transport_fees;
            }
        }
        $data['student_due_fee'] = $students_list;
        $page                    = $this->load->view('financereports/_printreportduefees', $data, true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }

    public function reportdailycollection()
    {
        if (!$this->rbac->hasPrivilege('daily_collection_report', 'can_view')) {
            access_denied();
        }
        $userdata = $this->customlib->getUserData();
if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    $class_section_array = $this->customlib->get_myClassSection();
    if (empty($class_section_array)) {
        access_denied();
    }
}
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/reportdailycollection');
        $data          = array();
        $data['title'] = 'Daily Collection Report';
        $this->form_validation->set_rules('date_from', $this->lang->line('date_from'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('date_to', $this->lang->line('date_to'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == true) {

            $date_from          = $this->input->post('date_from');
            $date_to            = $this->input->post('date_to');
            $formated_date_from = strtotime($this->customlib->dateFormatToYYYYMMDD($date_from));
            $formated_date_to   = strtotime($this->customlib->dateFormatToYYYYMMDD($date_to));
            $st_fees            = $this->studentfeemaster_model->getCurrentSessionStudentFees();
            $fees_data          = array();

            for ($i = $formated_date_from; $i <= $formated_date_to; $i += 86400) {
                $fees_data[$i]['amt']                       = 0;
                $fees_data[$i]['count']                     = 0;
                $fees_data[$i]['student_fees_deposite_ids'] = array();
            }

            if (!empty($st_fees)) {
                foreach ($st_fees as $fee_key => $fee_value) {
                    if (isJSON($fee_value->amount_detail)) {
                        $fees_details = (json_decode($fee_value->amount_detail));
                        if (!empty($fees_details)) {
                            foreach ($fees_details as $fees_detail_key => $fees_detail_value) {
                                $date = strtotime($fees_detail_value->date);
                                if ($date >= $formated_date_from && $date <= $formated_date_to) {
                                    if (array_key_exists($date, $fees_data)) {
                                        $fees_data[$date]['amt'] += $fees_detail_value->amount + $fees_detail_value->amount_fine;
                                        $fees_data[$date]['count'] += 1;
                                        $fees_data[$date]['student_fees_deposite_ids'][] = $fee_value->student_fees_deposite_id;
                                    } else {
                                        $fees_data[$date]['amt']                         = $fees_detail_value->amount + $fees_detail_value->amount_fine;
                                        $fees_data[$date]['count']                       = 1;
                                        $fees_data[$date]['student_fees_deposite_ids'][] = $fee_value->student_fees_deposite_id;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $data['fees_data'] = $fees_data;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/reportdailycollection', $data);
        $this->load->view('layout/footer', $data);
    }

    public function feeCollectionStudentDeposit()
    {
        $data                 = array();
        $date                 = $this->input->post('date');
        $fees_id              = $this->input->post('fees_id');
        $fees_id_array        = explode(',', $fees_id);
        $fees_list            = $this->studentfeemaster_model->getFeesDepositeByIdArray($fees_id_array);
        $data['student_list'] = $fees_list;
        $data['date']         = $date;
        $data['sch_setting']  = $this->sch_setting_detail;
        $page                 = $this->load->view('financereports/_feeCollectionStudentDeposit', $data, true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }

    public function reportbyname()
    {
        if (!$this->rbac->hasPrivilege('fees_statement', 'can_view')) {
            access_denied();
        }
        $userdata = $this->customlib->getUserData();
if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    $class_section_array = $this->customlib->get_myClassSection();
    if (empty($class_section_array)) {
        access_denied();
    }
}
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/reportbyname');
        $data['title']       = 'student fees';
        $data['title']       = 'student fees';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['sch_setting'] = $this->sch_setting_detail;

        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('financereports/reportByName', $data);
            $this->load->view('layout/footer', $data);
        } else { {
                $data['student_due_fee'] = array();
                $class_id                = $this->input->post('class_id');
                $section_id              = $this->input->post('section_id');
                $student_id              = $this->input->post('student_id');
                $student_due_fee         = $this->studentfeemaster_model->getStudentFeesByClassSectionStudent($class_id, $section_id, $student_id);
                foreach ($student_due_fee as $key => $value) {
                    $transport_fees = array();
                    $student               = $this->student_model->getByStudentSession($value['student_session_id']);
                    
                    if($student){
						$route_pickup_point_id = $student['route_pickup_point_id'];
						$student_session_id    = $student['student_session_id'];
                    }else{
                        $route_pickup_point_id = '';
                        $student_session_id    = '';
                    }
					
                    $transport_fees = [];
                    $module = $this->module_model->getPermissionByModulename('transport');

                    if ($module['is_active']) {

                        $transport_fees        = $this->studentfeemaster_model->getStudentTransportFees($student_session_id, $route_pickup_point_id);
                    }
                    $student_due_fee[$key]['transport_fees']         = $transport_fees;
                }			 
				 
                $data['student_due_fee'] = $student_due_fee;
                $data['class_id']        = $class_id;
                $data['section_id']      = $section_id;
                $data['student_id']      = $student_id;
                $category                = $this->category_model->get();
                $data['categorylist']    = $category;
                $this->load->view('layout/header', $data);
                $this->load->view('financereports/reportByName', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    public function studentacademicreport()
    {
        if (!$this->rbac->hasPrivilege('balance_fees_report', 'can_view')) {
            access_denied();
        }
        $userdata = $this->customlib->getUserData();
if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    $class_section_array = $this->customlib->get_myClassSection();
    if (empty($class_section_array)) {
        access_denied();
    }
}

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/studentacademicreport');
        $data['title']           = 'student fee';
        $data['payment_type']    = $this->customlib->getPaymenttype();
        $class                   = $this->class_model->get();
        $data['classlist']       = $class;
        $data['sch_setting']     = $this->sch_setting_detail;
        $data['adm_auto_insert'] = $this->sch_setting_detail->adm_auto_insert;
        $this->form_validation->set_rules('search_type', $this->lang->line('search_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $data['student_due_fee'] = array();
            $data['resultarray']     = array();
            $data['feetype']     = "";
            $data['feetype_arr'] = array();
        } else {
            $student_Array = array();
            $search_type   = $this->input->post('search_type');
            $class_id   = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            if (isset($class_id)) {
                $studentlist = $this->student_model->searchByClassSectionWithSession($class_id, $section_id);
            } else {
                $studentlist = $this->student_model->getStudents();
            }

            $student_Array = array();
            if (!empty($studentlist)) {
                foreach ($studentlist as $key => $eachstudent) {
                    $obj                = new stdClass();
                    $obj->name          = $this->customlib->getFullName($eachstudent['firstname'], $eachstudent['middlename'], $eachstudent['lastname'], $this->sch_setting_detail->middlename, $this->sch_setting_detail->lastname);
                    $obj->class         = $eachstudent['class'];
                    $obj->section       = $eachstudent['section'];
                    $obj->admission_no  = $eachstudent['admission_no'];
                    $obj->roll_no       = $eachstudent['roll_no'];
                    $obj->father_name   = $eachstudent['father_name'];
					$obj->mobileno   	= $eachstudent['mobileno'];
                    $student_session_id = $eachstudent['student_session_id'];
                    $student_total_fees = $this->studentfeemaster_model->getTransStudentFees($student_session_id);

                    if (!empty($student_total_fees)) {
                        $totalfee = 0;
                        $deposit  = 0;
                        $discount = 0;
                        $balance  = 0;
                        $fine     = 0;
                        
                        foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {

                            if (!empty($student_total_fees_value->fees)) {
                                foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
                                    $totalfee = $totalfee + $each_fee_value->amount;
                                    
                                    if(isJSON($each_fee_value->amount_detail)){                                        
                                        $amount_detail = json_decode($each_fee_value->amount_detail);
    
                                        if (is_object($amount_detail) && !empty($amount_detail)) {
                                            foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                                                $deposit  = $deposit + $amount_detail_value->amount;
                                                $fine     = $fine + $amount_detail_value->amount_fine;
                                                $discount = $discount + $amount_detail_value->amount_discount;
                                            }
                                        }
                                    }
                                }
                            }
                        }

                        $obj->totalfee     = $totalfee;
                        $obj->payment_mode = "N/A";
                        $obj->deposit      = $deposit;
                        $obj->fine         = $fine;
                        $obj->discount     = $discount;
                        $obj->balance      = $totalfee - ($deposit + $discount);
                    } else {

                        $obj->totalfee     = 0;
                        $obj->payment_mode = 0;
                        $obj->deposit      = 0;
                        $obj->fine         = 0;
                        $obj->balance      = 0;
                        $obj->discount     = 0;
                    }

                    if ($search_type == 'all') {
                        $student_Array[] = $obj;
                    } elseif ($search_type == 'balance') {
                        if ($obj->balance > 0) {
                            $student_Array[] = $obj;
                        }
                    } elseif ($search_type == 'paid') {
                        if ($obj->balance <= 0) {
                            $student_Array[] = $obj;
                        }
                    }
                }
            }

            $classlistdata[]         = array('result' => $student_Array);
            $data['student_due_fee'] = $student_Array;
            $data['resultarray']     = $classlistdata;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/studentAcademicReport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function collection_report()
    {
        if (!$this->rbac->hasPrivilege('collect_fees', 'can_view')) {
            access_denied();
        }
$userdata = $this->customlib->getUserData();
if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
    $class_section_array = $this->customlib->get_myClassSection();
    if (empty($class_section_array)) {
        access_denied();
    }
}
        $data['collect_by']  = $this->studentfeemaster_model->get_feesreceived_by();
        $data['searchlist']  = $this->customlib->get_searchtype();
        $data['group_by']    = $this->customlib->get_groupby();
        $feetype             = $this->feetype_model->get();
        $tnumber = count($feetype);
        $feetype[$tnumber] = array('id' => 'transport_fees', 'type' => 'Transport Fees');

        $data['feetypeList'] = $feetype;
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/collection_report');
        $subtotal = false;

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {
            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {
            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }

        if (isset($_POST['collect_by']) && $_POST['collect_by'] != '') {
            $data['received_by'] = $received_by = $_POST['collect_by'];
        } else {
            $data['received_by'] = $received_by = '';
        }

        if (isset($_POST['feetype_id']) && $_POST['feetype_id'] != '') {
            $feetype_id = $_POST['feetype_id'];
        } else {
            $feetype_id = "";
        }

        if (isset($_POST['group']) && $_POST['group'] != '') {
            $data['group_byid'] = $group = $_POST['group'];
            $subtotal           = true;
        } else {
            $data['group_byid'] = $group = '';
        }

        $collect_by = array();
        $collection = array();
        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));

        $this->form_validation->set_rules('search_type', $this->lang->line('search_duration'), 'trim|required|xss_clean');

        $data['classlist']        = $this->class_model->get();
        $data['selected_section'] = '';

        if ($this->form_validation->run() == false) {
            $data['results'] = array();
        } else {

            $class_id   = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $data['selected_section'] = $section_id;

            $data['results'] = $this->studentfeemaster_model->getFeeCollectionReport($start_date, $end_date, $feetype_id, $received_by, $group, $class_id, $section_id);

            if ($group != '') {

                if ($group == 'class') {
                    $group_by = 'class_id';
                } elseif ($group == 'collection') {
                    $group_by = 'received_by';
                } elseif ($group == 'mode') {
                    $group_by = 'payment_mode';
                }

                foreach ($data['results'] as $key => $value) {
                    $collection[$value[$group_by]][] = $value;
                }
            } else {

                $s = 0;
                foreach ($data['results'] as $key => $value) {
                    $collection[$s++] = array($value);
                }
            }

            $data['results'] = $collection;
        }
        $data['subtotal']    = $subtotal;

        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/collection_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function onlinefees_report()
    {
        $userdata = $this->customlib->getUserData();
		if (($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
			$class_section_array = $this->customlib->get_myClassSection();
			if (empty($class_section_array)) {
				access_denied();
			}
		}
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/onlinefees_report');
        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['group_by']   = $this->customlib->get_groupby();

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {
            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {
            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }

        $collection = array();
        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        $this->form_validation->set_rules('search_type', $this->lang->line('search_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $data['collectlist'] = array();
        } else {

            $data['collectlist'] = $this->studentfeemaster_model->getOnlineFeeCollectionReport($start_date, $end_date);
        }

        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/onlineFeesReport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function duefeesremark()
    {
        if (!$this->rbac->hasPrivilege('balance_fees_report_with_remark', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/duefeesremark');
        $data                = array();
        $data['title']       = 'student fees';
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == true) {
            $date               = date('Y-m-d');
            $class_id           = $this->input->post('class_id');
            $section_id         = $this->input->post('section_id');
            $data['class_id']   = $class_id;
            $data['section_id'] = $section_id;
            $date               = date('Y-m-d');
            $student_due_fee    = $this->studentfee_model->getDueStudentFeesByDateClassSection($class_id, $section_id, $date);
            $students = array();
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {

                    $amt_due = ($student_due_fee_value['is_system']) ? $student_due_fee_value['previous_balance_amount'] : $student_due_fee_value['amount'];

                    $a = json_decode($student_due_fee_value['amount_detail']);


                    if (!empty($a)) {
                        $amount          = 0;
                        $amount_discount = 0;
                        $amount_fine     = 0;

                        foreach ($a as $a_key => $a_value) {
                            $amount          = $amount + $a_value->amount;
                            $amount_discount = $amount_discount + $a_value->amount_discount;
                            $amount_fine     = $amount_fine + $a_value->amount_fine;
                        }
                        if ($amt_due <= ($amount + $amount_discount)) {
                            unset($student_due_fee[$student_due_fee_key]);
                        } else {

                            if (!array_key_exists($student_due_fee_value['student_session_id'], $students)) {
                                $students[$student_due_fee_value['student_session_id']] = $this->add_new_student($student_due_fee_value);
                            }

                            $students[$student_due_fee_value['student_session_id']]['fees'][] = array(
                                'is_system' => $student_due_fee_value['is_system'],
                                'amount'          => $amt_due,
                                'amount_deposite' => $amount,
                                'amount_discount' => $amount_discount,
                                'amount_fine'     => $amount_fine,
                                'fee_group'       => $student_due_fee_value['fee_group'],
                                'fee_type'        => $student_due_fee_value['fee_type'],
                                'fee_code'        => $student_due_fee_value['fee_code'],

                            );
                        }
                    } else {
                        $amount          = 0;
                        $amount_discount = 0;

                        if ($amt_due <= ($amount + $amount_discount)) {
                            unset($student_due_fee[$student_due_fee_key]);
                        } else {
                            if (!array_key_exists($student_due_fee_value['student_session_id'], $students)) {

                                $students[$student_due_fee_value['student_session_id']] = $this->add_new_student($student_due_fee_value);
                            }
                            $students[$student_due_fee_value['student_session_id']]['fees'][] = array(
                                'is_system' => $student_due_fee_value['is_system'],
                                'amount'          => $amt_due,
                                'amount_deposite' => 0,
                                'amount_discount' => 0,
                                'amount_fine'     => 0,
                                'fee_group'       => $student_due_fee_value['fee_group'],
                                'fee_type'        => $student_due_fee_value['fee_type'],
                                'fee_code'        => $student_due_fee_value['fee_code'],
                            );
                        }
                    }
                }
            }

            $data['student_remain_fees'] = $students;
        }
        $data['start_month'] = $this->sch_setting_detail->start_month;
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/duefeesremark', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add_new_student($student)
    {		 
        $new_student = array(
            'id'                 => $student['id'],
            'student_session_id' => $student['student_session_id'],
            'class'              => $student['class'],
            'section_id'         => $student['section_id'],
            'section'            => $student['section'],
            'admission_no'       => $student['admission_no'],
            'roll_no'            => $student['roll_no'],
            'admission_date'     => $student['admission_date'],
            'firstname'          => $student['firstname'],
            'middlename'         => $student['middlename'],
            'lastname'           => $student['lastname'],
            'image'              => $student['image'],
            'mobileno'           => $student['mobileno'],
            'email'              => $student['email'],
            'state'              => $student['state'],
            'city'               => $student['city'],
            'pincode'            => $student['pincode'],
            'religion'           => $student['religion'],
            'dob'                => $student['dob'],
            'current_address'    => $student['current_address'],
            'permanent_address'  => $student['permanent_address'],
            'category_id'        => $student['category_id'],
            'category'           => $student['category'],
            'adhar_no'           => $student['adhar_no'],
            'samagra_id'         => $student['samagra_id'],
            'bank_account_no'    => $student['bank_account_no'],
            'bank_name'          => $student['bank_name'],
            'ifsc_code'          => $student['ifsc_code'],
            'guardian_name'      => $student['guardian_name'],
            'guardian_relation'  => $student['guardian_relation'],
            'guardian_phone'     => $student['guardian_phone'],
            'guardian_address'   => $student['guardian_address'],
            'is_active'          => $student['is_active'],
            'father_name'        => $student['father_name'],
            'rte'                => $student['rte'],
            'gender'             => $student['gender'],

        );
        return $new_student;
    }

    public function printduefeesremark()
    {
        if (!$this->rbac->hasPrivilege('fees_statement', 'can_view')) {
            access_denied();
        }

        $date                = date('Y-m-d');
        $class_id            = $this->input->post('class_id');
        $section_id          = $this->input->post('section_id');
        $data['class_id']    = $class_id;
        $data['section_id']  = $section_id;
        $data['class']       = $this->class_model->get($class_id);
        $data['section']     = $this->section_model->get($section_id);
        $date                = date('Y-m-d');
        $data['sch_setting'] = $this->sch_setting_detail;
        $student_due_fee     = $this->studentfee_model->getDueStudentFeesByDateClassSection($class_id, $section_id, $date);

        $students = array();

        if (!empty($student_due_fee)) {
            foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
                
                $amt_due = ($student_due_fee_value['is_system']) ? $student_due_fee_value['previous_balance_amount'] : $student_due_fee_value['amount'];

                $a = json_decode($student_due_fee_value['amount_detail']);
                if (!empty($a)) {
                    $amount          = 0;
                    $amount_discount = 0;
                    $amount_fine     = 0;

                    foreach ($a as $a_key => $a_value) {
                        $amount          = $amount + $a_value->amount;
                        $amount_discount = $amount_discount + $a_value->amount_discount;
                        $amount_fine     = $amount_fine + $a_value->amount_fine;
                    }
                    if ($amt_due <= ($amount + $amount_discount)) {
                        unset($student_due_fee[$student_due_fee_key]);
                    } else {

                        if (!array_key_exists($student_due_fee_value['student_session_id'], $students)) {
                            $students[$student_due_fee_value['student_session_id']] = $this->add_new_student($student_due_fee_value);
                        }

                        $students[$student_due_fee_value['student_session_id']]['fees'][] = array(
                            'is_system' => $student_due_fee_value['is_system'],
                            'amount'          => $amt_due,
                            'amount_deposite' => $amount,
                            'amount_discount' => $amount_discount,
                            'amount_fine'     => $amount_fine,
                            'fee_group'       => $student_due_fee_value['fee_group'],
                            'fee_type'        => $student_due_fee_value['fee_type'],
                            'fee_code'        => $student_due_fee_value['fee_code'],
                        );
                    }
                } else {
                    $amount          = 0;
                    $amount_discount = 0;

                    if ($amt_due <= ($amount + $amount_discount)) {
                        unset($student_due_fee[$student_due_fee_key]);
                    } else {
                        if (!array_key_exists($student_due_fee_value['student_session_id'], $students)) {
                            $students[$student_due_fee_value['student_session_id']] = $this->add_new_student($student_due_fee_value);
                        }
                        $students[$student_due_fee_value['student_session_id']]['fees'][] = array(
                            'is_system' => $student_due_fee_value['is_system'],
                            'amount'          => $amt_due,
                            'amount_deposite' => 0,
                            'amount_discount' => 0,
                            'amount_fine'     => 0,
                            'fee_group'       => $student_due_fee_value['fee_group'],
                            'fee_type'        => $student_due_fee_value['fee_type'],
                            'fee_code'        => $student_due_fee_value['fee_code'],
                        );
                    }
                }
            }
        }

        $data['student_remain_fees'] = $students;
        $page = $this->load->view('financereports/_printduefeesremark', $data, true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }

    public function income()
    {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/income');
        $data['searchlist'] = $this->customlib->get_searchtype();
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/income', $data);
        $this->load->view('layout/footer', $data);
    }

    public function searchreportvalidation()
    {
        $this->form_validation->set_rules('search_type', $this->lang->line('search_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $error = array();

            $error['search_type'] = form_error('search_type');

            $array = array('status' => 0, 'error' => $error);
            echo json_encode($array);
        } else {
            $search_type = $this->input->post('search_type');
            $date_from   = "";
            $date_to     = "";
            if ($search_type == 'period') {

                $date_from = $this->input->post('date_from');
                $date_to   = $this->input->post('date_to');
            }

            $params = array('search_type' => $search_type, 'date_from' => $date_from, 'date_to' => $date_to);
            $array  = array('status' => 1, 'error' => '', 'params' => $params);
            echo json_encode($array);
        }
    }

    public function getincomelistbydt()
    {
        $search_type = $this->input->post('search_type');
        $date_from   = $this->input->post('date_from');
        $date_to     = $this->input->post('date_to');

        if ($search_type == "") {
            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        } else {
            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        }

        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));

        $data['label'] = date($this->customlib->getSchoolDateFormat(), strtotime($start_date)) . " " . $this->lang->line('to') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($end_date));

        $incomeList = $this->income_model->search("", $start_date, $end_date);

        $incomeList      = json_decode($incomeList);
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        $dt_data         = array();
        $grand_total     = 0;
        if (!empty($incomeList->data)) {
            foreach ($incomeList->data as $key => $value) {
                $grand_total += $value->amount;

                $row   = array();
                $row[] = $value->name;
                $row[] = $value->invoice_no;
                $row[] = $value->income_category;
                $row[] = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value->date));
                $row[] = $currency_symbol . amountFormat($value->amount);
                $dt_data[] = $row;
            }
            $footer_row   = array();
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "<b>" . $this->lang->line('grand_total') . "</b>";
            $footer_row[] = "<b>".$currency_symbol . amountFormat($grand_total)."</b>";
            $dt_data[]    = $footer_row;
        }

        $json_data = array(
            "draw"            => intval($incomeList->draw),
            "recordsTotal"    => intval($incomeList->recordsTotal),
            "recordsFiltered" => intval($incomeList->recordsFiltered),
            "data"            => $dt_data,
        );
        echo json_encode($json_data);
    }

    public function expense()
    {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/expense');
        $data['searchlist']  = $this->customlib->get_searchtype();
        $data['search_type'] = 'this_year';
        $data['date_type']   = $this->customlib->date_type();
        $data['date_typeid'] = '';

        $this->form_validation->set_rules('search_type', $this->lang->line('search_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        } else {
            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        }

        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));

        $data['label'] = date($this->customlib->getSchoolDateFormat(), strtotime($start_date)) . " " . $this->lang->line('to') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($end_date));
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/expense', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getexpenselistbydt()
    {
        $search_type = $this->input->post('search_type');
        $date_from   = $this->input->post('date_from');
        $date_to     = $this->input->post('date_to');

        if ($search_type == "") {
            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        } else {
            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        }

        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));

        $data['label'] = date($this->customlib->getSchoolDateFormat(), strtotime($start_date)) . " " . $this->lang->line('to') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($end_date));
        $expenseList   = $this->expense_model->search('', $start_date, $end_date);

        $m               = json_decode($expenseList);
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        $dt_data         = array();
        $grand_total     = 0;
        if (!empty($m->data)) {
            foreach ($m->data as $key => $value) {
                $grand_total += $value->amount;

                $row       = array();
                $row[]     = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value->date));
                $row[]     = $value->exp_category;
                $row[]     = $value->name;
                $row[]     = $value->invoice_no;
                $row[]     = $currency_symbol . amountFormat($value->amount);
                $dt_data[] = $row;
            }
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "<b>" . $this->lang->line('grand_total') . "</b>";
            $footer_row[] = "<b>" . $currency_symbol . amountFormat($grand_total) . "</b>";
            $dt_data[]    = $footer_row;
        }

        $json_data = array(
            "draw"            => intval($m->draw),
            "recordsTotal"    => intval($m->recordsTotal),
            "recordsFiltered" => intval($m->recordsFiltered),
            "data"            => $dt_data,
        );
        echo json_encode($json_data);
    }

    public function payroll()
    {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/payroll');
        $data['searchlist']  = $this->customlib->get_searchtype();
        $data['search_type'] = 'this_year';
        $data['date_type']   = $this->customlib->date_type();
        $data['date_typeid'] = '';

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }

        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));

        $data['label']        = date($this->customlib->getSchoolDateFormat(), strtotime($start_date)) . " " . $this->lang->line('to') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($end_date));
        $data['payment_mode'] = $this->payment_mode;

        $result              = $this->payroll_model->getbetweenpayrollReport($start_date, $end_date);
        $data['payrollList'] = $result;
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/payroll', $data);
        $this->load->view('layout/footer', $data);
    }

    public function incomegroup()
    {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/incomegroup');
        $data['searchlist']  = $this->customlib->get_searchtype();
        $data['search_type'] = 'this_year';
        $data['date_type']   = $this->customlib->date_type();
        $data['date_typeid'] = '';
        $data['headlist']    = $this->incomehead_model->get();
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/incomegroup', $data);
        $this->load->view('layout/footer', $data);
    }

    public function dtincomegroupreport()
    {
        $search_type = $this->input->post('search_type');
        $date_from   = $this->input->post('date_from');
        $date_to     = $this->input->post('date_to');
        $head        = $this->input->post('head');

        if (isset($search_type) && $search_type != '') {

            $dates               = $this->customlib->get_betweendate($search_type);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }
        $data['head_id'] = $head_id = "";
        if (isset($_POST['head']) && $_POST['head'] != '') {
            $data['head_id'] = $head_id = $_POST['head'];
        }

        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));

        $data['label']   = date($this->customlib->getSchoolDateFormat(), strtotime($start_date)) . " " . $this->lang->line('to') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($end_date));
        $incomeList      = $this->income_model->searchincomegroup($start_date, $end_date, $head_id);
        $m               = json_decode($incomeList);
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        $dt_data         = array();
        $grand_total     = 0;

        if (!empty($m->data)) {
            $grd_total  = 0;
            $inchead_id = 0;
            $count      = 0;
            foreach ($m->data as $key => $value) {
                $income_head[$value->head_id][] = $value;
            }

            foreach ($m->data as $key => $value) {
                $inc_head_id  = $value->head_id;
                $total_amount = "<b>" . $value->amount . "</b>";
                $grd_total += $value->amount;
                $row = array();
                if ($inchead_id == $inc_head_id) {
                    $row[] = "";
                    $count++;
                } else {
                    $row[] = $value->income_category;
                    $count = 0;
                }
                $row[]      = $value->id;
                $row[]      = $value->name;
                $row[]      = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value->date));
                $row[]      = $value->invoice_no;
                $row[]      = amountFormat($value->amount);
                $dt_data[]  = $row;
                $inchead_id = $value->head_id;
                $sub_total  = 0;
                if ($count == (count($income_head[$value->head_id]) - 1)) {
                    foreach ($income_head[$value->head_id] as $inc_headkey => $inc_headvalue) {
                        $sub_total += $inc_headvalue->amount;
                    }
                    $amount_row   = array();
                    $amount_row[] = "";
                    $amount_row[] = "";
                    $amount_row[] = "";
                    $amount_row[] = "";
                    $amount_row[] = "<b>" . $this->lang->line('sub_total') . "</b>";
                    $amount_row[] = "<b>" . $currency_symbol . amountFormat($sub_total) . "</b>";
                    $dt_data[]    = $amount_row;
                }
            }

            $grand_total  = "<b>" . $currency_symbol . amountFormat($grd_total) . "</b>";
            $footer_row   = array();
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "<b>" . $this->lang->line('total') . "</b>";
            $footer_row[] = $grand_total;
            $dt_data[]    = $footer_row;
        }

        $json_data = array(
            "draw"            => intval($m->draw),
            "recordsTotal"    => intval($m->recordsTotal),
            "recordsFiltered" => intval($m->recordsFiltered),
            "data"            => $dt_data,
        );
        echo json_encode($json_data);
    }

    public function getgroupreportparam()
    {
        $search_type = $this->input->post('search_type');
        $head        = $this->input->post('head');
        $date_from = "";
        $date_to   = "";
        if ($search_type == 'period') {

            $date_from = $this->input->post('date_from');
            $date_to   = $this->input->post('date_to');
        }

        $params = array('search_type' => $search_type, 'head' => $head, 'date_from' => $date_from, 'date_to' => $date_to);
        $array  = array('status' => 1, 'error' => '', 'params' => $params);
        echo json_encode($array);
    }

    public function expensegroup()
    {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/expensegroup');
        $data['searchlist']  = $this->customlib->get_searchtype();
        $data['search_type'] = 'this_year';
        $data['date_type']   = $this->customlib->date_type();
        $data['date_typeid'] = '';
        $data['headlist']    = $this->expensehead_model->get();
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/expensegroup', $data);
        $this->load->view('layout/footer', $data);
    }

    public function dtexpensegroupreport()
    {
        $search_type = $this->input->post('search_type');
        $date_from   = $this->input->post('date_from');
        $date_to     = $this->input->post('date_to');
        $head        = $this->input->post('head');

        $data['date_type']   = $this->customlib->date_type();
        $data['date_typeid'] = '';

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }

        $data['head_id'] = $head_id = "";
        if (isset($_POST['head']) && $_POST['head'] != '') {
            $data['head_id'] = $head_id = $_POST['head'];
        }

        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));

        $data['label'] = date($this->customlib->getSchoolDateFormat(), strtotime($start_date)) . " " . $this->lang->line('to') . " " . date($this->customlib->getSchoolDateFormat(), strtotime($end_date));
        $result        = $this->expensehead_model->searchexpensegroup($start_date, $end_date, $head_id);

        $m               = json_decode($result);
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        $dt_data         = array();
        $grand_total     = 0;
        if (!empty($m->data)) {
            foreach ($m->data as $key => $value) {
                $expense_head[$value->exp_head_id][] = $value;
            }

            $grd_total  = 0;
            $exphead_id = 0;
            $count      = 0;
            foreach ($m->data as $key => $value) {

                $exp_head_id  = $value->exp_head_id;
                $total_amount = "<b>" . $value->total_amount . "</b>";
                $grd_total += $value->total_amount;
                $row = array();

                if ($exphead_id == $exp_head_id) {
                    $row[] = "";
                    $count++;
                } else {
                    $row[] = $value->exp_category;
                    $count = 0;
                }

                $row[]      = $value->id;
                $row[]      = $value->name;
                $row[]      = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value->date));
                $row[]      = $value->invoice_no;
                $row[]      = amountFormat($value->amount);
                $dt_data[]  = $row;
                $exphead_id = $value->exp_head_id;
                $sub_total  = 0;
                if ($count == (count($expense_head[$value->exp_head_id]) - 1)) {
                    foreach ($expense_head[$value->exp_head_id] as $exp_headkey => $exp_headvalue) {
                        $sub_total += $exp_headvalue->amount;
                    }
                    $amount_row   = array();
                    $amount_row[] = "";
                    $amount_row[] = "";
                    $amount_row[] = "";
                    $amount_row[] = "";
                    $amount_row[] = "<b>" . $this->lang->line('sub_total') . "</b>";
                    $amount_row[] = "<b>" . $currency_symbol . amountFormat($sub_total) . "</b>";
                    $dt_data[]    = $amount_row;
                }
            }

            $grand_total  = "<b>" . $currency_symbol . amountFormat($grd_total) . "</b>";
            $footer_row   = array();
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "";
            $footer_row[] = "<b>" . $this->lang->line('total') . "</b>";
            $footer_row[] = $grand_total;
            $dt_data[]    = $footer_row;
        }

        $json_data = array(
            "draw"            => intval($m->draw),
            "recordsTotal"    => intval($m->recordsTotal),
            "recordsFiltered" => intval($m->recordsFiltered),
            "data"            => $dt_data,
        );
        echo json_encode($json_data);
    }

    public function transport()
    {
        $this->load->model('Transport_model');
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/transport');

        if ($this->input->is_ajax_request() && $this->input->post('vehicle_id')) {
            $vehicle_id    = $this->input->post('vehicle_id');
            $routes_data   = $this->Transport_model->getRoutesByVehicle($vehicle_id);
            $pickup_Point  = $this->Transport_model->getPickuppntByVehicle($vehicle_id);
            $routes        = json_decode($routes_data, true);
            $pickup_points = json_decode($pickup_Point, true);
            $data['routes']        = $routes['data'];
            $data['pickup_points'] = $routes['data'];
        }

        $vehiclesData     = $this->Transport_model->getVehicles();
        $decoded_data     = json_decode($vehiclesData, true);
        $data['vehicles'] = $decoded_data['data'];

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/transport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getvehicleduefee()
    {
        $this->load->model('Transport_model');
        $vehiclesData     = $this->Transport_model->getVehicles();
        $decoded_data     = json_decode($vehiclesData, true);
        $data['vehicles'] = $decoded_data['data'];
        $routes           = array();
        $pickup_points    = array();

        if ($this->input->is_ajax_request() && $this->input->post('vehicle_id')) {
            $vehicle_id            = $this->input->post('vehicle_id');
            $routes_data           = $this->Transport_model->getRoutesByVehicle($vehicle_id);
            $routes                = json_decode($routes_data, true);
            $data['routes']        = $routes['data'];
            $pickup_Point          = $this->Transport_model->getPickuppntByVehicle($vehicle_id);
            $pickup_points         = json_decode($pickup_Point, true);
            $data['pickup_points'] = $routes['data'];
        }

        $vehicle_id   = $this->input->post('vehicle_no');
        $route_list   = $this->input->post('route_list');
        $pickup_point = $this->input->post('pickup_point');

        $vehicleList     = $this->Transport_model->getVehicleDetails($vehicle_id, $route_list, $pickup_point);
        $m               = json_decode($vehicleList);
        $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
        $dt_data         = array();
        $acfee           = 0;
        $paidfee         = 0;
        $tacfee          = 0;
        $tpaidfee        = 0;
        $bfee            = 0;
        $tbfee           = 0;

        if (!empty($m->data)) {
            foreach ($m->data as $key => $value) {
                $acfee    += $value->transport_fees;
                $paidfee  += $value->transport_amount_detail;
                $tacfee   += $value->tuition_assigned_amount;
                $tpaidfee += $value->tuition_paid_amount;
                $bfee     += ($value->transport_fees - $value->transport_amount_detail);
                $tbfee    += ($value->tuition_assigned_amount - $value->tuition_paid_amount);

                $row       = array();
                $row[]     = $value->vehicle_no;
                $row[]     = $value->route_title;
                $row[]     = $value->name;
                $row[]     = $value->id_feemaster;
                $row[]     = $value->father_name;
                $row[]     = $value->father_phone;
                $row[]     = $value->id_name;
                $row[]     = $value->transport_fees;
                $row[]     = $value->transport_amount_detail;
                $row[]     = $currency_symbol . amountFormat($value->transport_fees - $value->transport_amount_detail);
                $row[]     = $value->tuition_assigned_amount;
                $row[]     = $value->tuition_paid_amount;
                $row[]     = $currency_symbol . amountFormat($value->tuition_assigned_amount - $value->tuition_paid_amount);
                $row[]     = $currency_symbol . amountFormat($value->tuition_assigned_amount + $value->transport_fees);
                $dt_data[] = $row;
            }
            $footer_row   = array("", "", "", "", "", "", "", "", "<b>Balance</b>", "<b>" . $currency_symbol . amountFormat($bfee + $tbfee) . "</b>", "", "", "<b>Total</b>", "<b>" . $currency_symbol . amountFormat($acfee + $tacfee) . "</b>");
            $dt_data[]    = $footer_row;
        }

        $json_data = array(
            "draw"            => intval($m->draw),
            "recordsTotal"    => intval($m->recordsTotal),
            "recordsFiltered" => intval($m->recordsFiltered),
            "data"            => $dt_data,
            "vehicles"        => $data['vehicles'],
            "routes"          => $routes,
            "pickup_points"   => $pickup_points,
            "route_list"      => $route_list,
        );
        echo json_encode($json_data);
    }

    public function searchtransportvalidation()
    {
        $vehicle_no   = $this->input->post('vehicle_no');
        $route_list   = $this->input->post('route_list');
        $pickup_point = $this->input->post('pickup_point');

        $params = array(
            'vehicle_no'   => $vehicle_no,
            'route_list'   => $route_list,
            'pickup_point' => $pickup_point,
        );

        echo json_encode(array('status' => 1, 'error' => '', 'params' => $params));
    }

    public function consolidated_report()
    {
        $this->load->model('Consolidated_model');
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/consolidated_report');
        $data['searchlist']  = $this->customlib->get_searchtype();
        $data['search_type'] = 'this_year';
        $data['date_type']   = $this->customlib->date_type();
        $data['date_typeid'] = '';
        $data['headlist']    = $this->Consolidated_model->get();
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/consolidated_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function consolidatedreportlistbydt()
    {
        $this->load->model('Consolidated_model');
        $search_type = $this->input->post('search_type');
        $draw        = intval($this->input->post('draw') ?? 1);

        if (empty($search_type)) {
            $search_type = 'this_year';
        }

        $dates      = $this->customlib->get_betweendate($search_type);
        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        $currency   = $this->customlib->getSchoolCurrencyFormat();

        $feeGroupData     = $this->Consolidated_model->getFeeGroupAmountSummary($start_date, $end_date);
        $dueFeeData       = $this->Consolidated_model->getAllClassesDueFeeSummary();
        $transportFeeData = $this->Consolidated_model->getAllClassesTransportFeeSummary($start_date, $end_date);
        $data             = [];

        $school_fee      = 0.0;
        $school_discount = 0.0;
        $school_received = 0.0;

        foreach ($feeGroupData as $row) {
            $school_fee      += (float) $row['fee_amount'];
            $school_discount += (float) $row['discount_amount'];
            $school_received += (float) $row['received_amount'];
        }

        $school_final       = $school_fee - $school_discount;
        $school_outstanding = $school_final - $school_received;

        $due_fee         = (float) $dueFeeData['fee_amount'];
        $due_discount    = (float) $dueFeeData['discount_amount'];
        $due_final       = $due_fee - $due_discount;
        $due_received    = (float) $dueFeeData['received_amount'];
        $due_outstanding = $due_final - $due_received;

        $transport_fee         = (float) $transportFeeData['fee_amount'];
        $transport_discount    = (float) $transportFeeData['discount_amount'];
        $transport_final       = $transport_fee - $transport_discount;
        $transport_received    = (float) $transportFeeData['received_amount'];
        $transport_outstanding = $transport_final - $transport_received;

        $sections = [
            ['label' => '1. Total Fee',          'school' => $school_fee,         'due' => $due_fee,         'transport' => $transport_fee],
            ['label' => '2. Discount',           'school' => $school_discount,    'due' => $due_discount,    'transport' => $transport_discount],
            ['label' => '3. Final Amount',       'school' => $school_final,       'due' => $due_final,       'transport' => $transport_final],
            ['label' => '4. Received Amount',    'school' => $school_received,    'due' => $due_received,    'transport' => $transport_received],
            ['label' => '5. OutStanding Amount', 'school' => $school_outstanding, 'due' => $due_outstanding, 'transport' => $transport_outstanding],
        ];

        foreach ($sections as $section) {
            $total  = $section['school'] + $section['due'] + $section['transport'];
            $data[] = [$section['label'], 'School Fee', $currency . amountFormat($section['school'])];
            $data[] = ['', 'Due Fee', $currency . amountFormat($section['due'])];
            $data[] = ['', 'Transport Fee', $currency . amountFormat($section['transport'])];
            $data[] = ['', '<b>Total</b>', '<b>' . $currency . amountFormat($total) . '</b>'];
        }

        echo json_encode([
            'draw'            => $draw,
            'recordsTotal'    => count($data),
            'recordsFiltered' => count($data),
            'data'            => $data
        ]);
    }

    public function incomeexpenseledger()
    {
        $from_sidebar = ($this->input->get('from') === 'sidebar');
        $this->session->set_userdata('top_menu', $from_sidebar ? 'income_expense_ledger' : 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/incomeexpenseledger');
        $this->load->model('Ledgerhead_model');
        $data['hide_finance_menu'] = $from_sidebar;
        $data['searchlist']        = $this->customlib->get_searchtype();
        $data['date_type']         = $this->customlib->date_type();
        $data['ledgerheadlist']    = $this->Ledgerhead_model->get();
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/incomeexpenseledger', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getincomeexpenseledger()
    {
        $this->load->model('Consolidated_model');
        $search_type    = $this->input->post('search_type');
        $entry_type     = $this->input->post('entry_type') ?: 'all';
        $ledger_head_id = $this->input->post('ledger_head_id');
        $draw           = intval($this->input->post('draw') ?? 1);

        if (empty($search_type)) {
            $search_type = 'this_month';
        }

        if ($search_type === 'period') {
            $date_from  = $this->input->post('date_from');
            $date_to    = $this->input->post('date_to');
            $start_date = !empty($date_from) ? date('Y-m-d', $this->customlib->datetostrtotime($date_from)) : date('Y-m-01');
            $end_date   = !empty($date_to) ? date('Y-m-d', $this->customlib->datetostrtotime($date_to)) : date('Y-m-d');
        } else {
            $dates      = $this->customlib->get_betweendate($search_type);
            $start_date = date('Y-m-d', strtotime($dates['from_date']));
            $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        }

        $currency        = $this->customlib->getSchoolCurrencyFormat();
        $opening_balance = ($entry_type === 'all') ? $this->Consolidated_model->getIncomeExpenseOpeningBalance($start_date, $ledger_head_id, true) : 0.0;
        $rows            = $this->Consolidated_model->getIncomeExpenseLedger($start_date, $end_date, $entry_type, $ledger_head_id, true);

        $data          = array();
        $running       = $opening_balance;
        $total_credit  = 0.0;
        $total_debit   = 0.0;

        if ($entry_type === 'all') {
            $data[] = array(
                date($this->customlib->getSchoolDateFormat(), strtotime($start_date)),
                '<b>Opening Balance</b>',
                '',
                '',
                '',
                '',
                '',
                '<b>' . $currency . amountFormat($opening_balance) . '</b>',
            );
        }

        foreach ($rows as $r) {
            $credit = (float) $r['credit'];
            $debit  = (float) $r['debit'];
            $total_credit += $credit;
            $total_debit  += $debit;
            $running      += ($credit - $debit);

            $data[] = array(
                date($this->customlib->getSchoolDateFormat(), strtotime($r['date'])),
                htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($r['head_name'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($r['sub_head_name'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($r['invoice_no'], ENT_QUOTES, 'UTF-8'),
                $credit > 0 ? '<span class="text-success">' . $currency . amountFormat($credit) . '</span>' : '-',
                $debit > 0 ? '<span class="text-danger">' . $currency . amountFormat($debit) . '</span>' : '-',
                '<b>' . $currency . amountFormat($running) . '</b>',
            );
        }

        $data[] = array(
            '',
            '<b>Closing / Total</b>',
            '',
            '',
            '',
            '<b>' . $currency . amountFormat($total_credit) . '</b>',
            '<b>' . $currency . amountFormat($total_debit) . '</b>',
            '<b>' . $currency . amountFormat($running) . '</b>',
        );

        echo json_encode(array(
            'draw'            => $draw,
            'recordsTotal'    => count($data),
            'recordsFiltered' => count($data),
            'data'            => $data,
            'summary'         => array(
                'opening' => $currency . amountFormat($opening_balance),
                'credit'  => $currency . amountFormat($total_credit),
                'debit'   => $currency . amountFormat($total_debit),
                'closing' => $currency . amountFormat($running),
            ),
        ));
    }

    public function validateCanUploadFile($str, $params_string)
    {
        $this->load->library('SaasValidation');
        $params_array = array_map('trim', explode(',', $params_string));
        return $this->saasvalidation->validateCanUploadFile($str, $params_array);
    }

    public function handle_ledger_upload()
    {
        $result = $this->filetype_model->get();
        if (isset($_FILES["documents"]) && !empty($_FILES['documents']['name'])) {
            $file_type         = $_FILES["documents"]['type'];
            $file_size         = $_FILES["documents"]["size"];
            $file_name         = $_FILES["documents"]["name"];
            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
            $ext               = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (filesize($_FILES['documents']['tmp_name'])) {
                if (!in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_ledger_upload', 'File Type Not Allowed');
                    return false;
                }
                if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                    $this->form_validation->set_message('handle_ledger_upload', 'Extension Not Allowed');
                    return false;
                }
                if ($file_size > $result->file_size) {
                    $this->form_validation->set_message('handle_ledger_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->file_size / 1048576, 2) . " MB");
                    return false;
                }
            } else {
                $this->form_validation->set_message('handle_ledger_upload', "File Type / Extension Error Uploading Image");
                return false;
            }
            return true;
        }
        return true;
    }

    private function _save_ledger_entry($tx_type, $edit_id = null)
    {
        $this->form_validation->set_rules('ledger_head_id', 'Ledger Head', 'trim|required|xss_clean');
        $this->form_validation->set_rules('ledger_sub_head_id', 'Sub Head', 'trim|integer|xss_clean');
        if ($tx_type === 'income') {
            $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'trim|required|xss_clean');
        } else {
            $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'trim|required|numeric|xss_clean');
        }
        $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('date', $this->lang->line('date'), 'trim|required|xss_clean');
        $storage_array = "documents";
        $this->form_validation->set_rules('validate_storage', $this->lang->line('storage'), "callback_validateCanUploadFile[$storage_array]");
        $this->form_validation->set_rules('documents', $this->lang->line('documents'), 'callback_handle_ledger_upload');

        if ($this->form_validation->run() == true) {
            try {
                $upload_dir                  = ($tx_type === 'income') ? './uploads/school_income/' : './uploads/school_expense/';
                $total_documents_failed_size = 0;
                $storage_files               = ['documents'];
                $this->saasvalidation->updateStorageLimit('storage', $storage_files);
                $img_name = $this->media_storage->fileupload("documents", $upload_dir);

                if (IsNullOrEmptyString($img_name)) {
                    $total_documents_failed_size += $this->media_storage->getTmpFileSize('documents');
                }
                if ($total_documents_failed_size > 0) {
                    $this->saasvalidation->deleteResouceQuota('storage', $total_documents_failed_size);
                }

                $sub_head_id = $this->input->post('ledger_sub_head_id');
                $common_data = array(
                    'name'               => $this->input->post('name'),
                    'date'               => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
                    'amount'             => convertCurrencyFormatToBaseAmount($this->input->post('amount')),
                    'invoice_no'         => $this->input->post('invoice_no'),
                    'note'               => $this->input->post('description'),
                    'ledger_head_id'     => $this->input->post('ledger_head_id'),
                    'ledger_sub_head_id' => !empty($sub_head_id) ? (int) $sub_head_id : null,
                );

                if ($edit_id !== null) {
                    $common_data['id'] = (int) $edit_id;
                    if (!IsNullOrEmptyString($img_name)) {
                        $common_data['documents'] = $img_name;
                    }
                    $flash_msg = $this->lang->line('update_message');
                } else {
                    $common_data['documents'] = $img_name;
                    $flash_msg                = $this->lang->line('success_message');
                }

                if ($tx_type === 'income') {
                    $this->income_model->add($common_data);
                } else {
                    $this->expense_model->add($common_data);
                }

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $flash_msg . '</div>');
                redirect('financereports/addledger');
            } catch (Exception $e) {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">' . $e->getMessage() . '</div>');
            }
        }
    }

    public function addledger()
    {
        $can_add_income  = $this->rbac->hasPrivilege('income', 'can_add');
        $can_add_expense = $this->rbac->hasPrivilege('expense', 'can_add');
        if (!$can_add_income && !$can_add_expense) {
            access_denied();
        }

        $this->load->helper('form');
        $this->load->library('media_storage');
        $this->config->load('app-config');
        $this->load->library('SaasValidation');
        $this->load->model('Consolidated_model');
        $this->load->model('Ledgerhead_model');
        $this->load->model('Ledgersubhead_model');

        $this->session->set_userdata('top_menu', 'income_expense_ledger');
        $this->session->set_userdata('sub_menu', 'financereports/addledger');

        $tx_type = $this->input->post('transaction_type');
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('transaction_type', 'Transaction Type', 'trim|required|in_list[income,expense]|xss_clean');
            if ($tx_type === 'income' && !$can_add_income) {
                access_denied();
            }
            if ($tx_type === 'expense' && !$can_add_expense) {
                access_denied();
            }
            if (in_array($tx_type, array('income', 'expense'), true)) {
                $this->_save_ledger_entry($tx_type);
            }
        }

        $selected_head_id          = $this->input->post('ledger_head_id');
        $data['ledgerheadlist']    = $this->Ledgerhead_model->get(null, true);
        $data['ledgersubheadlist'] = !empty($selected_head_id) ? $this->Ledgersubhead_model->getByHead($selected_head_id, true) : array();
        $data['can_add_income']    = $can_add_income;
        $data['can_add_expense'] = $can_add_expense;
        $data['recent_ledger']   = array_reverse($this->Consolidated_model->getIncomeExpenseLedger(date('Y-m-01'), date('Y-m-d'), 'all'));

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/addledger', $data);
        $this->load->view('layout/footer', $data);
    }

    public function editledger($type, $id)
    {
        if (!in_array($type, array('income', 'expense'), true)) {
            redirect('financereports/addledger');
        }
        $can_edit = $this->rbac->hasPrivilege($type, 'can_edit');
        if (!$can_edit) {
            access_denied();
        }

        $this->load->helper('form');
        $this->load->library('media_storage');
        $this->config->load('app-config');
        $this->load->library('SaasValidation');
        $this->load->model('Consolidated_model');
        $this->load->model('Ledgerhead_model');
        $this->load->model('Ledgersubhead_model');

        $this->session->set_userdata('top_menu', 'income_expense_ledger');
        $this->session->set_userdata('sub_menu', 'financereports/addledger');

        $table = ($type === 'income') ? 'income' : 'expenses';
        $entry = $this->db->get_where($table, array('id' => (int) $id, 'is_deleted' => 'no'))->row_array();
        if (empty($entry)) {
            redirect('financereports/addledger');
        }
        $entry['entry_type'] = $type;

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->_save_ledger_entry($type, $id);
        }

        $selected_head_id          = $this->input->post('ledger_head_id') ?: ($entry['ledger_head_id'] ?? '');
        $data['edit_ledger']       = $entry;
        $data['ledgerheadlist']    = $this->Ledgerhead_model->get(null, true);
        $data['ledgersubheadlist'] = !empty($selected_head_id) ? $this->Ledgersubhead_model->getByHead($selected_head_id, true) : array();
        $data['can_add_income']  = $this->rbac->hasPrivilege('income', 'can_add');
        $data['can_add_expense'] = $this->rbac->hasPrivilege('expense', 'can_add');
        $data['recent_ledger']   = array_reverse($this->Consolidated_model->getIncomeExpenseLedger(date('Y-m-01'), date('Y-m-d'), 'all'));

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/addledger', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteledger($type, $id)
    {
        if (!in_array($type, array('income', 'expense'), true)) {
            redirect('financereports/addledger');
        }
        if (!$this->rbac->hasPrivilege($type, 'can_delete')) {
            access_denied();
        }

        if ($type === 'income') {
            $this->income_model->remove((int) $id);
        } else {
            $this->expense_model->remove((int) $id);
        }

        $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('delete_message') . '</div>');
        redirect('financereports/addledger');
    }

    public function onlineadmission()
    {
        if (!$this->rbac->hasPrivilege('online_admission', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/onlineadmission');
        $data['searchlist'] = $this->customlib->get_searchtype();
        $data['group_by']   = $this->customlib->get_groupby();

        if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }

        $collection = array();
        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        $this->form_validation->set_rules('search_type', $this->lang->line('search_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $data['collectlist'] = array();
        } else {

            $data['collectlist'] = $this->onlinestudent_model->getOnlineAdmissionFeeCollectionReport($start_date, $end_date);
        }
        $data['sch_setting'] = $this->sch_setting_detail;
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/onlineadmission', $data);
        $this->load->view('layout/footer', $data);
    }
	
	public function incomeexpensebalancereport()
    {	
		$this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/incomeexpensebalancereport');
		$data['searchlist']  = $this->customlib->get_searchtype();
		
		if (isset($_POST['search_type']) && $_POST['search_type'] != '') {

            $dates               = $this->customlib->get_betweendate($_POST['search_type']);
            $data['search_type'] = $_POST['search_type'];
        } else {

            $dates               = $this->customlib->get_betweendate('this_year');
            $data['search_type'] = '';
        }

        $collection = array();
        $start_date = date('Y-m-d', strtotime($dates['from_date']));
        $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        $this->form_validation->set_rules('search_type', $this->lang->line('search_type'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $data['incomeexpensebalancereport'] = '';
        } else {
            try {
                $data['incomeexpensebalancereport'] = $this->income_model->incomeexpensebalancereport($start_date, $end_date);
            } catch (\Throwable $e) {
                die($e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')');
            }
        }	
		
        $this->load->view('layout/header', $data);
        $this->load->view('financereports/incomeexpensebalancereport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function ledgerhead()
    {
        $can_add_income  = $this->rbac->hasPrivilege('income', 'can_add');
        $can_add_expense = $this->rbac->hasPrivilege('expense', 'can_add');
        if (!$can_add_income && !$can_add_expense) {
            access_denied();
        }

        $this->load->model('Ledgerhead_model');
        $this->session->set_userdata('top_menu', 'income_expense_ledger');
        $this->session->set_userdata('sub_menu', 'financereports/ledgerhead');

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('head_name', 'Head Name', 'trim|required|xss_clean');
            $this->form_validation->set_rules('is_active', 'Status', 'trim|required|in_list[yes,no]|xss_clean');

            if ($this->form_validation->run() == true) {
                $data = array(
                    'head_name'   => $this->input->post('head_name'),
                    'description' => $this->input->post('description'),
                    'is_active'   => $this->input->post('is_active'),
                );
                $this->Ledgerhead_model->add($data);
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                redirect('financereports/ledgerhead');
            }
        }

        $data['ledgerheadlist'] = $this->Ledgerhead_model->get();
        $data['title']          = 'Add Ledger Head';

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/ledgerhead', $data);
        $this->load->view('layout/footer', $data);
    }

    public function editledgerhead($id)
    {
        $can_add_income  = $this->rbac->hasPrivilege('income', 'can_add');
        $can_add_expense = $this->rbac->hasPrivilege('expense', 'can_add');
        if (!$can_add_income && !$can_add_expense) {
            access_denied();
        }

        $this->load->model('Ledgerhead_model');
        $this->session->set_userdata('top_menu', 'income_expense_ledger');
        $this->session->set_userdata('sub_menu', 'financereports/ledgerhead');

        $data['id']         = $id;
        $data['ledgerhead'] = $this->Ledgerhead_model->get($id);
        if (empty($data['ledgerhead'])) {
            redirect('financereports/ledgerhead');
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('head_name', 'Head Name', 'trim|required|xss_clean');
            $this->form_validation->set_rules('is_active', 'Status', 'trim|required|in_list[yes,no]|xss_clean');

            if ($this->form_validation->run() == true) {
                $update_data = array(
                    'id'          => $id,
                    'head_name'   => $this->input->post('head_name'),
                    'description' => $this->input->post('description'),
                    'is_active'   => $this->input->post('is_active'),
                );
                $this->Ledgerhead_model->add($update_data);
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
                redirect('financereports/ledgerhead');
            }
        }

        $data['ledgerheadlist'] = $this->Ledgerhead_model->get();
        $data['title']          = 'Edit Ledger Head';

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/ledgerhead', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteledgerhead($id)
    {
        $can_add_income  = $this->rbac->hasPrivilege('income', 'can_add');
        $can_add_expense = $this->rbac->hasPrivilege('expense', 'can_add');
        if (!$can_add_income && !$can_add_expense) {
            access_denied();
        }

        $this->load->model('Ledgerhead_model');
        $this->Ledgerhead_model->remove($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('delete_message') . '</div>');
        redirect('financereports/ledgerhead');
    }

    public function ledgersubhead()
    {
        $can_add_income  = $this->rbac->hasPrivilege('income', 'can_add');
        $can_add_expense = $this->rbac->hasPrivilege('expense', 'can_add');
        if (!$can_add_income && !$can_add_expense) {
            access_denied();
        }

        $this->load->model('Ledgerhead_model');
        $this->load->model('Ledgersubhead_model');
        $this->session->set_userdata('top_menu', 'income_expense_ledger');
        $this->session->set_userdata('sub_menu', 'financereports/ledgersubhead');

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('ledger_head_id', 'Ledger Head', 'trim|required|integer|xss_clean');
            $this->form_validation->set_rules('sub_head_name', 'Sub Head Name', 'trim|required|xss_clean');
            $this->form_validation->set_rules('is_active', 'Status', 'trim|required|in_list[yes,no]|xss_clean');

            if ($this->form_validation->run() == true) {
                $data = array(
                    'ledger_head_id' => (int) $this->input->post('ledger_head_id'),
                    'sub_head_name'  => $this->input->post('sub_head_name'),
                    'description'    => $this->input->post('description'),
                    'is_active'      => $this->input->post('is_active'),
                );
                $this->Ledgersubhead_model->add($data);
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
                redirect('financereports/ledgersubhead');
            }
        }

        $data['ledgerheadlist']    = $this->Ledgerhead_model->get(null, true);
        $data['ledgersubheadlist'] = $this->Ledgersubhead_model->get();
        $data['title']             = 'Add Sub Head';

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/ledgersubhead', $data);
        $this->load->view('layout/footer', $data);
    }

    public function editledgersubhead($id)
    {
        $can_add_income  = $this->rbac->hasPrivilege('income', 'can_add');
        $can_add_expense = $this->rbac->hasPrivilege('expense', 'can_add');
        if (!$can_add_income && !$can_add_expense) {
            access_denied();
        }

        $this->load->model('Ledgerhead_model');
        $this->load->model('Ledgersubhead_model');
        $this->session->set_userdata('top_menu', 'income_expense_ledger');
        $this->session->set_userdata('sub_menu', 'financereports/ledgersubhead');

        $data['id']            = $id;
        $data['ledgersubhead'] = $this->Ledgersubhead_model->get($id);
        if (empty($data['ledgersubhead'])) {
            redirect('financereports/ledgersubhead');
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('ledger_head_id', 'Ledger Head', 'trim|required|integer|xss_clean');
            $this->form_validation->set_rules('sub_head_name', 'Sub Head Name', 'trim|required|xss_clean');
            $this->form_validation->set_rules('is_active', 'Status', 'trim|required|in_list[yes,no]|xss_clean');

            if ($this->form_validation->run() == true) {
                $update_data = array(
                    'id'             => (int) $id,
                    'ledger_head_id' => (int) $this->input->post('ledger_head_id'),
                    'sub_head_name'  => $this->input->post('sub_head_name'),
                    'description'    => $this->input->post('description'),
                    'is_active'      => $this->input->post('is_active'),
                );
                $this->Ledgersubhead_model->add($update_data);
                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
                redirect('financereports/ledgersubhead');
            }
        }

        $data['ledgerheadlist']    = $this->Ledgerhead_model->get(null, true);
        $data['ledgersubheadlist'] = $this->Ledgersubhead_model->get();
        $data['title']             = 'Edit Sub Head';

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/ledgersubhead', $data);
        $this->load->view('layout/footer', $data);
    }

    public function deleteledgersubhead($id)
    {
        $can_add_income  = $this->rbac->hasPrivilege('income', 'can_add');
        $can_add_expense = $this->rbac->hasPrivilege('expense', 'can_add');
        if (!$can_add_income && !$can_add_expense) {
            access_denied();
        }

        $this->load->model('Ledgersubhead_model');
        $this->Ledgersubhead_model->remove($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('delete_message') . '</div>');
        redirect('financereports/ledgersubhead');
    }

    public function getledgersubheadsbyhead()
    {
        $ledger_head_id = $this->input->post('ledger_head_id');
        if (empty($ledger_head_id)) {
            $ledger_head_id = $this->input->get('ledger_head_id');
        }
        $this->load->model('Ledgersubhead_model');
        $subheads = !empty($ledger_head_id) ? $this->Ledgersubhead_model->getByHead($ledger_head_id, true) : array();
        header('Content-Type: application/json');
        echo json_encode($subheads);
    }

    public function ledgerheadreport()
    {
        if (!$this->rbac->hasPrivilege('income', 'can_view') && !$this->rbac->hasPrivilege('expense', 'can_view')) {
            access_denied();
        }

        $this->load->model('Ledgerhead_model');
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/ledgerheadreport');

        $data['searchlist']     = $this->customlib->get_searchtype();
        $data['ledgerheadlist'] = $this->Ledgerhead_model->get();

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/ledgerheadreport', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getledgerheadreport()
    {
        if (!$this->rbac->hasPrivilege('income', 'can_view') && !$this->rbac->hasPrivilege('expense', 'can_view')) {
            access_denied();
        }

        $this->load->model('Consolidated_model');
        $search_type    = $this->input->post('search_type') ?: 'this_month';
        $ledger_head_id = $this->input->post('ledger_head_id');
        $draw           = intval($this->input->post('draw') ?? 1);

        if ($search_type === 'period') {
            $date_from  = $this->input->post('date_from');
            $date_to    = $this->input->post('date_to');
            $start_date = !empty($date_from) ? date('Y-m-d', $this->customlib->datetostrtotime($date_from)) : date('Y-m-01');
            $end_date   = !empty($date_to) ? date('Y-m-d', $this->customlib->datetostrtotime($date_to)) : date('Y-m-d');
        } else {
            $dates      = $this->customlib->get_betweendate($search_type);
            $start_date = date('Y-m-d', strtotime($dates['from_date']));
            $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        }

        $currency      = $this->customlib->getSchoolCurrencyFormat();
        $rows          = $this->Consolidated_model->getLedgerHeadReport($start_date, $end_date, $ledger_head_id);
        $data          = array();
        $grand_income  = 0.0;
        $grand_expense = 0.0;

        foreach ($rows as $r) {
            $inc = (float) $r['total_income'];
            $exp = (float) $r['total_expense'];
            $net = $inc - $exp;

            if (abs($net) < 0.00001) {
                continue;
            }

            $grand_income  += $inc;
            $grand_expense += $exp;

            $data[] = array(
                htmlspecialchars($r['head_name'], ENT_QUOTES, 'UTF-8'),
                '<span class="text-success">' . $currency . amountFormat($inc) . '</span>',
                '<span class="text-danger">' . $currency . amountFormat($exp) . '</span>',
                '<b>' . $currency . amountFormat($net) . '</b>',
            );
        }

        $grand_net = $grand_income - $grand_expense;
        $data[]    = array(
            '<b>Total</b>',
            '<b>' . $currency . amountFormat($grand_income) . '</b>',
            '<b>' . $currency . amountFormat($grand_expense) . '</b>',
            '<b>' . $currency . amountFormat($grand_net) . '</b>',
        );

        echo json_encode(array(
            'draw'            => $draw,
            'recordsTotal'    => count($data),
            'recordsFiltered' => count($data),
            'data'            => $data,
            'summary'         => array(
                'income'  => $currency . amountFormat($grand_income),
                'expense' => $currency . amountFormat($grand_expense),
                'net'     => $currency . amountFormat($grand_net),
            ),
        ));
    }

    public function cashbook()
    {
        if (!$this->rbac->hasPrivilege('income', 'can_view') && !$this->rbac->hasPrivilege('expense', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/finance');
        $this->session->set_userdata('subsub_menu', 'Reports/finance/cashbook');

        $data['searchlist'] = $this->customlib->get_searchtype();

        $this->load->view('layout/header', $data);
        $this->load->view('financereports/cashbook', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getcashbook()
    {
        if (!$this->rbac->hasPrivilege('income', 'can_view') && !$this->rbac->hasPrivilege('expense', 'can_view')) {
            access_denied();
        }

        $this->load->model('Consolidated_model');
        $search_type = $this->input->post('search_type') ?: 'this_month';
        $draw        = intval($this->input->post('draw') ?? 1);

        if ($search_type === 'period') {
            $date_from  = $this->input->post('date_from');
            $date_to    = $this->input->post('date_to');
            $start_date = !empty($date_from) ? date('Y-m-d', $this->customlib->datetostrtotime($date_from)) : date('Y-m-01');
            $end_date   = !empty($date_to) ? date('Y-m-d', $this->customlib->datetostrtotime($date_to)) : date('Y-m-d');
        } else {
            $dates      = $this->customlib->get_betweendate($search_type);
            $start_date = date('Y-m-d', strtotime($dates['from_date']));
            $end_date   = date('Y-m-d', strtotime($dates['to_date']));
        }

        $currency = $this->customlib->getSchoolCurrencyFormat();
        $cb       = $this->Consolidated_model->getCashbookSummary($start_date, $end_date);

        $data          = array();
        $total_income  = 0.0;
        $total_expense = 0.0;

        // 1. Academic Income
        $acad_income = (float) $cb['school_fee_income'] + (float) $cb['transport_fee_income'] + (float) $cb['books_uniform_income'];
        $total_income += $acad_income;
        $data[] = array('<b>Academic Income</b>', '', '', '<b>' . $currency . amountFormat($acad_income) . '</b>', $currency . amountFormat(0));
        $data[] = array('', 'School Fee', '', $currency . amountFormat($cb['school_fee_income']), $currency . amountFormat(0));
        $data[] = array('', 'Transport Fee', '', $currency . amountFormat($cb['transport_fee_income']), $currency . amountFormat(0));
        $data[] = array('', 'Books & Uniform Fee', '', $currency . amountFormat($cb['books_uniform_income']), $currency . amountFormat(0));

        // 2. Ledger Heads & Sub Heads
        $active_lh  = array();
        $lh_inc_sum = 0.0;
        $lh_exp_sum = 0.0;
        foreach ($cb['ledger_head_subheads'] as $row) {
            $inc = (float) $row['total_income'];
            $exp = (float) $row['total_expense'];
            if ($inc <= 0 && $exp <= 0) {
                continue;
            }
            $active_lh[] = $row;
            $lh_inc_sum += $inc;
            $lh_exp_sum += $exp;
        }
        if (!empty($active_lh)) {
            $total_income  += $lh_inc_sum;
            $total_expense += $lh_exp_sum;
            $data[] = array('<b>Ledger Heads</b>', '', '', '<b>' . $currency . amountFormat($lh_inc_sum) . '</b>', '<b>' . $currency . amountFormat($lh_exp_sum) . '</b>');
            $last_head_id = null;
            foreach ($active_lh as $lh) {
                $hid          = (int) $lh['ledger_head_id'];
                $head_cell    = ($hid !== $last_head_id) ? htmlspecialchars($lh['head_name'], ENT_QUOTES, 'UTF-8') : '';
                $last_head_id = $hid;

                $data[] = array(
                    '',
                    $head_cell,
                    htmlspecialchars($lh['sub_head_name'], ENT_QUOTES, 'UTF-8'),
                    $currency . amountFormat($lh['total_income']),
                    $currency . amountFormat($lh['total_expense']),
                );
            }
        }

        // 3. Other Income (non-Ledger-Head)
        if (!empty($cb['other_income'])) {
            $other_inc_sum = 0.0;
            foreach ($cb['other_income'] as $oi) {
                $other_inc_sum += (float) $oi['total_income'];
            }
            $total_income += $other_inc_sum;
            $data[] = array('<b>Other Income</b>', '', '', '<b>' . $currency . amountFormat($other_inc_sum) . '</b>', $currency . amountFormat(0));
            foreach ($cb['other_income'] as $oi) {
                $data[] = array('', htmlspecialchars($oi['name'], ENT_QUOTES, 'UTF-8'), '', $currency . amountFormat($oi['total_income']), $currency . amountFormat(0));
            }
        }

        // 4. Other Expenses (non-Ledger-Head)
        if (!empty($cb['other_expense'])) {
            $other_exp_sum = 0.0;
            foreach ($cb['other_expense'] as $oe) {
                $other_exp_sum += (float) $oe['total_expense'];
            }
            $total_expense += $other_exp_sum;
            $data[] = array('<b>Expenses</b>', '', '', $currency . amountFormat(0), '<b>' . $currency . amountFormat($other_exp_sum) . '</b>');
            foreach ($cb['other_expense'] as $oe) {
                $data[] = array('', htmlspecialchars($oe['name'], ENT_QUOTES, 'UTF-8'), '', $currency . amountFormat(0), $currency . amountFormat($oe['total_expense']));
            }
        }

        // 5. Opening Balance
        $opening  = (float) $cb['opening_balance'];
        $open_inc = ($opening >= 0) ? $opening : 0.0;
        $open_exp = ($opening < 0) ? abs($opening) : 0.0;
        $total_income  += $open_inc;
        $total_expense += $open_exp;
        $data[] = array('<b>Opening Balance</b>', '', '', '<b>' . $currency . amountFormat($open_inc) . '</b>', '<b>' . $currency . amountFormat($open_exp) . '</b>');
        $data[] = array('', 'Cash Account', '', $currency . amountFormat($open_inc), $currency . amountFormat($open_exp));

        // 6. Grand Total
        $closing_balance = $total_income - $total_expense;
        $data[] = array('<b>Total</b>', '', '', '<b>' . $currency . amountFormat($total_income) . '</b>', '<b>' . $currency . amountFormat($total_expense) . '</b>');

        echo json_encode(array(
            'draw'            => $draw,
            'recordsTotal'    => count($data),
            'recordsFiltered' => count($data),
            'data'            => $data,
            'summary'         => array(
                'opening' => $currency . amountFormat($opening),
                'income'  => $currency . amountFormat($total_income - $open_inc),
                'expense' => $currency . amountFormat($total_expense - $open_exp),
                'closing' => $currency . amountFormat($closing_balance),
            ),
        ));
    }

}
