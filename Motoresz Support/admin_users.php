<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: index.php"); 
    exit(); 
}

$query = "SELECT p.*, b.model_name FROM parts p 
          LEFT JOIN compatibility c ON p.id = c.part_id 
          LEFT JOIN bikes b ON c.bike_id = b.id 
          ORDER BY p.part_name ASC";
$parts_list = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoSearch | Diagnostic Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <div class="logo">MOTO<span>GUIDE</span></div>
        <div>
            <a href="logout.php" class="btn-logout">LOGOUT</a>
        </div>
    </nav>

    <div class="hero">
        <h2>WHAT'S THE <span style="color:#f97316">ISSUE?</span></h2>
        <p>Diagnostic Search Engine</p>
        
        <div class="search-container">
            <input type="text" id="diagSearch" onkeyup="diagnosticSearch()" 
                placeholder="Enter symptoms (e.g. rattling, stalling, squeak)..." 
                class="search-input">
        </div>
    </div>

    <div class="results-grid" id="resultsArea">
        <?php while($row = $parts_list->fetch_assoc()): ?>
        <div class="diag-card diag-item">
            <span class="badge"><?php echo $row['model_name'] ?? 'Universal'; ?></span>
            <h3 class="part-title"><?php echo $row['part_name']; ?></h3>
            
            <div class="symptom-box">
                <p class="symptom-label">Symptom Profile:</p>
                <p class="symptom-text">
                    <?php echo !empty($row['symptoms']) ? $row['symptoms'] : 'Consult lead mechanic for data.'; ?>
                </p>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div id="noResults" class="hidden" style="text-align:center; padding: 50px; color: #52525b;">
        <h3>NO DIAGNOSTIC MATCH FOUND</h3>
    </div>

    <script>
    function diagnosticSearch() {
        let input = document.getElementById("diagSearch").value.toUpperCase();
        let cards = document.getElementsByClassName("diag-item");
        let resultsFound = false;

        for (let i = 0; i < cards.length; i++) {
            let symptomArea = cards[i].querySelector(".symptom-text").innerText.toUpperCase();
            let partNameArea = cards[i].querySelector(".part-title").innerText.toUpperCase();
            
            if (symptomArea.indexOf(input) > -1 || partNameArea.indexOf(input) > -1) {
                cards[i].style.display = "block";
                resultsFound = true;
            } else {
                cards[i].style.display = "none";
            }
        }
        document.getElementById("noResults").style.display = resultsFound ? "none" : "block";
    }
    </script>
</body>
</html>