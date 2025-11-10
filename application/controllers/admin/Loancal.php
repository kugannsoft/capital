<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Loancal extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->ion_auth->logged_in() OR ! $this->ion_auth->is_admin()) {
            redirect('auth/login', 'refresh');
        }
      
        date_default_timezone_set("Asia/Colombo");
    }

    public function index() {
        
        //  $this->breadcrumbs->unshift(1, lang('Loancal'), 'admin/Loancal');
         $this->page_title->push('Loan Calculation');
        $this->data['pagetitle'] = $this->page_title->show();
        $this->data['breadcrumb'] = $this->breadcrumbs->show();
        $this->template->admin_render('loan/loancal', $this->data);
    }

}