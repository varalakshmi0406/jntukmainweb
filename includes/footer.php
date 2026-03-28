 <footer class="site-footer">
    <div class="container">
        <div class="row">

            <!-- Contact -->
            <div class="col-md-3">
                <div class="footer-widget">
                    <h4 class="footer-widget-title">Contact Us</h4>
                    <p>
                        The Registrar,<br>
                        Jawaharlal Nehru Technological University Kakinada,<br>
                        Andhra Pradesh - 533003, India
                    </p>
                    <ul class="list-links contact-links">
                        <li><i class="fas fa-phone-alt"></i> +91 884 230 0900</li>
                        <li><i class="fa fa-fax"></i> +91 884 230 0901</li>
                        <li><i class="fa fa-envelope"></i> registrar@jntuk.edu.in</li>
                    </ul>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-2">
                <div class="footer-widget">
                    <h4 class="footer-widget-title">Quick Links</h4>
                    <ul class="list-links">
                        <li><a href="#">Admissions</a></li>
                        <li><a href="#">Examinations</a></li>
                        <li><a href="#">Results</a></li>
                        <li><a href="#">Academic Calendar</a></li>
                        <li><a href="#">Notifications</a></li>
                        <li><a href="#">Tenders</a></li>
                    </ul>
                </div>
            </div>

            <!-- Resources -->
            <div class="col-md-2">
                <div class="footer-widget">
                    <h4 class="footer-widget-title">Resources</h4>
                    <ul class="list-links">
                        <li><a href="#">Students</a></li>
                        <li><a href="#">Faculty</a></li>
                        <li><a href="#">Affiliated Colleges</a></li>
                        <li><a href="#">Alumni</a></li>
                        <li><a href="#">Library</a></li>
                    </ul>
                </div>
            </div>

            <!-- Academics -->
            <div class="col-md-2">
                <div class="footer-widget">
                    <h4 class="footer-widget-title">Academics</h4>
                    <ul class="list-links">
                        <li><a href="#">Undergraduate</a></li>
                        <li><a href="#">Postgraduate</a></li>
                        <li><a href="#">Research Programs</a></li>
                        <li><a href="#">Departments</a></li>
                        <li><a href="#">Syllabus</a></li>
                    </ul>
                </div>
            </div>

            <!-- Social -->
            <div class="col-md-3">
    <div class="footer-widget">
        <h4 class="footer-widget-title">Connect With Us</h4>

        <p>
            Follow JNTU Kakinada on social media for latest updates,
            notifications, and events.
        </p>

        <ul class="footer-media-icons">
            <li><a href="#" class="fab fa-facebook"></a></li>
            <li><a href="#" class="fab fa-twitter"></a></li>
            <li><a href="#" class="fab fa-youtube"></a></li>
            <li><a href="#" class="fab fa-linkedin"></a></li>
            <li><a href="#" class="fab fa-instagram"></a></li>
        </ul>

        <p style="margin-top:10px;">
            <i class="fa fa-map-marker"></i>
            Kakinada, Andhra Pradesh
        </p>
    </div>
</div>

        </div>

        <!-- Bottom Footer -->
        <div class="bottom-footer">
            <div class="row">
                <div class="col-md-6">
                    <p class="small-text">
                        &copy; 2026 JNTU Kakinada. All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6">
                    <ul class="footer-nav">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Academics</a></li>
                        <li><a href="#">Research</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</footer>

 <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/custom.js"></script>
<script>
  /* =====================================================
   custom.js  —  JNTUK  (inline-style fix)
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* ══════════════════════════════════════════
       1.  TOP NAV  —  hamburger toggle
    ══════════════════════════════════════════ */
    var toggleBtn      = document.getElementById('mobileMenuToggle');
    var responsiveMenu = document.getElementById('responsiveMenu');

    if (toggleBtn && responsiveMenu) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = responsiveMenu.classList.toggle('open');
            var icon   = toggleBtn.querySelector('i');
            if (isOpen) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        document.addEventListener('click', function (e) {
            if (!responsiveMenu.contains(e.target) &&
                !toggleBtn.contains(e.target) &&
                responsiveMenu.classList.contains('open')) {
                responsiveMenu.classList.remove('open');
                var icon = toggleBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768 && responsiveMenu.classList.contains('open')) {
                responsiveMenu.classList.remove('open');
                var icon = toggleBtn.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        });
    }

    /* ══════════════════════════════════════════
       2.  SIDEBAR WIDGET  —  accordion on mobile
       FIX: use style.display directly to override
            any inline style="display:none"
    ══════════════════════════════════════════ */

    function isMobile() {
        return window.innerWidth <= 768;
    }

    // Get all widget-main blocks inside inner-pages
    var widgets = document.querySelectorAll('.inner-pages .widget-main');

    function closeWidget(widget) {
        var title = widget.querySelector('.widget-main-title');
        var inner = widget.querySelector('.widget-inner');
        if (title) title.classList.remove('open');
        if (inner) inner.style.display = 'none';   // ← directly set display
    }

    function openWidget(widget) {
        var title = widget.querySelector('.widget-main-title');
        var inner = widget.querySelector('.widget-inner');
        if (title) title.classList.add('open');
        if (inner) inner.style.display = 'block';  // ← directly set display
    }

    // Attach click to each widget title
    widgets.forEach(function (widget) {
        var title = widget.querySelector('.widget-main-title');
        if (!title) return;

        title.addEventListener('click', function () {
            if (!isMobile()) return;

            var isAlreadyOpen = title.classList.contains('open');

            // Close all widgets
            widgets.forEach(function (w) { closeWidget(w); });

            // Open this one if it was closed
            if (!isAlreadyOpen) {
                openWidget(widget);
            }
        });
    });

    // On resize: show all on desktop, hide all on mobile
    function handleResize() {
        widgets.forEach(function (widget) {
            var inner = widget.querySelector('.widget-inner');
            if (!inner) return;
            if (isMobile()) {
                // only show if open class present
                var title = widget.querySelector('.widget-main-title');
                inner.style.display = (title && title.classList.contains('open')) ? 'block' : 'none';
            } else {
                inner.style.display = 'block'; // always visible on desktop
            }
        });
    }

    window.addEventListener('resize', handleResize);
    handleResize(); // run on page load

});

/* ══════════════════════════════════════════
   3.  CONTENT TABS  —  sidebar menu click
══════════════════════════════════════════ */
function showContent(id, element) {
    document.querySelectorAll('.content-box').forEach(function (el) {
        el.style.display = 'none';
    });
    document.querySelectorAll('.mixitup-controls li').forEach(function (li) {
        li.classList.remove('active');
    });

    var target = document.getElementById(id);
    if (target) target.style.display = 'block';
    element.classList.add('active');

    // Scroll to content on mobile
    if (window.innerWidth <= 768 && target) {
        setTimeout(function () {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 150);
    }
}

/* ══════════════════════════════════════════
   4.  GOVERNANCE SUB-TABS
══════════════════════════════════════════ */
function showGovTab(id) {
    document.querySelectorAll('.gov-tab-content').forEach(function (el) {
        el.classList.remove('active');
    });
    document.querySelectorAll('.gov-tab-btn').forEach(function (btn) {
        btn.classList.remove('active');
    });
    var tab = document.getElementById(id);
    if (tab) tab.classList.add('active');
    if (event && event.target) event.target.classList.add('active');
}
</script>