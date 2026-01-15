<?php
// ================== CONNECT DB (PDO) ==================
$host = "localhost";
$db   = "crud_demo";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("DB ERROR");
}

// ================== AJAX PROCESS ==================
if(isset($_POST['action'])){

    // INSERT
    if($_POST['action']=="add"){
        $stmt = $pdo->prepare(
            "INSERT INTO users(name,sex,phone,email,birthday)
             VALUES(?,?,?,?,?)"
        );
        $stmt->execute([
            $_POST['name'],
            $_POST['sex'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['birthday']
        ]);
        exit;
    }

    // UPDATE
    if($_POST['action']=="edit"){
        $stmt = $pdo->prepare(
            "UPDATE users SET
            name=?, sex=?, phone=?, email=?, birthday=?
            WHERE id=?"
        );
        $stmt->execute([
            $_POST['name'],
            $_POST['sex'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['birthday'],
            $_POST['id']
        ]);
        exit;
    }

    // DELETE
    if($_POST['action']=="delete"){
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$_POST['id']]);
        exit;
    }
}

// ================== FETCH DATA ==================
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>CRUD ระบบจัดการข้อมูล</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f1f3f7}
.card{border-radius:15px}
.btn{border-radius:10px}
</style>
</head>

<body class="p-4">

<div class="container">
<div class="card shadow p-4">

<h3 class="mb-3 text-primary">📋 จัดการข้อมูลผู้ใช้</h3>

<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
➕ เพิ่มข้อมูล
</button>

<table class="table table-bordered table-hover text-center">
<thead class="table-primary">
<tr>
<th>ID</th>
<th>ชื่อ</th>
<th>เพศ</th>
<th>โทร</th>
<th>Email</th>
<th>วันเกิด</th>
<th>จัดการ</th>
</tr>
</thead>

<tbody>
<?php foreach($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['sex'] ?></td>
<td><?= $u['phone'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['birthday'] ?></td>
<td>
<button class="btn btn-warning btn-sm"
onclick='editUser(<?= json_encode($u) ?>)'>แก้ไข</button>

<button class="btn btn-danger btn-sm"
onclick="deleteUser(<?= $u['id'] ?>)">ลบ</button>
</td>
</tr>
<?php endforeach ?>
</tbody>
</table>

</div>
</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header bg-success text-white">
<h5>เพิ่มข้อมูล</h5>
</div>
<div class="modal-body">
<input class="form-control mb-2" id="add_name" placeholder="ชื่อ">
<select class="form-control mb-2" id="add_sex">
<option>ชาย</option><option>หญิง</option>
</select>
<input class="form-control mb-2" id="add_phone" placeholder="โทร">
<input class="form-control mb-2" id="add_email" placeholder="Email">
<input type="date" class="form-control mb-2" id="add_birthday">
</div>
<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
<button class="btn btn-success" onclick="addUser()">บันทึก</button>
</div>
</div>
</div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header bg-warning">
<h5>แก้ไขข้อมูล</h5>
</div>
<div class="modal-body">
<input type="hidden" id="edit_id">
<input class="form-control mb-2" id="edit_name">
<select class="form-control mb-2" id="edit_sex">
<option>ชาย</option><option>หญิง</option>
</select>
<input class="form-control mb-2" id="edit_phone">
<input class="form-control mb-2" id="edit_email">
<input type="date" class="form-control mb-2" id="edit_birthday">
</div>
<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
<button class="btn btn-warning" onclick="updateUser()">บันทึก</button>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function addUser(){
fetch("",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`action=add&name=${add_name.value}&sex=${add_sex.value}&phone=${add_phone.value}&email=${add_email.value}&birthday=${add_birthday.value}`
}).then(()=>location.reload());
}

function editUser(u){
edit_id.value=u.id;
edit_name.value=u.name;
edit_sex.value=u.sex;
edit_phone.value=u.phone;
edit_email.value=u.email;
edit_birthday.value=u.birthday;
new bootstrap.Modal(document.getElementById('editModal')).show();
}

function updateUser(){
fetch("",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`action=edit&id=${edit_id.value}&name=${edit_name.value}&sex=${edit_sex.value}&phone=${edit_phone.value}&email=${edit_email.value}&birthday=${edit_birthday.value}`
}).then(()=>location.reload());
}

function deleteUser(id){
if(confirm("ยืนยันการลบ?")){
fetch("",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`action=delete&id=${id}`
}).then(()=>location.reload());
}
}
</script>

</body>
</html>
