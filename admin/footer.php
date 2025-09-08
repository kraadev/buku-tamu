<!-- Anime-Themed Footer -->
<footer class="anime-footer">
    <div class="wave-container">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <defs>
                <linearGradient id="footerGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#ff9ec4; stop-opacity:1" />
                    <stop offset="50%" style="stop-color:#8ab6ff; stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#72c7eb; stop-opacity:1" />
                </linearGradient>
            </defs>
            <path fill="url(#footerGrad)" d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,69.3C960,85,1056,107,1152,106.7C1248,107,1344,85,1392,74.7L1440,64L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
        </svg>
    </div>
    
    <div class="footer-content">
        <div class="container">
            <div class="row">
                <!-- Brand Section -->
                <div class="col-md-4 mb-4">
                    <h5 class="footer-brand">
                        <i class="fas fa-heart"></i> GuestZone
                    </h5>
                    <p class="footer-description">
                        Sistem buku tamu digital yang modern dan user-friendly untuk mencatat kunjungan tamu dengan gaya anime.
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div class="col-md-2 mb-4">
                    <h6 class="footer-title">Menu</h6>
                    <ul class="footer-links">
                        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                        <li><a href="admin.php"><i class="fas fa-users-cog"></i> Admin</a></li>
                        <li><a href="profile.php"><i class="fas fa-user"></i> Profil</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-md-3 mb-4">
                    <h6 class="footer-title">Kontak</h6>
                    <ul class="footer-contact">
                        <li><i class="fas fa-envelope"></i> support@guestzone.id</li>
                        <li><i class="fas fa-phone"></i> +62 812-3456-7890</li>
                        <li><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
                
                <!-- Social Media -->
                <div class="col-md-3 mb-4">
                    <h6 class="footer-title">Ikuti Kami</h6>
                    <div class="social-icons">
                        <a href="#" class="social-icon" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <hr class="footer-divider">
            
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="copyright">
                            &copy; 2024 GuestZone. Dibuat dengan <i class="fas fa-heart text-danger"></i> untuk Anda.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="developer">
                            Powered by <strong>KraaDev</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Styles */
.anime-footer {
    background: linear-gradient(135deg, #ff9ec4 0%, #8ab6ff 50%, #72c7eb 100%);
    color: white;
    margin-top: 100px;
    position: relative;
    overflow: hidden;
}

.wave-container {
    position: absolute;
    top: -60px;
    left: 0;
    right: 0;
    width: 100%;
    height: 60px;
    overflow: hidden;
}

.wave-container svg {
    width: 100%;
    height: 100%;
}

.footer-content {
    padding: 60px 0 30px;
    position: relative;
    z-index: 2;
}

.footer-brand {
    font-family: 'Poppins', sans-serif;
    font-weight: bold;
    font-size: 1.5rem;
    margin-bottom: 15px;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
}

.footer-description {
    font-size: 0.9rem;
    line-height: 1.6;
    opacity: 0.9;
}

.footer-title {
    font-weight: 600;
    margin-bottom: 20px;
    font-size: 1.1rem;
    text-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
}

.footer-links,
.footer-contact {
    list-style: none;
    padding: 0;
}

.footer-links li,
.footer-contact li {
    margin-bottom: 10px;
}

.footer-links a,
.footer-contact li {
    color: white;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

.footer-links a:hover {
    color: #ffdaf0;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
    transform: translateX(5px);
}

.footer-links i,
.footer-contact i {
    margin-right: 8px;
    width: 16px;
}

.social-icons {
    display: flex;
    gap: 15px;
}

.social-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.social-icon:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.footer-divider {
    border-color: rgba(255, 255, 255, 0.3);
    margin: 30px 0;
}

.footer-bottom {
    font-size: 0.85rem;
}

.copyright,
.developer {
    margin: 0;
    opacity: 0.9;
}

/* Responsive Design */
@media (max-width: 768px) {
    .footer-content {
        padding: 40px 0 20px;
    }
    
    .wave-container {
        top: -40px;
        height: 40px;
    }
    
    .social-icons {
        justify-content: center;
        margin-top: 20px;
    }
    
    .footer-bottom {
        text-align: center;
    }
    
    .developer {
        margin-top: 10px;
    }
}

@media (max-width: 480px) {
    .footer-content {
        padding: 30px 0 15px;
    }
    
    .footer-brand {
        font-size: 1.3rem;
    }
    
    .social-icon {
        width: 35px;
        height: 35px;
    }
}
</style>
