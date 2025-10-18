<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
include "db.php";
$method = $_SERVER['REQUEST_METHOD'];

switch($method){
    case "GET":
        if(isset($_GET['id'])){
            $res=$conn->query("SELECT * FROM profiles WHERE id=".$_GET['id']);
            echo json_encode($res->fetch_assoc());
        } else {
            $res=$conn->query("SELECT * FROM profiles");
            $data=[]; while($row=$res->fetch_assoc()) $data[]=$row; echo json_encode($data);
        }
        break;
    case "POST":
        $input=json_decode(file_get_contents('php://input'),true);
        $user_id=$input['user_id']; $alamat=$input['alamat']; $no_hp=$input['no_hp']; $tgl=$input['tanggal_lahir']; $foto=$input['foto']??'';
        $sql="INSERT INTO profiles (user_id,alamat,no_hp,tanggal_lahir,foto) VALUES ('$user_id','$alamat','$no_hp','$tgl','$foto')";
        echo $conn->query($sql)?json_encode(["message"=>"Profile berhasil ditambahkan"]):json_encode(["error"=>$conn->error]);
        break;
    case "PUT":
        $input=json_decode(file_get_contents('php://input'),true);
        $id=$input['id']; $alamat=$input['alamat']; $no_hp=$input['no_hp']; $tgl=$input['tanggal_lahir']; $foto=$input['foto']??'';
        $sql="UPDATE profiles SET alamat='$alamat', no_hp='$no_hp', tanggal_lahir='$tgl', foto='$foto' WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Profile berhasil diupdate"]):json_encode(["error"=>$conn->error]);
        break;
    case "DELETE":
        $id=$_GET['id']; $sql="DELETE FROM profiles WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Profile berhasil dihapus"]):json_encode(["error"=>$conn->error]);
        break;
}
?>
