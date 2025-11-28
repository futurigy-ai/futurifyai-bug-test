<?php

namespace App\Controllers;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use App\Models\Mymodel;
use Config\Services;
use CodeIgniter\Files\File;
use CodeIgniter\Controller;

class AdminController extends Controller
{
     protected $mymodel;

     public function __construct()
     {
      
         $this->session = session();
         $this->mymodel = new Mymodel();
     }
     
     
      public function sendEmail() {
     $users = $this->mymodel->fetchdata('*', 'user')->getResultArray();
     foreach($users as $user){
        $mail = new PHPMailer(true);
        
        try {
           
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      
            $mail->isSMTP();                                          
            $mail->Host       = 'smtp.office365.com';                     
            $mail->SMTPAuth   = true;                                 
            $mail->Username   = 'hello@futurifyai.in';                 
            $mail->Password   = 'Qur21994';                              
            $mail->SMTPSecure = 'STARTTLS';            
            $mail->Port       = 587;                                   
        
           
            $mail->setFrom('hello@futurifyai.in', 'Hello FuturiFy Ai');
           
                $mail->addAddress($user['email']);    
   
             
          
        
            //Attachments
            // $mail->addAttachment('/var/tmp/file.tar.gz');         
            // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');   
        
           
            $mail->Subject = 'New AI in the town';
    $mail->Body    = 'Dear ' . $user['name'] . ',<br><br>
                      We are excited to announce the launch of our new AI!<br>
                      Please visit <a href="https://futurifyai.in">our website</a> for more details.<br><br>
                      Thank you,<br>
                      Your Company Name';
    $mail->AltBody = 'Dear ' . $user['name'] . ',\n\n
                      We are excited to announce the launch of new AI!\n
                      Please visit our website for more details:\n
                      https://futurify.team365.io\n\n
                      Thank you,\n
                      Your Company Name';
        
            $mail->send();
           
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
    } 
public function index(){
    return view('admin/sign-in');
}


    public function login()
    {
        $email = $this->request->getPost('email');
        $pass = $this->request->getPost('password');
        $cond = ['email' => $email, 'password' => $pass];
        
        $isvaliduser = $this->mymodel->fetchdata('*', 'admin', $cond)->getRowArray();
        if ($isvaliduser) {
              $userdata=['sess_eml'=>$email,'sess_username'=>$isvaliduser['name'],'isloggedin'=>true];
              $this->session->set($userdata);
              if($this->session->has('sess_eml')){
                    echo 'success';
              }
              
        } else {
            echo 'error';
        }
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/dashboard');
    }
    
    public function home()
    {   
        $data['page']='dashboard';
        return view('admin/index',$data);
    }
    
    public function ainews(){
        $cond=['delete_status'=>0];
        $data['categories'] = $this->mymodel->fetchdata('*','category',$cond)->getResultArray(); 
        $data['page']='ai-news';
        return view('admin/index',$data);
    }

    public function topgpts(){
        $cond=['delete_status'=>0];
        $data['categories'] = $this->mymodel->fetchdata('*','category',$cond)->getResultArray(); 
        $data['page']='topgpt';
        return view('admin/index',$data);
    }

    public function aiblogs(){
        $cond=['delete_status'=>0];
        $data['categories'] = $this->mymodel->fetchdata('*','category',$cond)->getResultArray(); 
        $data['page']='blogs';
        return view('admin/index',$data);
    }

    public function menumaster(){
        $data['page']='menumaster';
        return view('admin/index',$data);
    }
     public function ads(){
        $data['page']='ads';
        return view('admin/index',$data);
    }
    public function viewusers(){
        $data['page']='users';
        return view('admin/index',$data);
    }


    public function socialmedia(){
        $data['page']='socialmedia';
        return view('admin/index',$data);
    }
    
    public function logallusers(){
        $data['page']='log_allusers';
        return view('admin/index',$data);
    }


   public function fetch_ainews_home(){
        $cond=['delete_status'=>0];
    $id = $this->request->getPost('id');
    if(isset($id)){
        $cond['id'] = $id;
    }
   
    $data = $this->mymodel->fetchdata('*','aitool',$cond)->getResultArray(); 
    echo json_encode($data);
   }

   public function fetch_gpt(){
    $cond=['delete_status'=>0];
        $id = $this->request->getPost('id');
    if(isset($id)){
        $cond['id'] = $id;
    }
    $data = $this->mymodel->fetchdata('*','topgpt',$cond)->getResultArray(); 
    echo json_encode($data);
   }

   public function fetch_blogs(){
       $cond=['delete_status'=>0];
    $id = $this->request->getPost('id');
    if(isset($id)){
        $cond['id'] = $id;
    }
    
    $data = $this->mymodel->fetchdata('*','blog',$cond)->getResultArray(); 
    echo json_encode($data);
   }
   public function fetch_category(){
       
    $cond=['delete_status'=>0];
     $id = $this->request->getPost('id');
    if(isset($id)){
        $cond['id'] = $id;
    }
    $data = $this->mymodel->fetchdata('*','category',$cond)->getResultArray(); 
   
    echo json_encode($data);
   }

    public function fetch_ads(){ 
        $cond=['delete_status'=>0];
        $id = $this->request->getPost('id');
        if(isset($id)){
            $cond['id'] = $id;
        }
    $data = $this->mymodel->fetchdata('*','ads',$cond)->getResultArray();
    echo json_encode($data);
   }

   public function fetch_socialmedia(){ 
    $cond=['delete_status'=>0];
    $id = $this->request->getPost('id');
    if(isset($id)){
        $cond['id'] = $id;
    }
    $data = $this->mymodel->fetchdata('*','socialmedia',$cond)->getResultArray();
    // print_r($data);die;
    echo json_encode($data);
   }
   
   public function fetch_logallusers(){ 
    $data = $this->mymodel->fetchdata('*','users')->getResultArray(); 
    // print_r($data);die;
    echo json_encode($data);
   }
   
   
   public function fetch_users(){
    // $cond=['delete_status'=>0];
    $data = $this->mymodel->fetchdata('*','user')->getResultArray(); 
    echo json_encode($data);
   }

//   public function saveainews_home(){
//         $validation = \Config\Services::validation();
//         if($this->request->getMethod()=='POST'){
//             $validation->setRules([
//                 'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[aitool.title]'],
//                 'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[500]', 'min_length[5]']],
//                  'parent_menu' => ['label' => 'Category', 'rules' => ['required']],
              
                
//             ]); 
           
//             if (!$validation->withRequest($this->request)->run()) {
//                 // Custom error messages
//                 $errors = $validation->getErrors();
//                 $errorMessage = implode(" / ", $errors);
//               $response = ['status' => 'error', 'message' => $errorMessage];
//             }
//           else{
//                   $title = $this->request->getPost('title');
//                   $hyperlink = $this->request->getPost('hyperlink');
//                   $desc = $this->request->getPost('description');
//                   $price = $this->request->getPost('price');
//                   $plan_type = $this->request->getPost('plan_type');
//                   if($plan_type == 'free'){
//                     $price = 'free';
//                   }
//                   else if($plan_type == 'partialpaid'){
//                       $price = 'free + '.$price;
//                   }
//                   $parent = $this->request->getPost('parent_menu');
//                   $date = date('y-m-d');
//                   $datetime =  date('Y-m-d H:i:s');
//                   $img = $this->request->getFile('file');
//                      if(!$img->hasMoved()){
//                          $filename = date('y-m-d') . '_' . $img->getName();
//                         //   $uploadPath = 'uploads/';
//                         $uploadPath = 'public/uploads/'; 
//                           $img->move($uploadPath, $filename);
//                      }
//                   $ai_newsdata=['title'=>$title,'hyperlink'=>$hyperlink,'content'=>$desc,'category_name'=>$parent,'plan'=>$plan_type,'price'=>$price,'image'=>$filename,'created_at'=>$date,'create_at_datetime'=>$datetime,'delete_status'=>0];
                  
//                   print_r($ai_newdata);die;
//                   $savedata = $this->mymodel->insertdata('aitool',$ai_newsdata);
//                      if($savedata){
//                          $response = ['status'=>'success','message'=>'Data Saved Successfully'];
//                          $this->sendEmail();
//                      }
//                      else{
//                          $response = ['status'=>'success','message'=>'Data Saved Successfully'];
//                      }
//             }

           
//         }
//         echo json_encode($response);
//     }

public function saveainews_home(){
    $validation = \Config\Services::validation();

    if($this->request->getMethod() == 'POST'){
        $validation->setRules([
            'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[aitool.title]'],
            'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[500]', 'min_length[5]']],
            'parent_menu' => ['label' => 'Category', 'rules' => ['required']],
            'file' => [
                'label' => 'Image',
                'rules' => [
                    'uploaded[file]',
                    'max_size[file,100]', // 100 KB
                    'mime_in[file,image/jpg,image/jpeg,image/png]',
                    'ext_in[file,jpg,jpeg,png]'
                ]
            ],
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
            $response = ['status' => 'error', 'message' => $errorMessage];
        } else {
            $title = $this->request->getPost('title');
            $hyperlink = $this->request->getPost('hyperlink');
            $desc = $this->request->getPost('description');
            $price = $this->request->getPost('price');
            $plan_type = $this->request->getPost('plan_type');

            if ($plan_type == 'free') {
                $price = 'free';
            } else if ($plan_type == 'partialpaid') {
                $price = 'free + ' . $price;
            }

            $parent = $this->request->getPost('parent_menu');
            $date = date('y-m-d');
            $datetime = date('Y-m-d H:i:s');

            $img = $this->request->getFile('file');
            if ($img && !$img->hasMoved()) {
                $filename = date('y-m-d') . '_' . $img->getRandomName();
                $uploadPath = 'public/uploads/';
                $img->move($uploadPath, $filename);
            }

            $ai_newsdata = [
                'title' => $title,
                'hyperlink' => $hyperlink,
                'content' => $desc,
                'category_name' => $parent,
                'plan' => $plan_type,
                'price' => $price,
                'image' => $filename,
                'created_at' => $date,
                'create_at_datetime' => $datetime,
                'delete_status' => 0
            ];

            $savedata = $this->mymodel->insertdata('aitool', $ai_newsdata);
            if ($savedata) {
                $response = ['status' => 'success', 'message' => 'Data Saved Successfully'];
                $this->sendEmail();
            } else {
                $response = ['status' => 'error', 'message' => 'Data Save Failed'];
            }
        }
    }

    echo json_encode($response);
}



