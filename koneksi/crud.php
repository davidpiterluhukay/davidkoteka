<?php
 
  
class Crud extends PDO{
    private $engine; 
    private $host; 
    private $database; 
    private $user; 
    private $pass;
    private $result;    
        
    public function __construct()
    { 
        $this->engine    = 'mysql'; 
        $this->host      = 'localhost'; 
        $this->database = 'koteka'; 
        $this->user  = 'root'; 
        $this->pass  = ''; 
         
        $dns = $this->engine.':dbname='.$this->database.";host=".$this->host; 
        parent::__construct($dns, $this->user, $this->pass ); 
    }
     
    /*
    * Insert values into the table
    */
    public function insert($table,$rows=null)
    {
        $command = 'INSERT INTO '.$table;
        $row = null; $value=null;
        foreach ($rows as $key => $nilainya)
        {
          $row  .=",".$key;
          $value    .=", '".$nilainya."'";
        }
         
        $command .="(".substr($row,1).")";
        $command .="VALUES(".substr($value,1).")";
                   
        $stmt =  parent::prepare($command);
        $stmt->execute();
        $rowcount = $stmt->rowCount();
        return $rowcount;
    }
     
    /*
    * Delete records from the database.
    */
    public function delete($tabel,$where=null)
    {
        $command = 'DELETE FROM '.$tabel;
         
        $list = Array(); $parameter = null;
        foreach ($where as $key => $value) 
        {
          $list[] = "$key = '$value'";
          $parameter .= ', ":'.$key.'":"'.$value.'"';
        } 
        $command .= ' WHERE '.implode(' AND ',$list);
         
        $json = "{".substr($parameter,1)."}";
        $param = json_decode($json,true);
                 
        //$query = parent::prepare($command); 
        $query = $this->prepare($command); 
        $query->execute();
        $rowcount = $query->rowCount();
        return $rowcount;
    }
     
    /*
    * Uddate Record
    */
    public function update($tabel, $fild = null ,$where = null)
    {
         $update = 'UPDATE '.$tabel.' SET ';
         $set=null; $value=null;
         foreach($fild as $key => $values)
         {
             $set .= ", ".$key. " = '".$values."'";
             $value .= ', ":'.$key.'":"'.$values.'"';
         }
         $update .= substr(trim($set),1);
         $json = '{'.substr($value,1).'}';
         $param = json_decode($json,true);
          
         if($where != null)
         {
            $update .= ' WHERE '.$where;
         }
          
         //$query = parent::prepare($update);
         $query = $this->prepare($update);
         $query->execute();
         $rowcount = $query->rowCount();
         return $rowcount;
    }
     
     
    /*
    * Selects information from the database.
    */
    public function select($table, $rows, $where = null, $order = null, $limit= null)
    {
        $command = 'SELECT '.$rows.' FROM '.$table;
        if($where != null)
            $command .= ' WHERE '.$where;
        if($order != null)
            $command .= ' ORDER BY '.$order;            
        if($limit != null)
            $command .= ' LIMIT '.$limit;
             
        //$query = parent::prepare($command);
        $query = $this->prepare($command);
        $query->execute();
         
        
        return $query;
    } 
	
	public function countdata($table,$where=null)
	{
	
		$command="select count(*) from ".$table;
		if($where !=null)
			$command.= " where ".$where;
	
		//$count=parent::query($command)->fetchcolumn();
		$count=$this->query($command)->fetchcolumn();
		return $count;
	
	}
 
    /*
    * Returns the result set
    */
    public function getResult()
    {
        return $this->result;
    }
	
     
     
}
 
?>