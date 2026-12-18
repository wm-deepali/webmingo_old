<?php
defined('BASEPATH') OR exit('No direct access script allowed');
class Wm_admin extends CI_Controller  {

	public function __construct()
    {
       parent::__construct();
	   $this->load->model('Admin_model');
	   $this->load->library('form_validation');
	   $this->load->helper('getdata'); 
    }
    public function services_details()
	{
		$data=$this->Admin_model->getData('wm_services');
		return $data;
	}
	public function get_meta()
	{
		$data=$this->Admin_model->getData('wm_meta_tags');
		return $data;
	}

	public function index()
	{
	    error_reporting(0);
		if($this->session->userdata('WmadminLoggedinId')!='')
		{
		  	redirect('wm_admin/wm_home');
		}
		if($this->input->post('btn_login'))
		{
			$this->form_validation->set_rules('password', 'Password', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			if ($this->form_validation->run())
            {
            	$email= $this->input->post('email');
            	$pass= $this->input->post('password');
				$where=array('email'=>$email,'pass'=>md5($pass), 'user_type'=>'1', 'status'=>'1');
				$admin_details = $this->Admin_model->getWhere('wm_users',$where);
				if(count($admin_details)>0)
				{
					$this->session->set_userdata('WmadminLoggedinId',$admin_details[0]->id); 
					$this->session->set_userdata('Wmadminemail',$admin_details[0]->email); 
					$this->session->set_flashdata('success','Login Successfully !!');
                	redirect('wm_admin/wm_home');
				}
				else
				{
					$this->session->set_flashdata('error','Either Email or Password is incorrect');
                	$this->load->view('wm_admin/wm_login');
				}
            }
            else
            {
            	$this->session->set_flashdata('error','Please Enter Required Fields');
                $this->load->view('wm_admin/wm_login');
            }
		}
		$this->load->view('wm_admin/wm_login');
	}

	public function logout()
	{				
	    $this->session->unset_userdata('WmadminLoggedinId');			
	    $this->session->unset_userdata('Wmadminemail');			
		$this->session->sess_destroy();
		redirect('wm_admin/index');
	}
	
	public function wm_home()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['get_careers'] = $this->Admin_model->getData('wm_careers');
		$data['get_quote'] = $this->Admin_model->getData('wm_get_quote');
		$data['get_enquiry'] = $this->Admin_model->getData('wm_enquiry');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/admin',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_enquiry()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['get_enquiry'] = $this->Admin_model->getOrderByData('wm_enquiry');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_enquiry',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function digital_marketting_leads()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['get_enquiry'] = $this->Admin_model->getOrderByData('digital_marketting_leads');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_digital_marketting',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	
	public function manage_career_enquiry()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		// Data is no longer fetched here — the view loads it via AJAX
		// (server-side DataTables) through career_enquiry_datatable() below.
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_career_enquiry');
		$this->load->view('wm_admin/admin_footer');
	}

