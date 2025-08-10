<?php

class CreateDb{
	
	public $servername;
	public $username;
	public $password;
	public $dbname;
	public $tablename;
	public $con;
	
	// class constructor
	public function __construct(
		// these are arguments
		// same as public function__construct($dbname = "Newdb", $tablename = "Productdb", $servername = "localhost", $username = "root", $password = "")
		// these are default values assigned to the variables, if no actual value passed to it, then default values will be used
		$dbname = "Newdb",
		$tablename = "Productdb",
		$servername = "localhost",
		$username = "root",
		$password = ""
	){
		// constructor body starts here
		// this.dbname = dbname;
		$this->dbname = $dbname;
		$this->tablename = $tablename;
		$this->servername = $servername;
		$this->username = $username;
		$this->password = $password;
		
		// create Connection
		// initialize $con
		$this->con = mysqli_connect($servername, $username, $password, $dbname);
		
		// check Connection
		if(!$this->con) {
			die("Connection failed: " . mysqli_connect_error());
		}
		
		// Once have valid connection, query create database
		
	}
	
	// get product from the database
	public function getData(){
		
		$sql = "SELECT * FROM $this->tablename";
		$products = mysqli_query($this->con, $sql);
		
		if (mysqli_num_rows($products) > 0) {
			return $products;
		} else {
			echo "<p>No products found.</p>";
		}
	}	

}



?>
