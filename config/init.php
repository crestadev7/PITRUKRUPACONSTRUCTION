<?php
require_once 'database.php';

// Insert default sections if none exist
$result = $conn->query("SELECT COUNT(*) as count FROM sections");
$count = $result->fetch_assoc()['count'];

if ($count == 0) {
    $default_sections = [
        ['name' => 'Furniture', 'description' => 'Custom furniture design and installation services', 'slug' => 'furniture'],
        ['name' => 'Plumbing', 'description' => 'Professional plumbing installation and repair services', 'slug' => 'plumbing'],
        ['name' => 'Renovation', 'description' => 'Complete home and office renovation projects', 'slug' => 'renovation'],
        ['name' => 'Electrical Work', 'description' => 'Electrical installation and maintenance services', 'slug' => 'electrical'],
        ['name' => 'Flooring', 'description' => 'Quality flooring installation and finishing', 'slug' => 'flooring']
    ];
    
    $stmt = $conn->prepare("INSERT INTO sections (name, description, slug) VALUES (?, ?, ?)");
    
    foreach ($default_sections as $section) {
        $stmt->bind_param("sss", $section['name'], $section['description'], $section['slug']);
        $stmt->execute();
    }
    
    echo "Default sections created successfully!\n";
}
?>