	public function career_enquiry_datatable()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
			echo json_encode(array('error' => 'Unauthorized'));
			return;
		}
		error_reporting(0);
		// Index order MUST match the visual column order in manage_career_enquiry view
		$columns = array(
			'created_at',        // 0
			'name',               // 1
			'email',               // 2
			'number',              // 3
			'total_experience',    // 4
			'current_ctc',         // 5
			'notice_period',       // 6
			'apply_for',           // 7
			'resume',              // 8 (not orderable, search harmless)
			'status',              // 9
			'id'                   // 10 (Action column placeholder, not orderable)
		);
		$result = $this->Admin_model->getServerSideData('wm_careers', $columns);
		echo json_encode($result);
	}
	
	public function manage_quotation()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['get_quotation_enquiry'] = $this->Admin_model->getOrderByData('wm_get_quote');
		
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_quotation',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function my_account()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/my_account');
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_orders()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['all_orders'] = $this->Admin_model->getData('wm_book');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_orders',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_success_orders()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['all_orders'] = $this->Admin_model->getWhere('wm_book',array('payment_status'=>'1'));
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_success_orders',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_failed_orders()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['all_orders'] = $this->Admin_model->getWhere('wm_book',array('payment_status'=>'0'));
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_failed_orders',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_payment()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['all_payments'] = $this->Admin_model->getData('wm_payment');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_payment',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_success_payment()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['success_payments'] = $this->Admin_model->getWhere('wm_payment',array('payment_status'=>'1'));

		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_success_payment',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_failed_payment()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['failed_payments'] = $this->Admin_model->getWhere('wm_payment',array('payment_status'=>'0'));

		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_failed_payment',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_meta()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		if(!empty($this->input->post('row_id')))
		{
			$id = $this->input->post('row_id');
			$title = $this->input->post('meta_title');
			$description = $this->input->post('description');
			$keywords = $this->input->post('keywords');
			$heading = $this->input->post('page_heading');
			$paragraph = $this->input->post('page_paragraph');
			
			$twitter_card = $this->input->post('twitter_card');
			$og_tag = $this->input->post('og_tag');
			$canonical_url = $this->input->post('canonical_url');
			
			$uparray = array(
			    'title'=>$title,
			    'discription'=>$description,
			    'keywords'=>$keywords,
			    'heading'=>$heading,
			    'paragraph'=>$paragraph,
			    'twitter_card' => $twitter_card,
			    'og_tag' => $og_tag,
			    'canonical_url' => $canonical_url,
			);
			$this->Admin_model->updateData('wm_meta_tags',$uparray,$id);
			$this->session->set_flashdata('success','Updated Successfully!!');
			redirect('wm_admin/manage_meta');
		}
		$data['all_meta'] = $this->get_meta();
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_meta',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_footer_pages()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_footer_pages');
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function edit_footer_page()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/edit_footer_page');
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function add_footer_page()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/add_footer_page');
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function manage_landing_enqiry()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['enquiry'] = $this->Admin_model->getOrderByData('landing_enquiry');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/landing-enquiry',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	public function manage_worldcup_leads()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['enquiry'] = $this->Admin_model->getOrderByData('manage_worldcup_leads');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/worldcup-lead',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	public function manage_ecommerce_leads()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['enquiry'] = $this->Admin_model->getOrderByData('ecommerce_leads');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/ecommerce-lead',$data);
		$this->load->view('wm_admin/admin_footer');
	}
//country name
    public function manage_country()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['category'] = $this->Admin_model->getData('manage_country');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage-country',$data);
		$this->load->view('wm_admin/admin_footer');
	}

	public function update_country($id)
	{
		$data = array(
		    'country_name'=> $this->input->post('country_name')
		);
		$this->Admin_model->updateData('manage_country',$data,$id);
		$this->session->set_flashdata('success','Updated Successfully!!');
		redirect('wm_admin/manage_country');
	}
	
