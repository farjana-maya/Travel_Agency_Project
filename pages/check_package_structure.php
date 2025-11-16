<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=travel_agency","root","");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check packages table structure
    $stmt = $conn->prepare("DESCRIBE packages");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>Packages Table Structure:</h3>";
    foreach ($columns as $column) {
        echo $column['Field'] . " - " . $column['Type'] . " - " . $column['Null'] . "<br>";
    }

    // Check if there are any packages
    $stmt = $conn->prepare("SELECT * FROM packages LIMIT 1");
    $stmt->execute();
    $package = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($package) {
        echo "<h3>Sample Package Data:</h3>";
        foreach ($package as $key => $value) {
            echo "$key: " . ($value ?? 'NULL') . "<br>";
        }
    } else {
        echo "<h3>No packages found</h3>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>