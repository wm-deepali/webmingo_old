<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Front extends CI_Controller {


  /**
   * Index Page for this controller.
   *
   * Maps to the following URL
   *    http://example.com/index.php/welcome
   *  - or -
   *    http://example.com/index.php/welcome/index
   *  - or -
   * Since this controller is set as the default controller in
   * config/routes.php, it's displayed at http://example.com/
   *
   * So any other public methods not prefixed with an underscore will
   * map to /index.php/welcome/<method_name>
   * @see https://codeigniter.com/user_guide/general/urls.html
   */
  public function __construct()
  {
    parent::__construct();
    include APPPATH . 'views/paypal/paypal_class.php';
    $this->load->library('Paypal_Lib');
    $this->load->helper('captcha');
    $this->load->library('instamojo');
    $this->load->model('Front_model');
    $this->load->library('form_validation');
  }
  
  public function smsApi($contact,$sms)
    {
        //Your authentication key
        $authKey = "305682AwtpjqpRS5ddcd082";
        //Multiple mobiles numbers separated by comma
        $mobileNumber = $contact;
        //Sender ID,While using route4 sender id should be 6 characters long.
        $senderId = "WMINGO";
        //Your message to send, Add URL encoding here.
        $message = urlencode($sms);
        //Define route
        $route = "4";
        //Prepare you post parameters
        $postData = array(
        'authkey' => $authKey,
        'mobiles' => $mobileNumber,
        'message' => $message,
        'sender' => $senderId,
        'route' => $route
        );
        //API URL
        $url="http://sms.webmingo.in/api/sendhttp.php";
        // init the resource
        $ch = curl_init();
        curl_setopt_array($ch, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData
        //,CURLOPT_FOLLOWLOCATION => true
        ));
        //Ignore SSL certificate verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        //get response
        $output = curl_exec($ch);
        //Print error if any
        if(curl_errno($ch))
        {
            echo 'error:' . curl_error($ch);
        }
        curl_close($ch);
        return $output;
    }
    
   public function exclusive_offer()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('special_offer');
    $data['business_category'] = $this->Front_model->getData('business_category');
    $this->load->view('special_offer',$data);
    $this->load->view('footer');
  }
  
  public function fullname_check($str) {
    if (! preg_match('/^[a-zA-Z\s]+$/', $str)) {
        $this->form_validation->set_message('fullname_check', 'The Name can only contain Alphabet and space');
        return FALSE;
    } else {
        return TRUE;
    }
}

public function requirement_check($str)
{
    if(preg_match('/http|www/i',$str)){
        $this->form_validation->set_message('requirement_check', 'We do not Allow URL in Requirements');
        return FALSE;
    }else {
        return TRUE;
    }
}

