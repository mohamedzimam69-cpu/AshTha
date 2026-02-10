# 📸 How to Add Your Photos

## 🖼️ For Gallery Page (Memories)

### Method 1: Via Admin Panel (Recommended)
1. Go to: `http://localhost/AshTha/admin/login.php`
2. Login with:
   - Username: `admin`
   - Password: `ashtha2026`
3. Click "Manage Photos"
4. Upload your photos with captions
5. Visit `http://localhost/AshTha/gallery.php` to see them!

### Method 2: Manual Upload
1. Copy your photos to: `assets/images/`
2. They will be stored in database when uploaded via admin

---

## 📖 For Story Page (Timeline)

### Replace Placeholder Images:

1. **Prepare Your Photos:**
   - Rename them to match the timeline:
     - `first-meeting.jpg`
     - `first-chat.jpg`
     - `first-love.jpg`
     - `special-moments.jpg`
     - `forever.jpg`

2. **Copy to Images Folder:**
   - Place all photos in: `assets/images/`

3. **Update story.html:**
   - Open `story.html`
   - Find each `<img src="assets/images/placeholder.svg">`
   - Change to: `<img src="assets/images/first-meeting.jpg">` (etc.)

### Quick Replace Example:

**Before:**
```html
<img src="assets/images/placeholder.svg" alt="First Meeting">
```

**After:**
```html
<img src="assets/images/first-meeting.jpg" alt="First Meeting">
```

---

## 🎨 Image Recommendations

### Size:
- Width: 800-1200px
- Height: 600-800px
- Format: JPG or PNG
- File size: Under 500KB (compress at tinypng.com)

### Quality:
- High resolution but compressed
- Good lighting
- Clear faces
- Meaningful moments

---

## ✅ Quick Checklist

### Gallery Photos:
- [ ] Login to admin panel
- [ ] Click "Manage Photos"
- [ ] Upload photos one by one
- [ ] Add captions
- [ ] Check gallery.php

### Story Timeline Photos:
- [ ] Prepare 5 photos
- [ ] Rename them appropriately
- [ ] Copy to assets/images/
- [ ] Update story.html image paths
- [ ] Refresh page to see changes

---

## 🔧 Troubleshooting

### Photos Not Showing?
1. Check file names match exactly
2. Ensure photos are in `assets/images/`
3. Clear browser cache (Ctrl + F5)
4. Check file extensions (.jpg, .png)

### Photos Too Large?
- Compress at: https://tinypng.com
- Resize to max 1200px width
- Keep under 500KB per image

---

## 💡 Pro Tips

1. **Use meaningful names** - easier to manage
2. **Compress all images** - faster loading
3. **Backup originals** - keep high-res copies
4. **Test on mobile** - ensure they look good
5. **Add captions** - tell the story

---

**Your photos will make this website truly special! 💕**