    public function save_ads(){ 
    $validation = \Config\Services::validation();
        if($this->request->getMethod()=='POST'){
            $validation->setRules([
                'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[aitool.title]'],
            ]);
           
            if (!$validation->withRequest($this->request)->run()) {
                // Custom error messages
                $errors = $validation->getErrors();
                $errorMessage = implode(" / ", $errors);
               $response = ['status' => 'error', 'message' => $errorMessage];
            }
           else{
                  $title = $this->request->getPost('title');
                  $hyperlink = $this->request->getPost('hyperlink');
                  $ad_type = $this->request->getPost('ad_type');
                  $datetime =  date('Y-m-d H:i:s');
                  $img = $this->request->getFile('file');
                     if(!$img->hasMoved()){
                         $filename = date('y-m-d') . '_' . $img->getName();
                           $uploadPath = 'uploads/';
                           $img->move($uploadPath, $filename);
                     }
                  $ad_data=['title'=>$title,'hyperlink'=>$hyperlink,'ad_type'=>$ad_type,'image'=>$filename,'create_at_datetime'=>$datetime,'delete_status'=>0];
                  $savedata = $this->mymodel->insertdata('ads',$ad_data);
                     if($savedata){
                         $response = ['status'=>'success','message'=>'Data Saved Successfully'];
                     }
                     else{
                         $response = ['status'=>'success','message'=>'Data Saved Successfully'];
                     }
            }
 
           
        }
        echo json_encode($response);
}

