<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Question extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('media_storage');
        $this->sch_setting_detail = $this->setting_model->getSetting();

    }
    public function read($id)
    {
        if (!$this->rbac->hasPrivilege('question_bank', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Online_Examinations');
        $this->session->set_userdata('sub_menu', 'Online_Examinations/question');
        $question                    = $this->question_model->get($id);
        $data['question']            = $question;
        $data['question_type']       = $this->config->item('question_type');
        $data['question_level']      = $this->config->item('question_level');
        $data['question_true_false'] = $this->config->item('question_true_false');
        $questionOpt                 = $this->customlib->getQuesOption();
        $data['questionOpt']         = $questionOpt;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/question/read', $data); 
        $this->load->view('layout/footer', $data);
    }

    public function index($offset = 0)
    {
        if (!$this->rbac->hasPrivilege('question_bank', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Online_Examinations');
        $this->session->set_userdata('sub_menu', 'Online_Examinations/question');
        $data                   = array();
        $class                  = $this->class_model->get();
        $data['classlist']      = $class;
        $subjectlist            = $this->subject_model->get();
        $data['subjectlist']    = $subjectlist;
        $data['question_type']  = $this->config->item('question_type');
        $data['question_level'] = $this->config->item('question_level');
        $questionList           = $this->question_model->getquestioncreatedstaff();
        $data['staff_list']     = $questionList;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/question/question', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getQuestionByID()
    {
        $id = $this->input->post('recordid');
        $question_result = $this->question_model->get($id);
        echo json_encode(array('status' => 1, 'result' => $question_result));
    }

    public function exportformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_question_sample_file.csv";
        $data     = file_get_contents($filepath);
        $name     = 'import_question_sample_file.csv';
        force_download($name, $data);
    }

    public function exportdocformat()
    {
        $this->load->helper('download');
        $filepath = "./backend/import/import_question_sample_file.docx";
        if (!file_exists($filepath)) {
            $this->generate_sample_docx($filepath);
        }
        $data = file_get_contents($filepath);
        $name = 'import_question_sample_file.docx';
        force_download($name, $data);
    }

    public function bulkdelete()
    {
        $question_array  = $this->input->post('recordid');
        $question_result = $this->question_model->bulkdelete($question_array);
        echo json_encode(array('status' => 1, 'message' => $this->lang->line('delete_message')));
    }

    public function uploadfile()
    {
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'subject_id' => form_error('subject_id'),
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id'),
                'file'       => form_error('file'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $insert_array = array();
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {
                $fileName = $_FILES["file"]["tmp_name"];
                $origName = $_FILES["file"]["name"];
                $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

                if ($ext == 'docx' || $ext == 'doc') {
                    $docx_result = $this->parse_docx_questions($fileName);
                    if ($docx_result['status'] == 1 && !empty($docx_result['questions'])) {
                        foreach ($docx_result['questions'] as $q) {
                            $insert_array[] = array(
                                'staff_id'      => $this->customlib->getStaffID(),
                                'subject_id'    => $this->input->post('subject_id'),
                                'class_id'      => $this->input->post('class_id'),
                                'section_id'    => $this->input->post('section_id'),
                                'question_type' => $q['question_type'],
                                'level'         => $q['level'],
                                'question'      => $q['question'],
                                'opt_a'         => $q['opt_a'],
                                'opt_b'         => $q['opt_b'],
                                'opt_c'         => $q['opt_c'],
                                'opt_d'         => $q['opt_d'],
                                'opt_e'         => $q['opt_e'],
                                'correct'       => $q['correct'],
                            );
                        }
                    }
                } else {
                    $file = fopen($fileName, "r");
                    $flag = true;
                    while (($column = fgetcsv($file, 10000, ",")) !== false) {
                        if ($flag) {
                            $flag = false;
                            continue;
                        }
                        if (isset($column['0']) && trim($column['0']) != "" && isset($column['2']) && trim($column['2']) != "") {
                            $insert_array[] = array(
                                'staff_id'      => $this->customlib->getStaffID(),
                                'subject_id'    => $this->input->post('subject_id'),
                                'class_id'      => $this->input->post('class_id'),
                                'section_id'    => $this->input->post('section_id'),
                                'question_type' => trim($column['0']),
                                'level'         => isset($column['1']) ? trim($column['1']) : '',
                                'question'      => trim($column['2']),
                                'opt_a'         => isset($column['3']) ? trim($column['3']) : '',
                                'opt_b'         => isset($column['4']) ? trim($column['4']) : '',
                                'opt_c'         => isset($column['5']) ? trim($column['5']) : '',
                                'opt_d'         => isset($column['6']) ? trim($column['6']) : '',
                                'opt_e'         => isset($column['7']) ? trim($column['7']) : '',
                                'correct'       => isset($column['8']) ? trim($column['8']) : '',
                            );
                        }
                    }
                    fclose($file);
                }

                if (!empty($insert_array)) {
                    $this->question_model->add_question_bulk($insert_array);
                }
                $array = array('status' => '1', 'error' => '', 'message' => count($insert_array) . ' ' . $this->lang->line('questions_are_successfully_imported'));
                echo json_encode($array);
            }
        }
    }

    public function handle_upload()
    {
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name']) && $_FILES["file"]["size"] > 0) {
            $file_size         = $_FILES["file"]["size"];
            $file_name         = $_FILES["file"]["name"];
            $ext               = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($ext, array('csv', 'docx', 'doc'))) {
                $this->form_validation->set_message('handle_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }

            if ($file_size > 100048576) {
                $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than') . " 100 MB");
                return false;
            }

            return true;
        } else {
            $this->form_validation->set_message('handle_upload', $this->lang->line('please_choose_a_file_to_upload'));
            return false;
        }
    }

    private function get_omml_attr($element, $attrName)
    {
        if (!$element || !($element instanceof DOMElement) || !$element->hasAttributes()) {
            return null;
        }
        if ($element->hasAttribute($attrName)) {
            return $element->getAttribute($attrName);
        }
        if ($element->hasAttribute('m:' . $attrName)) {
            return $element->getAttribute('m:' . $attrName);
        }
        if ($element->hasAttribute('w:' . $attrName)) {
            return $element->getAttribute('w:' . $attrName);
        }
        if ($element->attributes) {
            foreach ($element->attributes as $attr) {
                if ($attr->localName == $attrName) {
                    return $attr->value;
                }
            }
        }
        return null;
    }

    private function tex_escape_delimiter($chr)
    {
        if ($chr === null || $chr === '' || $chr === 'none') {
            return '';
        }
        if ($chr == '{' || $chr == '}') {
            return '\\' . $chr;
        }
        return $chr;
    }

    private function parse_omml_node($node, &$relsMap, &$imageWebUrls)
    {
        if ($node->nodeType == XML_TEXT_NODE) {
            return htmlspecialchars($node->nodeValue);
        }
        if ($node->nodeType != XML_ELEMENT_NODE) {
            return '';
        }

        $name = strtolower($node->localName);

        if ($name == 'f') {
            $numStr = '';
            $denStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'num') {
                    $numStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'den') {
                    $denStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            return '\frac{' . $numStr . '}{' . $denStr . '}';
        }

        if ($name == 'rad') {
            $degStr = '';
            $expStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'deg') {
                    $degStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'e') {
                    $expStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            if (!empty(trim($degStr))) {
                return '\sqrt[' . $degStr . ']{' . $expStr . '}';
            }
            return '\sqrt{' . $expStr . '}';
        }

        if ($name == 'ssup') {
            $baseStr = '';
            $supStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'e') {
                    $baseStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'sup') {
                    $supStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            return '{' . $baseStr . '}^{' . $supStr . '}';
        }

        if ($name == 'ssub') {
            $baseStr = '';
            $subStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'e') {
                    $baseStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'sub') {
                    $subStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            return '{' . $baseStr . '}_{' . $subStr . '}';
        }

        if ($name == 'ssubsup') {
            $baseStr = '';
            $subStr = '';
            $supStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'e') {
                    $baseStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'sub') {
                    $subStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'sup') {
                    $supStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            return '{' . $baseStr . '}_{' . $subStr . '}^{' . $supStr . '}';
        }

        if ($name == 'd') {
            $begChr = '(';
            $endChr = ')';
            $sepChr = ',';
            $elements = array();

            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'dpr') {
                    foreach ($child->childNodes as $prChild) {
                        if ($prChild->nodeType != XML_ELEMENT_NODE) continue;
                        $prName = strtolower($prChild->localName);
                        if ($prName == 'begchr') {
                            $v = $this->get_omml_attr($prChild, 'val');
                            $begChr = ($v !== null) ? $v : '(';
                        } elseif ($prName == 'endchr') {
                            $v = $this->get_omml_attr($prChild, 'val');
                            $endChr = ($v !== null) ? $v : ')';
                        } elseif ($prName == 'sepchr') {
                            $v = $this->get_omml_attr($prChild, 'val');
                            $sepChr = ($v !== null) ? $v : ',';
                        }
                    }
                } elseif ($childName == 'e') {
                    $elements[] = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }

            $begStr = $this->tex_escape_delimiter($begChr);
            $endStr = $this->tex_escape_delimiter($endChr);
            $bodyStr = implode($sepChr . ' ', $elements);

            return $begStr . ' ' . $bodyStr . ' ' . $endStr;
        }

        if ($name == 'nary') {
            $chr = '&#x2211;';
            $subStr = '';
            $supStr = '';
            $eStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'narypr') {
                    foreach ($child->childNodes as $prChild) {
                        if ($prChild->nodeType != XML_ELEMENT_NODE) continue;
                        if (strtolower($prChild->localName) == 'chr') {
                            $v = $this->get_omml_attr($prChild, 'val');
                            if ($v !== null && $v !== '') {
                                $chr = $v;
                            }
                        }
                    }
                } elseif ($childName == 'sub') {
                    $subStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'sup') {
                    $supStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'e') {
                    $eStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }

            $texChr = $chr;
            if ($chr == '∑' || $chr == '&#x2211;') {
                $texChr = '\sum';
            } elseif ($chr == '∫' || $chr == '&#x222B;') {
                $texChr = '\int';
            } elseif ($chr == '∏' || $chr == '&#x220F;') {
                $texChr = '\prod';
            } elseif ($chr == '⋃' || $chr == '&#x22C3;') {
                $texChr = '\bigcup';
            } elseif ($chr == '⋂' || $chr == '&#x22C2;') {
                $texChr = '\bigcap';
            }

            $res = $texChr;
            if (!empty(trim($subStr))) {
                $res .= '_{' . trim($subStr) . '}';
            }
            if (!empty(trim($supStr))) {
                $res .= '^{' . trim($supStr) . '}';
            }
            return $res . ' ' . $eStr;
        }

        if ($name == 'func') {
            $fNameStr = '';
            $eStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'fname') {
                    $fNameStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'e') {
                    $eStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            return $fNameStr . ' ' . $eStr;
        }

        if ($name == 'limlow') {
            $eStr = '';
            $limStr = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                $childName = strtolower($child->localName);
                if ($childName == 'e') {
                    $eStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                } elseif ($childName == 'lim') {
                    $limStr = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            return '{' . $eStr . '}_{' . $limStr . '}';
        }

        if ($name == 'm') {
            $rows = array();
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                if (strtolower($child->localName) == 'mr') {
                    $cols = array();
                    foreach ($child->childNodes as $eChild) {
                        if ($eChild->nodeType != XML_ELEMENT_NODE) continue;
                        if (strtolower($eChild->localName) == 'e') {
                            $cols[] = $this->parse_omml_node($eChild, $relsMap, $imageWebUrls);
                        }
                    }
                    $rows[] = implode(' & ', $cols);
                }
            }
            return '\begin{matrix} ' . implode(' \\\\ ', $rows) . ' \end{matrix}';
        }

        if ($name == 'eqarr') {
            $rows = array();
            foreach ($node->childNodes as $child) {
                if ($child->nodeType != XML_ELEMENT_NODE) continue;
                if (strtolower($child->localName) == 'e') {
                    $rows[] = $this->parse_omml_node($child, $relsMap, $imageWebUrls);
                }
            }
            return implode(' \\\\ ', $rows);
        }

        if ($name == 't') {
            return htmlspecialchars($node->nodeValue);
        }

        $res = '';
        foreach ($node->childNodes as $child) {
            $res .= $this->parse_omml_node($child, $relsMap, $imageWebUrls);
        }
        return $res;
    }

    private function process_dom_element($node, $xpath, &$relsMap, &$imageWebUrls)
    {
        if ($node->nodeType == XML_TEXT_NODE) {
            return htmlspecialchars($node->nodeValue);
        }
        if ($node->nodeType != XML_ELEMENT_NODE) {
            return '';
        }

        $name = strtolower($node->localName);

        if ($name == 'omath' || $name == 'omathpara') {
            $mathStr = $this->parse_omml_node($node, $relsMap, $imageWebUrls);
            if (!empty(trim($mathStr))) {
                return ' \( ' . trim($mathStr) . ' \) ';
            }
            return '';
        }

        if ($name == 'r') {
            $out = '';
            $texts = $xpath->query('.//w:t', $node);
            if ($texts->length == 0) {
                $texts = $node->getElementsByTagName('t');
            }
            foreach ($texts as $t) {
                $out .= htmlspecialchars($t->nodeValue);
            }

            $blips = $xpath->query('.//a:blip', $node);
            if ($blips->length == 0) {
                $blips = $node->getElementsByTagName('blip');
            }
            foreach ($blips as $blip) {
                $embedId = $blip->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed');
                if (!$embedId) $embedId = $blip->getAttribute('r:embed');
                if ($embedId && isset($imageWebUrls[$embedId])) {
                    $imgUrl = $imageWebUrls[$embedId];
                    $out .= ' <img src="' . $imgUrl . '" class="img-responsive" style="max-width:300px;" /> ';
                }
            }
            return $out;
        }

        $out = '';
        foreach ($node->childNodes as $child) {
            $out .= $this->process_dom_element($child, $xpath, $relsMap, $imageWebUrls);
        }
        return $out;
    }

    private function extract_cell_content($cell, &$relsMap, &$imageWebUrls)
    {
        $cellHtml = '';
        $xpath = new DOMXPath($cell->ownerDocument);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('m', 'http://schemas.openxmlformats.org/officeDocument/2006/math');
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');

        $paragraphs = $xpath->query('.//w:p', $cell);
        if ($paragraphs->length == 0) {
            $paragraphs = $cell->getElementsByTagName('p');
        }

        foreach ($paragraphs as $p) {
            $pContent = $this->process_dom_element($p, $xpath, $relsMap, $imageWebUrls);

            if (empty(trim($pContent))) {
                $allText = trim($p->textContent);
                if (!empty($allText)) {
                    $pContent = htmlspecialchars($allText);
                }
            }

            if (!empty(trim($pContent))) {
                $cellHtml .= ($cellHtml ? '<br/>' : '') . trim($pContent);
            }
        }

        if (empty(trim($cellHtml))) {
            $rawText = trim($cell->textContent);
            if (!empty($rawText)) {
                $cellHtml = htmlspecialchars($rawText);
            }
        }

        return trim($cellHtml);
    }

    private function parse_docx_questions($filePath)
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== TRUE) {
            return array('status' => 0, 'error' => 'Unable to open docx file');
        }

        $uploadDir = FCPATH . 'uploads/question_images/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $relsMap = array();
        $relsXmlStr = $zip->getFromName('word/_rels/document.xml.rels');
        if ($relsXmlStr) {
            $relsXml = simplexml_load_string($relsXmlStr);
            if ($relsXml) {
                foreach ($relsXml->Relationship as $rel) {
                    $rId = (string)$rel['Id'];
                    $target = (string)$rel['Target'];
                    $relsMap[$rId] = $target;
                }
            }
        }

        $imageWebUrls = array();
        foreach ($relsMap as $rId => $target) {
            $zipMediaPath = (strpos($target, 'word/') === 0) ? $target : 'word/' . ltrim($target, '/');
            if ($zip->locateName($zipMediaPath) !== FALSE) {
                $imageData = $zip->getFromName($zipMediaPath);
                $ext = pathinfo($target, PATHINFO_EXTENSION);
                if (!$ext) $ext = 'png';
                $newFileName = 'q_img_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                $savePath = $uploadDir . $newFileName;
                file_put_contents($savePath, $imageData);
                $imageWebUrls[$rId] = base_url('uploads/question_images/' . $newFileName);
            }
        }

        $docXmlStr = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!$docXmlStr) {
            return array('status' => 0, 'error' => 'word/document.xml not found');
        }

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadXML($docXmlStr);
        libxml_clear_errors();

        $tables = $dom->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'tbl');
        if ($tables->length == 0) {
            $tables = $dom->getElementsByTagName('tbl');
        }

        $questions = array();

        foreach ($tables as $table) {
            $rows = $table->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'tr');
            if ($rows->length == 0) $rows = $table->getElementsByTagName('tr');

            $isHeader = true;
            foreach ($rows as $row) {
                if ($isHeader) {
                    $isHeader = false;
                    continue;
                }

                $cells = $row->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'tc');
                if ($cells->length == 0) $cells = $row->getElementsByTagName('tc');

                $colData = array();
                foreach ($cells as $cell) {
                    $cellHtml = $this->extract_cell_content($cell, $relsMap, $imageWebUrls);
                    $colData[] = $cellHtml;
                }

                if (count($colData) >= 3 && !empty($colData[0]) && !empty($colData[2])) {
                    $questions[] = array(
                        'question_type' => isset($colData[0]) ? $colData[0] : '',
                        'level'         => isset($colData[1]) ? $colData[1] : '',
                        'question'      => isset($colData[2]) ? $colData[2] : '',
                        'opt_a'         => isset($colData[3]) ? $colData[3] : '',
                        'opt_b'         => isset($colData[4]) ? $colData[4] : '',
                        'opt_c'         => isset($colData[5]) ? $colData[5] : '',
                        'opt_d'         => isset($colData[6]) ? $colData[6] : '',
                        'opt_e'         => isset($colData[7]) ? $colData[7] : '',
                        'correct'       => isset($colData[8]) ? $colData[8] : '',
                    );
                }
            }
        }

        return array('status' => 1, 'questions' => $questions);
    }

    public function add()
    {
        if (!$this->rbac->hasPrivilege('question_bank', 'can_add')) {
            access_denied();
        }

        $this->form_validation->set_rules('subject_id', $this->lang->line('subject'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('question', $this->lang->line('question'), 'trim|required');
        $this->form_validation->set_rules('question_type', $this->lang->line('question_type'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('question_level', $this->lang->line('question_level'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        if ($this->input->post('question_type') == "singlechoice") {
            $this->form_validation->set_rules('opt_a', $this->lang->line('option_a'), 'trim|required');
            $this->form_validation->set_rules('opt_b', $this->lang->line('option_b'), 'trim|required');
            $this->form_validation->set_rules('correct', $this->lang->line('answer'), 'trim|required');
        } elseif ($this->input->post('question_type') == "true_false") {
            $this->form_validation->set_rules('correct_true_false', $this->lang->line('answer'), 'trim|required|xss_clean');
        } elseif ($this->input->post('question_type') == "multichoice") {
            $this->form_validation->set_rules('opt_a', $this->lang->line('option_a'), 'trim|required');
            $this->form_validation->set_rules('opt_b', $this->lang->line('option_b'), 'trim|required');
            $this->form_validation->set_rules('ans[]', $this->lang->line('answer'), 'trim|required|xss_clean');
        }

        if ($this->form_validation->run() == false) {

            $msg = array(
                'subject_id'     => form_error('subject_id'),
                'question'       => form_error('question'),
                'question_type'  => form_error('question_type'),
                'question_level' => form_error('question_level'),
                'class_id'       => form_error('class_id'),
            );

            if ($this->input->post('question_type') == "singlechoice") {
                $msg['opt_a']   = form_error('opt_a');
                $msg['opt_b']   = form_error('opt_b');
                $msg['correct'] = form_error('correct');
            } elseif ($this->input->post('question_type') == "true_false") {
                $msg['correct_true_false'] = form_error('correct_true_false');
            } elseif ($this->input->post('question_type') == "multichoice") {
                $msg['opt_a'] = form_error('opt_a');
                $msg['opt_b'] = form_error('opt_b');
                $msg['ans']   = form_error('ans[]');
            }

            $array = array('status' => 0, 'error' => $msg, 'message' => '');

        } else {

            $insert_data = array(
                'subject_id'    => $this->input->post('subject_id'),
                'question'      => $this->input->post('question'),
                'question_type' => $this->input->post('question_type'),
                'level'         => $this->input->post('question_level'),
                'class_id'      => $this->input->post('class_id'),
                'staff_id'      => $this->customlib->getStaffID(),
            );

            $section_id = $this->input->post('section_id');
            if (isset($section_id) && $section_id != "") {
                $insert_data['section_id'] = $this->input->post('section_id');
            }

            if ($this->input->post('question_type') == "singlechoice") {
                $insert_data['opt_a']   = $this->input->post('opt_a');
                $insert_data['opt_b']   = $this->input->post('opt_b');
                $insert_data['opt_c']   = $this->input->post('opt_c');
                $insert_data['opt_d']   = $this->input->post('opt_d');
                $insert_data['opt_e']   = $this->input->post('opt_e');
                $insert_data['correct'] = $this->input->post('correct');
            } elseif ($this->input->post('question_type') == "true_false") {
                $insert_data['opt_a']   = "";
                $insert_data['opt_b']   = "";
                $insert_data['opt_c']   = "";
                $insert_data['opt_d']   = "";
                $insert_data['opt_e']   = "";
                $insert_data['correct'] = $this->input->post('correct_true_false');
            } elseif ($this->input->post('question_type') == "multichoice") {
                $insert_data['opt_a']   = $this->input->post('opt_a');
                $insert_data['opt_b']   = $this->input->post('opt_b');
                $insert_data['opt_c']   = $this->input->post('opt_c');
                $insert_data['opt_d']   = $this->input->post('opt_d');
                $insert_data['opt_e']   = $this->input->post('opt_e');
                $insert_data['correct'] = json_encode($this->input->post('ans'));
            } elseif ($this->input->post('question_type') == "descriptive") {
                $insert_data['opt_a']   = "";
                $insert_data['opt_b']   = "";
                $insert_data['opt_c']   = "";
                $insert_data['opt_d']   = "";
                $insert_data['opt_e']   = "";
                $insert_data['correct'] = "";
            }

            $id = $this->input->post('recordid');
            if ($id != 0) {
                $insert_data['id'] = $id;
            }

            $this->question_model->add($insert_data);
            $array = array('status' => 1, 'error' => '', 'message' => $this->lang->line('success_message'));
        }

        echo json_encode($array);
    }

    public function getRecord($id)
    {
        $result            = $this->question_model->get_result($id);
        $result['options'] = $this->question_model->get_option($id);
        $result['ans']     = $this->question_model->get_answer($id);
        echo json_encode($result);
    }

    public function addform()
    {
        $data                        = array();
        $data['classList']           = $this->class_model->get();
        $subject_result              = $this->subject_model->get();
        $data['subjectlist']         = $subject_result;
        $data['question_true_false'] = $this->config->item('question_true_false');
        $data['question_type']       = $this->config->item('question_type');
        $data['question_level']      = $this->config->item('question_level');
        $questionOpt                 = $this->customlib->getQuesOption();
        $data['questionOpt']         = $questionOpt;
        $data['recordid']            = $this->input->post('recordid');
        $page                        = $this->load->view('admin/question/_addform', $data, true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }

    public function editform()
    {
        $data                        = array();
        $data['recordid']            = $this->input->post('recordid');
        $question_result             = $this->question_model->get($data['recordid']);
        $data['question_result']     = $question_result;
        $data['classList']           = $this->class_model->get();
        $data['sectionList']         = $this->section_model->getClassBySection($question_result->class_id);
        $subject_result              = $this->subject_model->get();
        $data['subjectlist']         = $subject_result;
        $data['question_true_false'] = $this->config->item('question_true_false');
        $data['question_type']       = $this->config->item('question_type');
        $data['question_level']      = $this->config->item('question_level');
        $questionOpt                 = $this->customlib->getQuesOption();
        $data['questionOpt']         = $questionOpt;
        $page = $this->load->view('admin/question/_editform', $data, true);
        echo json_encode(array('status' => 1, 'page' => $page));
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('question_bank', 'can_delete')) {
            access_denied();
        }
        $this->question_model->remove($id);
        redirect('admin/question', 'refresh');
    }

    public function getimages()
    {
        $keyword         = "";
        $page            = $this->input->post('page');
        $keyword         = $this->input->post('query');
        $per_page_record = 12;
        if ($page > 1) {
            $start = (($page - 1) * $per_page_record);
            $page  = $page;
        } else {
            $start = 0;
        }
        $file_type = "image";
        $result       = $this->cms_media_model->fetch_details($per_page_record, $start, $keyword, $file_type);
        $result_count = $this->cms_media_model->count_all($keyword, $file_type);

        $data['result']       = $result;
        $data['result_count'] = $result_count;
        $data['pagination']   = $this->getpagination($result_count, $per_page_record, $page);
        $page = $this->load->view('admin/question/_getimages', $data, true);
        echo json_encode(array('page' => $page, 'count' => $data['result_count'], 'pagination' => $data['pagination']));
    }

    public function getpagination($total_data, $limit, $page)
    {
        $output = "";
        $output .= '<ul class="pagination">';
        $total_links   = ceil($total_data / $limit);
        $previous_link = '';
        $next_link     = '';
        $page_link     = '';

        $page_array = array();
        if ($total_links > 4) {
            if ($page < 5) {
                for ($count = 1; $count <= 5; $count++) {
                    $page_array[] = $count;
                }
                $page_array[] = '...';
                $page_array[] = $total_links;
            } else {
                $end_limit = $total_links - 5;
                if ($page > $end_limit) {
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for ($count = $end_limit; $count <= $total_links; $count++) {
                        $page_array[] = $count;
                    }
                } else {
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for ($count = $page - 1; $count <= $page + 1; $count++) {
                        $page_array[] = $count;
                    }
                    $page_array[] = '...';
                    $page_array[] = $total_links;
                }
            }
        } else {

            for ($count = 1; $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        }

        for ($count = 0; $count < count($page_array); $count++) {
            if ($page == $page_array[$count]) {
                $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';

                $previous_id = $page_array[$count] - 1;
                if ($previous_id > 0) {
                    $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '">'. $this->lang->line('previous').'</a></li>';
                } else {
                    $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">'. $this->lang->line('previous').'</a>
      </li>
      ';
                }
                $next_id = $page_array[$count] + 1;
                if ($next_id >= $total_links) {
                    $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#"> '. $this->lang->line('next').'</a>
      </li>
        ';
                } else {
                    $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '">'. $this->lang->line('next').'</a></li>';
                }
            } else {
                if ($page_array[$count] == '...') {
                    $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
                } else {
                    $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '">' . $page_array[$count] . '</a></li>
      ';
                }
            }
        }

        $output .= $previous_link . $page_link . $next_link;
        $output .= '</ul>';

        return $output;
    }

    public function getDatatable()
    {
        $getStaffRole            = $this->customlib->getStaffRole();
        $staffrole               = json_decode($getStaffRole);
        $superadmin_restriction   = $this->session->userdata['admin']['superadmin_restriction'];
        $class_id              = $this->input->post('class_id');
        $section_id            = $this->input->post('section_id');
        $subject               = $this->input->post('subject');
        $search_question_type  = $this->input->post('question_type');
        $search_question_level = $this->input->post('question_level');
        $created_by            = $this->input->post('created_by');
        $question_type  = $this->config->item('question_type');
        $question_level = $this->config->item('question_level');
        $question_dt=$this->question_model->getAllRecord($class_id, $section_id, $subject, $search_question_type, $search_question_level,$created_by);
        $question_dt = json_decode($question_dt);
        $dt_data = array();
        $recordsTotal_flter = "";
        $userdata           = $this->customlib->getUserData();
        $role_id            = $userdata["role_id"];
        if (!empty($question_dt->data)) {
            foreach ($question_dt->data as $key => $value) {
                

                $delete       = "'" . $this->lang->line("delete_confirm") . "'";
                $delete_title = "'" . $this->lang->line("delete") . "'";
                $editbtn      = "";
                $deletebtn    = "";
                $del_checkbox = "";

                if ($this->rbac->hasPrivilege('question_bank', 'can_delete')) {
                    $deletebtn    = '<a href="' . base_url() . 'admin/question/delete/' . $value->id . '" class="btn btn-primary btn-xs"  data-toggle="tooltip" title=' . $delete_title . ' onclick="return confirm(' . $delete . ')"><i class="fa fa-remove"></i></a>';
                    $del_checkbox = "<input type='checkbox' name='question_" . $value->id . "' data-question-id='" . $value->id . "' value='" . $value->id . "'>";
                }

                if ($this->rbac->hasPrivilege('question_bank', 'can_view')) {

                    $viewbtn = '<a target="_blank" href="' . site_url('admin/question/read/' . $value->id) . '" class="btn btn-primary btn-xs"  data-toggle="tooltip" title=' . $this->lang->line("view") . ' ><i class="fa fa-eye"></i></a>';
                }
                
                if ($this->rbac->hasPrivilege('question_bank', 'can_edit')) {                
                    $editbtn = '<button type="button" class="btn btn-primary btn-xs question-btn-edit" data-toggle="tooltip" id="load" data-recordid="' . $value->id . '" title="' . $this->lang->line("edit") . '" ><i class="fa fa-pencil"></i></button>';
                }
                
                $code = '';
                if($value->code){
                    $code = ' ('.$value->code.')';
                }
                $row = array();

                $row[] = $del_checkbox;
                $row[] = $value->id;
                $row[] = $value->class_name." (".$value->section_name.")";
                $row[] = $value->name .' '. $code ;
                $row[] = ($value->question_type != "") ? $question_type[$value->question_type] : "";
                $row[] = ($value->level != "") ? $question_level[$value->level] : "";
                $row[] = readmorelink($value->question, site_url('admin/question/read/' . $value->id));                
                
                if($superadmin_restriction == 'disabled'){
                    if($staffrole->id == 7){
                        $row[] = $value->staff_name. ' ' .$value->staff_surname. ' (' .$value->employee_id. ')';
                    }else{
                        if($value->created_role != 7){
                            $row[] = $value->staff_name. ' ' .$value->staff_surname. ' (' .$value->employee_id. ')'; 
                        }else{
                            $row[] = '';
                        } 
                    }
                }else{
                    $row[] = $value->staff_name. ' ' .$value->staff_surname. ' (' .$value->employee_id. ')';
                }              
                
                $row[] = $viewbtn . ' ' . $editbtn . ' ' . $deletebtn;

                if ($role_id == 2) {
                    $my_section = array();
                    if ($this->sch_setting_detail->class_teacher == 'yes' && $this->sch_setting_detail->my_question == '1') {
                        $my_class = $this->class_model->get();
                        foreach ($my_class as $class_key => $class_value) {
                            $section_id = $this->teacher_model->get_teacherrestricted_modesections($this->customlib->getStaffID(), $class_value['id']);
                            foreach ($section_id as $section_idkey => $section_idvalue) {
                                $my_section[] = $section_idvalue['section_id'];
                            }

                            if (in_array($value->section_id, $my_section, true) && $class_value['id'] == $value->class_id) {
                                $dt_data[] = $row;

                            } elseif (($class_value['id'] == $value->class_id) && $value->section_id == '0') {
                                $dt_data[] = $row;

                            }
                        }

                    } elseif ($this->sch_setting_detail->class_teacher == 'yes' && $this->sch_setting_detail->my_question == '0') {
                        $my_class = $this->class_model->get();
                        foreach ($my_class as $class_key => $class_value) {
                            $section_id = $this->teacher_model->get_teacherrestricted_modesections($this->customlib->getStaffID(), $class_value['id']);
                            foreach ($section_id as $section_idkey => $section_idvalue) {
                                $my_section[] = $section_idvalue['section_id'];
                            }

                            if (in_array($value->section_id, $my_section, true) && $class_value['id'] == $value->class_id) {
                                $dt_data[] = $row;

                            } elseif (($class_value['id'] == $value->class_id) && $value->section_id == '0') {
                                $dt_data[] = $row;

                            }
                        }

                    } elseif ($this->sch_setting_detail->class_teacher == 'no' && $this->sch_setting_detail->my_question == '1') {
                        if ($this->customlib->getStaffID() == $value->staff_id) {
                            $dt_data[] = $row;

                        }
                    } else {
                        $dt_data[] = $row;

                    }

                } else {
                    $dt_data[] = $row;

                }
            }
        }

        $json_data = array(
            "draw"            => intval($question_dt->draw),
            "recordsTotal"    => intval($question_dt->recordsTotal),
            "recordsFiltered" => intval($question_dt->recordsFiltered),
            "data"            => $dt_data,
        );
        echo json_encode($json_data);
    }

    public function questionsearchvalidation()
    {
        $class_id       = $this->input->post('class');
        $section_id     = $this->input->post('section');
        $subject        = $this->input->post('subject');
        $question_type  = $this->input->post('question_type');
        $question_level = $this->input->post('question_level');
        $created_by = $this->input->post('created_by');
        $srch_type      = $this->input->post('search_type');         

        $params = array('srch_type' => $srch_type, 'class_id' => $class_id, 'section_id' => $section_id, 'subject' => $subject, 'question_type' => $question_type, 'question_level' => $question_level, 'created_by' => $created_by);
        $array  = array('status' => 1, 'error' => '', 'params' => $params);
        echo json_encode($array);        
    }

    private function generate_sample_docx($docxPath)
    {
        $pyScript = FCPATH . 'backend/import/generate_docx.py';
        if (file_exists($pyScript)) {
            @exec('python ' . escapeshellarg($pyScript));
        }

        if (!file_exists($docxPath)) {
            $zip = new ZipArchive();
            if ($zip->open($docxPath, ZipArchive::CREATE) === TRUE) {
                $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Default Extension="png" ContentType="image/png"/>
    <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>';
                $zip->addFromString('[Content_Types].xml', $contentTypes);

                $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>';
                $zip->addFromString('_rels/.rels', $rels);

                $docRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/image1.png"/>
</Relationships>';
                $zip->addFromString('word/_rels/document.xml.rels', $docRels);

                $im = imagecreatetruecolor(100, 100);
                $bg = imagecolorallocate($im, 76, 175, 80);
                $tc = imagecolorallocate($im, 255, 255, 255);
                imagefill($im, 0, 0, $bg);
                imagestring($im, 5, 10, 40, "SAMPLE IMG", $tc);
                ob_start();
                imagepng($im);
                $imgData = ob_get_clean();
                imagedestroy($im);
                $zip->addFromString('word/media/image1.png', $imgData);

                $docXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" 
            xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
            xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
            xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing">
  <w:body>
    <w:p><w:r><w:t>Smart School Question Import Template (Word Document)</w:t></w:r></w:p>
    <w:tbl>
      <w:tr>
        <w:tc><w:p><w:r><w:t>question_type</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>level</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>question</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_a</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_b</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_c</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_d</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_e</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>correct</w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:p><w:r><w:t>singlechoice</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>high</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>What is capital of France?</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Paris</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>London</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Berlin</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Madrid</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_a</w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:p><w:r><w:t>true_false</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>medium</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>The Earth is round.</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>true</w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:p><w:r><w:t>singlechoice</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>high</w:t></w:r></w:p></w:tc>
        <w:tc>
          <w:p>
            <w:r><w:t>Identify the diagram shown below: </w:t></w:r>
            <w:r>
              <w:drawing>
                <wp:inline>
                  <a:graphic>
                    <a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">
                      <pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">
                        <pic:blipFill><a:blip r:embed="rId1"/></pic:blipFill>
                      </pic:pic>
                    </a:graphicData>
                  </a:graphic>
                </wp:inline>
              </w:drawing>
            </w:r>
          </w:p>
        </w:tc>
        <w:tc><w:p><w:r><w:t>Sample Image A</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Sample Image B</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Sample Image C</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Sample Image D</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_a</w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:p><w:r><w:t>descriptive</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>high</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>Explain photosynthesis with diagram.</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:p><w:r><w:t>singlechoice</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>high</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>x = (-b &#177; &#8730;(b&#178; - 4ac)) / 2a</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>3/24</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>4/3</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>1/2</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>4/7</w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
        <w:tc><w:p><w:r><w:t>opt_a</w:t></w:r></w:p></w:tc>
      </w:tr>
    </w:tbl>
  </w:body>
</w:document>';
                $zip->addFromString('word/document.xml', $docXml);
                $zip->close();
            }
        }
    }
}
