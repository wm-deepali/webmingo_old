<?php
class Front_model extends CI_Model
{
    public function getData($tbl)
    {
        $query = $this->db->get($tbl);
        return $query->result();
    }
	
	public function getWhere($tbl,$where)
	{
	  $query = $this->db->get_where($tbl,$where);
	  return $query->result();
	}
	
	public function getwithLimitOrderBy($tbl,$where,$end_limit,$start_limit,$col,$order)
	{
	  $this->db->order_by($col, $order);
	  $query = $this->db->get_where($tbl,$where,$end_limit,$start_limit); 
	  return $query->result();
	}

	public function getwithLimit($tbl,$where,$end_limit,$start_limit)
	{
	  $query = $this->db->get_where($tbl,$where,$end_limit,$start_limit); 
	  return $query->result();
	}

	public function getwithOrderBy($tbl,$where,$col,$order)
	{
	  $this->db->order_by($col, $order);
	  $query = $this->db->get_where($tbl,$where); 
	  return $query->result();
	}

	public function updateData($tbl,$data,$id)
	{
		$this->db->where('id', $id);
        $this->db->update($tbl, $data);
	}
	public function wallet_balance_update($data,$staff_id)
	{
		$this->db->where('staff_id', $staff_id);
        $this->db->update('wm_crm_wallet', $data);
	}
	
	public function insertData($tbl,$data)
	{
        $this->db->insert($tbl, $data);
		$lid=$this->db->insert_id();
		return $lid;
	}
	
	public function deleteData($tbl,$where)
	{
		$this->db->delete($tbl,$where); 
	}
	function fetch_state_by_country_id($country_id)
	{
		$this->db->select("*");
		$this->db->from("state");
		$this->db->where("country_id",$country_id);
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
			return $query->result();
		}
	}
	function fetch_city_by_state_id($state_id)
	{
		$this->db->select("*");
		$this->db->from("city");
		$this->db->where("state_id",$state_id);
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
			return $query->result();
		}
	}
	
	function getquotationdatabyid($quotation_id)
	{
	    $this->db->select('quotation_from_exclusive_offer.*,business_category.business_category as businesscategoryname');
	    $this->db->from('quotation_from_exclusive_offer');
	    $this->db->where('quotation_from_exclusive_offer.id',$quotation_id);
	    $this->db->join('business_category','business_category.id=quotation_from_exclusive_offer.business_category','left');
	    $query=$this->db->get();
        if($query->num_rows()>0){
            return $query->result_array();
        }
	}
	
	function check_if_subscribers_email_exist($email)
	{
		$this->db->select("*");
		$this->db->from("subscribers");
		$this->db->where("email",$email);
		$query=$this->db->get();
		if($query->num_rows()>0)
		{
			return 1;
		}
	}
}
?>