public function save_user(){
  if($this->request->getMethod()=='POST'){
            $validation = \Config\Services::validation();
            if($this->request->getMethod()=='POST'){
                $validation->setRules([
                    'name' => ['label' => 'Name', 'rules' => 'required|max_length[150]'],
                    'email' => ['label' => 'Email', 'rules' => 'required|max_length[500]|min_length[5]|valid_email|is_unique[user.email]'],
                   
                    
                ]); 
               
                if (!$validation->withRequest($this->request)->run()) {
                    // Custom error messages
                    $errors = $validation->getErrors();
                    $errorMessage = implode(" / ", $errors);
                   $response = ['status' => 'error', 'message' => $errorMessage];
                }
               else{
            $name = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $phone=$this->request->getPost('phone');
            $ip=gethostbyname(gethostname());
            $date = date('y-m-d');
            $userdata=['name'=>$name,'email'=>$email,'created_at'=>$date,'phone_no'=>$phone,'ip_address'=>$ip];
           $savedata = $this->mymodel->insertdata('user',$userdata);
            if($savedata){
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
            else{
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
               }
            }
           
        
        }
        echo json_encode($response);
    }

public function save_socialmedia(){ 
    $validation = \Config\Services::validation();
        if($this->request->getMethod()=='POST'){
            $validation->setRules([
                'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[aitool.title]'],
            ]);
           
            if (!$validation->withRequest($this->request)->run()) {
                // Custom error messages
                $errors = $validation->getErrors();
                $errorMessage = implode(" / ", $errors);
               $response = ['status' => 'error', 'message' => $errorMessage];
            }
           else{
                  $title = $this->request->getPost('title');
                  $hyperlink = $this->request->getPost('hyperlink');
                //   $ad_type = $this->request->getPost('ad_type');
                  $datetime =  date('Y-m-d H:i:s');
                  $img = $this->request->getFile('file');
                     if(!$img->hasMoved()){
                         $filename = date('y-m-d') . '_' . $img->getName();
                           $uploadPath = 'uploads/';
                           $img->move($uploadPath, $filename);
                     }
                  $ad_data=['title'=>$title,'hyperlink'=>$hyperlink,'image'=>$filename,'create_at_datetime'=>$datetime,'delete_status'=>0];
                  $savedata = $this->mymodel->insertdata('socialmedia',$ad_data);
                     if($savedata){
                         $response = ['status'=>'success','message'=>'Data Saved Successfully'];
                     }
                     else{
                         $response = ['status'=>'success','message'=>'Data Saved Successfully'];
                     }
            }
 
           
        }
        echo json_encode($response);
}



    public function savetopgpt(){
        
        if($this->request->getMethod()=='POST'){
            $validation = \Config\Services::validation();
            if($this->request->getMethod()=='POST'){
                $validation->setRules([
                    'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[topgpt.title]'],
                    'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[500]', 'min_length[5]']],
                   
                    
                ]); 
               
                if (!$validation->withRequest($this->request)->run()) {
                    // Custom error messages
                    $errors = $validation->getErrors();
                    $errorMessage = implode(" / ", $errors);
                   $response = ['status' => 'error', 'message' => $errorMessage];
                }
               else{
            $title = $this->request->getPost('title');
            $desc = $this->request->getPost('description');
          
           
            $date = date('y-m-d');
            $img = $this->request->getFile('file');
            if(!$img->hasMoved()){
                $filename = date('y-m-d') . '_' . $img->getName();
                  $uploadPath = 'uploads/'; 
                  $img->move($uploadPath, $filename);
            }
           $ai_newsdata=['title'=>$title,'content'=>$desc,'image'=>$filename,'created_at'=>$date,'delete_status'=>0];
           $savedata = $this->mymodel->insertdata('topgpt',$ai_newsdata);
            if($savedata){
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
            else{
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
               }
            }
           
        
        }
        echo json_encode($response);
    }

    public function saveblog(){
            $validation = \Config\Services::validation();
            if($this->request->getMethod()=='POST'){
                $validation->setRules([
                    'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[blog.title]'],
                   'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[500]', 'min_length[5]']],
                    
                    
                ]); 
               
                if (!$validation->withRequest($this->request)->run()) {
                    // Custom error messages
                    $errors = $validation->getErrors();
                    $errorMessage = implode(" / ", $errors);
                   $response = ['status' => 'error', 'message' => $errorMessage];
                }
               else{
            $title = $this->request->getPost('title');
            $desc = $this->request->getPost('description');
          
           
            $date = date('y-m-d');
            $img = $this->request->getFile('file');
            if(!$img->hasMoved()){
                $filename = date('y-m-d') . '_' . $img->getName();
                  $uploadPath = 'uploads/'; 
                  $img->move($uploadPath, $filename);
            }
           $ai_newsdata=['title'=>$title,'content'=>$desc,'image'=>$filename,'created_at'=>$date,'delete_status'=>0];
           $savedata = $this->mymodel->insertdata('blog',$ai_newsdata);
            if($savedata){
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
            else{
                $response = ['status'=>'success','message'=>'Data Saved Successfully'];
            }
        }
          
        }
        echo json_encode($response);
    }

    public function save_category(){
        $validation = \Config\Services::validation();
        if($this->request->getMethod()=='POST'){
            $validation->setRules([
                'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[category.title]'],
                
             
            ]); 
           
            if (!$validation->withRequest($this->request)->run()) {
                // Custom error messages
                $errors = $validation->getErrors();
                $errorMessage = implode(" / ", $errors);
               $response = ['status' => 'error', 'message' => $errorMessage];
            }
           else{
      
            $title = $this->request->getPost('title');
            $parent = $this->request->getPost('parent');
            if($parent == 0){
                $parentid =0;
                $parenttitle = $title;
            }
            else{
            $parentstringparts = explode(':',$parent);
            $parentid=$parentstringparts[0];
            $parenttitle=$parentstringparts[1];
            }
            $iconstring = $this->request->getPost('icon');
            $icon = str_replace('"', "'", $iconstring);
            $savingdata = ['title'=>$title,'parentid'=>$parentid,'parent_title'=>$parenttitle,'icon'=>$icon,'created_at'=>date('y-m-d'),'delete_status'=>0];
            $save = $this->mymodel->insertdata('category',$savingdata);
            if($save){
                $response = ['status'=>'success','message'=>'Data saved Successfully'];
            }
            else{
                $response = ['status'=>'error','message'=>'Something went wrong'];
            }
             
           }
        }
        else{
            $response = ['status'=>'error','message'=>'Something went wrong'];
        }
        echo json_encode($response);
    }


    public function deletainews_home(){
         $id=$this->request->getPost('id');
         $cond=['id'=>$id];
         $updateddata=['delete_status'=>1];
         $update = $this->mymodel->deletedata('aitool',$updateddata,$cond);
         if($update){
            $response = ['status'=>'success','message'=>'Data deleted Successfully'];
        }
        else{
            $response = ['status'=>'error','message'=>'Something went wrong'];
        }
        echo json_encode($response);
    }
    public function delete_ads(){
        $id=$this->request->getPost('id');
        $cond=['id'=>$id];
        $updateddata=['delete_status'=>1];
        $update = $this->mymodel->deletedata('ads',$updateddata,$cond);
        if($update){
           $response = ['status'=>'success','message'=>'Data deleted Successfully'];
       }
       else{
           $response = ['status'=>'error','message'=>'Something went wrong'];
       }
       echo json_encode($response);
    }

    public function delete_socialmedia(){
        $id=$this->request->getPost('id');
        $cond=['id'=>$id];
        $updateddata=['delete_status'=>1];
        $update = $this->mymodel->deletedata('socialmedia',$updateddata,$cond);
        if($update){
           $response = ['status'=>'success','message'=>'Data deleted Successfully'];
       }
       else{
           $response = ['status'=>'error','message'=>'Something went wrong'];
       }
       echo json_encode($response);
    }


    public function delete_gpt(){
        $id=$this->request->getPost('id');
        $cond=['id'=>$id];
        $updateddata=['delete_status'=>1];
        $update = $this->mymodel->deletedata('topgpt',$updateddata,$cond);
        if($update){
           $response = ['status'=>'success','message'=>'Data deleted Successfully'];
       }
       else{
           $response = ['status'=>'error','message'=>'Something went wrong'];
       }
       echo json_encode($response);
   }

   public function delete_blog(){
    $id=$this->request->getPost('id');
    $cond=['id'=>$id];
    $updateddata=['delete_status'=>1];
    $update = $this->mymodel->deletedata('blog',$updateddata,$cond);
    if($update){
       $response = ['status'=>'success','message'=>'Data deleted Successfully'];
   }
   else{
       $response = ['status'=>'error','message'=>'Something went wrong'];
   }
   echo json_encode($response);
}