//service category	
	public function manage_service_category()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['category'] = $this->Admin_model->getData('wm_service_category');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/service-category',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function add_service_category()
	{
		$data = array(
		    'category_name'=> $this->input->post('service_name')
		);
		$this->Admin_model->insertData('wm_service_category',$data);
		$this->session->set_flashdata('success','Added Successfully!!');
		redirect('wm_admin/manage_service_category');
	}
	
	public function update_service_category($id)
	{
		$data = array(
		    'category_name'=> $this->input->post('service_name')
		);
		$this->Admin_model->updateData('wm_service_category',$data,$id);
		$this->session->set_flashdata('success','Updated Successfully!!');
		redirect('wm_admin/manage_service_category');
	}
	
	public function manage_service_details()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['country'] = $this->Admin_model->getData('manage_country');
		$data['category'] = $this->Admin_model->getData('wm_service_category');
		$data['service'] = $this->Admin_model->getData('wm_manage_services');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage-service-detail',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function add_service_details()
	{
		$data = array(
		    'country_id'=> $this->input->post('country_id'),
		    'cat_id'=> $this->input->post('cat_id'),
		    'service_name'=> $this->input->post('service_name'),
		    'mrp'=> $this->input->post('mrp'),
		    'offered_price'=> $this->input->post('offered_price'),
		    'discount'=> $this->input->post('discount'),
		    'short_description'=> $this->input->post('short_description'),
		    'details_description'=> $this->input->post('details_description'),
		);
		$this->Admin_model->insertData('wm_manage_services',$data);
		$this->session->set_flashdata('success','Added Successfully!!');
		redirect('wm_admin/manage_service_details');
	}
	
	public function update_service_details($id)
	{
		$data = array(
		    'country_id'=> $this->input->post('country_id'),
		    'cat_id'=> $this->input->post('cat_id'),
		    'service_name'=> $this->input->post('service_name'),
		    'mrp'=> $this->input->post('mrp'),
		    'offered_price'=> $this->input->post('offered_price'),
		    'discount'=> $this->input->post('discount'),
		    'short_description'=> $this->input->post('short_description'),
		    'details_description'=> $this->input->post('details_description'),
		);
		$this->Admin_model->updateData('wm_manage_services',$data,$id);
		$this->session->set_flashdata('success','Added Successfully!!');
		return redirect('wm_admin/manage_service_details');
	}
	
	public function change_status()
	{
		$status = $this->input->post('status');
		$id = $this->input->post('id');
		$tbl_name = $this->input->post('tbl');
		$uparray = array('status'=>$status);
		$this->Admin_model->updateData($tbl_name,$uparray,$id);
		$this->session->set_flashdata('status','Status Changed');
	}
	
	public function enquiryStatus()
	{
		$status = $this->input->post('status');
		$id = $this->input->post('id');
		$tbl_name = $this->input->post('tbl');
		$uparray = array('enquiry_status'=>$status);
		$this->Admin_model->updateData($tbl_name,$uparray,$id);
		$this->session->set_flashdata('status','Status Changed');
	}
	public function dlt_row()
	{
		$id = $this->input->post('id');
		$tbl_name = $this->input->post('tbl');
		$uparray = array('id'=>$id); 
		$this->Admin_model->deleteData($tbl_name,$uparray);
	}
	public function manage_quotation_from_exclusive_offer()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['get_quotation_special_offer'] = $this->Admin_model->getData('quotation_from_exclusive_offer');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage_quotation_from_exclusive_offer',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	
	public function manage_seo_tags()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['all_meta'] = $this->Admin_model->getData('seo_meta_tags');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage-seo-tags',$data);
		$this->load->view('wm_admin/admin_footer');
	}
		
	public function edit_seo_tags($id)
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['all_meta'] = $this->Admin_model->getWhere('seo_meta_tags',['id'=>$id]);
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/edit-seo-tags',$data);
		$this->load->view('wm_admin/admin_footer');
	}

	public function update_seo_tags($id)
	{		
		$uparray = array(
		    'meta_title' => $this->input->post('meta_title'),
		    'meta_description' => $this->input->post('meta_description'),
		    'meta_keywords' => $this->input->post('meta_keywords'),
		    'publisher' => $this->input->post('publisher'),
		    'canonical_link' => $this->input->post('canonical_link'),
		    'og_locale' => $this->input->post('og_locale'),
		   	'og_type' => $this->input->post('og_type'),
		    'og_title' => $this->input->post('og_title'),
		    'og_site_name' => $this->input->post('og_site_name'),
		    'og_img_url' => $this->input->post('og_img_url'),
		    'og_url' => $this->input->post('og_url'),
		    'og_description' => $this->input->post('og_description'),
		    'twitter_card' => $this->input->post('twitter_card'),
		    'twitter_creator' => $this->input->post('twitter_creator'),
		    'twitter_site' => $this->input->post('twitter_site'),
		    'twitter_title' => $this->input->post('twitter_title'),
		    'twitter_img_url' => $this->input->post('twitter_img_url'),
		    'twitter_description' => $this->input->post('twitter_description'),
		    'twitter_domain' => $this->input->post('twitter_domain'),
		);
		$this->Admin_model->updateData('seo_meta_tags',$uparray,$id);
		$this->session->set_flashdata('success','Updated Successfully!!');
		redirect('wm_admin/manage_seo_tags');
	}
	
		
	public function manage_subscribers()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);
		$data['subscribers'] = $this->Admin_model->getData('subscribers');
		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/manage-subscribe',$data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function delete_digital_leads($id)
	{
		echo $id;
		$this->db->where('id', $id);
		$this->db->delete('digital_marketting_leads');
		redirect("wm_admin/digital_marketting_leads");
	}
	
		public function landing_page_enquiry()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
		  	redirect('wm_admin');
		}
		error_reporting(0);

		if(!isset($this->db)) { $this->load->database(); }

		$this->db->select('wm_service_web_enquiries.*,
			(SELECT n.next_followup_date
			 FROM wm_service_web_enquiry_notes n
			 WHERE n.enquiry_id = wm_service_web_enquiries.id
			   AND n.next_followup_date IS NOT NULL
			 ORDER BY n.created_at DESC
			 LIMIT 1) AS next_followup_date', false);

		// Invalid Leads now live on their own page — exclude them here
		$this->db->group_start()
			->where('status !=', 'Invalid Lead')
			->or_where('status', null)
			->group_end();

		$this->db->order_by('id', 'DESC'); // adjust here if original order was different

		$data['get_enquiry'] = $this->db->get('wm_service_web_enquiries')->result();

		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/landing_page_enquiry',$data);
		$this->load->view('wm_admin/admin_footer');
	}

