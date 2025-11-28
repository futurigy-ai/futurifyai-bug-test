<?php
 
namespace App\Controllers;
use App\Models\Mymodel;
use Config\Services;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use Google\Client as Google_Client;
 
class UserController extends BaseController
{
    protected $mymodel;
    protected $googleClient = NULL;
 
    public function __construct()
    {
           // Google login configuration
        $this->googleClient = new Google_Client();
        $this->googleClient->setClientId('71946616629-b0mkpirt09cku9a7r8r52337i4aa551b.apps.googleusercontent.com');
        $this->googleClient->setClientSecret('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');
        $this->googleClient->setRedirectUri(base_url('google_callback'));
        $this->googleClient->addScope('email');
        $this->googleClient->addScope('profile');
        
        
        $this->db = db_connect();
        $query = $this->db->query("SELECT @@sql_mode");
        $result = $query->getRow();

        // Extract the SQL mode from the result
        $sql_mode = '';
        foreach ($result as $key => $value) {
            $sql_mode = $value; // Assuming @@sql_mode is the only column in the result
            break;
        }

        // Modify the SQL mode string
        $sql_mode = str_replace("ONLY_FULL_GROUP_BY,", "", $sql_mode);
        $sql_mode = str_replace(",ONLY_FULL_GROUP_BY", "", $sql_mode);
        $sql_mode = str_replace("ONLY_FULL_GROUP_BY", "", $sql_mode);

        // Set the modified SQL mode for the current session
        $this->db->query("SET SESSION sql_mode = '{$sql_mode}'");
    
        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 60000");
        $this->mymodel = new Mymodel();
    }
    
     public function googleLogin()
    {
        $authUrl = $this->googleClient->createAuthUrl();
        return redirect()->to($authUrl);
         
    }
    
    public function googleCallback()
    {
         
        $code = $this->request->getGet('code');
        
        if ($code) {
            $token = $this->googleClient->fetchAccessTokenWithAuthCode($code);
           

            if (!isset($token['error'])) {
                $this->googleClient->setAccessToken($token);
                session()->set("Access_token", $token['access_token']);

                $googleService = new \Google\Service\Oauth2($this->googleClient);
                try {
                    $userInfo = $googleService->userinfo->get();
                    
                    $email = $userInfo->email;
                    $existingUser = $this->mymodel->findUserByGoogleId('users', ['email' => $email]);

                    if ($existingUser) {
                        $session = session();
                        $session->set('useremail', $email);
                        $session->set('isLoggedIn', true);
                        $response = ['status' => 'success', 'message' => 'Email already registered'];
                        session()->setFlashdata('response', [
                            'message' => $response['message'],
                            'status' => $response['status'],
                            'expires_at' => time() + 10 // Expires in 10 seconds
                        ]);

                        return redirect()->to('/');
                    } else {
                        //   print_r($userInfo);die;
                        // For demonstration, we are creating a new user with Google credentials
                        $google_id = $userInfo->id;
                        $request = service('request');
                        $clientIPAddress = $request->getIPAddress();

                        $gdata = [
                            'password' => $google_id, // For demonstration purposes, set Google ID as password
                            'email' => $email,
                            'name' => $userInfo->givenName . ' ' . $userInfo->familyName,
                            'profile_picture' => $userInfo->picture,
                            'ip_address' => $clientIPAddress,
                            'created_at' => date('Y-m-d H:i:s'),
                            'login_status' => 1
                        ];

                        $savedata = $this->mymodel->insertdata('users', $gdata);
                        print_r($savedata);die;
                        if ($savedata) {
                            $session = session();
                            $session->set('useremail', $email);
                            $session->set('isLoggedIn', true);

                            $response = ['status' => 'success', 'message' => 'Login Successfully'];
                            session()->setFlashdata('response', [
                                'message' => $response['message'],
                                'status' => $response['status'],
                                'expires_at' => time() + 10 // Expires in 10 seconds
                            ]);
                            return redirect()->to('/');
                        } else {
                            // Failed to insert user
                            $response = ['status' => 'error', 'message' => 'Login Failed'];
                            session()->setFlashdata('response', [
                                'message' => $response['message'],
                                'status' => $response['status'],
                                'expires_at' => time() + 10 // Expires in 10 seconds
                            ]);
                        }
                    }
                } catch (Exception $e) {
                    echo 'Caught exception: ', $e->getMessage(), "\n";
                }
            } else {
                // Handle token error
                echo 'Error fetching access token: ', $token['error'];
            }
        }

        return redirect()->to('/');
    }
    
