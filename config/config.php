<?php
class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "gachaastra";
    private $port="3306";

    public function __construct()
{
    try {
        $this->db = new PDO(
            "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname",
            $this->username,
            $this->password
        );

        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch (PDOException $e) {
        die("Koneksi database gagal: " . $e->getMessage());
    }
}

public function show($tabel)
{
$query = $this->db->prepare("SELECT * FROM $tabel");
$query->execute();
$data = $query->fetchAll();
return $data;
}
public function getWhere($tabel,$where)
{

    $a = 0;

   foreach ($where as $key => $value) {
        $setCondition[$a] = $key."='".$value."'";
        $a++;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $s="SELECT * FROM $tabel where $setCondition";
    
    $query = $this->db->prepare($s);
    $query->execute();
    return $query->fetchAll();
}



public function get($tabel,$where)
{
    $a = 0;

   foreach ($where as $key => $value) {
        $setCondition[$a] = $key."='".$value."'";
        $a++;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $s="SELECT * FROM $tabel where $setCondition limit 1";
    
    $query = $this->db->prepare($s);
    $query->execute();
    return $query->fetch();
}

public function countWhere($tabel,$where)
{

    $a = 0;

    foreach ($where as $key => $value) {
        $setCondition[$a] = $key."='".$value."'";
        $a++;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $query = $this->db->prepare(
        "select * from $tabel where $setCondition"
    );
    $query->execute();
    return $query->rowCount();
}


public function del($tabel,$where)
{

    $conditions = [];
    $values = [];

    foreach ($where as $key => $value) {
        $conditions[] = "$key = ?";
        $values[] = $value;
    }

    $sql = "DELETE FROM $tabel WHERE " . implode(" AND ", $conditions);

    $query = $this->db->prepare($sql);
    $query->execute($values);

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
    for ($i=0; $i < $valuesCount; $i++) {
        $valuesPlaceholder .= '?,';
    }
    $valuesPlaceholder = rtrim($valuesPlaceholder, ',');
    $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";
    $statement = $this->db->prepare($query);
    $statement->execute($valuesArray);
    return 1;
} catch (\PDOException $e) {
return 0;
    die("Insert failed: " . $e->getMessage());
}

}

public function save($tabel, $setvals = [], $condition = [])
{
    $set = [];
    $values = [];

    foreach ($setvals as $key => $value) {
        $set[] = "$key = ?";
        $values[] = $value;
    }

    $where = [];

    foreach ($condition as $key => $value) {
        $where[] = "$key = ?";
        $values[] = $value;
    }

    $sql = "UPDATE $tabel SET " . implode(", ", $set)
         . " WHERE " . implode(" AND ", $where);

    $stmt = $this->db->prepare($sql);

    return $stmt->execute($values) ? 1 : 0;
}

public function sql($sql)
{
$query = $this->db->prepare($sql);
$query->execute();
$data = $query->fetchAll();
return $data;
}

public function getLogin($tabel, $username)
{
    // hanya dua tabel yang boleh dipakai login
    if (!in_array($tabel, ['admins', 'artists'], true)) {
        return null;
    }

    $stmt = $this->db->prepare("SELECT * FROM $tabel WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

}
?>