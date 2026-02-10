# 🔧 Troubleshooting Guide - Our Love Journey AshTha

## Common Issues and Solutions

---

## 🚫 Website Won't Load

### Problem: Blank white page
**Possible Causes**:
- Apache not running
- Files in wrong location
- PHP errors

**Solutions**:
1. Open XAMPP Control Panel
2. Check if Apache is running (green highlight)
3. If not, click "Start" next to Apache
4. Verify files are in: `C:\xampp\htdocs\our-love-journey-ashtha\`
5. Check browser console for errors (F12 key)

---

### Problem: "404 Not Found" error
**Possible Causes**:
- Wrong URL
- Files not in htdocs folder

**Solutions**:
1. Verify URL: `http://localhost/our-love-journey-ashtha/`
2. Check folder name matches URL
3. Ensure files are in correct location
4. Try: `http://127.0.0.1/our-love-journey-ashtha/`

---

## 💾 Database Issues

### Problem: "Database connection failed"
**Possible Causes**:
- MySQL not running
- Wrong database credentials
- Database not created

**Solutions**:
1. Open XAMPP Control Panel
2. Start MySQL if not running
3. Open `db/config.php`
4. Verify these settings:
   ```php
   $host = 'localhost';
   $dbname = 'ashtha_love';
   $username = 'root';
   $password = '';
   ```
5. Go to phpMyAdmin: `http://localhost/phpmyadmin`
6. Check if `ashtha_love` database exists
7. If not, create it and import `db/ashtha_love.sql`

---

### Problem: "Table doesn't exist" error
**Possible Causes**:
- SQL file not imported
- Import failed

**Solutions**:
1. Go to phpMyAdmin
2. Select `ashtha_love` database
3. Click "Import" tab
4. Choose `db/ashtha_love.sql`
5. Click "Go"
6. Verify 6 tables created:
   - admin
   - love_story
   - gallery
   - love_reasons
   - love_letters
   - site_settings

---

## 🔐 Admin Login Issues

### Problem: Can't login to admin panel
**Possible Causes**:
- Wrong credentials
- Database not imported
- Session issues

**Solutions**:
1. Try default credentials:
   - Username: `admin`
   - Password: `ashtha2026`
2. Clear browser cookies/cache
3. Try incognito/private mode
4. Check if admin table exists in database
5. Verify password hash in database

---

### Problem: "Access denied" after login
**Possible Causes**:
- Session not starting
- PHP session issues

**Solutions**:
1. Check if `session_start()` is at top of PHP files
2. Verify PHP session folder has write permissions
3. Clear browser cookies
4. Restart Apache in XAMPP

---

## 🖼️ Image Issues

### Problem: Images not showing
**Possible Causes**:
- Wrong file path
- Images not uploaded
- File permissions

**Solutions**:
1. Check images are in: `assets/images/`
2. Verify image filenames match HTML
3. Check file extensions (.jpg, .png)
4. Try absolute path in browser: `http://localhost/our-love-journey-ashtha/assets/images/yourimage.jpg`
5. Check browser console for 404 errors
6. Ensure filenames have no spaces

---

### Problem: Can't upload images via admin
**Possible Causes**:
- Upload folder not writable
- File size too large
- PHP upload settings

**Solutions**:
1. Check `assets/images/` folder exists
2. Right-click folder → Properties → Uncheck "Read-only"
3. Edit `php.ini` in XAMPP:
   ```
   upload_max_filesize = 10M
   post_max_size = 10M
   ```
4. Restart Apache
5. Compress images before upload (use tinypng.com)

---

## 🎵 Music Issues

### Problem: Background music not playing
**Possible Causes**:
- Browser autoplay policy
- File not found
- Wrong file format

**Solutions**:
1. Music requires user interaction (click button)
2. Check file exists: `assets/music/romantic.mp3`
3. Use MP3 format only
4. File size under 10MB
5. Test in different browser
6. Check browser console for errors
7. Ensure file path is correct in HTML

---

### Problem: Music plays but stops
**Possible Causes**:
- File corrupted
- Browser issue

**Solutions**:
1. Re-download music file
2. Convert to MP3 using online converter
3. Test file in media player first
4. Try different browser

---

## 🎨 Animation Issues

### Problem: Animations not working
**Possible Causes**:
- JavaScript not loading
- AOS library not loaded
- Browser compatibility

**Solutions**:
1. Check browser console for errors (F12)
2. Verify `assets/js/love.js` exists
3. Check AOS library link in HTML:
   ```html
   <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
   <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
   ```
4. Test in different browser
5. Clear browser cache (Ctrl+Shift+Delete)

---

### Problem: Hearts not floating
**Possible Causes**:
- JavaScript error
- Function not called

**Solutions**:
1. Open browser console (F12)
2. Look for JavaScript errors
3. Verify `createFloatingHearts()` function exists in `love.js`
4. Check if `heartsContainer` div exists in HTML
5. Refresh page (Ctrl+F5)

---

## 📱 Mobile Issues

### Problem: Site looks broken on mobile
**Possible Causes**:
- CSS not loading
- Viewport not set

**Solutions**:
1. Check this line in HTML `<head>`:
   ```html
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   ```
2. Verify `style.css` is loading
3. Test in mobile browser (not just resized desktop)
4. Check media queries in CSS

---

### Problem: Can't click buttons on mobile
**Possible Causes**:
- Elements too small
- Touch events not working

**Solutions**:
1. Increase button size in CSS
2. Add more padding to clickable elements
3. Test on actual device, not emulator
4. Check for overlapping elements

---

## 🌐 Hosting Issues

### Problem: Site works locally but not online
**Possible Causes**:
- Database credentials not updated
- Files not uploaded completely
- Hosting restrictions