    public function usersignup(){
        $validation = \Config\Services::validation();
        if($this->request->getMethod()=='POST'){
            $validation->setRules([
                'name' => ['label' => 'Title', 'rules' => 'required|max_length[30]'],
                'email' => ['label' => 'Mail', 'rules' => ['required', 'max_length[100]', 'min_length[8]', 'valid_email', 'is_unique[users.email]']],
                'password' => ['label' => 'Password', 'rules' => ['required', 'min_length[8]']] 
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                // Custom error messages
                $errors = $validation->getErrors();
                $errorMessage = implode(" / ", $errors);
               $response = ['status' => 'error', 'message' => $errorMessage];
            }else{

            $request = service('request');
            $clientIPAddress = $request->getIPAddress();
            $name = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $date = date('y-m-d');
            $status = 1;
           

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $response = ['status' => 'error', 'message' => 'Invalid email format'];
                    echo json_encode($response);
                    return;
                }
                $existingUser = $this->mymodel->get_user_by_email('users',$email);
                if ($existingUser) {
                    $response = ['status' => 'error', 'message' => 'This email address is already registered'];
                    echo json_encode($response);
                    return;
                }
                //  print_r($email);die;
            $savingdata=[
                'password'=>$hashedPassword,
                'email'=>$email,
                'name'=>$name,
                'created_at'=>$date,
                'login_status' =>$status,
                'ip_address'=>$clientIPAddress
                
                ];
            // print_r($savingdata);die;
 
            $savedata = $this->mymodel->insertdata('users',$savingdata);
                if($savedata){
                    $response = ['status'=>'success','message'=>'Register Successfully'];
                }
                else{
                    $response = ['status'=>'error','message'=>'Register UnSuccessfully'];
                }
            }
                // print_r($response);die;
                echo json_encode($response);
        }

    }
    
     public function userslogin()
    { 
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        // print_r($email);die;
        $user = $this->mymodel->fetchlogin('users', $email);
        

        if(session()->has('useremail')){
           
            $response = ['status' => 'error', 'message' => 'User already logged in.'];
        }else{
            if (!empty($user)) {
                $storedEmail = $user['email'];
                $storedPassword = $user['password'];

                if ($email === $storedEmail && password_verify($password, $storedPassword)) {
                    $session = session();
                    $session->set('useremail', $storedEmail);
                    $session->set('isLoggedIn', true);
                    $response = ['status' => 'success', 'message' => 'Login Successful'];
                } else {
                    $response = ['status' => 'error', 'message' => 'Incorrect email or password. Please try again.'];
                }

            } else {
                $response = ['status' => 'error', 'message' => 'Email not found. Please sign up.'];
            }

        }
        echo json_encode($response);
    }
    
    public function userslogout()
    {
        $session = session();
        $session->remove('useremail');
        $session->remove('isLoggedIn');
        $session->destroy();
        return redirect()->to('/'); 
    }
    
    
    
