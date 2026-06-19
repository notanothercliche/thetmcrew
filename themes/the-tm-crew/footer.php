	</main><!-- /#main -->
<footer id="wi-footer" class="wi-footer footer-light" itemscope="" itemtype="https://schema.org/WPFooter" style="border-top: 1px solid #eaeaea;">
                
<div class="footer-center">
<div class="container">
    <div class="row">
        <div class="col-sm-12 col-md-auto"><a href="/" rel="home"><img src="/wp-content/uploads/2025/10/tmcrew_logo.webp" alt="Footer Logo"></a></div><!-- col -->
        <div class="col-sm-12 col-md-5"><h3 class="widget-title" style="font-family: Lato; padding-top: 0; border-top: none">About us</h3>
    <p style="text-align: left; margin: 0">The TM Crew is a 501c3 nonprofit dedicated to rescuing senior dogs. Our mission is that no senior dog dies alone or abandoned. We surround them with love and care until the very end. We focus is on hospice care and quality of life for each dog we rescue. <a href="/about-us/">Read More</a></p>
    </div><!-- col -->
    <div class="col-sm-12 col-md-3">
        <div id="tag_cloud-2" class="widget widget_tag_cloud">
            <h3 class="widget-title" style="font-family: Lato; padding-top: 0">Forms</h3>
            <div class="tagcloud"><a href="/adopt/adoption-application/" class="tag-cloud-link tag-link-8 tag-link-position-1" style="font-size: 8pt;" aria-label="Adoption application">Adoption application</a><a href="/foster/foster-application/" class="tag-cloud-link tag-link-9 tag-link-position-2" style="font-size: 22pt;" aria-label="Foster Application">Foster Application</a>
            </div><!-- tag cloud -->
        </div><!-- tag cloud -->
    </div><!-- col -->        
    <div class="col-sm-12 col-md-auto">    
    <div class="widget">
    <h3 class="widget-title" style="font-family: Lato; padding-top: 0">Follow us</h3>
    <div class="social-list">
        <ul>
        <li class="li-facebook">
  <a href="https://www.facebook.com/thetmcrew/" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
<li class="li-instagram"><a href="https://www.instagram.com/thetmcrew" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
        </ul>
    </div><!-- social-list  -->
    </div><!-- widget-->
    </div><!-- col -->
    <div class="col-sm-12"><p id="wi-copyright"><?php printf( esc_html__( '&copy; %1$s %2$s. All rights reserved.', 'the-tm-crew' ), wp_date( 'Y' ), get_bloginfo( 'name', 'display' ) ); ?></p></div><!-- col -->
    </div><!-- row -->
            </div><!-- .container -->
		</div><!-- #footer-bottom -->
	</footer>
</div><!-- /#wrapper -->
<div id="offcanvas">
    <nav id="mobilenav">
        <div class="menu">
            <?php wp_nav_menu(array(
				'menu_class'     => 'menu me-auto',
				'depth'          => 2,
    'container'      => false,
				'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
				'walker'         => new WP_Bootstrap_Navwalker(),
				'theme_location' => 'main-menu',
				)
				);?>
		</div><!-- menu -->
    </nav><!-- #wi-mainnav -->
</div>
<div id="offcanvas-overlay"></div>
<a href="#top" class="wi-scrollup shown" id="scrollup">
    <span>
        <i class="fa fa-angle-up"></i>
    </span>
</a>
	<?php wp_footer(); 	?>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger');
    const overlay = document.getElementById('offcanvas-overlay');
    const html = document.documentElement;

    if (hamburger) {
      hamburger.addEventListener('click', function() {
        html.classList.toggle('offcanvas-open');
      });
    }

    if (overlay) {
      overlay.addEventListener('click', function() {
        html.classList.toggle('offcanvas-open');
      });
    }
  });
</script>
</body>
</html>