public function delete_category(){
    $id=$this->request->getPost('id');
    $cond=['id'=>$id];
    $updateddata=['delete_status'=>1];
    $update = $this->mymodel->deletedata('category',$updateddata,$cond);
    if($update){
       $response = ['status'=>'success','message'=>'Data deleted Successfully'];
   }
   else{
       $response = ['status'=>'error','message'=>'Something went wrong'];
   }
   echo json_encode($response);
}

public function updateainews_home() {
    $validation = \Config\Services::validation();

    if ($this->request->getMethod() == 'POST') {
        $validation->setRules([
            'id' => ['label' => 'ID', 'rules' => 'required|numeric'], // Adding validation for ID
            'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]'],
            'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[255]', 'min_length[10]']],
        ]); 
        
        //  $validation->setRules([
        //   'id' => ['label' => 'ID', 'rules' => 'required|numeric'], 
        //     'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]'],
        //     'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[255]', 'min_length[10]']],
           
        //     'file' => [
        //         'label' => 'Image',
        //         'rules' => [
        //             'uploaded[file]',
        //             'max_size[file,250]', // 250 KB
        //             'mime_in[file,image/jpg,image/jpeg,image/png]',
        //             'ext_in[file,jpg,jpeg,png]'
        //         ]
        //     ],
        // ]);

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
            return $this->response->setJSON(['status' => 'error', 'message' => $errorMessage]);
        } else {
            $id = $this->request->getPost('id'); // Get the ID from the request
            $title = $this->request->getPost('title');
            $hyperlink = $this->request->getPost('hyperlink');
            $description = $this->request->getPost('description');
            $price = $this->request->getPost('price');
            $plan_type = $this->request->getPost('plan_type');

            if($plan_type == 'free'){
                    $price = 'free';
                  }
                  
            $parent_menu = $this->request->getPost('parent_menu');
            $date = date('Y-m-d');
            $image = $this->request->getFile('file');
            
            
            
            
            
            // $img = $this->request->getFile('file');
            // if ($img && !$img->hasMoved()) {
                
            //     $filename = date('y-m-d') . '_' . $img->getRandomName();
            //     $uploadPath = 'public/uploads/';
            //     $img->move($uploadPath, $filename);
            // }
            
            

            // Check if a new file is uploaded
            if ($image->isValid() && !$image->hasMoved()) {
                // print_r('test');die;
                // $filename = date('y-m-d') . '_' . $image->getName();
                // $uploadPath = 'uploads/';
                // $image->move($uploadPath, $filename);
                
                $filename = date('y-m-d') . '_' . $image->getRandomName();
                $uploadPath = 'public/uploads/';
                $image->move($uploadPath, $filename);
                
                $ai_newsdata = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'content' => $description,
                    'image'=>$filename,
                    'category_name' => $parent_menu,
                    'plan'=>$plan_type,
                    'price' => $price,
                    'updated_at' => $date,
                    'delete_status' => 0
                ];
            } 
            else{
                // print_r('test2');die;
                $ai_newsdata = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'content' => $description,
                    'category_name' => $parent_menu,
                    'price' => $price,
                    'plan'=>$plan_type,
                    'updated_at' => $date,
                    'delete_status' => 0
                ];
            }

            
            $cond = ['id' => $id,'delete_status'=>0];

            // Update data in the database
            $savedata = $this->mymodel->updatedata('aitool', $ai_newsdata, $cond);

            if ($savedata) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            } else {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method']);
    }
}
public function update_ads() {
    $validation = \Config\Services::validation();
 
    if ($this->request->getMethod() == 'POST') {
        $validation->setRules([
            'id' => ['label' => 'ID', 'rules' => 'required|numeric'], // Adding validation for ID
            'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]']
             
        ]);
 
        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
            return $this->response->setJSON(['status' => 'error', 'message' => $errorMessage]);
        } else {
            $id = $this->request->getPost('id'); // Get the ID from the request
            $title = $this->request->getPost('title');
            $hyperlink = $this->request->getPost('hyperlink');
            $ad_type = $this->request->getPost('ad_type');
 
            $datetime = date('Y-m-d H:i:s');
            $image = $this->request->getFile('file');
 
            // Check if a new file is uploaded
            if ($image->isValid() && !$image->hasMoved()) {
                $filename = date('y-m-d') . '_' . $image->getName();
                $uploadPath = 'uploads/';
                $image->move($uploadPath, $filename);
                $ads_data = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'image'=>$filename,
                    'ad_type'=>$ad_type,
                    'updated_at' => $datetime,
                    'delete_status' => 0
                ];
            }
            else{
                $ads_data = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'ad_type'=>$ad_type,
                    'updated_at' => $datetime,
                    'delete_status' => 0
                ];
            }
 
           
            $cond = ['id' => $id,'delete_status'=>0];
 
            // Update data in the database
            $savedata = $this->mymodel->updatedata('ads', $ads_data, $cond);
 
            if ($savedata) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            } else {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method']);
    }
}


