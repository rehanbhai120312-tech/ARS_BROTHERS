<?php
// common/bottom.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
        </main>
    </div>
    <!-- UPDATED NAV: Enhanced frosted glass, new colors, and hover effects -->
    <nav class="fixed bottom-0 left-0 right-0 max-w-lg mx-auto bg-brand-surface/70 backdrop-blur-lg border-t border-gray-700/50">
        <div class="flex justify-around h-16">
            <a href="index.php" class="flex flex-col items-center justify-center w-full transition-colors <?php echo ($current_page == 'index.php') ? 'text-brand-primary' : 'text-gray-400 hover:text-white'; ?>">
                <i class="fa-solid fa-house-chimney text-xl"></i><span class="text-xs mt-1">Home</span>
            </a>
            <a href="my_tournaments.php" class="flex flex-col items-center justify-center w-full transition-colors <?php echo ($current_page == 'my_tournaments.php') ? 'text-brand-primary' : 'text-gray-400 hover:text-white'; ?>">
                <i class="fa-solid fa-trophy text-xl"></i><span class="text-xs mt-1">My Matches</span>
            </a>
            <a href="wallet.php" class="flex flex-col items-center justify-center w-full transition-colors <?php echo ($current_page == 'wallet.php') ? 'text-brand-primary' : 'text-gray-400 hover:text-white'; ?>">
                <i class="fa-solid fa-wallet text-xl"></i><span class="text-xs mt-1">Wallet</span>
            </a>
            <a href="profile.php" class="flex flex-col items-center justify-center w-full transition-colors <?php echo ($current_page == 'profile.php') ? 'text-brand-primary' : 'text-gray-400 hover:text-white'; ?>">
                <i class="fa-solid fa-user-circle text-xl"></i><span class="text-xs mt-1">Profile</span>
            </a>
        </div>
    </nav>
    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('keydown', e => { if (e.ctrlKey && ['+','-','0'].includes(e.key)) e.preventDefault(); }, { passive: false });
        document.addEventListener('wheel', e => { if (e.ctrlKey) e.preventDefault(); }, { passive: false });
    </script>
</body>
</html>
<!-- ... (your existing nav bar code) ... -->

    <script>
        // Your existing scripts to disable zoom and right-click
        document.addEventListener('contextmenu', e => e.preventDefault());
        // ... etc ...

        // =============================================
        // START: ADD THIS SCRIPT TO ACTIVATE THE APP    
        // =============================================
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then(registration => {
                    console.log('ServiceWorker registered!');
                }).catch(err => {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
        // =============================================
        // END: ADD THIS SCRIPT                          
        // =============================================
    </script>
</body>
</html>