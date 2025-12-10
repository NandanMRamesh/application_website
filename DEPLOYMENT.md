# Cloud Deployment Guide

This guide covers deploying the Online Registration Form application to various cloud platforms.

## Quick Start Recommendations

For beginners: **InfinityFree** or **000WebHost** (easiest, free PHP hosting)
For production: **AWS Lightsail**, **DigitalOcean**, or **Heroku**
For serverless: **AWS Lambda**, **Google Cloud Functions**, **Azure Functions**

---

## 1. InfinityFree (Recommended for Beginners)

### Steps:
1. Visit [infinityfree.net](https://www.infinityfree.net/)
2. Click "Sign Up" and create free account
3. Go to Account Dashboard → File Manager
4. Upload all project files to `/htdocs/public_html/`
5. Access at: `yourusername.infinityfree.app`

### Pros:
- ✅ Completely free
- ✅ PHP and MySQL support
- ✅ No credit card required
- ✅ cPanel access
- ✅ FTP access available

### Cons:
- Limited storage (5GB)
- Bandwidth limits

---

## 2. 000WebHost

### Steps:
1. Sign up at [000webhost.com](https://www.000webhost.com/)
2. Create new website
3. Use File Manager or FTP
4. Upload all files to public_html folder
5. Access your live site immediately

### Pros:
- ✅ Free PHP hosting
- ✅ Instant deployment
- ✅ Good uptime
- ✅ Email accounts included

### Setup Code:
```
Domain: yoursite.000webhostapp.com
FTP Host: ftp.yourdomain.000webhostapp.com
Username: your-username
```

---

## 3. Heroku (Cloud Platform)

### Prerequisites:
- Git installed
- Heroku CLI installed
- GitHub account (optional)

### Steps:

1. **Create Procfile:**
   ```bash
   echo "web: php -S 0.0.0.0:${PORT:-5000} -t ." > Procfile
   ```

2. **Create composer.json:**
   ```json
   {
       "require": {
           "php": ">=7.0.0"
       }
   }
   ```

3. **Initialize and deploy:**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   heroku login
   heroku create your-app-name
   git push heroku main
   ```

4. **Access app:** `https://your-app-name.herokuapp.com`

### Pros:
- ✅ Automatic SSL
- ✅ Global CDN
- ✅ Excellent uptime
- ✅ Git integration

### Cons:
- Paid tier ($7+/month) after free hours
- Need credit card

---

## 4. AWS Lightsail (Recommended for Production)

### Steps:

1. **Sign up at [aws.amazon.com](https://aws.amazon.com/)**

2. **Create Lightsail instance:**
   - Go to Lightsail console
   - Click "Create instance"
   - Select: Linux, WordPress (or LAMP stack)
   - Choose region
   - Create

3. **SSH into instance:**
   ```bash
   ssh -i LightsailDefaultKey.pem bitnami@your-public-ip
   ```

4. **Upload files:**
   ```bash
   # Via SCP
   scp -i LightsailDefaultKey.pem -r ./application_website/* \
       bitnami@your-ip:/opt/bitnami/wordpress/wp-content/plugins/
   
   # Or via SFTP File Manager from console
   ```

5. **Access:** `http://your-lightsail-ip/application_website/`

### Pros:
- ✅ $3.50/month (very affordable)
- ✅ Full control
- ✅ MySQL support
- ✅ Email capabilities
- ✅ Good performance

### Cons:
- Requires some server knowledge
- Configuration needed

---

## 5. DigitalOcean (Developer-Friendly)

### Steps:

1. **Create Droplet:**
   - Sign up at [digitalocean.com](https://www.digitalocean.com/)
   - Click "Create" → "Droplets"
   - Choose OS: Ubuntu 20.04 LTS
   - Size: $4-5/month
   - Region: Choose closest
   - Create

2. **SSH and setup:**
   ```bash
   ssh root@your_droplet_ip
   
   # Update system
   apt update && apt upgrade -y
   
   # Install LAMP
   apt install apache2 php php-mysql -y
   
   # Enable mod_rewrite
   a2enmod rewrite
   ```

3. **Upload files:**
   ```bash
   # Use SCP
   scp -r ./application_website/* root@your_ip:/var/www/html/
   ```

4. **Set permissions:**
   ```bash
   chown -R www-data:www-data /var/www/html/
   chmod -R 755 /var/www/html/
   ```

5. **Access:** `http://your_droplet_ip/`

### Pros:
- ✅ Affordable ($4+/month)
- ✅ Great docs
- ✅ One-click apps
- ✅ Scalable

---

## 6. Netlify (For Static + Serverless)

### For Serverless Functions:

1. **Create `netlify.toml`:**
   ```toml
   [build]
   command = "npm install"
   functions = "functions"
   
   [[redirects]]
   from = "/api/*"
   to = "/.netlify/functions/:splat"
   status = 200
   ```

2. **Create `functions/submit.js`:**
   ```javascript
   exports.handler = async (event) => {
       const data = JSON.parse(event.body);
       
       // Process form data
       console.log(data);
       
       return {
           statusCode: 200,
           body: JSON.stringify({
               success: true,
               message: "Form submitted successfully"
           })
       };
   };
   ```

3. **Deploy:**
   ```bash
   npm install -g netlify-cli
   netlify deploy
   ```

### Pros:
- ✅ Free tier available
- ✅ Automatic SSL
- ✅ Fast deployment
- ✅ Good for static + functions

---

## 7. Vercel (Next.js/Serverless Optimized)

### Setup:

1. **Create API route `pages/api/submit.js`:**
   ```javascript
   export default async (req, res) => {
       if (req.method === 'POST') {
           const { firstName, lastName, email } = req.body;
           
           // Process data
           res.status(200).json({
               success: true,
               data: req.body
           });
       }
   };
   ```

2. **Deploy:**
   ```bash
   npm install -g vercel
   vercel
   ```

3. **Access:** Auto-generated URL

### Pros:
- ✅ Zero-config deployment
- ✅ Free tier
- ✅ Git integration
- ✅ Global edge network

---

## 8. Local Testing Before Deployment

### Using PHP Built-in Server:
```bash
cd d:\web_tech_project\application_website
php -S localhost:8000
```

Access: `http://localhost:8000`

### Using XAMPP:
1. Install XAMPP
2. Copy project to `htdocs`
3. Start Apache
4. Access: `http://localhost/application_website`

---

## Deployment Checklist

- [ ] All files uploaded correctly
- [ ] PHP version compatible (7.0+)
- [ ] File permissions set correctly (644/755)
- [ ] process_form.php in same directory as index.html
- [ ] jQuery loads from CDN (or local copy)
- [ ] Test form submission
- [ ] Check browser console for errors
- [ ] Verify success message displays
- [ ] Test on mobile device
- [ ] Enable HTTPS/SSL
- [ ] Set up domain name (if using paid hosting)
- [ ] Configure email alerts (optional)

---

## Common Issues & Fixes

### "404 Not Found"
```bash
# Check file permissions
chmod 644 *.html *.php *.js *.css
chmod 755 process_form.php
```

### "PHP code displays as text"
- Server doesn't have PHP enabled
- Use InfinityFree, 000WebHost, or proper PHP hosting

### "AJAX request fails"
- Check browser console (F12)
- Verify `process_form.php` path in script.js
- Check CORS if on different domain

### "Form data not saving"
- Check `submissions.log` file permissions
- Ensure directory is writable
- Check server error logs

---

## Cost Comparison

| Platform | Cost | Setup | Best For |
|----------|------|-------|----------|
| InfinityFree | Free | 5 min | Beginners |
| 000WebHost | Free | 5 min | Quick demo |
| Heroku | Free/7+ | 15 min | Production |
| AWS Lightsail | $3.50+ | 20 min | Scalability |
| DigitalOcean | $4+ | 20 min | Developers |
| Netlify | Free/11+ | 5 min | JAMstack |
| Vercel | Free/20+ | 2 min | Serverless |

---

## Recommended Flow

1. **Development**: Use local PHP server
2. **Testing**: Deploy to InfinityFree (free testing)
3. **Demo**: Share InfinityFree link
4. **Production**: Use Heroku or DigitalOcean

---

## SSL/HTTPS Setup

Most platforms provide free SSL:
- **InfinityFree**: Auto SSL via CloudFlare
- **Heroku**: Auto SSL with HTTPS
- **AWS/DigitalOcean**: Use Let's Encrypt
- **Netlify/Vercel**: Auto HTTPS

---

**Need Help?** Check platform's documentation or create an issue in the repository.
