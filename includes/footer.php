<footer class="footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-about">
                <h3>RTC</h3>
                <p>Rewriting The Code (RTC) is a community dedicated to empowering individuals in the tech industry through education, mentorship, and networking opportunities. Join us as we work together to create a more inclusive and innovative tech landscape.</p>
                <div class="footer-social">
                    <a href="#"><span>f</span></a>
                    <a href="#"><span>t</span></a>
                    <a href="#"><span>in</span></a>
                    <a href="#"><span>ig</span></a>
                    <a href="#"><span>yt</span></a>
                </div>
            </div>

            <div class="footer-links-container">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="/rtc/index.php">Home</a></li>
                    <li><a href="/rtc/index.php#about">About</a></li>
                    <li><a href="/rtc/pages/events.php">Events</a></li>
                    <li><a href="/rtc/pages/contact.php">Contact</a></li>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="/rtc/pages/authentication/login.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-links-container">
                <h4 class="footer-heading">Resources</h4>
                <ul class="footer-links">
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Newsletter</a></li>
                    <li><a href="/rtc/pages/mentorship.php">Mentorship</a></li>
                    <li><a href="#">Community</a></li>
                    <li><a href="#">Support</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4 class="footer-heading">Contact</h4>
                <p><span>📍</span> 123 Tech Campus Drive, San Francisco, CA 94105</p>
                <p><span>📞</span> +1 (555) 123-4567</p>
                <p><span>✉️</span> info@rtcommunity.org</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Rewriting The Code (RTC). All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- JavaScript Files -->
<script src="/rtc/assets/js/home.js"></script>
<?php if (isset($additionalJS)) {
    foreach ($additionalJS as $js) { ?>
        <script src="/rtc/assets/js/<?php echo $js; ?>"></script>
<?php }
} ?>
</body>

</html>