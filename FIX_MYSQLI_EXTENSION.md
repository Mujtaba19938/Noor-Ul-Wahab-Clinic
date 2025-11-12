# 🔧 Fix: Enable mysqli Extension in XAMPP

## ❌ Problem
**Error:** `Fatal error: Uncaught Error: Class "mysqli" not found`

This means the PHP `mysqli` extension is not enabled in your XAMPP installation.

---

## ✅ Solution: Enable mysqli Extension

### Step 1: Locate php.ini File

1. **Open XAMPP Control Panel**
2. **Click "Config" button next to Apache**
3. **Select "PHP (php.ini)"**
   - This will open the php.ini file in Notepad
   - **OR** manually navigate to: `C:\xampp\php\php.ini`

### Step 2: Enable mysqli Extension

1. **Press `Ctrl + F` to open Find dialog**
2. **Search for:** `extension=mysqli`
3. **You should find a line like this:**
   ```ini
   ;extension=mysqli
   ```
   (Note the semicolon `;` at the beginning - this means it's commented out/disabled)

4. **Remove the semicolon** to uncomment it:
   ```ini
   extension=mysqli
   ```

5. **Also check for this line and uncomment it if needed:**
   ```ini
   ;extension_dir = "ext"
   ```
   Should become:
   ```ini
   extension_dir = "ext"
   ```

6. **Save the file** (Ctrl + S)

### Step 3: Restart Apache

1. **Go back to XAMPP Control Panel**
2. **Stop Apache** (click "Stop" button)
3. **Wait 2-3 seconds**
4. **Start Apache** (click "Start" button)
5. **Verify Apache is running** (should show green "Running" status)

### Step 4: Verify Extension is Enabled

1. **Open this URL in your browser:**
   ```
   http://localhost:8000/NoorClinic/backend/check_php_extensions.php
   ```
   Or:
   ```
   http://localhost:8000/Noor%20ul%20Wahab/backend/check_php_extensions.php
   ```

2. **You should see:**
   - ✅ mysqli extension is ENABLED
   - ✅ Database connection successful

---

## 🧪 Alternative: Quick Test

If the check page doesn't work, create a simple test file:

**File:** `test_mysqli.php` (in your project root)

```php
<?php
if (extension_loaded('mysqli')) {
    echo "✅ mysqli is enabled!";
    $conn = @new mysqli('localhost', 'root', '', 'clinic_db');
    if ($conn->connect_error) {
        echo "<br>❌ Connection error: " . $conn->connect_error;
    } else {
        echo "<br>✅ Database connection works!";
        $conn->close();
    }
} else {
    echo "❌ mysqli is NOT enabled!";
    echo "<br><br>Please enable it in php.ini:";
    echo "<br>1. Open C:\\xampp\\php\\php.ini";
    echo "<br>2. Find: ;extension=mysqli";
    echo "<br>3. Change to: extension=mysqli";
    echo "<br>4. Restart Apache";
}
?>
```

Visit: `http://localhost:8000/NoorClinic/test_mysqli.php`

---

## 📝 Common Issues

### Issue 1: Can't find php.ini
**Solution:**
- Check XAMPP Control Panel → Apache → Config → PHP (php.ini)
- Or manually open: `C:\xampp\php\php.ini`
- If using PHP CLI, you might need to edit: `C:\xampp\php\php.ini`

### Issue 2: Extension still not working after enabling
**Solutions:**
1. **Verify extension file exists:**
   - Check: `C:\xampp\php\ext\php_mysqli.dll` exists
   - If not, you may need to reinstall XAMPP

2. **Check for multiple php.ini files:**
   - XAMPP might have different php.ini for Apache vs CLI
   - Make sure you edit the one used by Apache

3. **Verify extension_dir:**
   ```ini
   extension_dir = "ext"
   ```
   Should point to: `C:\xampp\php\ext`

### Issue 3: Apache won't start after changes
**Solution:**
- Check Apache error logs: `C:\xampp\apache\logs\error.log`
- Revert changes if you see syntax errors
- Make sure you didn't accidentally delete important lines

---

## 🎯 After Fixing

Once mysqli is enabled:

1. **Test the extension:**
   ```
   http://localhost:8000/NoorClinic/backend/check_php_extensions.php
   ```

2. **Test the booking form:**
   - Submit the appointment form
   - Check console - should see success message
   - Check database - appointment should be inserted

3. **Verify in database:**
   - Open phpMyAdmin
   - Check `clinic_db` → `appointments` table
   - New appointment should appear

---

## 📞 Still Having Issues?

If mysqli extension still doesn't work:

1. **Check PHP version:**
   - Older XAMPP versions might need different extension names
   - PHP 8.0+ uses `mysqli` (should work as-is)

2. **Check XAMPP version:**
   - Update to latest XAMPP if using very old version
   - Some old versions have mysqli issues

3. **Alternative: Use PDO:**
   - If mysqli still doesn't work, we can modify the code to use PDO instead
   - PDO is another PHP database extension

---

## ✅ Success Checklist

- [ ] Found and opened php.ini file
- [ ] Uncommented `extension=mysqli`
- [ ] Uncommented `extension_dir = "ext"`
- [ ] Saved php.ini file
- [ ] Restarted Apache in XAMPP
- [ ] Verified mysqli is enabled (check_php_extensions.php)
- [ ] Tested booking form submission
- [ ] Verified appointment appears in database

---

**Once mysqli is enabled, your appointment booking form should work perfectly!** 🎉