// ===================== Landing Page Enquiry — Manage Lead / Notes =====================

	// Shared whitelists — kept in one place so Add Lead and Edit Lead always
	// accept exactly the same set of values.
	private function allowed_statuses()
	{
		return array(
			'New Lead',
			'Under Follow-up',
			'Quotation Sent',
			'Under Negotiation',
			'Successfully Closed',
			'Not Converted',
			'Invalid Lead',
		);
	}

	private function allowed_service_types()
	{
		return array(
			'Business Website',
			'Custom Development',
			'E-Commerce Website',
			'Multivendor E-Commerce',
			'Classified Portal',
			'E-Learning & LMS',
			'Mobile Application',
			'SEO Services',
			'Social Media Marketing',
			'Meta Ads',
			'Google Adwords',
			'Digital Marketing',
		);
	}

	private function allowed_entity_types()
	{
		return array(
			'Proprietorship Firm',
			'Partnership Firm',
			'Limited Liability Partnership (LLP)',
			'Private Limited Company',
			'Public Limited Company',
			'One Person Company (OPC)',
			'Society / NGO',
			'Trust',
			'Government / Public Sector',
			'Other',
		);
	}

	public function get_lead()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
			echo json_encode(array('success'=>false,'message'=>'Unauthorized'));
			return;
		}
		error_reporting(0);

		$id = $this->input->post('id');
		if(!$id)
		{
			echo json_encode(array('success'=>false,'message'=>'Missing lead id'));
			return;
		}

		$lead_rows = $this->Admin_model->getWhere('wm_service_web_enquiries', array('id'=>$id));
		if(empty($lead_rows))
		{
			echo json_encode(array('success'=>false,'message'=>'Lead not found'));
			return;
		}

		// Notes newest-first (Admin_model has no order-by getWhere, so using $this->db directly)
		if(!isset($this->db)) { $this->load->database(); }
		$notes = $this->db
			->order_by('created_at','DESC')
			->get_where('wm_service_web_enquiry_notes', array('enquiry_id'=>$id))
			->result();

		echo json_encode(array(
			'success'=>true,
			'lead'=>$lead_rows[0],
			'notes'=>$notes,
		));
	}

	public function update_lead()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
			echo json_encode(array('success'=>false,'message'=>'Unauthorized'));
			return;
		}
		error_reporting(0);

		$id = $this->input->post('id');
		if(!$id)
		{
			echo json_encode(array('success'=>false,'message'=>'Missing lead id'));
			return;
		}

		$allowed_lead_types = array('Hot', 'Warm', 'Cold', 'Invalid');

		$lead_type = $this->input->post('lead_type');
		$status = $this->input->post('status');
		$business_name = trim($this->input->post('business_name'));
		$entity_type = $this->input->post('entity_type');

		if(!in_array($lead_type, $allowed_lead_types, true))
		{
		    $lead_type = null;
		}

		if(!in_array($status, $this->allowed_statuses(), true))
		{
		    $status = 'New Lead';
		}

		if(!in_array($entity_type, $this->allowed_entity_types(), true))
		{
		    $entity_type = null;
		}

		// Business Name is optional, but the moment it's filled, Entity Type is required.
		// (The UI already enforces this with an inline alert — this is the server-side backstop.)
		if($business_name !== '' && empty($entity_type))
		{
			echo json_encode(array('success'=>false,'message'=>'Please select Entity Type'));
			return;
		}

		$service_type = $this->input->post('service_type');
		if(!in_array($service_type, $this->allowed_service_types(), true))
		{
		    $service_type = null;
		}

		$data = array(
		    'service_type'  => $service_type,
		    'business_name' => $business_name,
		    'entity_type'   => $entity_type,
		    'gst_number'    => $this->input->post('gst_number'),
		    'cin_number'    => $this->input->post('cin_number'),
		    'full_name'     => $this->input->post('full_name'),
		    'email'         => $this->input->post('email'),
		    'mobile'        => $this->input->post('mobile'),
		    'website'       => $this->input->post('website'),
		    'industry'      => $this->input->post('industry'),
		    'address'       => $this->input->post('address'),
		    'state'         => $this->input->post('state'),
		    'city'          => $this->input->post('city'),
		    'pincode'       => $this->input->post('pincode'),
		    'details'       => $this->input->post('details'),
		    'status'        => $status,
		    'lead_type'     => $lead_type,
		    'not_converted_reason' => ($status === 'Not Converted') ? $this->input->post('not_converted_reason') : null,
		);

		$this->Admin_model->updateData('wm_service_web_enquiries', $data, $id);
		echo json_encode(array('success'=>true,'message'=>'Saved'));
	}

	public function add_note()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
			echo json_encode(array('success'=>false,'message'=>'Unauthorized'));
			return;
		}
		error_reporting(0);

		$enquiry_id = $this->input->post('enquiry_id');
		$note = trim($this->input->post('note'));
		$followup = $this->input->post('next_followup_date'); // optional

		if(!$enquiry_id || $note === '')
		{
			echo json_encode(array('success'=>false,'message'=>'Note text is required'));
			return;
		}

		$data = array(
			'enquiry_id'         => $enquiry_id,
			'note'               => $note,
			'next_followup_date' => ($followup !== '' ? $followup : null), // only saved if a date was picked
			'created_at'         => date('Y-m-d H:i:s'),
		);

		$this->Admin_model->insertData('wm_service_web_enquiry_notes', $data);

		if(!isset($this->db)) { $this->load->database(); }
		$notes = $this->db
			->order_by('created_at','DESC')
			->get_where('wm_service_web_enquiry_notes', array('enquiry_id'=>$enquiry_id))
			->result();

		echo json_encode(array('success'=>true,'notes'=>$notes));
	}

	public function add_lead()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
			echo json_encode(array('success'=>false,'message'=>'Unauthorized'));
			return;
		}
		error_reporting(0);

		// Manual leads — sub_source tells us how the lead came in
		$allowed_sub_source = array('whatsapp', 'call', 'email');
		$sub_source = $this->input->post('sub_source');

		if(!in_array($sub_source, $allowed_sub_source, true))
		{
		    echo json_encode(array(
		        'success' => false,
		        'message' => 'Please select WhatsApp, Call or Email'
		    ));
		    return;
		}

		$full_name = trim($this->input->post('full_name'));
		$mobile = trim($this->input->post('mobile'));

		if(mb_strlen($full_name) < 3)
		{
			echo json_encode(array('success'=>false,'message'=>'Please enter a valid name'));
			return;
		}
		if(!preg_match('/^[6-9]\d{9}$/', $mobile))
		{
			echo json_encode(array('success'=>false,'message'=>'Please enter a valid 10-digit mobile number'));
			return;
		}

		$business_name = trim($this->input->post('business_name'));
		$entity_type = $this->input->post('entity_type');

		if(!in_array($entity_type, $this->allowed_entity_types(), true))
		{
		    $entity_type = null;
		}

		// Business Name is optional, but the moment it's filled, Entity Type is required.
		if($business_name !== '' && empty($entity_type))
		{
			echo json_encode(array('success'=>false,'message'=>'Please select Entity Type'));
			return;
		}

		$allowed_lead_types = array('Hot', 'Warm', 'Cold', 'Invalid');
		$lead_type = $this->input->post('lead_type');

		if($lead_type !== '' && !in_array($lead_type, $allowed_lead_types, true))
		{
		    $lead_type = null;
		}

		$service_type = $this->input->post('service_type');
		if(!in_array($service_type, $this->allowed_service_types(), true))
		{
		    $service_type = null;
		}

		$data = array(
			'status'         => 'New Lead',
			'is_submitted'   => 1,
			'lead_source'    => 'Manual',
			'form_type'      => $sub_source,      // whatsapp | call | email
			'service_id'     => 'E-Commerce Website Development', // same as website leads
			'package'        => 'E-Commerce Website @ 24,999/-',   // same as website leads
			'service_type'   => $service_type,
			'full_name'      => $full_name,
			'business_name'  => $business_name,
			'entity_type'    => $entity_type,
			'gst_number'     => $this->input->post('gst_number'),
			'cin_number'     => $this->input->post('cin_number'),
			'email'          => $this->input->post('email'),
			'country_code'   => '91',
			'mobile'         => $mobile,
			'website'        => $this->input->post('website'),
			'industry'       => $this->input->post('industry'),
			'address'        => $this->input->post('address'),
			'state'          => $this->input->post('state'),
			'city'           => $this->input->post('city'),
			'pincode'        => $this->input->post('pincode'),
			'details'        => $this->input->post('details'),
			'created_at'     => date('Y-m-d H:i:s'),
			'lead_type' => $lead_type,
		);

		$this->Admin_model->insertData('wm_service_web_enquiries', $data);
		echo json_encode(array('success'=>true,'message'=>'Lead added'));
	}
	
	public function get_states()
{
    $states = $this->Admin_model->get_states();
    echo json_encode(['success' => true, 'states' => $states]);
}

