<!-- ========== FOOTER ========== -->
<footer class="footer-library">
  <div class="container">
    <div class="footer-content">

      <!-- About ABC Library -->
      <div class="footer-section">
        <div class="footer-about-icon">
          <i class="fas fa-book-reader"></i>
        </div>
        <h4>ABC Library</h4>
        <p>A modern library management system designed to efficiently manage books, members, and staff operations.</p>
        <p>Streamlining library services with cutting-edge technology.</p>
      </div>

      <!-- Development Team -->
      <div class="footer-section">
        <h4>Development Team</h4>
        <ul class="team-members">
          <li>Jerico D. Guimban - Developer</li>
          <li>Kevin Angle Dela Cruz - Developer</li>
          <li>Gabriel Ace P. Casera - Developer</li>
          <li>Carl Micky T. Nieva - Developer</li>
        </ul>
        <p style="margin-top: 1.5rem; color: rgba(255, 255, 255, 0.6); font-size: 0.85rem;">
          <i class="fas fa-heart" style="color: #ff6b6b;"></i> Built with passion in 2025
        </p>
      </div>

      <!-- Tech Stack & Info -->
      <div class="footer-section">
        <h4>Powered By</h4>
        <ul class="tech-stack">
          <li>
            <i class="fab fa-php"></i>
            <span>CodeIgniter 3 Framework</span>
          </li>
          <li>
            <i class="fab fa-bootstrap"></i>
            <span>Bootstrap 4.6.2</span>
          </li>
          <li>
            <i class="fas fa-brain" style="color: #ffb300;"></i>
            <span>Claude AI</span>
          </li>
          <li>
            <i class="fas fa-database" style="color: #0078d7;"></i>
            <span>SQLyog</span>
          </li>
          <li>
            <i class="fas fa-robot" style="color: #10a37f;"></i>
            <span>ChatGPT</span>
          </li>
        </ul>
        <div style="margin-top: 1.5rem;">
          <span class="tech-badge">Version 1.0.0</span>
        </div>
      </div>

    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <p>&copy; <?= date('Y'); ?> <a href="<?= site_url('dashboard'); ?>">ABC Library Management System</a>. All rights reserved.</p>
    </div>
  </div>
</footer>

<!-- ========== SCRIPTS ========== -->
<script src="<?= base_url('assets/js/jquery.js'); ?>"></script>
<script src="<?= base_url('assets/js/popper.js'); ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/datatables.js'); ?>"></script>

<script>
  $(document).ready(function() {
    // Initialize DataTable
    var table = $('#myTable').DataTable();
    
    // Function to force visibility
    function forceDataTablesColors() {
      console.log('Forcing colors...'); // For debugging
      
      // Force EVERYTHING to cyan
      $('.dataTables_wrapper, .dataTables_wrapper *, div[id*="myTable"], div[id*="myTable"] *').css({
        'color': '#00d4ff !important',
        'font-weight': '700',
        'font-size': '1.1rem'
      });
      
      // Specific targets
      $('label').filter(function() {
        return $(this).text().includes('entries') || $(this).text().includes('Search');
      }).css({
        'color': '#00d4ff',
        'font-weight': '700',
        'font-size': '1.2rem',
        'text-shadow': '0 0 20px rgba(0, 212, 255, 1)'
      });
      
      // Info text
      $('div').filter(function() {
        return $(this).text().includes('Showing');
      }).css({
        'color': '#00d4ff',
        'font-weight': '700',
        'font-size': '1.2rem'
      });
      
      // Dropdown styling (entries per page)
      $('select[name$="_length"]').css({
        'background': 'rgba(255, 255, 255, 0.1)',
        'backdrop-filter': 'blur(10px)',
        'color': '#ffffff',
        'border': '2px solid #00d4ff',
        'padding': '10px 30px 10px 15px',
        'border-radius': '8px',
        'font-weight': '700',
        'box-shadow': '0 4px 15px rgba(0, 212, 255, 0.3)'
      });
      
      // Search input styling (GLASSMORPHISM)
      $('input[type="search"]').css({
        'background': 'rgba(255, 255, 255, 0.1)',
        'backdrop-filter': 'blur(10px)',
        'color': '#ffffff',
        'border': '2px solid #00d4ff',
        'padding': '10px 15px',
        'border-radius': '8px',
        'font-weight': '600',
        'box-shadow': '0 4px 15px rgba(0, 212, 255, 0.3)',
        'transition': 'all 0.3s ease'
      });
      
      // Search input FOCUS effect
      $('input[type="search"]').on('focus', function() {
        $(this).css({
          'background': 'rgba(0, 212, 255, 0.15)',
          'box-shadow': '0 0 20px rgba(0, 212, 255, 0.6)',
          'border-color': '#00d4ff'
        });
      }).on('blur', function() {
        $(this).css({
          'background': 'rgba(255, 255, 255, 0.1)',
          'box-shadow': '0 4px 15px rgba(0, 212, 255, 0.3)'
        });
      });
      
      // Pagination - ALL possible selectors
      $('.paginate_button, .pagination a, .pagination span, a[data-dt-idx], span[data-dt-idx]').css({
        'background': 'rgba(255, 255, 255, 0.1)',
        'backdrop-filter': 'blur(10px)',
        'color': '#00d4ff',
        'border': '2px solid #00d4ff',
        'padding': '10px 15px',
        'border-radius': '8px',
        'font-weight': '700',
        'margin': '0 5px',
        'display': 'inline-block',
        'box-shadow': '0 4px 15px rgba(0, 212, 255, 0.3)'
      });
      
      // Active pagination button
      $('.paginate_button.current').css({
        'background': 'linear-gradient(135deg, #00d4ff 0%, #0099ff 100%)',
        'color': '#ffffff',
        'box-shadow': '0 0 25px rgba(0, 212, 255, 0.6)'
      });
      
      console.log('Colors forced!'); // For debugging
    }
    
    // Apply immediately
    forceDataTablesColors();
    
    // Apply after delays
    setTimeout(forceDataTablesColors, 100);
    setTimeout(forceDataTablesColors, 500);
    setTimeout(forceDataTablesColors, 1000);
    
    // Apply on table events
    table.on('draw.dt', forceDataTablesColors);
    table.on('page.dt', forceDataTablesColors);
    table.on('search.dt', forceDataTablesColors);
  });
</script>
</body>
</html>
