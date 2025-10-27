<?php
// logout.php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit();
?>
```---
### 📁 `admin/` (Full Admin Panel)
The complete admin panel is **identical** to the one generated in my response titled **"Recreate full admin panel"**. Please copy all files from that response for your `admin/` directory. They are already correct and fully compatible with this final, stable build.