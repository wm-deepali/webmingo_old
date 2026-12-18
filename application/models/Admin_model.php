<?php
class Admin_model extends CI_Model
{
    public function getData($tbl)
    {
        $query = $this->db->get($tbl);
        return $query->result();
    }
    
    public function getOrderByData($tbl)
    {
        $query = $this->db->order_by('id','DESC')->get($tbl);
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
	public function countData($tbl)
	{
		$this->db->from($tbl);
		$data = $this->db->get();
		return $data->num_rows();
		
	}
	public function countWhere($tbl,$where)
	{
		$this->db->where($where);
		$this->db->from($tbl);
		$data = $this->db->get();
		return $data->num_rows();
	}

	/**
	 * Generic DataTables server-side processing.
	 * Reusable for any admin listing page — just pass the table name
	 * and the column list (must match the DataTable's column order).
	 *
	 * $tbl     - table name
	 * $columns - array of DB column names, in the SAME ORDER as the
	 *            DataTable's visual columns (index-aligned for ordering + search)
	 * $where   - optional extra conditions, e.g. array('status' => '1')
	 */
	public function getServerSideData($tbl, $columns, $where = array())
	{
		$draw         = intval($this->input->post('draw'));
		$start        = intval($this->input->post('start'));
		$length       = intval($this->input->post('length'));
		$search_value = $this->input->post('search')['value'] ?? '';
		$order_index  = $this->input->post('order')[0]['column'] ?? 0;
		$order_dir    = $this->input->post('order')[0]['dir'] ?? 'desc';
		$order_col    = $columns[$order_index] ?? $columns[0];

		// Total records (unfiltered)
		if (!empty($where)) {
			$this->db->where($where);
		}
		$recordsTotal = $this->db->count_all_results($tbl);

		// Filtered count
		if (!empty($where)) {
			$this->db->where($where);
		}
		if ($search_value !== '') {
			$this->db->group_start();
			foreach ($columns as $col) {
				$this->db->or_like($col, $search_value);
			}
			$this->db->group_end();
		}
		$recordsFiltered = $this->db->count_all_results($tbl);

		// Page data
		if (!empty($where)) {
			$this->db->where($where);
		}
		if ($search_value !== '') {
			$this->db->group_start();
			foreach ($columns as $col) {
				$this->db->or_like($col, $search_value);
			}
			$this->db->group_end();
		}
		$this->db->order_by($order_col, $order_dir);
		if ($length != -1) {
			$this->db->limit($length, $start);
		}
		$query = $this->db->get($tbl);

		return array(
			'draw'            => $draw,
			'recordsTotal'    => $recordsTotal,
			'recordsFiltered' => $recordsFiltered,
			'data'            => $query->result()
		);
	}
	
public function get_states($country_id = 100)
{
    return $this->db->select('state_id, state_name')
                    ->from('wm_state')
                    ->where('country_id', $country_id)
                    ->order_by('state_name', 'ASC')
                    ->get()
                    ->result();
}

public function get_cities($state_id)
{
    return $this->db->select('city_id, city_name')
                     ->from('wm_city')
                     ->where('state_id', $state_id)
                     ->order_by('city_name', 'ASC')
                     ->get()->result();
}
}
?>