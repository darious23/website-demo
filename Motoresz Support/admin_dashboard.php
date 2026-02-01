<?php
session_start();
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }

$stats = $conn->query("SELECT COUNT(*) as total, SUM(quantity) as total_qty FROM parts")->fetch_assoc();
$parts = $conn->query("SELECT p.*, b.model_name FROM parts p LEFT JOIN compatibility c ON p.id = c.part_id LEFT JOIN bikes b ON c.bike_id = b.id");
?>
<!DOCTYPE html>
<html lang="en">
<head><script src="https://cdn.tailwindcss.com"></script><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head>
<body class="bg-zinc-950 text-white p-12">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-5xl font-black italic text-orange-500 tracking-tighter">MASTER <span class="text-white">ACCESS</span></h1>
                <p class="text-zinc-500 mt-2 uppercase tracking-widest text-xs font-bold">Administrator Command Console</p>
            </div>
            <div class="flex gap-4">
                <div class="bg-zinc-900 p-4 px-8 rounded-3xl border border-zinc-800">
                    <p class="text-zinc-500 text-[10px] font-black uppercase">Total Units</p>
                    <p class="text-2xl font-black"><?php echo $stats['total_qty'] ?? 0; ?></p>
                </div>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 p-6 rounded-3xl transition flex items-center"><i class="fas fa-power-off"></i></a>
            </div>
        </div>

        <div class="bg-zinc-900 rounded-[40px] border border-zinc-800 overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead class="bg-zinc-800/50">
                    <tr class="text-zinc-500 text-[10px] font-black uppercase tracking-[0.2em]">
                        <th class="p-8">Part Description</th><th class="p-8">SKU</th><th class="p-8">Stock Level</th><th class="p-8 text-center">Master Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    <?php while($row = $parts->fetch_assoc()): ?>
                    <tr class="hover:bg-orange-500/5 transition">
                        <td class="p-8 font-black text-xl italic"><?php echo $row['part_name']; ?></td>
                        <td class="p-8 text-orange-500 font-mono tracking-tighter"><?php echo $row['part_number']; ?></td>
                        <td class="p-8"><?php echo $row['quantity']; ?> <span class="text-zinc-600 text-xs ml-2">UNITS</span></td>
                        <td class="p-8 text-center">
                            <a href="admin_dashboard.php?delete=<?php echo $row['id']; ?>" class="text-red-500 hover:text-white p-4 rounded-2xl hover:bg-red-500 transition border border-red-500/20"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>