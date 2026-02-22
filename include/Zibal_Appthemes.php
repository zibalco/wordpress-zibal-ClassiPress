<?php
ob_start();
if (!defined( 'ABSPATH' )) 
	exit;
add_action( 'init', 'zibal_app_gateway_load', 1);
function zibal_app_gateway_load() {
	
	if (!class_exists('APP_Gateway') || !current_theme_supports('app-payments')) 
		return;
		
	
	if ( !function_exists('Zibal_Appthemes_Iran_Currencies') && !function_exists('NasimNet_Appthemes_Iran_Currencies') )
	{
	
		function Zibal_Appthemes_Iran_Currencies() {
			$Iran_Currency = array('IRR' => 'ریال', 'IRT' => 'تومان');
			foreach ($Iran_Currency as $k => $v)
			{
				$details = array('symbol' => $v, 'name' => $v.' ایران' );
				APP_Currencies::add_currency( $k, $details );
			}
			return true;
		}
		Zibal_Appthemes_Iran_Currencies();
	
	}
	
	define( 'ZIBALAP', 'Appthemes_Zibal');
	
	class Zibal_Gateway extends APP_Gateway {
		
		protected $options;
		
		public function __construct() {
			
			$title = trim(get_option(ZIBALAP."_title"));
			if (!$title) 
				$title = __( 'درگاه پرداخت زیبال', ZIBALAP );
			
			parent::__construct( 'zibal', array(
					'admin' 	=> __( 'زیبال', ZIBALAP ),
					'dropdown' 	=> $title
				) 
			);
		
		}
		
		public function create_form( $order, $options ){ 
        }
		
		public function form() {
			$title   	  = __( 'درگاه پرداخت زیبال', ZIBALAP );
			$description  = '<strong>'.__( 'تنظیمات درگاه زیبال', ZIBALAP ) . '</strong>';
			$fields = array(
					array(
							'name'			=> 'title',
							'title'       	=> __( 'نام نمایشی درگاه', ZIBALAP ),
							'type'        	=> 'text',
							'default'     	=> __( 'درگاه پرداخت زیبال', ZIBALAP ),
							'desc' 			=> '<p>'.__( 'عنوان نمایشی درگاه پرداخت', ZIBALAP ).'</p>'
					),
					array(
							'name'			=> 'merchant',
							'title' 		=> '<br/>'.__('مرچنت', ZIBALAP ),
							'type' 			=> 'text',
							'default' 		=> '',
							'desc' 			=> '<p>'.__("مرچنت زیبال", ZIBALAP).'</p>'
					),
					array(
							'name'			=> 'query',
							'title' 		=> '<br/>'.__('نام لاتین درگاه', ZIBALAP ),
							'type' 			=> 'text',
							'default' 		=> 'Zibal',
							'desc' 			=> '<p>'.__("این نام در هنگام بازگشت از بانک در آدرس بازگشت از بانک نمایان خواهد شد . از به کاربردن حروف زائد و فاصله جدا خودداری نمایید .", ZIBALAP).'</p>'
					),
					array(
							'name'			=> 'success_massage',
							'title'       => __( 'پیام پرداخت موفق', ZIBALAP ),
							'type'        => 'textarea',
							'desc' => __( '<br/>متن پیامی که میخواهید بعد از پرداخت موفق به کاربر نمایش دهید را وارد نمایید . همچنین می توانید از شورت کد {transaction_id} برای نمایش کد رهگیری (شماره سند) زیبال استفاده نمایید .', ZIBALAP ),
							'default'     => __( 'با تشکر از شما . سفارش شما با موفقیت پرداخت شد .', ZIBALAP ),
							'extra' => array(
								'style' => 'width:500px;height:100px'
							),
					),
					array(
							'name'			=> 'failed_massage',
							'title'       => __( 'پیام پرداخت ناموفق', ZIBALAP ),
							'type'        => 'textarea',
							'desc' => __( '<br/>متن پیامی که میخواهید بعد از پرداخت ناموفق به کاربر نمایش دهید را وارد نمایید . همچنین می توانید از شورت کد {fault} برای نمایش دلیل خطای رخ داده استفاده نمایید . این دلیل خطا از سایت زیبال ارسال میگردد .', ZIBALAP ),
							'default'     => __( 'پرداخت شما ناموفق بوده است . لطفا مجددا تلاش نمایید یا در صورت بروز اشکال با مدیر سایت تماس بگیرید .', ZIBALAP ),
							'extra' => array(
								'style' => 'width:500px;height:100px'
							),
					),
					array(
							'name'			=> 'cancelled_massage',
							'title'       => __( 'پیام انصراف از پرداخت', ZIBALAP ),
							'type'        => 'textarea',
							'desc' => __( '<br/>متن پیامی که میخواهید بعد از انصراف کاربر از پرداخت نمایش دهید را وارد نمایید . این پیام بعد از بازگشت از بانک نمایش داده خواهد شد .', ZIBALAP ),
							'default'     => __( 'پرداخت به دلیل انصراف شما ناتمام باقی ماند .', ZIBALAP ),
							'extra' => array(
								'style' => 'width:500px;height:100px'
							),
					)
			);
			
			if (isset($_POST["gateways"]["zibal"]["title"]) && strip_tags($_POST["gateways"]["zibal"]["title"])) 
				update_option(ZIBALAP."_title", strip_tags($_POST["gateways"]["zibal"]["title"]));
			
			
			if (isset($_POST["gateways"]["zibal"]["success_massage"])) 
				update_option(ZIBALAP."_success_massage", $_POST["gateways"]["zibal"]["success_massage"]);

			
			if (isset($_POST["gateways"]["zibal"]["failed_massage"])) 
				update_option(ZIBALAP."_failed_massage", $_POST["gateways"]["zibal"]["failed_massage"]);

			
			if (isset($_POST["gateways"]["zibal"]["cancelled_massage"])) 
				update_option(ZIBALAP."_cancelled_massage", $_POST["gateways"]["zibal"]["cancelled_massage"]);
			
			
			$config = array( array(
							'title' => $title."<br/><br/><div style='font-size:13px;font-weight:normal;'>".$description."</div><br/>",
							'fields' => $fields
				)
			);
			return apply_filters( 'appthemes_zibal_settings_form', $config );
		}
	
		public function process( $order, $options ){
			Proccess_Zibal_Gateway ($order, $options, false);
			return true;
		}
	}
	appthemes_register_gateway( 'Zibal_Gateway' );	
	
		
	class APP_Escrow_Zibal extends Zibal_Gateway implements APP_Escrow_Payment_Processor {
		
		public function supports( $service = 'instant' ){
			switch ( $service ) {
				case 'escrow':
					return true;
				break;
				default:
					return parent::supports( $service );
				break;
			}
		}
		
		public function form() {
			$fields = parent::form();
			return apply_filters( 'appthemes_zibal_escrow_settings_form', $fields );
		}
		
		public function user_form() {
			$fields = array(
				'title' => __( 'اطلاعات پرداخت کاربر', ZIBALAP ),
				'fields' => array(
					array(
						'title' => __( 'نام بانک', ZIBALAP ),
						'type' => 'text',
						'name' => 'BANK',
						'extra' => array(
							'class' => 'text regular-text',
						),
						'desc' => __( 'نام بانک صادر کننده عابر بانک', ZIBALAP ),
					),
					array(
						'title' => __( 'شماره 16 رقمی کارت', ZIBALAP ),
						'type' => 'text',
						'name' => 'card-Number',
						'extra' => array(
							'class' => 'text regular-text',
						),
						'desc' => __( 'شماره 16 رقمی کارت بانکی خود را وارد کنید .', ZIBALAP ),
					),
				),
			);
			return apply_filters( 'appthemes_zibal_escrow_user_settings_form', $fields );
		}
		
		public function get_details( APP_Escrow_Order $order, array $options ) {
		}	
		
		public function process_escrow( APP_Escrow_Order $order, array $options ) {
			Proccess_Zibal_Gateway ($order, $options, true);
			return true;
		}


		public function complete_escrow( APP_Escrow_Order $order, array $options ) {

		}

		public function fail_escrow( APP_Escrow_Order $order, array $options ) {

		}

	}
	
	add_action( 'init', 'Zibal_Appthemes_Init_Escrow', 15 );
	function Zibal_Appthemes_Init_Escrow() {

		if (function_exists('appthemes_is_escrow_enabled') && appthemes_is_escrow_enabled()) {
	
			appthemes_register_gateway( 'APP_Escrow_Zibal' );	
		
			add_action('parse_request', 'Zibal_escrow_parse_request');
			function Zibal_escrow_parse_request() {
				if (stripos($_SERVER["REQUEST_URI"], "/transfer-funds/") === 0 && isset($_GET['oid']) && intval($_GET['oid'])){
					$order = appthemes_get_order( intval($_GET['oid']) );
					if ($order && is_object($order) && $order->get_gateway() == "zibal" && $order->is_escrow())
					{
						$url = $order->get_return_url();
						if ($url && !stripos($url, $_SERVER["REQUEST_URI"])) { wp_redirect($url); die; }
					}
				}
				return true;
			}
			
			add_action('hrb_before_workspace_project_details', 'Zibal_escrow_pay');
			function Zibal_escrow_pay(){
				$order = (get_the_ID()) ? appthemes_get_order_connected_to( get_the_ID() ) : "";
				
			if ($order && is_object($order) && $order->is_escrow() && $order->get_author() == get_current_user_id() && $order->get_status() != APPTHEMES_ORDER_PAID )
				echo '<a href="'.($order->get_gateway()=="zibal" ? $order->get_return_url() : site_url("transfer-funds/?oid=".$order->get_id())).'"><span class="label right project-status">'.__( 'Transfer Funds Now &#187;', ZIBALAP ).'</span></a>';
				return true;
			}
		
		}
	
	}
		
	function Proccess_Zibal_Gateway ( $order, $options, $escrow = false )	{
		
		$options["title"] 	= $options["title"] ? $options["title"] : __('درگاه پرداخت زیبال', ZIBALAP);

		$query = $options["query"] ? $options["query"] : 'zibal';
		$user			= $order->get_author();
		$recipient = get_user_by( 'id', $order->get_author() );
		$order_id 		= $order->get_id();
		$order_currency = $order->get_currency();
		$amount	= $order->get_total();
		$status = appthemes_get_order($order_id)->get_status();
		
		if (!$order || !$order_id || !$amount || ($escrow && !$order->is_escrow()))
			throw new Exception('متاسفانه برخی متغیر های مورد نیاز برای شماره سفارش ' . $order_id . ' وجود ندارد و امکان پرداخت وجود ندارد .');
		
		if ( $status == APPTHEMES_ORDER_COMPLETED || $status == APPTHEMES_ORDER_PAID  || $status == APPTHEMES_ORDER_ACTIVATED) {
			echo '<h2>' . __( 'اخطار !', ZIBALAP ) . '</h2>' . PHP_EOL;
			echo "<div align='center'>";
			echo "تراکنش قبلا انجام شده است .<br/><br/>";
			echo "</div>";
		}
		else {
			if (!$user && !$escrow) 
				$user = __( 'مهمان', ZIBALAP );
			if (!$user){
				echo '<h2>' . __( 'اخطار !', ZIBALAP ) . '</h2>' . PHP_EOL;
				echo "<div align='center'><a href='".wp_login_url(get_permalink())."'>".__( 'شما باید وارد سایت شوید . برای ورود به سایت کلیک نمایید .', ZIBALAP )."</a></div>";
			}
			elseif ($amount < 0){
				echo '<h2>' . __( 'خطا !', ZIBALAP ) . '</h2>' . PHP_EOL;
				echo "<div class='notice error alert-box'>".__( 'مبلغ پرداخت کوچک تر از صفر است و امکان پرداخت وجود ندارد . این موضوع را با مدیر سایت در میان بگذارید .', ZIBALAP )."</div>";
			}
			elseif ( $amount == 0 ) {
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Success_before', $order_id, $options, $escrow );
				do_action( 'Appthemes_Return_from_Gateway_Success_before', $order_id, $options, $escrow );
			
				if ($escrow)
				{
					$item = $order->get_item();
					$order->paid(); 
				}
				else
				{
					$order->complete(); 
				}
				
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Success_after', $order_id, $options, $escrow );
				do_action( 'Appthemes_Return_from_Gateway_Success_after', $order_id, $options, $escrow );
			
				wp_redirect( $order->get_return_url() );
				exit;
			}
			else if ( !isset($_GET['checkout_gateway']) ) {
				Send_to_Zibal_Gateway ( $order, $options, $escrow );
			}
			else if ( isset($_GET['checkout_gateway']) and $_GET['checkout_gateway'] == $query ) {
				Return_from_Zibal_Gateway ( $order, $options, $escrow );
			}
		}
		return true;
	}
	
	
	function Send_to_Zibal_Gateway ( $order, $options, $escrow = false ) {
		
		if ( isset($_GET['checkout_gateway']))
			return;
		ob_start();
		
		$query = $options["query"] ? $options["query"] : 'zibal';
		$user			= $order->get_author();
		$recipient = get_user_by( 'id', $order->get_author() );
		$order_id 		= $order->get_id();
		$order_currency = $order->get_currency();
		$amount	= $order->get_total();
		
		update_post_meta( $order_id, '_checked', 'no' );
		
		$Amount = intval($amount);
		if ( strtolower($order_currency) == strtolower('IRT') || strtolower($order_currency) == strtolower('تومان') )
				$Amount = $Amount * 10;
			
		$MerchantID = $options["merchant"];
		$Description = 'پرداخت به شماره سفارش : '.$order_id.' | پرداخت کننده : '.($recipient->display_name ? $recipient->display_name : $recipient->user_email);
		$Mobile = $recipient->user_email ? $recipient->user_email : '';
		$CallbackURL = add_query_arg( 'checkout_gateway' , $query , $order->get_return_url() );
					
				
		$Description = apply_filters( 'Appthemes_Zibal_Description', $Description, $order_id );
		$Mobile = apply_filters( 'Appthemes_Zibal_Mobile', $Mobile, $order_id );
		do_action( 'Appthemes_Zibal_Gateway_Payment', $order_id, $options, $escrow, $Description, $Mobile );
		do_action( 'Appthemes_Gateway_Payment', $order_id, $options, $escrow );
					
				
		$data = array(
			"merchant" => $MerchantID,
			"amount" => $Amount,
			"callbackUrl" => $CallbackURL,
			"description" => $Description,
			"mobile" => $Mobile
		);
		$jsonData = json_encode($data);
		$ch = curl_init('https://gateway.zibal.ir/v1/request');
		curl_setopt($ch, CURLOPT_USERAGENT, 'Zibal Rest Api v1');
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json',
			'Content-Length: ' . strlen($jsonData)
		));

		$result = curl_exec($ch);
		$err = curl_error($ch);
		$result = json_decode($result, true);
		curl_close($ch);
					
		if ($err) {
			echo '<h1 class="single dotted">'.__('وضعیت پرداخت', ZIBALAP).'</h1><br/>';
			echo "<div class='notice error alert-box'>cURL Error #:" . $err . "</div>";
			$order->log( 'خطا در اتصال به درگاه زیبال: ' . $err ,'failed');
		} else {
			if (isset($result['result']) && $result['result'] == 100) {
				
				do_action( 'Appthemes_Zibal_Before_Send_to_Gateway', $order_id, $options, $escrow );
				do_action( 'Appthemes_Before_Send_to_Gateway', $order_id, $options, $escrow );
				
				update_post_meta( $order_id, '_zibal_trackId', $result['trackId'] );
				
				ob_end_flush();
				ob_end_clean();
				if (!headers_sent()) {
					header('Location: https://gateway.zibal.ir/start/'.$result['trackId']);
					exit;
				}
				else {
					$redirect_page = 'https://gateway.zibal.ir/start/'.$result['trackId'];
					echo "<script type='text/javascript'>window.onload = function () { top.location.href = '" . $redirect_page . "'; };</script>";
					exit;
				}		
			}
			else {
				$fault = isset($result['result']) ? $result['result'] : 0;
				
				do_action( 'Appthemes_Zibal_Send_to_Gateway_Failed_before', $order_id, $options, $escrow, $fault );
				do_action( 'Appthemes_Send_to_Gateway_Failed_before', $order_id, $options, $escrow, $fault );
				
				echo '<h1 class="single dotted">'.__('وضعیت پرداخت', ZIBALAP).'</h1><br/>';
				$Note = sprintf( __( 'خطا در هنگام ارسال به بانک : %s', ZIBALAP), Appthemes_Fault_Zibal($fault) );
				$Note = apply_filters( 'Appthemes_Zibal_Send_to_Gateway_Failed_Note', $Note, $order_id, $fault );
				echo "<div class='notice error alert-box'>".$Note."</div>";
					
				$order->log( sprintf( __( 'خطا در هنگام ارسال به بانک : %s', ZIBALAP), Appthemes_Fault_Zibal($fault) ) ,'failed');
				
				do_action( 'Appthemes_Zibal_Send_to_Gateway_Failed_after', $order_id, $options, $escrow, $fault );
				do_action( 'Appthemes_Send_to_Gateway_Failed_after', $order_id, $options, $escrow, $fault );
			}
		}		
		
	}
	
	
	
	function Return_from_Zibal_Gateway ( $order, $options, $escrow = false ) {
		
		$query = $options["query"] ? $options["query"] : 'zibal';
		if ( !isset($_GET['checkout_gateway']) || ( isset($_GET['checkout_gateway']) and $_GET['checkout_gateway'] != $query ) )
			return;
		ob_start();
		$user_id			= $order->get_author();
		$recipient = get_user_by( 'id', $order->get_author() );
		$order_id 		= $order->get_id();
		$order = appthemes_get_order( $order_id );
		$order_currency = $order->get_currency();
		$amount	= $order->get_total();
		$checked = get_post_meta( $order_id, '_checked', true );
		echo '<h1 class="single dotted">'.__('وضعیت پرداخت', ZIBALAP).'</h1><br/>';
	
		
		$Amount = intval($amount);
		if ( strtolower($order_currency) == strtolower('IRT') || strtolower($order_currency) == strtolower('تومان') )
				$Amount = $Amount * 10;
			
		$pay_Status = get_post_meta( $order_id, '_pay_Status', true ) ? get_post_meta( $order_id, '_pay_Status', true ) : '';
		$pay_trackId = get_post_meta( $order_id, '_zibal_trackId', true ) ? get_post_meta( $order_id, '_zibal_trackId', true ) : '';
		
		$pay_Status = isset($_GET['success']) ? $_GET['success'] : $pay_Status;
		$pay_trackId = isset($_GET['trackId']) ? $_GET['trackId'] : $pay_trackId;
		
		if ( isset($_GET['success']) )
			update_post_meta( $order_id, '_pay_Status', $pay_Status );
	
		if ( isset($_GET['trackId']) )
			update_post_meta( $order_id, '_zibal_trackId', $pay_trackId );
		
		
		if ( !isset($pay_Status) || !isset($pay_trackId) )
			return;
		
		if ( $pay_Status == '' || $pay_trackId == '' )
			return;
		
		
		if($pay_Status == '1'){
		
			$MerchantID = $options["merchant"];
			$trackId = $pay_trackId;
		
			$data = array("merchant" => $MerchantID, "trackId" => $trackId);
			$jsonData = json_encode($data);
			$ch = curl_init('https://gateway.zibal.ir/v1/verify');
			curl_setopt($ch, CURLOPT_USERAGENT, 'Zibal Rest Api v1');
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
			curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type: application/json',
				'Content-Length: ' . strlen($jsonData)
			));

			$result = curl_exec($ch);
			curl_close($ch);
			$result = json_decode($result, true);
		
			if(isset($result['result']) && ($result['result'] == 100 || $result['result'] == 201)){
				$status = 'completed';
				$transaction_id = isset($result['refNumber']) ? $result['refNumber'] : $trackId;
				$fault = 0;
			}
			else {
				$status = 'failed';
				$transaction_id = 0;
				$fault = isset($result['result']) ? $result['result'] : 0;
			}
		}
		else {
			$status = 'cancelled';
			$transaction_id = 0;
			$fault = 0;
		}
		
		
		update_post_meta( $order_id, '_checked', 'yes' );
		
		if ( isset($transaction_id) and $transaction_id!=0 and $checked != 'yes' ) {
			update_post_meta( $order_id, 'transaction_id', $transaction_id );
			$order->log( sprintf( __( 'کد رهگیری زیبال : %s', ZIBALAP), $transaction_id ), 'major' );
		}
		
		
		if ($status == "completed") {
			
			if ( $checked != 'yes' ) {
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Success_before', $order_id, $options, $escrow );
				do_action( 'Appthemes_Return_from_Gateway_Success_before', $order_id, $options, $escrow );
			
				if ($escrow)
				{
					$item = $order->get_item();
					$order->paid(); 
				}
				else
				{
					$order->complete(); 
				}
				
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Success_after', $order_id, $options, $escrow );
				do_action( 'Appthemes_Return_from_Gateway_Success_after', $order_id, $options, $escrow );
				ob_end_flush();
				ob_end_clean();
				if (!headers_sent()) {
					wp_redirect( $order->get_return_url() );
					exit;
				}
				else {
					$redirect_page = $order->get_return_url();
					echo "<script type='text/javascript'>window.onload = function () { top.location.href = '" . $redirect_page . "'; };</script>";
					exit;
				}
			}			
		}
		elseif ( $status == 'cancelled') {
			
			if ( $checked != 'yes' ) {
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Cancelled_before', $order_id, $options, $escrow );
				do_action( 'Appthemes_Return_from_Gateway_Cancelled_before', $order_id, $options, $escrow );
			}
			
			
			$cancelled_massage = wpautop( wptexturize(get_option(ZIBALAP."_cancelled_massage")) );
			$cancelled_massage = str_replace("{transaction_id}",$transaction_id, $cancelled_massage);
			if (!$cancelled_massage)
				$cancelled_massage = __( '', ZIBALAP );
			$cancelled_massage = apply_filters( 'Appthemes_Zibal_Return_from_Gateway_Cancelled_Message', $cancelled_massage, $order_id, $options, $escrow, $transaction_id );
			echo "<div class='notice error alert-box'>".$cancelled_massage."</div>";
			echo '<br/><a class="re-pay button mbtn" href="'.$order->get_return_url().'">'.__('پرداخت', ZIBALAP).'</a>';
			echo '&nbsp;&nbsp;&nbsp;&nbsp;<a class="cancel-gateway button mbtn secondary previous-step" href="'.$order->get_cancel_url().'">'.__('تغییر روش پرداخت', ZIBALAP).'</a>';
			echo '<br/>';
			
			if ( $checked != 'yes' ) {
				$order->log( __('تراکنش به دلیل انصراف کاربر ناتمام باقی ماند . روش پرداخت : درگاه زیبال', ZIBALAP) ,'failed' );
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Cancelled_after', $order_id, $options, $escrow );
				do_action( 'Appthemes_Return_from_Gateway_Cancelled_after', $order_id, $options, $escrow );
			}
		}
		else {
			
			$fault_error = Appthemes_Fault_Zibal($fault);
			
			if ( $checked != 'yes' ) {
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Failed_before', $order_id, $options, $escrow, $fault );
				do_action( 'Appthemes_Return_from_Gateway_Failed_before', $order_id, $options, $escrow, $fault );
				$order->failed();
			}
			
			 
			$failed_massage = wpautop( wptexturize(get_option(ZIBALAP."_failed_massage")) );
			$failed_massage = str_replace("{transaction_id}",$transaction_id, $failed_massage);
			$failed_massage = str_replace("{fault}", $fault_error, $failed_massage);
			if (!$failed_massage)
				$failed_massage = __( '', ZIBALAP );
			$failed_massage = apply_filters( 'Appthemes_Zibal_Return_from_Gateway_Failed_Message', $failed_massage, $order_id, $options, $escrow, $transaction_id, $fault );
			echo "<div class='notice error alert-box'>".$failed_massage."</div><br/><br/>";
		
		
			if ( $checked != 'yes' ) {
				$order->log( sprintf( __( 'خطا در هنگام بازگشت از بانک : %s روش پرداخت : درگاه زیبال', ZIBALAP), $fault_error  ) , 'failed'  );
				do_action( 'Appthemes_Zibal_Return_from_Gateway_Failed_after', $order_id, $options, $escrow, $fault );
				do_action( 'Appthemes_Return_from_Gateway_Failed_after', $order_id, $options, $escrow, $fault );
			}
			
		}
		
		return true;
	}
	
	
	add_action( 'appthemes_before_order_summary', 'Appthemes_Zibal_Order_Summary' );
	function Appthemes_Zibal_Order_Summary( $order ){
		
		if ( $order->get_gateway() != 'zibal')
			return;
		
		$order_id 		= $order->get_id();
		$order = appthemes_get_order( $order_id );
		$status = appthemes_get_order($order_id)->get_status();
		$transaction_id = get_post_meta( $order_id, 'transaction_id', true ) ? get_post_meta( $order_id, 'transaction_id', true ) : '-';
				
		$success_massage = wpautop( wptexturize(get_option(ZIBALAP."_success_massage")) );
		$success_massage = str_replace("{transaction_id}",$transaction_id, $success_massage);
		if (!$success_massage)
			$success_massage = __( '', ZIBALAP );
		$success_massage = apply_filters( 'Appthemes_Zibal_Return_from_Gateway_Success_Message', $success_massage, $order_id, $transaction_id );
				
		do_action( 'Appthemes_Zibal_Order_Summary_before', $order_id );
		do_action( 'Appthemes_Order_Summary_before', $order_id );
		
		if (  $status == APPTHEMES_ORDER_COMPLETED || $status == APPTHEMES_ORDER_PAID || $status == APPTHEMES_ORDER_ACTIVATED  ) {
			echo $success_massage;
		}
		
		do_action( 'Appthemes_Zibal_Order_Summary_after', $order_id );
		do_action( 'Appthemes_Order_Summary_after', $order_id );
		
	}
	
	
	function Appthemes_Fault_Zibal($err_code){
		$message = __('در حین پرداخت خطای سیستمی رخ داده است .', ZIBALAP );
		switch($err_code){

			case -1:
				$message = __("در انتظار پردخت", ZIBALAP);
			break;

			case -2:
				$message = __("خطای داخلی", ZIBALAP);
			break;

			case 100:
				$message = __("با موفقیت تایید شد", ZIBALAP);
			break;
                
			case 102:
				$message = __("merchant یافت نشد", ZIBALAP);
			break;
                
			case 103:
				$message = __("merchant غیرفعال", ZIBALAP);
			break;
                
			case 104:
				$message = __("merchant نامعتبر", ZIBALAP);
			break;
                
			case 105:
				$message = __("amount بایستی بزرگتر از 1,000 ریال باشد", ZIBALAP);
			break;
                
			case 106:
				$message = __("callbackUrl نامعتبر می‌باشد", ZIBALAP);
			break;
                
			case 113:
				$message = __("amount مبلغ تراکنش از سقف میزان تراکنش بیشتر است", ZIBALAP);
			break;
					
			case 201:
				$message = __("قبلا تایید شده", ZIBALAP);
			break;
				
			case 202:
				$message = __("سفارش پرداخت نشده یا ناموفق بوده است", ZIBALAP);
			break;

			case 203:
				$message = __("trackId نامعتبر می‌باشد", ZIBALAP);
			break;
				
		}
		return $message;
	}
}
?>
