<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Miscitem extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('miscitem_model');
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function index()
    {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'miscitem/index');

        $session_id            = $this->setting_model->getCurrentSession();
        $data['title']         = 'Misc Items (Books & Uniform)';
        $data['classlist']     = $this->class_model->get();
        $data['items']         = $this->miscitem_model->getItems($session_id);
        $data['sch_setting']   = $this->sch_setting_detail;
        $data['selected_item'] = $this->input->post('misc_item_id');
        $data['class_id']      = $this->input->post('class_id');
        $data['section_id']    = $this->input->post('section_id');
        $data['keyword']       = trim((string) $this->input->post('keyword'));
        $data['students']      = array();

        if (empty($data['selected_item']) && $data['keyword'] !== '' && !empty($data['items'])) {
            $data['selected_item'] = $data['items'][0]->id;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST' && $this->input->post('save_students') == '1') {
            $misc_item_id        = (int) $this->input->post('misc_item_id');
            $student_session_ids = $this->input->post('student_session_id');
            $taken_ids           = $this->input->post('is_taken') ? $this->input->post('is_taken') : array();
            $actual_costs        = $this->input->post('actual_cost');
            $paid_amounts        = $this->input->post('paid_amount');
            $taken_dates         = $this->input->post('taken_date');
            $remarks_arr         = $this->input->post('remarks');

            $records = array();
            if (!empty($student_session_ids)) {
                foreach ($student_session_ids as $ssid) {
                    $ssid       = (int) $ssid;
                    $is_taken   = in_array($ssid, $taken_ids) ? 1 : 0;
                    $cost       = isset($actual_costs[$ssid]) ? (float) $actual_costs[$ssid] : 0;
                    $paid       = isset($paid_amounts[$ssid]) ? (float) $paid_amounts[$ssid] : 0;
                    $t_date     = !empty($taken_dates[$ssid]) ? $taken_dates[$ssid] : null;
                    $remark     = isset($remarks_arr[$ssid]) ? trim($remarks_arr[$ssid]) : null;

                    $records[] = array(
                        'student_session_id' => $ssid,
                        'misc_item_id'       => $misc_item_id,
                        'is_taken'           => $is_taken,
                        'actual_cost'        => number_format($cost, 2, '.', ''),
                        'paid_amount'        => number_format($paid, 2, '.', ''),
                        'taken_date'         => $t_date,
                        'remarks'            => $remark,
                    );
                }
            }

            $this->miscitem_model->saveStudentMiscItems($records);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Misc item records saved successfully.</div>');
        }

        if (!empty($data['selected_item']) && ((!empty($data['class_id']) && !empty($data['section_id'])) || $data['keyword'] !== '')) {
            $data['students']          = $this->miscitem_model->getStudentsWithMiscItem($data['class_id'], $data['section_id'], $data['selected_item'], $session_id, $data['keyword']);
            $data['selected_item_obj'] = $this->miscitem_model->getItemById($data['selected_item']);
        }

        $this->load->view('layout/header', $data);
        $this->load->view('miscitem/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add_item()
    {
        $session_id = $this->setting_model->getCurrentSession();
        $name       = trim($this->input->post('name'));
        $cost       = (float) $this->input->post('default_cost');

        if ($name !== '') {
            $this->miscitem_model->addItem(array(
                'name'         => $name,
                'default_cost' => number_format($cost, 2, '.', ''),
                'session_id'   => $session_id,
            ));
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Item added successfully.</div>');
        }
        redirect('miscitem/index');
    }

    public function delete_item($id)
    {
        $this->miscitem_model->deleteItem($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Item deleted successfully.</div>');
        redirect('miscitem/index');
    }

    public function paid_report()
    {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'miscitem/paid_report');

        $session_id          = $this->setting_model->getCurrentSession();
        $data['title']       = 'Misc Item Paid - Not Paid';
        $data['classlist']   = $this->class_model->get();
        $data['items']       = $this->miscitem_model->getItems($session_id);
        $data['sch_setting'] = $this->sch_setting_detail;

        $misc_item_id = $this->input->post('misc_item_id');
        if (empty($misc_item_id) && !empty($data['items'])) {
            $misc_item_id = $data['items'][0]->id;
        }
        $class_id   = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $from_date  = $this->input->post('from_date');
        $to_date    = $this->input->post('to_date');
        $status     = $this->input->post('status') ? $this->input->post('status') : 'all';
        $keyword    = trim((string) $this->input->post('keyword'));

        $data['selected_item']     = $misc_item_id;
        $data['selected_item_obj'] = $misc_item_id ? $this->miscitem_model->getItemById($misc_item_id) : null;
        $data['class_id']          = $class_id;
        $data['section_id']        = $section_id;
        $data['from_date']         = $from_date;
        $data['to_date']           = $to_date;
        $data['status']            = $status;
        $data['keyword']           = $keyword;
        $data['report_rows']       = $misc_item_id ? $this->miscitem_model->getPaidNotPaidReport($misc_item_id, $session_id, $class_id, $section_id, $from_date, $to_date, $status, $keyword) : array();

        $this->load->view('layout/header', $data);
        $this->load->view('miscitem/paid_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function count_report()
    {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'miscitem/count_report');

        $session_id          = $this->setting_model->getCurrentSession();
        $data['title']       = 'Misc Item (Student Count)';
        $data['items']       = $this->miscitem_model->getItems($session_id);
        $data['sch_setting'] = $this->sch_setting_detail;

        $misc_item_id = $this->input->post('misc_item_id');
        if (empty($misc_item_id) && !empty($data['items'])) {
            $misc_item_id = $data['items'][0]->id;
        }

        $keyword                   = trim((string) $this->input->post('keyword'));
        $data['selected_item']     = $misc_item_id;
        $data['selected_item_obj'] = $misc_item_id ? $this->miscitem_model->getItemById($misc_item_id) : null;
        $data['keyword']           = $keyword;
        $data['report_rows']       = $misc_item_id ? $this->miscitem_model->getStudentCountReport($misc_item_id, $session_id, $keyword) : array();

        $this->load->view('layout/header', $data);
        $this->load->view('miscitem/count_report', $data);
        $this->load->view('layout/footer', $data);
    }
}