public function update_socialmedia() {
    $validation = \Config\Services::validation();
 
    if ($this->request->getMethod() == 'POST') {
        $validation->setRules([
            'id' => ['label' => 'ID', 'rules' => 'required|numeric'], // Adding validation for ID
            'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]']
             
        ]);
 
        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
            return $this->response->setJSON(['status' => 'error', 'message' => $errorMessage]);
        } else {
            $id = $this->request->getPost('id'); // Get the ID from the request
            $title = $this->request->getPost('title');
            $hyperlink = $this->request->getPost('hyperlink');
            // $ad_type = $this->request->getPost('ad_type');
 
            $datetime = date('Y-m-d H:i:s');
            $image = $this->request->getFile('file');
 
            // Check if a new file is uploaded
            if ($image->isValid() && !$image->hasMoved()) {
                $filename = date('y-m-d') . '_' . $image->getName();
                $uploadPath = 'uploads/';
                $image->move($uploadPath, $filename);
                $ads_data = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'image'=>$filename,
                    // 'ad_type'=>$ad_type,
                    'updated_at' => $datetime,
                    'delete_status' => 0
                ];
            }
            else{
                $ads_data = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    // 'ad_type'=>$ad_type,
                    'updated_at' => $datetime,
                    'delete_status' => 0
                ];
            }
 
           
            $cond = ['id' => $id,'delete_status'=>0];
          
            // Update data in the database
            $savedata = $this->mymodel->updatedata('socialmedia', $ads_data, $cond);
 
            if ($savedata) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            } else {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method']);
    }
}
 

