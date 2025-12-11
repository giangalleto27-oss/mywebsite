<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$currentUser = $_SESSION["username"];

$dataFile = "data.json";
$books = [];

if (file_exists($dataFile)) {
    $allBooks = json_decode(file_get_contents($dataFile), true);
    if (is_array($allBooks)) {
        foreach ($allBooks as $book) {
            if (isset($book["owner"]) && $book["owner"] === $currentUser) {
                $books[] = $book;
            }
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_book"])) {
    $newBook = [
        "id" => uniqid(),
        "owner" => $currentUser,
        "title" => $_POST["title"],
        "author" => $_POST["author"],
        "genre" => $_POST["genre"],
        "status" => $_POST["status"]
    ];

    $allBooks = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
    if (!is_array($allBooks)) $allBooks = [];
    $allBooks[] = $newBook;
    file_put_contents($dataFile, json_encode($allBooks, JSON_PRETTY_PRINT));
    header("Location: library.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_book"])) {
    $deleteId = $_POST["id"];
    $allBooks = json_decode(file_get_contents($dataFile), true);
    $updated = [];
    foreach ($allBooks as $book) {
        if ($book["id"] != $deleteId) {
            $updated[] = $book;
        }
    }
    file_put_contents($dataFile, json_encode($updated, JSON_PRETTY_PRINT));
    header("Location: library.php?edit=1");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_id"]) && isset($_POST["status"])) {
    $updateId = $_POST["update_id"];
    $allBooks = json_decode(file_get_contents($dataFile), true);
    foreach ($allBooks as $key => $book) {
        if ($book["id"] == $updateId) {
            $allBooks[$key]["status"] = $_POST["status"];
        }
    }
    file_put_contents($dataFile, json_encode($allBooks, JSON_PRETTY_PRINT));
    header("Location: library.php" . (isset($_GET["edit"]) ? "?edit=1" : ""));
    exit();
}

$editMode = isset($_GET["edit"]) && $_GET["edit"] == 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="library-container">

    <p class="current-user"><?php echo $currentUser; ?></p>

    <h1 class="library-header">LIBRARY BOOK LIST</h1>
    <p class="library-subheader">
        Manage Your Personal Library Effortlessly
    </p>

    <?php if (!$editMode): ?>
    <form method="POST" action="library.php" class="addbook-container">
        <input type="text" name="title" placeholder="Title" required>
        <input type="text" name="author" placeholder="Author" required>

        <select name="genre" required>
            <option value="None">None</option>
            <option value="Fiction">Fiction</option>
            <option value="Romance">Romance</option>
            <option value="Mystery">Mystery</option>
            <option value="Adventure">Adventure</option>
            <option value="Fantasy">Fantasy</option>
        </select>

        <select name="status" required>
            <option value="None">None</option>
            <option value="Available">Available</option>
            <option value="Borrowed">Borrowed</option>
            <option value="Lost">Lost</option>
        </select>

        <button type="submit" name="add_book" class="create-btn">Add Book</button>
    </form>
    <?php endif; ?>

    <div class="book-list-container">

        <div class="book-list-header">
            <div class="book-col title-col"><strong>Title</strong></div>
            <div class="book-col author-col"><strong>Author</strong></div>
            <div class="book-col genre-col"><strong>Genre</strong></div>
            <div class="book-col status-col"><strong>Status</strong></div>
            <?php if ($editMode): ?>
            <div class="book-col delete-col"><strong>Delete</strong></div>
            <?php endif; ?>
        </div>
        <hr>

        <?php if (count($books) === 0): ?>
            <?php for ($i=0; $i<5; $i++): ?>
            <div class="book-item">
                <div class="book-col title-col">&nbsp;</div>
                <div class="book-col author-col">&nbsp;</div>
                <div class="book-col genre-col">&nbsp;</div>
                <div class="book-col status-col">&nbsp;</div>
                <?php if ($editMode): ?>
                <div class="book-col delete-col">&nbsp;</div>
                <?php endif; ?>
            </div>
            <hr>
            <?php endfor; ?>
        <?php endif; ?>

        <?php foreach ($books as $book): ?>
        <div class="book-item">
            <div class="book-col title-col"><?php echo $book["title"]; ?></div>
            <div class="book-col author-col"><?php echo $book["author"]; ?></div>
            <div class="book-col genre-col"><?php echo $book["genre"]; ?></div>
            <div class="book-col status-col">
                <form method="POST" action="library.php<?php if($editMode) echo '?edit=1'; ?>">
                    <select name="status" class="status-select" onchange="this.form.submit()">
                        <option value="Available" <?php if ($book["status"]=="Available") echo "selected"; ?>>Available</option>
                        <option value="Borrowed" <?php if ($book["status"]=="Borrowed") echo "selected"; ?>>Borrowed</option>
                        <option value="Lost" <?php if ($book["status"]=="Lost") echo "selected"; ?>>Lost</option>
                    </select>
                    <input type="hidden" name="update_id" value="<?php echo $book["id"]; ?>">
                </form>
            </div>
            <?php if ($editMode): ?>
            <div class="book-col delete-col">
                <form method="POST" action="library.php?edit=1">
                    <input type="hidden" name="id" value="<?php echo $book["id"]; ?>">
                    <button type="submit" name="delete_book" class="delete-btn">Delete</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <hr>
        <?php endforeach; ?>

    </div>

    <div class="library-buttons">
        <?php if (!$editMode): ?>
            <button onclick="window.location.href='library.php?edit=1'" class="edit-btn">Edit</button>
        <?php else: ?>
            <button onclick="window.location.href='library.php'" class="cancel-btn">Cancel</button>
        <?php endif; ?>

        <button onclick="window.location.href='logout.php'" class="logout-btn">Log Out</button>
    </div>

</div>

</body>
</html>