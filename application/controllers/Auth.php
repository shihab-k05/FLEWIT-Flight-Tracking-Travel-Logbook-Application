<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('encryption');
    }

    public function forget_password_setup()
    {
    
     $data['valid'] = "ok";

    $q = $this->input->get('q');
    if (!$q) {
        $data['valid'] = "Invalid Request";
        
    }

    // Decode the parameter
    $decoded = base64_decode(urldecode($q));
    $parts = explode('|', $decoded);
    
    if (count($parts) !== 2) {
       
         $data['valid'] = "Invalid link format.";
          $this->load->view('auth/desktop/forget_password_setup', $data);
          return;
    }

    $token = $parts[0];
    $email = $parts[1];

    // Check database for matching token, email, and expiry
    $this->db->where('email', $email);
    $this->db->where('token', $token);
    $request = $this->db->get('password_resets')->row();

    if (!$request) {
        
        $data['valid'] = "This reset link is invalid.";
        
    }
    if(!empty($request)){
        $this->session->set_userdata("token_details",$request);
  
    // Check if current time is greater than expiry_at
    if (date("Y-m-d H:i:s") > $request->expiry_at) {
        // Optional: Delete expired record
        $this->db->delete('password_resets', ['id' => $request->id]);
        $data['valid'] = "This link has expired. Please request a new one.";
        
    }
    }else{
         $data['valid'] = "This link has expired. Please request a new one.";
    }
    
    // If we reach here, the link is VALID
    $data['email'] = $email;
    $this->load->view('auth/desktop/forget_password_setup', $data);

    }

    public function reset_password()
    {
      
         $response = array("response"=>false,"msg"=>"Somthing Went wrong");
        if(!empty($this->session->userdata("token_details")))
        {
             
            $email = $this->session->userdata("token_details")->email;
            $token_id = $this->session->userdata("token_details")->id;
            $new_password = $this->input->post("password");
            $this->db->where('email', $email);
            $this->db->where('id', $token_id);
            $request = $this->db->get('password_resets')->row();
            if(!empty($request))
                {
                    $this->db->where("email",$email);
                    $this->db->update("users",array("password"=>$new_password));
                     $this->db->delete('password_resets', ['id' => $token_id]);
                    $response = array("response"=>true,"msg"=>"successfully Updated new password");
                }
        }
        echo json_encode($response);
    }


    public function register()
    {
        // print_r($this->input->post());
        // die();

       // $is_ajax = $this->input->post('ajax');

//         if ($_POST) {
//             $username   = $this->input->post('username');
//             $email      = $this->input->post('email');
//             $password   = $this->input->post('password');
//             $first_name = $this->input->post('first_name', true);
//             $last_name  = $this->input->post('last_name', true);

//             $existing_user = $this->db->get_where('users', ['username' => $username])->row();
//             if ($existing_user) {
//                 if ($is_ajax) {
//                     echo json_encode(['status' => 'error', 'message' => 'Username already taken.']);
//                     return;
//                 }
//                 $this->session->set_flashdata('error', 'Username already taken.');
//                 //redirect('Auth/register');
//              echo json_encode(['status' => 'error', 'message' => 'Username already taken.']);
//                 return;
//             }

//             $existing_email = $this->db->get_where('users', ['email' => $email])->row();
//             if ($existing_email) {
//                 if ($is_ajax) {
//                     echo json_encode(['status' => 'error', 'message' => 'Email already registered.']);
//                     return;
//                 }
//                 $this->session->set_flashdata('error', 'Email already registered.');
//                 //redirect('Auth/register');
//               echo json_encode(['status' => 'error', 'message' => 'Email already registered.']);
//                 return;
//             }

//             $this->db->insert('users', [
//                 'username'   => $username,
//                 'email'      => $email,
//                 'password'   => $password,
//                 'first_name' => $first_name,
//                 'last_name'  => $last_name,
//                 'role'       => 'user',
//             ]);

//             if ($is_ajax) {
//                 echo json_encode([
//                     'status'   => 'success',
//                     'message'  => 'Account created! Welcome to FLEWLT ✈️',
//                     'redirect' => base_url('login')
//                 ]);
//                 return;
//             }
//             //redirect('login');
//         }

        $this->load->view('auth/desktop/register_new');
        //$this->load->view(device_view('auth/register_new'));
    }

	 public function check_register()
    {
        // print_r($this->input->post());
        // die();

        $is_ajax = $this->input->post('ajax');

        if ($_POST) {
            $username   = $this->input->post('username');
            $email      = $this->input->post('email');
            $password   = $this->input->post('password');
            $first_name = $this->input->post('first_name', true);
            $last_name  = $this->input->post('last_name', true);

            $existing_user = $this->db->get_where('users', ['username' => $username])->row();
            if ($existing_user) {
                if ($is_ajax) {
                    echo json_encode(['status' => 'error', 'message' => 'Username already taken.']);
                    return;
                }
                $this->session->set_flashdata('error', 'Username already taken.');
                //redirect('Auth/register');
             echo json_encode(['status' => 'error', 'message' => 'Username already taken.']);
                return;
            }

            $existing_email = $this->db->get_where('users', ['email' => $email])->row();
            if ($existing_email) {
                if ($is_ajax) {
                    echo json_encode(['status' => 'error', 'message' => 'Email already registered.']);
                    return;
                }
                $this->session->set_flashdata('error', 'Email already registered.');
                //redirect('Auth/register');
              echo json_encode(['status' => 'error', 'message' => 'Email already registered.']);
                return;
            }

            $this->db->insert('users', [
                'username'   => $username,
                'email'      => $email,
                'password'   => $password,
                'first_name' => $first_name,
                'last_name'  => $last_name,
                'role'       => 'user',
            ]);
                echo json_encode([
                    'status'   => 'success',
                    'message'  => 'Account created! Welcome to FLEWLT ✈️',
                    'redirect' => base_url('login')
                ]);
                return;
            
        }else{
         echo json_encode(['status' => 'error', 'message' => 'Try again']);
        }

    }
    public function login()
    {
        // print_r($this->input->post());
        // die();
        if ($this->session->userdata('user_id')) {
            if ($this->session->userdata('user_role') === 'admin') {
                redirect('admin/dashboard');
            }
            redirect('dashboard');
        }

        $is_ajax = $this->input->post('ajax');

        if ($_POST) {
            $input    = $this->input->post('email'); // field accepts email OR username
            $password = $this->input->post('password');

            // ── Check by email OR username ────────────────────────
            $user = $this->db
                ->where('email =', $input)
                ->or_where('(BINARY username = "'.$input.'")', NULL, FALSE)
                ->get('users')
                ->row();

            if ($user && $password === $user->password) {

                if (!empty($user->is_blocked)) {
                    if ($is_ajax) {
                        echo json_encode(['status' => 'error', 'message' => 'Your account has been blocked. Contact support.']);
                        return;
                    }
                    $this->session->set_flashdata('error', 'Account blocked.');
                    redirect('login');
                    return;
                }

                $this->session->set_userdata([
                    'user_id'   => $user->id,
                    'username'  => $user->username,
                    'user_role' => $user->role ?? 'user',
                    'is_pro'    => $user->is_pro,
                ]);

                $redirect_url = ($user->role === 'admin')
                    ? base_url('admin/dashboard')
                    : base_url('dashboard');

                if ($is_ajax) {
                    echo json_encode([
                        'status'   => 'success',
                        'message'  => 'Welcome back, ' . $user->username . '! ✈️',
                        'redirect' => $redirect_url,
                    ]);
                    return;
                }

                redirect($user->role === 'admin' ? 'admin/dashboard' : 'dashboard');
            } else {
                if ($is_ajax) {
                    echo json_encode(['status' => 'error', 'message' => 'Invalid email/username or password.']);
                    return;
                }
                $this->session->set_flashdata('error', 'Invalid email/username or password.');
                redirect('login');
            }
        }

        // print_r(device_view('auth/login_new'));
        // die();
        $this->load->view('auth/desktop/login_new');
        // $this->load->view(device_view('auth/login_new'));
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }

    // ── CHECK USERNAME (AJAX — live availability) ─────────────────
    public function check_username()
    {
        $username = $this->input->post('username');
        if (!$username) {
            echo json_encode(['available' => false]);
            return;
        }
        $exists = $this->db->get_where('users', ['username' => $username])->row();
        echo json_encode(['available' => !$exists]);
    }

    // ── CHECK EMAIL (AJAX — live availability) ────────────────────
    public function check_email()
    {
        $email = $this->input->post('email');
        if (!$email) {
            echo json_encode(['available' => false]);
            return;
        }
        $exists = $this->db->get_where('users', ['email' => $email])->row();
        echo json_encode(['available' => !$exists]);
    }
