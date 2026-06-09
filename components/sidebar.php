<?php
// Get the current file name to determine which link is active
$currentPage = basename($_SERVER['PHP_SELF']);

// Function to dynamically apply the active or inactive CSS classes
function isActive($pageName, $currentPage) {
    if ($pageName === $currentPage) {
        return 'bg-blue-600/10 text-blue-400 border-l-4 border-blue-500 rounded-r-lg font-semibold';
    }
    return 'text-slate-300 hover:bg-slate-800 hover:text-white rounded-lg';
}
?>

<aside class="w-72 bg-slate-900 text-white flex flex-col hidden md:flex h-full shadow-2xl z-20 relative">
    <div class="absolute inset-0 bg-gradient-to-b from-blue-900/20 to-transparent pointer-events-none"></div>
    
    <div class="p-8 relative z-10">
        <h1 class="text-2xl font-extrabold tracking-tight flex items-center gap-2 mb-2">
            <span class="text-blue-500 text-3xl">⬢</span> Core<span class="text-blue-400">Inventory</span>
        </h1>
        <?php if(isset($name)): ?>
            <p class="text-sm text-slate-400 font-medium">Welcome back, <span class="text-white"><?php echo htmlspecialchars($name); ?></span></p>
        <?php endif; ?>
    </div>

    <nav class="flex-1 px-4 space-y-1 overflow-y-auto relative z-10 custom-scrollbar">
        <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('dashboard.php', $currentPage) ?>">
            📊 Dashboard
        </a>
        <a href="products.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('products.php', $currentPage) ?>">
            📦 Products
        </a>
        <a href="receipts.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('receipts.php', $currentPage) ?>">
            📥 Receipts
        </a>
        <a href="deliveries.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('deliveries.php', $currentPage) ?>">
            🚚 Delivery Orders
        </a>
        <a href="transfers.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('transfers.php', $currentPage) ?>">
            🔄 Internal Transfers
        </a>
        <a href="adjustments.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('adjustments.php', $currentPage) ?>">
            ⚖️ Stock Adjustments
        </a>
        <a href="move_history.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('move_history.php', $currentPage) ?>">
            🕒 Move History
        </a>
        <a href="warehouses.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('warehouses.php', $currentPage) ?>">
            🏢 Warehouses
        </a>
        <a href="activity_logs.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('activity_logs.php', $currentPage) ?>">
            📋 Activity Logs
        </a>
        <a href="settings.php" class="flex items-center gap-3 px-4 py-3 transition-colors <?= isActive('settings.php', $currentPage) ?>">
            ⚙️ Settings
        </a>
    </nav>

    <div class="p-4 relative z-10 mt-auto">
        <a href="logout.php" class="flex items-center justify-center gap-2 w-full py-3 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-xl font-semibold transition-all">
            🚪 Logout
        </a>
    </div>
</aside>

<style>
    /* Add this scrollbar styling specifically for the sidebar so it looks clean */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #475569; }
</style>
