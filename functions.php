<?php
$outputText = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filename = $_POST['filename'] ?? '';
    $content  = $_POST['content'] ?? '';
    $action   = $_POST['action'] ?? '';

    if ($filename == '') {
        $outputText = 'Filename cannot be empty.';
    } else if ($action == 'create') {
        $file = fopen($filename, 'w');
        fwrite($file, $content);
        fclose($file);
        $outputText = "File '$filename' created/written.";
    } else if ($action == 'append') {
        if (!file_exists($filename)) {
            $outputText = "File does not exist.";
        } else {
            $file = fopen($filename, 'a');
            fwrite($file, "\n" . $content);
            fclose($file);
            $outputText = "Text appended to '$filename'.";
        }
    } else if ($action == 'view') {
        if (!file_exists($filename)) {
            $outputText = "File does not exist.";
        } else {
            $outputText = '<pre>' . htmlspecialchars(file_get_contents($filename)) . '</pre>';
        }
    } else if ($action == 'delete') {
        if (!file_exists($filename)) {
            $outputText = "File does not exist.";
        } else {
            unlink($filename);
            $outputText = "File '$filename' deleted.";
        }
    } else {
        $outputText = "Invalid action.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>File Manager</title>
</head>
<body>

<h2>File Manager</h2>

<form method="POST" action="">
    <label>File Name:</label><br>
    <input type="text" name="filename"><br><br>

    <label>Content:</label><br>
    <textarea name="content" rows="5" cols="40"></textarea><br><br>

    <button name="action" value="create">Create</button>
    <button name="action" value="append">Append</button>
    <button name="action" value="view">View</button>
    <button name="action" value="delete">Delete</button>
</form>

<hr>
<h3>Output:</h3>
<div id="output">
<?php
if ($outputText != '') {
    echo $outputText;
}
?>
</div>

</body>
</html>