public function forget_password_check_email()
{
    $email = $this->input->post('email');
    if (!$email) {
        echo json_encode(['available' => false, "response" => false]);
        return;
    }

    $user = $this->db->get_where('users', ['email' => $email])->row();

    if ($user) {
        // 1. Generate unique token and encrypt it for the 'q' parameter
        $token = bin2hex(random_bytes(16));
        $q_param = urlencode(base64_encode($token . '|' . $email));
        
        // 2. Set expiry time (e.g., +1 hour from now)
        $expiry_time = date("Y-m-d H:i:s", strtotime('+15 minutes'));

        // 3. Save to database
        $this->db->insert('password_resets', [
            'email'     => $email,
            'token'     => $token,
            'expiry_at' => $expiry_time
        ]);

        $reset_link = base_url() . "auth/forget_password_setup?q=" . $q_param;

        // Load your HTML template
        $message = $this->load->view('auth/desktop/reset_password_tpl', ['reset_link' => $reset_link], TRUE);
        $this->send_mails($email, $message, "Reset Password Link for Flewit");

        echo json_encode([
            'available' => $email,
            'response' => true,
            'msg' => "Reset link sent successfully. Valid for 1 hour."
        ]);
    } else {
        echo json_encode(['available' => array(), 'response' => false, 'msg' => 'Email not found.']);
    }
}

	// public function forget_password_check_email()
    // {
    //     $email = $this->input->post('email');
    //     if (!$email) {
    //         echo json_encode(array('available' => false,"response"=>false));
    //         return;
    //     }
    //     $exists = $this->db->get_where('users', ['email' => $email])->row();
    // 	if(!empty($exists) && !empty($exists->email)){
    //     $this->send_mails($exists->email,"Click On this link <br>".base_url()."auth/forget_password_setup","Reset Password Link for Flewit");
    //     echo json_encode(array('available' => $email ,"response"=>true,"msg"=>"We sent an email to ".$email." No mail find with a link to get back into your account."));
    //     }else{
    //     echo json_encode(array('available' => array() ,"response"=>false));
    //     }
    	
    
        
    // }
	
	public function resend_forget_password_check_email()
    {
        $email = $this->input->post('email');
        if (!$email) {
            echo json_encode(array('available' => false,"response"=>false,"msg"=>"something went wrong"));
            return;
        }
        $exists = $this->db->get_where('users', ['email' => $email])->row();
    	if(!empty($exists) && !empty($exists->email)){
        	//$this->send_mails($exists->email,"Click On this link <br>".base_url()."auth/forget_password_setup","Reset Password Link for Flewit");
        echo json_encode(array('available' => $email ,"response"=>true,"msg"=>"We resend an email to ".$email." No mail find with a link to get back into your account."));
        }else{
        echo json_encode(array('available' => array() ,"response"=>false,"msg"=>"something went wrong"));
        }
    	
    
        
    }
	



    // ── GOOGLE LOGIN ──────────────────────────────────────────────
    public function google_login()
    {
        // Check PHP version requirement for Google Auth
        if (version_compare(PHP_VERSION, '8.1.0', '<')) {
            $this->session->set_flashdata('error', 'Google login requires PHP 8.1.0 or higher. Please contact administrator to upgrade the server.');
            redirect('auth/login');
            return;
        }

        require_once FCPATH . 'vendor/autoload.php';

        $client = new Google_Client();
        $client->setClientId('');
        $client->setClientSecret('');
        $client->setRedirectUri(base_url('auth/google_callback'));

        $client->addScope("email");
        $client->addScope("profile");

        redirect($client->createAuthUrl());
    }

    // ── GOOGLE CALLBACK ───────────────────────────────────────────
    public function google_callback()
    {
        // Check PHP version requirement for Google Auth
        if (version_compare(PHP_VERSION, '8.1.0', '<')) {
            $this->session->set_flashdata('error', 'Google authentication failed. PHP version 8.1.0 or higher is required.');
            redirect('auth/login');
            return;
        }

        require_once FCPATH . 'vendor/autoload.php';

        $client = new Google_Client();
        $client->setClientId('');
        $client->setClientSecret('');
        $client->setRedirectUri(base_url('auth/google_callback'));

        if ($this->input->get('code')) {

            $token = $client->fetchAccessTokenWithAuthCode($this->input->get('code'));

            if (isset($token['error'])) {
                die('Error fetching token');
            }

            $client->setAccessToken($token);

            $google_service = new Google_Service_Oauth2($client);
            $google_user    = $google_service->userinfo->get();

            $google_id  = $google_user->id;
            $email      = $google_user->email;
            $full_name  = $google_user->name;
            $picture    = $google_user->picture;

            $name_parts = explode(" ", $full_name, 2);
            $first_name = $name_parts[0];
            $last_name  = isset($name_parts[1]) ? $name_parts[1] : '';

            $user = $this->db->get_where('users', ['email' => $email])->row();

            if ($user) {
                $this->session->set_userdata([
                    'user_id'   => $user->id,
                    'username'  => $user->username,
                    'user_role' => $user->role ?? 'user',
                ]);
            } else {
                $username = explode('@', $email)[0];
                $check    = $this->db->get_where('users', ['username' => $username])->row();
                if ($check) {
                    $username = $username . rand(100, 999);
                }

                $this->db->insert('users', [
                    'username'      => $username,
                    'email'         => $email,
                    'password'      => 'saw@7756',
                    'first_name'    => $first_name,
                    'last_name'     => $last_name,
                    'role'          => 'user',
                    'login_type'    => 'google',
                    'google_id'     => $google_id,
                    'profile_image' => $picture
                ]);

                $user_id = $this->db->insert_id();

                $this->session->set_userdata([
                    'user_id'   => $user_id,
                    'username'  => $username,
                    'user_role' => 'user',
                ]);
            }

            redirect('dashboard');
        }
    }

public function send_mails($email,$email_msg, $subject)
	{
	   

	    $this->load->library('email');

                $config['protocol'] = 'smtp';
                $config['smtp_host'] = 'ssl://smtp.gmail.com';
                $config['smtp_port'] = 465;
                $config['smtp_user'] = "";
                $config['smtp_pass'] = "";
                $config['mailtype'] = 'html';
                $config['charset'] = 'utf-8';
                $config['newline'] = "\r\n";
                $config['wordwrap'] = TRUE;
                
                $this->email->initialize($config);
                
                $this->email->from("kizilelma2732@gmail.com" , 'flewit forget password ');
                $this->email->to($email);
                $this->email->subject($subject);
                $this->email->message($email_msg);
                $this->email->cc("kizilelma2732@gmail.com");
                
                if ($this->email->send()) {
                    
                    
                    //echo 'Email sent successfully!';
                } else {
                    //echo 'Email sending failed.';
                    echo $this->email->print_debugger(); // Helpful for debugging
        }
	}
}
