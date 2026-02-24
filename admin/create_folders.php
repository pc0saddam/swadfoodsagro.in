<?php
$folders = [
    '../uploads/categories/',
    '../uploads/products/'
];

foreach ($folders as $folder) {
    if (!file_exists($folder)) {
        if (mkdir($folder, 0777, true)) {
            echo "Created: $folder<br>";
        } else {
            echo "Failed to create: $folder<br>";
        }
    } else {
        echo "Already exists: $folder<br>";
    }
}
echo "<br>Folders created successfully!";
?>