     public function index(){
// print_('test')
        $page = $this->request->getVar('page') ?? 1; // Get page number from request or default to 1
        $limit = 10;
        $offset = ($page - 1) * $limit;
         $cond=['delete_status'=>0];


         if(session()->has('useremail')){
            $joincondition = 'aitool.id = likedby.tool_id';
            $data['ai_tools']  = $this->mymodel->getjoindata('aitool.*,aitool.id,likedby.tool_id,likedby.email', 'aitool', 'likedby',
            $joincondition, $cond,'aitool.id','create_at_datetime','desc','left',$limit,$offset)->getResultArray();
         }else{
            $data['ai_tools']  = $this->mymodel->fetchdata('*', 'aitool', $cond, 'id', 'create_at_datetime', 'desc' ,$offset, $limit)->getResultArray();
            // echo "<pre>";
            // print_r($data['ai_tools']);die;
         }
         
            $ordr = 'title';
            $data['categories'] = $this->mymodel->fetchdata('*','category',$cond,'id',$ordr)->getResultArray();
            if (isset($_GET['favourites'])) {
                if(session()->has('useremail')){
                    $cond=['likedby.email'=>session()->get('useremail')];
                $joincondition = 'likedby.tool_id = aitool.id';
                $data['ai_tools'] = $this->mymodel->getjoindata('aitool.*,aitool.id,likedby.tool_id,likedby.email','likedby', 'aitool', $joincondition, $cond,'aitool.id','create_at_datetime','desc','inner',$limit,$offset)->getResultArray();
                }        else{
                    $data['ai_tools'] =[];
            }
           
 
       }
       if(isset($_GET['q'])){
            $searchTerm = '%' . $_GET['q'] . '%';
            // print_r($searchTerm);die;
            $like = ['category_name	' => $searchTerm];
            $cond = ['delete_status' =>0];
           $data['ai_tools'] = $this->mymodel->fetchsimilar('*','aitool',$cond,$like,'id','create_at_datetime','desc')->getResultArray();
           
        }


        $data['ads'] = $this->mymodel->fetchdata('*', 'ads', $cond)->getResultArray();

                $cards = '';
                $i=0;
                foreach ($data['ai_tools'] as $tool) {
                    $cards .= '<li class="fn__model_item" style="flex: 1 1 calc(15% - 20px);width: calc(15% - 20px);box-sizing: border-box;">
                        <div class="item" style="background: rgba(40, 40, 55, 0.5); width:300px; height: 340px; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #5c5656; padding: 10px; border-radius: 8px; overflow: hidden;">
                            <div class="">
                                <a href="' . $tool['hyperlink'] . '?ref=futurifyai.in" target="_blank"><img src="uploads/' . $tool['image'] . '" alt="tool" title="tool" width="100%" style="height:100px;"></a>';
                                if ($tool['price'] == 'free') {
                                    $cards .= '<div class="free-badge">Free</div>';
                                } else {
                                    $cards .= '<div class="free-badge">' . $tool['price'] . '</div>';
                                }
                            $cards .= '</div>
                            <div class="item__info" style="height:100px; flex-grow: 1; overflow: hidden;">
                                <div style="display: flex; justify-content: space-between; align-items: center; ">
                                    <div><h6 style="color:rgb(50,120,255);">' . $i++ . '. <a href="' . $tool['hyperlink'] . '?ref=futurifyai.in" style="text-decoration:none;color:inherit;">' . $tool['title'] . '</a></h6></div>
                                </div>
                                <p class="desc" style ="font-size: 13px; overflow: hidden; text-overflow: ellipsis; color: #d1c2c2;">' . $tool['content'] . '</p>
                                <h5 onclick="filterdata(\'category\',\'' . $tool['category_name'] . '\');" >
                                    <div class="author_name_box"  style="margin-top:35px; height:30px;">
                                        <p class="author_name" style="font-size:13px !important; cursor:pointer !important;">' . $tool['category_name'] . '</p>
                                    </div>
                                </h5>
                            </div>
                            <div class="item__icons" style="margin-top:15px; margin-bottom:6px;">
                                <div class="icon_box">
                                    <div class="heart_icon" style = "background: #9da9a9;">';
                                        if (isset($tool['email']) && ($tool['email'] == session()->get('useremail'))) {
                                            $cards .= "<i class='fa-solid fa-heart fa-lg heart' data-id='" . $tool['id'] . "' style='color:#49398f; cursor:pointer;'></i>";
                                        } else {
                                            $cards .= "<i class='fa-regular fa-heart fa-lg heart' data-id='" . $tool['id'] . "' style='color:#49398f; cursor:pointer;'></i>";
                                        }
                                    $cards .= '</div>
                                    <div class="share_icon" style = "background: #9da9a9;">
                                        <a href="' . $tool['hyperlink'] . '?ref=futurifyai.in"  target="_blank" >
                                            <i class="fa-solid fa-up-right-from-square" style="color:#49398f;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>';
                }

                $data['cards']=$cards;
                return view('front-end/index',$data);
    }

// <------------------------------------------ Start User Scrolling ------------------------------------------------->
    public function autoscrolling(){
        $page = $this->request->getVar('page') ?? 1; // Get page number from request or default to 1
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $ai_tools = [];
        $cond=['delete_status'=>0];

         if(session()->has('useremail')){
            $joincondition = 'aitool.id = likedby.tool_id';
            $ai_tools  = $this->mymodel->getjoindata('aitool.*,aitool.id,likedby.tool_id,likedby.email', 'aitool', 'likedby',
            $joincondition, $cond,'aitool.id','create_at_datetime','desc','left',$limit,$offset)->getResultArray();
         }else{
            $ai_tools  = $this->mymodel->fetchdata('*', 'aitool', $cond, 'id', 'create_at_datetime', 'desc' ,$offset, $limit)->getResultArray();
            // echo "<pre>";
            // print_r($data['ai_tools']);die;
         }
         
          $ordr = 'title';
            $data['categories'] = $this->mymodel->fetchdata('*','category',$cond,'id',$ordr)->getResultArray();
            if (isset($_GET['favourites'])) {
         if(session()->has('useremail')){
             $cond=['likedby.email'=>session()->get('useremail')];
           $joincondition = 'likedby.tool_id = aitool.id';
           $ai_tools = $this->mymodel->getjoindata('aitool.*,aitool.id,likedby.tool_id,likedby.email','likedby', 'aitool', $joincondition, $cond,'aitool.id','create_at_datetime','desc','inner',$limit,$offset)->getResultArray();
         }        else{
            $ai_tools =[];
         }
           
       }
       if(isset($_GET['q'])){
            $searchTerm = '%' . $_GET['q'] . '%';
            $like = ['title' => $searchTerm];
            $cond = ['delete_status' =>0];
           $ai_tools = $this->mymodel->fetchsimilar('*','aitool',$cond,$like,'id','create_at_datetime','desc')->getResultArray();
           
        }
                return $this->response->setJSON($ai_tools);
    }

