<?php
namespace App\Models;

class AccountsDataModel extends MasterSupportModel
{
    public function getRows_inner($table1,$table2,$col,$join,$condition=[])
    {
        return $this->db->table($table1)->select($col)->join($table2,$join)->where($condition)->countAllResults();
    }
    public function show_limit_inner($table1,$table2,$col,$limit,$start,$by,$order,$join,$condition=[])
    {
        return $this->db->table($table1)->select($col)->join($table2,$join)->where($condition)->orderBy($by,$order)->limit($limit,$start)->get()->getResult();
    }
    public function inner_join_sum($table1,$table2,$col,$join,$condition=[])
    {
        return $this->db->table($table1)->selectSum($col,'amount')->join($table2,$join)->where($condition)->get()->getRow()->amount??0;
    }

    public function union($table1,$table2,$column,$condition1,$condition2)
    {
        $left=$this->db->table($table1)->select($column)->where($condition1,null,false);
        $right=$this->db->table($table2)->select($column)->where($condition2,null,false);
        return $left->union($right)->get()->getResult();
    }
}
