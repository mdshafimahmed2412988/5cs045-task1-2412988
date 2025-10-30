<?php
// 5cs045-task1-2412988.php
// Author: Md Shafim Ahmed – Student ID 2412988

include("db.php");

// --- Handle search & sorting ---
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$sort   = isset($_GET['sort']) ? $_GET['sort'] : "book_name";

$allowed = ["book_name","genre","price","date_of_release"];
if (!in_array($sort,$allowed)) $sort = "book_name";

$sql = "SELECT book_name, genre, price, date_of_release 
        FROM books
        WHERE book_name LIKE ? OR genre LIKE ?
        ORDER BY $sort";

$stmt = $mysqli->prepare($sql);
$like = "%".$search."%";
$stmt->bind_param("ss",$like,$like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Books | Task 1 – Md Shafim Ahmed (2412988)</title>
<style>
  body{
    font-family:Segoe UI,Arial,sans-serif;
    background:#f4f6f8;
    margin:0; padding:0;
  }
  header{
    background:#003366; color:#fff;
    padding:20px; text-align:center;
  }
  main{ padding:30px; }
  form.search{
    margin-bottom:20px; text-align:center;
  }
  input[type=text]{
    width:250px; padding:8px;
    border:1px solid #ccc; border-radius:4px;
  }
  button{
    background:#003366; color:white;
    border:none; padding:8px 15px; border-radius:4px;
    cursor:pointer;
  }
  button:hover{ background:#0055aa; }
  table{
    border-collapse:collapse; width:90%; margin:0 auto;
    background:white; box-shadow:0 2px 6px rgba(0,0,0,.1);
  }
  th,td{ padding:10px 12px; border-bottom:1px solid #eee; }
  th{
    background:#0055aa; color:#fff; cursor:pointer;
  }
  tr:hover{ background:#f1f9ff; }
  footer{
    text-align:center; padding:15px;
    font-size:13px; color:#666;
  }
</style>
<script>
  // change sorting
  function sortBy(col){
    const url=new URL(window.location.href);
    url.searchParams.set('sort',col);
    window.location.href=url.toString();
  }
</script>
</head>
<body>
<header>
  <h1>📚 Book List</h1>
  <p>Student ID 2412988 – Md Shafim Ahmed</p>
</header>

<main>
  <form class="search" method="get">
    <input type="text" name="search" placeholder="Search by name or genre" 
           value="<?=htmlspecialchars($search)?>">
    <button type="submit">Search</button>
  </form>

  <table>
    <thead>
      <tr>
        <th onclick="sortBy('book_name')">Book Name ▲▼</th>
        <th onclick="sortBy('genre')">Genre ▲▼</th>
        <th onclick="sortBy('price')">Price ▲▼</th>
        <th onclick="sortBy('date_of_release')">Date of Release ▲▼</th>
      </tr>
    </thead>
    <tbody>
    <?php if($result && $result->num_rows>0): ?>
      <?php while($r=$result->fetch_assoc()): ?>
        <tr>
          <td><?=htmlspecialchars($r['book_name'])?></td>
          <td><?=htmlspecialchars($r['genre'])?></td>
          <td>£<?=number_format($r['price'],2)?></td>
          <td><?=date("d M Y",strtotime($r['date_of_release']))?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4" style="text-align:center;">No books found.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</main>

<footer>
  © 2025 Md Shafim Ahmed – 5CS045 Task 1
</footer>
</body>
</html>
