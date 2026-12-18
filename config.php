<?php
class Database
{
private $db;
private $servername = "localhost";
private $username = "root";
private $password = "";
private $dbname = "merchadb";
private $port = "3306";

public function __construct()
{
try {
$this->db = new PDO("mysql:host=$this->servername;port=$this->port;dbname=$this->dbname", $this->username, $this->password);
$this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
die("Connection failed: " . $e->getMessage());
}
}

public function show($tabel)
{
$query = $this->db->prepare("SELECT * FROM $tabel");
$query->execute();
$data = $query->fetchAll();
return $data;
}

public function get($tabel, $where)
{
$setCondition = [];
$a = 0;

foreach ($where as $key => $value) {
$setCondition[$a] = $key . "='" . $value . "'";
$a++;
}

$setCondition = implode(" AND ", $setCondition);
$s = "SELECT * FROM $tabel WHERE $setCondition LIMIT 1";

$query = $this->db->prepare($s);
$query->execute();
return $query->fetch();
}

public function getWhere($tabel, $where)
{
$setCondition = [];
$a = 0;

foreach ($where as $key => $value) {
$setCondition[$a] = $key . "='" . $value . "'";
$a++;
}

$setCondition = implode(" AND ", $setCondition);
$s = "SELECT * FROM $tabel WHERE $setCondition";

$query = $this->db->prepare($s);
$query->execute();
return $query->fetchAll();
}

public function countWhere($tabel, $where)
{
$setCondition = [];
$a = 0;

foreach ($where as $key => $value) {
$setCondition[$a] = $key . "='" . $value . "'";
$a++;
}

$setCondition = implode(" AND ", $setCondition);
$query = $this->db->prepare("SELECT * FROM $tabel WHERE $setCondition");
$query->execute();
return $query->rowCount();
}

public function del($tabel, $where)
{
$setCondition = [];
$a = 0;

foreach ($where as $key => $value) {
$setCondition[$a] = $key . "='" . $value . "'";
$a++;
}

$setCondition = implode(" AND ", $setCondition);

$query = $this->db->prepare("DELETE FROM $tabel WHERE $setCondition");
$query->execute();
return $query->rowCount();
}

public function insert($table, $data = [])
{
try {
$columnsArray = array_keys($data);
$columnsString = implode(',', $columnsArray);
$valuesArray = array_values($data);
$valuesCount = count($valuesArray);
$valuesPlaceholder = '';

for ($i = 0; $i < $valuesCount; $i++) {
$valuesPlaceholder .= '?,';
}

$valuesPlaceholder = rtrim($valuesPlaceholder, ',');
$query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";
$statement = $this->db->prepare($query);
$statement->execute($valuesArray);
return 1;

} catch (\PDOException $e) {
die("Insert failed: " . $e->getMessage());
return 0;
}
}

public function save($tabel, $setvals = [], $condition = [])
{
try {
$i = 0;
$setExp = [];

foreach ($setvals as $key => $value) {
$setExp[$i] = $key . "='" . $value . "'";
$i++;
}

$setExp = implode(", ", $setExp);

$a = 0;
$setCondition = [];

foreach ($condition as $key => $value) {
$setCondition[$a] = $key . "='" . $value . "'";
$a++;
}

$setCondition = implode(" AND ", $setCondition);
$stmt = $this->db->prepare("UPDATE $tabel SET $setExp WHERE $setCondition");
$stmt->execute();
return 1;

} catch (Exception $e) {
echo $e->getMessage();
return 0;
}
}

public function sql($sql)
{
$query = $this->db->prepare($sql);
$query->execute();
$data = $query->fetchAll();
return $data;
}
public function authUser($user)
{
$query = $this->db->prepare("SELECT * FROM users WHERE user = ?");
$query->execute([$user]);
return $query->fetch(PDO::FETCH_ASSOC);
}

public function selectData($sql, $params = [])
{
$query = $this->db->prepare($sql);
$query->execute($params);
return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function executeData($sql, $params = [])
{
$query = $this->db->prepare($sql);
$query->execute($params);
return $query->rowCount();
}
}
?>
