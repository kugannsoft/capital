<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->ion_auth->logged_in() OR ! $this->ion_auth->is_admin()) {
            redirect('auth/login', 'refresh');
        }
        $this->load->model('admin/Customer_model');
        
        date_default_timezone_set("Asia/Colombo");
    }

    public function index() {
        $this->breadcrumbs->unshift(1, lang('menu_addcustomer'), 'supplier/view_saleperson');
        $this->data['pagetitle'] = 'Employee';
        $this->data['breadcrumb'] = $this->breadcrumbs->show();
        $this->template->admin_render('saleperson/view_saleperson', $this->data);
    }

    public function allsalespersons() {
        $this->load->library('Datatables');
        $this->datatables->select('*');
        $this->datatables->from('salespersons');
        $this->datatables->join('emp_type','emp_type.EmpTypeNo=salespersons.RepType');
        $this->datatables->join('skill_level','skill_level.skill_id=salespersons.Skill');
        echo $this->datatables->generate();
        die();
    }

    public function loadmodal_addsaleperson() {
        // $this->data['title'] = $this->Customer_model->selecttitles();
        $this->data['skill'] = $this->db->select('*')->from('skill_level')->get()->result();
        $this->data['type'] = $this->db->select('*')->from('emp_type')->get()->result();
        $this->data['locations'] = $this->Customer_model->selectlocations();
        $this->load->view('saleperson/salepersonadd_modal', $this->data);
    }

    public function loadmodal_editsaleperson($supplier) {
        $this->data['saleperson'] = $this->Customer_model->get_saleperson($supplier);
        $this->data['skill'] = $this->db->select('*')->from('skill_level')->get()->result();
        $this->data['type'] = $this->db->select('*')->from('emp_type')->get()->result();
        // $this->data['title'] = $this->Customer_model->selecttitles();
        $this->data['locations'] = $this->Customer_model->selectlocations();
        $this->load->view('saleperson/salepersonedit_modal', $this->data);
    }

    public function savesaleperson() {
        $data['RepName'] = $_POST['name'];
        // $data['RepImage'] = $_POST['image'];
        $data['Remark'] = $_POST['remark'];
        $data['EmpNo'] = $_POST['empno'];
        $data['ContactNo'] = $_POST['mobile'];
        $data['RepType'] = $_POST['emp_type'];
        $data['Skill'] = $_POST['skill'];
        $data['LocationCode'] = $_POST['location'];
        $data['Email'] = $_POST['email'];
        $data['IsSalesPerson'] = isset($_POST['issale']) ? $_POST['issale'] : 0;
        $data['IsTec'] = isset($_POST['istec']) ? $_POST['istec'] : 0;
        $data['IsAccount'] = isset($_POST['isacc']) ? $_POST['isacc'] : 0;
        $data['IsActive'] = isset($_POST['isactive']) ? $_POST['isactive'] : 0;
        $result = $this->Customer_model->insert_saleperson($data);
        echo $result;
        die;
    }

    public function editsaleperson($supplier) {
        $data['RepID'] = $_POST['rep_id'];
        $data['RepName'] = $_POST['name'];
         $data['Skill'] = $_POST['skill'];
        // $data['RepImage'] = $_POST['image'];
        $data['Remark'] = $_POST['remark'];
         $data['Skill'] = $_POST['skill'];
        $data['EmpNo'] = $_POST['empno'];
        $data['ContactNo'] = $_POST['mobile'];
        $data['LocationCode'] = $_POST['location'];
        $data['Email'] = $_POST['email'];
       $data['IsSalesPerson'] = isset($_POST['issale']) ? $_POST['issale'] : 0;
        $data['IsTec'] = isset($_POST['istec']) ? $_POST['istec'] : 0;
        $data['IsAccount'] = isset($_POST['isacc']) ? $_POST['isacc'] : 0;
        $data['IsActive'] = isset($_POST['isactive']) ? $_POST['isactive'] : 0;
        $result = $this->Customer_model->update_saleperson($data,$supplier);
        echo $result;
        die;
    }

    public function employeeroutes() {
        $this->breadcrumbs->unshift(1, lang('menu_addcustomer'), 'supplier/employee_routes');
        $this->data['pagetitle'] = 'Daily Employee routes';
        $this->data['breadcrumb'] = $this->breadcrumbs->show();
        $this->data['root'] = $this->db->select()->from('root_list')->get()->result();
        $this->data['emp'] = $this->db->select()->from('salespersons')->get()->result();

        $this->data['employee_routes'] = $this->db->select('r.id, s.RepName, r.inv_date,r.routes,r.code')
        ->from('daily_employee_routes r')
        ->join('salespersons s', 'r.salesperson = s.RepID', 'left')
        ->get()
        ->result();
        $this->template->admin_render('saleperson/employee_routes', $this->data);
    }

    public function saveemployeeroutes()
    {
       
        $this->load->helper('url');

        // Get the POST data
        $salesperson = $this->input->post('salesperson');
        $code = $this->input->post('code');
        $invDate = $this->input->post('invDate');
        $category = $this->input->post('category'); // This will be an array

        // Validate the data
        if (empty($salesperson) || empty($invDate) || empty($category)) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
            return;
        }

        // Prepare the data for saving
        $data = [
            'salesperson' => $salesperson,
            'code' => $code,
            'inv_date' => $invDate,
            'routes' => json_encode($category) 
        ];
        $this->db->insert('daily_employee_routes', $data);
   
        if ($this->db->affected_rows() > 0) {
            $this->session->set_flashdata('success', 'Routes saved successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to save data.');
        }
    

        redirect(base_url('admin/sales/employeeroutes'));
    }

    public function routes() {
          
            $this->breadcrumbs->unshift(1, lang('menu_category'), 'admin/sales/routes');
            $this->page_title->push(('Routes'));
            
            $this->data['pagetitle'] = $this->page_title->show();

         
            $this->data['breadcrumb'] = $this->breadcrumbs->show();

        
            $this->data['root_list'] = $this->db->select('id,name')->from('root_list')->get()->result();
             

     
            $this->template->admin_render('admin/sales/routes', $this->data);
    }


    public function loadmodal_routes() {
        $this->load->view('admin/sales/add-routes', $this->data);
    }

    public function loadmodal_editroutes() {
        $id = $_REQUEST['id'];
        $this->data['trans'] = $this->db->select('*')->where('id',$id)->get('root_list')->row();
        $this->load->view('admin/sales/edit-routes', $this->data);
    }

    public function addRoute() {
        $transactionCode =$this->db->select_max('id')->get('root_list')->row()->id;
        $name = strtoupper($this->input->post('name'));
        
        $data2 = array(
           'id' => ($transactionCode+1),
           'name' => $name
       );
        $this->db->trans_start();
        $this->db->insert('root_list',$data2);
       $this->db->trans_complete();
       $res2 = $this->db->trans_status();
       $data['fb']=$res2;
       $data['id']=($transactionCode+1);
       $data['name']=$name;
       echo json_encode($data);
       die();
    }

    public function editRoute() {
        $transactionCode =$_POST['id'];
        $name =strtoupper($this->input->post('name'));
        
        $data2 = array(
           'id' => ($transactionCode),
           'name' => $name
       );
       $this->db->trans_start();
       $this->db->update('root_list',$data2,array('id' =>$transactionCode));
       $this->db->trans_complete();
       $res2 = $this->db->trans_status();
       $data['fb']=$res2;
       $data['id']=($transactionCode);
       echo json_encode($data);
       die();
   }

}
