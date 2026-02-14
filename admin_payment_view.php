<?php
session_start();
if(!isset($_SESSION['admin'])) $_SESSION['admin']="admin"; // demo

$conn=new mysqli("localhost","root","","example");
if($conn->connect_error) die("DB fail");

// --- Approvals: Mark as paid / cheating ---
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])){
    $id=(int)$_POST['id'];
    if($_POST['action']==='mark_paid'){
        $txn=trim($_POST['txn_id']);
        $u=$conn->prepare("UPDATE payments SET status='paid', txn_id=? WHERE id=? AND status='pending'");
        $u->bind_param("si",$txn,$id); $u->execute(); $u->close();
    }
    elseif($_POST['action']==='cheating'){
        $u=$conn->prepare("UPDATE payments SET status='cheating' WHERE id=? AND status='pending'");
        $u->bind_param("i",$id); $u->execute(); $u->close();
    }
    header("Location: admin_payment_view.php?ok=1"); exit;
}

// --- For filter view ---
$filter = $_GET['filter'] ?? 'approvals';

if($filter==='all'){
    $res=$conn->query("SELECT roll_number,name FROM students ORDER BY roll_number ASC");
}
elseif($filter==='unpaid'){
    $res=$conn->query("SELECT s.roll_number,s.name 
                       FROM students s 
                       JOIN payments p ON s.roll_number=p.roll_number 
                       WHERE p.status='unpaid' GROUP BY s.roll_number");
}
elseif($filter==='paid'){
    $res=$conn->query("SELECT s.roll_number,s.name,p.txn_id 
                       FROM students s 
                       JOIN payments p ON s.roll_number=p.roll_number 
                       WHERE p.status='paid' GROUP BY s.roll_number");
}
elseif($filter==='approvals'){
    $res=$conn->query("SELECT * FROM payments WHERE status='pending' ORDER BY created_at DESC");
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin – Payments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; font-family:'Segoe UI',sans-serif; }
    .container { margin-top:40px; }
    .card { border-radius:15px; box-shadow:0 2px 8px rgba(0,0,0,.1); }
    .btn-group a { margin-right:8px; }
    table { background:white; border-radius:10px; overflow:hidden; }
    th { background:#343a40; color:white; }
  </style>
</head>
<body>
<div class="container">
  <div class="text-center mb-4">
    <h2 class="fw-bold">💳 Admin – Payments</h2>
  </div>

  <!-- Filter buttons -->
  <div class="text-center mb-4">
    <div class="btn-group">
      <a href="?filter=approvals" class="btn btn-warning <?=($filter==='approvals')?'active':''?>">Pending Approvals</a>
      <a href="?filter=all" class="btn btn-secondary <?=($filter==='all')?'active':''?>">All Students</a>
      <a href="?filter=unpaid" class="btn btn-danger <?=($filter==='unpaid')?'active':''?>">Unpaid</a>
      <a href="?filter=paid" class="btn btn-success <?=($filter==='paid')?'active':''?>">Paid</a>
    </div>
  </div>

  <div class="card p-4">
  <?php if($filter==='approvals'): ?>
    <h4 class="mb-3">⏳ Pending Approvals</h4>
    <?php if($res->num_rows===0): ?>
      <div class="alert alert-info">No pending requests</div>
    <?php else: ?>
      <table class="table table-bordered table-striped text-center">
        <tr>
          <th>ID</th><th>Roll</th><th>Amount</th><th>Requested At</th><th>Txn ID</th><th>Action</th>
        </tr>
        <?php while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?=$r['id']?></td>
            <td><?=$r['roll_number']?></td>
            <td>₹<?=number_format($r['amount'],2)?></td>
            <td><?=$r['created_at']?></td>
            <td><?=htmlspecialchars($r['txn_id']?:'-')?></td>
            <td>
              <form method="post" class="d-flex gap-2">
                <input type="hidden" name="id" value="<?=$r['id']?>">
                <input type="text" class="form-control form-control-sm" name="txn_id" placeholder="Txn ID">
                <button type="submit" name="action" value="mark_paid" class="btn btn-sm btn-success">✔ Paid</button>
                <button type="submit" name="action" value="cheating" class="btn btn-sm btn-danger">🚫 Cheating</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php endif; ?>

  <?php elseif($filter==='all'): ?>
    <h4>👨‍🎓 All Students</h4>
    <table class="table table-bordered table-striped text-center">
      <tr><th>Roll</th><th>Name</th></tr>
      <?php while($r=$res->fetch_assoc()): ?>
        <tr><td><?=$r['roll_number']?></td><td><?=$r['name']?></td></tr>
      <?php endwhile; ?>
    </table>

  <?php elseif($filter==='unpaid'): ?>
    <h4 class="text-danger">⚠️ Unpaid Students</h4>
    <table class="table table-bordered table-striped text-center">
      <tr><th>Roll</th><th>Name</th></tr>
      <?php while($r=$res->fetch_assoc()): ?>
        <tr><td><?=$r['roll_number']?></td><td><?=$r['name']?></td></tr>
      <?php endwhile; ?>
    </table>

  <?php elseif($filter==='paid'): ?>
    <h4 class="text-success">✅ Paid Students</h4>
    <table class="table table-bordered table-striped text-center">
      <tr><th>Roll</th><th>Name</th><th>Txn ID</th></tr>
      <?php while($r=$res->fetch_assoc()): ?>
        <tr><td><?=$r['roll_number']?></td><td><?=$r['name']?></td><td><?=$r['txn_id']?></td></tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
  </div>
</div>
</body>
</html>
