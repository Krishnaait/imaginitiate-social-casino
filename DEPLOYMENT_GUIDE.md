# IMAGINITIATE Social Casino - Deployment Guide

## 🚀 Quick Deployment to Railway

This guide will help you deploy the IMAGINITIATE social casino website to Railway in just a few minutes.

### Prerequisites

- GitHub account (https://github.com)
- Railway account (https://railway.app)
- This project code

---

## Step 1: Prepare Your GitHub Repository

### Option A: Create a New Repository

1. **Go to GitHub** and create a new repository
   - Name: `imaginitiate-social-casino`
   - Description: "Free Social Casino Entertainment Platform"
   - Make it Public or Private (your choice)
   - Don't initialize with README (we already have one)

2. **Clone the repository locally:**
   ```bash
   git clone https://github.com/YOUR-USERNAME/imaginitiate-social-casino.git
   cd imaginitiate-social-casino
   ```

3. **Copy all project files** into this directory

4. **Commit and push:**
   ```bash
   git add .
   git commit -m "Initial commit: IMAGINITIATE social casino website"
   git push origin main
   ```

### Option B: Use Existing Repository

If you already have a repository, simply push the project files:

```bash
git add .
git commit -m "Add IMAGINITIATE social casino website"
git push origin main
```

---

## Step 2: Deploy to Railway

### Method 1: Using Railway Dashboard (Recommended)

1. **Go to Railway** (https://railway.app)
2. **Sign in** with your GitHub account
3. **Click "New Project"**
4. **Select "Deploy from GitHub repo"**
5. **Choose your repository** (`imaginitiate-social-casino`)
6. **Railway will automatically:**
   - Detect PHP
   - Install dependencies
   - Build and deploy your site
7. **Get your URL** from the Railway dashboard

### Method 2: Using Railway CLI

1. **Install Railway CLI:**
   ```bash
   npm install -g @railway/cli
   ```

2. **Login to Railway:**
   ```bash
   railway login
   ```

3. **Initialize Railway project:**
   ```bash
   railway init
   ```

4. **Deploy:**
   ```bash
   railway up
   ```

5. **Get your URL:**
   ```bash
   railway open
   ```

---

## Step 3: Configure Your Domain (Optional)

### Using Railway's Default Domain

Your site will be available at: `https://your-project-name.railway.app`

### Using a Custom Domain

1. **In Railway Dashboard:**
   - Go to your project settings
   - Click "Domains"
   - Add your custom domain
   - Follow DNS configuration instructions

2. **Update your DNS provider:**
   - Point your domain to Railway's nameservers
   - Wait for DNS propagation (usually 24-48 hours)

---

## Step 4: Verify Deployment

1. **Visit your Railway URL**
2. **Test the website:**
   - ✓ Homepage loads
   - ✓ Navigation works
   - ✓ Games load
   - ✓ Credits display
   - ✓ All pages accessible

3. **Test a game:**
   - Click "Play Now" on any game
   - Verify game interface loads
   - Test placing a bet
   - Verify credits update

---

## Environment Variables (Optional)

This project doesn't require environment variables for basic operation. However, if you want to add features later:

1. **In Railway Dashboard:**
   - Go to Variables
   - Add new variables as needed
   - Redeploy automatically triggers

---

## Troubleshooting

### Issue: Page shows "404 Not Found"

**Solution:**
- Ensure `.htaccess` file is included in deployment
- Check that all PHP files are present
- Verify file permissions (should be readable)

### Issue: Games not loading

**Solution:**
- Check browser console for JavaScript errors
- Verify CSS files are loading (check Network tab)
- Clear browser cache and reload

### Issue: Credits not saving

**Solution:**
- Check browser's localStorage is enabled
- Verify JavaScript is enabled
- Try a different browser
- Check browser console for errors

### Issue: Slow performance

**Solution:**
- Railway free tier has limited resources
- Consider upgrading to Railway's paid plan
- Optimize images if needed
- Use browser caching

---

## Monitoring & Maintenance

### View Logs

1. **In Railway Dashboard:**
   - Select your project
   - Click "Logs"
   - View real-time logs

### Check Status

- Railway Status: https://status.railway.app
- Your project health in Railway dashboard

### Update Code

1. **Make changes locally**
2. **Commit and push:**
   ```bash
   git add .
   git commit -m "Your message"
   git push origin main
   ```
3. **Railway automatically redeploys**

---

## Performance Optimization

### Enable Caching

The `.htaccess` file already includes caching headers. No additional setup needed.

### Optimize Images

Images are already optimized. For future improvements:
- Use WebP format
- Compress images before uploading
- Use lazy loading for images

### Database (If Needed)

This project uses localStorage (no database). If you add a database later:
1. Add PostgreSQL service in Railway
2. Update PHP code to connect
3. Run migrations

---

## Security Considerations

✓ **Already Implemented:**
- No sensitive data stored
- No database with user info
- No authentication needed
- HTTPS enabled by default on Railway
- Security headers configured

✓ **Best Practices:**
- Keep dependencies updated
- Monitor for security issues
- Use Railway's built-in security features
- Regular backups (Railway handles this)

---

## Scaling & Upgrades

### Free Tier Limits

- 5GB/month bandwidth
- Shared resources
- Suitable for small to medium traffic

### When to Upgrade

- Exceeding bandwidth limits
- Need faster performance
- More concurrent users
- Custom domain with SSL

### Upgrade Process

1. **In Railway Dashboard:**
   - Go to Account Settings
   - Select your plan
   - Upgrade to paid tier
2. **No downtime during upgrade**
3. **Automatic scaling available**

---

## Support & Resources

### Railway Documentation
- https://docs.railway.app

### PHP on Railway
- https://docs.railway.app/guides/php

### IMAGINITIATE Support
- Email: support@imaginitiate.com
- GitHub Issues: Report bugs

---

## Deployment Checklist

Before deploying, verify:

- [ ] GitHub repository created
- [ ] All files committed and pushed
- [ ] Railway account created
- [ ] Project connected to Railway
- [ ] Deployment successful
- [ ] Website loads on Railway URL
- [ ] All games working
- [ ] Credits system functional
- [ ] All pages accessible
- [ ] Mobile responsive
- [ ] No console errors

---

## Next Steps

After deployment:

1. **Test thoroughly** - Play all games, check all pages
2. **Share your URL** - Tell friends and family
3. **Monitor performance** - Check Railway logs regularly
4. **Gather feedback** - Improve based on user feedback
5. **Plan updates** - Add new games or features

---

## Quick Links

- **Railway**: https://railway.app
- **GitHub**: https://github.com
- **IMAGINITIATE**: https://imaginitiate.com
- **Documentation**: See README.md

---

**Happy deploying! 🎉**

For questions or issues, contact support@imaginitiate.com
