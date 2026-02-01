<?php
session_start();
include 'db.php';

// Security: Check if logged in
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: index.php"); 
    exit(); 
}

// Fetch Parts and Symptoms
$query = "SELECT p.*, b.model_name 
          FROM parts p 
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
    <title>MotoSearch | Diagnostic Guide</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <div class="logo">MOTO<span>GUIDE</span></div>
        <div style="display: flex; align-items: center; gap: 20px;">
            <button onclick="toggleAddForm()" class="badge" style="cursor:pointer; border: 1px solid #f97316;">+ Add Knowledge</button>
            <a href="logout.php" class="btn-logout" style="font-size: 12px; border: 1px solid #ef4444; padding: 5px 10px; border-radius: 8px;">logout</a>
        </div>
    </nav>

    <div class="hero">
        <h2>WHAT'S THE <span style="color:#f97316">ISSUE?</span></h2>
        <p>Enter symptoms to find the required replacement part</p>
        
        <div class="search-container">
            <input type="text" id="diagSearch" onkeyup="diagnosticSearch()" 
                placeholder="Search symptoms: e.g. 'dragging', 'overheating', 'wobble'..." 
                class="search-input">
        </div>
    </div>

    <div id="addPartForm" class="hidden" style="max-width: 800px; margin: 0 auto 40px;">
        <div class="diag-card" style="border: 1px solid #f97316;">
            <h3 class="part-title" style="margin-top:0;">Add <span style="color:#f97316">Knowledge</span></h3>
            <form action="add_part.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <input type="text" name="part_name" placeholder="Part Name" class="input-field" required>
                    <select name="bike_id" class="input-field" style="background: #18181b;">
                        <option value="1">Honda Click</option>
                        <option value="2">Honda Beat</option>
                        <option value="3">Honda TMX</option>
                        <option value="4">Yamaha NMAX</option>
                        <option value="5">Yamaha Aerox</option>
                    </select>
                    <textarea name="symptoms" placeholder="Describe the symptoms this part solves..." class="input-field" style="grid-column: span 2; height: 100px;" required></textarea>
                    <button type="submit" class="btn-ignition" style="grid-column: span 2;">Save Diagnostic Info</button>
                </div>
            </form>
        </div>
    </div>

    <div class="results-grid" id="resultsArea">
        <?php while($row = $parts_list->fetch_assoc()): ?>
        <div class="diag-card diag-item">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <span class="badge"><?php echo $row['model_name'] ?? 'Universal'; ?></span>
                <span style="color: #27272a;">⚙</span>
            </div>
            
            <h3 class="part-title"><?php echo $row['part_name']; ?></h3>
            
            <div class="symptom-box">
                <p class="symptom-label">Potential Causes / Symptoms:</p>
                <p class="symptom-text">
                    <?php echo !empty($row['symptoms']) ? $row['symptoms'] : 'Contact head mechanic for diagnostic data.'; ?>
                </p>
            </div>

            <div style="margin-top: 20px; font-size: 10px; font-weight: 800; color: #52525b; letter-spacing: 1px;">
                <span style="color: #22c55e;">✔</span> SOLUTION VERIFIED
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div id="noResults" class="hidden" style="text-align: center; padding: 100px 20px;">
        <h4 style="font-size: 24px; color: #3f3f46;">SYMPTOM NOT IN DATABASE</h4>
        <p style="color: #71717a; margin-top: 10px;">Try a different keyword or consult the shop manual.</p>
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

    function toggleAddForm() {
        const form = document.getElementById('addPartForm');
        form.classList.toggle('hidden');
    }
    </script>
</body>
</html>