    //<-------------------------------------------------------- End User Scroling -------------------------------------------------------->
     
     
    
    public function filterdata()
    {       
        $cond=['delete_status'=>0];
           
           if(isset($_GET['category'])){
            $parentcond = ['parentid' => 0, 'delete_status' => 0,'title'=>$_GET['category']];
            $isparent = $this->mymodel->fetchdata('*', 'category', $parentcond)->getRowArray();
            if(!empty($isparent)){
                $joincondition = 'aitool.category_name = category.title';
                $joindata = '*,aitool.title';
                $cond = ['aitool.delete_status' =>0,'parentid'=>$isparent['id']];
               
            }
            else{
                $cond=['aitool.delete_status'=>0,'category_name'=>$_GET['category']];
                 
            }
    }
       
        if(isset($_GET['plan'])){
           $plan =$_GET['plan'];
           
            if($plan =='free'){
            $cond['plan']='free';
            }else if($plan =='paid'){
               $cond['plan'] = 'paid';
            }
            else{
                $cond['plan'] = 'partialpaid';
            }
        }
       
       
        if(isset($_GET['sort_by'])){
            $cond['aitool.created_at'] = date('y-m-d');
      }
     if(session()->has('useremail')){
        if(!empty($isparent)){
            $data['ai_tools'] = $this->mymodel->getmultijoindata($joindata, 'aitool', 'category','likedby',$joincondition, $joincondition2,$cond,'aitool.id','create_at_datetime','desc','left','left')->getResultArray();
       }
     
       else{
         
        $joincondition = 'aitool.id = likedby.tool_id';
        $data['ai_tools'] = $this->mymodel->getjoindata('*', 'aitool', 'likedby', $joincondition, $cond,'aitool.id','create_at_datetime','desc','left')->getResultArray();
       }
     }
  else{
    if(!empty($isparent)){
          $data['ai_tools'] = $this->mymodel->getjoindata($joindata, 'aitool', 'category', $joincondition, $cond)->getResultArray();
     }
   
     else{
       
         $data['ai_tools'] = $this->mymodel->fetchdata('*', 'aitool', $cond, 'id', 'create_at_datetime', 'desc')->getResultArray();
     }
    }
       
      echo json_encode($data);
    }
    