public function update_topgpt(){
    $validation = \Config\Services::validation();

    if ($this->request->getMethod() == 'POST') {
        $validation->setRules([
            'id' => ['label' => 'ID', 'rules' => 'required|numeric'], // Adding validation for ID
            'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]'],
                'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[255]', 'min_length[10]']],
        ]); 

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
            return $this->response->setJSON(['status' => 'error', 'message' => $errorMessage]);
        } else {
            $id = $this->request->getPost('id'); // Get the ID from the request
            $title = $this->request->getPost('title');
            $hyperlink = $this->request->getPost('hyperlink');
            $description = $this->request->getPost('description');
           
            $date = date('y-m-d');
            $image = $this->request->getFile('file');

            // Check if a new file is uploaded
            if ($image->isValid() && !$image->hasMoved()) {
                $filename = date('y-m-d') . '_' . $image->getName();
                $uploadPath = 'uploads/';
                $image->move($uploadPath, $filename);
                $gptdata = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'content' => $description,
                    'image'=>$filename,
                  
                    'updated_at' => $date,
                    'delete_status' => 0
                ];
            } 
            else{
                $gptdata = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'content' => $description,
                   
                    'updated_at' => $date,
                    'delete_status' => 0
                ];
            }

            
            $cond = ['id' => $id,'delete_status'=>0];

            // Update data in the database
            $savedata = $this->mymodel->updatedata('topgpt', $gptdata, $cond);

            if ($savedata) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            } else {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method']);
    }
}