public function get_cities()
{
    $state_id = $this->input->post('state_id');
    $cities = $this->Admin_model->get_cities($state_id);
    echo json_encode(['success' => true, 'cities' => $cities]);
}
public function bulk_delete_rows()
{
    header('Content-Type: application/json');

    $ids = $this->input->post('ids');
    $tbl = $this->input->post('tbl');

    // ---------------- Basic validation ----------------
    if (empty($ids) || !is_array($ids)) {
        echo json_encode(['success' => false, 'message' => 'No leads selected.']);
        return;
    }

    // Whitelist allowed tables — prevents arbitrary table deletion via tampered POST data
    $allowed_tables = [
        'wm_service_web_enquiries',
        // add other tables here only if this endpoint is intentionally reused elsewhere
    ];

    if (!in_array($tbl, $allowed_tables, true)) {
        echo json_encode(['success' => false, 'message' => 'Invalid table.']);
        return;
    }

    // Sanitize ids — keep only integers, drop anything else
    $ids = array_filter($ids, function ($id) {
        return is_numeric($id);
    });
    $ids = array_map('intval', $ids);

    if (empty($ids)) {
        echo json_encode(['success' => false, 'message' => 'No valid leads selected.']);
        return;
    }

    // ---------------- Delete ----------------
    $this->db->where_in('id', $ids);
    $deleted = $this->db->delete($tbl);

    if ($deleted) {
        echo json_encode([
            'success' => true,
            'message' => count($ids) . ' lead(s) deleted.',
            'deleted_count' => $this->db->affected_rows()
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Could not delete selected leads.']);
    }
}

	public function view_lead($id)
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
			redirect('wm_admin');
		}
		error_reporting(0);

		if(!$id)
		{
			redirect('wm_admin/landing_page_enquiry');
		}

		$lead_rows = $this->Admin_model->getWhere('wm_service_web_enquiries', array('id'=>$id));
		if(empty($lead_rows))
		{
			redirect('wm_admin/landing_page_enquiry');
		}

		$lead = $lead_rows[0];
		if(is_array($lead)) { $lead = (object) $lead; }

		// ---- Resolve State name (reuses the same model methods the dropdowns use) ----
		$state_map = array();
		foreach ($this->Admin_model->get_states() as $s)
		{
			$s = is_array($s) ? (object) $s : $s;
			$state_map[$s->state_id] = $s->state_name;
		}
		$lead->state_name = (!empty($lead->state) && isset($state_map[$lead->state])) ? $state_map[$lead->state] : '—';

		// ---- Resolve City name ----
		$city_map = array();
		if(!empty($lead->state))
		{
			foreach ($this->Admin_model->get_cities($lead->state) as $c)
			{
				$c = is_array($c) ? (object) $c : $c;
				$city_map[$c->city_id] = $c->city_name;
			}
		}
		$lead->city_name = (!empty($lead->city) && isset($city_map[$lead->city])) ? $city_map[$lead->city] : '—';

		// ---- Notes, newest first ----
		if(!isset($this->db)) { $this->load->database(); }
		$notes = $this->db
			->order_by('created_at','DESC')
			->get_where('wm_service_web_enquiry_notes', array('enquiry_id'=>$id))
			->result();

		$data['lead']  = $lead;
		$data['notes'] = $notes;

		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/view_lead', $data);
		$this->load->view('wm_admin/admin_footer');
	}
	
	public function invalid_leads()
	{
		if($this->session->userdata('WmadminLoggedinId')=='')
		{
			redirect('wm_admin');
		}
		error_reporting(0);

		if(!isset($this->db)) { $this->load->database(); }

		$data['get_enquiry'] = $this->db
			->where('status', 'Invalid Lead')
			->order_by('id', 'DESC')
			->get('wm_service_web_enquiries')
			->result();

		$this->load->view('wm_admin/admin_header');
		$this->load->view('wm_admin/invalid_leads', $data);
		$this->load->view('wm_admin/admin_footer');
	}

}