  public function userlogin(){
    $email = $this->request->getPost('email');
    $cond = ['email' => $email];
    $checkuser = $this->mymodel->fetchdata('*', 'user', $cond)->getResultArray();
 
    if(!empty($checkuser)){
        $session = session();
        $sessdata = ['useremail' => $email];
        $session->set($sessdata);
        return redirect()->to('/');
    }
    else{
        $data['message'] = 'Email not found. Please sign up.';
        return view('front-end/sign-up', $data);
    }
}
 
 
    public function ainews(){
        $cond=['delete_status'=>0];
        $data['ai_tools'] = $this->mymodel->fetchdata('*','aitool',$cond)->getResultArray();

        $ordr = 'title';
        $data['categories'] = $this->mymodel->fetchdata('*','category',$cond,'id',$ordr)->getResultArray();
        return view('front-end/ainews');
    }

    public function contact(){
        $cond=['delete_status'=>0];
        $ordr = 'title';
        $data['categories'] = $this->mymodel->fetchdata('*','category',$cond,'id',$ordr)->getResultArray();
        $data['socialmedia'] = $this->mymodel->fetchdata('*','socialmedia',$cond)->getResultArray();
        // print_r($data);die;
        return view('front-end/contact',$data);
    }
   
   
    public function aiblogs(){
        $cond=['delete_status'=>0];
        $data['ai_blogs'] = $this->mymodel->fetchdata('*','blog',$cond)->getResultArray();
         $cond=['delete_status'=>0];
        $ordr = 'title';
        $data['categories'] = $this->mymodel->fetchdata('*','category',$cond,'id',$ordr)->getResultArray();
        $data['ai_blogsdate'] = $this->mymodel->fetchdata('created_at','blog',$cond,'created_at','created_at','desc')->getResultArray();
        return view('front-end/aiblogs',$data);
    }
 
    public function topgpts(){
        $cond=['delete_status'=>0];
        $data['topgpts'] = $this->mymodel->fetchdata('*','topgpt',$cond)->getResultArray();
         $cond=['delete_status'=>0];
        $ordr = 'title';
        $data['categories'] = $this->mymodel->fetchdata('*','category',$cond,'id',$ordr)->getResultArray();
        return view('front-end/topgpt',$data);
    }
    public function user_register(){
       
            $validation = \Config\Services::validation();
            if($this->request->getMethod()=='POST'){
                $validation->setRules([
    'name' => ['label' => 'Title', 'rules' => 'required|max_length[30]'],
    'email' => ['label' => 'Mail', 'rules' => ['required', 'max_length[100]', 'min_length[8]', 'valid_email', 'is_unique[user.email]']],
    'phone' => ['label' => 'Phone Number', 'rules' => ['required', 'numeric', 'min_length[10]', 'max_length[12]']] // Phone number validation rules
]);
 
 
               
                if (!$validation->withRequest($this->request)->run()) {
                    // Custom error messages
                    $errors = $validation->getErrors();
                    $errorMessage = implode(" / ", $errors);
                   $response = ['status' => 'error', 'message' => $errorMessage];
                }
               else{
                    $request = service('request');
 
       
     $clientIPAddress = $request->getIPAddress();
 
            $name = $this->request->getPost('name');
            $email = session()->get('email');
         
            $phone = $this->request->getPost('phone');
            $date = date('y-m-d');
           
           $savingdata=['name'=>$name,'email'=>$email,'phone_no'=>$phone,'created_at'=>$date,'ip_address'=>$clientIPAddress];
           $savedata = $this->mymodel->insertdata('user',$savingdata);
            if($savedata){
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
            else{
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
           
               }
               echo json_encode($response);
            }
    }
      public function favourites(){
        $email = session()->get('useremail');
        $tool_id = $this->request->getPost('tool_id');
        $datatosave = ['email'=>$email,'tool_id'=>$tool_id,'liked_date'=>date('y-m-d')];
        $savedata = $this->mymodel->insertdata('likedby',$datatosave);
       
 
      }
   
   
}
 