**Solutions**:
1. Update `db/config.php` with hosting database info
2. Re-upload all files via FTP
3. Check file permissions (755 for folders, 644 for files)
4. Verify database imported on hosting
5. Check hosting error logs
6. Contact hosting support

---

### Problem: Admin panel not accessible online
**Possible Causes**:
- Folder not uploaded
- .htaccess blocking access

**Solutions**:
1. Verify `admin` folder uploaded
2. Check .htaccess file
3. Try direct URL: `yoursite.com/admin/login.php`
4. Check folder permissions
5. Disable .htaccess temporarily to test

---

## ⏰ Anniversary Countdown Issues

### Problem: Countdown not working
**Possible Causes**:
- JavaScript error
- Wrong date format
- Timezone issues

**Solutions**:
1. Check date in `anniversary.html`:
   ```javascript
   const anniversaryDate = new Date('2026-02-23T00:00:00').getTime();
   ```
2. Verify date format: YYYY-MM-DD
3. Check browser console for errors
4. Test with past date to see celebration mode

---

### Problem: Celebration not showing on Feb 23
**Possible Causes**:
- Date comparison issue
- JavaScript not running

**Solutions**:
1. Check system date/time is correct
2. Verify JavaScript date comparison logic
3. Test by changing date to today in code
4. Clear browser cache

---

## 🎯 Performance Issues

### Problem: Site loading slowly
**Possible Causes**:
- Large images
- Too many animations
- Slow hosting

**Solutions**:
1. Compress all images (use tinypng.com)
2. Reduce image file sizes to under 500KB each
3. Optimize music file (under 5MB)
4. Enable caching in .htaccess
5. Consider better hosting

---

### Problem: Animations laggy
**Possible Causes**:
- Too many elements
- Browser performance
- Device limitations

**Solutions**:
1. Reduce number of floating hearts
2. Simplify animations
3. Test on different device
4. Close other browser tabs
5. Update browser

---

## 🔍 Debugging Tips

### How to Check for Errors

1. **Browser Console** (Most Important!):
   - Press F12 key
   - Click "Console" tab
   - Look for red error messages
   - Google the error message

2. **Network Tab**:
   - Press F12 → Network tab
   - Refresh page
   - Look for red/failed requests
   - Check which files aren't loading

3. **PHP Errors**:
   - Check XAMPP error logs
   - Location: `C:\xampp\apache\logs\error.log`
   - Look for recent errors

4. **Database Errors**:
   - Check phpMyAdmin
   - Try running queries manually
   - Verify table structure

---

## 🆘 Emergency Fixes

### If Nothing Works:

1. **Start Fresh**:
   - Backup your content
   - Re-download project
   - Follow QUICK_START.txt exactly
   - Re-add your content

2. **Test Step by Step**:
   - Test just index.html first
   - Add one page at a time
   - Identify which part breaks

3. **Simplify**:
   - Remove animations temporarily
   - Test with placeholder images
   - Add features back one by one

---

## 📞 Getting Help

### Before Asking for Help:

1. ✅ Check this troubleshooting guide
2. ✅ Check browser console for errors
3. ✅ Verify XAMPP is running
4. ✅ Confirm database is imported
5. ✅ Try in different browser
6. ✅ Clear cache and cookies

### Information to Provide:

- What you were trying to do
- What happened instead
- Error messages (exact text)
- Browser and version
- Screenshots of errors
- What you've already tried

---

## 🔧 Preventive Maintenance

### To Avoid Issues:

1. **Regular Backups**:
   - Export database weekly
   - Keep copy of all files
   - Save uploaded photos separately

2. **Test Regularly**:
   - Check site weekly
   - Test all features
   - Verify admin panel works

3. **Keep Updated**:
   - Update XAMPP if needed
   - Keep browser updated
   - Check hosting status

4. **Monitor**:
   - Check error logs
   - Watch for slow loading
   - Test on different devices

---

## ✅ Pre-Launch Checklist

Before sharing with her, verify:

- [ ] All pages load without errors
- [ ] All images display correctly
- [ ] Background music plays
- [ ] All animations work smoothly
- [ ] Admin panel accessible
- [ ] Database connection stable
- [ ] Mobile responsive
- [ ] Countdown shows correct time
- [ ] No console errors
- [ ] Tested in multiple browsers

---

## 💡 Pro Tips

1. **Test Early**: Don't wait until Feb 22 to test!
2. **Have Backup**: Take screenshots of all pages
3. **Simple First**: Get basic version working, then add features
4. **One Change at a Time**: Test after each change
5. **Save Often**: Backup after each successful change

---

## 🎯 Most Common Mistakes

1. ❌ Not starting Apache/MySQL
2. ❌ Wrong folder location
3. ❌ Not importing database
4. ❌ Wrong database credentials
5. ❌ Forgetting to update config.php for hosting
6. ❌ Not testing on mobile
7. ❌ Waiting until last minute
8. ❌ Not backing up

---

## 📱 Quick Reference

### URLs to Remember:
- Website: `http://localhost/our-love-journey-ashtha/`
- Admin: `http://localhost/our-love-journey-ashtha/admin/login.php`
- phpMyAdmin: `http://localhost/phpmyadmin`

### Default Credentials:
- Admin Username: `admin`
- Admin Password: `ashtha2026`
- Database User: `root`
- Database Password: (empty)

### Important Files:
- Database config: `db/config.php`
- Main styles: `assets/css/style.css`
- JavaScript: `assets/js/love.js`
- Database: `db/ashtha_love.sql`

---

## 🎊 Final Words

Most issues are simple fixes! Don't panic. Take it step by step. Check the console. Google the error. You've got this!

And remember - even if there's a small glitch, she'll still love it because of the effort and love you put into it. 💕

**Good luck! You're going to make her so happy! 🎉**