public function update_blog(){
    $validation = \Config\Services::validation();

    if ($this->request->getMethod() == 'POST') {
        $validation->setRules([
            'id' => ['label' => 'ID', 'rules' => 'required|numeric'], // Adding validation for ID
             'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]'],
                'description' => ['label' => 'Description', 'rules' => ['required', 'max_length[255]', 'min_length[10]']],
        ]); 

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
            return $this->response->setJSON(['status' => 'error', 'message' => $errorMessage]);
        } else {
            $id = $this->request->getPost('id'); // Get the ID from the request
            $title = $this->request->getPost('title');
            $hyperlink = $this->request->getPost('hyperlink');
            $description = $this->request->getPost('description');
           
            $date = date('y-m-d');
            $image = $this->request->getFile('file');

            // Check if a new file is uploaded
            if ($image->isValid() && !$image->hasMoved()) {
                $filename = date('y-m-d') . '_' . $image->getName();
                $uploadPath = 'uploads/';
                $image->move($uploadPath, $filename);
                $blogdata = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'content' => $description,
                    'image'=>$filename,
                    
                   
                    'updated_at' => $date,
                    'delete_status' => 0
                ];
            } 
            else{
                $blogdata = [
                    'title' => $title,
                    'hyperlink' => $hyperlink,
                    'content' => $description,
                    
                   
                    'updated_at' => $date,
                    'delete_status' => 0
                ];
            }

            
            $cond = ['id' => $id,'delete_status'=>0];

            // Update data in the database
            $savedata = $this->mymodel->updatedata('blog', $blogdata, $cond);

            if ($savedata) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data updated Successfully']);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data updated Successfully']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method']);
    }
}

