<?php
 
namespace App\Models;
 
use CodeIgniter\Model;
 
class MyModel extends Model
{
 

    public function fetchlogin($tbl, $email) 
    {
        // print_r('testing');die;
        $builder = $this->db->table($tbl); 
        $data = $builder->where('email', $email)
                        ->get()
                        ->getRowArray(); 
        return $data;
        // return $data ? 1 : 0;
    }
    
    
    protected $table = 'users';
    public function findUserByGoogleId($table, $email)
    {
        $data = $this->db->table($table)
        ->where($email)
        ->get()
        ->getRowArray();
          return $data ? 1 : 0;
    }
    
   

    // public function fetchdata($select = '*', $table, $where = null ,$grp=null,$orderby=null,$order='asc', $offset = null, $limit = null)
    // {
    //     $builder = $this->db->table($table);
    //     $builder->select($select);
       
    //     if ($where != null) {
    //         $builder->where($where);
    //     }
        
    //     if ($grp != null) {
    //         $builder->groupBy($grp);
    //     }
        
    //     if ($orderby != null) {
    //         $builder->orderBy($orderby,$order);
    //     }
        
    //     if ($limit !== null && $offset !== null) {
    //         $builder->limit($limit, $offset);
    //         } elseif ($limit !== null) {
    //             $builder->limit($limit);
    //     }
 
    //     return $builder->get();
    // }
    
 public function fetchdata($select = '*', $table, $where = null, $grp = null, $orderby = null, $order = 'asc', $offset = null, $limit = null)
{
    // print_r($limit);die;
    $builder = $this->db->table($table);
    $builder->select($select);

    if ($where !== null) {
        $builder->where($where);
    }

    if ($grp !== null) {
        $builder->groupBy($grp);
    }

    if ($orderby !== null && $order !== null) {
        $builder->orderBy($orderby, $order);
    }

    if ($limit !== null && $offset !== null) {
        $builder->limit($limit, $offset);
    } elseif ($limit !== null) {
        $builder->limit($limit);
    }

    return $builder->get();
}



    
   public function fetchselectedrows($select = '*', $table, $where = null, $grp = null, $orderby = null, $order = 'asc')
{
    $builder = $this->db->table($table);
    $builder->select($select);
 
    // Check if $where is not null and not an empty array
    if (!is_null($where) && !empty($where)) {
        $builder->whereIn('id', $where);
    }
 
    if (!is_null($grp)) {
        $builder->groupBy($grp);
    }
 
    if (!is_null($orderby)) {
        $builder->orderBy($orderby, $order);
    }
 
    // Assuming you always want to include only rows with delete_status = 0
    $builder->where('delete_status', 0);
 
    return $builder->get();
}
 
 
    public function insertdata($tbl, $data) {
        $builder = $this->db->table($tbl);
        $builder->insert($data);
        if ($this->db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    
     public function get_user_by_email($tbl, $email)
    {
        $builder = $this->db->table($tbl); 
        $data = $builder->where('email', $email)
                        ->get()
                        ->getRowArray(); 
        return $data;
        // return $data ? 1 : 0;
    }
 
    public function deletedata($tbl,$data,$where) {
        $builder = $this->db->table($tbl);
       
        if ($where != null) {
            $builder->where($where);
        }
        $builder->update($data);
        if ($this->db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }
 
    public function updatedata($tbl,$data,$where){
        $builder = $this->db->table($tbl);
       
        if ($where != null) {
            $builder->where($where);
        }
        $builder->update($data);
        if ($this->db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function fetchsimilar($select = '*', $table, $where = null, $like = null, $grp = null, $orderby = null, $order = 'asc')
{
    $builder = $this->db->table($table);
    $builder->select($select);
 
    if ($where != null) {
        $builder->where($where);
    }
 
    if ($like != null) {
        foreach ($like as $field => $value) {
            $builder->like($field, $value);
        }
    }
 
    if ($grp != null) {
        $builder->groupBy($grp);
    }
 
    if ($orderby != null) {
        $builder->orderBy($orderby, $order);
    }
 
    return $builder->get();
}


public function getjoindata($select = '*', $table1, $table2, $joinCondition, $where = null, $grp = null, $orderby = null, $order = 'asc',$jointype='left', $offset = null, $limit = null)
{
    $builder = $this->db->table($table1);
    $builder->select($select);
    $builder->join($table2, $joinCondition,$jointype);
 
    if ($where != null) {
        $builder->where($where);
    }
 
    if ($grp != null) {
        $builder->groupBy($grp);
    }
 
    if ($orderby != null) {
        $builder->orderBy($orderby, $order);
    }
 
    return $builder->get();
}



public function getmultijoindata($select = '*', $table1, $table2,$table3, $joinCondition,$joincondition2, $where = null, $grp = null, $orderby = null, $order = 'asc',$jointype='left',$jointype2='left'){
    $builder = $this->db->table($table1);
    $builder->select($select);
    $builder->join($table2, $joinCondition,$jointype);
    $builder->join($table3, $joinCondition2,$jointype2);
 
    if ($where != null) {
        $builder->where($where);
    }
 
    if ($grp != null) {
        $builder->groupBy($grp);
    }
 
    if ($orderby != null) {
        $builder->orderBy($orderby, $order);
    }
 
    return $builder->get();
}
   
}
 