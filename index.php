<?php
require_once 'includes/db.php';
session_start();

$page = $_GET['page'] ?? 'home';
$allowed = ['home','books','add','search','edit'];
if (!in_array($page, $allowed)) $page = 'home';

$total   = $conn->query("SELECT COUNT(*) AS c FROM books")->fetch_assoc()['c'];
$cats    = $conn->query("SELECT COUNT(DISTINCT category) AS c FROM books")->fetch_assoc()['c'];
$authors = $conn->query("SELECT COUNT(DISTINCT author) AS c FROM books")->fetch_assoc()['c'];
$newest  = $conn->query("SELECT MAX(year_published) AS y FROM books")->fetch_assoc()['y'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LibraryOS — Digital Library System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ENTRANCE OVERLAY -->
<div class="entrance-overlay" id="entrance">
  <div class="entrance-inner">
    <div class="entrance-icon">📚</div>
    <div class="entrance-title">LibraryOS</div>
    <div class="entrance-sub">Your Digital Reading Universe</div>
    <div class="entrance-bar"><div class="entrance-fill"></div></div>
  </div>
</div>

<div class="app-shell">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <span class="brand-icon">📚</span>
      <div>
        <div class="brand-name">Library<span>OS</span></div>
        <div class="brand-tagline">Digital Collection</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">Main Menu</div>
      <a href="?page=home" class="nav-item <?= $page==='home'?'active':'' ?>">
        <span class="nav-icon">🏠</span>
        <span>Dashboard</span>
      </a>
      <a href="?page=books" class="nav-item <?= $page==='books'?'active':'' ?>">
        <span class="nav-icon">📖</span>
        <span>All Books</span>
        <span class="nav-count"><?= $total ?></span>
      </a>
      <a href="?page=add" class="nav-item <?= $page==='add'?'active':'' ?>">
        <span class="nav-icon">➕</span>
        <span>Add Book</span>
      </a>
      <a href="?page=search" class="nav-item <?= $page==='search'?'active':'' ?>">
        <span class="nav-icon">🔍</span>
        <span>Search</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-stats-mini">
        <div class="mini-stat"><span><?= $cats ?></span> Categories</div>
        <div class="mini-stat"><span><?= $authors ?></span> Authors</div>
      </div>
      <div class="sidebar-credit">LibraryOS v2.0</div>
    </div>
  </aside>

  <!-- MOBILE TOPBAR -->
  <div class="mobile-topbar">
    <button class="hamburger" id="hamburger">☰</button>
    <div class="mobile-brand">📚 LibraryOS</div>
  </div>

  <!-- MAIN CONTENT -->
  <main class="main-content">

    <?php if (isset($_SESSION['msg'])): ?>
      <div class="toast <?= $_SESSION['type'] ?>"><?= $_SESSION['msg'] ?>
        <button onclick="this.parentElement.remove()">✕</button>
      </div>
      <?php unset($_SESSION['msg'], $_SESSION['type']); ?>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
      <div class="toast success">Book deleted successfully. <button onclick="this.parentElement.remove()">✕</button></div>
    <?php endif; ?>

    <!-- ===== HOME ===== -->
    <?php if ($page === 'home'): ?>
    <div class="page-header">
      <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-sub">Welcome back — your library at a glance</p>
      </div>
      <a href="?page=add" class="btn-primary">+ Add Book</a>
    </div>

    <div class="stats-grid">
      <div class="stat-card s1">
        <div class="stat-icon">📚</div>
        <div class="stat-val"><?= $total ?></div>
        <div class="stat-lbl">Total Books</div>
      </div>
      <div class="stat-card s2">
        <div class="stat-icon">🗂️</div>
        <div class="stat-val"><?= $cats ?></div>
        <div class="stat-lbl">Categories</div>
      </div>
      <div class="stat-card s3">
        <div class="stat-icon">✍️</div>
        <div class="stat-val"><?= $authors ?></div>
        <div class="stat-lbl">Authors</div>
      </div>
      <div class="stat-card s4">
        <div class="stat-icon">📅</div>
        <div class="stat-val"><?= $newest ?? '—' ?></div>
        <div class="stat-lbl">Newest Year</div>
      </div>
    </div>

    <div class="section-header">
      <h2 class="section-title">Recently Added</h2>
    </div>
    <div class="book-grid">
    <?php
    $recent = $conn->query("SELECT * FROM books ORDER BY created_at DESC LIMIT 6");
    $palettes = [
      ['#F5E6D3','#8B4513'],
      ['#D3E8F5','#1A5276'],
      ['#D5F5E3','#1E8449'],
      ['#F5D3E8','#7B241C'],
      ['#E8D5F5','#5B2C6F'],
      ['#F5F5D3','#7D6608'],
    ];
    $emojis = ['📘','📗','📙','📕','📔','📒'];
    while ($b = $recent->fetch_assoc()):
      $idx = $b['id'] % 6;
      [$bg, $fg] = $palettes[$idx];
      $ico = $emojis[$idx];
      $cc  = strtolower(str_replace('Technology','tech',$b['category']));
    ?>
    <div class="book-card" style="--card-accent:<?= $bg ?>">
      <a href="?page=books&delete=<?= $b['id'] ?>" class="card-del" onclick="return confirm('Delete this book?')" title="Delete">✕</a>
      <div class="card-cover" style="background:<?= $bg ?>;color:<?= $fg ?>"><?= $ico ?></div>
      <div class="card-body">
        <div class="card-title"><?= htmlspecialchars($b['title']) ?></div>
        <div class="card-author"><?= htmlspecialchars($b['author']) ?></div>
        <div class="card-footer">
          <span class="badge <?= $cc ?>"><?= $b['category'] ?></span>
          <span class="card-year"><?= $b['year_published'] ?? '' ?></span>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
    </div>

    <!-- ===== ALL BOOKS ===== -->
    <?php elseif ($page === 'books'): ?>
    <?php
    if (isset($_GET['delete'])) {
        $id = (int)$_GET['delete'];
        $conn->query("DELETE FROM books WHERE id=$id");
        header("Location: ?page=books&deleted=1"); exit;
    }
    $books = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
    ?>
    <div class="page-header">
      <div>
        <h1 class="page-title">All Books</h1>
        <p class="page-sub"><?= $total ?> books in your collection</p>
      </div>
      <a href="?page=add" class="btn-primary">+ Add Book</a>
    </div>
    <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Title</th><th>Author</th><th>Category</th><th>Year</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php $n=1; while ($b = $books->fetch_assoc()):
        $cc=strtolower(str_replace('Technology','tech',$b['category'])); ?>
      <tr>
        <td class="row-num"><?= $n++ ?></td>
        <td class="row-title"><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['author']) ?></td>
        <td><span class="badge <?= $cc ?>"><?= $b['category'] ?></span></td>
        <td><?= $b['year_published'] ?? '—' ?></td>
        <td class="row-actions">
          <a href="?page=edit&id=<?= $b['id'] ?>" class="btn-edit">Edit</a>
          <a href="?page=books&delete=<?= $b['id'] ?>" class="btn-del" onclick="return confirm('Delete this book?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    </div>

    <!-- ===== ADD BOOK ===== -->
    <?php elseif ($page === 'add'): ?>
    <?php
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title  = trim($conn->real_escape_string($_POST['title'] ?? ''));
        $author = trim($conn->real_escape_string($_POST['author'] ?? ''));
        $cat    = $conn->real_escape_string($_POST['category'] ?? '');
        $year   = (int)($_POST['year'] ?? 0);
        $desc   = $conn->real_escape_string($_POST['description'] ?? '');
        if (!$title)  $errors[] = 'Book title is required.';
        if (!$author) $errors[] = 'Author name is required.';
        if (!$cat)    $errors[] = 'Please select a category.';
        if (empty($errors)) {
            $yr = $year ? $year : 'NULL';
            $conn->query("INSERT INTO books (title,author,category,year_published,description) VALUES ('$title','$author','$cat',$yr,'$desc')");
            header("Location: ?page=books"); exit;
        }
    }
    ?>
    <div class="page-header">
      <div>
        <h1 class="page-title">Add New Book</h1>
        <p class="page-sub">Expand your collection</p>
      </div>
    </div>
    <div class="form-wrap">
      <?php if (!empty($errors)): ?>
        <div class="alert-err">
          <?php foreach($errors as $e): ?><div>⚠ <?= $e ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>
      <form method="POST" id="bookForm">
        <div class="form-grid">
          <div class="form-group">
            <label>Book Title <span class="req">*</span></label>
            <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" placeholder="Enter book title" required>
          </div>
          <div class="form-group">
            <label>Author <span class="req">*</span></label>
            <input type="text" name="author" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>" placeholder="Author name" required>
          </div>
          <div class="form-group">
            <label>Category <span class="req">*</span></label>
            <select name="category" required>
              <option value="">Select category</option>
              <?php foreach(['Fiction','Science','History','Technology','Literature','Philosophy'] as $c): ?>
              <option <?= ($_POST['category']??'')===$c?'selected':'' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Year Published</label>
            <input type="number" name="year" value="<?= $_POST['year'] ?? '' ?>" placeholder="e.g. 2023" min="1000" max="2099">
          </div>
        </div>
        <div class="form-group full">
          <label>Description</label>
          <textarea name="description" placeholder="Brief description of the book..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-primary">Save Book</button>
          <a href="?page=books" class="btn-secondary">Cancel</a>
        </div>
      </form>
    </div>

    <!-- ===== EDIT BOOK ===== -->
    <?php elseif ($page === 'edit'): ?>
    <?php
    $id = (int)($_GET['id'] ?? 0);
    $b  = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
    if (!$b) { header("Location: ?page=books"); exit; }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title  = $conn->real_escape_string(trim($_POST['title'] ?? ''));
        $author = $conn->real_escape_string(trim($_POST['author'] ?? ''));
        $cat    = $conn->real_escape_string($_POST['category'] ?? '');
        $year   = (int)($_POST['year'] ?? 0);
        $desc   = $conn->real_escape_string($_POST['description'] ?? '');
        if ($title && $author && $cat) {
            $yr = $year ?: 'NULL';
            $conn->query("UPDATE books SET title='$title',author='$author',category='$cat',year_published=$yr,description='$desc' WHERE id=$id");
            header("Location: ?page=books"); exit;
        }
    }
    ?>
    <div class="page-header">
      <div>
        <h1 class="page-title">Edit Book</h1>
        <p class="page-sub">Update book information</p>
      </div>
    </div>
    <div class="form-wrap">
      <form method="POST" id="bookForm">
        <div class="form-grid">
          <div class="form-group">
            <label>Book Title <span class="req">*</span></label>
            <input type="text" name="title" value="<?= htmlspecialchars($b['title']) ?>" required>
          </div>
          <div class="form-group">
            <label>Author <span class="req">*</span></label>
            <input type="text" name="author" value="<?= htmlspecialchars($b['author']) ?>" required>
          </div>
          <div class="form-group">
            <label>Category <span class="req">*</span></label>
            <select name="category" required>
              <?php foreach(['Fiction','Science','History','Technology','Literature','Philosophy'] as $c): ?>
              <option <?= $b['category']===$c?'selected':'' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Year Published</label>
            <input type="number" name="year" value="<?= $b['year_published'] ?>" min="1000" max="2099">
          </div>
        </div>
        <div class="form-group full">
          <label>Description</label>
          <textarea name="description"><?= htmlspecialchars($b['description']) ?></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-primary">Update Book</button>
          <a href="?page=books" class="btn-secondary">Cancel</a>
        </div>
      </form>
    </div>

    <!-- ===== SEARCH ===== -->
    <?php elseif ($page === 'search'): ?>
    <?php
    $q = trim($_GET['q'] ?? '');
    $cat = $_GET['cat'] ?? '';
    $results = null;
    if ($q || $cat) {
        $where = [];
        if ($q)   { $qs = $conn->real_escape_string($q); $where[] = "(title LIKE '%$qs%' OR author LIKE '%$qs%')"; }
        if ($cat) { $cs = $conn->real_escape_string($cat); $where[] = "category='$cs'"; }
        $sql     = "SELECT * FROM books WHERE ".implode(' AND ',$where)." ORDER BY title";
        $results = $conn->query($sql);
    }
    ?>
    <div class="page-header">
      <div>
        <h1 class="page-title">Search Books</h1>
        <p class="page-sub">Find any book in your collection</p>
      </div>
    </div>
    <div class="search-bar">
      <form method="GET" class="search-form">
        <input type="hidden" name="page" value="search">
        <div class="search-input-wrap">
          <span class="search-icon">🔍</span>
          <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search by title or author..." oninput="this.form.submit()">
        </div>
        <select name="cat" onchange="this.form.submit()">
          <option value="">All categories</option>
          <?php foreach(['Fiction','Science','History','Technology','Literature','Philosophy'] as $c): ?>
          <option <?= $cat===$c?'selected':'' ?>><?= $c ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">Search</button>
      </form>
    </div>

    <?php if ($results): ?>
    <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Title</th><th>Author</th><th>Category</th><th>Year</th></tr></thead>
      <tbody>
      <?php $n=1; while ($b=$results->fetch_assoc()): $cc=strtolower(str_replace('Technology','tech',$b['category'])); ?>
      <tr>
        <td class="row-num"><?= $n++ ?></td>
        <td class="row-title"><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['author']) ?></td>
        <td><span class="badge <?= $cc ?>"><?= $b['category'] ?></span></td>
        <td><?= $b['year_published'] ?? '—' ?></td>
      </tr>
      <?php endwhile; ?>
      <?php if ($n===1): ?><tr><td colspan="5" class="empty-row">No books found matching your search.</td></tr><?php endif; ?>
      </tbody>
    </table>
    </div>
    <?php elseif ($q || $cat): ?>
    <?php endif; ?>
    <?php if (!$q && !$cat): ?>
    <div class="search-empty">
      <div class="search-empty-icon">🔍</div>
      <p>Type a book title or author name to begin searching...</p>
    </div>
    <?php endif; ?>

    <?php endif; ?>
  </main>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