public function domain_check($str)
{
    $domain_validation = "/^[a-zA-Z0-9-.]+(.com|.in|.co|.info|.name)$/";
    if(preg_match($domain_validation, $str)){
        return TRUE;
    }else{
        $this->form_validation->set_message('domain_check', 'Enter Proper Domain Name');
        return FALSE;
    }
}
  public function addQuotaionFromSpecialOffer()
  {
    $this->form_validation->set_rules('name','customer Name','required|callback_fullname_check');
    $this->form_validation->set_rules('email','customer email','required|valid_email');
    $this->form_validation->set_rules('mobile','customer mobile','required|numeric|exact_length[10]');
    $this->form_validation->set_rules('type','customer category','required');
    $this->form_validation->set_rules('business_name','customer business name','required');
    $this->form_validation->set_rules('business_category','customer business category','required');
    $this->form_validation->set_rules('business_sub_category','customer business sub category','required');
    $this->form_validation->set_rules('business_type','customer business type','required');
    $this->form_validation->set_rules('domain_yes','select yes or no','required');
    $this->form_validation->set_rules('business_requirements','customer business requirements','required|callback_requirement_check');
    $this->form_validation->set_rules('business_timeline','customer business timeline','required');
    if($this->input->post('domain_yes')==="Yes"){
        $this->form_validation->set_rules('domain_name','Domain Name','required|callback_domain_check');
    }
    if($this->form_validation->run())
    {
      $customer_name = $this->input->post('name');
      $customer_email = $this->input->post('email');
      $customer_mobile = $this->input->post('mobile');
      $type = $this->input->post('type');
      $business_name = $this->input->post('business_name');
      $business_category = $this->input->post('business_category');
      $business_sub_category = $this->input->post('business_sub_category');
      $business_type = $this->input->post('business_type');
      $domain_yes = $this->input->post('domain_yes');
      $domain_name = $this->input->post('domain_name');
      $webhosting = $this->input->post('webhosting');
      $front_end_skill = $this->input->post('front_end_skill');
      $Backend_skill = $this->input->post('Backend_skill');
      $business_requirements = $this->input->post('business_requirements');
      $business_timeline = $this->input->post('business_timeline');
      $InArray = array('customer_name'=>$customer_name,'customer_email'=>$customer_email,'customer_mobile'=>$customer_mobile,'type'=>$type,'business_name'=>$business_name,'business_category'=>$business_category,'business_sub_category'=>$business_sub_category,'business_type'=>$business_type,'domain_yes'=>$domain_yes,'domain_name'=>$domain_name,'webhosting'=>$webhosting,'front_end_skill'=>implode(",", $front_end_skill),'Backend_skill'=>implode(",", $Backend_skill),'business_requirements'=>$business_requirements,'business_timeline'=>$business_timeline);
      $InArray = $this->security->xss_clean($InArray);
      $quotation_id = $this->Front_model->insertData('quotation_from_exclusive_offer',$InArray);
      if($quotation_id!='')
      {
$sms="Thank You ".$this->input->post('name')."
for sending your enquiry related to ".$type." at www.webmingo.in
one of our representative will get in touch with you shortly
Call us @ 7607770184
Web Mingo";
$response=$this->smsApi($this->input->post('mobile'),$sms);
$quotationdata=$this->Front_model->getquotationdatabyid($quotation_id);

$header="Quotation Enquiry";
$subject="Quotation Enquiry";
$customerhtmlcontent='<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	
  	<meta name="viewport" content="width=device-width, initial-scale=1.0;">
 	<meta name="format-detection" content="telephone=no"/>
	<style>
/* Reset styles */ 
body { margin: 0; padding: 0; min-width: 100%; width: 100% !important; height: 100% !important;}
body, table, td, div, p, a { -webkit-font-smoothing: antialiased; text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; line-height: 100%; }
table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse !important; border-spacing: 0; }
img { border: 0; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
#outlook a { padding: 0; }
.ReadMsgBody { width: 100%; } .ExternalClass { width: 100%; }
.ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height: 100%; }

/* Rounded corners for advanced mail clients only */ 
@media all and (min-width: 560px) {
	.container { border-radius: 8px; -webkit-border-radius: 8px; -moz-border-radius: 8px; -khtml-border-radius: 8px;}
}

/* Set color for auto links (addresses, dates, etc.) */ 
a, a:hover {
	color: #127DB3;
}
.footer a, .footer a:hover {
	color: #999999;
}

 	</style>
	<title></title>

</head>

<!-- BODY -->
<!-- Set message background color (twice) and text color (twice) -->
<body topmargin="0" rightmargin="0" bottommargin="0" leftmargin="0" marginwidth="0" marginheight="0" width="100%" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; width: 100%; height: 100%; -webkit-font-smoothing: antialiased; text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; line-height: 100%;
	background-color: #F0F0F0;
	color: #000000;"
	bgcolor="#F0F0F0"
	text="#000000">

<!-- SECTION / BACKGROUND -->
<!-- Set message background color one again -->
<table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; width: 100%;" class="background"><tr><td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0;"
	bgcolor="#F0F0F0">

<!-- WRAPPER -->
<!-- Set wrapper width (twice) -->
<table border="0" cellpadding="0" cellspacing="0" align="center"
	width="560" style="border-collapse: collapse; border-spacing: 0; padding: 0; width: inherit;
	max-width: 560px;" class="wrapper">

<!-- End of WRAPPER -->
</table>

<!-- WRAPPER / CONTEINER -->
<!-- Set conteiner background color -->
<table border="0" cellpadding="0" cellspacing="0" align="center"
	bgcolor="#FFFFFF"
	width="560" style="border-collapse: collapse; border-spacing: 0; padding: 0; width: inherit;
	max-width: 560px;" class="container">

	<!-- HEADER -->
	<!-- Set text color and font family ("sans-serif" or "Georgia, serif") -->
	<tr style="background: #f7f7f7;">
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-left: 6.25%; padding-right: 6.25%; width: 87.5%; font-size: 24px; font-weight: bold; line-height: 130%;
			padding-top: 25px;
			color: #000000;
			font-family: sans-serif;" class="header">
			<img src="https://www.webmingo.in/front/img/header/logo-b.png" style="height: 32px; display: block;vertical-align: middle;">
		</td>
	</tr>
	
	<!-- SUBHEADER -->
	<!-- Set text color and font family ("sans-serif" or "Georgia, serif") -->
	<tr>
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-bottom: 3px; padding-left: 6.25%;background: #f7f7f7; padding-right: 6.25%; width: 87.5%; font-size: 17px; font-weight: 300; line-height: 150%;
			padding-top: 5px;
			color: #000000;
			font-family: sans-serif;" class="subheader">
			 <h4 style="margin: 0;">Thank You for Contacting us ! one of our representative will get in touch soon ,your enquiry detail are as follows </h4>
			<span style="font-size: 13px;font-weight: 600;display: inline-block;line-height: 15px;">on '.date("D-m-Y", strtotime($quotationdata[0]["added_date"])).' | </span>
			<span style="font-size: 13px;display: inline-block;line-height: 15px;">Quotation ID - r'.$quotationdata[0]["id"].'</span>
		</td>
	</tr>
	
		
	<tr>
		<td style="font-family:Open Sans,Helvetica,Arial,sans-serif;width:100%">
              <div style="font-family:OpenSans-Semibold,Helvetica,Arial,sans-serif;font-size:17px;color:#666666;padding:30px 20px 25px">Quotation Summary</div>
              <div style="padding: 0 10px;">
								<table class="table table-bordered">
									<tbody><tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Customer Name</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["customer_name"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Customer Email</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["customer_email"].'</td>
									</tr>
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Customer Mobile</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["customer_mobile"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Website Type</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["type"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business Name</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_name"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business Category</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["businesscategoryname"].'</td>
									</tr>
									
									<tr>
									    <th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business SubCategory</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_sub_category"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business Type</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_type"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Domain Name</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["domain_name"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Web Hosting</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["webhosting"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Requirements</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;" colspan="3">'.$quotationdata[0]["business_requirements"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Delivery Expected in</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_timeline"].'</td>
									</tr>
									
								</tbody></table>
           </div>
            </td>
	</tr>
	

	<!-- LINE -->
	<!-- Set line color -->
	<tr>
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-left: 6.25%; padding-right: 6.25%; width: 87.5%;
			padding-top: 25px;" class="line"><hr
			color="#E0E0E0" align="center" width="100%" size="1" noshade style="margin: 0; padding: 0;" />
		</td>
	</tr>

	<!-- PARAGRAPH -->
	<!-- Set text color and font family ("sans-serif" or "Georgia, serif"). Duplicate all text styles in links, including line-height -->
	<tr>
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-left: 6.25%; padding-right: 6.25%; width: 87.5%; font-size: 17px; font-weight: 400; line-height: 160%;
			padding-top: 20px;
			padding-bottom: 25px;
			color: #000000;
			font-family: sans-serif;" class="paragraph">
				Have a&nbsp;question? <a href="mailto:business@webmingo.com" target="_blank" style="color: #127DB3; font-family: sans-serif; font-size: 17px; font-weight: 400; line-height: 160%;">business@webmingo.com</a>
		</td>
	</tr>

<!-- End of WRAPPER -->
</table>

<!-- WRAPPER -->
<!-- Set wrapper width (twice) -->


<!-- End of SECTION / BACKGROUND -->
</td></tr></table>

</body>
</html>';
require_once(APPPATH.'libraries/sendgrid-php/sendgrid-php.php');
$email = new \SendGrid\Mail\Mail(); 
$email->setFrom("business@webmingo.com", "WEBMINGO");
$email->setSubject($subject);
$email->addTo($quotationdata[0]["customer_email"],$quotationdata[0]["customer_name"]);
$email->addContent("text/html",$customerhtmlcontent);
$sendgrid = new \SendGrid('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');
// try {
$response = $sendgrid->send($email);

$htmlcontent='<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	
  	<meta name="viewport" content="width=device-width, initial-scale=1.0;">
 	<meta name="format-detection" content="telephone=no"/>
	<style>
/* Reset styles */ 
body { margin: 0; padding: 0; min-width: 100%; width: 100% !important; height: 100% !important;}
body, table, td, div, p, a { -webkit-font-smoothing: antialiased; text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; line-height: 100%; }
table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse !important; border-spacing: 0; }
img { border: 0; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
#outlook a { padding: 0; }
.ReadMsgBody { width: 100%; } .ExternalClass { width: 100%; }
.ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height: 100%; }

/* Rounded corners for advanced mail clients only */ 
@media all and (min-width: 560px) {
	.container { border-radius: 8px; -webkit-border-radius: 8px; -moz-border-radius: 8px; -khtml-border-radius: 8px;}
}

/* Set color for auto links (addresses, dates, etc.) */ 
a, a:hover {
	color: #127DB3;
}
.footer a, .footer a:hover {
	color: #999999;
}

 	</style>
	<title></title>

</head>

<!-- BODY -->
<!-- Set message background color (twice) and text color (twice) -->
<body topmargin="0" rightmargin="0" bottommargin="0" leftmargin="0" marginwidth="0" marginheight="0" width="100%" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; width: 100%; height: 100%; -webkit-font-smoothing: antialiased; text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; line-height: 100%;
	background-color: #F0F0F0;
	color: #000000;"
	bgcolor="#F0F0F0"
	text="#000000">

<!-- SECTION / BACKGROUND -->
<!-- Set message background color one again -->
<table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; width: 100%;" class="background"><tr><td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0;"
	bgcolor="#F0F0F0">

<!-- WRAPPER -->
<!-- Set wrapper width (twice) -->
<table border="0" cellpadding="0" cellspacing="0" align="center"
	width="560" style="border-collapse: collapse; border-spacing: 0; padding: 0; width: inherit;
	max-width: 560px;" class="wrapper">

<!-- End of WRAPPER -->
</table>

<!-- WRAPPER / CONTEINER -->
<!-- Set conteiner background color -->
<table border="0" cellpadding="0" cellspacing="0" align="center"
	bgcolor="#FFFFFF"
	width="560" style="border-collapse: collapse; border-spacing: 0; padding: 0; width: inherit;
	max-width: 560px;" class="container">

	<!-- HEADER -->
	<!-- Set text color and font family ("sans-serif" or "Georgia, serif") -->
	<tr style="background: #f7f7f7;">
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-left: 6.25%; padding-right: 6.25%; width: 87.5%; font-size: 24px; font-weight: bold; line-height: 130%;
			padding-top: 25px;
			color: #000000;
			font-family: sans-serif;" class="header">
			<img src="https://www.webmingo.in/front/img/header/logo-b.png" style="height: 32px; display: block;vertical-align: middle;">
		</td>
	</tr>
	
	<!-- SUBHEADER -->
	<!-- Set text color and font family ("sans-serif" or "Georgia, serif") -->
	<tr>
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-bottom: 3px; padding-left: 6.25%;background: #f7f7f7; padding-right: 6.25%; width: 87.5%; font-size: 17px; font-weight: 300; line-height: 150%;
			padding-top: 5px;
			color: #000000;
			font-family: sans-serif;" class="subheader">
			 <h4 style="margin: 0;">Quotation Recieved </h4>
			<span style="font-size: 13px;font-weight: 600;display: inline-block;line-height: 15px;">on '.date("D-m-Y", strtotime($quotationdata[0]["added_date"])).' | </span>
			<span style="font-size: 13px;display: inline-block;line-height: 15px;">Quotation ID - r'.$quotationdata[0]["id"].'</span>
		</td>
	</tr>
	
		
	<tr>
		<td style="font-family:Open Sans,Helvetica,Arial,sans-serif;width:100%">
              <div style="font-family:OpenSans-Semibold,Helvetica,Arial,sans-serif;font-size:17px;color:#666666;padding:30px 20px 25px">Quotation Summary</div>
              <div style="padding: 0 10px;">
								<table class="table table-bordered">
									<tbody><tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Customer Name</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["customer_name"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Customer Email</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["customer_email"].'</td>
									</tr>
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Customer Mobile</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["customer_mobile"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Website Type</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["type"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business Name</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_name"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business Category</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["businesscategoryname"].'</td>
									</tr>
									
									<tr>
									    <th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business SubCategory</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_sub_category"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Business Type</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_type"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Domain Name</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["domain_name"].'</td>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Web Hosting</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["webhosting"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Requirements</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;" colspan="3">'.$quotationdata[0]["business_requirements"].'</td>
									</tr>
									
									<tr>
										<th style="border: 1px solid #a2a2a2;color:#333; padding: 5px;text-align:left;font-size: 12px;font-weight: 600;">Delivery Expected in</th>
										<td style="border: 1px solid #a2a2a2; padding: 5px;font-size: 12px;font-weight: 500;">'.$quotationdata[0]["business_timeline"].'</td>
									</tr>
									
								</tbody></table>
           </div>
            </td>
	</tr>
	

	<!-- LINE -->
	<!-- Set line color -->
	<tr>
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-left: 6.25%; padding-right: 6.25%; width: 87.5%;
			padding-top: 25px;" class="line"><hr
			color="#E0E0E0" align="center" width="100%" size="1" noshade style="margin: 0; padding: 0;" />
		</td>
	</tr>

	<!-- PARAGRAPH -->
	<!-- Set text color and font family ("sans-serif" or "Georgia, serif"). Duplicate all text styles in links, including line-height -->
	<tr>
		<td align="center" valign="top" style="border-collapse: collapse; border-spacing: 0; margin: 0; padding: 0; padding-left: 6.25%; padding-right: 6.25%; width: 87.5%; font-size: 17px; font-weight: 400; line-height: 160%;
			padding-top: 20px;
			padding-bottom: 25px;
			color: #000000;
			font-family: sans-serif;" class="paragraph">
				Have a&nbsp;question? <a href="mailto:business@webmingo.com" target="_blank" style="color: #127DB3; font-family: sans-serif; font-size: 17px; font-weight: 400; line-height: 160%;">business@webmingo.com</a>
		</td>
	</tr>

<!-- End of WRAPPER -->
</table>

<!-- WRAPPER -->
<!-- Set wrapper width (twice) -->


<!-- End of SECTION / BACKGROUND -->
</td></tr></table>

</body>
</html>';
require_once(APPPATH.'libraries/sendgrid-php/sendgrid-php.php');
$email = new \SendGrid\Mail\Mail(); 
$email->setFrom("business@webmingo.com", "WEBMINGO");
$email->setSubject($subject);
$email->addTo("webmingo@gmail.com","WEBMINGO");
$email->addContent("text/html",$htmlcontent);
$sendgrid = new \SendGrid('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');
$response = $sendgrid->send($email);
        $this->session->set_flashdata('success','Your Quotation has been submitted, Our Operator will contact you soon!');
        $this->session->unset_userdata('category');
        redirect('Front/exclusive_offer');
      }
      else
      {
        $this->session->set_flashdata('error','Your Quotation has not been submitted, Please try again');
        redirect('Front/exclusive_offer');
      }
    }
    else
    {
        $this->exclusive_offer();
    }
  }
 
  public function services_details()
  {
    $data=$this->Front_model->getData('wm_services');
    return $data;
  }
  public function countries()
  {
    $data=$this->Front_model->getData('wm_countries');
    return $data;
  }
  public function metadata($page_name)
  {
    $arrayfe = array('page'=>$page_name);
    $data = $this->Front_model->getWhere('wm_meta_tags',$arrayfe);
    return $data;
  }
  public function index()
  {
    error_reporting('0');
    $data['meta_data'] = $this->metadata('index');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    if($this->input->post('submit'))
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('mobile', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('website', 'Website', 'required');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      $this->form_validation->set_rules('userCaptcha', 'Captcha', 'required|callback_check_captcha');
      $userCaptcha = $this->input->post('userCaptcha');
      if ($this->form_validation->run())
      {
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('mobile');
        $website= $this->input->post('website');
        $about= $this->input->post('about');
        $inArray=array('name' => $name,'mobile_no' => $mobile,'email' => $email,'about' => $about,'website' => $website);
        $customer_id=$this->Front_model->insertData('wm_get_quote',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('business@webmingo.com','Business Enquiry Confirmation');
          $this->email->subject('Thank You, We have received your enquiry - Web Mingo Team');
          $message2='<p>Dear '.$name.' ,</p>
          <p>Thank You for connecting with Web Mingo I.T. Solutions</p>
          <p>One of our expert from the business team will get in touch with you within 24 hours, to discuss about your query.</p>
          <p>Have a nice day!</p>
          <p>Regards</p>
          <p>Web Mingo IT Solutions Pvt. Ltd</p>
          <p><img src="http://webmingo.in/front/img/header/logo-b.png" style="max-width:100%; height:75px;"></p>
          <p>Address : 316, Sahara Shopping Centre, Faizabad Rd, <br>Indira Nagar, Lucknow - 226016, U.P. India</p>
          <p>&nbsp;</p>
          <p>Mobile Number : +91-7607770184, 7499366724</p>
          <p>Landline Number : +91-522-4044248</p>
          <p>For Sales Enquiry : <a href="mailto:business@webmingo.com">business@webmingo.com</a></p>
          <p>For Career Opportunity : <a href="mailto:hr@webmingo.com">hr@webmingo.com</a></p>
          <p>For Support : <a href="mailto:support@webmingo.com">support@webmingo.com</a></p>
          <p>For Training : <a href="mailto:training@webmingo.com">training@webmingo.com</a></p>
          <p>Website : <a href="http://webmingo.com/">www.webmingo.com</a> | <a href="http://webmingo.in/">www.webmingo.in</a>  </p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('webmingo@gmail.com ');
          $this->email->from('business@webmingo.com');
          $this->email->subject('Get a quote- Lead Quotation Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Company Name:</th>
          <th>Current Website:</th>
          <th>Website:</th>
          <th>Budget:</th>
          <th>Msg:</th>

          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$website."</td>
          <td>".$about."</td>

          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Contacting-us! We will get back to you soon !!');
          redirect('thank_you/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/index/');
        }
      }
      else
      {
        echo '';
      }
    }
     // numeric random number for captcha
      $random_number = substr(number_format(time() * rand(),0,'',''),0,6);
      // setting up captcha config
      $vals = array(
             'word' => $random_number,
             'img_path' => './captcha_images/',
             'img_url' => base_url().'captcha_images/',
             'img_width' => 140,
             'img_height' => 32,
             'expiration' => 7200
            );
      $data['captcha'] = create_captcha($vals);
      $this->session->set_userdata('captchaWord',$data['captcha']['word']);
    $this->load->view('header',$data);
    $this->load->view('index',$data);
    $this->load->view('footer');
  }
  public function check_captcha($str){
    $word = $this->session->userdata('captchaWord');
    if(strcmp(strtoupper($str),strtoupper($word)) == 0){
      return true;
    }
    else{
      $this->form_validation->set_message('check_captcha', 'Please enter correct words!');
      return false;
    }
  }
  public function convertCurrency($amount, $from, $to)
  {

    //     $endpoint = 'convert';
    //     $access_key = '377ab54431f3f499116ce420d98fc137';

    //     $from = $from;
    //     $to = $to;
    //     $amount = $amount;

    //     // initialize CURL:
    //     $ch = curl_init('https://apilayer.net/api/'.$endpoint.'?access_key='.$access_key.'&from='.$from.'&to='.$to.'&amount='.$amount.'');   
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    //     // get the (still encoded) JSON data:
    //     $json = curl_exec($ch);
    //     curl_close($ch);

    //     // Decode JSON response:
    //     $conversionResult = json_decode($json, true);

    //     // access the conversion result
    //     echo $conversionResult['result'];
    //   exit;




    $amount = urlencode($amount);
    $from_Currency = urlencode($from);
    $to_Currency = urlencode($to);
    $data = file_get_contents("https://finance.google.com/finance/converter?a=$amount&from=$from_Currency&to=$to_Currency");  
    preg_match("/<span class=bld>(.*)<\/span>/",$data, $converted);
    $converted = preg_replace("/[^0-9.]/", "", $converted[1]);
    return number_format(round($converted, 3),2);
  }

  public function pay_now()
  {
    error_reporting('0');
    if($this->input->post('pay_submit'))
    {
      $this->form_validation->set_rules('customer_name', 'Username', 'required');
      $this->form_validation->set_rules('customer_contact', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email_addr', 'Email', 'required|valid_email');
      $this->form_validation->set_rules('purpose', 'Purpose', 'required');
      $this->form_validation->set_rules('addr', 'Address', 'required');
      $this->form_validation->set_rules('country', 'Country', 'required');
      $this->form_validation->set_rules('zipcode', 'Zipcode', 'required');
      $this->form_validation->set_rules('amount', 'Amount', 'required');
      $this->form_validation->set_rules('currency', 'Currency', 'required');
      if ($this->form_validation->run())
      {
        $name= $this->input->post('customer_name');
        $email= $this->input->post('email_addr');
        $mobile= $this->input->post('customer_contact');
        $purpose= $this->input->post('purpose');
        $addr= $this->input->post('addr');
        $country= $this->input->post('country');
        $state= $this->input->post('state');
        $city= $this->input->post('city');
        $currency= $this->input->post('currency');
        $amount= $this->input->post('amount');
        $zipcode= $this->input->post('zipcode');
        $order_id = "WM-".time().mt_rand();
        $inFArray=array('name' => $name,'phone' => $mobile,'email' => $email,'address' => $addr,'purpose' => $purpose,'address' => $addr,'country' => $country,'state' => $state,'city' => $city,'currency' => $currency,'zipcode' => $zipcode,'amount' => $amount,'order_id' => $order_id);
        $payment_id=$this->Front_model->insertData('wm_payment',$inFArray);
        $item_info = $this->Front_model->getWhere('wm_services',array('id'=>$purpose));
        $country_data = $this->Front_model->getWhere('wm_countries',array('id'=>$country));
        $state_name="";
        $city_name="";
        if($state!="")
        {
          $state_data = $this->Front_model->getWhere('wm_state',array('state_id'=>$state));
          $state_name = $state_data[0]->state_name;
        }
        if($city!="")
        {
          $city_data = $this->Front_model->getWhere('wm_city',array('city_id'=>$city));
          $city_name = $city_data[0]->city_name;
        }
        $country_name = $country_data[0]->name;
        $item_name = $item_info[0]->service_name;
        if($currency=="2")
        {
          $amount = $amount*71.90;
          $amount = number_format(round($amount, 3),2);
        }
        if($this->input->post('pay_submit')=="Pay With Instamojo")
        {
          $pay = $this->instamojo->pay_request( 

            $amount = "200" , 
            $purpose = "TEST" , 
            $buyer_name = "Tariq" , 
            $email = "webmingo@gmail.com" , 
            $phone = "8009512345" ,
            $send_email = 'TRUE' , 
            $send_sms = 'TRUE' , 
            $repeated = 'FALSE'
          );
          $redirect_url = $pay['longurl']   ;
          redirect($redirect_url,'refresh') ;
        }
        else if($this->input->post('pay_submit')=="Pay With Paypal")
        {
          $returnURL = base_url().'Front/success/'.$payment_id;
          $cancelURL = base_url().'Front/cancel/'.$payment_id;
          $notifyURL = base_url().'Front/ipn/'.$payment_id;
                    // Add fields to paypal form
          $this->paypal_lib->add_field('return', $returnURL);
          $this->paypal_lib->add_field('cancel_return', $cancelURL);
          $this->paypal_lib->add_field('notify_url', $notifyURL);
          $this->paypal_lib->add_field('item_name', $item_name);
          $this->paypal_lib->add_field('custom', $payment_id);
          $this->paypal_lib->add_field('item_number', "1");
          $this->paypal_lib->add_field('amount', $amount);
          $this->paypal_lib->add_field('address1', $addr);
          $this->paypal_lib->add_field('city', $city_name);
          $this->paypal_lib->add_field('state', $state_name);
          $this->paypal_lib->add_field('country', $country_name);
          $this->paypal_lib->add_field('zip', $zipcode);
          $this->paypal_lib->add_field('email', $email);
          $this->paypal_lib->paypal_auto_form();
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        redirect('front/index/');
      }
    }
  }
  public function get_all()
  {
    $result = $this->instamojo->all_payment_request();

    print_r($result);
  }
  public function pay_request()
  {

    $pay = $this->instamojo->pay_request( 

      $amount = "200" , 
      $purpose = "TEST" , 
      $buyer_name = "rbbqq" , 
      $email = "webmingo@gmail.com" , 
      $phone = "74xxxx6724" ,
      $send_email = 'TRUE' , 
      $send_sms = 'TRUE' , 
      $repeated = 'FALSE'

    );


    $payment_id = $pay['id'];  // <= Payment Id
                    // print_r($pay) ; <=  Prints all the data from the request
  }
  public function status()
  {
    $requestId  = '84c04c212ccb4a8ba8c87e35ec4a2511'  ; // $reqid generated using pay_request()
    $status     = $this->instamojo->status($requestId);
    print_r($status);
  }
  public function payment_status()
  {
    $requestId = '84c04c212ccb4a8ba8c87e35ec4a2511'  ;
    $status    = $this->instamojo->status($requestId);

    print_r($status) ;
  }
  public function show()
  {
    $data['request_id'] = '84c04c212ccb4a8ba8c87e35ec4a2511' ;
    $this->load->view('instamojo' ,$data);
  }



  public function success($payment_id)
  {
    error_reporting('0');
    $data['payment_status'] = "1";

    $this->Front_model->updateData('wm_payment',$data,$payment_id);
    $data['paymenInfo'] = $this->Front_model->getWhere('wm_payment',array('id'=>$payment_id));
    $data['item_info'] = $this->Front_model->getWhere('wm_services',array('id'=>$data['paymenInfo'][0]->purpose));
    $data['meta_data'] = $this->metadata('response');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $this->load->view('response',$data);
    $this->load->view('footer');
  }
  public function cancel($payment_id)
  {
    error_reporting('0');
    $data['payment_status'] = "2";
    $this->Front_model->updateData('wm_payment',$data,$payment_id);
    $data['paymenInfo'] = $this->Front_model->getWhere('wm_payment',array('id'=>$payment_id));
    $data['item_info'] = $this->Front_model->getWhere('wm_services',array('id'=>$data['paymenInfo'][0]->purpose));
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('response');
    $this->load->view('response',$data);
    $this->load->view('footer');
  }
  public function ipn($payment_id)
  {
    $paypalInfo = $this->input->post();
    if(!empty($paypalInfo))
    {
      $ipnCheck = $this->paypal_lib->validate_ipn($paypalInfo);
      if($ipnCheck)
      {
            // Insert the transaction data in the database
        $data['transaction_id']  = $paypalInfo["txn_id"];
        $data['updated_at'] = date("Y-m-d H:i:s");
        $this->Front_model->updateData('wm_payment',$data,$payment_id);
      }
    }
  }
  public function success_exclusive($payment_id)
  {
    error_reporting('0');
    $data['payment_status'] = "1";
    $this->Front_model->updateData('wm_book',$data,$payment_id);
    $data['paymenInfo'] = $this->Front_model->getWhere('wm_book',array('id'=>$payment_id));
    $data['meta_data'] = $this->metadata('response');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $this->load->view('exclusive_response',$data);
    $this->load->view('footer');
  }
  public function cancel_exclusive($payment_id)
  {
    error_reporting('0');
    $data['payment_status'] = "2";
    $this->Front_model->updateData('wm_book',$data,$payment_id);

    $data['paymenInfo'] = $this->Front_model->getWhere('wm_book',array('id'=>$payment_id));
    $data['meta_data'] = $this->metadata('response');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $this->load->view('exclusive_response',$data);
    $this->load->view('footer');
  }
  public function ipn_exclusive($book_id)
  {
    $paypalInfo = $this->input->post();
    if(!empty($paypalInfo))
    {
      $ipnCheck = $this->paypal_lib->validate_ipn($paypalInfo);
      if($ipnCheck)
      {
            // Insert the transaction data in the database
        $data['transaction_id']  = $paypalInfo["txn_id"];
        $data['updated_at'] = date("Y-m-d H:i:s");
        $this->Front_model->updateData('wm_book',$data,$book_id);
      }
    }
  }

public function not_found()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $this->load->view('header_inner',$data);
    $this->load->view('not_found');
    $this->load->view('footer');
  }
  public function about_us()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('about');
    $this->load->view('header_inner',$data);
    $this->load->view('about_us');
    $this->load->view('footer');
  }
  public function life_at_webmingo()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('life_at_webmingo');
    $this->load->view('header_inner',$data);
    $this->load->view('life_at_webmingo');
    $this->load->view('footer');
  }
  public function opening_for_web_designer()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_web_designer');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);

          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of Web Designer');
          $message2='<p>Hello '.$name.' ,</p>
          <p>TWe have received your Career Enquiry for the Post of Web Designer, </p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('Web Designer - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_web_designer/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_web_designer/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_web_designer');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_web_designer');
    $this->load->view('footer');
  }
  public function opening_for_php_interns()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_php_interns');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);

          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of PHP Internship');
          $message2='<p>Hello '.$name.' ,</p>
          <p>TWe have received your Career Enquiry for the Post of PHP Internship, </p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('PHP Internship - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_php_interns/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_php_interns/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_php_interns');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_php_interns');
    $this->load->view('footer');
  }
  public function opening_for_seo_interns()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_seo_interns');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);

          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of SEO Internship');
          $message2='<p>Hello '.$name.' ,</p>
          <p>TWe have received your Career Enquiry for the Post of SEO Internship, </p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('SEO Internship - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_seo_interns/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_seo_interns/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_seo_interns');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_seo_interns');
    $this->load->view('footer');
  }
  public function opening_for_php_developer()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_php_developer');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);

          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_php_developer/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_php_developer/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_php_developer');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_php_developer');
    $this->load->view('footer');
  }
  public function opening_for_meanstack_developer()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_meanstack_developer');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);

          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of MEAN Stack Developer');
          $message2='<p>Hello '.$name.' ,</p>
          <p>TWe have received your Career Enquiry for the Post of MEAN Stack Developer, </p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('Web Designer - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact you If your Resume got Short-listed !');
          redirect('front/opening_for_meanstack_developer/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_meanstack_developer/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_meanstack_developer');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_meanstack_developer');
    $this->load->view('footer');
  }
  public function opening_for_sales_executive()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_sales_executive');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);

          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of opening for sales executive');
          $message2='<p>Hello '.$name.' ,</p>
          <p>We have received your Career Enquiry for the Post of opening for sales executive,</p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('opening for sales executive - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_sales_executive/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_sales_executive/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_sales_executive');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_sales_executive');
    $this->load->view('footer');
  }
  public function opening_for_business_development()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_business_development');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);

          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of Opening for business development');
          $message2='<p>Hello '.$name.' ,</p>
          <p>We have received your Career Enquiry for the Post of Opening for business development</p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('Opening for business development - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_business_development/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_business_development/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_business_development');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_business_development');
    $this->load->view('footer');
  }
  public function opening_for_wordpress_developer()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_wordpress_developer');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);
          
          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of Opening for Wordpress developer');
          $message2='<p>Hello '.$name.' ,</p>
          <p>We have received your Career Enquiry for the Post of Opening for Wordpress Developer</p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('Opening for business development - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_wordpress_developer/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_wordpress_developer/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_wordpress_developer');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_wordpress_developer');
    $this->load->view('footer');
  }
  public function opening_for_seo_executive()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('opening_for_seo_executive');
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      if (empty($_FILES['resume']['name']))
      {
        $this->form_validation->set_rules('resume', 'Resume', 'required');
      }
      if ($this->form_validation->run())
      {
        $apply_for = $this->input->post('post');
        $name= $this->input->post('name');
        $email= $this->input->post('email');
        $mobile= $this->input->post('phone');
        $document = $_FILES['resume']['name'];
        if(!empty($document))
        {
          $path = './uploads/Resume/';
          $rand=rand(0000,9999);
          $time=time();
          $fileName=$_FILES['resume']['name'];
          $exName=explode('.',$fileName);
          $extension=end($exName);
          
          $file_name=$rand.$time.".".$extension;
          $target_file = $path.$file_name;

          move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file);
          
          $document=$file_name;
        }
        else
        {
          $document="";
        }
        $inArray=array('name' => $name,'number' => $mobile,'email' => $email,'apply_for' => $apply_for,'resume' => $document);
        $customer_id=$this->Front_model->insertData('wm_careers',$inArray);
        if($customer_id!="")
        {
          $this->email->to($email);
          $this->email->from('superadmin@webmingo.com','Career Enquiry Confirmation');
          $this->email->subject('Thank You !! For Sending your Career Enquiry for the Post of Opening for SEO Executive');
          $message2='<p>Hello '.$name.' ,</p>
          <p>We have received your Career Enquiry for the Post of Opening for SEO Executive</p>
          <p>We will contact you soon after shortlisting your profile,</p>
          <p>Regards</p>
          <p>HR</p>
          <p>Web Mingo IT Solutions Pvt. Ltd.</p>';
          $this->email->message($message2);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->email->to('hr@webmingo.com');
          $this->email->from('superadmin@webmingo.com');
          $this->email->subject('Opening for SEO Executive - Job Enquiry');
          $message1 = "<table border='1'>
          <tr>
          <th>Date Time:</th>
          <th>Name:</th>
          <th>Email:</th>
          <th>Phone No:</th>
          <th>Post:</th>
          <th>Document:</th>
          </tr>
          <tr>
          <td>".date('Y-m-d H:i:s')."</td>
          <td>".$name."</td>
          <td>".$email."</td>
          <td>".$mobile."</td>
          <td>".$apply_for."</td>
          <td>http://webmingo.in/".$file['file_name']."</td>
          </tr>
          </table>";
          $this->email->message($message1);
          $this->email->set_mailtype("html");
          $this->email->send();
          $this->session->set_flashdata('success','Thank You for Apply! We will contact You If your Resume got Short-listed !');
          redirect('front/opening_for_seo_executive/');
        }
        else
        {
          $this->session->set_flashdata('error','Something went worng please try again later !');
          redirect('front/opening_for_seo_executive/');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        $this->load->view('header_inner',$data);
        $this->load->view('opening_for_seo_executive');
        $this->load->view('footer');
      }
    }
    $this->load->view('header_inner',$data);
    $this->load->view('opening_for_seo_executive');
    $this->load->view('footer');
  }
  public function web_designing()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('web_designing');
    $this->load->view('header_inner',$data);
    $this->load->view('web_designing');
    $this->load->view('footer');
  }
  public function ecommerce_development()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('ecommerce_development');
    $this->load->view('header_inner',$data);
    $this->load->view('ecommerce_development');
    $this->load->view('footer');
  }
  public function digital_marketing()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('digital_marketing');
    $this->load->view('header_inner',$data);
    $this->load->view('digital_marketing');
    $this->load->view('footer');
  }
  public function design_and_branding()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('design_and_branding');
    $this->load->view('header_inner',$data);
    $this->load->view('design_and_branding');
    $this->load->view('footer');
  }
  public function erp_and_crm_softwares()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('erp_and_crm_softwares');
    $this->load->view('header_inner',$data);
    $this->load->view('erp_and_crm_softwares');
    $this->load->view('footer');
  }
  public function mobile_app_development()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('mobile_app_development');
    $this->load->view('header_inner',$data);
    $this->load->view('mobile_app_development');
    $this->load->view('footer');
  }
  public function shopify_and_wordpress_development()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('shopify_and_wordpress_development');
    $this->load->view('header_inner',$data);
    $this->load->view('shopify_and_wordpress_development');
    $this->load->view('footer');
  }
  public function our_works()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('our_works');
    $this->load->view('header_inner',$data);
    $this->load->view('our_works');
    $this->load->view('footer');
  }
  public function contact_us()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('contact');
    $this->load->view('header_inner',$data);
    $this->load->view('contact');
    $this->load->view('footer');
  }
  public function get_quote()
  {
      error_reporting('0');
     $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('get_quote');
    $data['services_details'] = $this->services_details();
    if($this->input->post())
    {
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('company_name', 'Company Name', 'required');
      // $this->form_validation->set_rules('website[]', 'Website', 'required');
      // $this->form_validation->set_rules('budget[]', 'Budget', 'required');
      $this->form_validation->set_rules('mobile', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('budget_type', 'Currencey', 'required');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      $this->form_validation->set_rules('userCaptcha', 'Captcha', 'required|callback_check_captcha');
      $userCaptcha = $this->input->post('userCaptcha');
      if ($this->form_validation->run())
            {
              $company_name = $this->input->post('company_name');
              $budget_type = $this->input->post('budget_type');
              if($budget_type=='1'){
                $budget_type1="Rupee (INR)";
              }
              else{
                $budget_type1="Dollar ($)";
              }
              $current_website = $this->input->post('current_website');
              $budget_pro = $this->input->post('budget');

              if($budget_pro[0]!="")
              {

                $budget = $budget_pro[0];

              }
              else if($budget_pro[1]!="")
              {
                $budget = $budget_pro[1];
              }
              $name= $this->input->post('name');
              $email= $this->input->post('email');
              $mobile= $this->input->post('mobile');
              $website= implode(',',$this->input->post('website'));

              $about= $this->input->post('msg');
              $inArray=array('name' => $name,'mobile_no' => $mobile,'email' => $email,'about' => $about,'website' => $website,'current_website' => $current_website,'budget_type' => $budget_type1,'company_name' => $company_name,'budget' => $budget);
              $customer_id=$this->Front_model->insertData('wm_get_quote',$inArray);
              if($customer_id!="")
              {
                $this->email->to($email);
      $this->email->from('business@webmingo.com','Business Enquiry Confirmation');
      $this->email->subject('Thank You, We have received your enquiry - Web Mingo Team');
      $message2='<p>Dear '.$name.' ,</p>
                              <p>Thank You for connecting with Web Mingo I.T. Solutions</p>
                              <p>One of our expert from the business team will get in touch with you within 24 hours, to discuss about your query.</p>
                              <p>Have a nice day!</p>
                              <p>Regards</p>
                              <p>Web Mingo IT Solutions Pvt. Ltd</p>
                              <p><img src="http://webmingo.in/front/img/header/logo-b.png" style="max-width:100%; height:75px;"></p>
                              <p>Address : 316, Sahara Shopping Centre, Faizabad Rd, <br>Indira Nagar, Lucknow - 226016, U.P. India</p>
                              <p>&nbsp;</p>
                              <p>Mobile Number : +91-7607770184, 7499366724</p>
                              <p>Landline Number : +91-522-4044248</p>
                              <p>For Sales Enquiry : <a href="mailto:business@webmingo.com">business@webmingo.com</a></p>
                              <p>For Career Opportunity : <a href="mailto:hr@webmingo.com">hr@webmingo.com</a></p>
                              <p>For Support : <a href="mailto:support@webmingo.com">support@webmingo.com</a></p>
                              <p>For Training : <a href="mailto:training@webmingo.com">training@webmingo.com</a></p>
                              <p>Website : <a href="http://webmingo.com/">www.webmingo.com</a> | <a href="http://webmingo.in/">www.webmingo.in</a>  </p>';
                              $this->email->message($message2);
      $this->email->set_mailtype("html");
      $this->email->send();
      $this->email->to('brijeshjaiswal091@gmail.com');
      $this->email->from('business@webmingo.com');
      $this->email->subject('Get a quote- Lead Quotation Enquiry');
      $message1 = "<table border='1'>
      <tr>
      <th>Date Time:</th>
      <th>Name:</th>
      <th>Email:</th>
      <th>Phone No:</th>
      <th>Company Name:</th>
      <th>Current Website:</th>
      <th>Website:</th>
      <th>Budget:</th>
      <th>Budget Type:</th>
     
      </tr>
      <tr>
      <td>".date('Y-m-d H:i:s')."</td>
      <td>".$name."</td>
      <td>".$email."</td>
      <td>".$mobile."</td>
      <td>".$company_name."</td>
      <td>".$current_website."</td>
      <td>".$website."</td>
      <td>".$budget."</td>
      <td>".$budget_type1."</td>
     
      </tr>
      </table>";
      $this->email->message($message1);
      $this->email->set_mailtype("html");
      $this->email->send();
                $this->session->set_flashdata('success','Thank You for Contacting-us! We will get back to you soon !!');
                  redirect('front/get_quote/');
              }
              else
              {
                $this->session->set_flashdata('error','Something went worng please try again later !');
                  redirect('front/get_quote/');
              }
            }
            else
            {
              echo '';
            }
    }
    $random_number = substr(number_format(time() * rand(),0,'',''),0,6);
      $vals = array(
             'word' => $random_number,
             'img_path' => './captcha_images/',
             'img_url' => base_url().'captcha_images/',
             'img_width' => 250,
             'img_height' => 50,
             'expiration' => 7200
            );
    $data['captcha'] = create_captcha($vals);
    $this->session->set_userdata('captchaWord',$data['captcha']['word']);
    $this->load->view('header_inner',$data);
    $this->load->view('get_quote',$data);
    $this->load->view('footer');
    
  }
  public function enquiry()
  {
      error_reporting('0');
     $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('enquiry');
    if($this->input->post())
    {
      // print_r($this->input->post()); exit;
      $this->form_validation->set_rules('name', 'Username', 'required');
      $this->form_validation->set_rules('phone', 'Mobile Number ', 'required|numeric|max_length[15]');
      $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
      $this->form_validation->set_rules('subject', 'Subject', 'required');
      $this->form_validation->set_rules('userCaptcha', 'Captcha', 'required|callback_check_captcha');
      $userCaptcha = $this->input->post('userCaptcha');
      if ($this->form_validation->run())
            {
              $enquiry_for = $this->input->post('subject');
              $name= $this->input->post('name');
              $email= $this->input->post('email');
              $mobile= $this->input->post('phone');
              $msg= $this->input->post('message');

              $inArray=array('name' => $name,'mobile' => $mobile,'email' => $email,'enquiry_for' => $enquiry_for,'msg' => $msg);
              // print_r($inArray); exit;
              $customer_id=$this->Front_model->insertData('wm_enquiry',$inArray);
              if($customer_id!="")
              {
                $this->email->to($email);
      $this->email->from('business@webmingo.com','Business Enquiry Confirmation');
      $this->email->subject('Thank You, We have received your enquiry - Web Mingo Team');
      $message2='<p>Dear '.$name.' ,</p>
                              <p>Thank You for connecting with Web Mingo I.T. Solutions</p>
                              <p>One of our expert from the business team will get in touch with you within 24 hours, to discuss about your query.</p>
                              <p>Have a nice day!</p>
                              <p>Regards</p>
                              <p>Web Mingo IT Solutions Pvt. Ltd</p>
                              <p><img src="http://webmingo.in/front/img/header/logo-b.png" style="max-width:100%; height:75px;"></p>
                              <p>Address : 316, Sahara Shopping Centre, Faizabad Rd, <br>Indira Nagar, Lucknow - 226016, U.P. India</p>
                              <p>&nbsp;</p>
                              <p>Mobile Number : +91-7607770184, 7499366724</p>
                              <p>Landline Number : +91-522-4044248</p>
                              <p>For Sales Enquiry : <a href="mailto:business@webmingo.com">business@webmingo.com</a></p>
                              <p>For Career Opportunity : <a href="mailto:hr@webmingo.com">hr@webmingo.com</a></p>
                              <p>For Support : <a href="mailto:support@webmingo.com">support@webmingo.com</a></p>
                              <p>For Training : <a href="mailto:training@webmingo.com">training@webmingo.com</a></p>
                              <p>Website : <a href="http://webmingo.com/">www.webmingo.com</a> | <a href="http://webmingo.in/">www.webmingo.in</a>  </p>';
                              $this->email->message($message2);
      $this->email->set_mailtype("html");
      $this->email->send();
      $this->email->to('webmingo@gmail.com ');
      $this->email->from('business@webmingo.com');
      $this->email->subject('ENQUIRY LEAD FROM WEB MINGO');
      $message1 = "<table border='1'>
      <tr>
      <th>Date Time:</th>
      <th>Name:</th>
      <th>Email:</th>
      <th>Phone No:</th>
      <th>Subject:</th>
      <th>Message:</th>
     
      </tr>
      <tr>
      <td>".date('Y-m-d H:i:s')."</td>
      <td>".$name."</td>
      <td>".$email."</td>
      <td>".$mobile."</td>
      <td>".$enquiry_for."</td>
      <td>".$msg."</td>
     
      </tr>
      </table>";
      $this->email->message($message1);
      $this->email->set_mailtype("html");
      $this->email->send();
                $this->session->set_flashdata('success','Thank You for Contacting-us! We will get back to you soon !!');
                  redirect('front/enquiry/');
              }
              else
              {
                $this->session->set_flashdata('error','Something went worng please try again later !');
                  redirect('front/enquiry/');
              }
            }
            else
            {
              echo '';
            }
    }
     $random_number = substr(number_format(time() * rand(),0,'',''),0,6);
      $vals = array(
             'word' => $random_number,
             'img_path' => './captcha_images/',
             'img_url' => base_url().'captcha_images/',
             'img_width' => 250,
             'img_height' => 50,
             'expiration' => 7200
            );
    $data['captcha'] = create_captcha($vals);
    $this->session->set_userdata('captchaWord',$data['captcha']['word']);
    $this->load->view('header_inner',$data);
    $this->load->view('enquiry');
    $this->load->view('footer');
  }
  public function terms_and_conditions()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('terms_and_conditions');
    $this->load->view('header_inner',$data);
    $this->load->view('terms_and_conditions');
    $this->load->view('footer');
  }
  public function offer_terms()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('offer_terms');
    $this->load->view('header_inner',$data);
    $this->load->view('offer_terms');
    $this->load->view('footer');
  }
  public function privacy_policy()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('privacy_policy');
    $this->load->view('header_inner',$data);
    $this->load->view('privacy_policy');
    $this->load->view('footer');
  }
  public function refund_policy()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('refund_policy');
    $this->load->view('header_inner',$data);
    $this->load->view('refund_policy');
    $this->load->view('footer');
  }
  public function thank_you()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('response');
    $this->load->view('header_inner',$data);
    $this->load->view('thank_you');
    $this->load->view('footer');
  }
  public function response()
  {
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('response');
    $this->load->view('response');
    $this->load->view('footer');
  }
  public function exclusive_offer1()
  {
    error_reporting('0');

    $this->form_validation->set_rules('name', 'Username', 'required');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('business_entity', 'Subject', 'required');
    $this->form_validation->set_rules('business_cat', 'Subject', 'required');
    $this->form_validation->set_rules('addr', 'Subject', 'required');
    $this->form_validation->set_rules('country', 'Subject', 'required');
    $this->form_validation->set_rules('zipcode', 'Subject', 'required');
    if ($this->form_validation->run())
    {
      $name=$this->input->post('name');
      $email=$this->input->post('email');
      $business_entity=$this->input->post('business_entity');
      $business_cat=$this->input->post('business_cat');
      $addr=$this->input->post('addr');
      $country=$this->input->post('country');
      $state=$this->input->post('state');
      $city=$this->input->post('city');
      $describe=$this->input->post('describe');
      $zipcode=$this->input->post('zipcode');
      $order_id = "WM-".time().mt_rand();
      $amount = "3000";
      $inbookarray = array('full_name'=>$name,'email'=>$email,'business_entity'=>$business_entity,'business_cat'=>$business_cat,'address'=>$addr,'country'=>$country,'state'=>$state,'city'=>$city,'describe_project  '=>$describe,'order_id'=>$order_id,'zipcode'=>$zipcode,'amount'=>$amount);
      $book_id=$this->Front_model->insertData('wm_book',$inbookarray);
      if($book_id!="")
      {
        $this->session->set_flashdata('success','Added Successfully !!');
        redirect('front/secure_checkout/'.$book_id);
      }
      else
      {
        $this->session->set_flashdata('error','Something went worng please try again later !');
        redirect('exclusive_offer');
      }
    }
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('exclusive_offer');
    $this->load->view('exclusive_offer',$data);
    $this->load->view('footer');
  }
  function secure_checkout($book_id='')
  {
    if(!empty($book_id))
    {
      $book_id1 = array('id'=>$book_id);
      $data['book_data'] = $this->Front_model->getWhere('wm_book',$book_id1);
    }
    // print_r($this->input->post()); exit;
    if($this->input->post('pay_submit'))
    {
      $book_id2 = array('id'=>$book_id);
      $book_data_exclusive = $this->Front_model->getWhere('wm_book',$book_id2);
      $amount = $book_data_exclusive[0]->amount;
      $state= $book_data_exclusive[0]->state;
      $city= $book_data_exclusive[0]->city;
      $country= $book_data_exclusive[0]->country;
      $country_data = $this->Front_model->getWhere('wm_countries',array('id'=>$country));
      $state_name="";
      $city_name="";
      if($state!="")
      {
        $state_data = $this->Front_model->getWhere('wm_state',array('state_id'=>$state));
        $state_name = $state_data[0]->state_name;
      }
      if($city!="")
      {
        $city_data = $this->Front_model->getWhere('wm_city',array('city_id'=>$city));
        $city_name = $city_data[0]->city_name;
      }
      $country_name = $country_data[0]->name;
      $book_id = $book_data_exclusive[0]->id;
      $returnURL = base_url().'Front/success_exclusive/'.$book_id;
      $cancelURL = base_url().'Front/cancel_exclusive/'.$book_id;
      $notifyURL = base_url().'Front/ipn_exclusive/'.$book_id;
      $item_name = "One Page Layout With Domain and Hosting";
      $address = $book_data_exclusive[0]->address;
      $zipcode = $book_data_exclusive[0]->zipcode;
      $email = $book_data_exclusive[0]->email;
      // Add fields to paypal form
      $this->paypal_lib->add_field('return', $returnURL);
      $this->paypal_lib->add_field('cancel_return', $cancelURL);
      $this->paypal_lib->add_field('notify_url', $notifyURL);
      $this->paypal_lib->add_field('item_name', $item_name);
      $this->paypal_lib->add_field('custom', $book_id);
      $this->paypal_lib->add_field('item_number', "1");
      $this->paypal_lib->add_field('amount', $amount);
      $this->paypal_lib->add_field('address1', $address);
      $this->paypal_lib->add_field('city', $city_name);
      $this->paypal_lib->add_field('state', $state_name);
      $this->paypal_lib->add_field('country', $country_name);
      $this->paypal_lib->add_field('zip', $zipcode);
      $this->paypal_lib->add_field('email', $email);
      $this->paypal_lib->paypal_auto_form();
    }
    error_reporting('0');
    $data['countries'] = $this->countries();
    $data['services_details'] = $this->services_details();
    $data['meta_data'] = $this->metadata('shopping_cart');
    $this->load->view('header_inner',$data);
    $this->load->view('shopping_cart');
    $this->load->view('footer');
  }
  public function fetch_state_by_country_id()
  {
    if($this->input->post("country_id"))
    {
      $country_id=$this->input->post("country_id");
      $where = array('country_id'=>$country_id);
      $result=$this->Front_model->getWhere('wm_state',$where);
      $htm = '<option value="">Select State</option>';
      if(isset($result) && !empty($result))
      {
        foreach ($result as $key)
        {
          $htm .= '<option value="'.$key->state_id.'">'.$key->state_name.'</option>';
        }
      }
      echo $htm;
    }
  }
  
 
  
  public function fetch_city_by_state_id()
  {
    if($this->input->post("state_id"))
    {
      $state_id=$this->input->post("state_id");

      $where = array('state_id'=>$state_id);
      $result=$this->Front_model->getWhere('wm_city',$where);
      $htm = '<option value="">Select City</option>';
      if(isset($result) && !empty($result))
      {
        foreach ($result as $key)
        {
          $htm .= '<option value="'.$key->city_id.'">'.$key->city_name.'</option>';
        }
      }
      echo $htm;
    }
  }
  
   
  public function fetch_business_sub_category_by_business_category_id()
  {
    if($this->input->post("id"))
    {
      $business_category_id =$this->input->post("id");
      $where = array('business_category_id'=>$business_category_id);
      $result=$this->Front_model->getWhere('business_sub_category',$where);
      $htm = '<option value="">Select Sub Category</option>';
      if(isset($result) && !empty($result))
      {
        foreach ($result as $key)
        {
          $htm .= '<option value="'.$key->business_category_id.'">'.$key->business_sub_category.'</option>';
        }
      }
      echo $htm;
    }
  }
  
  
}