public function update_category(){
    $validation = \Config\Services::validation();
    if($this->request->getMethod()=='POST'){
        $validation->setRules([
            'title' => ['label' => 'Title', 'rules' => 'required|max_length[30]']
         
        ]); 
       
        if (!$validation->withRequest($this->request)->run()) {
            // Custom error messages
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
           $response = ['status' => 'error', 'message' => $errorMessage];
        }
       else{
        $id= $this->request->getPost('id');
        $title = $this->request->getPost('title');
        $parent = $this->request->getPost('parent');
        if($parent == 0){
            $parentid =0;
            $parenttitle = $title;
        }
        else{
        $parentstringparts = explode(':',$parent);
        $parentid=$parentstringparts[0];
        $parenttitle=$parentstringparts[1];
        }
         $iconstring = $this->request->getPost('icon');
            $icon = str_replace('"', "'", $iconstring);
            $cond=['id'=>$id];
        $savingdata = ['title'=>$title,'parentid'=>$parentid,'parent_title'=>$parenttitle,'icon'=>$icon,'updated_at'=>date('y-m-d'),'delete_status'=>0];
        $save = $this->mymodel->updatedata('category',$savingdata,$cond);
        if($save){
            $response = ['status'=>'success','message'=>'Data updated Successfully'];
        }
        else{
            $response = ['status'=>'error','message'=>'Something went wrong'];
        }
         
       }
    }
    else{
        $response = ['status'=>'error','message'=>'Something went wrong'];
    }
    echo json_encode($response);
}


public function changepassword(){
    $cond=['email'=>session()->get('email')];
    $data['page']='changepassword';
    return view('admin/index',$data);
}

public function post_changepassword(){
    $validation = \Config\Services::validation();
    $newemail = $this->request->getPost('newemail');
    $confirmemail = $this->request->getPost('confirmemail');

    if(!($newemail=='') && !($confirmemail=='')){
        $validatearr=['oldemail' => ['label' => 'Email', 'rules' => 'required|valid_email'], // Adding validation for ID
        'oldpass' => ['label' => 'Password', 'rules' => 'required|min_length[6]'],
        'newemail' => ['label' => 'New Email', 'rules' => 'required|valid_email'], // Adding validation for ID
        'newpass' => ['label' => 'New Password', 'rules' => 'required|min_length[6]'],
        'confirmpass' =>['label'=>'Confirm Password','rules' => 'required|matches[newpass]']];
    }
    else{
        $validatearr=['oldemail' => ['label' => 'Email', 'rules' => 'required|valid_email'], // Adding validation for ID
    'oldpass' => ['label' => 'Password', 'rules' => 'required|min_length[6]'],
    'newpass' => ['label' => 'New Password', 'rules' => 'required|min_length[6]'],
    'confirmpass' =>['label'=>'Confirm Password','rules' => 'required|matches[newpass]']];
    }


    if ($this->request->getMethod() == 'POST') {
        $validation->setRules($validatearr);
         
        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            $errorMessage = implode(" / ", $errors);
            return $this->response->setJSON(['status' => 'error', 'message' => $errorMessage]);
        } else {
            $oldemail = $this->request->getPost('oldemail'); // Get the ID from the request
            $oldpass = $this->request->getPost('oldpass');
           
            $newpass = $this->request->getPost('newpass');
            $cond=['email'=>session()->get('sess_eml'),'password'=>$oldpass];
            $userdata = $this->mymodel->fetchdata('*', 'admin', $cond)->getRow();
            $changeemail=false;
            if ($userdata){
                $condforupdate=['id'=>$userdata->id];
                     if(!($newemail=='')){
                         $newemail = $this->request->getPost('newemail');
                         $datatoupdate = ['password'=>$newpass,'email'=>$newemail,'updated_at'=>date('y-m-d h:i:s')];
                         $changeemail=true;
                     }
                    else{
                        $datatoupdate = ['password'=>$newpass,'updated_at'=>date('y-m-d h:i:s')];
                    }
                    $updatedata = $this->mymodel->updatedata('admin', $datatoupdate, $condforupdate);
                    if ($updatedata) {
                      if($changeemail){
                        $_SESSION['sess_eml']=$newemail;
                      }
                        return $this->response->setJSON(['status' => 'success', 'message' => 'Credentials updated Successfully']);
                    } else {
                        return $this->response->setJSON(['status' => 'error', 'message' => 'Something went wrong']);
                    }
            }
            else{
                return $this->response->setJSON(['status' => 'error', 'message' => 'Wrong Password']);
            }
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request method']);
    }
}

   
}
