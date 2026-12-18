<?php function countryName($where)
    {
    	$CI=&get_instance();
    	$CI->load->database();
    	$query=$CI->db->select('country_name')->get_where('manage_country',['id'=>$where])->row();
    	if($query)
    	{
    		return $query->country_name;		
    	}
    	else
    	{
    		return $query->country_name;
    	}
    }
    
    function serviceName($where)
    { 
        $CI=&get_instance();
        $CI->load->database();
        $query=$CI->db->select('service_name')->get_where('wm_manage_services',['id'=>$where])->row();
        if($query)
        {
            return $query->service_name;       
        }
        else
        {
            return "<span style='color:red;'>No Matching</span>";
        }
    }
    
    function categoryName($where)
    { 
    	$CI=&get_instance();
    	$CI->load->database();
    	$query=$CI->db->select('category_name')->get_where('wm_service_category',['id'=>$where])->row();
    	if($query)
    	{
    		return $query->category_name;		
    	}
    	else
    	{
    		return $query->category_name;
    	}
    }

?>

